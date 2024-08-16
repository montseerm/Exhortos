<?php

namespace App\Interfaces;

interface IMessage
{
    public function setSuccess(bool $success);
    public function setMessage(string $message);
    public function setErrors(array $errors);
    public function setData(array $data);
    public function setCode(int $code);
    public function response();
}
