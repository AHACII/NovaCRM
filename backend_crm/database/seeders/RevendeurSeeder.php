<?php

namespace Database\Seeders;

use App\Models\Revendeur;
use Illuminate\Database\Seeder;

class RevendeurSeeder extends Seeder
{
    public function run(): void
    {
        Revendeur::factory(10)->create();
    }
}