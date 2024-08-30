<?php

namespace App\Http\Controllers;

use App\Interfaces\IMessage;
use App\Models\MateriasViewModel;

class MateriaController extends Controller
{
    private $IMessage;

    public function __construct(IMessage $message)
    {
        $this->IMessage = $message;
    }

    public function index()
    {
        $materias = MateriasViewModel::all()->toArray();

        //Agregar a materias el campo descripcion
        foreach ($materias as $key => $materia) {
            $materias[$key]['descripcion'] = "{$materia['nombre']}";
        }

        $this->IMessage->setSuccess(true);
        $this->IMessage->setCode(200);
        $this->IMessage->setMessage('Catalogo de materias');
        $this->IMessage->setData($materias);

        return $this->IMessage->response();
    }
}
