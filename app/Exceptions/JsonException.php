<?php

namespace App\Exceptions;

use Exception;
use App\Models\FailureModel;
use App\Http\Controllers\Tools\Message;

class JsonException extends Exception
{
    protected $from;
    protected $to;
    protected $url;
    protected $endpoint;
    protected $request;
    protected $response;

    public function __construct($from, $to, string $endpoint, string $url, mixed $request, mixed $response, int $code = 500)
    {
        parent::__construct("Error en la respuesta recibida", $code);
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
            'type' => 'JsonException',
            'code' => $this->getCode(),
            'endpoint' => $this->endpoint,
            'message' => $this->getMessage(),
            'from' => $this->from,
            'to' => $this->to,
            'url' => $this->url,
            'request' => $this->request,
            'response' => $this->response
        ]);
    }

    public function render()
    {
        return Message::error("Api: La respuesta no es un json", $this->getCode(), [
            "El servicio externo o entidad federativa respondió con un json inválido",
        ]);
    }
}
