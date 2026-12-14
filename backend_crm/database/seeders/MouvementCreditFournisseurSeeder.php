<?php

namespace Database\Seeders;

use App\Models\MouvementCreditFournisseur;
use Illuminate\Database\Seeder;

class MouvementCreditFournisseurSeeder extends Seeder
{
    public function run(): void
    {
        MouvementCreditFournisseur::factory(20)->create();
    }
}