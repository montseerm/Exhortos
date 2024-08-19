<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Http\Controllers\Login\Login;
use App\Http\Controllers\Login\Logout;
use App\Http\Controllers\Tools\MessageController;

class LoginController extends Controller
{
    protected $loginService;
    protected $logoutService;

    public function __construct(Login $loginService, Logout $logoutService)
    {
        $this->loginService = $loginService;
        $this->logoutService = $logoutService;
    }

    public function login(LoginRequest $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        return $this->loginService->login($email, $password);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        return $this->logoutService->logout($user);
    }

    public function messageNeedLogin()
    {
        $message = new MessageController();
        $message->setSuccess(false);
        $message->setMessage('Es necesario iniciar sesión.');
        $message->setCode(401);

        return $message->response();
    }
}
