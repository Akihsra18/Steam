<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    public function genreJeu(){
        return $this->hasMany(Jeu::class, 'genre_id');
    }
}
