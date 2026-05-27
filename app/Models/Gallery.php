<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'image',
        'galleryable_id',
        'galleryable_type',
        'status'
    ];

    public function galleryable()
    {
        return $this->morphTo();
    }
}
