<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    \App\Models\User::firstOrCreate(
        ['email' => 'edwar@gmail'],
        [
            'name' => 'Admin',
            'password' => bcrypt('28mayo2002'),
            'role' => 'admin'
        ]
    );
}

}