<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::controller(LoginController::class)->group(function () {
    Route::get('message', 'messageNeedLogin')->name('login.message');
    Route::post('login', 'login')->name('login.login');
    Route::post('logout', 'logout')->middleware('auth:sanctum')->name('logout');
});
