<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\Tools\StoreProcedure;

class ExhortoNacionalDetalle extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'ID';
    protected $connection = 'oracle';
    protected $table = 'OPC.EXHORTO_NACIONALDETALLE';

    public static function registrarJSON($request, $idExhortoNacional)
    {
        $storeProcedure = new StoreProcedure('OPC.INSERT_EXHORTO_NAC_DET');

        $storeProcedure->addInParam('P_FK_EXHORTONACIONAL', $idExhortoNacional);
        $storeProcedure->addInParamBlob('P_BLOB_DATA', json_encode($request->all()));

        $storeProcedure->execute();
    }
}
