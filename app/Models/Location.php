<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model{
    protected $fillable = [
        'name',
        'details',
        'address',
        'phone',
        'email',
        'map_link',
        'status'
    ];
}
