<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use Carbon\Carbon;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = [
            [
                'matricule' => 'EMP001',
                'nom' => 'Diallo',
                'prenom' => 'Mamadou',
                'email' => 'mamadou.diallo@marineagencie.com',
                'telephone' => '77 123 45 67',
                'date_naissance' => '1990-05-15',
                'date_arrivee' => '2020-01-15',
                'salaire_base' => 450000,
                'statut' => true,
                'actif' => true,
            ],
            [
                'matricule' => 'EMP002',
                'nom' => 'Fall',
                'prenom' => 'Aissatou',
                'email' => 'aissatou.fall@marineagencie.com',
                'telephone' => '76 234 56 78',
                'date_naissance' => '1985-08-20',
                'date_arrivee' => '2019-03-10',
                'salaire_base' => 500000,
                'statut' => true,
                'actif' => true,
            ],
            [
                'matricule' => 'EMP003',
                'nom' => 'Ndiaye',
                'prenom' => 'Ibrahima',
                'email' => 'ibrahima.ndiaye@marineagencie.com',
                'telephone' => '78 345 67 89',
                'date_naissance' => '1992-12-03',
                'date_arrivee' => '2021-06-01',
                'salaire_base' => 400000,
                'statut' => true,
                'actif' => true,
            ],
            [
                'matricule' => 'EMP004',
                'nom' => 'Sow',
                'prenom' => 'Fatou',
                'email' => 'fatou.sow@marineagencie.com',
                'telephone' => '77 456 78 90',
                'date_naissance' => '1988-04-12',
                'date_arrivee' => '2018-09-15',
                'salaire_base' => 550000,
                'statut' => true,
                'actif' => true,
            ],
            [
                'matricule' => 'EMP005',
                'nom' => 'Ba',
                'prenom' => 'Ousmane',
                'email' => 'ousmane.ba@marineagencie.com',
                'telephone' => '76 567 89 01',
                'date_naissance' => '1987-11-25',
                'date_arrivee' => '2017-12-01',
                'salaire_base' => 600000,
                'statut' => true,
                'actif' => true,
            ]
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}