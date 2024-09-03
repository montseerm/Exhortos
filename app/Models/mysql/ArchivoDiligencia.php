<?php

namespace App\mysql\Models;

use App\mysql\Models\ExhortoDiligencia;
use Illuminate\Database\Eloquent\Model;

class ArchivoDiligencia extends Model
{
    protected $table = 'archivo_diligencia';

    protected $fillable = [
        'diligencia_nac_id',
        'nombre_archivo',
        'archivo',
        'tipo',
        'clase',
        'origen',
        'num_paginas',
        'observaciones',
        'estado',
        'sys_ins_time',
        'sys_ins_user',
    ];

    public function exhortoDiligencia()
    {
        return $this->belongsTo(ExhortoDiligencia::class, 'diligencia_nac_id', 'exhortoId');
    }
}
