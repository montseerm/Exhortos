<?php

use App\Models\ExhortoNacionalModel;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ArchivoController;
use App\Http\Controllers\ExhortoController;
use App\Http\Controllers\MateriaController;

Route::controller(LoginController::class)->group(function () {
    Route::get('message', 'messageNeedLogin')->name('login.message');
    Route::post('login', 'login')->name('login.login');
    Route::post('logout', 'logout')->middleware('auth:sanctum')->name('login.logout');
});

Route::controller(ExhortoController::class)->group(function () {
    Route::get('exhorto/{id?}', 'show')->middleware('auth:sanctum')->where('id', '[0-9]+')->name('exhorto.show');
    Route::post('exhorto', 'save')->middleware('auth:sanctum')->name('exhorto.save');
    Route::put('exhorto', 'update')->middleware('auth:sanctum')->name('exhorto.update');
});

Route::controller(ArchivoController::class)->group(function () {
    Route::post('archivo', 'save')->middleware('auth:sanctum')->name('archivo.save');
});

Route::controller(MateriaController::class)->group(function () {
    Route::get('materia', 'index')->middleware('auth:sanctum')->name('materia.index');
});
