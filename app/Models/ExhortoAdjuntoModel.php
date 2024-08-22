<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class ExhortoAdjuntoModel extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'ID';
    protected $connection = 'oracle';
    protected $table = 'OPC.EXHORTO_ADJUNTO';

    public static function registrarActualizarArchivo($archivo, $exhortoId)
    {
        $storeProcedureName = 'OPC.SP_INSERT_ARCHIVO';

        $params = [
            ':P_EXHORTO_NAC_ID' => $exhortoId,
            ':P_NOMBRE_ARCHIVO' => $archivo['nombreArchivo'],
            ':P_TIPO'           => $archivo['tipoDocumento'],
        ];

        //Si existe file, se envía el archivo
        if (isset($archivo['file'])) {
            $params[':P_ARCHIVO'] = $archivo['file'];
        }

        $pdo = DB::connection('oracle')->getPdo();
        $sql = self::createSqlQuery($storeProcedureName, array_keys($params));
        $stmt = $pdo->prepare($sql);

        foreach ($params as $param => $value) {
            $stmt->bindValue($param, $value);
        }

        $stmt->execute();
    }

    private static function createSqlQuery($storeProcedureName, $paramKeys)
    {
        $placeholders = implode(', ', $paramKeys);
        return "BEGIN $storeProcedureName($placeholders); END;";
    }
}
