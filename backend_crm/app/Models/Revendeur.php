<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Abonnement;
use App\Models\MouvementCredit;

class Revendeur extends Model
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
        return $this->hasMany(MouvementCredit::class);
    }
}