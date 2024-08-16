<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use App\Interfaces\IMessage;

class MessageController extends Controller implements IMessage
{
    private bool $success;
    private string $message;
    private array $errors;
    private array $data;
    private int $code;

    public function __construct()
    {
        $this->success = false;
        $this->message = '';
        $this->errors = [];
        $this->data = [];
        $this->code = 500;
    }

    public function setSuccess(bool $success)
    {
        $this->success = $success;
    }

    public function setMessage(string $message)
    {
        $this->message = $message;
    }

    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    public function setData(array $data)
    {
        $this->data = $data;
    }

    public function setCode(int $code)
    {
        $this->code = $code;
    }

    public function response()
    {
        return response()->json([
            'success' => $this->success,
            'message' => $this->message,
            'errors' => $this->errors,
            'data' => $this->data
        ], $this->code);
    }
}
