<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\RelanceWhatsApp;

class ModeleMessage extends Model
{
    use HasFactory;

    protected $fillable = [

        'nom',

        'contenu'

    ];
    public function relanceWhatsApps()
    {
        return $this->hasMany(RelanceWhatsApp::class);
    }
}