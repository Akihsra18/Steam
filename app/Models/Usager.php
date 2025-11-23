<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usager extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'email',
        'password',
        'nomUsager',
        'nom',
        'prenom',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $table = 'usagers';

    public function commentUsager(){
        return $this->hasMany(Comment::class, 'usager_id');
    }

    public function jeux(){
        return $this->belongsToMany(Jeu::class);
    }

    public function hasCreated(){
        return $this->hasMany(Jeu::class, 'created_by');
    }
}
