<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Abonnement;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [

        'abonnement_id',

        'montant',

        'mode_paiement',

        'reference',

        'date_paiement',

        'statut'

    ];

    public function abonnement()
    {
        return $this->belongsTo(Abonnement::class);
    }
}