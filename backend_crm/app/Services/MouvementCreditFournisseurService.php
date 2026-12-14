<?php

namespace App\Services;

use App\Models\MouvementCreditFournisseur;

class MouvementCreditFournisseurService extends BaseService
{
    public function __construct(MouvementCreditFournisseur $mouvementCreditFournisseur)
    {
        parent::__construct($mouvementCreditFournisseur);
    }
}