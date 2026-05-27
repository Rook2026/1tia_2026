<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Expert;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;


class ExpertAuthController extends Controller{

    public function login(){
        if(Session::has("expert")){
            return redirect()->route('expert.dashboard')->with('success', 'Connecté ! ');
        }
        return view('backend.expert.auth.login');
    }

    public function register(){
        if(Session::has("expert")){
            return redirect()->route('expert.dashboard')->with('success', 'Connecté ! ');
        }
        return view('backend.expert.auth.register');
    }

    public function access(Request $request) {
        $expert = Expert::where("email", $request->email)->first();

        if (!$expert || !Hash::check($request->password, $expert->password)) {
            return back()->with("error", "Mot de passe ou email incorrect");
        }

        if ($expert->status === 1) {
            $expert->last_login_at = Carbon::now();
            $expert->save();
            Session::put("expert", $expert);
            return redirect()->route('expert.dashboard')->with('success', 'Content de vous revoir !');
        }

        if ($expert->status === 2) {
            return back()->with('info', 'Votre compte est en cours de validation par l\'administrateur. Vous recevrez un email dès qu\'il sera activé.');
        }


        if ($expert->status === 0) {
            $email_code = random_int(100000, 999999);
            $expert->email_code = $email_code;
            $expert->email_code_expires_at = Carbon::now()->addMinutes(30);
            $expert->resend_time = Carbon::now();
            $expert->save();

            try {
                Mail::send('emails.expert.verificationEmail', [
                    'code' => $email_code,
                    'expert' => $expert,
                    'email' => $expert->email
                ], function ($message) use ($expert) {
                    $message->to($expert->email);
                    $message->subject('Nouveau Code de Vérification');
                });
            } catch (\Exception $e) {
                return back()->with('error', 'Erreur lors de l’envoi de l’email de vérification. Réessayez plus tard.');
            }

            return redirect()->route('expert.verification.form', ['email' => $expert->email])
                            ->with('error', 'Veuillez valider votre compte.');
        }

        return back()->with('error', 'Veuillez contacter le support !');
    }

    public function createExpert(Request $request){
        if (Session::has('expert')) {
            return redirect()->route('expert.dashboard')->with('success', 'Connecté !');
        }
        $validated = $request->validate([
            'lastname'    => 'required|string|max:100',
            'firstname'   => 'required|string|max:100',
            'email'       => 'required|email|unique:experts,email',
            'password'    => 'required|string|min:8|confirmed',
            'phone'       => 'required|regex:/^\+[0-9]{8,20}$/',
            'profession'  => 'nullable|string|max:100',
            'level'       => 'nullable|string|max:50',
            'gender'      => 'nullable|string|in:male,female,other',
            'country'     => 'required|string|max:100',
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

            'profession.string'     => 'La profession doit être une chaîne de caractères.',
            'profession.max'        => 'La profession ne peut pas dépasser 100 caractères.',

            'level.string'          => 'Le niveau doit être une chaîne de caractères.',
            'level.max'             => 'Le niveau ne peut pas dépasser 50 caractères.',

            'gender.string'         => 'Le genre doit être une chaîne de caractères.',
            'gender.in'             => 'Le genre doit être parmi les options suivantes : homme, femme, autre.',

            'country.required'      => 'Le pays est obligatoire.',
            'country.string'       => 'Le pays doit être une chaîne de caractères.',
            'country.max'          => 'Le pays ne peut pas dépasser 100 caractères.',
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
                'status'     => 0,
                'email_code' => random_int(100000, 999999),
                'email_code_expires_at' => now()->addMinutes(30),
                'resend_time' => now(),
                'username' => $username,
                'identifier' => $identifier,
            ]);
            $expert->refresh();
        } catch (\Exception $e) {
            // Enregistrer l'erreur dans le log
            Log::error('Erreur lors de l\'enregistrement de l\'expert : ' . $e->getMessage());

            // En cas d'erreur lors de l'enregistrement
            return back()->withInput()->with('error', 'Une erreur est survenue. Veuillez réessayer.');
        }

