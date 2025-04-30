<div class="sm:rounded-lg">
    <div class="grid grid-cols-1">
        <div class="w-full px-3 mb-6">
            <div x-data="{ isExpanded: false }" class="divide-y divide-slate-300">
                <button id="controlsAccordionItemOne" type="button"
                    class="flex w-full items-center justify-between gap-4 bg-teal-700 p-4 text-left underline-offset-2 hover:bg-teal-800 focus-visible:bg-teal-800 focus-visible:underline focus-visible:outline-none text-white shadow-xl rounded-t-lg"
                    aria-controls="accordionItemOne" @click="isExpanded = ! isExpanded"
                    :class="isExpanded ? 'text-onSurfaceStrong font-bold'  : 'text-onSurface font-medium'"
                    :aria-expanded="isExpanded ? 'true' : 'false'">
                    Filtros
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke-width="2"
                        stroke="currentColor" class="size-5 shrink-0 transition" aria-hidden="true"
                        :class="isExpanded  ?  'rotate-180'  :  ''">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
                <div x-cloak x-show="isExpanded" id="accordionItemOne" role="region"
                    aria-labelledby="controlsAccordionItemOne" x-collapse>
                    <div class="bg-white shadow-xl rounded-b-lg p-4">
                        {{-- De - Para --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 px-4">
                            {{-- De --}}
                            <div class="md:col-span-1">
                                <div
                                    class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                                    De
                                </div>
                                <div class="flex flex-col md:flex-row py-2 gap-2 md:gap-4">
                                    <div class="w-full">
                                        <label for="identityFrom" class="block mb-2 text-xs font-medium text-gray-500">
                                            Tipo
                                        </label>
                                        <select wire:model.live="identityFrom"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                            <option selected value="">Cualquiera</option>
                                            <option value="Estado">Estado</option>
                                            <option value="Servicio">Servicio</option>
                                        </select>
                                    </div>
                                    <div class="w-full">
                                        <label for="from" class="block mb-2 text-xs font-medium text-gray-500">
                                            Identidad
                                        </label>
                                        <select wire:model.live="from"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                            <option selected value="">Escoge una opción</option>
                                            @foreach ($catalogFrom as $identity)
                                            <option value="{{ $identity->id }}">{{ $identity->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            {{-- Para --}}
                            <div class="md:col-span-1">
                                <div
                                    class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                                    Para
                                </div>
                                <div class="flex flex-col md:flex-row py-2 gap-2 md:gap-4">
                                    <div class="w-full">
                                        <label for="identityTo" class="block mb-2 text-xs font-medium text-gray-500">
                                            Tipo
                                        </label>
                                        <select wire:model.live="identityTo"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                            <option selected value="">Cualquiera</option>
                                            <option value="Estado">Estado</option>
                                            <option value="Servicio">Servicio</option>
                                        </select>
                                    </div>
                                    <div class="w-full">
                                        <label for="to" class="block mb-2 text-xs font-medium text-gray-500">
                                            Identidad
                                        </label>
                                        <select wire:model.live="to"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                            <option selected value="">Escoge una opción</option>
                                            @foreach ($catalogTo as $identity)
                                            <option value="{{ $identity->id }}">{{ $identity->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Tipo de Exhorto - Fecha - Estatus --}}
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 px-4 mt-4">
                            {{-- Fecha --}}
                            <div class="md:col-span-2">
                                <div
                                    class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                                    Fecha
                                </div>
                                <div class="flex flex-col md:flex-row py-2 gap-2 md:gap-4">
                                    <div class="w-full">
                                        <label for="identityTo" class="block mb-2 text-xs font-medium text-gray-500">
                                            Desde
                                        </label>
                                        <input wire:model.live="dateDesde"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                            type="date">
                                    </div>
                                    <div class="w-full">
                                        <label for="to" class="block mb-2 text-xs font-medium text-gray-500">
                                            Hasta
                                        </label>
                                        <input wire:model.live="dateHasta"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                            type="date">
                                    </div>
                                </div>
                            </div>

                            <!-- Tipo de Exhorto -->
                            <div class="md:col-span-1">
                                <div
                                    class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                                    <label for="type">
                                        Tipo de Exhorto
                                    </label>
                                </div>
                                <div class="mt-3 md:mt-8">
                                    <select wire:model.live="type"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option selected value="">Cualquiera</option>
                                        <option value="send">Enviado</option>
                                        <option value="receive">Recibido</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Estatus -->
                            <div class="md:col-span-1">
                                <div
                                    class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                                    <label for="status">
                                        Estatus
                                    </label>
                                </div>
                                <div class="mt-3 md:mt-8">
                                    <select wire:model.live="status"
                                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option selected value="">Cualquiera</option>
                                        <option value="success">Éxito</option>
                                        <option value="error">Error</option>
                                    </select>
                                </div>
                            </div>

                        </div>

                        {{-- Exhorto Origen Id - Juzgado Origen - Número Expediente Origen --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 px-4 mt-8">
                            <!-- Exhorto Origen Id -->
                            <div class="w-full">
                                <div
                                    class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                                    <label for="status">
                                        Exhorto Origen Id
                                    </label>
                                </div>
                                <div class="mt-3 md:mt-8">
                                    <input type="text" id="exhortoOrigenId" wire:model.live="exhortoOrigenId"
                                        class="bg-gray-50 border border-gray-300 text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 w-full p-2.5">
                                </div>
                            </div>

                            <!-- Juzgado Origen -->
                            <div class="w-full">
                                <div
                                    class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                                    <label for="status">
                                        Juzgado Origen
                                    </label>
                                </div>
                                <div class="mt-3 md:mt-8">
                                    <input type="text" id="exhortoOrigenId" wire:model.live="juzgadoOrigenNombre"
                                        class="bg-gray-50 border border-gray-300 text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 w-full p-2.5">
                                </div>
                            </div>

                            <!-- Numero Expediente Origen -->
                            <div class="w-full">
                                <div
                                    class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                                    <label for="status">
                                        Número Expediente Origen
                                    </label>
                                </div>
                                <div class="mt-3 md:mt-8">
                                    <input type="text" id="exhortoOrigenId" wire:model.live="numeroExpedienteOrigen"
                                        class="bg-gray-50 border border-gray-300 text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500 w-full p-2.5">
                                </div>
                            </div>
                        </div>

                        {{-- Botón Buscar --}}
                        <div class="flex justify-end">
                            <button wire:click="search"
                                class="bg-teal-700 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded mt-4 w-full sm:w-auto"
                                wire:loading.attr="disabled" wire:loading.class="bg-teal-700 cursor-not-allowed">
                                <!-- Spinner que aparece cuando el modelo está cargando -->
                                <span wire:loading.remove wire:target="search">
                                    Buscar
                                </span>
                                <span wire:loading wire:target="search">
                                    <svg aria-hidden="true"
                                        class="h-5 w-5 mr-3 inline-block text-teal-700 animate-spin fill-white"
                                        viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                            fill="currentColor" />
                                        <path
                                            d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                            fill="currentFill" />
                                    </svg>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>