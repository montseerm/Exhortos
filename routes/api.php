<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SendController;
use App\Http\Controllers\ReceiveController;
use App\Http\Controllers\CatalogosController;

Route::controller(CatalogosController::class)->group(function () {
    Route::get('catalogo/estado/materias', 'materiasServices')->name('estado.catalogo.materias')->middleware('EstadoToken');
    Route::get('catalogo/servicio/materias/{id}', 'materiasByEstado')->name('service.catalogo.materias')->middleware('ServicioToken');
    Route::get('catalogo/servicio/estados', 'estados')->name('estado.catalogo.estados')->middleware('ServicioToken');
});

Route::controller(SendController::class)->middleware('ServicioToken')->group(function () {
    Route::get('send/consultar/{folioSeguimiento}', 'consultarExhorto')->name('enviar.exhorto.consultar');
    Route::post('send/registrar', 'registrarExhorto')->name('enviar.exhorto.registrar');
    Route::post('send/registrar/archivo', 'archivoExhorto')->name('enviar.exhorto.registrar.archivo');
    Route::post('send/actualizar', 'actualizarExhorto')->name('enviar.exhorto.actualizar');
    Route::post('send/respuesta', 'respuestaExhorto')->name('enviar.exhorto.respuesta');
    Route::post('send/respuesta/archivo', 'archivoRespuesta')->name('enviar.exhorto.respuesta.archivo');
    Route::post('send/promocion', 'promocionExhorto')->name('enviar.exhorto.promocion');
    Route::post('send/promocion/archivo', 'archivoPromocion')->name('enviar.exhorto.promocion.archivo');
});

Route::controller(ReceiveController::class)->middleware('EstadoToken')->group(function () {
    Route::get('receive/consultar/{folioSeguimiento}', 'consultarExhorto')->name('recibir.exhorto.consultar');
    Route::post('receive/registrar', 'registrarExhorto')->name('recibir.exhorto.registrar');
    Route::post('receive/registrar/archivo', 'archivoExhorto')->name('recibir.exhorto.registrar.archivo');
    Route::post('receive/actualizar', 'actualizarExhorto')->name('recibir.exhorto.actualizar');
    Route::post('receive/respuesta', 'respuestaExhorto')->name('recibir.exhorto.respuesta');
    Route::post('receive/respuesta/archivo', 'archivoRespuesta')->name('recibir.exhorto.respuesta.archivo');
    Route::post('receive/promocion', 'promocionExhorto')->name('recibir.exhorto.promocion');
    Route::post('receive/promocion/archivo', 'archivoPromocion')->name('recibir.exhorto.promocion.archivo');
});
