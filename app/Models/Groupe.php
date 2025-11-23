<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Groupe extends Model
{
    protected $fillable = [
        'prof_id',
        'numero'
    ];

    protected $table = 'groupes';

    public function groupeProf(){
        return $this->belongsTo(Prof::class, 'prof_id');
    }

    public function groupeEtudiant(){
        return $this->hasMany(Etudiant::class, 'groupe_id');
    }
}
