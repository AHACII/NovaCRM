<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Abonnement;

class AbonnementSeeder extends Seeder
{
    public function run(): void
    {
        Abonnement::factory(20)->create();
    }
}