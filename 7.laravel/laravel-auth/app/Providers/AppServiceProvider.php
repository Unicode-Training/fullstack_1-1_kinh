<?php

namespace App\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Auth\Events\Authenticated;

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
        Event::listen(Authenticated::class, function (Authenticated $event) {
            //request()->is('admin*');
            // $url = request()->path();
            // if (str_starts_with($url, 'admin') && $event->user->role === 'CLIENT') {
            //     abort(403, 'Bạn không có quyền');
            // }

            if (request()->is('admin*') && $event->user->role === 'CLIENT') {
                abort(403, 'Bạn không có quyền');
            }
        });
    }
}
