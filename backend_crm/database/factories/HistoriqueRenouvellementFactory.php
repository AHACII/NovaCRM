<?php

namespace Database\Factories;

use App\Models\Abonnement;
use Illuminate\Database\Eloquent\Factories\Factory;

class HistoriqueRenouvellementFactory extends Factory
{
    public function definition(): array
    {
        $ancienneDate = fake()->dateTimeBetween('-6 months', 'now');

        $nouvelleDate = (clone $ancienneDate)->modify('+1 month');

        return [

            'abonnement_id' => Abonnement::inRandomOrder()->first()->id,

            'date_renouvellement' => $ancienneDate->format('Y-m-d'),

            'ancienne_date_fin' => $ancienneDate->format('Y-m-d'),

            'nouvelle_date_fin' => $nouvelleDate->format('Y-m-d'),

            'montant' => fake()->randomFloat(2, 100, 1000),

        ];
    }
}