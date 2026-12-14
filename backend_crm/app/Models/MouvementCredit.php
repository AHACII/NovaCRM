<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Revendeur;

class MouvementCredit extends Model
{
    use HasFactory;

    protected $fillable = [

        'revendeur_id',

        'type',

        'montant',

        'description',

        'date_mouvement'

    ];

    public function revendeur()
    {
        return $this->belongsTo(Revendeur::class);
    }
}