<?php

namespace App\Models;

use PDO;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;


class PersonaModel extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'ID';
    protected $connection = 'oracle';
    protected $table = 'OPC.PERSONA';

    public static function registrarPersona($persona, $exhortoId)
    {
        $storeProcedureName = 'OPC.SP_INSERT_PERSONA';

        $params = [
            ':P_TIPO_PERSONA'           => $persona['esPersonaMoral'] ? 1 : 0,
            ':P_PRIMER_APELLIDO'        => isset($persona['apellidoPaterno']) ? $persona['apellidoPaterno'] : '',
            ':P_SEGUNDO_APELLIDO'       => isset($persona['apellidoMaterno']) ? $persona['apellidoMaterno'] : '',
            ':P_NOMBRE'                 => $persona['nombre'],
            ':P_INSERT_CONTROL'         => $persona['tipoParte'],
            ':P_EXHORTO_NACIONAL_ID'    => $exhortoId,
        ];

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
