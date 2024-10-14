<?php

namespace App\Http\Controllers\Archivo\Save;

use App\Interfaces\ISaveArchivo;

class SaveContext
{
    private $strategy;

    /**
     * Constructor for the SaveContext class.
     *
     * @param ISaveArchivo $strategy The strategy object used for saving the archivo.
     */
    public function __construct(ISaveArchivo $strategy)
    {
        $this->strategy = $strategy;
    }

    public function setResponseGestorDocumental($responseGestorDocumental)
    {
        $this->strategy->setResponseGestorDocumental($responseGestorDocumental);
    }

    /**
     * Saves the context using the specified strategy.
     *
     * @return mixed The result of the save operation.
     */
    public function save()
    {
        return $this->strategy->save();
    }
}
