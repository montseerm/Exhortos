@php
    $items = collect($promociones ?? []);
    $respuestasExhorto = collect($respuestas ?? $exhorto->respuestas ?? [])->map(function ($resp) {
        $reqResp = is_array($resp->request ?? null) ? $resp->request : (array) ($resp->request ?? []);
        $resResp = is_array($resp->response ?? null) ? $resp->response : (array) ($resp->response ?? []);

        return [
            'id' => (string) ($resp->id ?? $resp->_id ?? ''),
            'exhortoId' => $reqResp['exhortoId'] ?? '—',
            'respuestaOrigenId' => $reqResp['respuestaOrigenId'] ?? '—',
            'fecha' => !empty($resp->created_at) ? \Illuminate\Support\Carbon::parse($resp->created_at)->format('d/m/Y H:i') : '—',
            'request' => $reqResp,
            'response' => $resResp,
            'responseData' => is_array($resResp['data'] ?? null) ? $resResp['data'] : [],
            'responseError' => is_array($resResp['errors'] ?? null) ? $resResp['errors'] : (is_array($resResp['error'] ?? null) ? $resResp['error'] : []),
        ];
    })->values()->all();
@endphp

<div class="overflow-x-auto">
    @if(!empty($title))
        <div class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600 pb-1 mb-3">
            {{ $title }}
        </div>
    @endif

    @if($items->isEmpty())
        <p class="text-gray-500 text-sm text-center py-4">No hay promociones registradas para este exhorto.</p>
    @else
        <table class="min-w-full divide-y divide-gray-200 text-sm text-left text-gray-700">
            <thead class="bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                <tr>
                    <th class="py-3 px-6">ID</th>
                    <th class="py-3 px-6">Folio Seguimiento</th>
                    <th class="py-3 px-6">Folio Origen Promoción</th>
                    <th class="py-3 px-6">Fecha</th>
                    <th class="py-3 px-6">Estatus</th>
                    <th class="py-3 px-6 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @foreach($items as $promocion)
                    @php
                        $req = is_array($promocion->request ?? null) ? $promocion->request : (array) ($promocion->request ?? []);
                        $res = is_array($promocion->response ?? null) ? $promocion->response : (array) ($promocion->response ?? []);
                        $archivosPromo = collect($promocion->archivos ?? [])->map(function ($arch) {
                            $aReq = is_array($arch->request ?? null) ? $arch->request : (array) ($arch->request ?? []);
                            $aRes = is_array($arch->response ?? null) ? $arch->response : (array) ($arch->response ?? []);
                            $aData = is_array($aRes['data'] ?? null) ? $aRes['data'] : [];

                            return [
                                'id' => (string) ($arch->id ?? $arch->_id ?? ''),
                                'name' => $aReq['name'] ?? ($aData['archivo']['nombreArchivo'] ?? '—'),
                                'size' => $aReq['size'] ?? ($aData['archivo']['tamaño'] ?? $aData['archivo']['size'] ?? '—'),
                                'fecha' => !empty($arch->created_at) ? \Illuminate\Support\Carbon::parse($arch->created_at)->format('d/m/Y H:i') : ($aData['acuse']['fechaHoraRecepcion'] ?? '—'),
                                'folioSeguimiento' => $aData['acuse']['folioSeguimiento'] ?? '—',
                                'request' => $aReq,
                                'response' => $aRes,
                                'responseArchivo' => is_array($aData['archivo'] ?? null) ? $aData['archivo'] : [],
                                'responseAcuse' => is_array($aData['acuse'] ?? null) ? $aData['acuse'] : [],
                                'responseError' => is_array($aRes['errors'] ?? null) ? $aRes['errors'] : (is_array($aRes['error'] ?? null) ? $aRes['error'] : []),
                            ];
                        })->values()->all();

                        $promoPayload = [
                            'id' => (string) ($promocion->id ?? $promocion->_id ?? ''),
                            'request' => collect($req)->except(['promoventes', 'archivos'])->all(),
                            'response' => $res,
                            'responseData' => is_array($res['data'] ?? null) ? $res['data'] : [],
                            'responseError' => is_array($res['errors'] ?? null) ? $res['errors'] : (is_array($res['error'] ?? null) ? $res['error'] : []),
                            'archivos' => !empty($archivosPromo) ? $archivosPromo : (is_array($req['archivos'] ?? null) ? $req['archivos'] : []),
                            'respuestas' => $respuestasExhorto,
                        ];
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">{{ $promocion->id ?? $promocion->_id ?? '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ is_scalar($req['folioSeguimiento'] ?? null) && ($req['folioSeguimiento'] ?? '') !== '' ? $req['folioSeguimiento'] : '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ is_scalar($req['folioOrigenPromocion'] ?? null) && ($req['folioOrigenPromocion'] ?? '') !== '' ? $req['folioOrigenPromocion'] : '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ !empty($promocion->created_at) ? \Illuminate\Support\Carbon::parse($promocion->created_at)->format('d/m/Y H:i') : '—' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if(array_key_exists('success', $res))
                                <span class="px-2.5 py-0.5 rounded text-xs font-medium {{ $res['success'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $res['success'] ? 'Éxito' : 'Error' }}
                                </span>
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <button type="button" @click='$dispatch("open-promo-modal", @json($promoPayload))'
                                class="w-14 h-8 p-3 text-white transition bg-teal-700 rounded-full shadow hover:bg-teal-600 focus:outline-none inline-flex items-center justify-center"
                                title="Visualizar promoción">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10 3c-5 0-9 5-9 7s4 7 9 7 9-5 9-7-4-7-9-7zm0 12c-2.5 0-4.5-3-4.5-5s2-5 4.5-5 4.5 3 4.5 5-2 5-4.5 5zm0-8a2 2 0 100 4 2 2 0 000-4z" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
