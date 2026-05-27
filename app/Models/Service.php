<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model{

    use HasFactory;

    protected $fillable = ['domain_id', 'name', 'description', 'type', 'status'];

    public function domain(){
        return $this->belongsTo(Domain::class);
    }

    
    public function domains(){
        return $this->belongsToMany(Domain::class, 'domain_services');
    }

}
