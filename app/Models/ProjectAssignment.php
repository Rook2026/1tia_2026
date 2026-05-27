<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectAssignment extends Model{

    protected $fillable = [
        'project_id', 'expert_id', 'team_id', 'status', 'deadline'
    ];

    public function project(){
        return $this->belongsTo(Project::class);
    }

    public function expert(){
        return $this->belongsTo(Expert::class);
    }

    public function team(){
        return $this->belongsTo(Team::class);
    }



}
