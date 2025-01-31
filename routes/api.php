<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SendController;
use App\Http\Controllers\ReceiveController;
use App\Http\Controllers\CatalogosController;

Route::controller(CatalogosController::class)->group(function () {
    Route::get('estado/catalogo/materias', 'materiasServices')->name('estado.catalogo.materias')->middleware('EstadoToken');
    Route::get('service/catalogo/materias/{id}', 'materiasByEstado')->name('service.catalogo.materias')->middleware('ServicioToken');
    Route::get('service/catalogo/estados', 'estados')->name('estado.catalogo.estados')->middleware('ServicioToken');
});

Route::controller(SendController::class)->middleware('ServicioToken')->group(function () {
    Route::get('service/exhorto/consultar/{folioSeguimiento}', 'consultarExhorto')->name('enviar.exhorto.consultar');
    Route::post('service/exhorto/registrar', 'registrarExhorto')->name('enviar.exhorto.registrar');
    Route::post('service/exhorto/registrar/archivo', 'archivoExhorto')->name('enviar.exhorto.registrar.archivo');
    Route::post('service/exhorto/actualizar', 'actualizarExhorto')->name('enviar.exhorto.actualizar');
    Route::post('service/exhorto/respuesta', 'respuestaExhorto')->name('enviar.exhorto.respuesta');
    Route::post('service/exhorto/respuesta/archivo', 'archivoRespuesta')->name('enviar.exhorto.respuesta.archivo');
    Route::post('service/exhorto/promocion', 'promocionExhorto')->name('enviar.exhorto.promocion');
    Route::post('service/exhorto/promocion/archivo', 'archivoPromocion')->name('enviar.exhorto.promocion.archivo');
});

Route::controller(ReceiveController::class)->middleware('EstadoToken')->group(function () {
    Route::get('estado/exhorto/consultar/{folioSeguimiento}', 'consultarExhorto')->name('recibir.exhorto.consultar');
    Route::post('estado/exhorto/registrar', 'registrarExhorto')->name('recibir.exhorto.registrar');
    Route::post('estado/exhorto/registrar/archivo', 'archivoExhorto')->name('recibir.exhorto.registrar.archivo');
    Route::post('estado/exhorto/actualizar', 'actualizarExhorto')->name('recibir.exhorto.actualizar');
    Route::post('estado/exhorto/respuesta', 'respuestaExhorto')->name('recibir.exhorto.respuesta');
    Route::post('estado/exhorto/respuesta/archivo', 'archivoRespuesta')->name('recibir.exhorto.respuesta.archivo');
    Route::post('estado/exhorto/promocion', 'promocionExhorto')->name('recibir.exhorto.promocion');
    Route::post('estado/exhorto/promocion/archivo', 'archivoPromocion')->name('recibir.exhorto.promocion.archivo');
});
