<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OldUsername extends Model
{
    protected $fillable = ['expert_id', 'old_username', 'changed_at'];

    public $timestamps = false;

    public function expert()
    {
        return $this->belongsTo(Expert::class);
    }
}
