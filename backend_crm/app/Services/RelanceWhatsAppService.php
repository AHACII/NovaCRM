<?php

namespace App\Services;

use App\Models\RelanceWhatsApp;

class RelanceWhatsAppService extends BaseService
{
    public function __construct(RelanceWhatsApp $relanceWhatsApp)
    {
        parent::__construct($relanceWhatsApp);
    }

    public function getAll()
    {
        return RelanceWhatsApp::with([
            'client',
            'abonnement',
            'modeleMessage',
        ])->get();
    }

    public function getById(int $id)
    {
        return RelanceWhatsApp::with([
            'client',
            'abonnement',
            'modeleMessage',
        ])->findOrFail($id);
    }
}