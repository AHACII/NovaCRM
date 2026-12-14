<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Fournisseur;
use App\Models\Revendeur;
use Illuminate\Database\Eloquent\Factories\Factory;

class AbonnementFactory extends Factory
{
    public function definition(): array
    {
        $dateDebut = fake()
            ->dateTimeBetween('-1 year', 'now');

        $dateFin = (clone $dateDebut)
            ->modify('+' . rand(1, 12) . ' months');
        return [

            'reference' => fake()->unique()->bothify('ABO-#####'),

            'type' => fake()->randomElement([
                'IPTV',
                'Netflix',
                'Spotify',
                'Disney+'
            ]),

            'date_debut' => $dateDebut->format('Y-m-d'),

            'date_fin' => $dateFin->format('Y-m-d'),

            'cout' => fake()->randomFloat(2, 50, 500),

            'prix' => fake()->randomFloat(2, 100, 1000),

            'statut' => fake()->randomElement([
                'Actif',
                'Expiré',
                'Suspendu'
            ]),

            'client_id' => Client::inRandomOrder()->first()->id,

            'revendeur_id' => Revendeur::inRandomOrder()->first()->id,

            'fournisseur_id' => Fournisseur::inRandomOrder()->first()->id,

        ];
    }
}