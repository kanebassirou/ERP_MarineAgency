<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Nettoyer le cache des permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // --- Permissions liées aux employés
        Permission::create(['name' => 'create employees', 'guard_name' => 'web']);
        Permission::create(['name' => 'edit employees', 'guard_name' => 'web']);
        Permission::create(['name' => 'delete employees', 'guard_name' => 'web']);

        // --- Permissions globales
        Permission::create(['name' => 'access all modules', 'guard_name' => 'web']);
        Permission::create(['name' => 'validate actions', 'guard_name' => 'web']);
        Permission::create(['name' => 'view reports', 'guard_name' => 'web']);

        // --- Permissions comptables
        Permission::create(['name' => 'create invoices', 'guard_name' => 'web']);
        Permission::create(['name' => 'create quotes', 'guard_name' => 'web']);
        Permission::create(['name' => 'create payments', 'guard_name' => 'web']);

        // --- Permissions stock
        Permission::create(['name' => 'access stock', 'guard_name' => 'web']);
        Permission::create(['name' => 'manage stock', 'guard_name' => 'web']);
        Permission::create(['name' => 'view stock history', 'guard_name' => 'web']);

        // --- Permissions lecture seule
        Permission::create(['name' => 'read only', 'guard_name' => 'web']);

        // --- Rôles et attribution des permissions

        // Administrateur
        $admin = Role::create(['name' => 'Administrateur', 'guard_name' => 'web']);
        $admin->givePermissionTo(Permission::all());

        // Assistant
        $assistant = Role::create(['name' => 'Assistant', 'guard_name' => 'web']);
        $assistant->givePermissionTo([
            'access all modules',
            'create invoices',
            'create quotes',
            'create payments',
            'view reports',
        ]);

        // Comptable
        $comptable = Role::create(['name' => 'Comptable', 'guard_name' => 'web']);
        $comptable->givePermissionTo([
            'access all modules',
            'create invoices',
            'create quotes',
            'create payments',
            'view reports',
        ]);

        // Magasinier
        $magasinier = Role::create(['name' => 'Magasinier', 'guard_name' => 'web']);
        $magasinier->givePermissionTo([
            'access stock',
            'manage stock',
            'view stock history',
        ]);

        // Partenaire (lecture seule)
        $viewer = Role::create(['name' => 'Partenaire', 'guard_name' => 'web']);
        $viewer->givePermissionTo(['read only']);
    }
}
