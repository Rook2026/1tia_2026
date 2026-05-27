<?php

namespace App\Http\Controllers;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Article;
use App\Models\Project;
use App\Models\Client;
use App\Models\Expert;
use App\Models\Team;
use App\Models\ProjectAssignment;
use App\Models\ProjectStatus;
use App\Models\Country;
use Illuminate\Support\Facades\Mail;
use App\Models\Category;
use App\Models\Domain;
use App\Models\Service;
use App\Models\Location;
use App\Models\TeamExpert;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Dotenv\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller {
    // COMMON FUNCTIONS
    public function __construct(){
        $this->middleware('auth.admin');
    }

    // ADMIN
    public function dashboard(){
        if (Session::has('admin')) {
            // Statistiques Clients
            $clients = tap(Client::latest()->get(), function ($clients) {
                $clients->display = $clients->take(5);
            });
            $totalClients = $clients->count();
            $activeClients = $clients->where('status', 0)->count();
            $clientsData = [
                'clients' => $clients,
                'totalClients' => $totalClients,
                'activeClients' => $activeClients,
            ];

            // Statistiques Articles
            $articles = Article::get();
            $totalArticles = $articles->count();
            $publishedArticles = $articles->where('status', 1)->count();
            $articlesData = [
                'articles' => $articles,
                'totalArticles' => $totalArticles,
                'publishedArticles' => $publishedArticles,
            ];


            // Statistiques Teams
            $teams = Team::get();
            $teamsData = [
                'teams' => $teams,
            ];


            // Statistiques Experts
            $experts = Expert::where('status', '!=', 3)->get();
            $totalExperts = $experts->count();
            $activeExperts = $experts->where('status', 1)->count();
            $expertsData = [
                'experts' => $experts,
                'totalExperts' => $totalExperts,
                'activeExperts' => $activeExperts,
            ];


            // Statistiques Projets
            $projects = tap(Project::latest()->with('latestStatus')->get(), function ($projects) {
                $projects->display = $projects->take(5);
            });
            $totalProjects = $projects->count();

            if ($totalProjects > 0) {
                $pendingProjects = $projects->filter(function ($project) {
                    return optional($project->latestStatus)->status === 0 && $project->deadline >= Carbon::now();
                })->count();

                $inProgressProjects = $projects->filter(function ($project) {
                    return optional($project->latestStatus)->status === 1 && $project->deadline >= Carbon::now();
                })->count();

                $overdueProjects = $projects->filter(fn($project) => optional($project->latestStatus)->status === 4)->count();
                $completedProjects = $projects->filter(fn($project) => optional($project->latestStatus)->status === 2)->count();
                $rejectedProjects = $projects->filter(fn($project) => optional($project->latestStatus)->status === 3)->count();


                $pendingProjectsPercent = round(($pendingProjects / $totalProjects) * 100);
                $inProgressProjectsPercent = round(($inProgressProjects / $totalProjects) * 100);
                $completedProjectsPercent = round(($completedProjects / $totalProjects) * 100);
                $overdueProjectsPercent = round(($overdueProjects / $totalProjects) * 100);
                $rejectedProjectsPercent = round(($rejectedProjects / $totalProjects) * 100);

            } else {
                $pendingProjects = $inProgressProjects = $completedProjects = $overdueProjects = $rejectedProjects = 0;
                $pendingProjectsPercent = $inProgressProjectsPercent = $completedProjectsPercent = $overdueProjectsPercent = $rejectedProjectsPercent = 0;
            }
            $assignedProjectIds = ProjectAssignment::pluck('project_id')->toArray();
            $notAssignedProjects = Project::whereNotIn('id', $assignedProjectIds)->get();

            $projectsData = [
                'projects' => $projects,
                'totalProjects' => $totalProjects,
                'notAssignedProjects' => $notAssignedProjects,

                'pendingProjects' => $pendingProjects ?? 0,
                'inProgressProjects' => $inProgressProjects ?? 0,
                'completedProjects' => $completedProjects ?? 0,
                'overdueProjects' => $overdueProjects ?? 0,
                'rejectedProjects' => $rejectedProjects ?? 0,

                'pendingProjectsPercent' => $pendingProjectsPercent,
                'inProgressProjectsPercent' => $inProgressProjectsPercent,
                'completedProjectsPercent' => $completedProjectsPercent,
                'overdueProjectsPercent' => $overdueProjectsPercent,
                'rejectedProjectsPercent' => $rejectedProjectsPercent,
            ];

            /// Return ///////////////
            return view('backend.admin.dashboard', array_merge(
                $projectsData,
                $expertsData,
                $clientsData,
                $articlesData,
                $teamsData,
            ));
        }
        return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
    }

    // EXPERTS ///////////////////////
    public function experts(){
        if (Session::has('admin')) {
            $experts = Expert::where('status', '<>', 3)->withCount([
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
            $experts->transform(function ($expert) {
                $totalProjects = $expert->projects_count + $expert->team_projects_count;
                $completedProjects = $expert->completed_projects_count + $expert->completed_team_projects_count;

                $expert->productivity = $totalProjects > 0
                    ? intval(($completedProjects / $totalProjects) * 100)
                    : 0;

                return $expert;
            });

            $totalExperts = $experts->count();
            $inactiveExperts = Expert::where('status', '!=' , 1)->count();
            $activeExperts = Expert::where('status', 1)->count();

            $latestExperts = Expert::where('created_at', '>=', now()->subDays(7))->count();
            $removedExperts = Expert::where('updated_at', '>=', now()->subDays(7))
                                    ->where('status', '!=', '1')->count();

            $netChange = $latestExperts - $removedExperts;
            $growthRate = $totalExperts > 0 ? round(($netChange / $totalExperts) * 100, 2) : 0;


            $latestExperts = Expert::where('created_at', '>=', now()->subDays(7))->count();
            $growthRate = $totalExperts > 0 ? round(($latestExperts / $totalExperts) * 100, 2) : 0;

            $countries = Country::where('status', true)->orderBy('name')->get();


            return view('backend.admin.experts.experts', [
                'experts' => $experts,
                'totalExperts' => $totalExperts,
                'latestExperts' => $latestExperts,
                'inactiveExperts' => $inactiveExperts,
                'activeExperts' => $activeExperts,
                'growthRate' => $growthRate,
                'countries' => $countries,
            ]);
        }
        return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
    }
    public function addExpertForm(){
        if (!Session::has('admin')) {
            return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
        }
        $countries = Country::where('status', true)->orderBy('name')->get();
        return view('backend.admin.experts.add', compact('countries'));
    }

    public function addExpert(Request $request){
         // Validation des données
         $validated = $request->validate([
            'lastname'    => 'required|string|max:100',
            'firstname'   => 'required|string|max:100',
            'email'       => 'required|email|unique:experts,email',
            'password'    => 'required|string|min:8|confirmed',
            'phone'       => 'required|regex:/^\+[0-9]{8,20}$/',
            'profession'  => 'required|string|max:100',
            'level'       => 'nullable|string|max:50',
            'gender'      => 'required|string|in:male,female,other',
            'country'     => 'required|string|max:100',
            'bio'         => 'nullable|string|max:255',
            'username'    => 'nullable|string|max:255',
        ], [
            'lastname.required'     => 'Le nom est obligatoire.',
            'lastname.string'       => 'Le nom doit être une chaîne de caractères.',
            'lastname.max'          => 'Le nom ne peut pas dépasser 100 caractères.',

            'firstname.required'    => 'Le prénom est obligatoire.',
            'firstname.string'      => 'Le prénom doit être une chaîne de caractères.',
            'firstname.max'         => 'Le prénom ne peut pas dépasser 100 caractères.',

            'email.required'        => 'L\'adresse email est obligatoire.',
            'email.email'           => 'Veuillez entrer une adresse email valide.',
            'email.unique'          => 'Cet email est déjà utilisé.',

            'password.required'     => 'Le mot de passe est obligatoire.',
            'password.string'       => 'Le mot de passe doit être une chaîne de caractères.',
            'password.min'          => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed'    => 'Les mots de passe ne correspondent pas.',

            'phone.required'        => 'Le numéro de téléphone est obligatoire.',
            'phone.regex'           => 'Le numéro de téléphone doit être au format international (ex : +22912345678).',

            'profession.required'   => 'Le champ profession est obligatoire.',
            'profession.string'     => 'La profession doit être une chaîne de caractères.',
            'profession.max'        => 'La profession ne peut pas dépasser 100 caractères.',

            'level.string'          => 'Le niveau doit être une chaîne de caractères.',
            'level.max'             => 'Le niveau ne peut pas dépasser 50 caractères.',

            'gender.required'       => 'Le champ genre est obligatoire.',
            'gender.string'         => 'Le genre doit être une chaîne de caractères.',
            'gender.in'             => 'Le genre doit être parmi les options suivantes : homme, femme, autre.',

            'country.required'     => 'Le pays est obligatoire.',
            'country.string'       => 'Le pays doit être une chaîne de caractères.',
            'country.max'          => 'Le pays ne peut pas dépasser 100 caractères.',

            'profession.string'     => 'La profession doit être une chaîne de caractères.',
            'profession.max'        => 'La profession ne peut pas dépasser 100 caractères.',

            'username.string' => 'Le nom d\'utilisateur doit être une chaîne de caractères.',
            'username.max' => 'Le nom d\'utilisateur ne doit pas dépasser 255 caractères.',
            'username.unique' => 'Ce nom d\'utilisateur est déjà utilisé, veuillez en choisir un autre.',


            'bio.string'           => 'La présentation doit être une chaîne de caractères.',
            'bio.max'              => 'La présentation ne peut pas dépasser 255 caractères.',
        ]);

            $baseUsername = Str::slug($validated['firstname'] . '-' . $validated['lastname']);
            $username = $baseUsername;
            $counter = 1;

            while (Expert::where('username', $username)->exists()) {
                $username = $baseUsername . $counter++;
            }

            // Générer identifiant unique
            do {
                $identifier = 'EXP-' . strtoupper(Str::random(6));
            } while (Expert::where('identifier', $identifier)->exists());

        // Traitement de la création de l'expert
        try {
            $expert = Expert::create([
                'lastname'   => $validated['lastname'],
                'firstname'  => $validated['firstname'],
                'email'      => $validated['email'],
                'password'   => Hash::make($validated['password']),
                'phone'      => $validated['phone'],
                'country'    => $validated['country'],
                'profession' => $validated['profession'] ?? null,
                'level'      => $validated['level'] ?? null,
                'gender'     => $validated['gender'] ?? null,
                'bio'        => $validated['bio'] ?? null,
                'username'   => $validated['username'] ?? null,
                'status'     => 1,
                'email_code' => random_int(100000, 999999),
                'email_code_expires_at' => now()->addMinutes(30),
                'resend_time' => now(),

                'username' => $username,
                'identifier' => $identifier,
            ]);

            try {
                Mail::send('emails.admin.expert_created', [
                    'code' => $expert->email_code,
                    'expert' => $expert,
                    'email' => $expert->email
                ], function ($message) use ($expert) {
                    $message->to($expert->email);
                    $message->subject('Inscription first TIA');
                });
                return back()->with('success', 'Compte expert créé avec succès!');
            } catch (\Exception $e) {
                // Si l'email n'a pas pu être envoyé
                return back()->withErrors(['email' => 'Impossible d\'envoyer l\'email de vérification. Veuillez réessayer plus tard.']);
            }
        } catch (\Exception $e) {
            // Enregistrer l'erreur dans le log
            Log::error('Erreur lors de l\'enregistrement de l\'expert : ' . $e->getMessage());

            // En cas d'erreur lors de l'enregistrement
            return back()->withInput()->with('error', 'Une erreur est survenue. Veuillez réessayer.');
        }
    }

    public function expertDetails(Expert $expert) {
        $teamIds = Team::whereHas('experts', function ($query) use ($expert) {
            $query->where('expert_id', $expert->id);
        })->pluck('id');
        $projects = Project::whereHas('assignments', function ($query) use ($expert, $teamIds) {
            $query->where('expert_id', $expert->id)
                  ->orWhereIn('team_id', $teamIds);
        })->with(['assignments.team.leader', 'assignments.expert'])->get();

        return view('backend.admin.experts.details', compact('expert', 'projects'));
    }

    public function accept(Expert $expert) {
        if ($expert->status !== 2) {
            return back()->with('error', 'Ce compte ne peut pas être validé.');
        }

        $expert->status = 1;
        $expert->save();
        try {
                Mail::send('emails.expert.accepted', [
                    'expert' => $expert,
                ], function ($message) use ($expert) {
                    $message->to($expert->email);
                    $message->subject('Compte Approuvé !');
                });
            } catch (\Exception $e) {
                Log::error('Erreur lors de l\'envoi de l\'email de validation : ' . $e->getMessage());
                return back()->with('error', 'Une erreur est survenue lors de l\'envoi de l\'email de validation. Veuillez réessayer.');
            }

        return back()->with('success', 'Expert validé avec succès.');
    }

    public function reject(Expert $expert) {
        if ($expert->status !== 2) {
            return back()->with('error', 'Ce compte ne peut pas être rejeté.');
        }

        $expert->status = 3; // rejected
        $expert->save();

        try {
                Mail::send('emails.expert.rejected', [
                    'expert' => $expert,
                ], function ($message) use ($expert) {
                    $message->to($expert->email);
                    $message->subject('Compte Rejeté !');
                });
            } catch (\Exception $e) {
                Log::error('Erreur lors de l\'envoi de l\'email de rejet : ' . $e->getMessage());
                return back()->with('error', 'Une erreur est survenue lors de l\'envoi de l\'email de rejet. Veuillez réessayer.');
            }


        return back()->with('warning', 'Demande rejetée.');
    }




    // PROJECTS
    public function projects(Request $request){

        // Récupérer tous les experts, clients, équipes et projets non affectés
        $experts = Expert::all();
        $clients = Client::all();
        $teams = Team::all();
        $assignedProjectIds = ProjectAssignment::pluck('project_id')->toArray();
        $notAssignedProjects = Project::whereNotIn('id', $assignedProjectIds)->get();

        // Récupérer le statut passé en paramètre (par défaut 'all')
        $status = $request->get('status', 'all');
        $period = $request->input('period', 'last_7_days');

        // Création de la requête pour récupérer les projets
        $query = Project::with(['client', 'assignments', 'latestStatus', 'category', 'teams', 'experts']);

        // Appliquer le filtre en fonction du statut via latestStatus->status
        if ($status !== 'all') {
            $statusMapping = [
                'pending' => 0,
                'in_progress' => 1,
                'completed' => 2,
                'rejected' => 3,
                'overdue' => 4
            ];

            if (isset($statusMapping[$status])) {
                $query->whereHas('latestStatus', function ($q) use ($statusMapping, $status) {
                    $q->where('status', $statusMapping[$status]);
                });
            }
        }

        // Filtrage par période
        $date = now();
        switch ($period) {
            case 'recently_added':
                $query->orderBy('created_at', 'desc');
                break;
            case 'last_month':
                $query->where('created_at', '>=', $date->subMonth());
                break;
            case 'last_7_days':
                $query->where('created_at', '>=', $date->subDays(7));
                break;
        }
        // Récupérer les projets avec le filtre appliqué
        $projects = $query->get();

        return view('backend.admin.projects.projects', compact('projects', 'clients', 'experts', 'teams', 'notAssignedProjects'));
    }


    public function projects1(){
        $experts = Expert::all();
        $clients = Client::all();
        $teams = Team::all();
        $assignedProjectIds = ProjectAssignment::pluck('project_id')->toArray();
        $notAssignedProjects = Project::whereNotIn('id', $assignedProjectIds)->get();
        $projects = Project::with(['client', 'assignments', 'statuses', 'category', 'teams', 'experts',])->get();
        return view('backend.admin.projects.projects', compact('projects', 'clients', 'experts', 'teams', 'notAssignedProjects'));
    }

    public function projectDetails(Project $project){
        $project->load([
            'client', 'assignments', 'statuses', 'category',
            'teams.leader', 'teams.experts', 'experts'
        ]);
        return view('backend.admin.projects.details', compact('project'));
    }

    public function createProjectForm(){
        $experts = Expert::all();
        $clients = Client::all();
        $teams = Team::all();
        $assignedProjectIds = ProjectAssignment::pluck('project_id')->toArray();
        $notAssignedProjects = Project::whereNotIn('id', $assignedProjectIds)->get();
        $projects = Project::with(['client', 'assignments', 'statuses', 'category', 'teams', 'experts',])->get();
        return view('backend.admin.projects.create', compact('projects', 'clients', 'experts', 'teams', 'notAssignedProjects'));
    }
    public function createProject(Request $request){

        $admin = Session::get('admin');

        // Validation des données
        $validated = $request->validate([
            'title' => 'required|string|max:60',
            'client_id' => 'nullable|exists:clients,id',
            'admin_id' => 'nullable|exists:admins,id',
            'deadline' => 'required|date|after:today',
            'priority' => 'required|in:high,medium,low',
            'description' => 'required|string',
        ], [
            'title.required' => 'Le titre est obligatoire.',
            'title.string' => 'Le titre doit être une chaîne de caractères.',
            'title.max' => 'Le titre ne peut pas dépasser 60 caractères.',

            'client_id.exists' => 'Le client sélectionné n’existe pas.',
            'admin_id.exists' => 'L\'admin sélectionné n’existe pas.',

            'deadline.required' => 'La date limite est obligatoire.',
            'deadline.date' => 'La date limite doit être une date valide.',
            'deadline.after' => 'La date limite doit être un jour futur.',

            'priority.required' => 'La priorité est obligatoire.',
            'priority.in' => 'La priorité doit être soit "high", "medium" ou "low".',

            'description.required' => 'La description est obligatoire.',
            'description.string' => 'La description doit être une chaîne de caractères.',
        ]);

        // Création du projet
        Project::create([
            'title' => $validated['title'],
            'client_id' => $validated['client_id'] ?? null,
            'admin_id' => $validated['client_id'] ? null : $admin->id,  // Si client_id est nul, admin_id prend la valeur de $admin->id
            'deadline' => $validated['deadline'],
            'priority' => $validated['priority'],
            'description' => $validated['description'],
        ]);

        // Redirection avec un message
        return redirect()->back()->with('success', 'Projet créé avec succès.');
    }

    public function assignProjectForm(){
        $experts = Expert::all();
        $clients = Client::all();
        $teams = Team::all();
        $assignedProjectIds = ProjectAssignment::pluck('project_id')->toArray();
        $notAssignedProjects = Project::whereNotIn('id', $assignedProjectIds)->get();
        $projects = Project::with(['client', 'assignments', 'statuses', 'category', 'teams', 'experts',])->get();
        return view('backend.admin.projects.assign', compact('projects', 'clients', 'experts', 'teams', 'notAssignedProjects'));
    }
    public function assignProject(Request $request){
        // Validation des données avec messages personnalisés
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'comment' => 'required|string|max:200',
            'team_id' => 'nullable|exists:teams,id',
            'expert_id' => 'nullable|exists:experts,id',
        ], [
            'project_id.required' => 'Veuillez sélectionner un projet.',
            'project_id.exists' => 'Le projet sélectionné est invalide.',
            'team_id.exists' => 'L’équipe sélectionnée est invalide.',
            'expert_id.exists' => 'L’expert sélectionné est invalide.',
            'comment.string' => 'Le commentaire doit être une chaîne de caractères.',
            'comment.max' => 'Le commentaire ne peut pas dépasser 200 caractères.',
        ]);
        $project = Project::find($request->project_id);

        if (!$project) {
            return back()->with('error', 'Le projet sélectionné est introuvable.');
        }
        // Vérifier qu’au moins une assignation est faite (équipe ou expert)
        if (!$request->team_id && !$request->expert_id) {
            return back()->with('error', 'Veuillez sélectionner une équipe ou un expert.');
        }

        // Vérifier qu'un seul type d'assignation est sélectionné (soit team_id, soit expert_id, mais pas les deux)
        if ($request->team_id && $request->expert_id) {
            return back()->with('error', 'Vous ne pouvez pas assigner un projet à la fois à une équipe et à un expert.');
        }

        // Création de l'assignation du projet
        $assignment = new ProjectAssignment();
        $assignment->project_id = $request->project_id;
        $assignment->team_id = $request->team_id;
        $assignment->expert_id = $request->expert_id;
        $assignment->deadline = $project->deadline;

        $assignment->save();

        $status = new ProjectStatus();
        $status->project_id = $request->project_id;
        $status->status = 0;
        $status->comment = $request->comment;
        // $status->comment = trim("$request->comment . Assigné par l'admin " . ($admin->firstname ?? '--') . " " . ($admin->lastname ?? '--'));
        $status->save();

        return redirect()->route('admin.projects')->with('success', 'Projet assigné avec succès.');
    }



   // CLIENTS
    public function clients(){
        if (!Session::has('admin')) {
            return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
        }

        // Récupération des statistiques clients
        $totalClients = Client::count();
        $activeClients = Client::where('status', 1)->count();
        $inactiveClients = Client::where('status', 0)->count();
        $newClients = Client::whereDate('created_at', '>=', now()->subDays(30))->count(); // Clients récents (derniers 30 jours)

        // Récupération de la liste des clients
        $clients = Client::latest()->get();

        $previousMonthClients = Client::whereBetween('created_at', [now()->subMonths(2), now()->subMonth()])->count();
            $growthRate = $previousMonthClients > 0
                ? (($newClients - $previousMonthClients) / $previousMonthClients) * 100
                : ($newClients > 0 ? 100 : 0); // Si aucun client avant, 100% si augmentation sinon 0%

        return view('backend.admin.clients.clients', compact(
                'clients', 'totalClients', 'activeClients', 'inactiveClients', 'newClients', 'growthRate'
            ));
    }

    public function clientDetails(Client $client){
        if (!Session::has('admin')) {
            return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
        }

        // Charger les projets du client avec leur statut
        $client->load('projects');

        // Compter les projets par statut
        $totalProjects = $client->projects->count();

        // Compter les projets pour chaque statut
        $pendingProjects = $client->projects->where('status', 0)->count();
        $inProgressProjects = $client->projects->where('status', 1)->count();
        $completedProjects = $client->projects->where('status', 2)->count();
        $overdueProjects = $client->projects->where('status', 3)->count();
        $rejectedProjects = $client->projects->where('status', 4)->count();

        // Calculer les pourcentages
        $pendingPercentage = $totalProjects > 0 ? ($pendingProjects / $totalProjects) * 100 : 0;
        $inProgressPercentage = $totalProjects > 0 ? ($inProgressProjects / $totalProjects) * 100 : 0;
        $completedPercentage = $totalProjects > 0 ? ($completedProjects / $totalProjects) * 100 : 0;
        $overduePercentage = $totalProjects > 0 ? ($overdueProjects / $totalProjects) * 100 : 0;
        $rejectedPercentage = $totalProjects > 0 ? ($rejectedProjects / $totalProjects) * 100 : 0;
        $otherPercentage = $rejectedPercentage + $pendingPercentage;


        $documents = $client->documents;

        return view('backend.admin.clients.details', compact(
            'client',
            'pendingPercentage',
            'inProgressPercentage',
            'completedPercentage',
            'overduePercentage',
            'rejectedPercentage',
            'totalProjects',
            'otherPercentage',
            'documents'
        ));
    }

    public function createClient(Request $request){
        if (!Session::has('admin')) {
            return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
        }

        $request->validate([
            'firstname'  => 'required|string|max:100',
            'lastname'   => 'required|string|max:100',
            'email'      => 'required|email|max:255|unique:clients,email',
            'password'   => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required', // Assure que le champ est bien soumis
            'phone' => 'required|regex:/^(\+?\d{1,3})?\d{8,15}$/',
            'company'    => 'nullable|string|max:255',
            'position'    => 'nullable|string|max:255',
        ], [
            'firstname.required' => 'Le prénom est obligatoire.',
            'firstname.string' => 'Le prénom doit être une chaîne de caractères.',
            'firstname.max' => 'Le prénom ne peut pas dépasser :max caractères.',

            'lastname.required' => 'Le nom est obligatoire.',
            'lastname.string' => 'Le nom doit être une chaîne de caractères.',
            'lastname.max' => 'Le nom ne peut pas dépasser :max caractères.',

            'email.required' => 'L\'adresse e-mail est obligatoire.',
            'email.email' => 'Veuillez entrer une adresse e-mail valide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',

            'password.required' => 'Le mot de passe est obligatoire.',
            'password.string' => 'Le mot de passe doit être une chaîne de caractères.',
            'password.min' => 'Le mot de passe doit contenir au moins :min caractères.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'password_confirmation.required' => 'Veuillez confirmer votre mot de passe.',

            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'phone.regex' => 'Le numéro de téléphone est invalide.',


            'company.string' => 'Le nom de l\'entreprise doit être une chaîne de caractères.',
            'company.max' => 'Le nom de l\'entreprise ne peut pas dépasser :max caractères.',

            'position.string' => 'Le nom de l\'entreprise doit être une chaîne de caractères.',
            'position.max' => 'Le nom de l\'entreprise ne peut pas dépasser :max caractères.',
        ]);


        // Création du client
        $client = new Client();
        $client->firstname = $request->firstname;
        $client->lastname = $request->lastname;
        $client->email = $request->email;
        $client->password = Hash::make($request->password);
        $client->phone = $request->phone;
        $client->company = $request->company;
        $client->position = $request->position;
        $client->save();
        // Redirection avec message de succès
        return redirect()->back()->with('success', 'Le client a été créé avec succès.');
    }


    // TEAMS

    public function teams(){

        $admin = Session::get("admin");
        $colors = ['bg-purple', 'bg-pink', 'bg-info', 'bg-warning', 'bg-secondary'];
        $statuses = [
            '0' => ['label' => 'Projets En Attente', 'color' => 'bg-info', 'icon' => 'ti ti-clock'],
            '1' => ['label' => 'Projets En Cours', 'color' => 'bg-warning', 'icon' => 'ti ti-loader'],
            '2' => ['label' => 'Projets Terminés', 'color' => 'bg-success', 'icon' => 'ti ti-check'],
            '3' => ['label' => 'Projets En Retard', 'color' => 'bg-danger', 'icon' => 'ti ti-alert-triangle'],
            '4' => ['label' => 'Projets Rejetés', 'color' => 'bg-secondary', 'icon' => 'ti ti-ban'],
        ];
        $teamIds = TeamExpert::pluck('team_id');
        $teams = Team::whereIn('id', $teamIds)
            ->with(['experts', 'projects.category', 'projects.latestStatus'])
            ->get()
            ->map(function ($team) use ($statuses, $colors) {
                $projectsByStatus = $team->projects->groupBy('latestStatus.status');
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

        // $averageTeamReview = TeamReview::whereIn('team_id', $teamIds)->avg('rating') ?? 0;
        // Reviews des équipes
        $averageTeamReview = Review::where('reviewable_type', 'App\Models\Team')->whereIn('reviewable_id', $teamIds)->avg('rating') ?? 0;

        // Récupération des projets d'équipe
        $teamProjects = ProjectAssignment::whereIn('team_id', $teamIds)
            ->with(['project', 'project.category', 'project.latestStatus'])
            ->latest()
            ->get()
            ->groupBy('team_id'); // Regrouper les projets par équipe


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

        $teamsData = [
            'teams' => [
                'list' => $teams,
                'total' => $totalTeams,
            ],
            'reviews' => [
                'team' => $averageTeamReview,
            ],
            'projects' => [
                'teams' => $projectsData,
            ],
        ];

        $totalMembersAllTeams = collect($teams)->sum(function($team) {
            return $team->experts->count();
        });
        $experts = Expert::get();
        $categories = Category::get();
        return view('backend.admin.teams.teams', compact('teams', 'totalTeams', 'teamsData', 'totalMembersAllTeams', 'experts', 'categories'));
    }
    public function addTeamForm(){
        $experts = Expert::get();
        $categories = Category::get();
        return view('backend.admin.teams.add', compact('experts', 'categories'));
    }

    public function addTeam(Request $request){
        if (!Session::has('admin')) {
            return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
        }
        // Validation des données
        $request->validate([
            'name' => 'required|string|max:255',
            'experts' => 'required|array',
            'experts.*' => 'exists:experts,id',
            'leader_id' => 'required|exists:experts,id',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|boolean',
        ], [
            'name.required' => 'Le nom de l\'équipe est requis.',
            'name.string' => 'Le nom de l\'équipe doit être une chaîne de caractères.',
            'name.max' => 'Le nom de l\'équipe ne doit pas dépasser 255 caractères.',

            'experts.required' => 'Veuillez sélectionner au moins un expert.',
            'experts.array' => 'Les experts sélectionnés ne sont pas valides.',
            'experts.*.exists' => 'L\'un des experts sélectionnés n\'existe pas.',

            'leader_id.required' => 'Veuillez sélectionner un chef d\'équipe.',
            'leader_id.exists' => 'Le chef d\'équipe sélectionné n\'existe pas.',

            'category_id.required' => 'Veuillez sélectionner une catégorie.',
            'category_id.exists' => 'La catégorie sélectionnée n\'existe pas.',

            'status.required' => 'Le statut de l\'équipe est requis.',
            'status.boolean' => 'Le statut de l\'équipe doit être valide.',
        ]);


        // Création de l'équipe
        $team = Team::create([
            'name' => $request->name,
            'leader_id' => $request->leader_id,
            'category_id' => $request->category_id,
            'status' => $request->status,
        ]);

        // Association des experts à l'équipe
        $team->experts()->attach($request->experts);

        return back()->with('success', 'Équipe ajoutée avec succès.');
    }

    // public function teams(){
    //     if (Session::has('admin')) {
    //         $colors = ['bg-purple', 'bg-pink', 'bg-info', 'bg-warning', 'bg-secondary'];
    //         $statuses = [
    //             '0' => ['label' => 'Projets En Attente', 'color' => 'bg-info', 'icon' => 'ti ti-clock'],
    //             '1' => ['label' => 'Projets En Cours', 'color' => 'bg-warning', 'icon' => 'ti ti-loader'],
    //             '2' => ['label' => 'Projets Terminés', 'color' => 'bg-success', 'icon' => 'ti ti-check'],
    //             '3' => ['label' => 'Projets En Retard', 'color' => 'bg-danger', 'icon' => 'ti ti-alert-triangle'],
    //             // '4' => ['label' => 'Projets Rejetés', 'color' => 'bg-secondary', 'icon' => 'ti ti-ban'],
    //         ];
    //         $teams = Team::with(['experts', 'projects'])->get()->map(function ($team) use ($statuses, $colors) {
    //             // Groupement des projets par statut
    //             $projectsByStatus = $team->projects->groupBy('status');

    //             // Création des statistiques des projets
    //             $team->projects_stats = collect($statuses)->mapWithKeys(function ($info, $key) use ($projectsByStatus) {
    //                 return [$key => [
    //                     'count' => $projectsByStatus->get($key, collect())->count(),
    //                     'label' => $info['label'],
    //                     'color' => $info['color'],
    //                     'icon' => $info['icon'],
    //                 ]];
    //             });

    //             // Ajout d'une couleur aléatoire à chaque équipe
    //             $team->randomColor = $colors[array_rand($colors)];

    //             return $team;
    //         });
    //         $totalTeams = $teams->count();
    //         return view('backend.admin.teams.teams', compact('teams', 'totalTeams'));
    //     }
    //     return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
    // }


    // TICKETS
    public function tickets(){
        if (Session::has('admin')) {
            return view('backend.admin.tickets.tickets');
         }
        return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');


    }
    public function ticketDetails(){
        if (Session::has('admin')) {
            return view('backend.admin.tickets.details');
         }
        return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');


    }


    // ARTICLES
    public function articles(Request $request){

        // Récupération des paramètres de filtre depuis la requête
        $status = $request->input('status', 'all');
        $period = $request->input('period', 'last_7_days');

        // Initialiser la requête pour récupérer les articles
        $query = Article::with(['expert', 'category'])
            ->withCount(['comments', 'reviews', 'likes', 'views']) // Comptage des commentaires, avis, likes et vues
            ->latest();
        // Filtrage par statut
        if ($status !== 'all') {
            switch ($status) {
                case 'active':
                    $query->whereIn('status', [1, 3]); // Publié ou active
                    break;
                case 'inactive':
                    $query->whereIn('status', [2, 4]); // Rejeté ou desactive
                    break;
                case 'pending':
                    $query->where('status', 0); // En attente
                    break;
            }
        }

        // Filtrage par période
        $date = now();
        switch ($period) {
            case 'recently_added':
                $query->orderBy('created_at', 'desc');
                break;
            case 'last_month':
                $query->where('created_at', '>=', $date->subMonth());
                break;
            case 'last_7_days':
                $query->where('created_at', '>=', $date->subDays(7));
                break;
        }
        // Récupérer les articles filtrés
        $articles = $query->get();
        $totalArticles = $articles->count();

        // Retourner la vue avec les articles filtrés
        return view('backend.admin.articles.articles', compact('articles', 'totalArticles'));
    }
    public function acceptArticle(Request $request, Article $article){
        if (!Session::has('admin')) {
            return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
        }
        $request->validate([
            'note' => 'nullable|string|max:255',
        ], [
            'note.nullable' => 'La note est facultatif.',
            'note.string' => 'La note doit être une chaîne de caractères.',
            'note.max' => 'La note ne peut pas dépasser 255 caractères.',
        ]);
        // Mettre à jour le statut de l'article à "accepté"
        $article->status = 1; // Par exemple, 1 pour "accepté"
        // Ajouter un commentaire, si fourni
        if ($request->has('note')) {
            $article->note = $request->note;
        }
        $article->save();
        return back()->with('success', 'L\'article a été accepté.');
    }
    public function rejectArticle(Request $request, Article $article){
        if (!Session::has('admin')) {
            return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
        }

        $request->validate([
            'note' => 'nullable|string|max:255',
        ], [
            'note.nullable' => 'La note est facultatif.',
            'note.string' => 'La note doit être une chaîne de caractères.',
            'note.max' => 'La note ne peut pas dépasser 255 caractères.',
        ]);
        // Mettre à jour le statut de l'article à "rejeté"
        $article->status = 2; // 2 pour "rejeté"
        if ($request->has('note')) {
            $article->note = $request->note;
        }
        $article->save();
        return back()->with('success', 'L\'article a été rejeté.');
    }


    // ACCOUNT
    public function myprofile(){
        if (Session::has('admin')) {
            $admin = Session::get('admin');
            return view('backend.admin.myprofile', compact('admin'));
         }
        return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
    }
    public function updateMyProfile(Request $request){
        $admin = Session::get('admin');
        // Validation des données du formulaire
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email,' . $admin->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'current_password' => 'nullable|string|min:6',
            'new_password' => 'nullable|string|min:6|confirmed',
        ], [
            'firstname.required' => 'Le prénom est requis.',
            'firstname.string' => 'Le prénom doit être une chaîne de caractères.',
            'firstname.max' => 'Le prénom ne peut pas dépasser 255 caractères.',

            'lastname.required' => 'Le nom est requis.',
            'lastname.string' => 'Le nom doit être une chaîne de caractères.',
            'lastname.max' => 'Le nom ne peut pas dépasser 255 caractères.',

            'email.required' => 'L\'adresse e-mail est requise.',
            'email.email' => 'L\'adresse e-mail doit être valide.',
            'email.max' => 'L\'adresse e-mail ne peut pas dépasser 255 caractères.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',

            'phone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
            'phone.max' => 'Le numéro de téléphone ne peut pas dépasser 20 caractères.',

            'address.string' => 'L\'adresse doit être une chaîne de caractères.',
            'address.max' => 'L\'adresse ne peut pas dépasser 255 caractères.',

            'country.string' => 'Le pays doit être une chaîne de caractères.',
            'country.max' => 'Le pays ne peut pas dépasser 255 caractères.',

            'city.string' => 'La ville doit être une chaîne de caractères.',
            'city.max' => 'La ville ne peut pas dépasser 255 caractères.',

            'postal_code.string' => 'Le code postal doit être une chaîne de caractères.',
            'postal_code.max' => 'Le code postal ne peut pas dépasser 20 caractères.',

            'image.image' => 'Le fichier téléchargé doit être une image.',
            'image.mimes' => 'L\'image doit être de type jpeg, png, jpg ou gif.',
            'image.max' => 'L\'image ne peut pas dépasser 2 Mo.',

            'current_password.string' => 'Le mot de passe actuel doit être une chaîne de caractères.',
            'current_password.min' => 'Le mot de passe actuel doit comporter au moins 6 caractères.',

            'new_password.string' => 'Le nouveau mot de passe doit être une chaîne de caractères.',
            'new_password.min' => 'Le nouveau mot de passe doit comporter au moins 6 caractères.',
            'new_password.confirmed' => 'Les mots de passe ne correspondent pas.',
        ]);
        // Mise à jour des informations de l'administrateur
        $admin->firstname = $validated['firstname'];
        $admin->lastname = $validated['lastname'];
        $admin->email = $validated['email'];
        $admin->phone = $validated['phone'] ?? $admin->phone;
        $admin->address = $validated['address'] ?? $admin->address;
        $admin->country = $validated['country'] ?? $admin->country;
        $admin->city = $validated['city'] ?? $admin->city;
        $admin->postal_code = $validated['postal_code'] ?? $admin->postal_code;
        // Si une nouvelle photo de profil est téléchargée
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('profiles/admins', 'public');
            // Supprimer l'ancienne photo de profil si elle existe
            if ($admin->image && Storage::exists('public/' . $admin->image)) {
                Storage::delete('public/' . $admin->image);
            }
            $admin->image = $imagePath;
        }

        // Changement de mot de passe
        if ($request->filled('current_password') && $request->filled('new_password')) {
            if (Hash::check($request->current_password, $admin->password)) {
                $admin->password = Hash::make($validated['new_password']);
            } else {
                return redirect()->back()->with('error', 'Le mot de passe actuel est incorrect.');
            }
        }
        // Sauvegarder les modifications
        $admin->save();
        // Retourner à la vue avec un message de succès
        return redirect()->route('admin.myprofile')->with('success', 'Profil mis à jour avec succès.');
    }


    // SETTINGS
    public function maintenance(){
        return view('backend.admin.settings.maintenance');;
    }

    public function email(){
        return view('backend.admin.settings.email');
    }


    // COUNTRIES
    public function countries(){
        $countries = Country::orderBy('name')->get();
        $allActive = $countries->every(fn($country) => $country->status);
        return view('backend.admin.countries', compact('countries', 'allActive'));
    }

    public function configCountries(Request $request){
        if ($request->has('status')) {
            foreach ($request->input('status') as $countryId => $status) {
                $country = Country::find($countryId);
                if ($country) {
                    $country->status = (bool) $status; // Convertir en booléen
                    $country->save();
                }
            }

            return redirect()->route('admin.countries')->with('success', 'Les statuts des pays ont été mis à jour avec succès.');
        }

        return redirect()->route('admin.countries')->with('error', 'Aucune modification n\'a été apportée.');
    }

    public function addCountry(Request $request){
        // Validation des données
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'iso_code' => 'required|string|min:2|unique:countries,iso_code|max:3|alpha', // Validation ISO code (lettres uniquement, 2 ou 3 caractères)
            'country_code' => 'required|string|regex:/^\+?\d{1,5}$/', // Validation de l'indicatif pays (peut commencer par + suivi de 1 à 5 chiffres)
        ], [
            'name.required' => 'Le nom du pays est obligatoire.',
            'name.string' => 'Le nom du pays doit être une chaîne de caractères.',
            'name.max' => 'Le nom du pays ne doit pas dépasser 255 caractères.',

            'iso_code.required' => 'Le code ISO est obligatoire.',
            'iso_code.string' => 'Le code ISO doit être une chaîne de caractères.',
            'iso_code.min' => 'Le code ISO doit avoir 2 ou 3 caractères.',
            'iso_code.unique' => 'Ce code ISO est déjà utilisé.',
            'iso_code.max' => 'Le code ISO doit avoir 2 ou 3 caractères.',
            'iso_code.alpha' => 'Le code ISO doit uniquement contenir des lettres.',

            'country_code.required' => 'L\'indicatif pays est obligatoire.',
            'country_code.string' => 'L\'indicatif pays doit être une chaîne de caractères.',
            'country_code.regex' => 'L\'indicatif pays doit être un nombre valide, pouvant commencer par + (ex : +229).',
        ]);
        // Création d'un nouveau pays dans la base de données
        Country::create([
            'name' => $validated['name'],
            'iso_code' => $validated['iso_code'], // Utilisation du code ISO
            'country_code' => $validated['country_code'],
            'status' => 1, // Pays ajouté comme actif par défaut
        ]);

        // Retourner vers la liste des pays avec un message de succès
        return redirect()->route('admin.countries')->with('success', 'Le pays a été ajouté avec succès.');
    }

    public function deleteCountry($id){
        $country = Country::find($id);
        if ($country) {
            $country->delete();

            return back()->with('success', 'Le pays a été supprimé avec succès.');
        }
        return back()->with('error', 'Le pays n\'existe pas.');
    }

    // ACTIVITIES DOMAINS
    public function domains(){
        // $domains = Domain::with('opportunities')->orderBy('name')->get();
        $domains = Domain::with('opportunities')->orderBy('name')->get();
        $totalDomains = $domains->count();
        $totalOpportunities = $domains->sum(function($domain) { return $domain->opportunities->count(); });
        $totalTypeExperts = $domains->sum(function($domain) { return $domain->experts->count(); });
        return view('backend.admin.domains', compact('domains', 'totalDomains', 'totalOpportunities', 'totalTypeExperts'));
    }
    public function deleteDomain($id){
        $domain = Domain::find($id);
        if (!$domain) {
            return back()->with('error', 'Domaine introuvable.');
        }
        foreach ($domain->opportunities as $opportunity) {
            $opportunity->delete(); // Supprimer l'opportunité
        }
        foreach ($domain->experts as $expert) {
            $expert->delete(); // Supprimer l'expert
        }
         // Supprimer les relations dans la table pivot 'domain_services' (liens avec les services)
        $domain->services()->detach(); // Retirer la relation avec les services
        $domain->delete();
        return back()->with('success', 'Domaine supprimé avec succès.');
    }
    public function updateStatusDomain($id, Request $request){

        $domain = Domain::find($id);
        if (!$domain) {
            return redirect()->route('admin.domains')->with('error', 'Domaine introuvable.');
        }
        // Met à jour le statut
        $domain->status = $request->input('status');
        $domain->save();
        return redirect()->route('admin.domains')->with('success', 'Domaine mis à jour avec succès.');
    }
    public function addDomain(Request $request){

        $request->validate([
            'name' => 'required|unique:domains,name',
            'description' => 'nullable|string',
            'experts' => 'required|array|min:1',
            'opportunities' => 'required|array|min:1',
        ], [
            'name.required' => 'Le nom du domaine est obligatoire.',
            'name.unique' => 'Le nom du domaine doit être unique.',
            'description.string' => 'La description doit être une chaîne de caractères valide.',
            'experts.required' => 'Veuillez ajouter au moins un expert.',
            'experts.array' => 'Les experts doivent être sous forme de tableau.',
            'experts.min' => 'Veuillez ajouter au moins un expert.',
            'opportunities.required' => 'Veuillez ajouter au moins une opportunité.',
            'opportunities.array' => 'Les opportunités doivent être sous forme de tableau.',
            'opportunities.min' => 'Veuillez ajouter au moins une opportunité.',
        ]);

        // Création du domaine
        $domain = Domain::create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);

        // Ajouter les experts au domaine
        foreach ($request->input('experts') as $expert) {
            $domain->experts()->create([
                'name' => $expert
            ]);
        }

        // Ajouter les opportunités au domaine
        foreach ($request->input('opportunities') as $opportunity) {
            $domain->opportunities()->create([
                'opportunity' => $opportunity
            ]);
        }
        // Retourner une réponse avec succès
        return back()->with('success', 'Domaine ajouté avec succès.');
    }

    // SERVICES
    public function services(){

        $services = Service::with('domains')->orderBy('name')->get();
        $totalServices = $services->count();
        $totalActive = $services->where('status', true)->count();
        $totalInactive = $services->where('status', false)->count();
        $domains = Domain::where('status', true)->orderBy('name')->get();
        return view('backend.admin.services', compact('services', 'totalServices', 'totalActive', 'totalInactive', 'domains'));
    }
    public function addService(Request $request){

        // Validation des données envoyées
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:Experts,Commanditaires',
            'description' => 'required|string',
            'domains' => 'required|array|min:1',  // Validation des domaines associés
            'domains.*' => 'exists:domains,id'    // Validation que les ID des domaines existent bien
        ], [
            'name.required' => 'Le nom du service est obligatoire.',
            'name.string' => 'Le nom du service doit être une chaîne de caractères valide.',
            'name.max' => 'Le nom du service ne doit pas dépasser 255 caractères.',

            'type.required' => 'Le type de service est obligatoire.',
            'type.string' => 'Le type de service doit être une chaîne de caractères.',
            'type.in' => 'Le type de service doit être soit "Experts" soit "Commanditaires".',

            'description.string' => 'La description doit être une chaîne de caractères valide.',
            'description.required' => 'Le champp description est obligatoire.',

            'domains.required' => 'Vous devez sélectionner au moins un domaine.',
            'domains.array' => 'Les domaines doivent être un tableau.',
            'domains.min' => 'Vous devez sélectionner au moins un domaine.',

            'domains.*.exists' => 'Le domaine sélectionné n\'existe pas.',
        ]);
        // Créer le service
        $service = Service::create([
            'name' => $request->input('name'),
            'type' => $request->input('type'),
            'description' => $request->input('description', null), // défaut : null si non spécifié
        ]);

        // Attacher les domaines au service
        $service->domains()->attach($request->input('domains'));

        // Retourner une réponse avec un message de succès
        return back()->with('success', 'Service ajouté avec succès.');
    }
    public function updateStatusService($id, Request $request){

        $service = Service::find($id);
        if (!$service) {
            return redirect()->route('admin.services')->with('error', 'Service introuvable.');
        }
        // Met à jour le statut
        $service->status = $request->input('status');
        $service->save();
        return redirect()->route('admin.services')->with('success', 'Service mis à jour avec succès.');
    }

    public function deleteService($id) {
        if (!Session::has('admin')) {
            return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
        }
        $service = Service::find($id);
        if (!$service) {
            return back()->with('error', 'Service introuvable.');
        }
        // Supprimer la relation dans la table pivot 'domain_services'
        $service->domains()->detach();
        // Supprimer le service
        $service->delete();
        return back()->with('success', 'Service supprimé avec succès.');
    }


    // LOCATIONS
    public function locations(){
        if (Session::has('admin')) {
            $locations = Location::orderBy('name')->get();
            $totalLocations = $locations->count();
            $openedLocations = $locations->where('status', true)->count();
            $closedLocations = $locations->where('status', false)->count();
            return view('backend.admin.locations', compact('locations', 'totalLocations', 'openedLocations', 'closedLocations'));
        }
        return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
    }

    public function deleteLocation($id){
        if (!Session::has('admin')) {
            return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
        }
        $location = Location::find($id);
        if (!$location) {
            return back()->with('error', 'Emplacement introuvable.');
        }
        $location->delete();
        return back()->with('success', 'Emplacement supprimé avec succès.');
    }

    public function updateStatusLocation($id, Request $request){
        if (!Session::has('admin')) {
            return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter!');
        }
        $location = Location::find($id);
        if (!$location) {
            return redirect()->route('admin.domains')->with('error', 'Emplacement introuvable.');
        }
        // Met à jour le statut
        $location->status = $request->input('status');
        $location->save();
        return redirect()->route('admin.domains')->with('success', 'Emplacement mis à jour avec succès.');
    }


    public function addLocation(Request $request){

        $request->validate([
            'name' => 'required|string|max:255',         // Nom de l'emplacement (obligatoire)
            'address' => 'required|string|max:255',      // Adresse (obligatoire)
            'phone' => 'nullable|string|max:20',         // Numéro de téléphone (optionnel)
            'email' => 'nullable|email|max:255',         // Email (optionnel)
            'details' => 'nullable|string',              // Détails supplémentaires (optionnel)
            'map_link' => 'nullable|string',              // Détails supplémentaires (optionnel)
        ], [
            'name.required' => 'Le nom de l\'emplacement est obligatoire.',
            'name.string' => 'Le nom de l\'emplacement doit être une chaîne de caractères.',
            'name.max' => 'Le nom de l\'emplacement ne peut pas dépasser 255 caractères.',

            'address.required' => 'L\'adresse est obligatoire.',
            'address.string' => 'L\'adresse doit être une chaîne de caractères.',
            'address.max' => 'L\'adresse ne peut pas dépasser 255 caractères.',

            'phone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
            'phone.max' => 'Le numéro de téléphone ne peut pas dépasser 20 caractères.',

            'email.email' => 'Veuillez entrer une adresse email valide.',
            'email.max' => 'L\'adresse email ne peut pas dépasser 255 caractères.',
            'details.string' => 'Les détails doivent être une chaîne de caractères.',
            'map_link.string' => 'Le lien map doit être une chaîne de caractères.',

        ]);


        // Création d'un nouvel emplacement avec les données validées
        $location = new Location();
        $location->name = $request->input('name');
        $location->address = $request->input('address');
        $location->phone = $request->input('phone');
        $location->email = $request->input('email');
        $location->details = $request->input('details');
        $location->status = true; // Par défaut, l'emplacement est actif
        $location->save();
        // Retourner une réponse avec un message de succès
        return redirect()->route('admin.locations')->with('success', 'Emplacement ajouté avec succès!');
    }
}
