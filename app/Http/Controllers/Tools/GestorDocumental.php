<?php

namespace App\Http\Controllers\Tools;

use Exception;
use GuzzleHttp\Client;
use App\Interfaces\IArchivo;

class GestorDocumental
{
    // Conexion a la API
    private $client;
    private $url;

    // Informacion del documento
    private $id_datoadicional;
    private $area_tsjcdmx;
    private $archivo;

    // Response API
    private $docId;
    private $docUrl;
    private $docStatus;
    private $docMessage;

    public function __construct(IArchivo $document)
    {
        //Conexion API
        $this->client = new Client();
        $this->url = env('GESTOR_DOCUMENTAL_URL');

        // Informacion del documento
        $this->archivo = $document;

        // Response API
        $this->docId = null;
        $this->docUrl = null;
        $this->docStatus = false;
        $this->docMessage = '';
    }

    public function setAreaTsjcdmx($area_tsjcdmx)
    {
        $this->area_tsjcdmx = $area_tsjcdmx;
    }

    public function setIdDatoadicional($id_datoadicional)
    {
        $this->id_datoadicional = $id_datoadicional;
    }

    private function getResponse()
    {
        return [
            'id' => $this->docId,
            'url' => $this->docUrl,
            'status' => $this->docStatus,
            'message' => $this->docMessage,
        ];
    }

    private function validate(): void
    {
        if (empty($this->area_tsjcdmx)) {
            throw new Exception('El area de tsjcdmx es requerido');
        }

        if (empty($this->id_datoadicional)) {
            throw new Exception('El id de datoadicional es requerido');
        }
    }

    private function evaluateResponse(): void
    {
        if (!$this->docStatus) {
            throw new Exception('Error al almacenar el documento: ' . $this->docMessage);
        }
    }

    public function send()
    {
        $this->validate();

        $body = json_encode(
            [
                "metadata" => ["id_datoadicional" => $this->id_datoadicional, "area_tsjcdmx" => $this->area_tsjcdmx],
                "filename" => $this->archivo->getFileName(),
                "doc_base64" => $this->archivo->getBase64(),
            ]
        );

        try {
            $response = $this->client->post($this->url, [
                'headers' => ['Content-Type' => 'application/json'],
                'body' => $body,
            ]);
        } catch (Exception $e) {
            throw new Exception('Error al enviar el documento: ' . $e->getMessage());
        }

        $response = json_decode($response->getBody(), true);

        $this->docId = $response['idGlobal'];
        $this->docUrl = $response['url'];
        $this->docStatus = $response['status'];
        $this->docMessage = $response['message'];

        $this->evaluateResponse();

        return $this->getResponse();
    }
}
