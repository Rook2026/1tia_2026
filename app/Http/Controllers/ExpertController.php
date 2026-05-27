<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Article;
use App\Models\ArticleImage;
use App\Models\Category;
use App\Models\Interest;
use App\Models\Skill;
use App\Models\Expert;
use App\Models\OldUsername;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\ProjectStatus;
use App\Models\Tag;
use App\Models\Team;
use App\Models\TeamExpert;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class ExpertController extends Controller {

    public function __construct(){
        $this->middleware('auth.expert');
    }


    public function dashboard(){
        if (!Session::has('expert')) {
            return redirect()->route('expert.login')->with('error', 'Veuillez vous connecter!');
        }
        $expert = Session::get("expert");
        $lastTeam = $expert ? $expert->teams()->latest()->first() : null;
        // Récupération des articles
        $articles = Article::where('expert_id', $expert->id)->latest()->get();

        // Récupération des équipes
        $teams = TeamExpert::where('expert_id', $expert->id)->get();
        $teamIds = $teams->pluck('team_id');

        // Récupération des reviews
        $averageReview = Review::where('reviewable_type', 'App\Models\Expert')->where('reviewable_id', $expert->id)->avg('rating') ?? 0;
        // Reviews des équipes
        $averageTeamReview = Review::where('reviewable_type', 'App\Models\Team')->whereIn('reviewable_id', $teamIds)->avg('rating') ?? 0;

        $combinedReview = ($averageReview + $averageTeamReview) / 2;
        // Récupération des projets individuels et d'équipe
        $myProjects = ProjectAssignment::where('expert_id', $expert->id)
            ->with(['project', 'project.category', 'project.latestStatus']) // Charger le dernier statut
            ->latest()
            ->take(10)
            ->get();

        $teamProjects = ProjectAssignment::whereIn('team_id', $teamIds)
            ->with(['project', 'project.category', 'project.latestStatus']) // Charger le dernier statut
            ->latest()
            ->take(10)
            ->get();

        $projects = $myProjects->merge($teamProjects);
        $totalProjects = $projects->count();

        // Calcul des statistiques avec le dernier statut
        $projectsData = [
            'total' => $totalProjects,
            'pendingProjects' => $projects->where('project.latestStatus.status', 0)->where('project.deadline', '>=', Carbon::now())->count(),
            'inProgressProjects' => $projects->where('project.latestStatus.status', 1)->where('project.deadline', '>=', Carbon::now())->count(),
            'overdueProjects' => $projects->where('project.latestStatus.status', 4)->count(),
            'completedProjects' => $projects->where('project.latestStatus.status', 2)->count(),
            'rejectedProjects' => $projects->where('project.latestStatus.status', 3)->count(),
        ];


        // Ajout des pourcentages
        foreach ($projectsData as $key => $value) {
            if ($key !== 'total') {
                $projectsData[$key . 'Percent'] = $totalProjects > 0 ? round(($value / $totalProjects) * 100) : 0;
            }
        }

        $teamsWithCompletedProjects = $teams->filter(function ($team) use ($projects) {
            return $projects->where('team_id', $team->team_id)->where('status', 2)->count() > 0;
        })->count();

        $completedTeamsPercentage = $teams->count() > 0 ? ($teamsWithCompletedProjects / $teams->count()) * 100 : 0;


        $dashboardData = [
            'articles' => [
                'list' => $articles->take(5),
                'total' => $articles->count(),
                'published' => $articles->where('status', 1)->count(),
                'publishedPercent' => $articles->count() > 0 ? round(($articles->where('status', 1)->count() / $articles->count()) * 100) : 0,
            ],
            'teams' => [
                'list' => $teams,
                'total' => $teams->count(),
                'completedTeamsPercentage' => $completedTeamsPercentage,
                'lastTeam' => $lastTeam,
            ],
            'reviews' => [
                'expert' => $averageReview,
                'team' => $averageTeamReview,
                'combined' => $combinedReview,
            ],
            'projects' => [
                'my' => $myProjects->take(5),
                'team' => $teamProjects->take(5),
                'projects' => $projects,
                'data' => $projectsData,
            ],
        ];
        return view('backend.expert.dashboard', compact('dashboardData', 'expert'));
    }

    // ARTICLES
    public function articles(){
        if (!Session::has('expert')) {
            return redirect()->route('expert.login')->with('error', 'Veuillez vous connecter!');
        }
        $expert = Session::get("expert");
        // Récupération des articles avec les relations et les compteurs
        $articles = Article::where('expert_id', $expert->id)->with(['category'])
            ->withCount(['comments', 'reviews', 'likes', 'views']) // Comptage des commentaires, avis et likes
            ->latest()
            ->get();
        $totalArticles = $articles->count();

        $totalArticles = $articles->count();
        $totalViews = $articles->sum('views_count');
        $totalComments = $articles->sum('comments_count');
        $totalLikes = $articles->sum('likes_count');
        $categories = Category::where('status', 1)->get();
        $tags = Tag::orderBy('name')->get();

        return view('backend.expert.articles.articles', compact('articles',
                                                        'totalArticles', 'expert',
                                                        'totalComments', 'tags',
                                                        'totalViews', 'totalLikes',
                                                        'categories'));
    }
    public function createArticleForm(Request $request){
        if (!Session::has('expert')) {
            return redirect()->route('expert.login')->with('error', 'Veuillez vous connecter!');
        }
        $expert = Session::get("expert");
        $categories = Category::where('status', 1)->get();
        $tags = Tag::orderBy('name')->get();
        return view('backend.expert.articles.create', compact('expert',  'tags', 'categories'));
    }

    public function createArticle(Request $request){
        if (!Session::has('expert')) {
            return redirect()->route('expert.login')->with('error', 'Veuillez vous connecter!');
        }
        $expert = Session::get("expert");
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'featured_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'required|array',
            'tags.*' => 'exists:tags,id',
            'description' => 'nullable|string',
            'note' => 'nullable|string',
        ], [
            'title.required' => 'Le titre est obligatoire.',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'content.required' => 'Le contenu est obligatoire.',
            'featured_image.required' => 'L\'image en vedette est obligatoire.',
            'featured_image.image' => 'Le fichier doit être une image.',
            'featured_image.mimes' => 'L\'image doit être au format jpeg, png, jpg ou gif.',
            'featured_image.max' => 'L\'image en vedette ne doit pas dépasser 2 Mo.',
            'images.*.image' => 'Chaque fichier doit être une image.',
            'images.*.mimes' => 'Les images doivent être au format jpeg, png, jpg ou gif.',
            'images.*.max' => 'Chaque image ne doit pas dépasser 2 Mo.',
            'category_id.required' => 'La catégorie est obligatoire.',
            'category_id.exists' => 'La catégorie sélectionnée n\'existe pas.',
            'tags.required' => 'Veuillez sélectionner au moins un tag.',
            'tags.*.exists' => 'L\'un des tags sélectionnés est invalide.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'note.string' => 'La note doit être une chaîne de caractères.',
        ]);

        // Upload de l'image en vedette
        if ($request->hasFile('featured_image')) {
            $featuredImagePath = $request->file('featured_image')->store('articles/featured_images', 'public');
        }

        // Création de l'article
        $article = Article::create([
            'expert_id' => $expert->id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . substr(str_shuffle('0123456789'), 0, 6),
            'content' => $request->content,
            'featured_image' => $featuredImagePath ?? null,
            'category_id' => $request->category_id,
            'status' => 0,
            'description' => $request->description,
            'note' => $request->note,
        ]);

        // Attacher les tags
        $article->tags()->attach($request->tags);

        // Upload des images supplémentaires
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePath = $image->store('articles/images', 'public');
                ArticleImage::create([
                    'article_id' => $article->id,
                    'image_path' => $imagePath,
                ]);
            }
        }
        return view('backend.expert.articles.articles')->with('success', 'Article créé avec succès.');
    }
    public function editArticleForm($id){
        if (!Session::has('expert')) {
            return redirect()->route('expert.login')->with('error', 'Veuillez vous connecter!');
        }
        $expert = Session::get("expert");
        $article = Article::find($id);
        if (!$article) {
            return back()->with('error', 'Article introuvable.');
        }
        if ($article->expert_id !== $expert->id || $article->status == \App\Models\Article::REJECTED) {
            return redirect()->route('expert.articles')->with('error', 'Vous ne pouvez pas modifier cet article.');
        }

        $tags = Tag::all();
        $categories = Category::all();
        return view('backend.expert.articles.edit', compact('article', 'tags', 'categories'));
    }

    public function editArticle(Request $request, $id){
        // Validation des données
        $expert = Session::get("expert");
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|exists:categories,id',
            'tags' => 'required|array',
            'tags.*' => 'exists:tags,id',
            'description' => 'nullable|string',
            'note' => 'nullable|string',
        ], [
            'title.required' => 'Le titre est obligatoire.',
            'title.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'content.required' => 'Le contenu est obligatoire.',
            'featured_image.required' => 'L\'image en vedette est obligatoire.',
            'featured_image.image' => 'Le fichier doit être une image.',
            'featured_image.mimes' => 'L\'image doit être au format jpeg, png, jpg ou gif.',
            'featured_image.max' => 'L\'image en vedette ne doit pas dépasser 2 Mo.',
            'images.*.image' => 'Chaque fichier doit être une image.',
            'images.*.mimes' => 'Les images doivent être au format jpeg, png, jpg ou gif.',
            'images.*.max' => 'Chaque image ne doit pas dépasser 2 Mo.',
            'category_id.required' => 'La catégorie est obligatoire.',
            'category_id.exists' => 'La catégorie sélectionnée n\'existe pas.',
            'tags.required' => 'Veuillez sélectionner au moins un tag.',
            'tags.*.exists' => 'L\'un des tags sélectionnés est invalide.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'note.string' => 'La note doit être une chaîne de caractères.',
        ]);

        // Trouver l'article à mettre à jour
        $article = Article::find($id);
        if (!$article) {
            return back()->with('error', 'Article introuvable.');
        }
        if ($article->expert_id !== $expert->id || $article->status == \App\Models\Article::REJECTED) {
            return redirect()->route('expert.articles')->with('error', 'Vous ne pouvez pas supprimer cet article.');
        }

        // Mettre à jour les attributs de l'article
        $article->title = $request->title;
        $article->status = 0;
        $article->content = $request->content;
        $article->description = $request->description;
        $article->category_id = $request->category_id;
        $article->note = $request->note;

        // Mise à jour de l'image en vedette si une nouvelle image est téléchargée
        if ($request->hasFile('featured_image')) {
            // Supprimer l'ancienne image si elle existe
            if ($article->featured_image && Storage::exists('public/' . $article->featured_image)) {
                Storage::delete('public/' . $article->featured_image);
            }
            // Enregistrer la nouvelle image
            $article->featured_image = $request->file('featured_image')->store('articles', 'public');
        }
        $article->save();
        // Mettre à jour les tags associés
        $article->tags()->sync($request->tags);

        // Gérer les images supplémentaires
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $article->images()->create(['image_path' => $image->store('articles', 'public')]);
            }
        }
        return redirect()->route('expert.articles')->with('success', 'Article mis à jour avec succès.');
    }

    public function deleteArticle($id){
        // Vérification de l'authentification
        if (!Session::has('expert')) {
            return redirect()->route('expert.login')->with('error', 'Veuillez vous connecter!');
        }
        $article = Article::find($id);
        if (!$article) {
            return back()->with('error', 'Article introuvable.');
        }
        // Utilisation de transactions pour assurer la cohérence des données
        DB::transaction(function () use ($article) {
            // Supprimer la relation dans la table pivot 'article_tag'
            $article->tags()->detach();
            if ($article->featured_image && Storage::exists($article->featured_image)) {
                Storage::delete($article->featured_image); // Suppression de l'image en vedette
            }
            // Supprimer les images liées à l'article
            foreach ($article->images as $image) {
                if (Storage::exists($image->image_path)) {
                    Storage::delete($image->image_path); // Suppression de l'image depuis le disque
                }
                $image->delete();
            }
            $article->delete();
        });
        return back()->with('success', 'Article supprimé avec succès.');
    }




    // TEAMS
    public function teams(){
        if (!Session::has('expert')) {
            return redirect()->route('expert.login')->with('error', 'Veuillez vous connecter!');
        }

        $expert = Session::get("expert");
        $colors = ['bg-purple', 'bg-pink', 'bg-info', 'bg-warning', 'bg-secondary'];
        $statuses = [
            '0' => ['label' => 'Projets En Attente', 'color' => 'bg-info', 'icon' => 'ti ti-clock'],
            '1' => ['label' => 'Projets En Cours', 'color' => 'bg-warning', 'icon' => 'ti ti-loader'],
            '2' => ['label' => 'Projets Terminés', 'color' => 'bg-success', 'icon' => 'ti ti-check'],
            '3' => ['label' => 'Projets En Retard', 'color' => 'bg-danger', 'icon' => 'ti ti-alert-triangle'],
            '4' => ['label' => 'Projets Rejetés', 'color' => 'bg-secondary', 'icon' => 'ti ti-ban'],
        ];

        // Récupération des équipes de l'expert
        $teamIds = TeamExpert::where('expert_id', $expert->id)->pluck('team_id');

        // Chargement des équipes avec leurs projets et experts
        $teams = Team::whereIn('id', $teamIds)
            ->with(['experts', 'projects.category', 'projects.latestStatus'])
            ->get()
            ->map(function ($team) use ($statuses, $colors) {
                // Groupement des projets par statut
                $projectsByStatus = $team->projects->groupBy('latestStatus.status');

                // Calcul des statistiques des projets par statut
                $team->projects_stats = collect($statuses)->mapWithKeys(function ($info, $key) use ($projectsByStatus) {
                    return [$key => [
                        'count' => $projectsByStatus->get($key, collect())->count(),
                        'label' => $info['label'],
                        'color' => $info['color'],
                        'icon' => $info['icon'],
                    ]];
                });

                // Ajout d'une couleur aléatoire à chaque équipe
                $team->randomColor = $colors[array_rand($colors)];
                return $team;
            });

        $totalTeams = $teams->count();

        // Reviews des équipes
        $averageTeamReview = Review::where('reviewable_type', 'App\Models\Team')->whereIn('reviewable_id', $teamIds)->avg('rating') ?? 0;

        // Récupération des projets d'équipe
        $teamProjects = ProjectAssignment::whereIn('team_id', $teamIds)
            ->with(['project', 'project.category', 'project.latestStatus'])
            ->latest()
            ->get()
            ->groupBy('team_id'); // Regrouper les projets par équipe

        // Calcul des statistiques des projets par équipe

        $projectsData = $teamIds->mapWithKeys(function ($teamId) use ($teamProjects) {
            $projects = $teamProjects->get($teamId, collect()); // Si pas de projets, renvoie une collection vide

            $totalProjects = $projects->count();

            $stats = [
                'total' => $totalProjects,
                'pendingProjects' => $projects->where('project.latestStatus.status', 0)->where('project.deadline', '>=', Carbon::now())->count(),
                'inProgressProjects' => $projects->where('project.latestStatus.status', 1)->where('project.deadline', '>=', Carbon::now())->count(),
                'overdueProjects' => $projects->where('project.latestStatus.status', 4)->count(),
                'completedProjects' => $projects->where('project.latestStatus.status', 2)->count(),
                'rejectedProjects' => $projects->where('project.latestStatus.status', 3)->count(),
            ];

            // Ajouter des pourcentages
            foreach ($stats as $key => $value) {
                if ($key !== 'total') {
                    $stats[$key . 'Percent'] = $totalProjects > 0 ? round(($value / $totalProjects) * 100) : 0;
                }
            }

            return [$teamId => $stats];
        });

        // Préparation des données à retourner
        $teamsData = [
            'teams' => [
                'list' => $teams,
                'total' => $totalTeams,
            ],
            'reviews' => [
                'team' => $averageTeamReview,
            ],
            'projects' => [
                'teams' => $projectsData, // Statistiques par équipe
            ],
        ];

        $totalMembersAllTeams = collect($teams)->sum(function($team) {
            return $team->experts->count();
        });

        return view('backend.expert.teams.teams', compact('teams', 'totalTeams', 'teamsData', 'totalMembersAllTeams'));
    }

    // PROJECTS
    public function projects(){
        if (!Session::has('expert')) {
            return redirect()->route('expert.login')->with('error', 'Veuillez vous connecter!');
        }
        $expert = Session::get("expert");

        // Récupération des équipes
        $teams = TeamExpert::where('expert_id', $expert->id)->get();
        $teamIds = $teams->pluck('team_id');

        // Récupération des projets individuels et d'équipe
        $myProjects = ProjectAssignment::where('expert_id', $expert->id)
            ->with(['project', 'project.category', 'project.latestStatus']) // Charger le dernier statut
            ->latest()
            ->take(10)
            ->get();

        $teamProjects = ProjectAssignment::whereIn('team_id', $teamIds)
            ->with(['project', 'project.category', 'project.latestStatus']) // Charger le dernier statut
            ->latest()
            ->take(10)
            ->get();

        $projects = $myProjects->merge($teamProjects);
        $totalProjects = $projects->count();

        // Calcul des statistiques avec le dernier statut sécurisé
        $projectsData = [
            'total' => $totalProjects,
            'pendingProjects' => $projects->where(fn($p) => optional($p->project->latestStatus)->status === 0 && $p->project->deadline >= Carbon::now())->count(),
            'inProgressProjects' => $projects->where(fn($p) => optional($p->project->latestStatus)->status === 1 && $p->project->deadline >= Carbon::now())->count(),
            'completedProjects' => $projects->where(fn($p) => optional($p->project->latestStatus)->status === 2)->count(),
            'rejectedProjects' => $projects->where(fn($p) => optional($p->project->latestStatus)->status === 3)->count(),
            'overdueProjects' => $projects->where(fn($p) => optional($p->project->latestStatus)->status !== 2
                && optional($p->project->latestStatus)->status !== 3
                && $p->project->deadline < Carbon::now())->count(), // Un projet en retard n'est ni terminé ni rejeté
        ];

        // Ajout des pourcentages
        foreach ($projectsData as $key => $value) {
            if ($key !== 'total') {
                $projectsData[$key . 'Percent'] = $totalProjects > 0 ? round(($value / $totalProjects) * 100) : 0;
            }
        }

        // Préparation des données à retourner
        $data = [
            'teams' => [
                'list' => $teams,
                'total' => $teams->count(),
            ],
            'projects' => [
                'my' => $myProjects,
                'team' => $teamProjects,
                'projects' => $projects,
                'data' => $projectsData,
            ],
        ];

        return view('backend.expert.projects.projects', compact('data', 'expert'));
    }

    public function projectDetails(Project $project) {
        if (!Session::has('expert')) {
            return redirect()->route('expert.login')->with('error', 'Veuillez vous connecter!');
        }
        $expert = Session::get('expert');
        // Charger les relations nécessaires
        $project->load([
            'client', 'assignments', 'statuses', 'category', 'latestStatus',
            'teams.leader', 'teams.experts', 'experts'
        ]);

        // Vérifier si l'expert est assigné directement au projet
        $isAssignedDirectly = $project->experts->contains('id', $expert->id);

        // Vérifier si l'expert fait partie d'une équipe assignée au projet
        $isAssignedViaTeam = $project->teams->flatMap->experts->contains('id', $expert->id);

        // Si l'expert n'est ni directement assigné ni dans une équipe assignée, accès refusé
        if (!$isAssignedDirectly && !$isAssignedViaTeam) {
            return redirect()->route('expert.dashboard')->with('error', "Accès refusé à ce projet.");
        }
        return view('backend.expert.projects.details', compact('project'));
    }

    public function acceptProject(Request $request, Project $project){
        if (!Session::has('expert')) {
            return redirect()->route('expert.login')->with('error', 'Veuillez vous connecter!');
        }
        $expert = Session::get('expert');
        // Vérifier si le projet est bien assigné à l'expert
        if (
            $project->assignment?->expert_id !== $expert->id &&  // Si le projet n'est pas assigné directement à l'expert
            $project->assignment?->team?->leader_id !== $expert->id // Et si l'expert n'est pas le leader de l'équipe assignée
        ) {
            return redirect()->route('expert.projects')->with('error', 'Ce projet ne vous est pas assigné.');
        }

        // Vérification que le projet n'a pas déjà été accepté ou rejeté
        if ($project->latestStatus && $project->latestStatus->status != 0) {
            return redirect()->route('expert.projects')->with('error', 'Le statut du projet ne permet pas cette action.');
        }

        $request->validate([
            'comment' => 'required|string|max:255',
        ], [
            'comment.required' => 'Le commentaire est obligatoire.',
            'comment.string' => 'Le commentaire doit être une chaîne de caractères.',
            'comment.max' => 'Le commentaire ne peut pas dépasser 255 caractères.',
        ]);
        // Mise à jour du statut du projet à "En Cours"
        $status = new ProjectStatus();
        $status->project_id = $project->id;
        $status->status = 1; // 1 pour "En Cours"
        // $status->comment = 'Projet accepté par l\'expert.';
        $status->comment = trim("$request->comment . Par" . ($expert->firstname ?? '--') . " " . ($expert->lastname ?? '--'));

        $status->save();
        return redirect()->route('expert.projects')->with('success', 'Le projet a été accepté avec succès.');
    }
    public function rejectProject(Request $request, Project $project){
        if (!Session::has('expert')) {
            return redirect()->route('expert.login')->with('error', 'Veuillez vous connecter!');
        }
        $expert = Session::get('expert');
        // Vérifier si le projet est bien assigné à l'expert
        if (
            $project->assignment?->expert_id !== $expert->id &&  // Si le projet n'est pas assigné directement à l'expert
            $project->assignment?->team?->leader_id !== $expert->id // Et si l'expert n'est pas le leader de l'équipe assignée
        ) {
            return redirect()->route('expert.projects')->with('error', 'Ce projet ne vous est pas assigné.');
        }


        // Vérification que le projet n'a pas déjà été accepté ou rejeté
        if ($project->latestStatus && $project->latestStatus->status != 0) {
            return redirect()->route('expert.projects')->with('error', 'Le statut du projet ne permet pas cette action.');
        }
        $request->validate([
            'comment' => 'required|string|max:255',
        ]);

        // Mise à jour du statut du projet à "Rejeté"
        $status = new ProjectStatus();
        $status->project_id = $project->id;
        $status->status = 3; // 3 pour "Rejeté"
        // $status->comment = 'Projet rejeté par l\'expert.';
        $status->comment = trim("$request->comment . Par" . ($expert->firstname ?? '--') . " " . ($expert->lastname ?? '--'));

        $status->save();
        return redirect()->route('expert.projects')->with('success', 'Le projet a été rejeté.');
    }
    public function completeProject(Request $request, Project $project){
        if (!Session::has('expert')) {
            return redirect()->route('expert.login')->with('error', 'Veuillez vous connecter!');
        }
        $expert = Session::get('expert');
        if (
            $project->assignment?->expert_id !== $expert->id &&  // Si le projet n'est pas assigné directement à l'expert
            $project->assignment?->team?->leader_id !== $expert->id // Et si l'expert n'est pas le leader de l'équipe assignée
        ) {
            return redirect()->route('expert.projects')->with('error', 'Ce projet ne vous est pas assigné.');
        }

        if ($project->latestStatus && $project->latestStatus->status != 1) {
            return redirect()->route('expert.projects')->with('error', 'Le projet doit être en cours pour être terminé.');
        }

        // Mise à jour du statut du projet à "Terminé"
        $status = new ProjectStatus();
        $status->project_id = $project->id;
        $status->status = 2; // 2 pour "Terminé"
        // $status->comment = 'Projet terminé par l\'expert.';
        $status->comment = trim("$request->comment . Par" . ($expert->firstname ?? '--') . " " . ($expert->lastname ?? '--'));

        $status->save();
        return redirect()->route('expert.projects')->with('success', 'Le projet a été terminé.');
    }




    // COLLABORATORS
    public function collaborators(){
        if (Session::has('expert')) {
            $collaborators = Expert::withCount([
                'projects as projects_count',
                'teams as teams_count',
                'articles as articles_count',
                'projects as completed_projects_count' => function ($query) {
                    $query->whereHas('latestStatus', function ($query) {
                        $query->where('status', 2); // Vérifie le dernier statut du projet
                    });
                },
                'teams as team_projects_count' => function ($query) {
                    $query->whereHas('projects'); // Vérifie si l'équipe a des projets associés
                },
                'teams as completed_team_projects_count' => function ($query) {
                    $query->whereHas('projects', function ($query) {
                        $query->whereHas('latestStatus', function ($query) {
                            $query->where('status', 2); // Vérifie si le dernier statut est "terminé"
                        });
                    });
                }
            ])->get();

            // Experts: Calcul du pourcentage de productivité
            $collaborators->transform(function ($expert) {
                $totalProjects = $expert->projects_count + $expert->team_projects_count;
                $completedProjects = $expert->completed_projects_count + $expert->completed_team_projects_count;
                $expert->productivity = $totalProjects > 0
                    ? intval(($completedProjects / $totalProjects) * 100)
                    : 0;

                return $expert;
            });
            $totalCollaborators = $collaborators->count();
            $inactiveCollaborators = $collaborators->where('status', '!=' , 1)->count();
            $activeCollaborators = $collaborators->where('status', 1)->count();

            return view('backend.expert.collaborators.collaborators', [
                'collaborators' => $collaborators,
                'totalCollaborators' => $totalCollaborators,
                'inactiveCollaborators' => $inactiveCollaborators,
                'activeCollaborators' => $activeCollaborators,
            ]);
        }
        return redirect()->route('expert.login')->with('error', 'Veuillez vous connecter!');
    }

    public function collaboratorDetails(Expert $expert) {
        if (!Session::has('expert')) {
            return redirect()->route('expert.login')->with('error', 'Veuillez vous connecter!');
        }
        $teamIds = Team::whereHas('experts', function ($query) use ($expert) {
            $query->where('expert_id', $expert->id);
        })->pluck('id');
        $projects = Project::whereHas('assignments', function ($query) use ($expert, $teamIds) {
            $query->where('expert_id', $expert->id)
                  ->orWhereIn('team_id', $teamIds);
        })->with(['assignments.team.leader', 'assignments.expert'])->get();

        return view('backend.expert.collaborators.details', compact('expert', 'projects'));
    }

     // ACCOUNT
     public function myprofile(){
            $expert = Session::get('expert');
            return view('backend.expert.myprofile', compact('expert'));
    }
    public function updateMyProfile(Request $request){
        if (!Session::has('expert')) {
            return redirect()->route('expert.login')->with('error', 'Veuillez vous connecter!');
         }
        $expert = Session::get('expert');
        // Validation des données du profil
        $validatedData = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'profession' => 'nullable|string|max:255',
            'username' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9\-]+$/i',
                Rule::unique('experts', 'username')->ignore($expert->id),
            ],
            'emergency_contact' => 'nullable|string|max:15',
            'experience_years' => 'nullable|integer',
            'religion' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'current_password' => 'nullable|string', // change the validation for current password
            'new_password' => 'nullable|confirmed|min:6',
        ], [
            'firstname.required' => 'Le prénom est obligatoire.',
            'firstname.string' => 'Le prénom doit être une chaîne de caractères.',
            'firstname.max' => 'Le prénom ne doit pas dépasser 255 caractères.',

            'lastname.required' => 'Le nom est obligatoire.',
            'lastname.string' => 'Le nom doit être une chaîne de caractères.',
            'lastname.max' => 'Le nom ne doit pas dépasser 255 caractères.',

            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être valide.',
            'email.max' => 'L\'email ne doit pas dépasser 255 caractères.',

            'phone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
            'phone.max' => 'Le numéro de téléphone ne doit pas dépasser 15 caractères.',

            'address.string' => 'L\'adresse doit être une chaîne de caractères.',
            'address.max' => 'L\'adresse ne doit pas dépasser 255 caractères.',

            'country.string' => 'Le pays doit être une chaîne de caractères.',
            'country.max' => 'Le pays ne doit pas dépasser 255 caractères.',

            'profession.string' => 'La profession doit être une chaîne de caractères.',
            'profession.max' => 'La profession ne doit pas dépasser 255 caractères.',

            'username.string' => 'Le nom d\'utilisateur doit être une chaîne de caractères.',
            'username.max' => 'Le nom d\'utilisateur ne doit pas dépasser 255 caractères.',
            'username.unique' => 'Ce nom d\'utilisateur est déjà utilisé, veuillez en choisir un autre.',
            'username.regex' => 'Le nom d\'utilisateur ne peut contenir que des lettres, chiffres et tirets (ex : joe-name).',

            'emergency_contact.string' => 'Le contact d\'urgence doit être une chaîne de caractères.',
            'emergency_contact.max' => 'Le contact d\'urgence ne doit pas dépasser 15 caractères.',

            'experience_years.integer' => 'Le nombre d\'années d\'expérience doit être un entier.',

            'religion.string' => 'La religion doit être une chaîne de caractères.',
            'religion.max' => 'La religion ne doit pas dépasser 255 caractères.',

            'bio.string' => 'La biographie doit être une chaîne de caractères.',

            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L\'image doit être de type jpeg, png, jpg ou gif.',
            'image.max' => 'L\'image ne doit pas dépasser 2 Mo.',

            'current_password.string' => 'Le mot de passe actuel doit être une chaîne de caractères.',

            'new_password.min' => 'Le nouveau mot de passe doit contenir au moins 6 caractères.',
            'new_password.confirmed' => 'La confirmation du nouveau mot de passe ne correspond pas.',
        ]);
            // Mise à jour des informations générales
            $expert->firstname = $validatedData['firstname'];
            $expert->lastname = $validatedData['lastname'];
            $expert->email = $validatedData['email'];
            $expert->phone = $validatedData['phone'] ?? $expert->phone;
            $expert->address = $validatedData['address'] ?? $expert->address;
            $expert->country = $validatedData['country'] ?? $expert->country;
            $expert->profession = $validatedData['profession'] ?? $expert->profession;
            // $expert->username = $validatedData['username'] ?? $expert->username;
            $expert->emergency_contact = $validatedData['emergency_contact'] ?? $expert->emergency_contact;
            $expert->experience_years = $validatedData['experience_years'] ?? $expert->experience_years;
            $expert->religion = $validatedData['religion'] ?? $expert->religion;
            $expert->bio = $validatedData['bio'] ?? $expert->bio;

            if ($request->username && $request->username !== $expert->username) {
                // Sauvegarder l’ancien username
                OldUsername::create([
                    'expert_id' => $expert->id,
                    'old_username' => $expert->username,
                    'changed_at' => now(),
                ]);

                // Mettre à jour le nouveau username
                $expert->username = $request->username;
            }

            // Traitement de la photo de profil
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('profiles/experts', 'public');
                // Supprimer l'ancienne photo de profil si elle existe
                if ($expert->image && Storage::exists('public/' . $expert->image)) {
                    Storage::delete('public/' . $expert->image);
                }
                $expert->image = $imagePath;
            }


            // Mise à jour du mot de passe si fourni
            if ($request->filled('current_password') && $request->filled('new_password')) {
                if (Hash::check($request->current_password, $expert->password)) {
                    $expert->password = Hash::make($request->new_password);
                } else {
                    return redirect()->back()->with('current_password', 'Le mot de passe actuel est incorrect.');
                }
            }

        // Sauvegarde des changements
        $expert->save();
        return back()->with('success', 'Profil mis à jour avec succès.');
    }


     // Parameters
     public function parameters(){
        $expert = Session::get('expert');
        // Charger les relations skills et interests
        $expert->load('skills', 'interests');        $skills = Skill::where('status', 1)->get();
        $interests = Interest::where('status', 1)->get();
        return view('backend.expert.parameters', compact('expert', 'skills', 'interests'));
    }

    public function saveParameters(Request $request) {
        $request->validate([
            'bio' => 'nullable|string|max:1000',
            'skills' => 'nullable|array',
            'skills.*' => 'exists:skills,id',
            'interests' => 'nullable|array',
            'interests.*' => 'exists:interests,id',
        ]);

        $expert = Session::get("expert");

        // Mise à jour de la bio
        $expert->bio = $request->bio;
        $expert->save();

        // Mise à jour des compétences (même vide)
        if ($request->has('skills')) {
            $expert->skills()->sync($request->skills ?? []);
        }

        // Mise à jour des intérêts (même vide)
        if ($request->has('interests')) {
            $expert->interests()->sync($request->interests ?? []);
        }

        return back()->with('success', 'Données enregistrées avec succès.');
    }

}
