<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MateriasViewModel extends Model
{
       public $timestamps = false;

       protected $connection = 'oracle';

       protected $primaryKey = 'MATERIAID';

       protected $table = 'OPC.MATERIAS_OPC_VIEW';
}
