<?php

use App\Interfaces\IMessage;
use Illuminate\Support\Facades\Route;

Route::fallback(function (IMessage $message) {
    return $message->error("page not found", 404);
});
