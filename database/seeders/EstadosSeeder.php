<?php

namespace Database\Seeders;

use App\Models\EstadoModel;
use Illuminate\Database\Seeder;

class EstadosSeeder extends Seeder
{
    private $estados = [
        'Tamaulipas' => [
            'consultar_materias' => 'https://tribunalelectronico.gob.mx/exhortos-api-test/catalogos/materias',
            'registrar_exhorto' => 'https://tribunalelectronico.gob.mx/exhortos-api-test/recibir',
            'archivo_exhorto' => 'https://tribunalelectronico.gob.mx/exhortos-api-test/recibir-archivo',
            'actualizar_exhorto' => 'https://tribunalelectronico.gob.mx/exhortos-api-test/actualizar-exhorto',
            'consultar_exhorto' => 'https://tribunalelectronico.gob.mx/exhortos-api-test/exhortos/folio-seguimiento/{folioSeguimiento}',
            'respuesta_exhorto' => 'https://tribunalelectronico.gob.mx/exhortos-api-test/recibir-respuesta',
            'archivo_respuesta' => 'https://tribunalelectronico.gob.mx/exhortos-api-test/recibir-respuesta-archivo',
            'promocion_exhorto' => 'https://tribunalelectronico.gob.mx/exhortos-api-test/recibir-promocion',
            'archivo_promocion' => 'https://tribunalelectronico.gob.mx/exhortos-api-test/recibir-promocion-archivo'
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->estados as $estado => $urls) {
            EstadoModel::create([
                'name' => $estado,
                'tokens' => [
                    'api' => 'pjcdmx|AB0B0E7AC9FC2C1D8A6D6AA2BE2EB84DD2432676',
                    'identity' => 'e7b1ef0b03d6d428e788c520d5603525230170198edf9ab5731715119fd51544',
                ],
                'url' => $urls,
            ]);
        }
    }
}
