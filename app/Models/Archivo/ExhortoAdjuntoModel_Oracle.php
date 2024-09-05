<?php

namespace App\Models\Archivo;

use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\Tools\StoreProcedure;

class ExhortoAdjuntoModel_Oracle extends Model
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

    public static function registrarArchivo($archivo, $exhortoId)
    {
        $storeProcedure = new StoreProcedure('OPC.SP_INSERT_ARCHIVO');

        $storeProcedure->addInParam('P_EXHORTO_NAC_ID', $exhortoId);
        $storeProcedure->addInParam('P_NOMBRE_ARCHIVO', $archivo['nombreArchivo']);
        $storeProcedure->addInParam('P_TIPO', $archivo['tipoDocumento']);

        $storeProcedure->execute();
    }


    public static function actualizarArchivo($previousFile)
    {
        $storeProcedure = new StoreProcedure('OPC.SP_INSERT_ARCHIVO');

        $storeProcedure->addInParam('P_EXHORTO_NAC_ID', $previousFile->exhorto_nac_id);
        $storeProcedure->addInParam('P_NOMBRE_ARCHIVO', $previousFile->nombre_archivo);
        $storeProcedure->addInParam('P_TIPO', $previousFile->tipo);
        $storeProcedure->addInParamBlob('P_ARCHIVO', base64_encode($previousFile->archivo));

        $storeProcedure->execute();
    }
}
