<?php

namespace App\Models\Pivot;

use App\Models\PersonaModel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ActorModel extends Model
{
    public $timestamps = false;

    protected $connection = 'oracle';

    protected $table = 'OPC.ACTOR_EXHORTO_NAC';

    public $incrementing = false;

    protected $primaryKey = 'PERSONA_ID';

    public function persona()
    {
        return $this->belongsTo(PersonaModel::class, 'PERSONA_ID', 'ID');
    }
}
