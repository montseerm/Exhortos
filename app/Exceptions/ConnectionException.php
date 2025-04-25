<?php

namespace App\Exceptions;

use Exception;
use App\Models\FailureModel;
use App\Http\Controllers\Tools\Message;

class ConnectionException extends Exception
{
    protected $from;
    protected $to;
    protected $endpoint;

    public function __construct($from, $to, string $endpoint, string $message, int $code)
    {
        parent::__construct($message, $code);
        $this->from = $from;
        $this->to = $to;
        $this->endpoint = $endpoint;
    }

    public function report()
    {
        FailureModel::create([
            'level' => 'error',
            'type' => 'ConnectionException',
            'from' => $this->from->name,
            'to' => $this->to->name,
            'endpoint' => $this->endpoint,
            'url' => $this->to->url[$this->endpoint],
            'code' => $this->getCode(),
            'message' => $this->getMessage(),
        ]);
    }

    public function render()
    {
        return Message::error('Api: Error de Conexión', 500, [
            "Se ha producido un error de conexión con el servicio externo o entidad federativa",
        ]);
    }
}
