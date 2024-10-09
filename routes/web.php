<?php

use GuzzleHttp\Client;
use App\Interfaces\IMessage;
use Illuminate\Support\Facades\Route;

Route::fallback(function (IMessage $message) {
    $message->messageFalse('No encontrado', 404);
    return $message->response();
});


Route::get('/Hola', function () {
    // if ($request->hasFile('documento')) {
        // Obtén el archivo subido
        // $documento = $request->file('documento');

        // Convierte el archivo a base64
        // $base64 = base64_encode(file_get_contents($documento->getRealPath()));

        // Construye el objeto de información para enviar a la API
        // $infoApi = [
        //     "metadata" => ["id_datoadicional" => 9, "area_tsjcdmx" => "DDMS"],
        //     "filename" => $documento->getClientOriginalName(),
        //     "doc_base64" => $base64,
        // ];

        $infoApi = [
            "metadata" => ["id_datoadicional" => 10, "area_tsjcdmx" => "EXHORTOS"],
            "filename" => "NombreDocumento.pdf",
            "doc_base64" => "base64del documento",
        ];
        // Esto mandara un error ya que el base 64 no es correcto, pero la implementacion es con el codigo comentado
        // Realiza la solicitud POST a la API utilizando GuzzleHttp
        $client = new Client();
        $response = $client->post('https://gestordocumental.poderjudicialcdmx.gob.mx/api/sintra', [
            'headers' => ['Content-Type' => 'application/json'],
            'body' => json_encode($infoApi),
        ]);

        // Obtiene la respuesta de la API
        $responseData = json_decode($response->getBody(), true);

        $idGlobal = $responseData["idGlobal"];
        $url = $responseData["url"];

        dd($idGlobal, $url);

        // Retorna la respuesta de la API
        // return response()->json($responseData);
    // }
});
