<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class EstadoModel extends Model
{
    protected $connection = 'mongodb';
    protected $table = 'estados';

    protected $fillable = [
        'id',
        'name',
        'tokens',
        'urls',
    ];

    public function exhortosEnviados()
    {
        return $this->hasMany(RegistrarExhortoModel::class, 'to');
    }

    public function exhortosRecibidos()
    {
        return $this->hasMany(RegistrarExhortoModel::class, 'from');
    }
}
