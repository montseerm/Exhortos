<?php

namespace App\Http\Requests;


use App\Rules\ActualizacionOrigeniIdRule;

use App\Models\User;
use App\Models\ExhortoNacionalModel as ExhortoModel;

use App\Exceptions\customException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;

class ActualizarExhortoRequest extends FormRequest
{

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
     * @throws \App\Exceptions\customException
     */
    protected function failedAuthorization()
    {
        throw new customException(__('exceptions.exhorto403'), 403);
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
        throw new customException(__('exceptions.exhorto400'), 400, $validator->errors()->all());
    }
}
