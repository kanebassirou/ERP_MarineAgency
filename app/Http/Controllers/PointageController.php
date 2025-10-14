<?php

namespace App\Http\Controllers;

use App\Exports\PointagesExport;
use App\Models\Employee;
use App\Models\Pointage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PointageController extends Controller
{
    public function index(Request $request)
    {
        $mois = $request->input('mois', now()->format('Y-m'));
        // Déterminer l'employé par défaut: utilisateur connecté (avec auto-provision si nécessaire)
        $selfEmployeeId = $this->resolveEmployeeId($request) ?: $this->autoProvisionEmployeeForUser();
        $employeId = $request->input('employe_id', $selfEmployeeId);

        $query = Pointage::with('employee')
            ->month($mois)
            ->orderBy(Pointage::dateColumn());

        // Par défaut, on affiche les pointages de l'utilisateur connecté seulement
        if ($employeId) {
            $query->where('employee_id', $employeId);
        }

        $pointages = $query->get();

        $totalMinutes = $pointages->sum('duree_minutes');
        $totalHumain = $totalMinutes ? sprintf('%02dh%02d', intdiv($totalMinutes, 60), $totalMinutes % 60) : '00h00';

        // Optionnel: liste des employés pour admins, non utilisée si self-pointage
        $employes = Employee::where('actif', true)->orderBy('prenom')->orderBy('nom')->get();

        // Récupérer l'employé courant pour l'affichage
        $currentEmployee = $employeId ? Employee::find($employeId) : null;

        return view('pointages.index', compact('pointages', 'mois', 'employes', 'employeId', 'totalHumain', 'currentEmployee', 'selfEmployeeId'));
    }

    public function pointerArrivee(Request $request)
    {
        $request->validate([
            'date' => 'nullable|date',
            'employee_id' => 'nullable|exists:employees,id',
        ]);

        $date = $request->input('date') ? Carbon::parse($request->input('date'))->toDateString() : now()->toDateString();
        $employeeId = $request->input('employee_id') ?: ($this->resolveEmployeeId($request) ?: $this->autoProvisionEmployeeForUser());
        if (!$employeeId) {
            return back()->withErrors([
                'employee_id' => "Aucun employé lié à votre compte. Veuillez lier votre compte dans Mon Compte.",
            ]);
        }

        $pointage = Pointage::firstOrCreate(
            ['employee_id' => $employeeId, 'date' => $date],
            ['source' => 'web']
        );

        $message = 'Arrivée déjà pointée pour ce jour';
        if (!$pointage->heure_arrivee) {
            $pointage->heure_arrivee = now()->format('H:i:s');
            $pointage->save();
            $message = 'Arrivée pointée';
        }

        return redirect()->route('pointages.index', ['mois' => Carbon::parse($date)->format('Y-m')])
            ->with('success', $message);
    }

    public function pointerDepart(Request $request)
    {
        $request->validate([
            'date' => 'nullable|date',
            'employee_id' => 'nullable|exists:employees,id',
        ]);

        $date = $request->input('date') ? Carbon::parse($request->input('date'))->toDateString() : now()->toDateString();
        $employeeId = $request->input('employee_id') ?: ($this->resolveEmployeeId($request) ?: $this->autoProvisionEmployeeForUser());
        if (!$employeeId) {
            return back()->withErrors([
                'employee_id' => "Aucun employé lié à votre compte. Veuillez lier votre compte dans Mon Compte.",
            ]);
        }

        $pointage = Pointage::firstOrCreate(
            ['employee_id' => $employeeId, 'date' => $date],
            ['source' => 'web']
        );

        $message = 'Départ déjà pointé pour ce jour';
        if (!$pointage->heure_depart) {
            $pointage->heure_depart = now()->format('H:i:s');
            // calcul durée si arrivée existe
            if ($pointage->heure_arrivee) {
                $dateCol = Pointage::dateColumn();
                $jourRaw = $pointage->{$dateCol} ?? now();
                $jourDate = Carbon::parse($jourRaw)->toDateString();
                $arrivee = Carbon::parse($jourDate . ' ' . $pointage->heure_arrivee);
                $depart = Carbon::parse($jourDate . ' ' . $pointage->heure_depart);
                $pointage->duree_minutes = max(0, $arrivee->diffInMinutes($depart));
            }
            $pointage->save();
            $message = 'Départ pointé';
        }

        return redirect()->route('pointages.index', ['mois' => Carbon::parse($date)->format('Y-m')])
            ->with('success', $message);
    }

    public function export(Request $request)
    {
        $mois = $request->input('mois', now()->format('Y-m'));
        $employeId = $request->input('employe_id') ?: ($this->resolveEmployeeId($request) ?: $this->autoProvisionEmployeeForUser());

        $query = Pointage::with('employee')->month($mois)->orderBy(Pointage::dateColumn());
        if ($employeId) {
            $query->where('employee_id', $employeId);
        }
        $pointages = $query->get();

        $export = new PointagesExport($pointages, $mois);
        $filename = 'pointages_' . str_replace('-', '_', $mois) . '.xlsx';
        try {
            return response()->streamDownload(function () use ($export) {
                // Désactiver toute sortie précédente juste par sécurité
                if (function_exists('ob_get_level')) {
                    while (ob_get_level() > 0) { @ob_end_clean(); }
                }
                $export->exportToOutput();
            }, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        } catch (\Throwable $e) {
            // Fallback CSV si streaming XLSX échoue
            $csv = $export->exportCsv();
            $csvName = 'pointages_' . str_replace('-', '_', $mois) . '.csv';
            return response()->download($csv, $csvName, [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'X-Content-Type-Options' => 'nosniff',
            ])->deleteFileAfterSend(true);
        }
    }

    // Bouton unique: alterne arrivée -> départ pour la date donnée (par défaut aujourd'hui)
    public function pointerToggle(Request $request)
    {
        $request->validate([
            'date' => 'nullable|date',
            'employee_id' => 'nullable|exists:employees,id',
        ]);

        $date = $request->input('date') ? Carbon::parse($request->input('date'))->toDateString() : now()->toDateString();
        // Priorité au champ posté pour permettre de pointer un autre employé
        $employeeId = $request->input('employee_id') ?: ($this->resolveEmployeeId($request) ?: $this->autoProvisionEmployeeForUser());
        if (!$employeeId) {
            return back()->withErrors(['employee_id' => "Aucun employé lié à votre compte."]);
        }

        $employee = Employee::find($employeeId);
        if (!$employee) {
            return back()->withErrors(['employee_id' => "Employé introuvable."]);
        }
        if (!$employee->actif) {
            return back()->withErrors(['employee_id' => "Votre employé est inactif. Contactez l'administrateur."]);
        }
        // Vérifier que la date de pointage est dans la période d'emploi
        $dateObj = Carbon::parse($date);
        if ($employee->date_arrivee && Carbon::parse($employee->date_arrivee)->gt($dateObj)) {
            return back()->withErrors(['date' => "La date de pointage est antérieure à votre date d'arrivée en poste."]);
        }
        if ($employee->date_depart && Carbon::parse($employee->date_depart)->lt($dateObj)) {
            return back()->withErrors(['date' => "La date de pointage est postérieure à votre date de départ."]);
        }

        $pointage = Pointage::firstOrCreate(
            ['employee_id' => $employeeId, 'date' => $date],
            ['source' => 'web']
        );

        $todayStr = now()->toDateString();
        $message = '';
        if (!$pointage->heure_arrivee) {
            // Pointer arrivée
            $pointage->heure_arrivee = now()->format('H:i:s');
            $pointage->save();
            $message = 'Arrivée pointée';
        } elseif (!$pointage->heure_depart) {
            // Pointer départ et calculer la durée
            $pointage->heure_depart = now()->format('H:i:s');
            $dateCol = Pointage::dateColumn();
            $jourRaw = $pointage->{$dateCol} ?? $date;
            $jourDate = Carbon::parse($jourRaw)->toDateString();
            if ($pointage->heure_arrivee) {
                $arrivee = Carbon::parse($jourDate . ' ' . $pointage->heure_arrivee);
                $depart = Carbon::parse($jourDate . ' ' . $pointage->heure_depart);
                $pointage->duree_minutes = max(0, $arrivee->diffInMinutes($depart));
            }
            $pointage->save();
            $message = 'Départ pointé';
        } else {
            $message = 'Pointage déjà complet pour cette date';
        }

        return redirect()->route('pointages.index', ['mois' => Carbon::parse($date)->format('Y-m')])
            ->with('success', $message);
    }

    private function resolveEmployeeId(Request $request): ?int
    {
        if ($request->filled('employee_id')) {
            return (int) $request->input('employee_id');
        }

        $user = Auth::user();
        // 1) Mapping via users.employe_id
        if (isset($user->employe_id) && $user->employe_id) {
            return (int) $user->employe_id;
        }
        // 2) Fallback: email
        $emp = Employee::where('email', $user->email)->first();
        if ($emp) return (int) $emp->id;

        return null;
    }

    // Créer un employé à la volée si l’utilisateur n’est lié à aucun employé
    private function autoProvisionEmployeeForUser(): ?int
    {
        $user = Auth::user();
        if (!$user) return null;

        $existing = Employee::where('email', $user->email)->first();
        if ($existing) {
            if (DB::connection()->getSchemaBuilder()->hasColumn('users', 'employe_id')) {
                DB::table('users')->where('id', $user->id)->update(['employe_id' => $existing->id]);
            }
            return (int) $existing->id;
        }

        // Déterminer prénom/nom proprement à partir de name ou email
        $rawName = trim((string)($user->name ?? ''));
        if ($rawName === '' && !empty($user->email)) {
            // Extraire depuis la partie locale de l'email
            $local = explode('@', $user->email)[0] ?? '';
            $rawName = trim(preg_replace('/[^a-zA-Z\s]+/', ' ', $local));
        }
        $prenom = 'Utilisateur';
        $nom = '';
        if ($rawName !== '') {
            $parts = preg_split('/\s+/', $rawName, -1, PREG_SPLIT_NO_EMPTY);
            if ($parts && count($parts) >= 2) {
                $prenom = ucfirst(strtolower($parts[0]));
                $nom = ucfirst(strtolower($parts[count($parts)-1]));
            } elseif ($parts && count($parts) === 1) {
                $prenom = ucfirst(strtolower($parts[0]));
                $nom = '';
            }
        }

        // Générer un matricule unique
    $labelForMatricule = trim($prenom . ' ' . $nom);
    if ($labelForMatricule === '') { $labelForMatricule = $prenom; }
    $base = strtoupper(Str::slug($labelForMatricule, ''));
        $prefix = $base ? substr($base, 0, 8) : 'EMP';
        $matricule = null;
        for ($i = 0; $i < 10; $i++) {
            $candidate = $prefix . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
            if (!Employee::where('matricule', $candidate)->exists()) {
                $matricule = $candidate;
                break;
            }
        }
        if (!$matricule) {
            $matricule = 'EMP' . strtoupper(Str::random(6));
        }

        $emp = Employee::create([
            'matricule' => $matricule,
            'prenom' => $prenom,
            'nom' => $nom,
            'email' => $user->email,
            'actif' => true,
            'date_arrivee' => now()->toDateString(),
        ]);

        if (DB::connection()->getSchemaBuilder()->hasColumn('users', 'employe_id')) {
            DB::table('users')->where('id', $user->id)->update(['employe_id' => $emp->id]);
        }

        return (int) $emp->id;
    }
}
