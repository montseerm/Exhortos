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
        $sql = self::createSqlQuery($storeProcedureName, array_keys($params));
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

    private static function createSqlQuery($storeProcedureName, $paramKeys)
    {
        $placeholders = implode(', ', $paramKeys) . ', :o_ID';
        return "BEGIN $storeProcedureName($placeholders); END;";
    }
}
