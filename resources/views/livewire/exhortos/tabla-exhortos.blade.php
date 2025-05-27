<div class="max-w-7xl mx-auto">
    {{-- Form Search --}}
    @livewire('exhortos.form-search-exhortos')

    {{-- Pagination --}}
    <div class="px-3 mt-6 mb-6">
        {{ $this->exhortos->links(data: ['scrollTo' => false]) }}
    </div>

    {{-- Exhortos --}}
    <div class="grid grid-cols-1 px-3">
        @forelse($this->exhortos as $exhorto)
        <div
            class="mb-6 bg-white shadow-lg border border-slate-200 rounded-lg w-100 border-l-4 {{ $exhorto->response['success'] ? 'border-l-emerald-500' : 'border-l-red-500' }}">
            {{-- Header --}}
            <div x-data="{ isExpanded: false }" class="divide-y divide-slate-200">
                <div class="flex border-b border-gray-200">
                    <button id="controlsAccordionItemOne" type="button"
                        class="flex w-full items-center justify-between gap-4 p-4 text-left underline-offset-2 focus-visible:underline focus-visible:outline-none"
                        aria-controls="accordionItemOne" @click="isExpanded = ! isExpanded"
                        :class="isExpanded ? 'text-onSurfaceStrong dark:text-onSurfaceDarkStrong font-bold'  : 'text-onSurface dark:text-onSurfaceDark font-medium'"
                        :aria-expanded="isExpanded ? 'true' : 'false'">
                        <span class="text-gray-500 text-sm" :class="isExpanded ? 'font-bold' : 'font-medium'">
                            ID: {{ $exhorto->id }}
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2"
                            stroke="currentColor" class="size-5 shrink-0 transition" aria-hidden="true"
                            :class="isExpanded  ?  'rotate-180'  :  ''">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <a href="{{ route('exhortos.show', $exhorto->id) }}">
                        <button
                            class="w-full h-full p-3 text-center text-teal-600 hover:text-teal-800 border-s border-gray-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path
                                    d="M10 3c-5 0-9 5-9 7s4 7 9 7 9-5 9-7-4-7-9-7zm0 12c-2.5 0-4.5-3-4.5-5s2-5 4.5-5 4.5 3 4.5 5-2 5-4.5 5zm0-8a2 2 0 100 4 2 2 0 000-4z" />
                            </svg>
                        </button>
                    </a>
                </div>
                <div x-cloak x-show="isExpanded" id="accordionItemOne" role="region"
                    aria-labelledby="controlsAccordionItemOne" x-collapse>
                    {{-- Datos Generales --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4">
                        {{-- exhortoOrigenId --}}
                        <div class="pb-2">
                            <h3 class="pb-2 font-medium">Exhorto Origen ID</h3>
                            <p class="text-sm text-gray-500">
                                {{ $exhorto->request['exhortoOrigenId'] }}
                            </p>
                        </div>
                        {{-- juzgadoOrigenNombre --}}
                        <div class="pb-2">
                            <h3 class="pb-2 font-medium">Juzgado Origen</h3>
                            <p class="text-sm text-gray-500">
                                {{ $exhorto->request['juzgadoOrigenNombre'] }}
                            </p>
                        </div>
                        {{-- numeroExpedienteOrigen --}}
                        <div class="pb-2">
                            <h3 class="pb-2 font-medium">Número Expediente Origen</h3>
                            <p class="text-sm text-gray-500">
                                {{ $exhorto->request['numeroExpedienteOrigen'] }}
                            </p>
                        </div>
                    </div>

                    {{-- Promoventes --}}
                    @if(isset($exhorto->request['promoventes']))
                    <div class="flex flex-col p-4">
                        <x-tables.promoventes-index-table :promoventes="$exhorto->request['promoventes']" />
                    </div>
                    @endif
                </div>
            </div>

            {{-- Body --}}
            <div class="grid grid-cols-3 md:grid-cols-5 gap-4 p-4">
                {{-- De --}}
                <div class="pb-2">
                    <h3 class="pb-2 font-medium">De</h3>
                    <p class="text-sm text-gray-500">
                        @if($exhorto->type == 'receive')
                        {{ $exhorto->fromEstado->name }}
                        @else
                        {{ $exhorto->fromService->name }}
                        @endif
                    </p>
                </div>
                {{-- Para --}}
                <div class="pb-2">
                    <h3 class="pb-2 font-medium">Para</h3>
                    <p class="text-sm text-gray-500">
                        @if($exhorto->type == 'receive')
                        {{ $exhorto->toService->name }}
                        @else
                        {{ $exhorto->toEstado->name }}
                        @endif
                    </p>
                </div>
                {{-- Fecha --}}
                <div class="pb-2">
                    <h3 class="pb-2 font-medium">Fecha Registro</h3>
                    <p class="text-sm text-gray-500">
                        {{
                        $exhorto->created_at->format('d-m-Y H:i:s')
                        }}
                    </p>
                </div>
                {{-- Archivos --}}
                <div class="pb-2">
                    <h3 class="pb-2 font-medium">Archivos</h3>
                    <p class="text-sm text-gray-500">
                        @if($exhorto->archivos()->count() === 0)
                        <span class="px-2 font-semibold rounded-md bg-red-100 text-red-800">
                            {{ $exhorto->archivos()->count() }} / {{count($exhorto->request['archivos'])}}
                        </span>
                        @elseif($exhorto->archivos()->count() != count($exhorto->request['archivos']))
                        <span class="px-2 font-semibold rounded-md bg-yellow-100 text-yellow-800">
                            {{ $exhorto->archivos()->count() }} / {{count($exhorto->request['archivos'])}}
                        </span>
                        @else
                        <span class="px-2 font-semibold rounded-md bg-green-100 text-green-800">
                            {{ $exhorto->archivos()->count() }} / {{count($exhorto->request['archivos'])}}
                        </span>
                        @endif

                    </p>
                </div>
                {{-- Respuesta --}}
                <div class="pb-2">
                    <h3 class="pb-2 font-medium">Respuesta</h3>
                    <p class="text-sm text-gray-500">
                        @if($exhorto->respuestas()->count() > 0)
                        <span class="px-2 font-semibold rounded-md bg-green-100 text-green-800">
                            Exhorto Respondido
                        </span>
                        @else
                        <span class="px-2 font-semibold rounded-md bg-yellow-100 text-yellow-800">
                            Respuesta Pendiente
                        </span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
        @empty
        <div class="mt-6 bg-white shadow-lg border border-slate-200 rounded-lg w-100">
            <div class="p-4">
                <div class="text-gray-500 text-base font-semibold">
                    No se encontraron exhortos
                </div>
                <div class="text-sm text-gray-400 mt-2">
                    Intenta ajustar los filtros o vuelve a intentarlo más tarde.
                </div>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="px-3 mt-6 mb-6">
        {{ $this->exhortos->links(data: ['scrollTo' => false]) }}
    </div>
</div>