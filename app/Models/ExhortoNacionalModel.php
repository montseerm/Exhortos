<?php

namespace App\Models;

use App\Traits\HasExhortoRelationships;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\Tools\NumberFormatter;
use App\Http\Controllers\Tools\StoreProcedure;

class ExhortoNacionalModel extends Model
{
    use HasExhortoRelationships;

    public $timestamps = false;
    protected $primaryKey = 'ID';
    protected $connection = 'oracle';
    protected $table = 'OPC.EXHORTO_NACIONAL';

    public static function registrarExhorto($request, $SYS_USER = 'SYS_USER', $SYS_UBIC = '-')
    {
        $storeProcedure = new StoreProcedure('OPC.SP_Registrar_Exhorto_Nacional');

        $storeProcedure->addInParam('p_EXHORTO_ORIGEN_ID', $request->input('exhortoOrigenId'));
        $storeProcedure->addInParam('p_JUEZ_EXHORTANTE', $request->input('juezExhortante'));
        $storeProcedure->addInParam('p_FOJAS', $request->input('fojas'));
        $storeProcedure->addInParam('p_DIAS_RESPONDER', $request->input('diasResponder'));
        $storeProcedure->addInParam('p_FECHA_ORIGEN', $request->input('fechaOrigen'));
        $storeProcedure->addInParam('p_OFICIO', $request->input('numeroOficioOrigen'));
        $storeProcedure->addInParam('p_JUZGADO_PROCEDENCIA', "{$request->input('juzgadoOrigenId')} - {$request->input('juzgadoOrigenNombre')}");
        $storeProcedure->addInParam('p_EXPEDIENTE_PROCEDENCIA', $request->input('numeroExpedienteOrigen'));
        $storeProcedure->addInParam('p_ENTIDAD_PROCEDENCIA', NumberFormatter::numberToText($request->input('estadoOrigenId')));
        $storeProcedure->addInParam('p_MUNICIPIO_PROCEDENCIA', $request->input('municipioOrigenId'));
        $storeProcedure->addInParam('p_MATERIA_PROCEDENCIA', $request->input('materiaClave'));
        $storeProcedure->addInParam('p_JUICIO_PROCEDENCIA', $request->input('tipoJuicioAsuntoDelitos'));
        $storeProcedure->addInParam('p_ENTIDAD_DESTINO', '09');
        $storeProcedure->addInParam('p_MUNICIPIO_DESTINO', $request->input('municipioDestinoId'));
        $storeProcedure->addInParam('p_OBSERVACIONES', $request->input('observaciones'));
        $storeProcedure->addInParam('p_ESTADO', 1);
        $storeProcedure->addInParam('p_SYS_INS_USER', $SYS_USER);
        $storeProcedure->addInParam('p_SYS_INS_UBIC', $SYS_UBIC);
        $storeProcedure->addInParam('p_SYS_UPD_USER', $SYS_USER);
        $storeProcedure->addInParam('p_SYS_UPD_UBIC', $SYS_UBIC);
        $storeProcedure->addInParam('p_ORIGEN', '1');
        $storeProcedure->addOutParam('o_ID');

        $storeProcedure->execute();

        return $storeProcedure->getOutParam('o_ID');
    }

    public static function actualizarExhorto($request)
    {
        $storeProcedure = new StoreProcedure('OPC.SP_ACTUALIZA_EXHORTO_NAC');

        $storeProcedure->addInParam('P_EXHORTO_ID', $request->input('exhortoId'));
        $storeProcedure->addInParam('P_EXHORTO_NAC_ID', $request->input('actualizacionOrigenId'));
        $storeProcedure->addInParam('P_TIPO_ACTUALIZACION', $request->input('tipoActualizacion'));
        $storeProcedure->addInParam('P_DESCRIPCION', $request->input('descripcion'));

        $storeProcedure->execute();
    }
}
