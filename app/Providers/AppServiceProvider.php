<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Pusher\Pusher;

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
        Vite::prefetch(concurrency: 3);

        $driver = config('broadcasting.default', 'null');
        $usesPusherClient = in_array($driver, ['reverb', 'pusher'], true);

        if ($usesPusherClient && ! class_exists(Pusher::class)) {
            // Reverb/Pusher need pusher/pusher-php-server. Skip registering broadcast routes until it is installed
            // so Artisan (e.g. migrate) keeps working. Use BROADCAST_CONNECTION=log meanwhile.
            return;
        }

        Broadcast::routes(['middleware' => ['web', 'auth']]);

        require base_path('routes/channels.php');
    }
}
