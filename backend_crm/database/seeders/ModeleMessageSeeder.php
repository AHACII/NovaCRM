<?php

namespace Database\Seeders;

use App\Models\ModeleMessage;
use Illuminate\Database\Seeder;

class ModeleMessageSeeder extends Seeder
{
    public function run(): void
    {
        ModeleMessage::factory(10)->create();
    }
}