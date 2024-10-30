<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Interfaces\IMessage;
use App\Models\EstadoModel;
use App\Models\RegistrarExhortoModel;
use App\Http\Controllers\Tools\Mongo;
use Symfony\Component\HttpFoundation\Response;

class PreviousExhorto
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
        $estado = EstadoModel::where('tokens.identity', $request->header('X-API-Key'))->first();

        $previusExhorto = RegistrarExhortoModel::where('from', Mongo::objectId($estado->id))
            ->where('request.exhortoOrigenId', $request->exhortoOrigenId)
            ->where('response.success', true)
            ->exists();

        if ($previusExhorto) {
            return $this->message->error('No autorizado', 401, ["Ya existe un exhorto con el mismo exhortoOrigenId: {$request->exhortoOrigenId}"]);
        }

        return $next($request);
    }
}
