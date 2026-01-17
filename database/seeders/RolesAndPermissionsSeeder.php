<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 🔐 PERMISOS
        $permissions = [
            'view dashboard',
            'manage users',
            'manage products',
            'manage categories',
            'manage orders',
            'view commissions',
            'view reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 👑 ROLES
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $cashier = Role::firstOrCreate(['name' => 'cashier']);

        // 🔗 ASIGNAR PERMISOS
        $admin->givePermissionTo(Permission::all());

        $manager->givePermissionTo([
            'view dashboard',
            'view commissions',
            'view reports',
        ]);

        $cashier->givePermissionTo([
            'view dashboard',
            'manage orders',
        ]);
    }
}