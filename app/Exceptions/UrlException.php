<?php

namespace App\Exceptions;

use Exception;
use App\Models\FailureModel;
use App\Http\Controllers\Tools\Message;

class UrlException extends Exception
{
    protected $from;
    protected $to;
    protected $url;
    protected $endpoint;

    public function __construct(string $message, $url, $endpoint, $from, $to)
    {
        parent::__construct($message, 404);
        $this->from = $from;
        $this->to = $to;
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
            'from' => $this->from,
            'to' => $this->to,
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
