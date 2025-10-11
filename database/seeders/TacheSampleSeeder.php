<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tache;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TacheSampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Trouver ou créer un utilisateur Admin
        $admin = User::where('name', 'Admin')->first();
        if (!$admin) {
            $admin = User::first();
        }
        if (!$admin) {
            $admin = User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
            ]);
        }

        // Données fournies
        $titre = 'saisir';
        $statut = 'en_attente'; // mapping 'En attente' => 'en_attente'
        $priorite = 'normale';
        $dateAssignation = Carbon::createFromFormat('d/m/Y H:i', '10/10/2025 23:42');
        $dateEcheance = Carbon::createFromFormat('d/m/Y', '11/10/2025');
        $description = 'faite des saisi';

        // Éviter les doublons basés sur titre + employé + date_assignation
        $exists = Tache::where('titre', $titre)
            ->where('employe_id', $admin->id)
            ->where('date_assignation', $dateAssignation)
            ->exists();

        if (!$exists) {
            Tache::create([
                'titre' => $titre,
                'description' => $description,
                'statut' => $statut,
                'priorite' => $priorite,
                'date_assignation' => $dateAssignation,
                'date_echeance' => $dateEcheance,
                'employe_id' => $admin->id,
                'assigneur_id' => $admin->id,
            ]);
        }
    }
}
