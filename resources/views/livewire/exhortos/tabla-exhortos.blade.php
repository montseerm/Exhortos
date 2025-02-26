<div class="max-w-7xl mx-auto">
    {{-- Form Search --}}
    @livewire('exhortos.form-search-exhortos')

    <div class="sm:rounded-lg">
        <div class="grid grid-cols-1">
            <div class="w-full px-3 mb-6">
                <div class="bg-white shadow-xl rounded-2xl p-4">
                    {{-- Table Exhortos --}}

                    <x-tables.table-layout>
                        <x-slot:title>

                        </x-slot:title>
                        <x-slot:header>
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
                        </x-slot:header>

                        <x-slot:body>
                            @forelse($this->exhortos as $exhorto)
                            <tr class="border-t hover:bg-gray-50">

                                @if($exhorto->type == 'receive')
                                <td class="px-6 py-4 whitespace-nowrap">
                                    Recibido
                                </td>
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
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($exhorto->response['success'])
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        Éxito
                                    </span>
                                    @else
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                        Error
                                    </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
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
                                    <a href="{{ route('exhortos.show', $exhorto->id) }}">
                                        <button
                                            class="w-14 h-8 p-3 text-center text-white transition bg-teal-700 rounded-full shadow ripple hover:shadow-lg hover:bg-teal-600 focus:outline-none flex items-center justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                                fill="currentColor">
                                                <path
                                                    d="M10 3c-5 0-9 5-9 7s4 7 9 7 9-5 9-7-4-7-9-7zm0 12c-2.5 0-4.5-3-4.5-5s2-5 4.5-5 4.5 3 4.5 5-2 5-4.5 5zm0-8a2 2 0 100 4 2 2 0 000-4z" />
                                            </svg>
                                        </button>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-6 py-10 text-center whitespace-nowrap bg-gray-50">
                                    <div class="text-gray-500 text-base font-semibold">
                                        No se encontraron exhortos
                                    </div>
                                    <div class="text-sm text-gray-400 mt-2">
                                        Intenta ajustar los filtros o vuelve a intentarlo más tarde.
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </x-slot:body>
                    </x-tables.table-layout>

                    {{-- Pagination --}}
                    <div class="mt-8">
                        {{ $this->exhortos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>