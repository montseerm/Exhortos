<div>
    <x-tables.table-layout>
        <x-slot:title>
            {{ $title }}
        </x-slot:title>
        <x-slot:header>
            <tr>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Nombre
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Hash Sha-1
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Hash Sha-256
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Tipo Documento
                </th>
            </tr>
        </x-slot:header>

        <x-slot:body>
            @forelse($archivos as $archivo)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ $archivo['nombreArchivo'] }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ isset($archivo['hashSha1']) ? $archivo['hashSha1'] : '' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ isset($archivo['hashSha256']) ? $archivo['hashSha256'] : '' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ $archivo['tipoDocumento']}}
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