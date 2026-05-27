<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Domain;

class DomainExpert extends Model{

    use HasFactory;

    protected $fillable = ['domain_id', 'name'];

    /**
     * Relation avec le domaine.
     */
    public function domain()
    {
        return $this->belongsTo(Domain::class);
    }

}
