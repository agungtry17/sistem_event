<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\View::composer(['Landing.home', 'landing.home'], function ($view) {
            $view->with('ambassadors', \App\Models\Ambassador::with(['event', 'kategori'])
                ->where('status', 'aktif')
                ->orderBy('urutan')
                ->get());
        });

        \Illuminate\Support\Facades\View::composer(['Landing.kontak', 'landing.kontak'], function ($view) {
            $view->with('setting', \App\Models\Pengaturan::ambil());
        });
    }
}
