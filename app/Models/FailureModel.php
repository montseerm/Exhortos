<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class FailureModel extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'failures';

    protected $fillable = [
        'level',
        'type',
        'code',
        'message',
        'from',
        'to',
        'endpoint',
        'request',
        'response',
        'url',
    ];
}
