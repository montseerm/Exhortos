<?php

namespace App\Models\Pivot;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandadoModel extends Model
{
    public $timestamps = false;

    protected $connection = 'oracle';

    protected $table = 'OPC.DEMANDADO_EXHORTO_NAC';

    public $incrementing = false;

    protected $primaryKey = ['EXHORTO_NACIONAL_ID', 'PERSONA_ID'];

    protected $keyType = 'int';

    public function getKeyName()
    {
        return $this->primaryKey;
    }
}

