<?php

namespace App\Http\Requests;

use App\Interfaces\IMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PromocionExhortoRequest extends FormRequest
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
            'folioSeguimiento' => 'required|string|max:200',
            'folioOrigenPromocion' => 'required|string|max:200',
            'promoventes' => 'required|array',
            'promoventes.*.nombre' => 'required|string|max:240',
            'promoventes.*.apellidoPaterno' => 'nullable|string|max:200',
            'promoventes.*.apellidoMaterno' => 'nullable|string|max:200',
            'promoventes.*.genero' => 'nullable|string',
            'promoventes.*.esPersonaMoral' => 'required|boolean',
            'promoventes.*.tipoParte' => 'required|integer|in:0,1,2',
            'promoventes.*.tipoParteNombre' => 'nullable|string',
            'fojas' => 'required|integer|min:0|max:99999',
            'fechaOrigen' => 'nullable|date',
            'observaciones' => 'nullable|string|max:500',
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
