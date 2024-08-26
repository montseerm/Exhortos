<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Models\EntidadFederativaModel;
use App\Http\Controllers\Tools\NumberFormatter;

class EntidadProcedenciaIdRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = NumberFormatter::numberToText($value);
        $exist = EntidadFederativaModel::where('ID', $value)->first();

        if (!$exist) {
            $fail('El :attribute debe ser una entidad federativa válida');
        }
    }
}
