<?php

namespace App\Traits;

use App\Models\PersonaModel;
use App\Models\Pivot\ActorModel;
use App\Models\Pivot\DemandadoModel;
use App\Models\ExhortoAdjuntoModel;
use App\Models\ExpedienteModel;

trait HasExhortoRelationships
{
    // * Extructura
    // return $this->hasManyThrough(
    //     ModelPrincipal::class,
    //     ModelPivot::class,
    //     'foreign_key',
    //     'local_key',
    //     'local_key',
    //     'foreign_key'
    // );

    public function personasActoras()
    {
        return $this->hasManyThrough(
            PersonaModel::class,
            ActorModel::class,
            'EXHORTO_NACIONAL_ID',
            'id',
            'id',
            'PERSONA_ID'
        );
    }
    public function personasDemandadas()
    {
        return $this->hasManyThrough(
            PersonaModel::class,
            DemandadoModel::class,
            'EXHORTO_NACIONAL_ID',
            'id',
            'id',
            'PERSONA_ID'
        );
    }
    public function exhortosAdjuntos()
    {
        return $this->hasMany(ExhortoAdjuntoModel::class, 'EXHORTO_NAC_ID', 'id');
    }

    public function expediente()
    {
        return $this->belongsTo(ExpedienteModel::class, 'expediente_df', 'id');
    }
}
