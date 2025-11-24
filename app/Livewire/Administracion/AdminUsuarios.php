<?php

namespace App\Livewire\Administracion;

use Livewire\Component;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminUsuarios extends Component
{
    public $usuarios;
    public $roles;
    public $selectedRoles = [];

    public function mount()
    {
        $this->cargarRoles();
    }

    public function cargarRoles()
    {
        $this->usuarios = User::with('roles')->get();
        $this->roles = Role::all();

        
    
        foreach ($this->usuarios as $user) {
            $this->selectedRoles[$user->id] = $user->roles->pluck('name')->first();
        }

        // foreach($this->roles as $rol){
        //     $this->usuarios
        // }

    }

    public function updatedSelectedRoles($newRol, $userId)
    {
        $user = User::find($userId);

        if ($user) {
            $user->syncRoles([$newRol]);
        }

        // refrescar tabla pero NO tocar selectedRoles
        $this->usuarios = User::with('roles')->get();

        session()->flash('message', '¡Rol actualizado correctamente!');

        return $this->redirect(request()->header('Referer'), navigate: true);

        // return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.administracion.admin-usuarios');
    }
}
