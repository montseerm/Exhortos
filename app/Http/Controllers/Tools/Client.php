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
use App\Models\EstadoModel;
use App\Models\ServiceModel;

class Client
{
    private $from;
    private $to;
    private $url;
    private $token;
    private $endpoint;

    public function __construct($url, $token, $endpoint = '')
    {
        $this->from = null;
        $this->to = null;
        $this->url = $url;
        $this->token = $token;
        $this->endpoint = $endpoint;
    }

    public function validate()
    {
        if (empty($this->url)) {
            throw new UrlException(
                'La URL no se encuentra disponible o es invalida',
                $this->url,
                $this->endpoint,
                $this->from,
                $this->to
            );
        }
    }

    public function post($request, IArchivo $file = null)
    {
        $this->validate();

        try {
            $http = Http::withoutVerifying()->withHeader('X-API-Key', $this->token);

            if ($file) {
                $http = $http->attach('archivo', $file->getFileBinary(), $file->getFileName(), [
                    'Content-Type' => 'application/pdf'
                ]);
            }

            $response = $http->post($this->url, $request->all());

            return $this->handleResponse($request, $response);
        } catch (ConnectionException $e) {
            throw new CustomConnectionException(
                $e->getMessage(),
                $e->getCode(),
                $this->url,
            );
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

            return $this->handleResponse($folioSeguimiento, $response);
        } catch (ConnectionException | RequestException $e) {
            throw new CustomConnectionException(
                $e->getMessage(),
                $e->getCode(),
                $this->url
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
                    $this->url,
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
                $this->url,
                $data,
                $response->json() ?? $response->body(),
                $response->status()
            );
        }
    }

    public function setFrom(EstadoModel | ServiceModel $from)
    {
        $this->from = [
            "id" => $from->id,
            "name" => $from->name,
        ];
    }

    public function setTo(EstadoModel | ServiceModel $to)
    {
        $this->to = [
            "id" => $to->id,
            "name" => $to->name,
        ];
    }
}
