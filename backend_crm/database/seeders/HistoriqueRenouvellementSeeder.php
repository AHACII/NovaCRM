<?php

namespace Database\Seeders;

use App\Models\Abonnement;
use App\Models\HistoriqueRenouvellement;
use Illuminate\Database\Seeder;

class HistoriqueRenouvellementSeeder extends Seeder
{
    public function run(): void
    {
        Abonnement::all()->each(function ($abonnement) {

            
            $nombreRenouvellements = rand(0, 3);

            if ($nombreRenouvellements === 0) {
                return;
            }

            $dateFin = now()->subMonths($nombreRenouvellements);

            for ($i = 0; $i < $nombreRenouvellements; $i++) {

                $ancienneDate = $dateFin->copy();

                $nouvelleDate = $ancienneDate->copy()->addMonth();

                HistoriqueRenouvellement::create([

                    'abonnement_id' => $abonnement->id,

                    'date_renouvellement' => $ancienneDate,

                    'ancienne_date_fin' => $ancienneDate,

                    'nouvelle_date_fin' => $nouvelleDate,

                    'montant' => $abonnement->prix,

                ]);

                $dateFin = $nouvelleDate;
            }
        });
    }
}