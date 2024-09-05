<?php

namespace App\Models;

use App\Models\ExhortoPromocionArchivo;
use App\Models\ExhortoPromocionPersona;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExhortoPromocion extends Model
{
    use HasFactory;

    protected $table = 'exhorto_promocion';

    protected $fillable = [
        'folioOrigenPromocion',
        'fojas',
        'fechaOrigen',
        'observaciones',
    ];

    public function archivos()
    {
        return $this->hasMany(ExhortoPromocionArchivo::class, 'exhorto_nac_id');
    }

    public function personas()
    {
        return $this->hasMany(ExhortoPromocionPersona::class, 'exhorto_nac_id');
    }
}
