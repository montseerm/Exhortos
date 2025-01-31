<?php

namespace App\Livewire\Exhortos;

use Livewire\Component;

class ShowRespuestaExhorto extends Component
{
    public $showModal = false;

    public function openModal()
    {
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
