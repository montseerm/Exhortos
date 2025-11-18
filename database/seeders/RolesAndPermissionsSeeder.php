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
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $operaRole =  Role::firstOrCreate(['name' => 'Operador']);

        //Permisos para operadores
        Permission::firstOrCreate(['name' => 'ver dashboard']);
        Permission::firstOrCreate(['name' => 'buscar exhortos']);
        Permission::firstOrCreate(['name' => 'ver administracion']);
        Permission::firstOrCreate(['name' => 'ver reportes']);
        Permission::firstOrCreate(['name' => 'ver alertasReportes']);


        //Asignar permisos a los roles.
        //rol admin: todos los permisos.
        $adminRole->syncPermissions(Permission::all());

        //rol operador: permisos especificos 
        $operaRole->syncPermissions(['ver dashboard', 'buscar exhortos']);
    }
}
