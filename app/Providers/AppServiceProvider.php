<?php

namespace App\Providers;

use App\Interfaces\IMessage;
use App\Interfaces\IExhorto;

use Illuminate\Support\ServiceProvider;

use App\Http\Controllers\Exhorto\Exhorto;
use App\Http\Controllers\Tools\Message;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(IMessage::class, Message::class);
        $this->app->bind(IExhorto::class, Exhorto::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
