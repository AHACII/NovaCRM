<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Abonnement;
use App\Models\Notification;
use App\Models\RelanceWhatsApp;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [

        'nom',
        'prenom',
        'email',
        'ville',
        'telephone',
        'type_identifiant',
        'valeur_identifiant',
        'statut',
        'notes'

    ];

    public function abonnements()
    {
        return $this->hasMany(Abonnement::class);
    }
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
    public function relanceWhatsApps()
    {
        return $this->hasMany(RelanceWhatsApp::class);
    }
}