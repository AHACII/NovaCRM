<?php

namespace Database\Factories;

use App\Models\Fournisseur;
use Illuminate\Database\Eloquent\Factories\Factory;

class MouvementCreditFournisseurFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement([
            'Alimentation',
            'Déduction',
            'Correction',
        ]);

        return [

            'fournisseur_id' => Fournisseur::inRandomOrder()->first()->id,

            'type' => $type,

            'montant' => fake()->randomFloat(2, 50, 5000),

            'description' => match ($type) {
                'Alimentation' => 'Crédit ajouté au fournisseur',
                'Déduction' => 'Déduction du crédit fournisseur',
                'Correction' => 'Correction du solde fournisseur',
            },

            'date_mouvement' => fake()
                ->dateTimeBetween('-1 year', 'now')
                ->format('Y-m-d'),

        ];
    }
}