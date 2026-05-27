<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AdminAuthController extends Controller{

    public function login(){
        if(Session::has("admin")){
            return redirect()->route('admin.dashboard')->with('success', 'Connecté ! ');
        }
        return view('backend.admin.auth.login');
    }
    public function access(Request $request) {
        $admin = Admin::where("email", $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->with("error", "Mot de passe ou email incorrect");
        }

        if ($admin->status === 1) {
            $admin->last_login_at = Carbon::now();
            $admin->save();
            Session::put("admin", $admin);
            return redirect()->route('admin.dashboard')->with('success', 'Content de vous revoir !');
        }

        if ($admin->status === 0) {
            $verification_code = random_int(100000, 999999);
            $admin->verification_code = $verification_code;
            $admin->verification_code_expires_at = Carbon::now()->addMinutes(30);
            $admin->save();

            try {
                Mail::send('backend.admin.emails.verification_email', [
                    'code' => $verification_code,
                    'admin' => $admin,
                    'email' => $admin->email
                ], function ($message) use ($admin) {
                    $message->to($admin->email);
                    $message->subject('Nouveau Code de Vérification');
                });
            } catch (\Exception $e) {
                return back()->with('error', 'Erreur lors de l\'envoi du mail. Réessayez plus tard.');
            }

            return redirect()->route('admin.verification.form', ['email' => $admin->email])
                             ->with('success', 'Veuillez valider votre compte. Un code a été envoyé par email.');
        }

        return abort(403, 'Veuillez contacter le support !');
    }

    public function logout(){
        Session::forget("admin");
        return redirect()->route('admin.login')->with('warning', 'Vous êtes déconnecté!');
    }

    public function sendResetLink(Request $request) {
        // Valider l'email
        $request->validate([
            'email' => 'required|email|exists:admins,email',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if ($admin) {
            $token = Str::random(60);
            $admin->password_reset_token = $token;
            $admin->password_reset_expires_at = now()->addHours(1);  // Le lien expire après 1 heure
            $admin->save();

            // Envoi du lien par email
            try {
                Mail::send('emails.admin.password-reset', [
                    'token' => $token,
                    'admin' => $admin,
                    'email' => $admin->email
                ], function ($message) use ($admin) {
                    $message->to($admin->email);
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
        $admin = Admin::where('password_reset_token', $token)
                        ->where('password_reset_expires_at', '>', now())
                        ->first();

        if (!$admin) {
            return redirect()->route('admin.forgot-password')->with('error', 'Le lien de réinitialisation est invalide ou a expiré.');
        }
        return view('backend.admin.auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request) {
        $request->validate([
            'token' => 'required',
            'password' => 'required|confirmed|min:8',
        ]);

        // Vérifier si le token est valide et non expiré
        $admin = Admin::where('password_reset_token', $request->token)
                        ->where('password_reset_expires_at', '>', now())
                        ->first();

        if (!$admin) {
            return back()->with('error', 'Le lien de réinitialisation est invalide ou a expiré.');
        }

        // Réinitialiser le mot de passe
        $admin->password = Hash::make($request->password);
        $admin->password_reset_token = null; // Supprimer le token
        $admin->password_reset_expires_at = null;
        $admin->save();
        return redirect()->route('admin.login')->with('success', 'Votre mot de passe a été réinitialisé avec succès.');
    }

}
