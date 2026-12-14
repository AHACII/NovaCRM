<?php

namespace App\Models;
use App\Models\Abonnement;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriqueRenouvellement extends Model
{
    use HasFactory;

    protected $fillable = [

        'abonnement_id',
        'date_renouvellement',
        'ancienne_date_fin',
        'nouvelle_date_fin',
        'montant'

    ];

    public function abonnement()
    {
        return $this->belongsTo(Abonnement::class);
    }
}