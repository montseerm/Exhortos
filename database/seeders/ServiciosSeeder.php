<?php

namespace Database\Seeders;

use App\Models\ServiceModel;
use Illuminate\Database\Seeder;

class ServiciosSeeder extends Seeder
{
    private $services = [
        'opc' => [
            'name' => 'Oficialía de Partes Común',
            'key' => 'opc',
            'materias' => [
                [
                    "clave" => "C",
                    "nombre" => "CIVIL DE PROCESO ESCRITO",
                    "descripcion" => "CIVIL DE PROCESO ESCRITO"
                ],
                [
                    "clave" => "E",
                    "nombre" => "PARA ADOLESCENTES DE PROCESO ESCRITO",
                    "descripcion" => "PARA ADOLESCENTES DE PROCESO ESCRITO"
                ]
            ],
            'url' => [
                'registrar' => 'http://opc.registrar.opc.gob.mx',
                'archivo_exhorto' => 'http://opc.archivo_exhorto.opc.gob.mx',
                'consultar' => 'http://opc.consultar.opc.gob.mx',
            ]
        ]
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->services as $service => $data) {
            ServiceModel::create([
                'name' => $data['name'],
                'key' => $data['key'],
                'token' => bin2hex(random_bytes(32)),
                'materias' => $data['materias'],
                'url' => $data['url'],
            ]);
        }
    }
}
