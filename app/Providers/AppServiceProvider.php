<?php

namespace App\Providers;

use App\Models\BarberMan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Throwable;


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
        Paginator::useBootstrapFive();

        Route::model('barberman', BarberMan::class);

        View::composer('layout.primary', function ($view) {
            $user = Auth::user();
            $notifications = collect();
            $unreadCount = 0;

            if ($user) {
                try {
                    $notifications = $user->notifications()->latest()->limit(8)->get();
                    $unreadCount = $user->unreadNotifications()->count();
                } catch (Throwable $exception) {
                    report($exception);
                }
            }

            $view->with([
                'navNotifications' => $notifications,
                'unreadNotificationCount' => $unreadCount,
            ]);
        });
    }
}
