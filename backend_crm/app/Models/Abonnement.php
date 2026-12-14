<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Paiement;
use App\Models\HistoriqueRenouvellement;
use App\Models\RelanceWhatsApp;

class Abonnement extends Model
{
    use HasFactory;

    protected $fillable = [

        'reference',
        'type',
        'date_debut',
        'date_fin',
        'cout',
        'prix',
        'statut',

        'client_id',
        'revendeur_id',
        'fournisseur_id'

    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function revendeur()
    {
        return $this->belongsTo(Revendeur::class);
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    public function historiqueRenouvellements()
    {
        return $this->hasMany(HistoriqueRenouvellement::class);
    }
    public function relanceWhatsApps()
    {
        return $this->hasMany(RelanceWhatsApp::class);
    }
}