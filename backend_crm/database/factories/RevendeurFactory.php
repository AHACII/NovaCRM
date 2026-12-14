<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RevendeurFactory extends Factory
{
    public function definition(): array
    {
        $revendeurs = [
            'Atlas Informatique',
            'Oriental Tech',
            'Maghreb Soft',
            'Smart IT Maroc',
            'Vision Informatique',
            'Digital Services',
            'Info Plus',
            'Tech Solutions',
            'Atlas Computer',
            'Oujda Digital',
            'Rabat Systems',
            'Casablanca Tech',
            'Fès Informatique',
            'Marrakech Digital',
            'Tanger Solutions'
        ];

        $nom = fake()->unique()->randomElement($revendeurs);

        return [

            'nom' => $nom,

            'email' => strtolower(str_replace(' ', '', $nom)).'@gmail.com',

            'telephone' => '06'.fake()->numerify('########'),

            'credit_disponible' => fake()->randomFloat(2, 5000, 150000),

        ];
    }
}