<?php

namespace App\Http\Requests;

use App\Interfaces\IMessage;

use App\Rules\ActualizacionOrigeniIdRule;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ActualizarExhortoRequest extends FormRequest
{
    private IMessage $iMessage;

    public function __construct(IMessage $iMessage)
    {
        $this->iMessage = $iMessage;
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // TODO: Change this to Spatie Permission
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'exhortoId' => 'required|string',
            'actualizacionOrigenId' => ['required', 'string', 'max:240', new ActualizacionOrigeniIdRule],
            'tipoActualizacion' => 'required|string|max:90',
            'fechaHora' => 'required|date',
            'descripcion' => 'required|string|max:240',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param \Illuminate\Contracts\Validation\Validator $validator
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     * 
     * @return void
     */
    protected function failedValidation(Validator $validator)
    {
        $this->iMessage->messageFalse(
            'Error de validación en los datos enviados',
            400,
            $validator->errors()->all()
        );

        throw new HttpResponseException($this->iMessage->response());
    }
}
