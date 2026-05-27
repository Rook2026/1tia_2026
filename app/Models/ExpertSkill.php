<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpertSkill extends Model
{
    protected $table = 'expert_skills';

    // facultatif: autoriser certaines colonnes
    protected $fillable = ['expert_id', 'skill_id'];
}
