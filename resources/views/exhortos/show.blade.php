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
                    <div class="flex items-center justify-between pb-3">
                        <h2
                            class="text-xl tracking-wider text-gray-900 font-sans font-semibold leading-normal uppercase">
                            De:
                        </h2>
                        <span class="text-gray-500 text-sm">
                            ID: {{ $exhorto->type == 'receive' ? $exhorto->fromEstado->id : $exhorto->fromService->id }}
                        </span>
                    </div>
                    <p class="mb-0 font-sans leading-normal uppercase text-sm">
                        {{ $exhorto->type == 'receive' ? $exhorto->fromEstado->name : $exhorto->fromService->name }}
                    </p>
                </div>
            </div>

            {{-- Sección "Para" --}}
            <div class="w-full px-3 mb-6">
                <div class="relative flex flex-col min-w-0 break-words shadow-xl border-r-4 border-teal-700 p-4">
                    <div class="flex items-center justify-between pb-3">
                        <h2
                            class="text-xl tracking-wider text-gray-900 font-sans font-semibold leading-normal uppercase">
                            Para:
                        </h2>
                        <span class="text-gray-500 text-sm">
                            ID: {{ $exhorto->type == 'receive' ? $exhorto->toService->id : $exhorto->toEstado->id }}
                        </span>
                    </div>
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
            :class="isExpanded_RegistrarExhorto ? 'text-onSurfaceStrong font-bold' : 'text-onSurface font-medium'"
            :aria-expanded="isExpanded_RegistrarExhorto ? 'true' : 'false'">
            <h2 class="text-lg font-semibold tracking-wider">
                Registrar Exhorto
            </h2>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2"
                stroke="currentColor" class="size-5 shrink-0 transition" aria-hidden="true"
                :class="isExpanded_RegistrarExhorto ? 'rotate-180' : ''">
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
                        <x-tables.dinamic-table title="Request" :array="$exhorto->request ?? []" />
                    </div>
                </div>

                {{-- Response --}}
                <div class="w-full md:w-1/2 flex flex-col gap-4 p-4">
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.dinamic-table title="Response" :array="$exhorto->response ?? []" />
                    </div>

                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.dinamic-table title="Response: Errors" :array="$exhorto->response['errors'] ?? []" />
                    </div>

                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.dinamic-table title="Response: Data" :array="$exhorto->response['data'] ?? []" />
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
                            :archivos="$exhorto->request['archivos'] ?? []" />
                    </div>
                </div>
            </div>

            {{-- Título: Método: Registrar Exhorto Archivo --}}
            <h2 class="p-3 mb-4 text-md font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                Método: Registrar Exhorto Archivo
            </h2>

            {{-- Request: Archivos --}}
            <div class="flex flex-row">
                <div class="w-full px-2 mb-4">
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.request-method-archivos-table title="Request: Archivos"
                            :archivos="$exhorto->archivos ?? []" />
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
            :class="isExpanded_RespuestaExhorto ? 'text-onSurfaceStrong font-bold' : 'text-onSurface font-medium'"
            :aria-expanded="isExpanded_RespuestaExhorto ? 'true' : 'false'">
            <h2 class="text-lg font-semibold tracking-wider">
                Respuesta Exhorto
            </h2>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2"
                stroke="currentColor" class="size-5 shrink-0 transition" aria-hidden="true"
                :class="isExpanded_RespuestaExhorto ? 'rotate-180' : ''">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
        </button>
        <div x-cloak x-show="isExpanded_RespuestaExhorto" id="accordionItemTwo" role="region"
            aria-labelledby="controlsAccordionItemTwo" x-collapse class="py-4">

            <h2 class="p-3 text-md font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                Método: Respuesta Exhorto
            </h2>

            <div class="flex flex-row">
                <div class="w-full px-2">
                    <div class="bg-white shadow-xl rounded-2xl p-4 mb-4">
                        <x-tables.respuestas-table title="Request" :respuestas="$exhorto->respuestas ?? []" />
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
            :class="isExpanded_ActualizacionExhorto ? 'text-onSurfaceStrong font-bold' : 'text-onSurface font-medium'"
            :aria-expanded="isExpanded_ActualizacionExhorto ? 'true' : 'false'">
            <h2 class="text-lg font-semibold tracking-wider">
                Actualizacion Exhorto
            </h2>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2"
                stroke="currentColor" class="size-5 shrink-0 transition" aria-hidden="true"
                :class="isExpanded_ActualizacionExhorto ? 'rotate-180' : ''">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
        </button>
        <div x-cloak x-show="isExpanded_ActualizacionExhorto" id="accordionItemThree" role="region"
            aria-labelledby="controlsAccordionItemThree" x-collapse class="py-4">

            <h2 class="p-3 text-md font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                Método: Actualizar Exhorto
            </h2>

            <div class="flex flex-row">
                <div class="w-full px-2">
                    <div class="bg-white shadow-xl rounded-2xl p-4 mb-4">
                        <x-tables.actualizaciones-table title="Request" :actualizaciones="$exhorto->actualizaciones ?? []" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Proceso: Promoción Exhorto --}}
    <div
        x-data="{
            isExpanded_PromocionExhorto: false,
            showPromoModal: false,
            selectedPromo: {
                request: {},
                response: {},
                responseData: {},
                responseError: {},
                archivos: []
            },
            openPromoModal(promo) {
                this.selectedPromo = {
                    request: promo?.request ?? {},
                    response: promo?.response ?? {},
                    responseData: promo?.responseData ?? {},
                    responseError: promo?.responseError ?? {},
                    archivos: promo?.archivos ?? []
                };
                this.showPromoModal = true;
            },
            closePromoModal() {
                this.showPromoModal = false;
            }
        }"
        @open-promo-modal.window="openPromoModal($event.detail)"
        @keydown.escape.window="closePromoModal()"
        class="max-w-7xl mx-auto divide-y divide-slate-300 mb-4"
    >
        <button id="controlsAccordionItemFive" type="button"
            class="flex w-full items-center justify-between gap-4 bg-teal-700 p-4 text-left underline-offset-2 hover:bg-teal-800 focus-visible:bg-teal-800 focus-visible:underline focus-visible:outline-none text-white shadow-xl rounded-md"
            aria-controls="accordionItemFive"
            @click="isExpanded_PromocionExhorto = ! isExpanded_PromocionExhorto"
            :class="isExpanded_PromocionExhorto ? 'text-onSurfaceStrong font-bold' : 'text-onSurface font-medium'"
            :aria-expanded="isExpanded_PromocionExhorto ? 'true' : 'false'">
            <h2 class="text-lg font-semibold tracking-wider">
                Promoción Exhorto
            </h2>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2"
                stroke="currentColor" class="size-5 shrink-0 transition" aria-hidden="true"
                :class="isExpanded_PromocionExhorto ? 'rotate-180' : ''">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
            </svg>
        </button>

        <div x-cloak x-show="isExpanded_PromocionExhorto" id="accordionItemFive" role="region"
            aria-labelledby="controlsAccordionItemFive" x-collapse class="py-4">

            <h2 class="p-3 text-md font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                Método: Promoción Exhorto
            </h2>

            <div class="flex flex-row">
                <div class="w-full px-2">
                    <div class="bg-white shadow-xl rounded-2xl p-4 mb-4">
                        @include('livewire.exhortos.tabla-promocion-exhorto', [
                            'title' => 'Request',
                            'promociones' => $exhorto->promociones ?? collect(),
                        ])
                    </div>
                </div>
            </div>
        </div>

        <div x-cloak x-show="showPromoModal"
            class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0"
            role="dialog" aria-modal="true">
            <div x-show="showPromoModal"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="closePromoModal()"
                class="fixed inset-0 transform transition-all">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <div x-show="showPromoModal"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full sm:max-w-2xl sm:mx-auto relative z-10">
                <div class="px-6 py-4">
                    <div class="text-lg font-medium text-gray-900">
                        {{-- Información de la respuesta --}}
                    </div>

                    <div class="mt-4 text-sm text-gray-600">
                        <section class="border-b-4 mb-4 border-teal-600">
                            <x-tables.dinamic-table title="Request" :array="[]" x-bind:array="selectedPromo.request" />
                        </section>

                        <section class="border-b-4 pb-4 mb-4 border-teal-600">
                            <div x-data="{ activeSlide: 0, slides: 3, timer: null }"
                                x-init="timer = setInterval(() => activeSlide = (activeSlide + 1) % slides, 3000)"
                                class="relative group">

                                <div class="relative overflow-hidden rounded-lg shadow-xl">
                                    <div class="flex transition-transform duration-500 ease-in-out"
                                        :style="`transform: translateX(-${activeSlide * 100}%)`">
                                        <div class="p-3 min-w-full">
                                            <x-tables.dinamic-table class="mb-6" title="Response" :array="[]" x-bind:array="selectedPromo.response" />
                                        </div>
                                        <div class="p-3 min-w-full">
                                            <x-tables.dinamic-table class="mb-6" title="Response: Data" :array="[]" x-bind:array="selectedPromo.responseData" />
                                        </div>
                                        <div class="p-3 min-w-full">
                                            <x-tables.dinamic-table title="Response: Error" :array="[]" x-bind:array="selectedPromo.responseError" />
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-center mt-4 space-x-2">
                                    <template x-for="i in slides" :key="i">
                                        <button @click="activeSlide = i - 1; clearInterval(timer)"
                                            class="w-3 h-3 rounded-full transition-colors"
                                            :class="activeSlide === i - 1 ? 'bg-gray-800' : 'bg-gray-400'">
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </section>

                        <section>
                            <div class="flex flex-row">
                                <div class="w-full px-2 mb-4">
                                    <div class="bg-white shadow-xl rounded-2xl p-4">
                                        <x-tables.request-method-archivos-table title="Archivos" :archivos="[]" x-bind:archivos="selectedPromo.archivos" />
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>

                <div class="flex flex-row justify-end px-6 py-4 bg-gray-100 text-end">
                    <x-secondary-button @click="closePromoModal()">
                        Cerrar
                    </x-secondary-button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>