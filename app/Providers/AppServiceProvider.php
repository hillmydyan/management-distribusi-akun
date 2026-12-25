<?php

namespace App\Providers;

use App\Models\Account;
use App\Observers\AccountObserver;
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
        if (env('APP_ENV') !== 'local') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // PERUBAHAN 4 & 5: satu observer untuk semua pintu masuk perubahan
        // account_status (Operasional, HR Edit, Yellow Cart, dll) - lihat
        // App\Observers\AccountObserver dan App\Services\AccountProblemService.
        Account::observe(AccountObserver::class);
    }
}

