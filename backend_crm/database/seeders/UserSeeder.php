<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@crm.com'],
            [
                'nom' => 'Admin',
                'prenom' => 'System',
                'password' => Hash::make('admin123'),
                'role' => 'Administrateur',
                'actif' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'gestionnaire@crm.com'],
            [
                'nom' => 'Gestionnaire',
                'prenom' => 'System',
                'password' => Hash::make('gestionnaire123'),
                'role' => 'Gestionnaire',
                'actif' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'commercial@crm.com'],
            [
                'nom' => 'Commercial',
                'prenom' => 'System',
                'password' => Hash::make('commercial123'),
                'role' => 'Commercial',
                'actif' => true,
            ]
        );
    }
}