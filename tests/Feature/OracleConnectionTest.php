<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OracleConnectionTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_oracle_connection(): void
    {
        try {
            // Realizar una consulta simple para verificar la conexión
            $result = DB::connection('oracle')->select('SELECT 1 FROM dual');

            // Verificar si la consulta se ejecutó correctamente y devolvió un resultado
            $this->assertNotEmpty($result, 'No se pudo obtener resultados de la base de datos Oracle.');
            $this->assertTrue(true);
        } catch (\Exception $e) {
            // Si ocurre un error en la conexión o en la consulta, la prueba falla
            $this->fail('Error al conectar con la base de datos Oracle: ' . $e->getMessage());
        }
    }
}
