<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([

            UserSeeder::class,
            ClientSeeder::class,
            RevendeurSeeder::class,
            FournisseurSeeder::class,
            AbonnementSeeder::class,
            StockSeeder::class,
            PaiementSeeder::class,
            HistoriqueRenouvellementSeeder::class,
            MouvementCreditSeeder::class,
            MouvementCreditFournisseurSeeder::class,
            NotificationSeeder::class,
            ModeleMessageSeeder::class,
            RelanceWhatsAppSeeder::class,


            PermissionSeeder::class,
            RoleSeeder::class,

        ]);
    }
}