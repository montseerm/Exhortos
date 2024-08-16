<?php

namespace App\Providers;

use App\Interfaces\IMessage;
use Illuminate\Support\ServiceProvider;
use App\Http\Controllers\Tools\MessageController;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(IMessage::class, MessageController::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
