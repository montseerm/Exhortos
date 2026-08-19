<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RespuestaExhortoModel;

class UpdateMongoDBRespuestasFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exhortos:update-respuestas-files';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Actualiza los campos filesRequest, filesReceived y complete en los registros históricos de respuesta_exhorto';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando la actualización de respuestas históricas de exhortos...');

        // Registros viejos que NO tienen 'filesRequest'
        $query = RespuestaExhortoModel::whereNull('filesRequest');

        $total = $query->count();

        if ($total === 0) {
            $this->info('No hay respuestas históricas pendientes por actualizar.');
            return 0;
        }

        $this->info("Se encontraron {$total} registros para actualizar.");

        $bar = $this->output->createProgressBar($total);
        $bar->start();

        while (true) {
            $respuestas = RespuestaExhortoModel::with('archivos')
                ->whereNull('filesRequest')
                ->limit(500)
                ->get();

            if ($respuestas->isEmpty()) {
                break;
            }

            foreach ($respuestas as $respuesta) {

                // Extraer el arreglo de archivos
                $requestData = $respuesta->request ?? [];
                $archivosEnRequest = $requestData['archivos'] ?? [];

                // Calcular el total de archivos en la solicitud
                $totalArchivosRequest = is_array($archivosEnRequest) ? count($archivosEnRequest) : 0;
                $respuesta->filesRequest = $totalArchivosRequest;

                // Calcular el total de archivos recibidos
                $totalArchivosRecibidos = $respuesta->archivos ? $respuesta->archivos->count() : 0;
                $respuesta->filesReceived = $totalArchivosRecibidos;

                // Determinar si la respuesta está completa comparando los archivos solicitados y recibidos
                $respuesta->complete = ($totalArchivosRequest === $totalArchivosRecibidos);

                $respuesta->save();
                $bar->advance();
            }
        }

        $bar->finish();
        $this->newLine(2);
        $this->info('¡Actualización de respuestas completada con éxito!');

        return 0;
    }
}
