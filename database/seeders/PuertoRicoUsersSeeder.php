<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class PuertoRicoUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $admin   = Role::firstOrCreate(['name' => 'admin']);
        $gerente = Role::firstOrCreate(['name' => 'gerente']);
        $cajero  = Role::firstOrCreate(['name' => 'cajero']);

        // Admin
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@puertoricoica.com'],
            [
                'name' => 'Admin PuertoRicoICA',
                'password' => Hash::make('admin123'),
            ]
        );
        $adminUser->assignRole($admin);

        // Gerente
        $gerenteUser = User::firstOrCreate(
            ['email' => 'gerente@puertoricoica.com'],
            [
                'name' => 'Gerente PuertoRicoICA',
                'password' => Hash::make('gerente123'),
            ]
        );
        $gerenteUser->assignRole($gerente);

        // Cajero
        $cajeroUser = User::firstOrCreate(
            ['email' => 'cajero@puertoricoica.com'],
            [
                'name' => 'Cajero PuertoRicoICA',
                'password' => Hash::make('cajero123'),
            ]
        );
        $cajeroUser->assignRole($cajero);
    }
}