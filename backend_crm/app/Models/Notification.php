<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Client;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [

        'client_id',

        'titre',

        'message',

        'type',

        'lu',

        'date_notification'

    ];

    protected $casts = [

        'lu' => 'boolean',

    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}