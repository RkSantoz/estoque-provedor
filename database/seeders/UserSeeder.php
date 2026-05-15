<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@provedor.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'active' => true,
        ]);

        User::create([
            'name' => 'Técnico',
            'email' => 'tecnico@provedor.com',
            'password' => bcrypt('password123'),
            'role' => 'operator',
            'active' => true,
        ]);
    }
}