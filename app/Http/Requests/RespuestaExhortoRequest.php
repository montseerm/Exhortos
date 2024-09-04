<?php

namespace App\Http\Requests;

use App\Interfaces\IMessage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RespuestaExhortoRequest extends FormRequest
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
        //TODO: Cambiar a Spatie/Policies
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
            'respuestaOrigenId' => 'required|string',
            'municipioTurnadoId' => 'required|integer',
            'areaTurnadoId' => 'nullable|string',
            'areaTurnadoNombre' => 'required|string',
            'numeroExhorto' => 'nullable|string',
            'tipoDiligenciado' => 'required|integer|in:0,1,2',
            'observaciones' => 'nullable|string',
            'archivos' => 'required|array',
            'archivos.*.nombreArchivo' => 'required|string',
            'archivos.*.hashSha1' => 'string|size:40',
            'archivos.*.hashSha256' => 'string|size:64',
            'archivos.*.tipoDocumento' => 'required|integer|in:1,2,3',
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
