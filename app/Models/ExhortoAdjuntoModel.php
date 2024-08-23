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

    public function typeDocument()
    {
        return [
            'OFI' => 1, // Oficio
            'ACU' => 2, // Acuerdo
            'ANE' => 3, // Anexo
        ];
    }

    public function typeDocumentToId($typeDocument)
    {
        return $this->typeDocument()[$typeDocument] ?? null;
    }

    public static function executeStoredProcedure($procedureName, array $params, $hasFile = false, $fileBase64 = null)
    {
        $pdo = DB::connection('oracle')->getPdo();
        $placeholders = implode(', ', array_keys($params)) . ($hasFile ? ', :P_ARCHIVO' : '');
        $sql = "BEGIN $procedureName($placeholders); END;";
        $stmt = $pdo->prepare($sql);

        foreach ($params as $param => $value) {
            $stmt->bindValue($param, $value);
        }

        if ($hasFile && $fileBase64 !== null) {
            $stmt->bindParam(':P_ARCHIVO', $fileBase64, \PDO::PARAM_LOB);
        }

        $stmt->execute();
    }

    public static function registrarArchivo($archivo, $exhortoId)
    {
        $params = [
            ':P_EXHORTO_NAC_ID' => $exhortoId,
            ':P_NOMBRE_ARCHIVO' => $archivo['nombreArchivo'],
            ':P_TIPO'           => $archivo['tipoDocumento'],
        ];

        self::executeStoredProcedure('OPC.SP_INSERT_ARCHIVO', $params);
    }

    public static function actualizarArchivo($previousFile, $exhortoId)
    {
        $params = [
            ':P_EXHORTO_NAC_ID' => $exhortoId,
            ':P_NOMBRE_ARCHIVO' => $previousFile->nombre_archivo,
            ':P_TIPO'           => $previousFile->tipo,
        ];

        $fileBase64 = base64_encode($previousFile->archivo);
        self::executeStoredProcedure('OPC.SP_INSERT_ARCHIVO', $params, true, $fileBase64);
    }
}
