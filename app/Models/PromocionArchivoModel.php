<?php

declare(strict_types=1);

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo;

class PromocionArchivoModel extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'promocion_archivo';

    protected $fillable = [
        'id',
        'request',
        'response',
    ];

    public function promocion_exhorto(): BelongsTo
    {
        return $this->belongsTo(PromocionExhortoModel::class, 'promocion_exhorto_model_id');
    }
}
