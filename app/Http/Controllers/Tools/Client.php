<?php

namespace App\Http\Controllers\Tools;

use App\Interfaces\IArchivo;
use Illuminate\Support\Facades\Http;
use App\Exceptions\ExternalServiceException;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\Client\ConnectionException;
use App\Exceptions\UrlException;
use App\Exceptions\ApiTokenException;

class Client
{
    private $url;
    private $token;
    private $delay;
    private $attempts;

    public function __construct($url, $token, $attempts = 3, $delay = 1000)
    {
        $this->url = $url;
        $this->token = $token;
        $this->delay = $delay;
        $this->attempts = $attempts;
    }

    public function validate()
    {
        // if (empty($this->url) || !filter_var($this->url, FILTER_VALIDATE_URL)) {
        if (empty($this->url)) {
            throw new UrlException('URL inválida o no disponible', [
                'url' => $this->url
            ]);
        }
    }

    public function post($data, IArchivo $file = null)
    {
        $this->validate();

        try {
            $http = Http::withoutVerifying()->withHeader('X-API-Key', $this->token);

            if ($file) {
                $http = $http->attach('archivo', $file->getFileBinary(), $file->getFileName(), [
                    'Content-Type' => 'application/pdf'
                ]);
            }

            $response = $http->post($this->url, $data);

            return $this->handleResponse($response);
        } catch (ConnectionException $e) {
            throw new ExternalServiceException($e->getMessage(), $e->getCode());
        }
    }

    public function get($folioSeguimiento = null)
    {

        $this->validate();

        try {
            $header = Http::withoutVerifying()->withHeader('X-API-Key', $this->token);

            if ($folioSeguimiento) {
                $response = $header->get($this->url . '/' . $folioSeguimiento);
            } else {
                $response = $header->get($this->url);
            }

            return $this->handleResponse($response);
        } catch (ConnectionException $e) {
            throw new ExternalServiceException($e->getMessage());
        } catch (RequestException $e) {
            throw new ExternalServiceException($e->getMessage());
        }
    }

    private function handleResponse($response)
    {
        //Código de respuesta es 200, 300 o 400, retornamos el JSON
        if ($response->successful() || $response->clientError()) {
            if ($response->json()) {
                return $response->json();
            } else {
                return $response->body();
            }
        }

        // Si es un error del servidor (500)
        if ($response->serverError()) {
            if ($response->json()) {
                $responseMessage = $response->json();
            } else {
                $responseMessage = $response->body();
            }

            throw new ExternalServiceException(
                'Error interno en el servicio externo',
                $responseMessage,
                $response->status()
            );
        }
    }
}
