<?php

namespace App\Http\Controllers\Tools;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class Client
{
    private $url;

    public function __construct($url)
    {
        $this->url = $url;
    }

    public function post($data)
    {
        try {
            // $response = Http::post($this->url, $data);
            $response = Http::withHeaders([
                'X-API-Key' => '0d53c3005d103161540c643d191d5b0b8d46234eaa393bba65c1bd1c0fdd8d0b'
            ])->post($this->url, $data);

            return $this->handleResponse($response);
        } catch (RequestException $e) {

            throw new \Exception('Error de conexión al enviar datos: ' . $e->getMessage());
        }
    }

    public function get($folioSeguimiento)
    {
        try {
            $response = Http::get($this->url . '/' . $folioSeguimiento);

            return $this->handleResponse($response);
        } catch (RequestException $e) {
            throw new \Exception('Error de conexión al obtener datos: ' . $e->getMessage());
        }
    }

    private function handleResponse($response)
    {
        if ($response->successful()) {
            return $response->json(); // Devuelve la respuesta JSON
        }

        throw new \Exception('Error en la respuesta: ' . $response->status() . ' - ' . $response->body());
    }
}
