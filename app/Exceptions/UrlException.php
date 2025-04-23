<?php

namespace App\Exceptions;

use Exception;
use App\Models\FailureModel;
use App\Http\Controllers\Tools\Message;

class UrlException extends Exception
{
    protected $url;
    protected $endpoint;

    public function __construct(string $message, $url, $endpoint)
    {
        parent::__construct($message, 404);
        $this->url = $url;
        $this->endpoint = $endpoint;
    }

    public function report()
    {
        FailureModel::create([
            'level' => 'warning',
            'type' => 'UrlException',
            'url' => $this->url,
            'endpoint' => $this->endpoint,
            'code' => $this->getCode(),
            'message' => $this->getMessage(),
        ]);
    }

    public function render()
    {
        return Message::error('Api: Error de URL', 404, [
            "La URL proporcionada no es válida o no está disponible.",
        ]);
    }
}
