{{-- @vite(['resources/js/charts/main.js']) --}}

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Exhortos') }}
        </h2>
    </x-slot>

    <div class="mt-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="sm:rounded-lg">
            <div class="grid grid-cols-3">
                <div class="w-full max-w-full px-3 mb-6">
                    <div
                        class="relative flex flex-col min-w-0 break-words shadow-xl rounded-2xl bg-blue-100 border-blue-500 text-blue-700">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none max-w-full px-3">
                                    <p class="mb-0 font-sans font-semibold leading-normal uppercase text-sm">
                                        Total de Exhortos Registrados:
                                    </p>
                                    <h5 class="mb-2">{{$totalRegistros}}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-full max-w-full px-3 mb-6">
                    <div
                        class="relative flex flex-col min-w-0 break-words shadow-xl rounded-2xl bg-green-100 border-green-500 text-green-700">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none max-w-full px-3">
                                    <p class="mb-0 font-sans font-semibold leading-normal uppercase text-sm">
                                        Total de Exhortos con Éxito:
                                    </p>
                                    <h5 class="mb-2">{{$totalRegistrosSuccess}}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-full max-w-full px-3 mb-6">
                    <div
                        class="relative flex flex-col min-w-0 break-words shadow-xl rounded-2xl bg-red-100 border-red-500 text-red-700">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3">
                                <div class="flex-none max-w-full px-3">
                                    <p class="mb-0 font-sans font-semibold leading-normal uppercase text-sm">
                                        Total de Exhortos con Error:
                                    </p>
                                    <h5 class="mb-2">{{$totalRegistrosError}}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6">
        @livewire('tabla-exhortos')
    </div>
</x-app-layout>