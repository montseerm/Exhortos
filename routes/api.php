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
    Route::post('exhorto', 'save')->middleware('auth:sanctum')->name('exhorto.save');
});

Route::controller(ArchivoController::class)->group(function () {
    Route::post('archivo', 'save')->middleware('auth:sanctum')->name('archivo.save');
});

Route::controller(MateriaController::class)->group(function () {
    Route::get('materia', 'index')->middleware('auth:sanctum')->name('materia.index');
});


Route::get('/test-actores', function () {
    $exhorto = ExhortoNacionalModel::findOrFail(1282);
    $personas = $exhorto->personasActoras;

    return response()->json($personas);
});
Route::get('/test-demandados', function () {
    $exhorto = ExhortoNacionalModel::findOrFail(1296);
    $personas = $exhorto->personasDemandadas;

    return response()->json($personas);
});
Route::get('/test-archivos', function () {
    $exhorto = ExhortoNacionalModel::findOrFail(1296);
    $exhortosAdjuntos = $exhorto->exhortosAdjuntos;

    return response()->json($exhortosAdjuntos);
});
