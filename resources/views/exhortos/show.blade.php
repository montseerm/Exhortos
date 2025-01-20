{{-- @dd($exhorto) --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Exhortos') }}
        </h2>
    </x-slot>

    {{-- De - Para --}}
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-row">
            <div class="w-full max-w-full px-3 mb-6">
                <div class="relative flex flex-col min-w-0 break-words shadow-xl border-r-4 border-teal-700 p-4">
                    <!-- Título con "De:" e ID -->
                    <div class="flex items-center justify-between pb-3">
                        <h2
                            class="text-xl tracking-wider text-gray-900 font-sans font-semibold leading-normal uppercase">
                            De:
                        </h2>
                        <span class="text-gray-500 text-sm">ID: {{ $exhorto->id }}</span>
                    </div>
                    <!-- Contenido con el nombre del estado o servicio -->
                    @if($exhorto->type == 'receive')
                    <p class="mb-0 font-sans leading-normal uppercase text-sm">
                        {{ $exhorto->fromEstado->name }}
                    </p>
                    @else
                    <p class="mb-0 font-sans leading-normal uppercase text-sm">
                        {{ $exhorto->fromService->name }}
                    </p>
                    @endif
                </div>
            </div>

            <div class="w-full max-w-full px-3 mb-6">
                <div class="relative flex flex-col min-w-0 break-words shadow-xl border-r-4 border-teal-700 p-4">
                    <!-- Título con  "Para:" e ID -->
                    <div class="flex items-center justify-between pb-3">
                        <h2
                            class="text-xl tracking-wider text-gray-900 font-sans font-semibold leading-normal uppercase">
                            Para:
                        </h2>
                        <span class="text-gray-500 text-sm">ID: {{ $exhorto->id }}</span>
                    </div>
                    <!-- Contenido con el nombre del estado o servicio -->
                    @if($exhorto->type == 'receive')
                    <p class="mb-0 font-sans leading-normal uppercase text-sm">
                        {{ $exhorto->toService->name }}
                    </p>
                    @else
                    <p class="mb-0 font-sans leading-normal uppercase text-sm">
                        {{ $exhorto->toEstado->name }}
                    </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- <div class="max-w-7xl mx-auto px-3">
        <h2 class="text-xl mb-4 tracking-wider text-gray-900 pb-3 border-b-2 border-teal-600">
            Método: Registrar Exhorto
        </h2>
    </div> --}}

    {{-- Request - Response --}}
    {{-- <div class="max-w-7xl mx-auto">
        <div class="flex flex-row">

            Request
            <div class="w-full px-3 mb-6">
                <div class="bg-white shadow-xl rounded-2xl p-4">
                    <h2 class="text-xl mb-4 tracking-wider text-gray-900 pb-3">
                        Request
                    </h2>
                    <div class="flex flex-row gap-4">
                        <table class="w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th
                                        class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Campo
                                    </th>
                                    <th
                                        class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Valor
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="text-sm font-medium text-gray-700">
                                @forelse($exhorto->request as $campo => $valor)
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
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            Response
            <div class="w-full px-3 mb-6">
                <div class="bg-white shadow-xl rounded-2xl p-4">
                    <h2 class="text-xl mb-4 tracking-wider text-gray-900 pb-3">
                        Response
                    </h2>
                    <div class="flex flex-row gap-4">
                        <table class="w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th
                                        class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Campo
                                    </th>
                                    <th
                                        class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Valor
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="text-sm font-medium text-gray-700">
                                @forelse($exhorto->response as $campo => $valor)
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
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <div x-data="{ isExpanded_RegistrarExhorto: true }" class="max-w-7xl mx-auto divide-y divide-slate-300">
        <button id="controlsAccordionItemOne" type="button"
            class="flex w-full items-center justify-between gap-4 bg-teal-700 p-4 text-left underline-offset-2 hover:bg-teal-800 focus-visible:bg-teal-800 focus-visible:underline focus-visible:outline-none text-white shadow-xl rounded-md"
            aria-controls="accordionItemOne" @click="isExpanded_RegistrarExhorto = ! isExpanded_RegistrarExhorto"
            :class="isExpanded_RegistrarExhorto ? 'text-onSurfaceStrong font-bold'  : 'text-onSurface font-medium'"
            :aria-expanded="isExpanded_RegistrarExhorto ? 'true' : 'false'">
            Método: Registrar Exhorto
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2"
                stroke="currentColor" class="size-5 shrink-0 transition" aria-hidden="true"
                :class="isExpanded_RegistrarExhorto  ?  'rotate-180'  :  ''">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
        </button>
        <div x-cloak x-show="isExpanded_RegistrarExhorto" id="accordionItemOne" role="region"
            aria-labelledby="controlsAccordionItemOne" x-collapse class="py-4">
            <div class="flex flex-row">
                {{-- Request --}}
                <div class="w-full px-2 mb-6">
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <h2 class="text-xl mb-4 tracking-wider text-gray-900 pb-3">
                            Request
                        </h2>
                        <div class="flex flex-row gap-4">
                            <table class="w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th
                                            class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Campo
                                        </th>
                                        <th
                                            class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Valor
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm font-medium text-gray-700">
                                    @forelse($exhorto->request as $campo => $valor)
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
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Response --}}
                <div class="w-full flex flex-col gap-4">

                    {{-- Response General --}}
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <h2 class="text-xl mb-4 tracking-wider text-gray-900 pb-3">
                            Response
                        </h2>
                        <table class="w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th
                                        class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Campo
                                    </th>
                                    <th
                                        class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Valor
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="text-sm font-medium text-gray-700">
                                @forelse($exhorto->response as $campo => $valor)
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
                            </tbody>
                        </table>
                    </div>

                    {{-- Response Errors --}}
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <h2 class="text-xl mb-4 tracking-wider text-gray-900 pb-3">
                            Response: Errors
                        </h2>
                        <table class="w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th
                                        class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Campo
                                    </th>
                                    <th
                                        class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Valor
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="text-sm font-medium text-gray-700">
                                @forelse($exhorto->response['errors'] as $campo => $valor)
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
                                            No se registrarón errores
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Response Data --}}
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <h2 class="text-xl mb-4 tracking-wider text-gray-900 pb-3">
                            Response: Data
                        </h2>
                        <table class="w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th
                                        class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Campo
                                    </th>
                                    <th
                                        class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Valor
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="text-sm font-medium text-gray-700">
                                @forelse($exhorto->response['data'] as $campo => $valor)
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
                                            No se encontraron datos
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>