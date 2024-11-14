<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class FailureModel extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'failures';

    protected $fillable = [
        'level',
        'statusCode',
        'code',
        'message',
        'data',
        'response'
    ];
}
