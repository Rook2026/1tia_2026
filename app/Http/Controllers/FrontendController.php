<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Domain;
use App\Models\Expert;
use App\Models\Service;
use App\Models\ContactMessage;
use App\Models\Section;
use Illuminate\Support\Facades\Mail;


class FrontendController extends Controller {


    public function home(){
        $articles = Article::where('status', 1)->paginate(3);
        $domains = Domain::where('status', 1)->with('opportunities')->paginate(6);
        $experts = Expert::where('status', 1)->get();
        $vision = Section::where('type', 'vision')->where('page', 'Accueil')->first();
        $position = Section::where('type', 'position')->where('page', 'Accueil')->first();
        $commercial = Section::where('type', 'commercial')->where('page', 'Accueil')->first();
        $services = Service::where('status', 1)->paginate(6);
        return view('frontend.home', compact('articles', 'domains', 'services', 'experts', 'vision', 'position','commercial'));
    }

     public function home1(){
        $articles = Article::where('status', 1)->paginate(3);
        $domains = Domain::where('status', 1)->with('opportunities')->paginate(6);
        $experts = Expert::where('status', 1)->get();

        $services = Service::where('status', 1)->paginate(6);
        return view('frontend.home1', compact('articles', 'domains', 'services', 'experts'));
    }
    public function services(){
        $domains = Domain::with('opportunities')->get();
        $services = Service::where('status', 1)->get();

        return view('frontend.services.services', compact('domains', 'services'));
    }

    public function domainDetails(Domain $domain){
        return view('frontend.services.details', compact('domain'));
    }


    // CONTACT
    public function contact(){
        return view('frontend.contact');
    }
    public function contactSend(Request $request) {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ], [
            'name.required'    => 'Le nom est obligatoire.',
            'name.string'      => 'Le nom doit être une chaîne de caractères.',
            'name.max'         => 'Le nom ne peut pas dépasser 255 caractères.',

            'email.required'   => 'L\'adresse e-mail est obligatoire.',
            'email.email'      => 'L\'adresse e-mail doit être valide.',

            'phone.required'   => 'Le numéro de téléphone est obligatoire.',
            'phone.string'     => 'Le téléphone doit être une chaîne de caractères.',
            'phone.max'        => 'Le téléphone ne peut pas dépasser 20 caractères.',

            'subject.required' => 'Le sujet est obligatoire.',
            'subject.string'   => 'Le sujet doit être une chaîne de caractères.',
            'subject.max'      => 'Le sujet ne peut pas dépasser 255 caractères.',

            'message.required' => 'Le message est obligatoire.',
            'message.string'   => 'Le message doit être une chaîne de caractères.',
        ]);

        // Sauvegarde du message en base
        $contact = ContactMessage::create($validated);

        // Envoi du mail
        Mail::send('emails.contact.send', ['contact' => $contact], function ($message) use ($contact) {
            $message->to('contact@first-tia.com') // adresse de l'admin
                    ->subject('Nouveau message : ' . $contact->subject);
        });
        return back()->with('success', 'Votre message a bien été envoyé !');
    }



    // ABOUT
    public function about(){
        $experts = Expert::where('status', 1)->get();
        return view('frontend.about', compact('experts'));
    }



    // BLOGS / ARTICLES
    public function blogs(){
        $articles = Article::where('status', 1)->paginate(8);
        return view('frontend.blogs.blogs', compact('articles'));
    }
    public function blogDetails(Article $article){
        $article->registerView();
        $views_count = $article->views()->count();
        $articles = Article::where('status', 1)
            ->where('id', '<>', $article->id) // '<>' est plus clair que '!='
            ->withCount('views') // Compter les vues
            ->latest() // Trier par ordre décroissant
            ->paginate(8); // Paginer les résultats
        return view('frontend.blogs.details', compact('article', 'articles', 'views_count'));
    }

    // EXPERTS
    public function experts(){
        $experts = Expert::where('status', 1)->get();
        return view('frontend.experts.experts', compact('experts'));
    }
    public function expertDetails(Expert $expert) {
        // Charger les relations avec compteurs pour optimiser l'affichage des statistiques
        $projects = $expert->allProjects()->get();
        $expert->loadCount(['projects', 'articles']);
        $expert->total_projects_count = $projects->count();
        // Charger les relations nécessaires
        $expert->load([
            'projects',
            'teams',
            'articles',
            'documents',
            'comments',
            'likes',
            'reviews',
            'views',
            'skills',
            'interests',
        ]);

        // Ajouter une couleur aléatoire à chaque intérêt (via map)
        $colors = ['bg-info', 'bg-warning', 'bg-danger', 'bg-primary', 'bg-success', 'bg-pink'];
        $expert->interests->transform(function ($interest) use ($colors) {
            $interest->color = $colors[array_rand($colors)];
            return $interest;
        });

        return view('frontend.experts.details', compact('expert', 'projects'));
    }




    // PROJECTS // REALIZATIONS
    public function projects(){
        return view('frontend.projects.projects');
    }

    public function projectDetails(){
        return view('frontend.projects.details');
    }



    // POLICIES
    public function termsConditons(){
        return view('frontend.terms_conditions');
    }
    public function privacyPolicy(){
        return view('frontend.privacy_policy');
    }


}
