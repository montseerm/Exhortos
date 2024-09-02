<?php

namespace App\Rules;

use Closure;

use App\Models\ExhortoNacionalModel as ExhortoModel;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\DataAwareRule;

class ActualizacionOrigeniIdRule implements DataAwareRule, ValidationRule
{
    /**
     * All of the data under validation.
     *
     * @var array<string, mixed>
     */
    protected $data = [];

    /**
     * Set the data under validation.
     *
     * @param  array<string, mixed>  $data
     */
    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $exhortoId = $this->data['exhortoId'];
        $actualizacionOrigenId = $this->data['actualizacionOrigenId'];

        $exist = ExhortoModel::where('id', $actualizacionOrigenId)
            ->where('exhorto_origen_id', $exhortoId)
            ->first();

        if (!$exist) {
            $fail("No existe un exhorto con el id origen: $actualizacionOrigenId");
        }
    }
}
