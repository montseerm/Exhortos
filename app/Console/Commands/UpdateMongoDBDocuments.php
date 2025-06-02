<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RegistrarExhortoModel;

class UpdateMongoDBDocuments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-mongo-documents';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Agrega el campo "complete" a los documentos de la colección "registrar_exhorto"';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando la actualización de documentos de MongoDB: registrar_exhorto');

        try {
            $count1 = RegistrarExhortoModel::where('response.success', true)
                ->whereDate('created_at', '<=', '2025-05-07')
                ->update(['complete' => true]);

            $this->info("Actualizados {$count1} documentos con complete = true (created_at <= 2025-05-07).");

            $count2 = RegistrarExhortoModel::where('response.success', false)
                ->update(['complete' => false]);

            $this->info("Actualizados {$count2} documentos con complete = false (response.success = false).");

            $this->info('Documentos actualizados: Antes de la validación de archivos enviados y recibidos.');

            $exhortosAfterValidation = RegistrarExhortoModel::select('id', 'request.archivos', 'created_at')
                ->where('response.success', true)
                ->whereDate('created_at', '>', '2025-05-07')
                ->with('archivos:id,registrar_exhorto_model_id')->get();

            $count3 = 0;

            foreach ($exhortosAfterValidation as $exhorto) {
                $totalArchivosRequest = count($exhorto->request['archivos'] ?? []);
                $totalArchivosRecibidos = $exhorto->archivos->count();

                $exhorto->complete = ($totalArchivosRequest === $totalArchivosRecibidos);

                $exhorto->save();

                $count3++;
            }

            $this->info("Actualizados {$count3} documentos después de la validación de archivos.");
            $this->info('Actualización completada exitosamente.');

            $this->info('Total de documentos actualizados: ' . ($count1 + $count2 + $count3));
        } catch (\Exception $e) {
            $this->error('Ocurrió un error durante la actualización: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
