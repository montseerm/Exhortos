<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Exhortos') }}
        </h2>
    </x-slot>

    {{-- De - Para --}}
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row gap-4">
            {{-- Sección "De" --}}
            <div class="w-full px-3 mb-6">
                <div class="relative flex flex-col min-w-0 break-words shadow-xl border-r-4 border-teal-700 p-4">
                    <!-- Título con "De:" e ID -->
                    <div class="flex items-center justify-between pb-3">
                        <h2
                            class="text-xl tracking-wider text-gray-900 font-sans font-semibold leading-normal uppercase">
                            De:
                        </h2>
                        <span class="text-gray-500 text-sm">
                            ID: {{$exhorto->type == 'receive' ? $exhorto->fromEstado->id : $exhorto->fromService->id}}
                        </span>
                    </div>
                    <!-- Contenido con el nombre del estado o servicio -->
                    <p class="mb-0 font-sans leading-normal uppercase text-sm">
                        {{ $exhorto->type == 'receive' ? $exhorto->fromEstado->name : $exhorto->fromService->name }}
                    </p>
                </div>
            </div>

            {{-- Sección "Para" --}}
            <div class="w-full px-3 mb-6">
                <div class="relative flex flex-col min-w-0 break-words shadow-xl border-r-4 border-teal-700 p-4">
                    <!-- Título con "Para:" e ID -->
                    <div class="flex items-center justify-between pb-3">
                        <h2
                            class="text-xl tracking-wider text-gray-900 font-sans font-semibold leading-normal uppercase">
                            Para:
                        </h2>
                        <span class="text-gray-500 text-sm">
                            ID: {{$exhorto->type == 'receive' ? $exhorto->toService->id : $exhorto->toEstado->id}}
                        </span>
                    </div>
                    <!-- Contenido con el nombre del estado o servicio -->
                    <p class="mb-0 font-sans leading-normal uppercase text-sm">
                        {{ $exhorto->type == 'receive' ? $exhorto->toService->name : $exhorto->toEstado->name }}
                    </p>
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
                <div class="flex flex-col md:flex-row justify-between gap-2">
                    <p>Método: Registrar Exhorto</p>
                    <span class="text-gray-500 text-sm">ID: {{ $exhorto->id }}</span>
                </div>
            </h2>


            {{-- Request y Response --}}
            <div class="flex flex-col md:flex-row">
                {{-- Request --}}
                <div class="w-full md:w-1/2 p-4 overflow-auto">
                    <div class="bg-white shadow-xl rounded-2xl p-4 h-full">
                        <x-tables.dinamic-table title="Request" :array="$exhorto->request" />
                    </div>
                </div>

                {{-- Response --}}
                <div class="w-full md:w-1/2 flex flex-col gap-4 p-4">
                    {{-- Response General --}}
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.dinamic-table title="Response" :array="$exhorto->response" />
                    </div>

                    {{-- Response Errors --}}
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.dinamic-table title="Response: Errors" :array="$exhorto->response['errors']" />
                    </div>

                    {{-- Response Data --}}
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.dinamic-table title="Response: Data" :array="$exhorto->response['data']" />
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

            {{-- Promoventes --}}
            @if(isset($exhorto->request['promoventes']))
            <div class="flex flex-row mt-4">
                <div class="w-full px-2">
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.partes-table title="Request: Promoventes"
                            :partes="$exhorto->request['promoventes']" />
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
    <div x-data="{ isExpanded_RespuestaExhorto: false }" class="max-w-7xl mx-auto divide-y divide-slate-300 mb-4">
        <button id="controlsAccordionItemTwo" type="button"
            class="flex w-full items-center justify-between gap-4 bg-teal-700 p-4 text-left underline-offset-2 hover:bg-teal-800 focus-visible:bg-teal-800 focus-visible:underline focus-visible:outline-none text-white shadow-xl rounded-md"
            aria-controls="accordionItemTwo" @click="isExpanded_RespuestaExhorto = ! isExpanded_RespuestaExhorto"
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
        <div x-cloak x-show="isExpanded_RespuestaExhorto" id="accordionItemTwo" role="region"
            aria-labelledby="controlsAccordionItemTwo" x-collapse class="py-4">

            {{-- Título: Método: Respuesta Exhorto --}}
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
            </div>
        </div>
    </div>

    {{-- Proceso: Actualizaciones Exhorto --}}
    <div x-data="{ isExpanded_ActualizacionExhorto: false }" class="max-w-7xl mx-auto divide-y divide-slate-300 mb-4">
        <button id="controlsAccordionItemThree" type="button"
            class="flex w-full items-center justify-between gap-4 bg-teal-700 p-4 text-left underline-offset-2 hover:bg-teal-800 focus-visible:bg-teal-800 focus-visible:underline focus-visible:outline-none text-white shadow-xl rounded-md"
            aria-controls="accordionItemThree"
            @click="isExpanded_ActualizacionExhorto = ! isExpanded_ActualizacionExhorto"
            :class="isExpanded_ActualizacionExhorto ? 'text-onSurfaceStrong font-bold'  : 'text-onSurface font-medium'"
            :aria-expanded="isExpanded_ActualizacionExhorto ? 'true' : 'false'">
            <h2 class="text-lg font-semibold tracking-wider">
                Actualizacion Exhorto
            </h2>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2"
                stroke="currentColor" class="size-5 shrink-0 transition" aria-hidden="true"
                :class="isExpanded_ActualizacionExhorto  ?  'rotate-180'  :  ''">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
        </button>
        <div x-cloak x-show="isExpanded_ActualizacionExhorto" id="accordionItemThree" role="region"
            aria-labelledby="controlsAccordionItemThree" x-collapse class="py-4">

            {{-- Título: Método: Actualizar Exhorto --}}
            <h2 class="p-3  text-md font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                Método: Actualizar Exhorto
            </h2>

            {{-- Request y Response --}}
            <div class="flex flex-row">

                {{-- Request --}}
                <div class="w-full px-2">
                    <div class="bg-white shadow-xl rounded-2xl p-4 mb-4">
                        <x-tables.actualizaciones-table title="Request" :actualizaciones="$exhorto->actualizaciones" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Proceso: Consultar Exhorto --}}
    <div x-data="{ isExpanded_ConsultarExhorto: false }" class="max-w-7xl mx-auto divide-y divide-slate-300 mb-4">
        <button id="controlsAccordionItemFour" type="button"
            class="flex w-full items-center justify-between gap-4 bg-teal-700 p-4 text-left underline-offset-2 hover:bg-teal-800 focus-visible:bg-teal-800 focus-visible:underline focus-visible:outline-none text-white shadow-xl rounded-md"
            aria-controls="accordionItemFour" @click="isExpanded_ConsultarExhorto = ! isExpanded_ConsultarExhorto"
            :class="isExpanded_ConsultarExhorto ? 'text-onSurfaceStrong font-bold'  : 'text-onSurface font-medium'"
            :aria-expanded="isExpanded_ConsultarExhorto ? 'true' : 'false'">
            <h2 class="text-lg font-semibold tracking-wider">
                Consultar Exhorto
            </h2>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2"
                stroke="currentColor" class="size-5 shrink-0 transition" aria-hidden="true"
                :class="isExpanded_ConsultarExhorto  ?  'rotate-180'  :  ''">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
        </button>
        <div x-cloak x-show="isExpanded_ConsultarExhorto" id="accordionItemFour" role="region"
            aria-labelledby="controlsAccordionItemFour" x-collapse class="py-4">

            {{-- Título: Método: Consultar Exhorto --}}
            <h2 class="p-3 mb-4 text-md font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                Método: Consultar Exhorto
            </h2>

            {{--datos de la consulta de exhorto --}}

            @if(!empty($dataExhortoEntidad))
                @php
                    $camposGeneralesExhorto = collect($dataExhortoEntidad)
                        ->except(['partes', 'promoventes', 'archivos'])
                        ->all();
                @endphp

                <div class="flex flex-row">
                    <div class="w-full px-2 mb-4">
                        <div class="bg-white shadow-xl rounded-2xl p-4 overflow-x-auto">
                            <x-tables.dinamic-table title="Datos del Exhorto" :array="$camposGeneralesExhorto" />
                        </div>
                    </div>
                </div>

                @if(!empty($dataExhortoEntidad['partes']))
                <div class="flex flex-row mt-4">
                    <div class="w-full px-2 mb-4">
                        <div class="bg-white shadow-xl rounded-2xl p-4">
                            <x-tables.partes-table title="Partes" :partes="$dataExhortoEntidad['partes']" />
                        </div>
                    </div>
                </div>
                @endif

                @if(!empty($dataExhortoEntidad['promoventes']))
                <div class="flex flex-row mt-4">
                    <div class="w-full px-2 mb-4">
                        <div class="bg-white shadow-xl rounded-2xl p-4">
                            <x-tables.partes-table title="Promoventes" :partes="$dataExhortoEntidad['promoventes']" />
                        </div>
                    </div>
                </div>
                @endif

                @if(!empty($dataExhortoEntidad['archivos']))
                <div class="flex flex-row mt-4">
                    <div class="w-full px-2 mb-4">
                        <div class="bg-white shadow-xl rounded-2xl p-4">
                            <x-tables.request-archivos-table title="Archivos" :archivos="$dataExhortoEntidad['archivos']" />
                        </div>
                    </div>
                </div>
                @endif
            @else
                <div class="flex flex-row">
                    <div class="w-full px-2">
                        <div class="bg-white shadow-xl rounded-2xl p-4 mb-4">
                            <p class="text-gray-500 text-center">No se pudo obtener la información del exhorto.</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>