        try {
                Mail::send('emails.expert.verificationEmail', [
                    'code' => $expert->email_code,
                    'expert' => $expert,
                    'email' => $expert->email
                ], function ($message) use ($expert) {
                    $message->to($expert->email);
                    $message->subject('Vérification de compte');
                });

                return redirect()->route('expert.verification.form', ['email' => $expert->email])
                    ->with('info', 'Un code de vérification a été envoyé à votre e-mail.');
            } catch (\Exception $e) {
                Log::info("Tentative d'envoi de mail à " . $expert->email);
                return back()->withErrors(['email' => 'Impossible d\'envoyer l\'email de vérification. Veuillez réessayer plus tard.']);
            }
    }

    public function verifyEmail(Request $request){
        return view('backend.expert.auth.verify', ['email' => $request->query('email')]);
    }

    public function resendEmailCode(Request $request){
        $expert = Expert::where('email', $request->email)->first();
        if ($expert) {
            $lastResend = $expert->resend_time ? Carbon::parse($expert->resend_time) : null;
            if ($lastResend && $lastResend->addMinutes(1) > now()) {
                return back()->with('error', 'Veuillez patienter 1 min avant de renvoyer le code.');
            }
            $expert->email_code = random_int(100000, 999999);
            $expert->email_code_expires_at = now()->addMinutes(30);
            $expert->resend_time = now();
            $expert->save();

            // Envoi du code par email...
            Mail::send('emails.expert.verificationEmail', [
                'code' => $expert->email_code,
                'expert' => $expert,
                'email' => $expert->email
            ], function ($message) use ($expert) {
                $message->to($expert->email);
                $message->subject('Nouveau Code de Vérification');
            });
            return back()->with('info', 'Un nouveau code a été envoyé à votre email.');
        }
        return back()->with('error', 'Utilisateur introuvable.');
    }

    public function verifyCode(Request $request){
        // Valider les champs
        $request->validate([
            'digit-1' => 'required|digits:1',
            'digit-2' => 'required|digits:1',
            'digit-3' => 'required|digits:1',
            'digit-4' => 'required|digits:1',
            'digit-5' => 'required|digits:1',
            'digit-6' => 'required|digits:1',
            'email'   => 'required|email|exists:experts,email',
        ], [
            'digit-1.required' => 'Le 1er chiffre est requis.',
            'digit-1.digits'   => 'Le 1er chiffre doit être un chiffre.',
            'digit-2.required' => 'Le 2e chiffre est requis.',
            'digit-2.digits'   => 'Le 2e chiffre doit être un chiffre.',
            'digit-3.required' => 'Le 3e chiffre est requis.',
            'digit-3.digits'   => 'Le 3e chiffre doit être un chiffre.',
            'digit-4.required' => 'Le 4e chiffre est requis.',
            'digit-4.digits'   => 'Le 4e chiffre doit être un chiffre.',
            'digit-5.required' => 'Le 5e chiffre est requis.',
            'digit-5.digits'   => 'Le 5e chiffre doit être un chiffre.',
            'digit-6.required' => 'Le 6e chiffre est requis.',
            'digit-6.digits'   => 'Le 6e chiffre doit être un chiffre.',
            'email.required'   => 'L\'adresse email est requise.',
            'email.email'      => 'L\'adresse email doit être valide.',
            'email.exists'     => 'Aucun compte n\'est associé à cette adresse email.',
        ]);

        $email = $request->input('email');
        $enteredCode = $request->input('digit-1') .
                    $request->input('digit-2') .
                    $request->input('digit-3') .
                    $request->input('digit-4') .
                    $request->input('digit-5') .
                    $request->input('digit-6');

        $expert = Expert::where('email', $email)->first();
        if ($expert->email_verified_at) {
            return redirect()->route('expert.login')->with('info', 'Votre compte est déjà vérifié.');
        }

        // Vérifier si le code a expiré
        if ($expert && $expert->email_code_expires_at && $expert->email_code_expires_at < now()) {
            return back()->with('error', 'Le code a expiré. Veuillez en demander un nouveau.');
        }

        if (!$expert) {
            return back()->withErrors(['error' => 'Compte introuvable.']);
        }

        // Vérifier si le code est correct et non expiré
        if ($expert->email_code == $enteredCode && Carbon::now()->lt($expert->email_code_expires_at)) {
            $expert->email_verified_at = now();
            $expert->status = 2;               // pending for admin
            $expert->email_code = null;
            $expert->email_code_expires_at = null;
            $expert->save();

            // Essayer d'envoyer l'email de confirmation
            try {
                Mail::send('emails.expert.verified', [
                    'expert' => $expert,
                ], function ($message) use ($expert) {
                    $message->to($expert->email);
                    $message->subject('Compte vérifié !');
                });
            } catch (\Exception $e) {
                // Si une erreur survient, afficher l'exception dans le log et dans l'interface utilisateur
                Log::error('Erreur lors de l\'envoi de l\'email de vérification : ' . $e->getMessage());
                return back()->with('error', 'Une erreur est survenue lors de l\'envoi de l\'email de vérification. Veuillez réessayer.');
            }
            Session::put("expert", $expert);
            return redirect()->route('expert.login')->with('warning', 'Veuillez vous connecter !');
        }
        return back()->with('error', 'Le code est incorrect.');
    }


    public function logout(){
        Session::forget("expert");
        return redirect()->route('expert.login')->with('success', 'Vous êtes déconnecté !');
    }


    public function sendResetLink(Request $request) {
        // Valider l'email
        $request->validate([
            'email' => 'required|email|exists:experts,email',
        ]);

        // Trouver l'expert
        $expert = Expert::where('email', $request->email)->first();

        if ($expert) {
            // Générer un token de réinitialisation unique
            $token = Str::random(60);
            $expert->password_reset_token = $token;
            $expert->password_reset_expires_at = now()->addHours(1);  // Le lien expire après 1 heure
            $expert->save();

            // Envoi du lien par email
            try {
                Mail::send('emails.expert.password-reset', [
                    'token' => $token,
                    'expert' => $expert,
                    'email' => $expert->email
                ], function ($message) use ($expert) {
                    $message->to($expert->email);
                    $message->subject('Réinitialisation de votre mot de passe');
                });
                return back()->with('success', 'Un lien de réinitialisation a été envoyé à votre adresse e-mail.');
            } catch (\Exception $e) {
                return back()->with('error', 'Erreur lors de l\'envoi de l\'email.');
            }
        }
        return back()->with('error', 'Aucun compte trouvé avec cet email.');
    }

    public function showResetPasswordForm($token) {
        $expert = Expert::where('password_reset_token', $token)
                        ->where('password_reset_expires_at', '>', now())
                        ->first();

        if (!$expert) {
            return redirect()->route('expert.forgot-password')->with('error', 'Le lien de réinitialisation est invalide ou a expiré.');
        }
        return view('backend.expert.auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request) {
        $request->validate([
            'token' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        $expert = Expert::where('password_reset_token', $request->token)
                        ->where('password_reset_expires_at', '>', now())
                        ->first();

        if (!$expert) {
            return back()->with('error', 'Le lien de réinitialisation est invalide ou a expiré.');
        }

        // Réinitialisation de mot de passe
        $expert->password = Hash::make($request->password);
        $expert->password_reset_token = null; // Supprimer le token
        $expert->password_reset_expires_at = null;
        $expert->save();
        return redirect()->route('expert.login')->with('success', 'Votre mot de passe a été réinitialisé avec succès.');
    }

}

