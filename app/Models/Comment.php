<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Comment extends Model{


    use HasFactory;

    protected $fillable = ['article_id', 'author_id', 'author_type', 'content'];

    public function article(){
        return $this->belongsTo(Article::class);
    }

    public function author(): MorphTo{
        return $this->morphTo();
    }

}
