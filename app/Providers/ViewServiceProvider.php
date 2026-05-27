<?php

namespace App\Providers;

use App\Models\Contact;
use App\Models\Social;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;



class ViewServiceProvider extends ServiceProvider
{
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
    public function boot(): void
    {
         View::composer('*', function ($view) {


             // Réseaux sociaux
            if (Schema::hasTable('socials')) {
                $footerSocials = Social::where('status', 1)
                    ->select('name', 'url', 'icon', 'image')
                    ->get();

                // Partager les données
                $view->with([
                    'footerSocials' => $footerSocials,
                    'facebook' => $footerSocials->firstWhere('name', 'facebook'),
                    'twitter' => $footerSocials->firstWhere('name', 'twitter'),
                    'tiktok' => $footerSocials->firstWhere('name', 'tiktok'),
                    'instagram' => $footerSocials->firstWhere('name', 'instagram'),
                    'youtube' => $footerSocials->firstWhere('name', 'youtube'),
                    'linkedin' => $footerSocials->firstWhere('name', 'linkedin'),
                    'text' => $footerSocials->firstWhere('name', 'text'),
                ]);
            } else {
                // Si la table n’existe pas, on partage une collection vide
                $view->with([
                    'footerSocials' => collect(),
                    'facebook' => null,
                    'twitter' => null,
                    'tiktok' => null,
                    'instagram' => null,
                    'youtube' => null,
                    'linkedin' => null,
                    'text' => null,
                ]);
            }


             // Contacts
             if (Schema::hasTable('contacts')) {
                $footerContacts = collect([
                    Contact::where('status', 1)->where('name', 'email')->latest()->select('name', 'url', 'value')->first(),
                    Contact::where('status', 1)->where('name', 'phone')->latest()->select('name', 'url', 'value')->first(),
                    Contact::where('status', 1)->where('name', 'address')->latest()->select('name', 'url', 'value')->first(),
                ])->filter(); // enlever les null au cas où certains n'existent pas

                $view->with('footerContacts', $footerContacts);
            } else {
                $view->with('footerContacts', collect());
            }

        });
    }
}
