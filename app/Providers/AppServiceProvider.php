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
        // Ganti kelas ini dengan integrasi web E-Audit bila sudah tersedia.
        $this->app->bind(
            \App\Services\EAudit\SumberDataEAudit::class,
            \App\Services\EAudit\LokalEAudit::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
