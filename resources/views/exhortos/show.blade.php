<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Exhortos') }}</h2>
    </x-slot>

    {{-- De - Para --}}
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="w-full px-3 mb-6">
                <div class="relative flex flex-col min-w-0 break-words shadow-xl border-r-4 border-teal-700 p-4">
                    <div class="flex items-center justify-between pb-3">
                        <h2 class="text-xl tracking-wider text-gray-900 font-sans font-semibold leading-normal uppercase">De:</h2>
                        <span class="text-gray-500 text-sm">ID: {{ $exhorto->type == 'receive' ? $exhorto->fromEstado->id : $exhorto->fromService->id }}</span>
                    </div>
                    <p class="mb-0 font-sans leading-normal uppercase text-sm">{{ $exhorto->type == 'receive' ? $exhorto->fromEstado->name : $exhorto->fromService->name }}</p>
                </div>
            </div>

            <div class="w-full px-3 mb-6">
                <div class="relative flex flex-col min-w-0 break-words shadow-xl border-r-4 border-teal-700 p-4">
                    <div class="flex items-center justify-between pb-3">
                        <h2 class="text-xl tracking-wider text-gray-900 font-sans font-semibold leading-normal uppercase">Para:</h2>
                        <span class="text-gray-500 text-sm">ID: {{ $exhorto->type == 'receive' ? $exhorto->toService->id : $exhorto->toEstado->id }}</span>
                    </div>
                    <p class="mb-0 font-sans leading-normal uppercase text-sm">{{ $exhorto->type == 'receive' ? $exhorto->toService->name : $exhorto->toEstado->name }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Acordeones de Procesos --}}
    <div class="max-w-7xl mx-auto space-y-4 px-3 mb-6">
        {{-- Registrar Exhorto --}}
        <div x-data="{ openAcc: false }" class="divide-y divide-slate-300">
            <button type="button" @click="openAcc = !openAcc" :aria-expanded="openAcc ? 'true' : 'false'"
                class="flex w-full items-center justify-between gap-4 bg-teal-700 p-4 text-left hover:bg-teal-800 focus:outline-none text-white shadow-xl"
                :class="openAcc ? 'rounded-t-lg font-bold' : 'rounded-lg font-medium'">
                <span class="text-lg tracking-wider">Registrar Exhorto</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke="currentColor"
                    class="size-5 shrink-0 transition" :class="openAcc ? 'rotate-180' : ''">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div x-cloak x-show="openAcc" x-collapse>
                <div class="bg-white shadow-xl rounded-b-lg p-4 space-y-6">
                    <div class="flex flex-col md:flex-row justify-between gap-2 pb-2 text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                        <span>Método: Registrar Exhorto</span>
                        <span class="text-gray-500">ID: {{ $exhorto->id }}</span>
                    </div>

                    <div class="flex flex-col md:flex-row gap-4">
                        <div class="w-full md:w-1/2 bg-white shadow-xl rounded-2xl p-4">
                            <x-tables.dinamic-table title="Request" :array="$exhorto->request ?? []" />
                        </div>
                        <div class="w-full md:w-1/2 flex flex-col gap-4">
                            <div class="bg-white shadow-xl rounded-2xl p-4"><x-tables.dinamic-table title="Response" :array="$exhorto->response ?? []" /></div>
                            <div class="bg-white shadow-xl rounded-2xl p-4"><x-tables.dinamic-table title="Response: Errors" :array="$exhorto->response['errors'] ?? []" /></div>
                            <div class="bg-white shadow-xl rounded-2xl p-4"><x-tables.dinamic-table title="Response: Data" :array="$exhorto->response['data'] ?? []" /></div>
                        </div>
                    </div>

                    @if(isset($exhorto->request['partes']))
                        <div class="bg-white shadow-xl rounded-2xl p-4"><x-tables.partes-table title="Request: Partes" :partes="$exhorto->request['partes']" /></div>
                    @endif
                    @if(isset($exhorto->request['promoventes']))
                        <div class="bg-white shadow-xl rounded-2xl p-4"><x-tables.partes-table title="Request: Promoventes" :partes="$exhorto->request['promoventes']" /></div>
                    @endif

                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.request-archivos-table title="Request: Archivos" :archivos="$exhorto->request['archivos'] ?? []" />
                    </div>

                    <div class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600 pb-1">
                        Método: Registrar Exhorto Archivo
                    </div>

                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.request-method-archivos-table title="Request: Archivos" :archivos="$exhorto->archivos ?? []" />
                    </div>
                </div>
            </div>
        </div>

        {{-- Respuesta Exhorto --}}
        <div x-data="{ openAcc: false }" class="divide-y divide-slate-300">
            <button type="button" @click="openAcc = !openAcc" :aria-expanded="openAcc ? 'true' : 'false'"
                class="flex w-full items-center justify-between gap-4 bg-teal-700 p-4 text-left hover:bg-teal-800 focus:outline-none text-white shadow-xl"
                :class="openAcc ? 'rounded-t-lg font-bold' : 'rounded-lg font-medium'">
                <span class="text-lg tracking-wider">Respuesta Exhorto</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke="currentColor"
                    class="size-5 shrink-0 transition" :class="openAcc ? 'rotate-180' : ''">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
            <div x-cloak x-show="openAcc" x-collapse>
                <div class="bg-white shadow-xl rounded-b-lg p-4 space-y-4">
                    <div class="flex flex-col md:flex-row justify-between gap-2 pb-2 text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                        <span>Método: Respuesta Exhorto</span>
                        <span class="text-gray-500">ID: {{ $exhorto->id }}</span>
                    </div>
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.respuestas-table title="Request" :respuestas="$exhorto->respuestas ?? []" />
                    </div>
                </div>
            </div>
        </div>

        {{-- Actualizaciones Exhorto --}}
        <div x-data="{ openAcc: false }" class="divide-y divide-slate-300">
            <button type="button" @click="openAcc = !openAcc" :aria-expanded="openAcc ? 'true' : 'false'"
                class="flex w-full items-center justify-between gap-4 bg-teal-700 p-4 text-left hover:bg-teal-800 focus:outline-none text-white shadow-xl"
                :class="openAcc ? 'rounded-t-lg font-bold' : 'rounded-lg font-medium'">
                <span class="text-lg tracking-wider">Actualizacion Exhorto</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke="currentColor"
                    class="size-5 shrink-0 transition" :class="openAcc ? 'rotate-180' : ''">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>
            <div x-cloak x-show="openAcc" x-collapse>
                <div class="bg-white shadow-xl rounded-b-lg p-4 space-y-4">
                    <div class="flex flex-col md:flex-row justify-between gap-2 pb-2 text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                        <span>Método: Actualizar Exhorto</span>
                        <span class="text-gray-500">ID: {{ $exhorto->id }}</span>
                    </div>
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        <x-tables.actualizaciones-table title="Request" :actualizaciones="$exhorto->actualizaciones ?? []" />
                    </div>
                </div>
            </div>
        </div>

        {{-- Promoción Exhorto --}}
        <div
            x-data="{
                openAcc: false,
                showPromoModal: false,
                showRespuestaModal: false,
                showArchivoModal: false,
                detalleRespuesta: null,
                detalleArchivo: null,
                selectedPromo: { id: '', request: {}, response: {}, responseData: {}, responseError: {}, archivos: [], respuestas: [] },
                openPromoModal(promo) {
                    this.selectedPromo = {
                        id: promo?.id ?? '',
                        request: promo?.request ?? {},
                        response: promo?.response ?? {},
                        responseData: promo?.responseData ?? {},
                        responseError: promo?.responseError ?? {},
                        archivos: promo?.archivos ?? [],
                        respuestas: promo?.respuestas ?? []
                    };
                    this.showRespuestaModal = false;
                    this.showArchivoModal = false;
                    this.detalleRespuesta = null;
                    this.detalleArchivo = null;
                    this.showPromoModal = true;
                },
                openRespuestaModal(resp) {
                    this.detalleRespuesta = resp;
                    this.showRespuestaModal = true;
                },
                openArchivoModal(arch) {
                    this.detalleArchivo = arch;
                    this.showArchivoModal = true;
                },
                closePromoModal() {
                    this.showRespuestaModal = false;
                    this.showArchivoModal = false;
                    this.detalleRespuesta = null;
                    this.detalleArchivo = null;
                    this.showPromoModal = false;
                },
                filasCampoValor(obj) {
                    if (!obj || typeof obj !== 'object') return [];
                    return Object.entries(obj).map(([campo, valor]) => ({
                        campo,
                        valor: Array.isArray(valor) ? 'Array' : (valor !== null && typeof valor === 'object' ? 'Object' : (valor === null || valor === undefined || valor === '' ? '—' : String(valor)))
                    }));
                }
            }"
            @open-promo-modal.window="openPromoModal($event.detail)"
            @keydown.escape.window="showArchivoModal ? (showArchivoModal = false) : (showRespuestaModal ? (showRespuestaModal = false) : closePromoModal())"
            class="divide-y divide-slate-300"
        >
            <button type="button" @click="openAcc = !openAcc" :aria-expanded="openAcc ? 'true' : 'false'"
                class="flex w-full items-center justify-between gap-4 bg-teal-700 p-4 text-left hover:bg-teal-800 focus:outline-none text-white shadow-xl"
                :class="openAcc ? 'rounded-t-lg font-bold' : 'rounded-lg font-medium'">
                <span class="text-lg tracking-wider">Promoción Exhorto</span>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke="currentColor"
                    class="size-5 shrink-0 transition" :class="openAcc ? 'rotate-180' : ''">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div x-cloak x-show="openAcc" x-collapse>
                <div class="bg-white shadow-xl rounded-b-lg p-4 space-y-4">
                    <div class="flex flex-col md:flex-row justify-between gap-2 pb-2 text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                        <span>Método: Promoción Exhorto</span>
                        <span class="text-gray-500">ID: {{ $exhorto->id }}</span>
                    </div>
                    <div class="bg-white shadow-xl rounded-2xl p-4">
                        @include('livewire.exhortos.tabla-promocion-exhorto', [
                            'title' => 'Request',
                            'promociones' => $exhorto->promociones ?? collect(),
                            'respuestas' => $exhorto->respuestas ?? collect(),
                        ])
                    </div>
                </div>
            </div>

            {{-- Modal Principal de Promoción --}}
            <template x-teleport="body">
                <div x-cloak x-show="showPromoModal" class="fixed inset-0 z-[9990] overflow-y-auto px-4 py-6 sm:px-0" role="dialog" aria-modal="true">
                    <div @click="closePromoModal()" class="fixed inset-0 bg-gray-500 opacity-75"></div>

                    <div class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl sm:w-full sm:max-w-3xl sm:mx-auto relative z-10">
                        <div class="px-6 py-4 space-y-4 text-sm text-gray-600">
                            <div class="text-lg font-medium text-gray-900">
                                Detalle de Promoción <span class="text-sm text-gray-500" x-text="selectedPromo.id ? `(${selectedPromo.id})` : ''"></span>
                            </div>

                            <section class="border-b-4 pb-4 border-teal-600">
                                <x-tables.dinamic-table title="Request" :array="[]" x-bind:array="selectedPromo.request" />
                            </section>

                            <section class="border-b-4 pb-4 border-teal-600" x-data="{ activeSlide: 0, slides: 3 }">
                                <div class="overflow-hidden rounded-lg shadow-xl">
                                    <div class="flex transition-transform duration-500 ease-in-out" :style="`transform: translateX(-${activeSlide * 100}%)`">
                                        <div class="p-3 min-w-full"><x-tables.dinamic-table title="Response" :array="[]" x-bind:array="selectedPromo.response" /></div>
                                        <div class="p-3 min-w-full"><x-tables.dinamic-table title="Response: Data" :array="[]" x-bind:array="selectedPromo.responseData" /></div>
                                        <div class="p-3 min-w-full"><x-tables.dinamic-table title="Response: Error" :array="[]" x-bind:array="selectedPromo.responseError" /></div>
                                    </div>
                                </div>
                                <div class="flex justify-center mt-4 space-x-2">
                                    <template x-for="i in slides" :key="i">
                                        <button type="button" @click="activeSlide = i - 1" class="w-3 h-3 rounded-full"
                                            :class="activeSlide === i - 1 ? 'bg-gray-800' : 'bg-gray-400'"></button>
                                    </template>
                                </div>
                            </section>

                            <section class="border-b-4 pb-4 border-teal-600">
                                <div class="bg-white shadow-xl rounded-2xl p-4 space-y-4">
                                    <div class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600 pb-1">
                                        Respuesta Exhorto
                                    </div>
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full divide-y divide-gray-200 text-sm text-left text-gray-700">
                                            <thead class="bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                <tr>
                                                    <th class="py-3 px-4">ID</th>
                                                    <th class="py-3 px-4">exhortoId</th>
                                                    <th class="py-3 px-4">respuestaOrigenId</th>
                                                    <th class="py-3 px-4">Fecha</th>
                                                    <th class="py-3 px-4 text-center">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-200 bg-white">
                                                <template x-for="(resp, idx) in selectedPromo.respuestas" :key="resp.id || idx">
                                                    <tr class="hover:bg-gray-50">
                                                        <td class="py-3 px-4 whitespace-nowrap" x-text="resp.id ?? '—'"></td>
                                                        <td class="py-3 px-4 whitespace-nowrap" x-text="resp.exhortoId ?? '—'"></td>
                                                        <td class="py-3 px-4 whitespace-nowrap" x-text="resp.respuestaOrigenId ?? '—'"></td>
                                                        <td class="py-3 px-4 whitespace-nowrap" x-text="resp.fecha ?? '—'"></td>
                                                        <td class="py-3 px-4 whitespace-nowrap text-center">
                                                            <button type="button" @click="openRespuestaModal(resp)"
                                                                class="w-14 h-8 p-3 text-white transition bg-teal-700 rounded-full shadow hover:bg-teal-600 focus:outline-none inline-flex items-center justify-center"
                                                                title="Visualizar respuesta">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                                    <path d="M10 3c-5 0-9 5-9 7s4 7 9 7 9-5 9-7-4-7-9-7zm0 12c-2.5 0-4.5-3-4.5-5s2-5 4.5-5 4.5 3 4.5 5-2 5-4.5 5zm0-8a2 2 0 100 4 2 2 0 000-4z" />
                                                                </svg>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <tr x-show="!selectedPromo.respuestas?.length">
                                                    <td colspan="5" class="py-4 px-4 text-center text-gray-500">No hay datos para mostrar</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </section>

                            <section>
                                <div class="bg-white shadow-xl rounded-2xl p-4 space-y-4">
                                    <div class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600 pb-1">
                                        Archivos
                                    </div>
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full divide-y divide-gray-200 text-sm text-left text-gray-700">
                                            <thead class="bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                <tr>
                                                    <th class="py-3 px-4">ID</th>
                                                    <th class="py-3 px-4">Nombre</th>
                                                    <th class="py-3 px-4">Tamaño</th>
                                                    <th class="py-3 px-4">Fecha</th>
                                                    <th class="py-3 px-4">Folio Seguimiento</th>
                                                    <th class="py-3 px-4 text-center">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-200 bg-white">
                                                <template x-for="(arch, idx) in selectedPromo.archivos" :key="arch.id || idx">
                                                    <tr class="hover:bg-gray-50">
                                                        <td class="py-3 px-4 whitespace-nowrap" x-text="arch.id ?? '—'"></td>
                                                        <td class="py-3 px-4 whitespace-nowrap" x-text="arch.name ?? arch.nombreArchivo ?? '—'"></td>
                                                        <td class="py-3 px-4 whitespace-nowrap" x-text="arch.size ?? arch.tamano ?? '—'"></td>
                                                        <td class="py-3 px-4 whitespace-nowrap" x-text="arch.fecha ?? arch.fechaHoraRecepcion ?? '—'"></td>
                                                        <td class="py-3 px-4 whitespace-nowrap" x-text="arch.folioSeguimiento ?? '—'"></td>
                                                        <td class="py-3 px-4 whitespace-nowrap text-center">
                                                            <button type="button" @click="openArchivoModal(arch)"
                                                                class="w-14 h-8 p-3 text-white transition bg-teal-700 rounded-full shadow hover:bg-teal-600 focus:outline-none inline-flex items-center justify-center"
                                                                title="Visualizar archivo">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                                    <path d="M10 3c-5 0-9 5-9 7s4 7 9 7 9-5 9-7-4-7-9-7zm0 12c-2.5 0-4.5-3-4.5-5s2-5 4.5-5 4.5 3 4.5 5-2 5-4.5 5zm0-8a2 2 0 100 4 2 2 0 000-4z" />
                                                                </svg>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <tr x-show="!selectedPromo.archivos?.length">
                                                    <td colspan="6" class="py-4 px-4 text-center text-gray-500">No hay datos para mostrar</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </section>
                        </div>

                        <div class="flex justify-end px-6 py-4 bg-gray-100">
                            <x-secondary-button @click="closePromoModal()">Cerrar</x-secondary-button>
                        </div>
                    </div>
                </div>
            </template>

            {{-- Modal: Información de Respuesta Exhorto --}}
            <template x-teleport="body">
                <div x-cloak x-show="showRespuestaModal" class="fixed inset-0 z-[9999] overflow-y-auto px-4 py-6 sm:px-0" role="dialog" aria-modal="true">
                    <div @click="showRespuestaModal = false" class="fixed inset-0 bg-gray-500 opacity-75"></div>

                    <div class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl sm:w-full sm:max-w-3xl sm:mx-auto relative z-10">
                        <div class="px-6 py-4 space-y-4 text-sm text-gray-600">
                            <div class="text-lg font-medium text-gray-900">Información de Respuesta Exhorto</div>

                            <template x-for="bloque in [
                                { titulo: 'Request', datos: detalleRespuesta?.request },
                                { titulo: 'Response', datos: detalleRespuesta?.response },
                                { titulo: 'Response: Data', datos: detalleRespuesta?.responseData },
                                { titulo: 'Response: Error', datos: detalleRespuesta?.responseError }
                            ]" :key="bloque.titulo">
                                <div class="bg-white shadow-xl rounded-2xl p-4 overflow-x-auto">
                                    <div class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600 pb-1 mb-3" x-text="bloque.titulo"></div>
                                    <table class="min-w-full divide-y divide-gray-200 text-sm text-left text-gray-700">
                                        <thead class="bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            <tr>
                                                <th class="py-3 px-4">Campo</th>
                                                <th class="py-3 px-4">Valor</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 bg-white">
                                            <template x-for="(fila, idx) in filasCampoValor(bloque.datos)" :key="idx">
                                                <tr class="hover:bg-gray-50">
                                                    <td class="py-3 px-4 font-medium text-gray-700" x-text="fila.campo"></td>
                                                    <td class="py-3 px-4 text-gray-600" x-text="fila.valor"></td>
                                                </tr>
                                            </template>
                                            <tr x-show="!filasCampoValor(bloque.datos).length">
                                                <td colspan="2" class="py-4 px-4 text-center text-gray-500">No hay datos para mostrar</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </template>
                        </div>

                        <div class="flex justify-end px-6 py-4 bg-gray-100">
                            <x-secondary-button @click="showRespuestaModal = false">Cerrar</x-secondary-button>
                        </div>
                    </div>
                </div>
            </template>

            {{-- Modal: Información del Archivo --}}
            <template x-teleport="body">
                <div x-cloak x-show="showArchivoModal" class="fixed inset-0 z-[9999] overflow-y-auto px-4 py-6 sm:px-0" role="dialog" aria-modal="true">
                    <div @click="showArchivoModal = false" class="fixed inset-0 bg-gray-500 opacity-75"></div>

                    <div class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl sm:w-full sm:max-w-3xl sm:mx-auto relative z-10">
                        <div class="px-6 py-4 space-y-4 text-sm text-gray-600">
                            <div class="text-lg font-medium text-gray-900">Información del Archivo</div>

                            <template x-for="bloque in [
                                { titulo: 'Response', datos: detalleArchivo?.response },
                                { titulo: 'Response: Archivo', datos: detalleArchivo?.responseArchivo },
                                { titulo: 'Response: Acuse', datos: detalleArchivo?.responseAcuse },
                                { titulo: 'Response: Error', datos: detalleArchivo?.responseError }
                            ]" :key="bloque.titulo">
                                <div class="bg-white shadow-xl rounded-2xl p-4 overflow-x-auto">
                                    <div class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600 pb-1 mb-3" x-text="bloque.titulo"></div>
                                    <table class="min-w-full divide-y divide-gray-200 text-sm text-left text-gray-700">
                                        <thead class="bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            <tr>
                                                <th class="py-3 px-4">Campo</th>
                                                <th class="py-3 px-4">Valor</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 bg-white">
                                            <template x-for="(fila, idx) in filasCampoValor(bloque.datos)" :key="idx">
                                                <tr class="hover:bg-gray-50">
                                                    <td class="py-3 px-4 font-medium text-gray-700" x-text="fila.campo"></td>
                                                    <td class="py-3 px-4 text-gray-600" x-text="fila.valor"></td>
                                                </tr>
                                            </template>
                                            <tr x-show="!filasCampoValor(bloque.datos).length">
                                                <td colspan="2" class="py-4 px-4 text-center text-gray-500">No hay datos para mostrar</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </template>
                        </div>

                        <div class="flex justify-end px-6 py-4 bg-gray-100">
                            <x-secondary-button @click="showArchivoModal = false">Cerrar</x-secondary-button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</x-app-layout>
