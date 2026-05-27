<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectStatus extends Model{



    protected $fillable = [
        'project_id', 'status', 'comment'
    ];

    public function project(){
        return $this->belongsTo(Project::class);
    }

    public static function getLatestStatusWithStyle($project){
        // Récupère le dernier statut du projet
        $lastStatus = $project->statuses()->latest()->first();
        if ($lastStatus) {
            // Définir le texte et la classe de couleur en fonction du statut
            switch ($lastStatus->status) {
                case 0:
                    return [
                        'statusText' => 'En Attente',
                        'colorClass' => 'bg-warning',
                    ];
                case 1:
                    return [
                        'statusText' => 'En Cours',
                        'colorClass' => 'bg-info',
                    ];
                case 2:
                    return [
                        'statusText' => 'Terminé',
                        'colorClass' => 'bg-success',
                    ];
                case 3:
                    return [
                        'statusText' => 'Rejeté',
                        'colorClass' => 'bg-pink',
                    ];
                case 4:
                    return [
                        'statusText' => 'En Retard',
                        'colorClass' => 'bg-danger',
                    ];
                default:
                    return [
                        'statusText' => 'Non défini',
                        'colorClass' => 'bg-secondary',
                    ];
            }
        }
        return [
            'statusText' => 'N/A',
            'colorClass' => 'bg-secondary',
        ];
    }

}
