<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ModeleMessageFactory extends Factory
{
    public function definition(): array
    {
        return [

            'nom' => fake()->randomElement([
                'Relance J-7',
                'Relance J-3',
                'Relance J-1',
                'Confirmation paiement',
                'Bienvenue'
            ]),

            'contenu' => fake()->paragraph(),

        ];
    }
}