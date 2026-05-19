<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RegistrarExhortoModel;

class UpdateMongoDBDocumentsFilesRequest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exhortos:update-files-request';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Actualiza los campos filesRequest, filesReceived y complete en los registros históricos de MongoDB';
    
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando la actualización de exhortos históricos con validación de estado...');

        // Registros viejos que NO tienen 'filesRequest'
        $query = RegistrarExhortoModel::whereNull('filesRequest');
        
        $total = $query->count();

        if ($total === 0) {
            $this->info('No hay registros históricos pendientes por actualizar.');
            return 0;
        }

        $this->info("Se encontraron {$total} registros para actualizar.");
        
        $bar = $this->output->createProgressBar($total);
        $bar->start();

        while (true) {
            $exhortos = RegistrarExhortoModel::whereNull('filesRequest')->limit(500)->get();

            if ($exhortos->isEmpty()) {
                break;
            }

            foreach ($exhortos as $exhorto) {
                
                $requestData = $exhorto->request ?? [];
                $archivosEnRequest = $requestData['archivos'] ?? [];
                $totalArchivosRequest = is_array($archivosEnRequest) ? count($archivosEnRequest) : 0;

                $exhorto->filesRequest = $totalArchivosRequest;

                // Si es 'complete', se asume que se recibieron todos los archivos solicitados
                if ($exhorto->complete === true) {
                    $exhorto->filesReceived = $totalArchivosRequest; 
                } 
                // Se cuentan los archivos recibidos para validar si el exhorto está completo o no
                else {
                    $totalArchivosRecibidos = $exhorto->archivos ? $exhorto->archivos->count() : 0;
                    $exhorto->filesReceived = $totalArchivosRecibidos;
                    $exhorto->complete = ($totalArchivosRequest === $totalArchivosRecibidos);
                }

                $exhorto->save();
                $bar->advance();
            }
        }

        $bar->finish();
        $this->newLine(2);
        $this->info('¡Actualización completada con éxito!');

        return 0;
    }
}
