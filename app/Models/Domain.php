<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Domain extends Model{
    use HasFactory;

    protected $fillable = ['name', 'description', 'status'];


    public function opportunities()
    {
        return $this->hasMany(DomainOpportunity::class, 'domain_id');
    }

    // Relation avec les experts
    public function experts()
    {
        return $this->hasMany(DomainExpert::class, 'domain_id');
    }
    public function scopeActive($query){
        return $query->where('status', true);
    }
    public function services(){
        return $this->belongsToMany(Service::class, 'domain_services');
    }

    public function latestOpportunity() {
        return $this->hasOne(DomainOpportunity::class)->latestOfMany();
    }

    public function galleries(){
        return $this->morphMany(Gallery::class, 'galleryable');
    }

}
