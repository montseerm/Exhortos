<?php

namespace App\Http\Controllers\Exhorto;

// Interfaces
use App\Interfaces\IExhorto;

// Models
use App\Models\User;
use App\Models\PersonaModel;
use App\Models\Archivo\ExhortoAdjuntoModel_Oracle as ExhortoAdjuntoModel;
use App\Models\ExhortoNacionalModel as ExhortoModel;
use App\Models\mysql\ExhortoDiligencia;
use App\Models\Archivo\ExhortoAdjuntoModel_Mysql;
use App\Models\ExhortoNacionalDetalle;

// Facades
use Illuminate\Support\Facades\DB;

// Controllers
use App\Http\Controllers\Exhorto\Acuse\AcuseContext;
use App\Http\Controllers\Exhorto\Acuse\AcuseOracle;
use App\Http\Controllers\Exhorto\Acuse\AcuseMysql;
use App\Http\Controllers\Tools\NumberFormatter;
use App\Http\Controllers\Tools\ExhortoPrepare;

// Request
use Illuminate\Http\Request;

class Exhorto implements IExhorto
{
    private $user;

    public function __construct(Request $request)
    {
        $this->user = User::where('token', $request->header('X-API-Key'))->first();
    }

    public function show(int $id = null): array
    {
        $exhorto = ExhortoModel::find($id);

        if ($this->user->cannot('view', $exhorto)) {
            return [
                'success' => false,
                'message' => 'No tienes permisos para ver este exhorto.',
                'code' => 401,
            ];
        }

        $estadoOrigenId = NumberFormatter::textToNumber($exhorto->entidad_procedencia);
        $juzgadoOrigenId = ExhortoPrepare::juzgadoProcedencia($exhorto->juzgado_procedencia)['id'];
        $juzgadoOrigenNombre = ExhortoPrepare::juzgadoProcedencia($exhorto->juzgado_procedencia)['nombre'];
        $partes = ExhortoPrepare::participantes($exhorto->personasActoras, $exhorto->personasDemandadas);
        $archivos = ExhortoPrepare::archivos($exhorto->exhortosAdjuntos);

        return [
            'success' => true,
            'code' => 200,
            'message' => 'Exhorto encontrado.',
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

    public function showAcuse(int $idExhortoOrigen, $typeAcuse = null): array
    {
        switch ($typeAcuse) {
            case 'exhorto':
                $acuse = new AcuseContext(new AcuseOracle());
                return $acuse->show($idExhortoOrigen);
            case 'respuesta':
                $acuse = new AcuseContext(new AcuseMysql());
                return $acuse->show($idExhortoOrigen);
        }
    }

    public function update($request)
    {
        DB::connection('oracle')->beginTransaction();

        try {
            //Registrar Actualización
            ExhortoModel::actualizarExhorto($request);

            //Registrar Detalle
            ExhortoNacionalDetalle::registrarJSON($request, $request->input('actualizacionOrigenId'));

            DB::connection('oracle')->commit();

            return [
                'success' => true,
                'message' => 'Exhorto actualizado.',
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
            $exhortoId = ExhortoModel::registrarExhorto($request, $this->user->id);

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

            //Registrar Detalle
            ExhortoNacionalDetalle::registrarJSON($request, $exhortoId);

            DB::connection('oracle')->commit();

            return $exhortoId;
        } catch (\Exception $e) {
            DB::connection('oracle')->rollBack();
            throw new \Exception("Error al guardar los datos: " . $e->getMessage());
        }
    }

    public function saveRespuesta($request)
    {
        $exhortoDiligencia = ExhortoDiligencia::create([
            'exhortoId' => $request->input('exhortoId'),
            'respuestaOrigenId' => $request->input('respuestaOrigenId'),
            'municipioTurnadoId' => $request->input('municipioTurnadoId'),
            'areaTurnadoId' => $request->input('areaTurnadoId'),
            'areaTurnadoNombre' => $request->input('areaTurnadoNombre'),
            'numeroExhorto' => $request->input('numeroExhorto'),
            'tipoDiligenciado' => $request->input('tipoDiligenciado'),
            'observaciones' => $request->input('observaciones'),
        ]);

        foreach ($request->input('archivos') as $archivo) {
            ExhortoAdjuntoModel_Mysql::create([
                'diligencia_nac_id' => $exhortoDiligencia->id,
                'nombre_archivo' => $archivo['nombreArchivo'],
                'tipo' => $archivo['tipoDocumento'],
            ]);
        }
    }
}
