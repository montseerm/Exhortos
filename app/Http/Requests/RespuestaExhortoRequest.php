<?php

namespace App\Http\Requests;

use App\Interfaces\IMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RespuestaExhortoRequest extends FormRequest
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
            'exhortoId' => 'required|string',
            'respuestaOrigenId' => 'required|string',
            'municipioTurnadoId' => 'required|integer',
            'areaTurnadoId' => 'nullable|string',
            'areaTurnadoNombre' => 'required|string',
            'numeroExhorto' => 'nullable|string',
            'tipoDiligenciado' => 'required|integer|in:0,1,2',
            'observaciones' => 'nullable|string|max:500',
            'archivos' => 'required|array',
            'archivos.*.nombreArchivo' => 'required|string',
            'archivos.*.hashSha1' => 'nullable|string|size:40',
            'archivos.*.hashSha256' => 'nullable|string|size:64',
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
        Log::warning('Api Exhortos: Error en la validación de los datos.', [
            'errors'       => $validator->errors()->all(),
            'request_data' => $this->all(),
            'request_file' => $this->hasFile('archivo') ? [
                'original_name' => $this->file('archivo')->getClientOriginalName(),
                'mime_type'     => $this->file('archivo')->getMimeType(),
                'size_kb'       => round($this->file('archivo')->getSize() / 1024, 2),
                'extension'     => $this->file('archivo')->getClientOriginalExtension(),
            ] : null,
            'ip_address'   => $this->ip(),
            'route'        => $this->method() . ' ' . $this->path(),
        ]);

        throw new HttpResponseException(
            $this->message->error('Api Exhortos: Error en la validación de los datos.', 422, $validator->errors()->all())
        );
    }
}
