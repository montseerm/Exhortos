<?php

namespace App\Http\Requests;

use App\Interfaces\IMessage;
use App\Rules\PreviousExhorto;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegistrarExhortoRequest extends FormRequest
{
    private IMessage $message;

    public function __construct(IMessage $iMessage)
    {
        $this->message = $iMessage;
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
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
            'exhortoOrigenId' => ['required', 'string', 'max:200', new PreviousExhorto()],
            'municipioDestinoId' => 'required|integer|min:0|max:9999',
            'materiaClave' => 'required|string',
            'estadoOrigenId' => 'required|integer',
            'municipioOrigenId' => 'required|integer|min:0|max:9999',
            'juzgadoOrigenId' => 'nullable|string',
            'juzgadoOrigenNombre' => 'required|string|max:200',
            'numeroExpedienteOrigen' => 'required|string|max:20',
            'numeroOficioOrigen' => 'nullable|string|max:200',
            'tipoJuicioAsuntoDelitos' => 'required|string|max:200',
            'juezExhortante' => 'nullable|string|max:200',
            'partes' => 'nullable|array',
            'partes.*.nombre' => 'required|string|max:240',
            'partes.*.apellidoPaterno' => 'nullable|string|max:200',
            'partes.*.apellidoMaterno' => 'nullable|string|max:200',
            'partes.*.genero' => 'nullable|string',
            'partes.*.esPersonaMoral' => 'required|boolean',
            'partes.*.tipoParte' => 'required|integer|in:0,1,2',
            'partes.*.tipoParteNombre' => 'nullable|string',
            'partes.*.correoElectronico' => 'nullable|string|max:200',
            'partes.*.telefono' => 'nullable|string|max:20',
            'fojas' => 'required|integer|min:0|max:99999',
            'diasResponder' => 'required|integer|min:0|max:99999',
            'tipoDiligenciacionNombre' => 'nullable|string',
            'tipoDiligenciaId' => 'required|string',
            'fechaOrigen' => 'nullable|date_format:Y-m-d H:i:s',
            'observaciones' => 'nullable|string|max:500',
            'archivos' => 'required|array',
            'archivos.*.nombreArchivo' => 'required|string|max:90',
            'archivos.*.hashSha1' => 'string|size:40',
            'archivos.*.hashSha256' => 'string|size:64',
            'archivos.*.tipoDocumento' => 'required|integer|in:1,2,3',
            'promoventes' => 'required|array',
            'promoventes.*.nombre' => 'required|string|max:240',
            'promoventes.*.apellidoPaterno' => 'nullable|string|max:200',
            'promoventes.*.apellidoMaterno' => 'nullable|string|max:200',
            'promoventes.*.genero' => 'nullable|string',
            'promoventes.*.esPersonaMoral' => 'required|boolean',
            'promoventes.*.tipoParte' => 'required|integer|in:0,1,2',
            'promoventes.*.tipoParteNombre' => 'nullable|string',
            'promoventes.*.correoElectronico' => 'nullable|string|max:200',
            'promoventes.*.telefono' => 'nullable|string|max:20',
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
        Log::channel('stdout')->warning('Error en la validación de los datos.', [
            'errors'       => $validator->errors()->all(),
            'request_data' => $this->all(),
            'ip_address'   => $this->ip(),
            'hostname'     => gethostname(),
            'route'        => $this->method() . ' ' . $this->path(),
        ]);

        throw new HttpResponseException(
            $this->message->error('Api Exhortos: Error en la validación de los datos.', 422, $validator->errors()->all())
        );
    }
}
