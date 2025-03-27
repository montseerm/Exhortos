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
                        <div class="flex flex-col md:flex-row gap-4 md:gap-12 justify-between p-2">
                            <div class="w-full">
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
                            <div class="w-full">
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
                        <div class="flex flex-col md:flex-row gap-4 md:gap-12 justify-between p-2">
                            {{-- Tipo de Exhorto --}}
                            <div class="w-full">
                                <div
                                    class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                                    <label for="type">
                                        Tipo de Exhorto
                                    </label>
                                </div>
                                <div>
                                    <select wire:model.live="type"
                                        class="mt-2 md:mt-4 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option selected value="">Cualquiera</option>
                                        <option value="send">Enviado</option>
                                        <option value="receive">Recibido</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Fecha --}}
                            <div class="w-full">
                                <div
                                    class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                                    <label for="type">
                                        Fecha
                                    </label>
                                </div>
                                <div>
                                    <input wire:model.live="date"
                                        class="mt-2 md:mt-4 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                        type="date">
                                </div>
                            </div>

                            {{-- Estatus --}}
                            <div class="w-full">
                                <div
                                    class="text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                                    <label for="type">
                                        Estatus
                                    </label>
                                </div>
                                <div>
                                    <select wire:model.live="status"
                                        class="mt-2 md:mt-4 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                        <option selected value="">Cualquiera</option>
                                        <option value="success">Éxito</option>
                                        <option value="error">Error</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- Botón Buscar --}}
                        <div class="flex justify-end">
                            <button wire:click="search"
                                class="bg-teal-700 hover:bg-teal-800 text-white font-bold py-2 px-4 rounded mt-4">
                                Buscar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>