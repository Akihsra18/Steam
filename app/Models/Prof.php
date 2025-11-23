<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prof extends Model
{
    protected $fillable = [
        'prenom',
        'nom',
        'courriel'
    ];

    protected $table = 'profs';

    public function profGroupe(){
        return $this->hasMany(Groupe::class, 'prof_id');
    }
}
