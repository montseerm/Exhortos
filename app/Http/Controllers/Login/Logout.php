<?php

namespace App\Http\Controllers\Login;

use App\Models\User;
use App\Interfaces\IMessage;

class Logout
{
    private $IMessage;

    public function __construct(IMessage $IMessage)
    {
        $this->IMessage = $IMessage;
    }

    public function logout(User $user)
    {
        $user->tokens()->delete();

        $this->IMessage->setSuccess(true);
        $this->IMessage->setMessage('Sesión cerrada correctamente.');
        $this->IMessage->setCode(200);

        return $this->IMessage->response();
    }
}
