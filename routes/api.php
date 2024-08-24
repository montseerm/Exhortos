<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ExhortoController;
use App\Http\Controllers\ArchivoController;




Route::controller(LoginController::class)->group(function () {
    Route::get('message', 'messageNeedLogin')->name('login.message');
    Route::post('login', 'login')->name('login.login');
    Route::post('logout', 'logout')->middleware('auth:sanctum')->name('login.logout');
});

Route::controller(ExhortoController::class)->group(function () {
    Route::post('exhorto/save', 'save')->middleware('auth:sanctum')->name('exhorto.save');
});

Route::controller(ArchivoController::class)->group(function () {
    Route::post('archivo/save', 'save')->middleware('auth:sanctum')->name('archivo.save');
});

