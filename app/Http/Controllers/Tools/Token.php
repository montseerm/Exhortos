<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;

class Token extends Controller
{
    public static function generate($length = 32)
    {
        return bin2hex(random_bytes($length));
    }
}
