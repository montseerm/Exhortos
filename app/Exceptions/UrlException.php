<?php

namespace App\Exceptions;

use Exception;
use App\Models\FailureModel;
use App\Http\Controllers\Tools\Message;

class UrlException extends Exception
{
    protected $from;
    protected $to;
    protected $endpoint;

    public function __construct($from, $to, string $endpoint, string $message)
    {
        parent::__construct($message, 404);
        $this->from = $from;
        $this->to = $to;
        $this->endpoint = $endpoint;
    }

    public function report()
    {
        FailureModel::create([
            'level' => 'warning',
            'type' => 'UrlException',
            'endpoint' => $this->endpoint,
            'from' => $this->from->name,
            'to' => $this->to->name,
            'url' => $this->to->url[$this->endpoint],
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
