<?php

namespace App\Services;

use App\Models\ModeleMessage;

class ModeleMessageService extends BaseService
{
    public function __construct(ModeleMessage $modeleMessage)
    {
        parent::__construct($modeleMessage);
    }
}