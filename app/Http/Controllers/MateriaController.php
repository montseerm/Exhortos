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

        $this->IMessage->messageTrue('Catalogo de materias', $materias);

        return $this->IMessage->response();
    }
}
