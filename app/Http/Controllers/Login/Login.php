<?php

namespace App\Http\Controllers\Login;

use App\Models\User;
use App\Interfaces\IMessage;
use Illuminate\Support\Facades\Hash;

class Login
{
    private $IMessage;

    public function __construct(IMessage $IMessage)
    {
        $this->IMessage = $IMessage;
    }

    public function login(string $email, string $password)
    {
        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            $this->IMessage->setSuccess(false);
            $this->IMessage->setMessage('Las credenciales no coinciden con nuestros registros.');
            $this->IMessage->setCode(401);

            return $this->IMessage->response();
        }

        $this->IMessage->setSuccess(true);
        $this->IMessage->setMessage('Login exitoso.');
        $this->IMessage->setCode(200);
        $this->IMessage->setData([
            'user' => $user,
            'token' => $user->createToken("API TOKEN")->plainTextToken
        ]);

        return $this->IMessage->response();
    }
}
