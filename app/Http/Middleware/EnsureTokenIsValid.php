<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Interfaces\IMessage;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EnsureTokenIsValid
{

    /**
     * EnsureTokenIsValid Middleware.
     *
     * This middleware is responsible for ensuring that the token is valid.
     * It uses the IMessage interface to handle messages.
     */
    protected IMessage $IMessage;

    /**
     * EnsureTokenIsValid constructor.
     *
     * @param IMessage $IMessage The IMessage instance.
     */
    public function __construct(IMessage $IMessage)
    {
        $this->IMessage = $IMessage;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!User::where('token', $request->header('X-API-Key'))->first()) {
            $this->IMessage->setSuccess(false);
            $this->IMessage->setMessage('Unauthorized');
            $this->IMessage->setCode(401);
            $this->IMessage->setErrors(['Invalid token.']);

            return $this->IMessage->response();
        }

        return $next($request);
    }
}
