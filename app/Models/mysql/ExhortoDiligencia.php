<?php

namespace App\mysql\Models;

use App\mysql\Models\ArchivoDiligencia;
use Illuminate\Database\Eloquent\Model;

class ExhortoDiligencia extends Model
{
    protected $table = 'exhorto_diligencia';
    protected $primaryKey = 'exhortoId';

    protected $fillable = [
        'respuestaOrigenId',
        'municipioTurnadoId',
        'areaTurnadoId',
        'areaTurnadoNombre',
        'numeroExhorto',
        'tipoDiligenciado',
        'observaciones',
    ];

    public function archivos()
    {
        return $this->hasMany(ArchivoDiligencia::class, 'diligencia_nac_id', 'exhortoId');
    }
}
