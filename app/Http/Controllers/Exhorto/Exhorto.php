<?php

namespace App\Http\Controllers\Exhorto;

use App\Models\RegistrarExhortoModel;
use App\Models\RegistrarArchivoModel;

use App\Http\Controllers\Tools\Client;
use App\Http\Controllers\Tools\Archivo;

class Exhorto
{
    public function registrarExhorto($type, $from, $to, $request)
    {
        $client = new Client($from, $to, 'registrar_exhorto');
        $response = $client->post($request);

        $this->saveExhorto($type, $from, $to, $request, $response);

        return $response;
    }

    public function archivoExhorto($from, $to, $previousExhorto, $request)
    {
        $archivo = new Archivo($request->file('archivo'));
        $client = new Client($from, $to, 'archivo_exhorto');

        $response = $client->post($request, $archivo);

        $requestToSave = array_merge($request->all(), $archivo->info());

        $this->saveArchivo($previousExhorto, $requestToSave, $response);

        return $response;
    }

    public function consultarExhorto($from, $to, $folioSeguimiento, $exhorto = null)
    {
        // se envuelve la consulta externa en try/catch para que, si el servicio remoto
        // se ejecuta el extend con los datos  del exhorto.
        try {
            $client = new Client($from, $to, 'consultar_exhorto');

            return $client->get($folioSeguimiento);
        } catch (\Throwable $e) {
            return $this->consultarExhortoExtend($from, $to, $folioSeguimiento, $exhorto);
        }
    }

