<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Tools\Message;

class PostTooLargeException extends Exception
{
    public function report(): void
    {
        Log::warning('Archivo subido excede el tamaño permitido.', [
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
        ]);
    }

    /**
     * Render the exception into an HTTP response.
     */
    public function render()
    {
        return Message::error('Exhortos API: El tamaño de la petición es demasiado grande', 413, [
            'max_upload_size' => ini_get('upload_max_filesize'),
            'max_post_size' => ini_get('post_max_size'),
            'current_upload_size' => request()->getContentLength() ?: 0,
            'data' => request()->all(),
        ]);
    }
}
