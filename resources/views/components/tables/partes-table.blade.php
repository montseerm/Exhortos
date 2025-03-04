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
                    Ap. Paterno
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Ap. Materno
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Persona Moral
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Tipo Parte
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Género
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Correo Electrónico
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Teléfono
                </th>
            </tr>
        </x-slot:header>

        <x-slot:body>
            @forelse($partes as $parte)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ $parte['nombre'] }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ isset($parte['apellidoPaterno']) ? $parte['apellidoPaterno'] : '' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ isset($parte['apellidoMaterno']) ? $parte['apellidoMaterno'] : '' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ $parte['esPersonaMoral'] ? 'Sí' : 'No' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ $parte['tipoParte'] }}
                    {{isset($parte['tipoParteNombre']) ? '('.$parte['tipoParteNombre'].')' :''}}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ isset($parte['Genero']) ? $parte['Genero'] : '' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ isset($parte['correoElectronico']) ? $parte['correoElectronico'] : '' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ isset($parte['telefono']) ? $parte['telefono'] : '' }}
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