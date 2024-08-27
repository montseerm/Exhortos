<?php

namespace App\Models;

use PDO;
use App\Models\Pivot\ActorModel;
use Illuminate\Support\Facades\DB;
use App\Models\Pivot\DemandadoModel;
use App\Traits\HasExhortoRelationships;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\Tools\NumberFormatter;

class ExhortoNacionalModel extends Model
{
    use HasExhortoRelationships;

    public $timestamps = false;
    protected $primaryKey = 'ID';
    protected $connection = 'oracle';
    protected $table = 'OPC.EXHORTO_NACIONAL';

    public static function registrarExhorto($request, $SYS_USER = 'SYS_USER', $SYS_UBIC = '-')
    {
        $estadoOrigenId = NumberFormatter::numberToText($request->input('estadoOrigenId'));
        $storeProcedureName = 'OPC.SP_Registrar_Exhorto_Nacional';

        $params = [
            ':p_EXHORTO_ORIGEN_ID'      => $request->input('exhortoOrigenId'),
            ':p_JUEZ_EXHORTANTE'        => $request->input('juezExhortante'),
            ':p_FOJAS'                  => $request->input('fojas'),
            ':p_DIAS_RESPONDER'         => $request->input('diasResponder'),
            ':p_FECHA_ORIGEN'           => $request->input('fechaOrigen'),
            ':p_OFICIO'                 => $request->input('numeroOficioOrigen'),
            ':p_JUZGADO_PROCEDENCIA'    => "{$request->input('juzgadoOrigenId')} - {$request->input('juzgadoOrigenNombre')}",
            ':p_EXPEDIENTE_PROCEDENCIA' => $request->input('numeroExpedienteOrigen'),
            ':p_ENTIDAD_PROCEDENCIA'    => $estadoOrigenId,
            ':p_MUNICIPIO_PROCEDENCIA'  => $request->input('municipioOrigenId'),
            ':p_MATERIA_PROCEDENCIA'    => $request->input('materiaClave'),
            ':p_JUICIO_PROCEDENCIA'     => $request->input('tipoJuicioAsuntoDelitos'),
            ':p_ENTIDAD_DESTINO'        => '09',
            ':p_MUNICIPIO_DESTINO'      => $request->input('municipioDestinoId'),
            ':p_OBSERVACIONES'          => $request->input('observaciones'),
            ':p_ESTADO'                 => 1,
            ':p_SYS_INS_USER'           => $SYS_USER,
            ':p_SYS_INS_UBIC'           => $SYS_UBIC,
            ':p_SYS_UPD_USER'           => $SYS_USER,
            ':p_SYS_UPD_UBIC'           => $SYS_UBIC,
            ':p_ORIGEN'                 => '1',
        ];

        $pdo = DB::connection('oracle')->getPdo();
        $sql = self::createSqlQueryRegistrar($storeProcedureName, array_keys($params));
        $stmt = $pdo->prepare($sql);

        foreach ($params as $param => $value) {
            $stmt->bindValue($param, $value);
        }

        // Asocia la variable de salida
        $o_ID = null;
        $stmt->bindParam(':o_ID', $o_ID, PDO::PARAM_INT | PDO::PARAM_INPUT_OUTPUT, 4000);
        $stmt->execute();

        return $o_ID;
    }

    public static function actualizarExhorto($request)
    {
        $storeProcedureName = 'OPC.SP_ACTUALIZA_EXHORTO_NAC';

        $params = [
            ':P_EXHORTO_ID'         => $request->input('exhortoId'),
            ':P_EXHORTO_NAC_ID'     => $request->input('actualizacionOrigenId'),
            ':P_TIPO_ACTUALIZACION' => $request->input('tipoActualizacion'),
            ':P_DESCRIPCION'        => $request->input('descripcion'),
        ];

        $pdo = DB::connection('oracle')->getPdo();
        $sql = self::createSqlQueryActualizar($storeProcedureName, array_keys($params));
        $stmt = $pdo->prepare($sql);

        foreach ($params as $param => $value) {
            $stmt->bindValue($param, $value);
        }

        $stmt->execute();
    }

    private static function createSqlQueryRegistrar($storeProcedureName, $paramKeys)
    {
        $placeholders = implode(', ', $paramKeys) . ', :o_ID';
        return "BEGIN $storeProcedureName($placeholders); END;";
    }

    private static function createSqlQueryActualizar($storeProcedureName, $paramKeys)
    {
        $placeholders = implode(', ', $paramKeys);
        return "BEGIN $storeProcedureName($placeholders); END;";
    }
}
