<?php

namespace App\Models;

use App\Models\ExhortoPromocion;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExhortoPromocionArchivo extends Model
{
    use HasFactory;

    protected $table = 'exhorto_promocion_archivo';

    protected $fillable = [
        'exhorto_nac_id',
        'nombre_archivo',
        'archivo',
        'tipo',
        'clase',
        'origen',
        'num_paginas',
        'observaciones',
        'estado',
    ];

    public function exhortoPromocion()
    {
        return $this->belongsTo(ExhortoPromocion::class, 'exhorto_nac_id');
    }
}
