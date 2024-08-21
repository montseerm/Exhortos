<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class ExhortoNacionalModel extends Model
{
    protected $connection = 'oracle';
    protected $table = 'EXHORTO_NACIONAL';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    public static function registrarExhorto($request)
    {
        $procedureName = 'OPC.SP_Registrar_Exhorto_Nacional';

        $bindings = [
            'p_EXHORTO_ORIGEN_ID'       => $request->input('EXHORTO_ORIGEN_ID'),
            'p_JUEZ_EXHORTANTE'         => $request->input('JUEZ_EXHORTANTE'),
            'p_FOJAS'                   => $request->input('FOJAS'),
            'p_DIAS_RESPONDER'          => $request->input('DIAS_RESPONDER'),
            'p_FECHA_ORIGEN'            => $request->input('FECHA_ORIGEN'),
            'p_OFICIO'                  => $request->input('OFICIO'),
            'p_JUZGADO_PROCEDENCIA'     => $request->input('JUZGADO_PROCEDENCIA'),
            'p_EXPEDIENTE_PROCEDENCIA'  => $request->input('EXPEDIENTE_PROCEDENCIA'),
            'p_ENTIDAD_PROCEDENCIA'     => $request->input('ENTIDAD_PROCEDENCIA'),
            'p_MUNICIPIO_PROCEDENCIA'   => $request->input('MUNICIPIO_PROCEDENCIA'),
            'p_MATERIA_PROCEDENCIA'     => $request->input('MATERIA_PROCEDENCIA'),
            'p_JUICIO_PROCEDENCIA'      => $request->input('JUICIO_PROCEDENCIA'),
            'p_ENTIDAD_DESTINO'         => $request->input('ENTIDAD_DESTINO'),
            'p_MUNICIPIO_DESTINO'       => $request->input('MUNICIPIO_DESTINO'),
            'p_OBSERVACIONES'           => $request->input('OBSERVACIONES'),
            'p_ESTADO'                  => $request->input('ESTADO'),
            'p_SYS_INS_USER'            => $request->input('SYS_INS_USER'),
            'p_SYS_INS_UBIC'            => $request->input('SYS_INS_UBIC'),
            'p_SYS_UPD_USER'            => $request->input('SYS_UPD_USER'),
            'p_SYS_UPD_UBIC'            => $request->input('SYS_UPD_UBIC'),
            'p_ORIGEN'                  => $request->input('ORIGEN'),
            'o_ID'                      => null // Para recibir el valor de retorno
        ];

        DB::connection('oracle')->executeProcedure($procedureName, $bindings);

        return $bindings['o_ID'];
    }
}
