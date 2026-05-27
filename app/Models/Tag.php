<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model{

    use HasFactory;
    
    protected $fillable = [
        'name', 'slug', 'description', 'status'
    ];

    // Définir la relation many-to-many avec Article
    public function articles(){
        return $this->belongsToMany(Article::class);
    }

}
