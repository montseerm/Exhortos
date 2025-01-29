<div>
    <h2 class="text-xl mb-4 tracking-wider text-gray-900 pb-3">
        {{ $slot }}
    </h2>
    <table class="w-full divide-y divide-gray-200">
        <!-- Encabezados personalizados -->
        <thead>
            <tr>
                @foreach($headers as $header)
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    {{ $header }}
                </th>
                @endforeach
            </tr>
        </thead>

        <!-- Cuerpo -->
        <tbody class="text-sm font-medium text-gray-700">
            @forelse($arrayData as $fila)
            <tr class="border-t hover:bg-gray-50">
                @foreach($fila as $valor)
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ is_array($valor) ? 'Array' : $valor }}
                </td>
                @endforeach
            </tr>
            @empty
            <tr>
                <td colspan="{{ count($headers) }}" class="px-6 py-10 text-center whitespace-nowrap bg-gray-50">
                    <div class="text-gray-500 text-base font-semibold">
                        No hay datos para mostrar
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>