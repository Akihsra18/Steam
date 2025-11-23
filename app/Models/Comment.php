<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'usager_id', 'jeu_id', 'comment', 'created_at'
    ];

    protected $table = 'comments';

    public function commentJeu(){
        return $this->belongsTo(Jeu::class, 'jeu_id');
    }

    public function commentUsager(){
        return $this->belongsTo(Usager::class, 'usager_id');
    }
}
