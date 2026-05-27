<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model{
    use HasFactory;

    protected $fillable = [
        'client_id', 'title', 'priority', 'description', 'status', 'budget', 'deadline'
    ];

    /**
     * Bootstrapping pour vérifier les statuts des projets
     */
    protected static function boot() {
        parent::boot();
                // Observer : avant chaque récupération d'un projet
        static::retrieved(function ($project) {
            // Vérifie si le projet est en retard
            if ($project->deadline && now()->greaterThan($project->deadline)) {
                // Vérifie si le projet a un statut valide
                if ($project->latestStatus && in_array($project->latestStatus->status, [0, 1])) {
                    // Ajoute automatiquement le statut "En Retard" (4) si nécessaire
                    if (!$project->statuses()->where('status', 4)->exists()) {
                        $project->statuses()->create([
                            'status' => 4,
                            'comment' => 'Le projet est en retard'
                        ]);
                    }
                }
            }
        });
    }

    public function client(){
        return $this->belongsTo(Client::class);
    }

    public function assignments(){
        return $this->hasMany(ProjectAssignment::class);
    }
    public function assignment(){
        return $this->hasOne(ProjectAssignment::class)->latestOfMany(); // Prend le plus récent
    }

    public function statuses(){
        return $this->hasMany(ProjectStatus::class);
    }


    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function teams(){
        return $this->belongsToMany(Team::class, 'project_assignments')
                    ->withTimestamps();
    }

    public function team()
    {
        return $this->assignments->isNotEmpty() ? $this->assignments->first()->team : null;
    }



    public function experts(){
        return $this->belongsToMany(Expert::class, 'project_assignments')
                    ->withTimestamps();
    }

    public function getLeaderAttribute(){
        $assignment = $this->assignments->first();
        return $assignment
            ? ($assignment->team?->leader ?? $assignment->expert)
            : null;
    }


    public function latestStatus() {
        return $this->hasOne(ProjectStatus::class)->latestOfMany();
    }

    public function getStatusLabelAttribute(){
        $status = $this->latestStatus; // Récupérer le dernier statut

        $statusLabels = [
            0 => ['text' => 'En Attente', 'class' => 'badge-info', 'icon' => 'ti ti-clock'],
            1 => ['text' => 'En Cours', 'class' => 'badge-primary', 'icon' => 'ti ti-loader'],
            2 => ['text' => 'Terminé', 'class' => 'badge-success', 'icon' => 'ti ti-check'],
            4 => ['text' => 'En Retard', 'class' => 'badge-danger', 'icon' => 'ti ti-alert-circle'],
            3 => ['text' => 'Rejeté', 'class' => 'badge-pink', 'icon' => 'ti ti-ban'],
        ];

        return $status && isset($statusLabels[$status->status])
            ? $statusLabels[$status->status]
            : $statusLabels[0];
    }
    // Dans Expert, Project, Article, etc.
    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }





}
