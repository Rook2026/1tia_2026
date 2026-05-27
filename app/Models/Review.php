<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model {
    protected $fillable = [
        'rating',
        'comment',
    ];
    // Relation polymorphe vers la cible (expert, team, platform...)
    public function reviewable(){
        return $this->morphTo();
    }
    // Relation polymorphe vers l’auteur (client, expert, admin...)
    public function reviewer(){
        return $this->morphTo();
    }
}
