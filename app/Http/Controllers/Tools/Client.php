<?php

namespace App\Http\Controllers\Tools;

use App\Interfaces\IArchivo;
use Illuminate\Support\Facades\Http;
use App\Exceptions\ExternalServiceException;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\Client\ConnectionException;
use App\Exceptions\UrlException;
use App\Exceptions\ConnectionException as CustomConnectionException;
use App\Exceptions\JsonException;

class Client
{
    private $from;
    private $to;
    private $endpoint;

    public function __construct($from, $to, string $endpoint)
    {
        $this->from = $from;
        $this->to = $to;
        $this->endpoint = $endpoint;
    }

    public function validate()
    {
        if (empty($this->to->url[$this->endpoint])) {
            throw new UrlException(
                $this->from,
                $this->to,
                $this->endpoint,
                'La URL no está definida para el endpoint: ' . $this->endpoint
            );
        }
    }

    public function post($request, IArchivo $file = null)
    {
        $this->validate();

        try {
            $http = Http::withoutVerifying()->withHeader('X-API-Key', $this->to->tokens['api'])->timeout(120);

            if ($file) {
                $http = $http->attach('archivo', $file->getFileBinary(), $file->getFileName(), [
                    'Content-Type' => 'application/pdf'
                ]);
            }

            $response = $http->post($this->to->url[$this->endpoint], $request->all());

            return $this->handleResponse($request, $response);
        } catch (ConnectionException $e) {
            throw new CustomConnectionException(
                $this->from,
                $this->to,
                $this->endpoint,
                $e->getMessage(),
                $e->getCode(),
            );
        }
    }

    public function get($folioSeguimiento = null)
    {

        $this->validate();

        try {
            $header = Http::withoutVerifying()->withHeader('X-API-Key', $this->to->tokens['api'])->timeout(120);

            if ($folioSeguimiento) {
                $response = $header->get($this->to->url[$this->endpoint] . '/' . $folioSeguimiento);
            } else {
                $response = $header->get($this->to->url[$this->endpoint]);
            }

            return $this->handleResponse($folioSeguimiento, $response);
        } catch (ConnectionException | RequestException $e) {
            throw new CustomConnectionException(
                $this->from,
                $this->to,
                $this->endpoint,
                $e->getMessage(),
                $e->getCode(),
            );
        }
    }

    private function handleResponse(mixed $request, $response)
    {

        if (is_object($request)) {
            $data = $request->all();
        } else {
            $data = $request;
        }

        if ($response->successful() || $response->clientError()) {

            if (!$response->json()) {
                throw new JsonException(
                    $this->from,
                    $this->to,
                    $this->endpoint,
                    $data,
                    $response->body(),
                    $response->status()
                );
            }

            return $response->json();
        }

        if ($response->serverError()) {
            throw new ExternalServiceException(
                $this->from,
                $this->to,
                $this->endpoint,
                $data,
                $response->json() ?? $response->body(),
                $response->status()
            );
        }
    }
}
