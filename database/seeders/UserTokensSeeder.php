<?php

namespace Database\Seeders;

use App\Http\Controllers\Tools\Token;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserTokensSeeder extends Seeder
{
    public function run(): void
    {
        $states = [
            'Aguascalientes',
            'Baja California',
            'Baja California Sur',
            'Campeche',
            'Chiapas',
            'Chihuahua',
            'Coahuila',
            'Colima',
            'Durango',
            'Guanajuato',
            'Guerrero',
            'Hidalgo',
            'Jalisco',
            'México',
            'Michoacán',
            'Morelos',
            'Nayarit',
            'Nuevo León',
            'Oaxaca',
            'Puebla',
            'Querétaro',
            'Quintana Roo',
            'San Luis Potosí',
            'Sinaloa',
            'Sonora',
            'Tabasco',
            'Tamaulipas',
            'Tlaxcala',
            'Veracruz',
            'Yucatán',
            'Zacatecas'
        ];

        foreach ($states as $state) {
            DB::table('users')->insert([
                'name' => $state,
                'email' => strtolower(str_replace(' ', '_', $state)) . "@tsj." . strtolower(str_replace(' ', '_', $state)) . ".gob.mx",
                'password' => Hash::make('password'),
                'token' => Token::generate(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
