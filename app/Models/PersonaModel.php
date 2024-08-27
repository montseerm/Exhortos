<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\Tools\StoreProcedure;


class PersonaModel extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'ID';
    protected $connection = 'oracle';
    protected $table = 'OPC.PERSONA';

    public static function registrarPersona($persona, $exhortoId)
    {
        $storeProcedure = new StoreProcedure('OPC.SP_INSERT_PERSONA');

        $storeProcedure->addInParam('P_TIPO_PERSONA', $persona['esPersonaMoral'] ? 1 : 0);
        $storeProcedure->addInParam('P_PRIMER_APELLIDO', isset($persona['apellidoPaterno']) ? $persona['apellidoPaterno'] : '');
        $storeProcedure->addInParam('P_SEGUNDO_APELLIDO', isset($persona['apellidoMaterno']) ? $persona['apellidoMaterno'] : '');
        $storeProcedure->addInParam('P_NOMBRE', $persona['nombre']);
        $storeProcedure->addInParam('P_INSERT_CONTROL', $persona['tipoParte']);
        $storeProcedure->addInParam('P_EXHORTO_NACIONAL_ID', $exhortoId);

        $storeProcedure->execute();
    }
}
