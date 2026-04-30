<?php

namespace App\Http\Controllers\Tools;

use App\Models\ServiceModel;
use App\Models\RegistrarExhortoModel;
use App\Models\RegistrarArchivoModel;
use App\Exceptions\RecordNotFoundException;

class Evaluate
{
    /**
     * Obtiene el servicio relacionado con la materia especificada.
     *
     * @param mixed $materia La clave de la materia a buscar en el campo 'materias'.
     * 
     * @return \Illuminate\Database\Eloquent\Model El primer servicio que coincide.
     * 
     * @throws RecordNotFoundException Si no se encuentra un servicio para la materia.
     */
    public static function serviceByMateria($materia)
    {
        return ServiceModel::where('materias', 'elemMatch', ['clave' => $materia])->firstOr(function () use ($materia) {
            throw new RecordNotFoundException(
                'No se encontró un servicio para la materia.',
                [
                    'materia' => $materia
                ]
            );
        });
    }

    /**
     * Obtiene el primer exhorto donde el remitente (from) coincida con la identidad,
     * el ID de exhorto de origen especificado y donde la respuesta haya sido exitosa.
     * 
     * Se utiliza para buscar el exhorto previamente enviado por una identidad.
     *
     * @param mixed $identify El objeto que contiene la identidad del solicitante.
     * @param mixed $exhortoOrigenId El ID del exhorto de origen a buscar.
     * 
     * @return \Illuminate\Database\Eloquent\Model El primer exhorto que coincide.
     * 
     * @throws RecordNotFoundException Si no se encuentra un registro para el exhorto.
     */
    public static function exhortoFromIdentify($identify, $exhortoOrigenId)
    {
        return RegistrarExhortoModel::where('from', $identify->id)
            ->where('request.exhortoOrigenId', $exhortoOrigenId)
            ->where('response.success', true)
            ->firstOr(function () use ($identify, $exhortoOrigenId) {
                throw new RecordNotFoundException(
                    'No se encontró un registro previo para el Exhorto.',
                    [
                        'identidad' => $identify->name,
                        'exhortoOrigenId' => $exhortoOrigenId
                    ]
                );
            });
    }

    /**
     * Obtiene el primer exhorto donde el destinatario (to) coincida con la identidad,
     * el ID de exhorto de origen especificado y donde la respuesta haya sido exitosa.
     * 
     * Se utiliza para buscar el exhorto previamente enviado hacia una identidad.
     *
     * @param mixed $identify El objeto que contiene la identidad del destinatario.
     * @param mixed $exhortoOrigenId El ID del exhorto de origen a buscar.
     * 
     * @return \Illuminate\Database\Eloquent\Model El primer exhorto que coincide.
     * 
     * @throws RecordNotFoundException Si no se encuentra un registro para el exhorto.
     */
    public static function exhortoToIdentify($identify, $exhortoOrigenId)
    {
        return RegistrarExhortoModel::where('to', $identify->id)
            ->where('request.exhortoOrigenId', $exhortoOrigenId)
            ->where('response.success', true)
            ->firstOr(function () use ($identify, $exhortoOrigenId) {
                throw new RecordNotFoundException(
                    'No se encontró un registro previo para el Exhorto.',
                    [
                        'identidad' => $identify->name,
                        'exhortoOrigenId' => $exhortoOrigenId
                    ]
                );
            });
    }

    /**
     * Obtiene el primer exhorto relacionado con un folio de seguimiento y una identidad de remitente,
     * donde la respuesta haya sido exitosa.
     * 
     * Se utiliza para buscar el exhorto que envió un estado o servicio,
     * mediante el folio de seguimiento que respondió el destinatario.
     *
     * @param mixed $identify El objeto que contiene la identidad del remitente.
     * @param string $folioSeguimiento El folio de seguimiento a buscar en el archivo.
     * 
     * @return \Illuminate\Database\Eloquent\Model El exhorto relacionado con el folio de seguimiento.
     * 
     * @throws RecordNotFoundException Si no se encuentra un registro para el folio de seguimiento.
     */
    public static function exhortoByFolioSeguimiento($identify, $folioSeguimiento)
    {
        $registroArchivo = RegistrarArchivoModel::where('response.data.acuse.folioSeguimiento', $folioSeguimiento)
            ->where('response.success', true)
            ->whereHas('registro_exhorto', function ($query) use ($identify) {
                $query->where('from', $identify->id);
            })
            ->firstOr(function () use ($folioSeguimiento, $identify) {
                throw new RecordNotFoundException(
                    'No se encontró un registro previo para el folio de seguimiento.',
                    [
                        'identidad' => $identify->name,
                        'folioSeguimiento' => $folioSeguimiento,
                    ]
                );
            });

        return $registroArchivo->registro_exhorto;
    }

