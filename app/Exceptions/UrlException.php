<?php

namespace App\Exceptions;

use Exception;
use App\Models\FailureModel;
use App\Http\Controllers\Tools\Message;

class UrlException extends Exception
{
    protected $data;

    public function __construct(string $message, $data = [])
    {
        parent::__construct($message);

        $this->data = $data;
    }

    public function report()
    {
        FailureModel::create([
            'level' => 'error',
            'code' => $this->getCode(),
            'message' => $this->getMessage(),
            'data' => $this->data,
        ]);
    }

    public function render()
    {
        return Message::error('Error de URL', 500, [
            'message' => $this->getMessage(),
        ]);
    }
}
