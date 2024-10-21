<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class RegistrarModel extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'registrar';

    protected $fillable = [
        'id',
        'type',
        'from',
        'to',
        'request',
        'response',
    ];
}
