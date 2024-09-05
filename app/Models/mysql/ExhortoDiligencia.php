<?php

namespace App\Models\mysql;

use App\Models\Archivo\ExhortoAdjuntoModel_Mysql as ArchivoDiligencia;
use Illuminate\Database\Eloquent\Model;

class ExhortoDiligencia extends Model
{
    protected $table = 'exhorto_diligencia';
    protected $primaryKey = 'id';

    protected $fillable = [
        'exhortoId',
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
        return $this->hasMany(ArchivoDiligencia::class, 'diligencia_nac_id', 'id');
    }
}
