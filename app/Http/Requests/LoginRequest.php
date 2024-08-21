<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Interfaces\IMessage;

class LoginRequest extends FormRequest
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
            'email' => 'required',
            'password' => 'required',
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
        $this->iMessage->setMessage('Revise los campos del formulario');
        $this->iMessage->setCode(400);
        $this->iMessage->setErrors($validator->errors()->all());

        throw new HttpResponseException($this->iMessage->response());
    }
}
