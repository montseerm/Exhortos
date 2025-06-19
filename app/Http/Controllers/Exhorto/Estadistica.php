<?php

namespace App\Http\Controllers\Exhorto;

use App\Models\EstadoModel;
use App\Models\ServiceModel;
use Illuminate\Support\Carbon;
use App\Models\RegistrarExhortoModel;

class Estadistica
{
    public $inicio;
    public $fin;
    private $generalQueryExhortosRecibidos;
    private $generalQueryExhortosEnviados;

    public function __construct(string|null $inicio = null, string|null $fin = null)
    {
        $this->inicio = $inicio;
        $this->fin = $fin;

        $this->initializeQueries();
    }

    private function initializeQueries()
    {
        $this->generalQueryExhortosRecibidos = RegistrarExhortoModel::where('type', 'receive')
            ->where('response.success', true)
            ->where('complete', true);

        $this->generalQueryExhortosEnviados = RegistrarExhortoModel::where('type', 'send')
            ->where('response.success', true)
            ->where('complete', true);

        if ($this->inicio) {
            $this->generalQueryExhortosRecibidos->whereDate('created_at', '>=', $this->inicio);
            $this->generalQueryExhortosEnviados->whereDate('created_at', '>=', $this->inicio);
        }

        if ($this->fin) {
            $this->generalQueryExhortosRecibidos->whereDate('created_at', '<=', $this->fin);
            $this->generalQueryExhortosEnviados->whereDate('created_at', '<=', $this->fin);
        }
    }

    public function setInicio(string|null $inicio): void
    {
        $this->inicio = $inicio;
        $this->initializeQueries();
    }

    public function setFin(string|null $fin): void
    {
        $this->fin = $fin;
        $this->initializeQueries();
    }

    public function totalExhortosEnviados(): int
    {
        $this->initializeQueries();
        $exhortos = $this->generalQueryExhortosEnviados->count();

        return $exhortos;
    }

    public function totalExhortosRecibidos(): int
    {
        $this->initializeQueries();
        $exhortos = $this->generalQueryExhortosRecibidos->count();

        return $exhortos;
    }

    public function totalExhortosRecibidosConRespuesta(): int
    {
        $this->initializeQueries();
        $exhortos = $this->generalQueryExhortosRecibidos->has('respuestas')->count();

        return $exhortos;
    }

    public function totalExhortosRecibidosSinRespuesta(): int
    {
        $this->initializeQueries();
        $exhortos = $this->generalQueryExhortosRecibidos->doesntHave('respuestas')->count();

        return $exhortos;
    }

    public function totalExhortosEnviadosConRespuesta(): int
    {
        $this->initializeQueries();
        $exhortos = $this->generalQueryExhortosEnviados->has('respuestas')->count();

        return $exhortos;
    }

    public function totalExhortosEnviadosSinRespuesta(): int
    {
        $this->initializeQueries();
        $exhortos = $this->generalQueryExhortosEnviados->doesntHave('respuestas')->count();

        return $exhortos;
    }

    public function totalMateriasRecibidasPorMes()
    {
        $this->initializeQueries();
        $exhortos = $this->generalQueryExhortosRecibidos->select('request', 'created_at')->cursor();

        // Obtener mapa clave => nombre de materias
        $materias = ServiceModel::raw(function ($collection) {
            return $collection->aggregate([
                ['$unwind' => '$materias'],
                ['$group' => [
                    '_id' => '$materias.clave',
                    'nombre' => ['$first' => '$materias.nombre']
                ]]
            ]);
        });

        $mapaMaterias = collect($materias)->pluck('nombre', '_id');

        $meses = [
            "Enero",
            "Febrero",
            "Marzo",
            "Abril",
            "Mayo",
            "Junio",
            "Julio",
            "Agosto",
            "Septiembre",
            "Octubre",
            "Noviembre",
            "Diciembre"
        ];

        // Materias únicas (nombres) para asegurar que todas estén presentes en todos los meses
        $nombresMaterias = $mapaMaterias->values()->unique()->sort()->values();

        // Inicializar estructura con ceros
        $conteo = [];
        $mesActual = Carbon::now()->month;

        for ($i = 0; $i < $mesActual; $i++) {
            foreach ($nombresMaterias as $materia) {
                $conteo[$meses[$i]][$materia] = 0;
            }
        }

        // Rellenar con los valores reales
        foreach ($exhortos as $exhorto) {
            $clave = $exhorto->request['materiaClave'] ?? null;

            if (!$clave || !isset($mapaMaterias[$clave])) {
                continue;
            }

            $nombreMateria = $mapaMaterias[$clave];
            $mes = $meses[Carbon::parse($exhorto->created_at)->month - 1];

            $conteo[$mes][$nombreMateria]++;
        }

        return $conteo;
    }

    public function totalMateriasRecibidas()
    {
        $this->initializeQueries();
        $exhortos = $this->generalQueryExhortosRecibidos->pluck('request.materiaClave')->all();

        $materias = ServiceModel::raw(function ($collection) {
            return $collection->aggregate([
                ['$unwind' => '$materias'],
                ['$group' => [
                    '_id' => '$materias.clave',
                    'nombre' => ['$first' => '$materias.nombre']
                ]]
            ]);
        });

        $mapaMaterias = collect($materias)->pluck('nombre', '_id');

        $conteo = [];

        foreach ($exhortos as $clave) {
            if (!isset($mapaMaterias[$clave])) {
                continue;
            }

            $nombre = $mapaMaterias[$clave];
            $conteo[$nombre] = ($conteo[$nombre] ?? 0) + 1;
        }

        // Asegurar que todas las materias esten, y si no, se asigna como 0
        foreach ($mapaMaterias as $nombre) {
            $conteo[$nombre] = $conteo[$nombre] ?? 0;
        }

        return $conteo;
    }

    public function totalExhortosRecibidosPorEstado()
    {
        return EstadoModel::select('name')->get()->map(function ($estado) {
            $exhortos = $estado->exhortosRecibidos()
                ->where('response.success', true)
                ->where('complete', true)
                ->whereDate('created_at', '>=', $this->inicio)
                ->whereDate('created_at', '<=', $this->fin)
                ->count();

            return [
                'name' => $estado->name,
                'total' => $exhortos,
            ];
        });
    }

    public function totalExhortosEnviadosPorEstado()
    {
        return EstadoModel::select('name')->get()->map(function ($estado) {
            $exhortos = $estado->exhortosEnviados()
                ->where('response.success', true)
                ->where('complete', true)
                ->whereDate('created_at', '>=', $this->inicio)
                ->whereDate('created_at', '<=', $this->fin)
                ->count();

            return [
                'name' => $estado->name,
                'total' => $exhortos,
            ];
        });
    }
}
