<?php

namespace Database\Seeders;

use App\Models\RelanceWhatsApp;
use Illuminate\Database\Seeder;

class RelanceWhatsAppSeeder extends Seeder
{
    public function run(): void
    {
        RelanceWhatsApp::factory(20)->create();
    }
}