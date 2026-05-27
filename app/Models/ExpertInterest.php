<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpertInterest extends Model {
    protected $table = 'expert_interests';
    protected $fillable = ['expert_id', 'interest_id'];
}