    /**
     * Obtiene la respuesta de un exhorto relacionada con una identidad, un ID de exhorto de origen
     * y un ID de respuesta de origen especificados, donde la respuesta haya sido exitosa.
     * 
     * Se utiliza para buscar la respuesta previa que envío un estado o servicio, donde
     * contesta el resultado de la diligencia del exhorto que recibió.
     *
     * @param mixed $identify El objeto que contiene la identidad del destinatario.
     * @param string $exhortoOrigenId El ID del exhorto de origen.
     * @param string $respuestaOrigenId El ID de la respuesta de origen a buscar.
     * 
     * @return \Illuminate\Database\Eloquent\Model La respuesta al exhorto relacionado.
     * 
     * @throws RecordNotFoundException Si no se encuentra un registro para el exhorto o la respuesta.
     */
    public static function respuestaExhortoToIdentify($identify, $exhortoOrigenId, $respuestaOrigenId)
    {
        $previousExhorto = RegistrarExhortoModel::where('to', $identify->id)
            ->where('request.exhortoOrigenId', $exhortoOrigenId)
            ->where('response.success', true)
            ->firstOr(function () use ($identify, $exhortoOrigenId) {
                throw new RecordNotFoundException(
                    'No se encontró un registro previo para la respuesta del Exhorto.',
                    [
                        'identidad' => $identify->name,
                        'exhortoOrigenId' => $exhortoOrigenId
                    ]
                );
            });

        return $previousExhorto->respuestas()
            ->where('request.respuestaOrigenId', $respuestaOrigenId)
            ->where('response.success', true)
            ->firstOr(function () use ($respuestaOrigenId) {
                throw new RecordNotFoundException(
                    'No se encontró una respuesta previa para el Exhorto.',
                    [
                        'respuesta_origen_id' => $respuestaOrigenId
                    ]
                );
            });
    }

    /**
     * Obtiene la promoción relacionada con un exhorto basado en un folio de seguimiento y un folio de origen de promoción,
     * asegurándose de que la respuesta haya sido exitosa.
     * 
     * Se utiliza para buscar la promoción previa que envió un estado o servicio hacia el destinatario,
     *
     * @param mixed $identify El objeto que contiene la identidad del destinatario.
     * @param string $folioSeguimiento El folio de seguimiento del exhorto.
     * @param string $folioOrigenPromocion El folio de origen de promoción a buscar.
     * 
     * @return \Illuminate\Database\Eloquent\Model La promoción relacionada con el exhorto.
     * 
     * @throws RecordNotFoundException Si no se encuentra una promoción previa para el exhorto.
     */
    public static function promocionExhorto($identify, $folioSeguimiento, $folioOrigenPromocion)
    {
        $previousExhorto = self::exhortoByFolioSeguimiento($identify, $folioSeguimiento);

        return $previousExhorto?->promociones()
            ->where('request.folioOrigenPromocion', $folioOrigenPromocion)
            ->where('response.success', true)
            ->firstOr(function () use ($folioOrigenPromocion) {
                throw new RecordNotFoundException(
                    'No se encontró una promoción previa para el Exhorto.',
                    [
                        'folio_origen_promocion' => $folioOrigenPromocion
                    ]
                );
            });
    }


    public static function findFolioSeguimientoByExhorto($exhorto): string|null
    {
        $archivoConAcuse = $exhorto->archivos
            ->sortByDesc('created_at')
            ->first(function ($archivo) {
                $acuse = $archivo->response['data']['acuse'] ?? null;

                return !is_null($acuse);
            });

        $folioSeguimiento = null;

        if ($archivoConAcuse) {
            $folioSeguimiento = $archivoConAcuse->response['data']['acuse']['folioSeguimiento'] ?? null;
        }

        return $folioSeguimiento;
    }
}
