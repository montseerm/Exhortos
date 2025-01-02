<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    {{-- Form Search --}}
    @livewire('form-search-exhortos')

    <div class="sm:rounded-lg">
        <div class="grid grid-cols-1">
            <div class="w-full px-3 mb-6">
                <div class="bg-white shadow-xl rounded-2xl p-4">
                    {{-- Table Exhortos --}}
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th
                                    class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tipo
                                </th>
                                <th
                                    class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    De
                                </th>
                                <th
                                    class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Para
                                </th>
                                <th
                                    class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Fecha
                                </th>
                                <th
                                    class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Estatus
                                </th>
                                <th
                                    class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Archivos
                                </th>
                                <th
                                    class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Respuesta
                                </th>
                                <th
                                    class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="text-sm font-medium text-gray-700">
                            @foreach($this->exhortos as $exhorto)
                            <tr class="border-t hover:bg-gray-50">
                                @if($exhorto->type == 'receive')
                                <td class="px-6 py-4 whitespace-nowrap">Recibido</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $exhorto->fromEstado->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $exhorto->toService->name }}
                                </td>
                                @else
                                <td class="px-6 py-4 whitespace-nowrap">
                                    Enviado
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $exhorto->fromService->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $exhorto->toEstado->name }}
                                </td>
                                @endif
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{
                                    $exhorto->created_at->format('d-m-Y')
                                    }}
                                </td>
                                @if($exhorto->response['success'])
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Éxito
                                    </span>
                                </td>
                                @else
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Error
                                    </span>
                                </td>
                                @endif
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $exhorto->archivos()->count() }} /
                                    {{count($exhorto->request['archivos'])}}
                                </td>
                                @if($exhorto->respuestas()->count() > 0)
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Exhorto Respondido
                                    </span>
                                </td>
                                @else
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Exhorto Pendiente
                                    </span>
                                </td>
                                @endif
                                <td class="px-6 py-4 whitespace-nowrap">
                                    Acciones
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- Pagination --}}
                    <div class="mt-8">
                        {{ $this->exhortos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>