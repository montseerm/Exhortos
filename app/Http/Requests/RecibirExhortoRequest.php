<?php

namespace App\Http\Requests;

use App\Interfaces\IMessage;

use App\Models\User;

use App\Rules\MateriaClaveRule;
use App\Rules\ExhortoOrigenIdRule;
use App\Rules\EntidadProcedenciaIdRule;

use Illuminate\Http\Request;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RecibirExhortoRequest extends FormRequest
{
    private IMessage $iMessage;
    private User $user;

    public function __construct(IMessage $iMessage, Request $request)
    {
        $this->iMessage = $iMessage;
        $this->user = User::where('token', $request->header('X-API-Key'))->first();
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(Request $request): bool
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
            'exhortoOrigenId' => ['required', 'string', 'max:200', new ExhortoOrigenIdRule($this->user)],
            'municipioDestinoId' => 'required|integer|min:0|max:9999',
            'materiaClave' => ['required', 'string', new MateriaClaveRule],
            'estadoOrigenId' => ['required', 'integer', new EntidadProcedenciaIdRule],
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
            'partes.*.tipoParte' => 'required|integer|in:1,2',
            'partes.*.tipoParteNombre' => 'nullable|string',
            'fojas' => 'required|integer|min:0|max:99999',
            'diasResponder' => 'required|integer|min:0|max:99999',
            'tipoDiligenciacionNombre' => 'nullable|string',
            'fechaOrigen' => 'nullable|date_format:Y-m-d H:i:s',
            'observaciones' => 'nullable|string|max:500',
            'archivos' => 'required|array',
            'archivos.*.nombreArchivo' => 'required|string|max:90',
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
