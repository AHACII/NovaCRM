<?php

namespace App\Services;

use App\Models\MouvementCredit;

class MouvementCreditService extends BaseService
{
    public function __construct(MouvementCredit $mouvementCredit)
    {
        parent::__construct($mouvementCredit);
    }
}