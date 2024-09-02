<?php

namespace App\Rules;

use Closure;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Models\ExhortoNacionalModel;
use Illuminate\Http\Request;

class ExhortoOrigenIdRule implements ValidationRule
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
        $exist = ExhortoNacionalModel::where('EXHORTO_ORIGEN_ID', $value)
            ->where('SYS_INS_USER', $this->user->id)
            ->first();

        if ($exist) {
            $fail("Ya existe un exhorto previamente registrado con el id origen: $value");
        }
    }
}
