<?php

namespace App\Http\Controllers\Exhorto;

use App\Interfaces\IExhorto;
use App\Models\ExhortoNacionalModel as ExhortoModel;

class Exhorto implements IExhorto
{
    public function save($request)
    {
        return ExhortoModel::registrarExhorto($request);
    }
}
