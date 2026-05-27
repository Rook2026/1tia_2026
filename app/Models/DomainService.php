<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DomainService extends Model{
    public function domains(){
        return $this->belongsToMany(Domain::class, 'domain_services');
    }
}
