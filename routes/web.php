<?php

use App\Interfaces\IMessage;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExhortosController;
use App\Http\Controllers\TokenLigasController;
use App\Http\Controllers\AdminUsuariosController;
use Illuminate\Auth\Middleware\Authorize;

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::middleware(['role:Admin|Operador'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/exhortos', [ExhortosController::class, 'index'])->name('exhortos.index');
        Route::get('/exhortos/{id}', [ExhortosController::class, 'show'])->name('exhortos.show');
    });

    Route::middleware(['role:Admin'])->group(function () {
        Route::get('/token-ligas', [TokenLigasController::class, 'index'])->name('token-ligas.index');
        Route::get('/admin-usuarios', [AdminUsuariosController::class, 'index'])->name('admin-usuarios.index');
    });

    Route::redirect('/', '/login');
});

Route::fallback(function (IMessage $message) {
    return $message->error("page not found", 404);
});
