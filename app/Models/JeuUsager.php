<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JeuUsager extends Model
{
    protected $fillable = [
        'usager_id',
        'jeu_id',
        'created_at'
    ];

    protected $table = 'jeu_usager';
}
