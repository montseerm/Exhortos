<?php

namespace App\Interfaces;

interface IMessage
{
    public function messageTrue($message, $data = []);
    public function messageFalse($message, $code = 500, $errors = []);
    public function response();
}
