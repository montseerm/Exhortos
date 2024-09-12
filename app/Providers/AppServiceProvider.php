<?php

namespace App\Providers;

use App\Interfaces\IMessage;
use App\Interfaces\IExhorto;
use App\Interfaces\IArchivo;
use App\Interfaces\IPromocion;

use Illuminate\Support\ServiceProvider;

use App\Http\Controllers\Tools\Message;
use App\Http\Controllers\Exhorto\Exhorto;
use App\Http\Controllers\Archivo\Archivo;
use App\Http\Controllers\Promocion\Promocion;

use App\Models\ExhortoNacionalModel;
use App\Policies\ExhortosPolicy;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(IMessage::class, Message::class);
        $this->app->bind(IExhorto::class, Exhorto::class);
        $this->app->bind(IArchivo::class, Archivo::class);
        $this->app->bind(IPromocion::class, Promocion::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(ExhortoNacionalModel::class, ExhortosPolicy::class);
    }
}
