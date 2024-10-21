<?php

namespace App\Interfaces;

interface IMessage
{
    public static function success($message, $data = []);
    public static function error($message, $code = 500, $errors = []);
}
