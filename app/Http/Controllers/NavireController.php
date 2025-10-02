<?php

namespace App\Http\Controllers;

use App\Models\Navire;
use App\Models\DailyStatusReport;
use App\Models\Horaire;
use App\Models\Observation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

/**
 * Class NavireController
 * 
 * Controller for managing ship records (fiches navires).
 * Handles CRUD operations for ships in the marine agency ERP.
 * 
 * @package App\Http\Controllers
 */
class NavireController extends Controller
{
    /**
     * Display the main navires dashboard with statistics.
     *
     * @return View
     */
    public function dashboard(): View
    {
        $today = Carbon::today();
        
        // Calculate statistics
        $stats = [
            'navires_actifs' => Navire::count(),
            'arrivees_aujourdhui' => Horaire::where('date', $today)
                                          ->where('type', 'arrivee')
                                          ->count(),
            'operations_en_cours' => Horaire::where('date', $today)
                                          ->whereIn('status', ['planned', 'in_progress'])
                                          ->count(),
            'rapports_aujourdhui' => DailyStatusReport::where('report_date', $today)->count()
        ];
        
        return view('navires.index', compact('stats'));
    }

    /**
     * Display a listing of ships.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $query = Navire::query();

        // Apply search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('nom_capitaine', 'like', "%{$search}%")
                    ->orWhere('numero_omi', 'like', "%{$search}%")
                    ->orWhere('mmsi', 'like', "%{$search}%")
                    ->orWhere('indicatif_appel', 'like', "%{$search}%")
                    ->orWhere('numero_officiel', 'like', "%{$search}%");
            });
        }

        // Apply type filter
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Apply pavillon filter
        if ($request->filled('pavillon')) {
            $query->where('pavillon', $request->pavillon);
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'nom');
        $sortOrder = $request->get('sort_order', 'asc');

        // Validate sort parameters
        $allowedSortFields = ['nom', 'type', 'pavillon', 'created_at', 'loa', 'nom_capitaine'];
        $allowedSortOrders = ['asc', 'desc'];

        if (!in_array($sortBy, $allowedSortFields)) {
            $sortBy = 'nom';
        }

        if (!in_array($sortOrder, $allowedSortOrders)) {
            $sortOrder = 'asc';
        }

        $query->orderBy($sortBy, $sortOrder);

        // Apply pagination
        $perPage = $request->get('per_page', 15);
        $allowedPerPage = [5, 10, 15, 25, 50];

        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 15;
        }

        $navires = $query->paginate($perPage);

        // Preserve query parameters in pagination links
        $navires->appends($request->query());

        // Get filter options for the view
        $shipTypes = Navire::getShipTypes();
        $flags = Navire::getFlags();

        return view('navires.fiches.index', compact('navires', 'shipTypes', 'flags'));
    }

    /**
     * Show the form for creating a new ship.
     *
     * @return View
     */
    public function create(): View
    {
        return view('navires.fiches.create');
    }

    /**
     * Store a newly created ship in storage.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->getValidationRules());

        try {
            $navire = Navire::create($validated);

            return redirect()
                ->route('navires.fiches.show', $navire->id)
                ->with('success', 'Le navire "' . $navire->nom . '" a été créé avec succès.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Une erreur s\'est produite lors de la création du navire. Veuillez réessayer.');
        }
    }

    /**
     * Display the specified ship.
     *
     * @param Navire $navire
     * @return View
     */
    public function show(Navire $navire): View
    {
        return view('navires.fiches.show', compact('navire'));
    }

    /**
     * Show the form for editing the specified ship.
     *
     * @param Navire $navire
     * @return View
     */
    public function edit(Navire $navire): View
    {
        return view('navires.fiches.edit', compact('navire'));
    }

    /**
     * Update the specified ship in storage.
     *
     * @param Request $request
     * @param Navire $navire
     * @return RedirectResponse
     */
    public function update(Request $request, Navire $navire): RedirectResponse
    {
        $validated = $request->validate($this->getValidationRules($navire->id));

        try {
            $navire->update($validated);

            return redirect()
                ->route('navires.fiches.show', $navire->id)
                ->with('success', 'Le navire "' . $navire->nom . '" a été modifié avec succès.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Une erreur s\'est produite lors de la modification du navire. Veuillez réessayer.');
        }
    }

    /**
     * Remove the specified ship from storage.
     *
     * @param Navire $navire
     * @return RedirectResponse
     */
    public function destroy(Navire $navire): RedirectResponse
    {
        try {
            $navireNom = $navire->nom;
            $navire->delete();

            return redirect()
                ->route('navires.fiches.index')
                ->with('success', 'Le navire "' . $navireNom . '" a été supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Une erreur s\'est produite lors de la suppression du navire. Veuillez réessayer.');
        }
    }

