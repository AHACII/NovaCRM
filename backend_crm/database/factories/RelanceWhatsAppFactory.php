<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Abonnement;
use App\Models\ModeleMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

class RelanceWhatsAppFactory extends Factory
{
    public function definition(): array
    {
        return [

            'client_id' => Client::inRandomOrder()->first()->id,

            'abonnement_id' => Abonnement::inRandomOrder()->first()->id,

            'modele_message_id' => ModeleMessage::inRandomOrder()->first()->id,

            'date_envoi' => fake()
                ->dateTimeBetween('-1 year', 'now'),

            'statut' => fake()->randomElement([
                'Envoyé',
                'En attente',
                'Échec'
            ]),

        ];
    }
}