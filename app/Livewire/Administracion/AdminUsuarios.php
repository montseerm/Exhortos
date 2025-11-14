<?php

namespace App\Livewire\Administracion;

use Livewire\Component;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminUsuarios extends Component
{
    public $users;
    public $roles;
    public $selectRol = [];

    public function mount()
    {
        $this->cargarRoles();
    }

    public function cargarRoles()
    {
        $this->users = User::with('roles')->get();
        $this->roles = Role::all();

        foreach ($this->users as $user) {
            $this->selectRol[$user->id] = $user->roles->pluck('name')->first();
        }
    }

    public function actualizaSelectRol($newRol, $idPersona)
    {
        $userId = explode('.', $idPersona)[1]; // extrae ID

        $user = User::find($userId);

        if ($user) {
            $user->syncRoles([$newRol]);
        }

        $this->cargarRoles();

        session()->flash('message', 'Rol actualizado correctamente');
    }


    public function render()
    {
        return view('livewire.administracion.admin-usuarios');
    }
}
