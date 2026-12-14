<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $fillable = [
        'fournisseur_id',
        'type',
        'cout',
        'prix',
        'quantite_stock',
    ];

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }
}