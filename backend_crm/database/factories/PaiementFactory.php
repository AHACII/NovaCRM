<?php

namespace Database\Factories;

use App\Models\Abonnement;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaiementFactory extends Factory
{
    public function definition(): array
    {
        return [

            'abonnement_id' => Abonnement::inRandomOrder()->first()->id,

            'montant' => fake()->randomFloat(2, 100, 5000),

            'mode_paiement' => fake()->randomElement([
                'Espèces',
                'Carte bancaire',
                'Virement',
                'PayPal'
            ]),

            'reference' => fake()->unique()->bothify('PAY-#####'),

            'date_paiement' => fake()
                ->dateTimeBetween('-1 year', 'now')
                ->format('Y-m-d'),

            'statut' => fake()->randomElement([
                'Validé',
                'En attente',
                'Annulé',
                'Remboursé'
            ]),

        ];
    }
}