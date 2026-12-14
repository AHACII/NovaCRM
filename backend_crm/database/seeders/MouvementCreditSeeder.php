<?php

namespace Database\Seeders;

use App\Models\MouvementCredit;
use Illuminate\Database\Seeder;

class MouvementCreditSeeder extends Seeder
{
    public function run(): void
    {
        MouvementCredit::factory(20)->create();
    }
}