<?php

namespace App\Rules;

use Closure;
use App\Models\User;
use App\Models\ExhortoNacionalModel;
use Illuminate\Contracts\Validation\ValidationRule;

class PromocionFolioSeguimientoRule implements ValidationRule
{
    private User $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $exist = ExhortoNacionalModel::where('ID', $value)
            ->where('SYS_INS_USER', $this->user->id)
            ->first();

        if (!$exist) {
            $fail("No existe un exhorto previamente registrado con el folio de seguimiento: $value");
        }
    }
}
