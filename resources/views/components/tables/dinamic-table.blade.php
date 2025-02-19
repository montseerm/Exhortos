<div {{ $attributes->merge(['class' => is_string($attributes->get('class')) ? 'overflow-x-auto' : 'overflow-x-auto'])}}>
    <x-tables.table-layout>
        <x-slot:title>
            {{ $title }}
        </x-slot:title>
        <x-slot:header>
            <tr>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Campo
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Valor
                </th>
            </tr>
        </x-slot:header>

        <x-slot:body>
            @if(is_array($array))
            @forelse($array as $campo => $valor)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ $campo }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ is_array($valor) ? 'Array' : $valor }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-6 py-6 text-center whitespace-nowrap bg-gray-50">
                    <div class="text-gray-500 text-base font-semibold">
                        No hay datos para mostrar
                    </div>
                </td>
            </tr>
            @endforelse
            @else
            <tr>
                <td colspan="8" class="px-6 py-6 text-center whitespace-nowrap bg-gray-50">
                    <div class="text-gray-500 text-base font-semibold">
                        No hay datos para mostrar
                    </div>
                </td>
            </tr>
            @endif
        </x-slot:body>
    </x-tables.table-layout>
</div>