    //   extend que construye la respuesta de consulta mapeando dinámicamente los campos de cada exhorto 
    protected function consultarExhortoExtend($from, $to, $folioSeguimiento, $exhorto = null)
    {
        if (!$exhorto && $folioSeguimiento) {
            $exhorto = RegistrarExhortoModel::with(['fromEstado', 'fromService', 'toEstado', 'toService', 'archivos', 'respuestas'])
                ->where('response.data.folioSeguimiento', $folioSeguimiento)
                ->orWhere('request.folioSeguimiento', $folioSeguimiento)
                ->first();
        }

        $req = is_array($exhorto?->request) ? $exhorto->request : [];
        $resData = is_array($exhorto?->response['data'] ?? null) ? $exhorto->response['data'] : [];

        $fromEstado = $exhorto?->fromEstado;
        $toEstado = $exhorto?->toEstado;
        $fromService = $exhorto?->fromService;
        $toService = $exhorto?->toService;

        $archivos = [];
        if (!empty($req['archivos']) && is_array($req['archivos'])) {
            foreach ($req['archivos'] as $archivo) {
                $archivos[] = [
                    'nombreArchivo' => $archivo['nombreArchivo'] ?? ($archivo['nombre'] ?? null),
                    'tipoDocumento' => $archivo['tipoDocumento'] ?? null,
                ];
            }
        } elseif ($exhorto?->archivos) {
            foreach ($exhorto->archivos as $archivo) {
                $archivos[] = [
                    'nombreArchivo' => $archivo->request['nombreArchivo'] ?? ($archivo->request['nombre'] ?? null),
                    'tipoDocumento' => $archivo->request['tipoDocumento'] ?? null,
                ];
            }
        }

        return [
            'success' => true,
            'message' => 'Consulta extendida local',
            'data' => [
                'exhortoOrigenId' => $req['exhortoOrigenId'] ?? ($resData['exhortoOrigenId'] ?? null),
                'folioSeguimiento' => $folioSeguimiento ?? ($resData['folioSeguimiento'] ?? ($req['folioSeguimiento'] ?? null)),
                'estadoDestinoId' => $req['estadoDestinoId'] ?? ($resData['estadoDestinoId'] ?? ($exhorto?->type === 'send' ? $toEstado?->id : null)),
                'estadoDestinoNombre' => $req['estadoDestinoNombre'] ?? ($resData['estadoDestinoNombre'] ?? ($exhorto?->type === 'send' ? $toEstado?->name : null)),
                'municipioDestinoId' => $req['municipioDestinoId'] ?? ($resData['municipioDestinoId'] ?? null),
                'municipioDestinoNombre' => $req['municipioDestinoNombre'] ?? ($resData['municipioDestinoNombre'] ?? null),
                'materiaClave' => $req['materiaClave'] ?? ($resData['materiaClave'] ?? null),
                'materiaNombre' => $req['materiaNombre'] ?? ($resData['materiaNombre'] ?? null),
                'estadoOrigenId' => $req['estadoOrigenId'] ?? ($resData['estadoOrigenId'] ?? ($exhorto?->type === 'receive' ? $fromEstado?->id : null)),
                'estadoOrigenNombre' => $req['estadoOrigenNombre'] ?? ($resData['estadoOrigenNombre'] ?? ($exhorto?->type === 'receive' ? $fromEstado?->name : null)),
                'municipioOrigenId' => $req['municipioOrigenId'] ?? ($resData['municipioOrigenId'] ?? null),
                'municipioOrigenNombre' => $req['municipioOrigenNombre'] ?? ($resData['municipioOrigenNombre'] ?? null),
                'juzgadoOrigenId' => $req['juzgadoOrigenId'] ?? ($resData['juzgadoOrigenId'] ?? null),
                'juzgadoOrigenNombre' => $req['juzgadoOrigenNombre'] ?? ($resData['juzgadoOrigenNombre'] ?? null),
                'numeroExpedienteOrigen' => $req['numeroExpedienteOrigen'] ?? ($resData['numeroExpedienteOrigen'] ?? null),
                'numeroOficioOrigen' => $req['numeroOficioOrigen'] ?? ($resData['numeroOficioOrigen'] ?? null),
                'tipoJuicioAsuntoDelitos' => $req['tipoJuicioAsuntoDelitos'] ?? ($resData['tipoJuicioAsuntoDelitos'] ?? null),
                'juezExhortante' => $req['juezExhortante'] ?? ($resData['juezExhortante'] ?? null),
                'partes' => $req['partes'] ?? ($resData['partes'] ?? []),
                'promoventes' => $req['promoventes'] ?? ($resData['promoventes'] ?? []),
                'fojas' => $req['fojas'] ?? ($resData['fojas'] ?? null),
                'diasResponder' => $req['diasResponder'] ?? ($resData['diasResponder'] ?? null),
                'tipoDiligenciacionNombre' => $req['tipoDiligenciacionNombre'] ?? ($resData['tipoDiligenciacionNombre'] ?? null),
                'fechaOrigen' => $req['fechaOrigen'] ?? ($resData['fechaOrigen'] ?? null),
                'observaciones' => $req['observaciones'] ?? ($resData['observaciones'] ?? null),
                'archivos' => $archivos,
                'fechaHoraRecepcion' => $req['fechaHoraRecepcion'] ?? ($resData['fechaHoraRecepcion'] ?? (string) ($exhorto?->created_at ?? '')),
                'municipioTurnadoId' => $req['municipioTurnadoId'] ?? ($resData['municipioTurnadoId'] ?? null),
                'municipioTurnadoNombre' => $req['municipioTurnadoNombre'] ?? ($resData['municipioTurnadoNombre'] ?? null),
                'areaTurnadoId' => $req['areaTurnadoId'] ?? ($resData['areaTurnadoId'] ?? ($exhorto?->type === 'receive' ? $toService?->id : $fromService?->id)),
                'areaTurnadoNombre' => $req['areaTurnadoNombre'] ?? ($resData['areaTurnadoNombre'] ?? ($exhorto?->type === 'receive' ? $toService?->name : $fromService?->name)),
                'numeroExhorto' => $req['numeroExhorto'] ?? ($resData['numeroExhorto'] ?? null),
                'urlInfo' => $req['urlInfo'] ?? ($resData['urlInfo'] ?? null),
            ],
        ];
    }

    public function updateExhorto($previousExhorto)
    {
        $totalArchivosRequest = $previousExhorto->filesRequest;
        $totalArchivosRecibidos = $previousExhorto->archivos->count();

        $previousExhorto->filesReceived = $totalArchivosRecibidos;
        $previousExhorto->complete = ($totalArchivosRequest === $totalArchivosRecibidos);
        $previousExhorto->save();

        return $previousExhorto;
    }

    public function saveExhorto($type, $from, $to, $request, $response)
    {
        $registrar = new RegistrarExhortoModel();
        $registrar->type = $type;
        $registrar->from = $from->id;
        $registrar->to = $to->id;
        $registrar->request = $request->all();
        $registrar->response = $response;
        $registrar->filesRequest = count($request->archivos ?? []);
        $registrar->filesReceived = 0;
        $registrar->complete = false;
        $registrar->save();
    }

    public function saveArchivo($previousExhorto, $request, $response)
    {
        $registrar = new RegistrarArchivoModel();
        $registrar->request = $request;
        $registrar->response = $response;
        $previousExhorto->archivos()->save($registrar);
    }
}