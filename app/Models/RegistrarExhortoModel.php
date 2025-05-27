<?php

declare(strict_types=1);

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\HasMany;

class RegistrarExhortoModel extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'registrar_exhorto';

    protected $fillable = [
        'id',
        'type',
        'from',
        'to',
        'request',
        'response',
        'complete',
        'created_at',
        'updated_at',
    ];

    public function fromEstado()
    {
        return $this->belongsTo(EstadoModel::class, 'from');
    }

    public function fromService()
    {
        return $this->belongsTo(ServiceModel::class, 'from');
    }

    public function toEstado()
    {
        return $this->belongsTo(EstadoModel::class, 'to');
    }

    public function toService()
    {
        return $this->belongsTo(ServiceModel::class, 'to');
    }

    public function archivos(): HasMany
    {
        return $this->hasMany(RegistrarArchivoModel::class);
    }

    public function actualizaciones(): HasMany
    {
        return $this->hasMany(ActualizacionExhortoModel::class);
    }

    public function promociones(): HasMany
    {
        return $this->hasMany(PromocionExhortoModel::class);
    }

    public function respuestas(): HasMany
    {
        return $this->hasMany(RespuestaExhortoModel::class);
    }
}
