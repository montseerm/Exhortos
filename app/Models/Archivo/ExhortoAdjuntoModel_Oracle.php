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

        $storeProcedure->addInParam('p_exhorto_nac_id', $exhortoId);
        $storeProcedure->addInParam('p_nombre_archivo', $archivo['nombreArchivo']);
        $storeProcedure->addInParam('p_tipo', $archivo['tipoDocumento']);
        $storeProcedure->addInParam('p_idglobal', null);
        $storeProcedure->addInParam('p_url', null);

        $storeProcedure->execute();
    }

    public static function actualizarArchivo($previousFile, $responseGestorDocumental)
    {
        $storeProcedure = new StoreProcedure('OPC.SP_INSERT_ARCHIVO');

        $storeProcedure->addInParam('p_exhorto_nac_id', $previousFile->exhorto_nac_id);
        $storeProcedure->addInParam('p_nombre_archivo', $previousFile->nombre_archivo);
        $storeProcedure->addInParam('p_tipo', $previousFile->tipo);
        $storeProcedure->addInParam('p_idglobal', $responseGestorDocumental['id']);
        $storeProcedure->addInParam('p_url', $responseGestorDocumental['url']);

        $storeProcedure->execute();
    }
}
