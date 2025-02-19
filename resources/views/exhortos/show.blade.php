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
                        @if($exhorto->type == 'receive')
                        <span class="text-gray-500 text-sm">ID: {{ $exhorto->fromEstado->id }}</span>
                        @else
                        <span class="text-gray-500 text-sm">ID: {{ $exhorto->fromService->id }}</span>
                        @endif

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

    {{-- Proceso: Registrar Exhorto --}}
    <div x-data="{ isExpanded_RegistrarExhorto: false }" class="max-w-7xl mx-auto divide-y divide-slate-300 mb-4">
        <button id="controlsAccordionItemOne" type="button"
            class="flex w-full items-center justify-between gap-4 bg-teal-700 p-4 text-left underline-offset-2 hover:bg-teal-800 focus-visible:bg-teal-800 focus-visible:underline focus-visible:outline-none text-white shadow-xl rounded-md"
            aria-controls="accordionItemOne" @click="isExpanded_RegistrarExhorto = ! isExpanded_RegistrarExhorto"
            :class="isExpanded_RegistrarExhorto ? 'text-onSurfaceStrong font-bold'  : 'text-onSurface font-medium'"
            :aria-expanded="isExpanded_RegistrarExhorto ? 'true' : 'false'">
            <h2 class="text-lg font-semibold tracking-wider">
                Registrar Exhorto
            </h2>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2"
                stroke="currentColor" class="size-5 shrink-0 transition" aria-hidden="true"
                :class="isExpanded_RegistrarExhorto  ?  'rotate-180'  :  ''">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
        </button>
        <div x-cloak x-show="isExpanded_RegistrarExhorto" id="accordionItemOne" role="region"
            aria-labelledby="controlsAccordionItemOne" x-collapse class="py-4">

            {{-- Título: Método: Registrar Exhorto --}}
            <h2 class="p-3 mb-4 text-md font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                Método: Registrar Exhorto
            </h2>

            {{-- Request y Response --}}
            <div class="flex flex-row">

                {{-- Request --}}
                <div class="w-full px-2">
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <div class="flex flex-row gap-4">
                            <x-tables.dinamic-table class="" title="Request" :array="$exhorto->request" />
                        </div>
                    </div>
                </div>

                {{-- Response --}}
                <div class="w-full flex flex-col gap-4">
                    {{-- Response General --}}
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.dinamic-table class="" title="Response" :array="$exhorto->response" />
                    </div>

                    {{-- Response Errors --}}
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.dinamic-table class="" title="Response: Errors"
                            :array="$exhorto->response['errors']" />
                    </div>

                    {{-- Response Data --}}
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.dinamic-table class="" title="Response: Data" :array="$exhorto->response['data']" />
                    </div>
                </div>
            </div>

            {{-- Partes --}}
            @if(isset($exhorto->request['partes']))
            <div class="flex flex-row mt-4">
                <div class="w-full px-2">
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.partes-table title="Request: Partes" :partes="$exhorto->request['partes']" />
                    </div>
                </div>
            </div>
            @endif

            {{-- Archivos --}}
            <div class="flex flex-row mt-4">
                <div class="w-full px-2 mb-6">
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.request-archivos-table title="Request: Archivos"
                            :archivos="$exhorto->request['archivos']" />
                    </div>
                </div>
            </div>

            {{-- Titulo: Método: Registrar Exhorto Archivo --}}
            <h2 class="p-3 mb-4 text-md font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                Método: Registrar Exhorto Archivo
            </h2>

            {{-- Request: Archivos --}}
            <div class="flex flex-row">
                <div class="w-full px-2 mb-4">
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.request-method-archivos-table title="Request: Archivos"
                            :archivos="$exhorto->archivos" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Proceso: Respuesta Exhorto --}}
    <div x-data="{ isExpanded_RespuestaExhorto: true }" class="max-w-7xl mx-auto divide-y divide-slate-300 mb-4">
        <button id="controlsAccordionItemOne" type="button"
            class="flex w-full items-center justify-between gap-4 bg-teal-700 p-4 text-left underline-offset-2 hover:bg-teal-800 focus-visible:bg-teal-800 focus-visible:underline focus-visible:outline-none text-white shadow-xl rounded-md"
            aria-controls="accordionItemOne" @click="isExpanded_RespuestaExhorto = ! isExpanded_RespuestaExhorto"
            :class="isExpanded_RespuestaExhorto ? 'text-onSurfaceStrong font-bold'  : 'text-onSurface font-medium'"
            :aria-expanded="isExpanded_RespuestaExhorto ? 'true' : 'false'">
            <h2 class="text-lg font-semibold tracking-wider">
                Respuesta Exhorto
            </h2>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2"
                stroke="currentColor" class="size-5 shrink-0 transition" aria-hidden="true"
                :class="isExpanded_RespuestaExhorto  ?  'rotate-180'  :  ''">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
        </button>
        <div x-cloak x-show="isExpanded_RespuestaExhorto" id="accordionItemOne" role="region"
            aria-labelledby="controlsAccordionItemOne" x-collapse class="py-4">

            {{-- Título: Método: Registrar Exhorto --}}
            <h2 class="p-3  text-md font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                Método: Respuesta Exhorto
            </h2>

            {{-- Request y Response --}}
            <div class="flex flex-row">

                {{-- Request --}}
                <div class="w-full px-2">
                    <div class="bg-white shadow-xl rounded-2xl p-4 mb-4">
                        <x-tables.respuestas-table title="Request" :respuestas="$exhorto->respuestas" />
                    </div>
                </div>

                {{-- Response --}}
                {{-- <div class="w-full flex flex-col gap-4">
                    Response General
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.dinamic-table title="Response" :array="$exhorto->response" />
                    </div>

                    Response Errors
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.dinamic-table title="Response: Errors" :array="$exhorto->response['errors']" />
                    </div>

                    Response Data
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.dinamic-table title="Response: Data" :array="$exhorto->response['data']" />
                    </div>
                </div> --}}
            </div>

            {{-- Partes --}}
            {{-- @if(isset($exhorto->request['partes']))
            <div class="flex flex-row mt-4">
                <div class="w-full px-2">
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.partes-table title="Request: Partes" :partes="$exhorto->request['partes']" />
                    </div>
                </div>
            </div>
            @endif --}}

            {{-- Archivos --}}
            {{-- <div class="flex flex-row mt-4">
                <div class="w-full px-2 mb-6">
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.request-archivos-table title="Request: Archivos"
                            :archivos="$exhorto->request['archivos']" />
                    </div>
                </div>
            </div> --}}

            {{-- Titulo: Método: Registrar Exhorto Archivo --}}
            <h2 class="p-3 mb-4 text-md font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                Método: Respuesta Exhorto Archivo
            </h2>

            {{-- Request: Archivos --}}
            {{-- <div class="flex flex-row">
                <div class="w-full px-2 mb-4">
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.request-method-archivos-table title="Request: Archivos"
                            :archivos="$exhorto->archivos" />
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
</x-app-layout>