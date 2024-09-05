<?php

namespace App\Models;

use App\Models\ExhortoPromocion;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExhortoPromocionPersona extends Model
{
    use HasFactory;

    protected $table = 'exhorto_promocion_persona';

    protected $fillable = [
        'exhorto_nac_id',
        'tipo_persona',
        'primer_apellido',
        'segundo_apellido',
        'nombre',
        'identificacion',
        'razon_social',
        'pais',
        'entidad_federativa',
        'municipio',
        'calle',
        'colonia',
        'codigo_postal',
        'empresa_id',
        'correo_electronico',
    ];

    public function exhortoPromocion()
    {
        return $this->belongsTo(ExhortoPromocion::class, 'exhorto_nac_id');
    }
}
