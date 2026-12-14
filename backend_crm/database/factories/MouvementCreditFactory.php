<?php

namespace Database\Factories;

use App\Models\Revendeur;
use Illuminate\Database\Eloquent\Factories\Factory;

class MouvementCreditFactory extends Factory
{
    public function definition(): array
{
    $type = fake()->randomElement([
        'Recharge',
        'Débit',
        'Correction',
    ]);

    return [

        'revendeur_id' => Revendeur::inRandomOrder()->first()->id,

        'type' => $type,

        'montant' => fake()->randomFloat(2, 50, 5000),

        'description' => match ($type) {
            'Recharge' => 'Crédit ajouté au revendeur',
            'Débit' => 'Déduction du crédit revendeur',
            'Correction' => 'Correction du solde revendeur',
        },

        'date_mouvement' => fake()
            ->dateTimeBetween('-1 year', 'now')
            ->format('Y-m-d'),

    ];
}
}