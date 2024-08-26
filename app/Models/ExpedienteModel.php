<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\JuzgadoModel;

class ExpedienteModel extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'ID';
    protected $connection = 'oracle';
    protected $table = 'OPC.EXPEDIENTE';

    public function juzgado()
    {
        return $this->belongsTo(JuzgadoModel::class, 'juzgado_id', 'id');
    }
}
