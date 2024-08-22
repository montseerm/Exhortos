<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Models\EntidadFederativaModel;

class EntidadProcedenciaIdRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $exist = EntidadFederativaModel::where('ID', $value)->first();

        if (!$exist) {
            $fail('El :attribute debe ser una entidad federativa válida');
        }
    }
}
