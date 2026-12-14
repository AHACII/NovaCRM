<?php

namespace App\Services;

use App\Models\Abonnement;
use App\Models\HistoriqueRenouvellement;

use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use Exception;

class AbonnementService extends BaseService
{
    public function __construct(Abonnement $abonnement)
    {
        parent::__construct($abonnement);
    }

    public function getAll()
    {
        return Abonnement::with([
            'client:id,nom',
            'revendeur:id,nom',
            'fournisseur:id,nom',
        ])->get();
    }

    public function getById(int $id)
    {
        return Abonnement::with([
            'client:id,nom',
            'revendeur:id,nom',
            'fournisseur:id,nom',
        ])->findOrFail($id);
    }

    public function renouveler(int $id, array $data)
    {
        $abonnement = $this->model->findOrFail($id);

        HistoriqueRenouvellement::create([
            'abonnement_id' => $abonnement->id,
            'date_renouvellement' => now()->toDateString(),
            'ancienne_date_fin' => $abonnement->date_fin,
            'nouvelle_date_fin' => $data['date_fin'],
            'montant' => $abonnement->prix,
        ]);

        $abonnement->update([
            'date_fin' => $data['date_fin'],
        ]);

        return $abonnement->fresh([
            'client:id,nom',
            'revendeur:id,nom',
            'fournisseur:id,nom',
        ]);
    }
}
