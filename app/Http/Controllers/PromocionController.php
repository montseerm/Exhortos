<?php

namespace App\Http\Controllers;

use App\Interfaces\IMessage;
use App\Interfaces\IPromocion;
use App\Http\Requests\RecibirPromocionRequest;

class PromocionController extends Controller
{
    protected $IPromocion;
    protected $IMessage;

    public function __construct(IPromocion $IPromocion, IMessage $IMessage)
    {
        $this->IPromocion = $IPromocion;
        $this->IMessage = $IMessage;
    }

    public function save(RecibirPromocionRequest $request)
    {
        $this->IPromocion->save($request);

        $this->IMessage->messageTrue('Promoción recibida.', [
            'folioOrigenPromocion' => $request->folioOrigenPromocion,
            'fechaHora' => now()->setTimezone('America/Mexico_City')->format('Y-m-d H:i:s')
        ]);

        return $this->IMessage->response();
    }
}
