<?php

namespace App\Http\Controllers\Tools;

use App\Interfaces\IMessage;

class Message implements IMessage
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

    private function setSuccess(bool $success)
    {
        $this->success = $success;
    }

    private function setMessage(string $message)
    {
        $this->message = $message;
    }

    private function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function setData(array $data)
    {
        $this->data = $data;
    }

    private function setCode(int $code)
    {
        $this->code = $code;
    }

    public function messageTrue($message, $data = [])
    {
        $this->setSuccess(true);
        $this->setMessage($message);
        $this->setCode(200);
        $this->setData($data);
    }

    public function messageFalse($message, $code = 500, $errors = [])
    {
        $this->setSuccess(false);
        $this->setMessage($message);
        $this->setCode($code);
        $this->setErrors($errors);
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
