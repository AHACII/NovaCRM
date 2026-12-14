<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    public function definition(): array
    {
        $prenoms = [
            'Ahmed',
            'Yassine',
            'Omar',
            'Hamza',
            'Ayoub',
            'Mehdi',
            'Zakaria',
            'Meryem',
            'Sara',
            'Aya',
            'Salma',
            'Khadija',
            'Imane',
            'Nadia',
            'Youssef',
            'Anas',
            'Bilal',
            'Soufiane',
            'Rachid',
            'Karim'
        ];

        $noms = [
            'Benali',
            'Alaoui',
            'Amrani',
            'Bennis',
            'Idrissi',
            'El Fassi',
            'Tahiri',
            'Lahlou',
            'Berrada',
            'Ziani',
            'Kabbaj',
            'Cherkaoui',
            'Skalli',
            'Tazi',
            'Benkirane',
            'Ouahbi',
            'Atmane',
            'El Alami',
            'Chraibi',
            'Mansouri'
        ];

        $villes = [
            'Oujda',
            'Casablanca',
            'Rabat',
            'Fès',
            'Marrakech',
            'Tanger',
            'Agadir',
            'Nador',
            'Meknès',
            'Tétouan'
        ];

        $prenom = fake()->randomElement($prenoms);
        $nom = fake()->randomElement($noms);

        return [

            'nom' => $nom,

            'prenom' => $prenom,

            'email' => strtolower($prenom . '.' . $nom) . fake()->unique()->numberBetween(1, 999) . '@gmail.com',

            'ville' => fake()->randomElement($villes),

            'telephone' => '06' . fake()->numerify('########'),

            'type_identifiant' => fake()->randomElement([
                'MAC',
                'M3U',
                'Sans appareil',
            ]),

            'valeur_identifiant' => fake()->macAddress(),

            'statut' => 'Actif',

            'notes' => fake()->sentence(),

        ];
    }
}
