<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationFactory extends Factory
{
    public function definition(): array
    {
        return [

            'client_id' => Client::inRandomOrder()->first()->id,

            'titre' => fake()->randomElement([
                'Paiement reçu',
                'Abonnement expiré',
                'Renouvellement effectué',
                'Nouvelle notification',
                'Abonnement bientôt expiré',
            ]),

            'message' => fake()->randomElement([
                'Le paiement du client a été enregistré.',
                'Un abonnement arrive à expiration.',
                'Le renouvellement a été effectué avec succès.',
                'Veuillez vérifier les informations du client.',
                'Une action est requise.',
            ]),

            'type' => fake()->randomElement([
                'Expiration',
                'Paiement',
                'Renouvellement',
                'Information'
            ]),

            'lu' => fake()->boolean(),

            'date_notification' => fake()->dateTimeBetween('-30 days', 'now'),

        ];
    }
}