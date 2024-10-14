<?php

namespace App\Http\Controllers\Tools;

use Exception;
use GuzzleHttp\Client;

class GestorDocumental
{
    // Conexion a la API
    private $client;
    private $url;

    // Informacion del documento
    private $id_datoadicional;
    private $area_tsjcdmx;
    private $filename;
    private $docBase64;

    // Response API
    private $docId;
    private $docUrl;
    private $docStatus;
    private $docMessage;

    public function __construct($document)
    {
        //Conexion API
        $this->client = new Client();
        $this->url = 'https://gestordocumental.poderjudicialcdmx.gob.mx/api/sintra';

        // Informacion del documento
        $this->filename = $document->getClientOriginalName();
        $this->docBase64 = base64_encode($document->get());

        // Response API
        $this->docId = null;
        $this->docUrl = null;
        $this->docStatus = false;
        $this->docMessage = '';
    }

    public function setFilename($filename)
    {
        $this->filename = $filename;
    }

    public function setDocBase64($docBase64)
    {
        $this->docBase64 = $docBase64;;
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
        if (empty($this->filename)) {
            throw new Exception('El nombre del archivo es requerido');
        }

        if (empty($this->docBase64)) {
            throw new Exception('El archivo en base64 es requerido');
        }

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
                "filename" => $this->filename,
                "doc_base64" => $this->docBase64,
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
