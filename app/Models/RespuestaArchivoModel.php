<?php

declare(strict_types=1);

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo;

class RespuestaArchivoModel extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'respuesta_archivo';

    protected $fillable = [
        'id',
        'request',
        'response',
    ];

    public function respuesta_exhorto(): BelongsTo
    {
        return $this->belongsTo(RespuestaExhortoModel::class, 'respuesta_exhorto_model_id');
    }
}
