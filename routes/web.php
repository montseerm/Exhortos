<?php

use App\Interfaces\IMessage;
use Illuminate\Support\Facades\Route;


use App\Http\Controllers\PruebaController;

Route::get('/browse_movies/', [PruebaController::class, 'show']);

// Route::fallback(function (IMessage $message) {
//     $message->messageFalse('No encontrado', 404);
//     return $message->response();
// });
