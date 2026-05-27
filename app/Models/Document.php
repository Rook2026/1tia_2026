<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model{

    protected $fillable = ['name', 'path', 'type', 'user_id', 'user_type'];

    public function user(){
        return $this->morphTo();
    }
}
