<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Abonnement;
use App\Models\MouvementCreditFournisseur;

class Fournisseur extends Model
{
    use HasFactory;

    protected $fillable = [

        'nom',
        'email',
        'telephone',
        'credit_disponible'

    ];
    public function abonnements()
    {
        return $this->hasMany(Abonnement::class);
    }

    public function mouvementCredits()
    {
        return $this->hasMany(MouvementCreditFournisseur::class);
    }
    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }
}
