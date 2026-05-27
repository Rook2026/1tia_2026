<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;

class Team extends Model{


    protected $fillable = [
        'name',
        'leader_id',
        'category_id',
        'status'
    ];


    public function experts(){
        return $this->belongsToMany(Expert::class, 'team_experts') // Table pivot
                    ->withPivot('role') // Récupérer le champ 'role' du pivot
                    ->withTimestamps(); // Inclure les timestamps de la table pivot
    }

    public function leader(){
        return $this->belongsTo(Expert::class, 'leader_id'); // 'leader_id' est la clé étrangère dans la table teams
    }

    public function projects(){
        return $this->belongsToMany(Project::class, 'project_assignments')
                    ->withTimestamps();
    }

    // public function reviews(){
    //     return $this->hasMany(TeamReview::class);
    // }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }


     public function registerView(){
        $sessionUserId = Session::get('user_id'); // ID de l'utilisateur depuis la session
        $sessionUserType = Session::get('user_type'); // Type de l'utilisateur depuis la session
        // Vérifier si l'utilisateur a déjà vu l'article aujourd'hui
        $existingView = View::where('viewable_type', self::class)
            ->where('viewable_id', $this->id)
            ->when($sessionUserId, fn($query) =>
                $query->where('viewer_id', $sessionUserId)
                    ->where('viewer_type', $sessionUserType))
            ->when(!$sessionUserId, fn($query) => $query->where('ip', request()->ip()))
            ->whereDate('created_at', now()->toDateString())
            ->exists();

        if (!$existingView) {
            View::create([
                'viewable_type' => self::class,
                'viewable_id' => $this->id,
                'viewer_type' => $sessionUserId ? $sessionUserType : null,
                'viewer_id' => $sessionUserId ?: null,
                'ip' => $sessionUserId ? null : request()->ip(), // Si non connecté, stocker l'IP
            ]);
        }
    }

}
