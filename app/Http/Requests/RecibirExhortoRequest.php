<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Interfaces\IMessage;

class RecibirExhortoRequest extends FormRequest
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
            'exhortoOrigenId' => 'required|uuid',
            'municipioDestinoId' => 'required|integer',
            'materiaClave' => 'required|string',
            'estadoOrigenId' => 'required|integer',
            'municipioOrigenId' => 'required|integer',
            'juzgadoOrigenId' => 'nullable|string',
            'juzgadoOrigenNombre' => 'required|string',
            'numeroExpedienteOrigen' => 'required|string',
            'numeroOficioOrigen' => 'nullable|string',
            'tipoJuicioAsuntoDelitos' => 'required|string',
            'juezExhortante' => 'nullable|string',
            'partes' => 'nullable|array',
            'partes.*.nombre' => 'required|string',
            'partes.*.apellidoPaterno' => 'nullable|string',
            'partes.*.apellidoMaterno' => 'nullable|string',
            'partes.*.genero' => 'nullable|string',
            'partes.*.esPersonaMoral' => 'required|boolean',
            'partes.*.tipoParte' => 'required|integer',
            'partes.*.tipoParteNombre' => 'nullable|string',
            'fojas' => 'required|integer',
            'diasResponder' => 'required|integer',
            'tipoDiligenciacionNombre' => 'nullable|string',
            'fechaOrigen' => 'nullable|date',
            'observaciones' => 'nullable|string',
            'archivos' => 'required|array',
            'archivos.*.nombreArchivo' => 'required|string',
            'archivos.*.hashSha1' => 'required|string|size:40',
            'archivos.*.hashSha256' => 'required|string|size:64',
            'archivos.*.tipoDocumento' => 'required|integer',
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
        $this->iMessage->setSuccess(false);
        $this->iMessage->setMessage('Error de validación en los datos enviados');
        $this->iMessage->setCode(400);
        $this->iMessage->setErrors($validator->errors()->all());


        throw new HttpResponseException($this->iMessage->response());
    }
}
