<?php

namespace App\Services;

use App\Models\HistoriqueRenouvellement;

class HistoriqueRenouvellementService extends BaseService
{
    public function __construct(HistoriqueRenouvellement $historiqueRenouvellement)
    {
        parent::__construct($historiqueRenouvellement);
    }

    public function getByAbonnement(int $abonnementId)
    {
        return $this->model
            ->where('abonnement_id', $abonnementId)
            ->orderByDesc('date_renouvellement')
            ->get();
    }
}