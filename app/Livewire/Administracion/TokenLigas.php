<?php

namespace App\Livewire\Administracion;

use Livewire\Component;
use Livewire\Attributes\Validate;
use App\Http\Controllers\TokenLigasController;

class TokenLigas extends Component
{
    // Busqueda
    #[Validate('required')]
    public $idIdentity;
    public $identities = [];
    public $identityType = '';

    // Tokens
    public $tokenAPI = '';
    public $tokenIdentidad = '';

    // Ligas
    public $consultar_materias = '';
    public $registrar_exhorto = '';
    public $archivo_exhorto = '';
    public $consultar_exhorto = '';
    public $respuesta_exhorto = '';
    public $archivo_respuesta = '';
    public $actualizar_exhorto = '';
    public $promocion_exhorto = '';
    public $archivo_promocion = '';

    protected $TokenLigasController;

    public function __construct()
    {
        $this->TokenLigasController = new TokenLigasController();
    }

    public function updatedIdentityType()
    {
        $this->reset([
            'idIdentity',
            'tokenAPI',
            'tokenIdentidad',
            'consultar_materias',
            'registrar_exhorto',
            'archivo_exhorto',
            'consultar_exhorto',
            'respuesta_exhorto',
            'archivo_respuesta',
            'actualizar_exhorto',
            'promocion_exhorto',
            'archivo_promocion',
        ]);

        if ($this->identityType !== '') {
            $this->identities = $this->TokenLigasController->catalog($this->identityType);
        }
    }

    public function updatedIdIdentity()
    {
        $this->reset([
            'tokenAPI',
            'tokenIdentidad',
            'consultar_materias',
            'registrar_exhorto',
            'archivo_exhorto',
            'consultar_exhorto',
            'respuesta_exhorto',
            'archivo_respuesta',
            'actualizar_exhorto',
            'promocion_exhorto',
            'archivo_promocion',
        ]);
    }

    public function search()
    {
        $this->validate();

        $identity = $this->TokenLigasController->find($this->idIdentity, $this->identityType);

        $this->assignTokensAndUrls($identity);
    }

    private function assignTokensAndUrls($identity)
    {
        $this->tokenAPI = $identity->tokens['api'] ?? '';
        $this->tokenIdentidad = $identity->tokens['identity'] ?? '';
        $this->consultar_materias = $identity->url['consultar_materias'] ?? '';
        $this->registrar_exhorto = $identity->url['registrar_exhorto'] ?? '';
        $this->archivo_exhorto = $identity->url['archivo_exhorto'] ?? '';
        $this->consultar_exhorto = $identity->url['consultar_exhorto'] ?? '';
        $this->respuesta_exhorto = $identity->url['respuesta_exhorto'] ?? '';
        $this->archivo_respuesta = $identity->url['archivo_respuesta'] ?? '';
        $this->actualizar_exhorto = $identity->url['actualizar_exhorto'] ?? '';
        $this->promocion_exhorto = $identity->url['promocion_exhorto'] ?? '';
        $this->archivo_promocion = $identity->url['archivo_promocion'] ?? '';
    }

    public function save()
    {
        $data = [
            'tokens' => [
                'api' => $this->tokenAPI,
                'identity' => $this->tokenIdentidad,
            ],
            'url' => [
                'consultar_materias' => $this->consultar_materias,
                'registrar_exhorto' => $this->registrar_exhorto,
                'archivo_exhorto' => $this->archivo_exhorto,
                'consultar_exhorto' => $this->consultar_exhorto,
                'respuesta_exhorto' => $this->respuesta_exhorto,
                'archivo_respuesta' => $this->archivo_respuesta,
                'actualizar_exhorto' => $this->actualizar_exhorto,
                'promocion_exhorto' => $this->promocion_exhorto,
                'archivo_promocion' => $this->archivo_promocion,
            ],
        ];

        $this->TokenLigasController->update($this->idIdentity, $data, $this->identityType);
    }

    public function render()
    {
        return view('livewire.administracion.token-ligas');
    }
}
