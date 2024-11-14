<?php

namespace App\Exceptions;

use Exception;
use App\Models\FailureModel;
use App\Http\Controllers\Tools\Message;

class ExternalServiceException extends Exception
{
    protected $statusCode;
    protected $errorMessage;
    protected $responseService;

    public function __construct(string $message, mixed $responseService = '', int $statusCode = 500)
    {
        parent::__construct($message);
        $this->statusCode = $statusCode;
        $this->errorMessage = $message;
        $this->responseService = $responseService;
    }

    public function report()
    {
        FailureModel::create([
            'level' => 'error',
            'code' => $this->getCode(),
            'message' => $this->getMessage(),
            'response' => $this->responseService
        ]);
    }

    public function render()
    {
        // Si es un error de conexión
        if ($this->statusCode === 0) {  // El código 0 es típico en errores de conexión
            return Message::error('Error de conexión', $this->statusCode, [
                'message' => "Error de conexión con el servicio."
            ]);
        }

        // Si es un error 500 con un JSON válido, pero con un cuerpo incorrecto (no JSON)
        if ($this->statusCode >= 500) {
            return Message::error('Error del servicio', $this->statusCode, [
                'message' => "El servicio externo ha respondido con un error de código {$this->statusCode}.",
            ]);
        }

        // En otros casos
        return Message::error('Error inesperado', $this->statusCode, [
            'message' => $this->errorMessage
        ]);
    }
}
