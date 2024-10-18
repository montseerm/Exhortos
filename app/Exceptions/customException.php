<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Tools\Message;

class customException extends Exception
{
    private array $errors = [];

    public function __construct($message, $code = 500, $error = null, array $previous = null)
    {
        parent::__construct($message, $code);

        if ($error != null) {
            if (is_array($error)) {
                $this->errors = $error;
            } else {
                $this->errors[] = $error;
            }
        }

        if ($previous != null) {
            $this->errors = array_merge($previous, $this->errors);
        }
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function report()
    {
        Log::error($this->getMessage(), $this->errors);
    }

    public function render()
    {
        $message = new Message();
        $message->messageFalse($this->getMessage(), $this->getCode(), $this->getErrors());

        return $message->response();
    }
}
