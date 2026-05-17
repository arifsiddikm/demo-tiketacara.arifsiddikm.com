<?php
// app/Providers/AppServiceProvider.php
namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(\App\Services\MidtransService::class);
        $this->app->singleton(\App\Services\EmailService::class);
        $this->app->singleton(\App\Services\QrCodeService::class);
        $this->app->singleton(\App\Services\TicketPdfService::class);
    }

    public function boot(): void
    {
        // Fix setLocale issue
        Carbon::setLocale(config('app.locale', 'id'));

        // Force HTTPS in production
        if (config('app.env') === 'production') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
    }
}
