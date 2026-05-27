<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;

class Article extends Model{
    // Définition des constantes pour le statut
    const PENDING = 0;
    const PUBLISHED = 1;
    const REJECTED = 2;
    const ACTIVE = 3;
    const DESACTIVE = 4;

    // Récupérer l'étiquette de statut en fonction de la constante
    public function getStatusLabelAttribute(){
        switch ($this->status) {
            case self::PENDING:
                return 'En attente';
            case self::PUBLISHED:
                return 'Publié';
            case self::REJECTED:
                return 'Rejeté';
            case self::ACTIVE:
                return 'Activé';
            case self::DESACTIVE:
                return 'Désactivé';  // Si tu as un statut actif
            default:
                return 'Inconnu';
        }
    }

    // Définition des champs fillables
    protected $fillable = [
        'title', 'content', 'description', 'note', 'expert_id', 'slug', 'published_at', 'featured_image', 'category_id', 'status'
    ];

    protected $dates = ['published_at', 'created_at', 'updated_at'];

    public function expert(){
        return $this->belongsTo(Expert::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    // public function categories(){
    //     return $this->belongsToMany(Category::class);
    // }

    public function comments(){
        return $this->hasMany(Comment::class);
    }

    // public function reviews(){
    //     return $this->hasMany(ArticleReview::class);
    // }

    public function tags(){
        return $this->belongsToMany(Tag::class, 'article_tags'); // Correction ici
    }


    public function likes(){
        return $this->morphMany(Like::class, 'likeable');
    }

    public function views(){
        return $this->morphMany(View::class, 'viewable');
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
    public function images(){
        return $this->hasMany(ArticleImage::class);
    }
    public function galleries(){
        return $this->morphMany(Gallery::class, 'galleryable');
    }

    // Dans Expert, Project, Article, etc.
    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }



}