    /**
     * Export navire data as PDF.
     *
     * @param Navire $navire
     * @return \Illuminate\Http\Response
     */
    public function exportPdf(Navire $navire)
    {
        // Load all related data
        $navire->load([
            'horaires' => function ($query) {
                $query->orderBy('date', 'asc');
            },
            'observations' => function ($query) {
                $query->orderBy('entry_date', 'asc');
            },
            'dailyStatusReports' => function ($query) {
                $query->with(['dischargedDetails', 'remainingDetails'])
                    ->orderBy('report_date', 'asc');
            }
        ]);

        // Prepare data for PDF
        $data = [
            'navire' => $navire,
            'horaires' => $navire->horaires,
            'observations' => $navire->observations,
            'dailyStatusReports' => $navire->dailyStatusReports,
            'exportDate' => now()->format('d/m/Y H:i'),
            'companyName' => 'Marine Intelligence Gestion',
            'totalHoraires' => $navire->horaires->count(),
            'totalObservations' => $navire->observations->count(),
            'totalDailyReports' => $navire->dailyStatusReports->count(),
        ];

        // Generate PDF
        $pdf = Pdf::loadView('navires.pdf.navire-complete', $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont' => 'sans-serif',
                'isHtml5ParserEnabled' => true,
                'isPhpEnabled' => true,
                'defaultMediaType' => 'print',
                'isFontSubsettingEnabled' => true,
                'isRemoteEnabled' => true,
            ]);

        $filename = 'Navire_' . str_replace(' ', '_', $navire->nom) . '_' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Get validation rules for ship creation and updates.
     *
     * @param int|null $ignoreId ID to ignore for unique rules (for updates)
     * @return array<string, mixed>
     */
    private function getValidationRules(?int $ignoreId = null): array
    {
        return [
            // Informations Générales (required)
            'nom' => [
                'required',
                'string',
                'max:255',
                Rule::unique('navires', 'nom')->ignore($ignoreId),
            ],
            'type' => [
                'required',
                'string',
                Rule::in(Navire::getShipTypes()),
            ],

            // Informations Générales (optional)
            'port_immatriculation' => 'nullable|string|max:255',
            'pavillon' => [
                'nullable',
                'string',
                Rule::in(Navire::getFlags()),
            ],

            // Identification Technique
            'indicatif_appel' => 'nullable|string|max:50',
            'numero_omi' => [
                'nullable',
                'string',
                'size:7',
                'regex:/^[0-9]{7}$/',
                Rule::unique('navires', 'numero_omi')->ignore($ignoreId),
            ],
            'mmsi' => [
                'nullable',
                'string',
                'size:9',
                'regex:/^[0-9]{9}$/',
                Rule::unique('navires', 'mmsi')->ignore($ignoreId),
            ],
            'numero_officiel' => 'nullable|string|max:100',
            'loa' => 'nullable|numeric|min:0|max:999999.99',

            // Informations du Capitaine
            'nom_capitaine' => 'nullable|string|max:255',
            'email_capitaine' => 'nullable|email|max:255',
            'telephone_capitaine' => 'nullable|string|max:50',

            // Carburants et Fluides
            'soutes' => 'nullable|numeric|min:0|max:999999.99',
            'fo' => 'nullable|numeric|min:0|max:999999.99',
            'do' => 'nullable|numeric|min:0|max:999999.99',
            'fw' => 'nullable|numeric|min:0|max:999999.99',

            // Navigation et Cargaison
            'drafts_av' => 'nullable|numeric|min:0|max:999999.99',
            'drafts_aft' => 'nullable|numeric|min:0|max:999999.99',
            'cargaison_totale' => 'nullable|numeric|min:0|max:9999999999.99',
            'cargaison_decharger' => 'nullable|numeric|min:0|max:9999999999.99',
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    private function getValidationMessages(): array
    {
        return [
            'nom.required' => 'Le nom du navire est obligatoire.',
            'nom.unique' => 'Un navire avec ce nom existe déjà.',
            'type.required' => 'Le type de navire est obligatoire.',
            'type.in' => 'Le type de navire sélectionné n\'est pas valide.',
            'pavillon.in' => 'Le pavillon sélectionné n\'est pas valide.',
            'numero_omi.size' => 'Le numéro OMI doit contenir exactement 7 chiffres.',
            'numero_omi.regex' => 'Le numéro OMI doit contenir uniquement des chiffres.',
            'numero_omi.unique' => 'Ce numéro OMI est déjà utilisé par un autre navire.',
            'mmsi.size' => 'Le MMSI doit contenir exactement 9 chiffres.',
            'mmsi.regex' => 'Le MMSI doit contenir uniquement des chiffres.',
            'mmsi.unique' => 'Ce MMSI est déjà utilisé par un autre navire.',
            'email_capitaine.email' => 'L\'adresse email du capitaine n\'est pas valide.',
            'loa.numeric' => 'La L.O.A doit être un nombre.',
            'loa.min' => 'La L.O.A doit être supérieure ou égale à 0.',
            'soutes.numeric' => 'Les soutes doivent être un nombre.',
            'fo.numeric' => 'Le FO doit être un nombre.',
            'do.numeric' => 'Le DO doit être un nombre.',
            'fw.numeric' => 'Le FW doit être un nombre.',
            'drafts_av.numeric' => 'Les drafts avant doivent être un nombre.',
            'drafts_aft.numeric' => 'Les drafts arrière doivent être un nombre.',
            'cargaison_totale.numeric' => 'La cargaison totale doit être un nombre.',
            'cargaison_decharger.numeric' => 'La cargaison à décharger doit être un nombre.',
        ];
    }
}
