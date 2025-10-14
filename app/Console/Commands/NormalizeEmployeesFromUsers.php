<?php

namespace App\Console\Commands;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NormalizeEmployeesFromUsers extends Command
{
    protected $signature = 'employees:normalize {--regen-matricule : Regénérer le matricule si manquant ou demandé}';
    protected $description = "Normaliser prénom/nom/email des employés depuis les utilisateurs liés (supprime 'Connecté', corrige les champs vides); option pour régénérer le matricule.";

    public function handle(): int
    {
        $regenMatricule = (bool)$this->option('regen-matricule');
        $updated = 0; $skipped = 0;

        $users = User::query()->whereNotNull('employe_id')->get();
        foreach ($users as $user) {
            /** @var Employee|null $emp */
            $emp = Employee::find($user->employe_id);
            if (!$emp) { $skipped++; continue; }

            $original = [
                'prenom' => $emp->prenom,
                'nom' => $emp->nom,
                'email' => $emp->email,
                'matricule' => $emp->matricule,
            ];

            // Déterminer prénom/nom à partir de user->name ou, à défaut, de l'email
            [$prenom, $nom] = $this->splitName($user->name, $user->email);

            $needsNameFix = false;
            if (empty($emp->prenom) || strtolower($emp->prenom) === 'utilisateur') {
                $emp->prenom = $prenom;
                $needsNameFix = true;
            }
            if (empty($emp->nom) || strtolower($emp->nom) === 'connecté' || strtolower($emp->nom) === 'connecte') {
                $emp->nom = $nom;
                $needsNameFix = true;
            }

            // Email manquant -> prendre celui du user
            if (empty($emp->email) && !empty($user->email)) {
                $emp->email = $user->email;
            }

            // Renseigner une date d'arrivée par défaut si absente
            if (empty($emp->date_arrivee)) {
                $emp->date_arrivee = now()->toDateString();
            }

            // Regénération du matricule si demandé ou manquant
            if ($regenMatricule || empty($emp->matricule)) {
                $emp->matricule = $this->generateMatricule($emp->prenom, $emp->nom);
            }

            // Sauver si changé
            if ($emp->isDirty()) {
                $emp->save();
                $updated++;
                $this->info(sprintf('MAJ employé #%d -> %s %s (%s) matricule=%s', $emp->id, $emp->prenom, $emp->nom, $emp->email, $emp->matricule));
            } else {
                $skipped++;
            }
        }

        $this->line("Terminé: {$updated} mis à jour, {$skipped} inchangés.");
        return self::SUCCESS;
    }

    private function splitName(?string $rawName, ?string $email): array
    {
        $rawName = trim((string)($rawName ?? ''));
        if ($rawName === '' && $email) {
            $local = explode('@', $email)[0] ?? '';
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
            }
        }
        return [$prenom, $nom];
    }

    private function generateMatricule(string $prenom, string $nom): string
    {
        $label = trim($prenom . ' ' . $nom);
        if ($label === '') { $label = $prenom ?: 'EMP'; }
        $base = strtoupper(Str::slug($label, ''));
        $prefix = $base ? substr($base, 0, 8) : 'EMP';
        for ($i = 0; $i < 20; $i++) {
            $candidate = $prefix . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
            if (!Employee::where('matricule', $candidate)->exists()) {
                return $candidate;
            }
        }
        return 'EMP' . strtoupper(Str::random(6));
    }
}
