<?php

namespace Database\Seeders;

use App\Models\Stock;
use Illuminate\Database\Seeder;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        Stock::create([
            'fournisseur_id' => 1,
            'type' => 'Netflix',
            'cout' => 20,
            'prix' => 60,
            'quantite_stock' => 50,
        ]);

        Stock::create([
            'fournisseur_id' => 1,
            'type' => 'Spotify',
            'cout' => 18,
            'prix' => 55,
            'quantite_stock' => 30,
        ]);

        Stock::create([
            'fournisseur_id' => 2,
            'type' => 'Disney+',
            'cout' => 28,
            'prix' => 75,
            'quantite_stock' => 25,
        ]);

        Stock::create([
            'fournisseur_id' => 2,
            'type' => 'IPTV',
            'cout' => 15,
            'prix' => 45,
            'quantite_stock' => 100,
        ]);

        Stock::create([
            'fournisseur_id' => 3,
            'type' => 'Office 365',
            'cout' => 35,
            'prix' => 90,
            'quantite_stock' => 20,
        ]);

        Stock::create([
            'fournisseur_id' => 3,
            'type' => 'Antivirus',
            'cout' => 12,
            'prix' => 40,
            'quantite_stock' => 80,
        ]);
    }
}