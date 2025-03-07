<?php

namespace App\Livewire\Exhortos;

use Livewire\Component;

class ShowRespuestaExhorto extends Component
{
    public $respuesta;
    public $request;
    public $response;
    public $responseData;
    public $responseError;
    public $showModal = false;

    public function mount($respuesta)
    {
        $this->respuesta = $respuesta;
        $this->request = [];
        $this->response = [];
        $this->responseData = [];
        $this->responseError = [];
    }

    public function openModal()
    {
        $this->request = $this->respuesta->request;
        $this->response = $this->respuesta->response;
        $this->responseData = isset($this->respuesta->response['data']) ? $this->respuesta->response['data'] : [];
        $this->responseError = isset($this->respuesta->response['errors']) ? $this->respuesta->response['errors'] : [];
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
