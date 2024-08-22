<?php

// tests/Feature/MateriasViewModelTest.php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\MateriasViewModel;

class MateriasViewModelTest extends TestCase
{
    #[\PHPUnit\Framework\Attributes\Test]
    public function it_can_display_all_materias()
    {
        // Obtener todas las materias
        $materias = MateriasViewModel::all();

        // Verificar que se encontraron registros
        $this->assertNotEmpty($materias, 'No se encontraron datos en la vista opc.MATERIAS_OPC_VIEW');

        // Mostrar la estructura y contenido de cada registro (opcional)
        foreach ($materias as $materia) {
            // Si quieres ver los datos durante la ejecución del test, puedes usar:
            // dd($materia->toArray());
        }
    }
}
