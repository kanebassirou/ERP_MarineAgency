<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // --- Permissions liées aux employés
        Permission::create(['name' => 'create employees']);
        Permission::create(['name' => 'edit employees']);
        Permission::create(['name' => 'delete employees']);

        // --- Permissions globales
        Permission::create(['name' => 'access all modules']);
        Permission::create(['name' => 'validate actions']);
        Permission::create(['name' => 'view reports']);

        // --- Permissions comptables
        Permission::create(['name' => 'create invoices']);
        Permission::create(['name' => 'create quotes']);
        Permission::create(['name' => 'create payments']);

        // --- Permissions stock
        Permission::create(['name' => 'access stock']);
        Permission::create(['name' => 'manage stock']); // create/update in/out
        Permission::create(['name' => 'view stock history']);

        // --- Permissions lecture seule
        Permission::create(['name' => 'read only']);

        // --- Rôles et attribution des permissions

        // Administrateur
        $admin = Role::create(['name' => 'Administrateur']);
        $admin->givePermissionTo([
            'create employees',
            'edit employees',
            'delete employees',
            'access all modules',
            'validate actions',
            'view reports',
            'create invoices',
            'create quotes',
            'create payments',
            'access stock',
            'manage stock',
            'view stock history',
            'read only',
        ]);

        // Assistant / Comptable
        $assistant = Role::create(['name' => 'Assistant']);
        $assistant->givePermissionTo([
            'access all modules',
            'create invoices',
            'create quotes',
            'create payments',
            'view reports',
        ]);

        // Magasinier
        $magasinier = Role::create(['name' => 'Magasinier']);
        $magasinier->givePermissionTo([
            'access stock',
            'manage stock',
            'view stock history',
        ]);

        // Lecture seule
        $viewer = Role::create(['name' => 'Lecture seule']);
        $viewer->givePermissionTo([
            'read only',
        ]);
    }
}
