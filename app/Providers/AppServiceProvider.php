<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View; 
use App\Models\WhatsappNumber;
use App\Models\PortalFooter;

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
        // Ambil nomor WhatsApp dari basis data 
        $whatsappNumber = WhatsappNumber::first()->phone ?? '6285201202582';
        View::share('whatsappNumber', $whatsappNumber);

        // Ambil data footer (slogan, alamat, email, sosmed, dll)
        $footer = PortalFooter::first();
        View::share('footer', $footer);
    }
}
