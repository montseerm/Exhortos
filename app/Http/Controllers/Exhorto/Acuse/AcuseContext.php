<?php

namespace App\Http\Controllers\Exhorto\Acuse;

use App\Interfaces\IAcuse;

class AcuseContext
{
    private $strategy;

    /**
     * Constructor for the AcuseContext class.
     *
     * @param IAcuse $strategy The strategy object to be used.
     */
    public function __construct(IAcuse $strategy)
    {
        $this->strategy = $strategy;
    }

    /**
     * Show the acuse context for a given exhorto.
     *
     * @param int $idExhortoOrigen The ID of the exhorto.
     * @return mixed The result of the show operation.
     */
    public function show(int $idExhortoOrigen)
    {
        return $this->strategy->show($idExhortoOrigen);
    }
}
