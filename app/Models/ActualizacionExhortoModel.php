<?php

declare(strict_types=1);

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo;

class ActualizacionExhortoModel extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'actualizar_exhorto';

    protected $fillable = [
        'id',
        'type',
        'request',
        'response',
    ];

    public function registro_exhorto(): BelongsTo
    {
        return $this->belongsTo(RegistrarExhortoModel::class);
    }
}
