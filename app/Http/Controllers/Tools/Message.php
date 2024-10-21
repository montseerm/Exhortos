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

    private function response()
    {
        return response()->json([
            'success' => $this->success,
            'message' => $this->message,
            'errors' => $this->errors,
            'data' => $this->data
        ], $this->code);
    }

    public static function success($message, $data = [])
    {
        $obj = new self();
        $obj->setSuccess(true);
        $obj->setMessage($message);
        $obj->setCode(200);
        $obj->setData($data);

        return $obj->response();
    }

    public static function error($message, $code = 500, $errors = [])
    {
        $obj = new self();
        $obj->setSuccess(false);
        $obj->setMessage($message);
        $obj->setCode($code);
        $obj->setErrors($errors);

        return $obj->response();
    }
}
