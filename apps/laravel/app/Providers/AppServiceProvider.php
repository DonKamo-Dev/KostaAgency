<?php

namespace App\Providers;

use App\Queue\LeadNotificationQueueConnector;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        DB::prohibitDestructiveCommands(app()->isProduction());
        Queue::addConnector('lead-notifications-database', fn () => new LeadNotificationQueueConnector(app('db')));

        if (app()->isProduction() || env('VERCEL_ENV')) {
            URL::forceScheme('https');
        }
    }
}
