<?php

namespace App\Exceptions;

use Exception;
use App\Models\FailureModel;
use App\Http\Controllers\Tools\Message;

class ExternalServiceException extends Exception
{
    protected $from;
    protected $to;
    protected $url;
    protected $endpoint;
    protected $request;
    protected $response;

    public function __construct($from, $to, string $endpoint, string $url, mixed $request, mixed $response, int $code = 500)
    {
        parent::__construct("Error en el servicio externo", $code);
        $this->from = $from;
        $this->to = $to;
        $this->url = $url;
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
            'from' => $this->from,
            'to' => $this->to,
            'url' => $this->url,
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
