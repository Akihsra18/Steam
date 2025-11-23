<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jeu extends Model
{
    protected $fillable = [
        'genre_id',
        'created_by',
        'nom',
        'developpeur',
        'photo',
        'showPhoto1',
        'showPhoto2',
        'showPhoto3',
        'showVideo',
        'description',
        'joueursSimultaneParM',
        'rating',
        'size',
        'dateDeSortie',
        'created_at'
    ];

    protected $table = 'jeux';

    public function usagers(){    
        return $this->belongsToMany(Usager::class);
    }

    public function createdBy(){
        return $this->belongsTo(User::class, 'created_by');
    }

    public function genres(){
        return $this->belongsTo(Genre::class, 'genre_id');
    }

    public function comments(){
        return $this->hasMany(Comment::class, 'jeu_id');
    }
}
