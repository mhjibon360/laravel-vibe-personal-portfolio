<?php

namespace App\Providers;

use App\Models\UserMessage;
use Illuminate\Support\Facades;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;
use Illuminate\Support\Facades\URL;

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
        Facades\View::composer('backend.layouts.inc.top-nav', function (View $view): void {
            $view->with([
                'unreadMessages' => UserMessage::query()
                    ->where('status', false)
                    ->latest()
                    ->limit(5)
                    ->get(),
                'unreadMessagesCount' => UserMessage::query()
                    ->where('status', false)
                    ->count(),
            ]);
        });
        URL::forceScheme('https');
    }
}
