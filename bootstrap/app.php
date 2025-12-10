<?php

use App\Exceptions\PostTooLargeException;

use App\Http\Middleware\EstadoToken;
use App\Http\Middleware\ServicioToken;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        apiPrefix: 'conatrib',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->appendToGroup('EstadoToken', [
            EstadoToken::class,
        ]);

        $middleware->appendToGroup('ServicioToken', [
            ServicioToken::class,
        ]);

        // Registrar correctamente los aliases de Spatie en Laravel 11
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $exception) {
            throw new PostTooLargeException();
        });
    })->create();
