<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Client;
use App\Models\Abonnement;
use App\Models\ModeleMessage;

class RelanceWhatsApp extends Model
{
    use HasFactory;

    protected $fillable = [

        'client_id',

        'abonnement_id',

        'modele_message_id',

        'date_envoi',

        'statut'

    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function abonnement()
    {
        return $this->belongsTo(Abonnement::class);
    }

    public function modeleMessage()
    {
        return $this->belongsTo(
            ModeleMessage::class,
            'modele_message_id',
            'id'
        );
    }
}