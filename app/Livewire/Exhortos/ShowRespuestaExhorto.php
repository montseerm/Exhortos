<?php

namespace App\Livewire\Exhortos;

use Livewire\Component;

class ShowRespuestaExhorto extends Component
{
    public $respuesta;
    public $request;
    public $response;
    public $showModal = false;

    public function mount($respuesta)
    {
        $this->respuesta = $respuesta;
        $this->request = [];
        $this->response = [];
    }

    public function openModal()
    {
        $this->request = $this->respuesta->request;
        $this->response = $this->respuesta->response;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.exhortos.show-respuesta-exhorto');
    }
}
