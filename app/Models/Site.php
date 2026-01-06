<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    // Hier geef je aan welke velden via Site::create ingevuld mogen worden
    protected $fillable = [
        'name',
        'url',
        'is_online',
        'last_checked_at'
    ];

    // Dit zorgt ervoor dat last_checked_at een echt datum-object is
    protected $casts = [
        'last_checked_at' => 'datetime',
        'is_online' => 'boolean',
    ];
}
