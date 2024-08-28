<?php

namespace App\Http\Controllers\Exhorto;

use App\Interfaces\IExhorto;
use Illuminate\Support\Facades\DB;
use App\Models\PersonaModel;
use App\Models\ExhortoAdjuntoModel;
use App\Models\ExhortoNacionalModel as ExhortoModel;
use App\Http\Controllers\Tools\NumberFormatter;
use App\Http\Controllers\Tools\JuzgadoParse;

class Exhorto implements IExhorto
{

    public function preparePartes($actoras, $demandadas)
    {
        $partes = [];

        foreach ($actoras as $actora) {
            $partes[] = [
                'nombre' => $actora['nombre'],
                'apellidoPaterno' => $actora['primer_apellido'],
                'apellidoMaterno' => $actora['segundo_apellido'],
                'genero' => null,
                'esPersonaMoral' => $actora['tipo_persona'] == 'F' ? false : true,
                'tipoParte' => 1,
                'tipoParteNombre' => 'Actor',
            ];
        }

        foreach ($demandadas as $demandada) {
            $partes[] = [
                'nombre' => $demandada['nombre'],
                'apellidoPaterno' => $demandada['primer_apellido'],
                'apellidoMaterno' => $demandada['segundo_apellido'],
                'genero' => null,
                'esPersonaMoral' => $demandada['tipo_persona'] == 'F' ? false : true,
                'tipoParte' => 2,
                'tipoParteNombre' => 'Demandado',
            ];
        }

        return $partes;
    }

    public function prepareArchivos($exhortosAdjuntos)
    {
        $archivos = [];

        foreach ($exhortosAdjuntos as $archivo) {
            $archivo->tipo = $archivo->TypeDocumentToId($archivo->tipo);
            $archivos[] = [
                'nombreArchivo' => $archivo->nombre_archivo,
                'tipoDocumento' => $archivo->tipo,
            ];
        }

        return $archivos;
    }

    public function show(int $id = null): array
    {
        $exhorto = ExhortoModel::find($id);

        if (!$exhorto) {
            return [
                'success' => false,
                'message' => 'No existe el exhorto solicitado.',
            ];
        }

        $estadoOrigenId = NumberFormatter::textToNumber($exhorto->entidad_procedencia);
        $juzgadoOrigenId = JuzgadoParse::parse($exhorto->juzgado_procedencia)['id'];
        $juzgadoOrigenNombre = JuzgadoParse::parse($exhorto->juzgado_procedencia)['nombre'];
        $partes = $this->preparePartes($exhorto->personasActoras, $exhorto->personasDemandadas);
        $archivos = $this->prepareArchivos($exhorto->exhortosAdjuntos);

        return [
            'success' => true,
            'data' => [
                'exhortoOrigenId' => $exhorto->exhorto_origen_id,
                'folioSeguimiento' => $exhorto->id,
                'estadoDestinoId' => $exhorto->entidad_destino,
                'estadoDestinoNombre' => $exhorto->entidadFederativaDestino->descripcion,
                'municipioDestinoId' => $exhorto->municipio_destino,
                'municipioDestinoNombre' => "",
                'materiaClave' => $exhorto->materia_procedencia,
                'materiaNombre' => $exhorto?->materia?->nombre,
                'estadoOrigenId' => $estadoOrigenId,
                'estadoOrigenNombre' => $exhorto->entidadFederativaOrigen->descripcion,
                'municipioOrigenId' => $exhorto->municipio_procedencia,
                'municipioOrigenNombre' => "",
                'juzgadoOrigenId' => $juzgadoOrigenId,
                'juzgadoOrigenNombre' => $juzgadoOrigenNombre,
                'numeroExpedienteOrigen' => $exhorto->expediente_procedencia,
                'numeroOficioOrigen' => $exhorto->oficio,
                'tipoJuicioAsuntoDelitos' => $exhorto->juicio_procedencia,
                'juezExhortante' => $exhorto->juez_exhortante,
                'partes' => $partes,
                'fojas' => $exhorto->fojas,
                'diasResponder' => $exhorto->dias_responder,
                'fechaOrigen' => $exhorto->fecha_origen,
                'observaciones' => $exhorto->observaciones,
                'archivos' => $archivos,
                'fechaHoraRecepcion' => $exhorto->sys_ins_time,
                'areaTurnadoId' => $exhorto->expediente?->juicio_id,
                'areaTurnadoNombre' => $exhorto->expediente?->juzgado->descripcion,
                'numeroExhorto' => "{$exhorto->expediente?->num_expediente}/{$exhorto->expediente?->anyo_expediente}",
            ],
        ];
    }

    public function showAcuse(int $idExhortoOrigen): array
    {
        $exhorto = ExhortoModel::where('EXHORTO_ORIGEN_ID', $idExhortoOrigen)->first();

        return [
            'exhortoOrigenId' => $exhorto->exhorto_origen_id,
            'folioSeguimiento' => $exhorto->id,
            'fechaHoraRecepcion' => $exhorto->sys_ins_time,
            'municipioAreaRecibeId' => $exhorto->municipio_destino,
            'areaRecibeId' => $exhorto->expediente?->juicio_id,
            'areaRecibeNombre' => $exhorto->expediente?->juzgado->descripcion,
            'urlInfo' => null,
        ];
    }

    public function update($request)
    {
        $previousExhorto = ExhortoModel::where('id', $request->input('actualizacionOrigenId'))
            ->where('exhorto_origen_id', $request->input('exhortoId'))
            ->first();

        if (!$previousExhorto) {
            return [
                'success' => false,
                'message' => 'No existe el exhorto relacionado con la información de la actualización.',
            ];
        }

        DB::connection('oracle')->beginTransaction();

        try {
            //Registrar Actualización
            ExhortoModel::actualizarExhorto($request);

            DB::connection('oracle')->commit();

            return [
                'success' => true,
                'data' => [
                    'exhortoId' => $request->input('exhortoId'),
                    'actualizacionOrigenId' => $request->input('actualizacionOrigenId'),
                    'fechaHora' => now()->setTimezone('America/Mexico_City')->format('Y-m-d H:i:s')
                ],
            ];
        } catch (\Exception $e) {
            DB::connection('oracle')->rollBack();
            throw new \Exception("Error al guardar los datos: " . $e->getMessage());
        }
    }

    public function save($request)
    {
        DB::connection('oracle')->beginTransaction();

        try {
            //Registrar Exhorto Nacional
            $exhortoId = ExhortoModel::registrarExhorto($request);

            //Registrar Personas
            $personas = $request->input('partes');
            if ($personas) {
                foreach ($personas as $persona) {
                    PersonaModel::registrarPersona($persona, $exhortoId);
                }
            }

            //Registrar Archivos
            $archivos = $request->input('archivos');
            foreach ($archivos as $archivo) {
                ExhortoAdjuntoModel::registrarArchivo($archivo, $exhortoId);
            }

            DB::connection('oracle')->commit();

            return $exhortoId;
        } catch (\Exception $e) {
            DB::connection('oracle')->rollBack();
            throw new \Exception("Error al guardar los datos: " . $e->getMessage());
        }
    }
}
