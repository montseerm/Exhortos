<?php

namespace App\Http\Requests;

use App\Interfaces\IMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ArchivoPromocionRequest extends FormRequest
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
            'folioSeguimiento' => 'required|string',
            'folioOrigenPromocion' => 'required|string',
            'archivo' => 'required|mimes:pdf|max:102400' // 100MB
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
            'request_data' => $this->except(['archivo']),
            'request_file' => $this->hasFile('archivo') ? [
                'original_name' => $this->file('archivo')->getClientOriginalName(),
                'mime_type'     => $this->file('archivo')->getMimeType(),
                'size_kb'       => round($this->file('archivo')->getSize() / 1024, 2),
                'extension'     => $this->file('archivo')->getClientOriginalExtension(),
            ] : null,
            'ip_address'   => $this->ip(),
            'hostname'     => gethostname(),
            'route'        => $this->method() . ' ' . $this->path(),
        ]);

        throw new HttpResponseException(
            $this->message->error('Api Exhortos: Error en la validación de los datos.', 422, $validator->errors()->all())
        );
    }
}
