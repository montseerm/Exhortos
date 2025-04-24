<?php

namespace App\Exceptions;

use Exception;
use App\Models\FailureModel;
use App\Http\Controllers\Tools\Message;

class ExternalServiceException extends Exception
{
    protected $from;
    protected $to;
    protected $endpoint;
    protected $request;
    protected $response;

    public function __construct($from, $to, string $endpoint, mixed $request, mixed $response, int $code = 500)
    {
        parent::__construct("Error en el servicio externo", $code);
        $this->from = $from;
        $this->to = $to;
        $this->endpoint = $endpoint;
        $this->request = $request;
        $this->response = $response;
    }

    public function report()
    {
        FailureModel::create([
            'level' => 'error',
            'type' => 'ExternalServiceException',
            'code' => $this->getCode(),
            'message' => $this->getMessage(),
            'endpoint' => $this->endpoint,
            'from' => $this->from->name,
            'to' => $this->to->name,
            'request' => $this->request,
            'response' => $this->response
        ]);
    }

    public function render()
    {
        return Message::error("Api: Error en la respuesta", $this->getCode(), [
            "El servicio externo o entidad federativa respondió con un error",
        ]);
    }
}
