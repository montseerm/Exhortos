<div class="overflow-x-auto overflow-y-auto">
    <table class="table-auto w-full divide-y divide-gray-200">
        <!-- Encabezado -->
        <thead class="bg-gray-50">
            <tr>
                <th class="py-3 px-6 text-left text-xs font-medium uppercase tracking-wider">
                    Nombre
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium uppercase tracking-wider">
                    Correo Electrónico
                </th>
                <th class="py-3 px-6 text-left text-xs font-medium uppercase tracking-wider">
                    Teléfono
                </th>
            </tr>
        </thead>

        <!-- Cuerpo -->
        <tbody class="text-sm font-medium text-gray-700">
            @forelse($promoventes as $promovente)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ $promovente['nombre'] }}
                    {{ isset($promovente['apellidoPaterno']) ? $promovente['apellidoPaterno'] : '' }}
                    {{ isset($promovente['apellidoMaterno']) ? $promovente['apellidoMaterno'] : '' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ isset($promovente['correoElectronico']) ? $promovente['correoElectronico'] : '' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    {{ isset($promovente['telefono']) ? $promovente['telefono'] : '' }}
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
        </tbody>
    </table>
</div>