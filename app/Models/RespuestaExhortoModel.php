<?php

declare(strict_types=1);

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\HasMany;
use MongoDB\Laravel\Relations\BelongsTo;

class RespuestaExhortoModel extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'respuesta_exhorto';

    protected $fillable = [
        'id',
        'type',
        'request',
        'response',
    ];

    public function registro_exhorto(): BelongsTo
    {
        return $this->belongsTo(RegistrarExhortoModel::class, 'registrar_exhorto_model_id');
    }

    public function archivos(): HasMany
    {
        return $this->hasMany(RespuestaArchivoModel::class);
    }
}
