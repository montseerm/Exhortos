<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArchivoController;
use App\Http\Controllers\ExhortoController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\PromocionController;
use App\Http\Controllers\ReceiveController;

// Route::controller(ExhortoController::class)->group(function () {
//     Route::get('exhorto/consultar/{id?}', 'show')->where('id', '[0-9]+')->name('exhorto.show');
//     Route::post('exhorto/registrar', 'save')->name('exhorto.save');
//     Route::post('exhorto/respuesta', 'saveRespuesta')->name('exhorto.respuesta.save');
//     Route::post('exhorto/actualizar', 'update')->name('exhorto.update');
// });

// Route::controller(ArchivoController::class)->group(function () {
//     Route::post('archivo/exhorto/registrar', 'saveArchivoExhorto')->name('archivo.exhorto.save');
//     Route::post('archivo/respuesta/registrar', 'saveArchivoRespuesta')->name('archivo.respuesta.save');
//     Route::post('archivo/promocion/registrar', 'saveArchivoPromocion')->name('archivo.promocion.save');
// });

// Route::controller(MateriaController::class)->group(function () {
//     Route::get('materia', 'index')->name('materia.index');
// });

// Route::controller(PromocionController::class)->group(function () {
//     Route::post('promocion/registrar', 'save')->name('promocion.save');
// });

Route::controller(ReceiveController::class)->group(function () {
    Route::post('estado/exhorto/registrar', 'registrarExhorto')->name('recibir.exhorto.registrar');
    Route::post('estado/exhorto/archivo', 'archivoExhorto')->name('recibir.exhorto.archivo');
});
