<div>
    <x-tables.table-layout>
        <x-slot:title>
            {{ $title }}
        </x-slot:title>
        <x-slot:header>
            <tr>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    ID
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    exhortoId
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    respuestaOrigenId
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Fecha
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Acciones
                </th>
            </tr>
        </x-slot:header>

        <x-slot:body>
            @forelse($respuestas as $respuesta)
            {{-- @dd($respuesta) --}}
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ $respuesta->id}}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ $respuesta->request['exhortoId'] }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ $respuesta->request['respuestaOrigenId'] }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ $respuesta->created_at->format('d/m/Y') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{-- @livewire('exhortos.show-archivos-exhortos', ['archivo' => $archivo], key($archivo->id)) --}}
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
        </x-slot:body>
    </x-tables.table-layout>
</div>