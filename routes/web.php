<?php

use App\Interfaces\IMessage;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExhortosController;

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/exhortos', [ExhortosController::class, 'index'])->name('exhortos.index');
});

Route::fallback(function (IMessage $message) {
    return $message->error("page not found", 404);
});
