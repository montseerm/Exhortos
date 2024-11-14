<?php

namespace App\Exceptions;

use Exception;
use App\Models\FailureModel;
use App\Http\Controllers\Tools\Message;

class RecordNotFoundException extends Exception
{
    protected $statusCode;
    protected $errorMessage;
    protected $errorData;

    public function __construct(string $message, array $errorData = [], int $statusCode = 404)
    {
        parent::__construct($message);
        $this->statusCode = $statusCode;
        $this->errorMessage = $message;
        $this->errorData = $errorData;
    }

    public function report()
    {
        FailureModel::create([
            'level' => 'warning',
            'code' => $this->getCode(),
            'message' => $this->getMessage(),
            'data' => $this->errorData,
        ]);
    }

    public function render()
    {
        return Message::error($this->errorMessage, $this->statusCode, $this->errorData);
    }
}
