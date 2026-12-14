<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FournisseurFactory extends Factory
{
    public function definition(): array
    {
        $fournisseurs = [
            'Microsoft',
            'Adobe',
            'Autodesk',
            'Kaspersky',
            'ESET',
            'Bitdefender',
            'Acronis',
            'Veeam',
            'VMware',
            'Cisco',
            'Fortinet',
            'Sophos',
            'Oracle',
            'JetBrains',
            'TeamViewer'
        ];

        $nom = fake()->unique()->randomElement($fournisseurs);

        return [

            'nom' => $nom,

            'email' => strtolower(str_replace(' ', '', $nom)).'@gmail.com',

            'telephone' => '05'.fake()->numerify('########'),

            'credit_disponible' => fake()->randomFloat(2, 5000, 100000),

        ];
    }
}