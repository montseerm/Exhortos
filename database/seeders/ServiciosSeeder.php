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
                    "descripcion" => "CIVIL DE PROCESO ESCRITO",
                ],
                [
                    "clave" => "E",
                    "nombre" => "PARA ADOLESCENTES DE PROCESO ESCRITO",
                    "descripcion" => "PARA ADOLESCENTES DE PROCESO ESCRITO",
                ],
                [
                    "clave" => "F",
                    "nombre" => "FAMILIAR DE PROCESO ESCRITO",
                    "descripcion" => "FAMILIAR DE PROCESO ESCRITO",
                ],
                [
                    "clave" => "G",
                    "nombre" => "DELITOS NO GRAVES",
                    "descripcion" => "DELITOS NO GRAVES",
                ],
                [
                    "clave" => "H",
                    "nombre" => "TUTELA DE DERECHOS HUMANOS",
                    "descripcion" => "TUTELA DE DERECHOS HUMANOS",
                ],
                [
                    "clave" => "LO",
                    "nombre" => "LABORAL",
                    "descripcion" => "LABORAL"
                ],
                [
                    "clave" => "P",
                    "nombre" => "PENAL",
                    "descripcion" => "PENAL"
                ],
                [
                    "clave" => "R",
                    "nombre" => "FAMILIAR DE PROCESO ORAL",
                    "descripcion" => "FAMILIAR DE PROCESO ORAL",
                ],
                [
                    "clave" => "S",
                    "nombre" => "EJECUCIÓN DE SANCIONES PENALES",
                    "descripcion" => "EJECUCIÓN DE SANCIONES PENALES",
                ],
                [
                    "clave" => "U",
                    "nombre" => "CUANTIA MENOR",
                    "descripcion" => "CUANTIA MENOR",
                ],
                [
                    "clave" => "V",
                    "nombre" => "CIVIL DE PROCESO ORAL",
                    "descripcion" => "CIVIL DE PROCESO ORAL",
                ],
            ],
            'url' => [
                'registrar_exhorto' => 'https://apiexhortostest.poderjudicialcdmx.gob.mx:8443/servicioExhorto/exhorto/registrar',
                'archivo_exhorto' => 'https://apiexhortostest.poderjudicialcdmx.gob.mx:8443/servicioExhorto/archivo/exhorto/registrar',
                'actualizar_exhorto' => 'https://apiexhortostest.poderjudicialcdmx.gob.mx:8443/servicioExhorto/exhorto/actualizar',
                'consultar_exhorto' => 'https://apiexhortostest.poderjudicialcdmx.gob.mx:8443/servicioExhorto/exhorto/consultar',
                'respuesta_exhorto' => 'https://apiexhortostest.poderjudicialcdmx.gob.mx:8443/servicioExhorto/exhorto/respuesta',
                'archivo_respuesta' => 'https://apiexhortostest.poderjudicialcdmx.gob.mx:8443/servicioExhorto/archivo/respuesta/registrar',
                'promocion_exhorto' => 'https://apiexhortostest.poderjudicialcdmx.gob.mx:8443/servicioExhorto/promocion/registrar',
                'archivo_promocion' => 'https://apiexhortostest.poderjudicialcdmx.gob.mx:8443/servicioExhorto/archivo/promocion/registrar'
            ]
        ],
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
                'tokens' => [
                    'api' => 'qQkaxhX6wUXaLeUG6LAC4Jv6j',
                    'identity' => bin2hex(random_bytes(10)),
                ],
                'materias' => $data['materias'],
                'url' => $data['url'],
            ]);
        }
    }
}
