<?php

namespace App\Http\Controllers\Tools;

use App\Interfaces\IArchivo;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class Client
{
    private $url;

    public function __construct($url)
    {
        $this->url = $url;
    }

    public function post($token, $data, IArchivo $file = null)
    {
        try {
            $http = Http::withHeader('X-API-Key', $token);

            if ($file) {
                $http = $http->attach('archivo', $file->getFileBinary(), $file->getFileName(), [
                    'Content-Type' => 'application/pdf'
                ]);
            }

            $response = $http->post($this->url, $data);

            return $this->handleResponse($response);
        } catch (RequestException $e) {

            throw new \Exception('Error de conexión al enviar datos: ' . $e->getMessage());
        }
    }

    public function get($token, $folioSeguimiento)
    {
        try {
            $response = Http::withHeader('X-API-Key', $token)->get($this->url . '/' . $folioSeguimiento);

            return $this->handleResponse($response);
        } catch (RequestException $e) {
            throw new \Exception('Error de conexión al obtener datos: ' . $e->getMessage());
        }
    }

    private function handleResponse($response)
    {
        if ($response->successful()) {
            return $response->json();
        }

        throw new \Exception('Error en la respuesta: ' . $response->status() . ' - ' . $response->body());
    }
}
