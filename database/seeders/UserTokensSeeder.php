<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserTokensSeeder extends Seeder
{
    public function run(): void
    {
        $states = [
            'Aguascalientes', 'Baja California', 'Baja California Sur', 'Campeche', 'Chiapas',
            'Chihuahua', 'Coahuila', 'Colima', 'Durango', 'Guanajuato', 'Guerrero', 'Hidalgo',
            'Jalisco', 'México', 'Michoacán', 'Morelos', 'Nayarit', 'Nuevo León', 'Oaxaca',
            'Puebla', 'Querétaro', 'Quintana Roo', 'San Luis Potosí', 'Sinaloa', 'Sonora',
            'Tabasco', 'Tamaulipas', 'Tlaxcala', 'Veracruz', 'Yucatán', 'Zacatecas'
        ];

        foreach ($states as $state) {
            DB::table('users')->insert([
                'name' => $state,
                'email' => strtolower(str_replace(' ', '_', $state)) . "@tsj." . strtolower(str_replace(' ', '_', $state)) . ".gob.mx",
                'password' => Hash::make('password'),
                'token' => Str::random(60),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
