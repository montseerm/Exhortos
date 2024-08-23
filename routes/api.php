<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ExhortoController;




Route::controller(LoginController::class)->group(function () {
    Route::get('message', 'messageNeedLogin')->name('login.message');
    Route::post('login', 'login')->name('login.login');
    Route::post('logout', 'logout')->middleware('auth:sanctum')->name('login.logout');
});

Route::controller(ExhortoController::class)->group(function () {
    Route::post('save', 'save')->middleware('auth:sanctum')->name('exhorto.save');
});

