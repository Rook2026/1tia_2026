<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;


class Expert extends Model{

    use HasFactory;

    protected static function booted()
    {
        static::creating(function ($expert) {
            if (empty($expert->identifier)) {
                $slug = Str::slug($expert->firstname . '-' . $expert->lastname);
                $uniqueSuffix = Str::random(4);
                $expert->identifier = $slug . '-' . $uniqueSuffix;
            }
        });
    }


    // Déclare les attributs mass-assignable (les champs qui peuvent être assignés via des requêtes de type 'create' ou 'update')
    protected $fillable = [
        'lastname',
        'firstname',
        'username',
        'email',
        'password',
        'phone',
        'bio',
        'profession',
        'level',
        'experience_years',
        'status',
        'country',
        'gender',
        'address',
        'religion',
        'email_code',
        'email_code_expires_at',
        'resend_time',
        'image',
        'identifier',
        'email_verified_at'
    ];

    public function projects(){
        return $this->hasManyThrough(
            Project::class,
            ProjectAssignment::class,
            'expert_id',   // Foreign key on ProjectAssignment
            'id',          // Foreign key on Project
            'id',          // Local key on Expert
            'project_id'   // Local key on ProjectAssignment
        );
    }
    public function teamProjects(){
        return Project::whereIn('id', function($query) {
            $query->select('project_id')
                ->from('project_assignments')
                ->whereIn('team_id', function($sub) {
                    $sub->select('team_id')
                        ->from('team_experts')
                        ->where('expert_id', $this->id);
                });
        })->distinct();
    }
    public function allProjects() {
        $direct = $this->projects()->pluck('projects.id'); // utiliser la méthode, pas la propriété
        $team = $this->teamProjects()->pluck('id');
        return Project::whereIn('id', $direct->merge($team)->unique());
    }



    public function teams(){
        return $this->belongsToMany(Team::class, 'team_experts') // Table pivot
                    ->withPivot('role')
                    ->withTimestamps();
    }

    public function articles(){
        return $this->hasMany(Article::class);
    }

    public function documents(){
        return $this->morphMany(Document::class, 'user');
    }

    public function comments(){
        return $this->morphMany(Comment::class, 'author');
    }

    public function likes(){
        return $this->morphMany(Like::class, 'likeable');
    }

    public function reviews() {
        return $this->morphMany(Review::class, 'reviewable');
    }
    public function givenReviews(){
        return $this->morphMany(Review::class, 'reviewer');
    }

    public function views(){
        return $this->morphMany(View::class, 'viewable');
    }

    public function skills(){
        return $this->belongsToMany(Skill::class, 'expert_skills');
    }

    public function interests(){
        return $this->belongsToMany(Interest::class, 'expert_interests');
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

    public function getRouteKeyName()
    {
        return 'username';
    }



}
