<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

use Illuminate\Http\Request;
use App\Models\EstadoModel;
use App\Models\ServiceModel;
use App\Models\RegistrarExhortoModel;

class PreviousExhorto implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $request = app(Request::class);
        $identity = $request->header('X-API-Key');

        // Obtener 'from' dependiendo de si es un estado o servicio
        $from = EstadoModel::where('tokens.identity', $identity)->value('id')
            ?? ServiceModel::where('tokens.identity', $identity)->value('id');

        if (!$from) {
            $fail("No se encontró ninguna entidad con el token proporcionado");
        }

        // Verificar si el exhorto ya fue registrado
        $previusExhorto = RegistrarExhortoModel::where('from', $from)
            ->where('request.exhortoOrigenId', $request->exhortoOrigenId)
            ->where('response.success', true)
            ->exists();

        if ($previusExhorto) {
            $fail("El {$attribute} ya ha sido registrado: {$value}");
        }
    }
}
