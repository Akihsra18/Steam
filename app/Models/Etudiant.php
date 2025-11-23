<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    protected $fillable = [
        'groupe_id',
        'prenom',
        'nom',
        'courriel'
    ];

    protected $table = 'etudiants';

    public function groupes(){
        return $this->belongsTo(Groupe::class, 'groupe_id');
    }
}
