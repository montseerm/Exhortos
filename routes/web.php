<?php

use Illuminate\Support\Facades\Route;
use App\Interfaces\IMessage;

Route::fallback(function (IMessage $message) {
    $message->setSuccess(false);
    $message->setCode(404);
    $message->setMessage('No encontrado');

    return $message->response();
});
