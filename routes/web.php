<?php

use App\Interfaces\IMessage;
use Illuminate\Support\Facades\Route;

Route::fallback(function (IMessage $message) {
    $message->messageFalse('No encontrado', 404);
    return $message->response();
});
