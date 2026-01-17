<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
public function run()
{
    \App\Models\Role::insert([
        ['name' => 'admin', 'description' => 'Control total del sistema'],
        ['name' => 'gerente', 'description' => 'Supervisa areas e informes'],
        ['name' => 'cajero', 'description' => 'Gestiona ordenes y atiende clientes'],
    ]);
}

}