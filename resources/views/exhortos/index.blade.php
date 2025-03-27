<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Exhortos') }}
        </h2>
    </x-slot>

    <div class="mt-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="sm:rounded-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="w-full max-w-full px-3 mb-6">
                    <div class="relative flex flex-col min-w-0 break-words shadow-xl border-r-4 border-teal-700">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3 items-center justify-between">
                                <div class="flex-none max-w-full px-3">
                                    <p class="mb-0 font-sans font-semibold leading-normal uppercase text-sm">
                                        Total de Exhortos Registrados:
                                    </p>
                                    <h5 class="mb-2">{{$totalRegistros}}</h5>
                                </div>
                                <div class="icon w-8 h-8 p-1 bg-teal-700 text-white rounded-full mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-full max-w-full px-3 mb-6">
                    <div class="relative flex flex-col min-w-0 break-words shadow-xl border-r-4 border-teal-700">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3 items-center justify-between">
                                <div class="flex-none max-w-full px-3">
                                    <p class="mb-0 font-sans font-semibold leading-normal uppercase text-sm">
                                        Total de Exhortos con Éxito:
                                    </p>
                                    <h5 class="mb-2">{{$totalRegistrosSuccess}}</h5>
                                </div>
                                <div class="icon w-8 h-8 p-1 bg-teal-700 text-white rounded-full mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-full max-w-full px-3 mb-6">
                    <div class="relative flex flex-col min-w-0 break-words shadow-xl border-r-4 border-teal-700">
                        <div class="flex-auto p-4">
                            <div class="flex flex-row -mx-3 items-center justify-between">
                                <div class="flex-none max-w-full px-3">
                                    <p class="mb-0 font-sans font-semibold leading-normal uppercase text-sm">
                                        Total de Exhortos con Error:
                                    </p>
                                    <h5 class="mb-2">{{$totalRegistrosError}}</h5>
                                </div>
                                <div class="icon w-8 h-8 p-1 bg-teal-700 text-white rounded-full mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6">
            @livewire('exhortos.tabla-exhortos')
        </div>
    </div>
</x-app-layout>