<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ServiceModel extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'services';

    protected $fillable = [
        'id',
        'name',
        'key',
        'tokens',
        'materias',
        'url',
    ];
}
