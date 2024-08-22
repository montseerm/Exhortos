<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntidadFederativaModel extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'ID';
    protected $connection = 'oracle';
    protected $table = 'OPC.ENTIDAD_FEDERATIVA';
}
