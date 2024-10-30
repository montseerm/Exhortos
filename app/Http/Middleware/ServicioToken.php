<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\ServiceModel;
use Illuminate\Http\Request;
use App\Interfaces\IMessage;
use Symfony\Component\HttpFoundation\Response;

class ServicioToken
{
    protected IMessage $message;

    public function __construct(IMessage $IMessage)
    {
        $this->message = $IMessage;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!ServiceModel::where('tokens.identity', $request->header('X-API-Key'))->first()) {
            return $this->message->error('No autorizado', 401, ['Token inválido']);
        }

        return $next($request);
    }
}
