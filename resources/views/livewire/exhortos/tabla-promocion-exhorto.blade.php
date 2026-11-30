@php
    $items = collect($promociones ?? []);
@endphp

<div class="overflow-x-auto">
    @if(!empty($title))
        <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-3">
            {{ $title }}
        </h3>
    @endif

    @if($items->isEmpty())
        <p class="text-gray-500 text-center py-4">No hay promociones registradas para este exhorto.</p>
    @else
        <table class="min-w-full divide-y divide-gray-200 text-sm text-left text-gray-700">
            <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-6 py-3">ID</th>
                    <th class="px-6 py-3">Folio Seguimiento</th>
                    <th class="px-6 py-3">Folio Origen Promoción</th>
                    <th class="px-6 py-3">Fecha</th>
                    <th class="px-6 py-3">Estatus</th>
                    <th class="px-6 py-3 text-center">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @foreach($items as $promocion)
                    @php
                        $req = is_array($promocion->request ?? null) ? $promocion->request : [];
                        $res = is_array($promocion->response ?? null) ? $promocion->response : [];
                        $fecha = $promocion->created_at ?? null;
                        $folioSeguimiento = $req['folioSeguimiento'] ?? '—';
                        $folioOrigenPromocion = $req['folioOrigenPromocion'] ?? '—';

                        $promoPayload = [
                            'id' => (string) ($promocion->id ?? $promocion->_id ?? ''),
                            'request' => $req,
                            'response' => $res,
                            'responseData' => is_array($res['data'] ?? null) ? $res['data'] : [],
                            'responseError' => is_array($res['errors'] ?? null)
                                ? $res['errors']
                                : (is_array($res['error'] ?? null) ? $res['error'] : []),
                            'archivos' => is_array($req['archivos'] ?? null) ? $req['archivos'] : [],
                        ];
                    @endphp
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap font-mono text-xs">
                            {{ $promocion->id ?? $promocion->_id ?? '—' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ is_scalar($folioSeguimiento) && $folioSeguimiento !== '' ? $folioSeguimiento : '—' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-mono text-xs">
                            {{ is_scalar($folioOrigenPromocion) && $folioOrigenPromocion !== '' ? $folioOrigenPromocion : '—' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($fecha)
                                {{ \Illuminate\Support\Carbon::parse($fecha)->format('d/m/Y H:i') }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if(array_key_exists('success', $res))
                                <span class="px-2 py-1 rounded text-xs font-semibold {{ $res['success'] ? 'bg-teal-100 text-teal-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $res['success'] ? 'Éxito' : 'Error' }}
                                </span>
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="flex justify-center">
                                <button type="button"
                                    @click='$dispatch("open-promo-modal", @json($promoPayload))'
                                    class="w-14 h-8 p-3 text-center text-white transition bg-teal-700 rounded-full shadow ripple hover:shadow-lg hover:bg-teal-600 focus:outline-none flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path
                                            d="M10 3c-5 0-9 5-9 7s4 7 9 7 9-5 9-7-4-7-9-7zm0 12c-2.5 0-4.5-3-4.5-5s2-5 4.5-5 4.5 3 4.5 5-2 5-4.5 5zm0-8a2 2 0 100 4 2 2 0 000-4z" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>