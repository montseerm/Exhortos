<?php

use Illuminate\Support\Facades\Route;
use App\Interfaces\IMessage;

Route::fallback(function (IMessage $message) {
    $message->messageFalse('No encontrado', 404);
    return $message->response();
});
