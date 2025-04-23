<?php

namespace App\Exceptions;

use Exception;
use App\Models\FailureModel;
use App\Http\Controllers\Tools\Message;

class ConnectionException extends Exception
{
    protected $url;

    public function __construct(string $message, int $code, string $url)
    {
        parent::__construct($message, $code);
        $this->url = $url;
    }

    public function report()
    {
        FailureModel::create([
            'level' => 'error',
            'type' => 'ConnectionException',
            'code' => $this->getCode(),
            'message' => $this->getMessage(),
            'url' => $this->url,
        ]);
    }

    public function render()
    {
        return Message::error('Api: Error de Conexión', 500, [
            "Se ha producido un error de conexión con el servicio externo o entidad federativa",
        ]);
    }
}
