<?php

namespace App\Http\Requests;

use App\Interfaces\IMessage;

use App\Rules\ActualizacionOrigeniIdRule;

use App\Models\User;
use App\Models\ExhortoNacionalModel as ExhortoModel;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Auth\Access\AuthorizationException;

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
        $user = User::where('token', $this->header('X-API-Key'))->first();
        $exhorto = ExhortoModel::where('id', $this->input('actualizacionOrigenId'))
            ->where('exhorto_origen_id', $this->input('exhortoId'))
            ->first();

        return $user->can('update', $exhorto);
    }

    /**
     * Handle a failed authorization attempt.
     *
     * Sends a JSON response with a 403 status code and a custom error message
     * when the user is not authorized to update the record.
     * 
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     */
    protected function failedAuthorization()
    {
        $this->iMessage->messageFalse(
            'Error de autorización',
            403,
            ['No tienes permisos para actualizar este exhorto.']
        );

        throw new HttpResponseException($this->iMessage->response());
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
