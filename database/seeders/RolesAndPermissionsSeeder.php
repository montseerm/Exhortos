<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
//para los permisos 
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Roles 
        $adminRole = Role::create(['name' => 'Admin']);
        $operaRole =  Role::create(['name' => 'Operador']);

        //Permisos para operadores
        Permission::create(['name' => 'ver dashboard']);
        Permission::create(['name' => 'buscar exhortos']);

        //Asignar permisos a los roles.
        //rol admin: todos los permisos.
        $adminRole->givePermissionTo(Permission::all());

        //rol operador: permisos especificos 
        $operaRole->givePermissionTo(['ver dashboard', 'buscar exhortos']);
    }
}
