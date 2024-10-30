<?php

declare(strict_types=1);

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo;

class RegistrarArchivoModel extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'registrar_archivo';

    protected $fillable = [
        'id',
        'request',
        'response',
    ];

    public function registro_exhorto(): BelongsTo
    {
        return $this->belongsTo(RegistrarExhortoModel::class, 'registrar_exhorto_model_id');
    }
}
