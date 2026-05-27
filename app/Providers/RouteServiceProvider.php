<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class RouteServiceProvider extends ServiceProvider {
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(){
        Route::bind('expert', function ($value) {
            $expert = \App\Models\Expert::where('username', $value)->first();
            if (!$expert) {
                $old = \App\Models\OldUsername::where('old_username', $value)->first();
                if ($old && $old->expert) {
                    // Redirection vers le nouveau profil
                    redirect()->route('expert.details', ['expert' => $old->expert->username], 301)->send();
                    exit; // important après redirection forcée
                }
                abort(404);
            }
            return $expert;
        });
    }
}
