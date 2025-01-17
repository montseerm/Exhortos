<div class="w-full px-3 mb-6">
    <div class="bg-white shadow-xl rounded-2xl p-4 mb-4">
        <div class="flex flex-row gap-12 justify-between p-2 items-end">
            <!-- Tipo -->
            <div class="w-full">
                <div
                    class="mb-3 text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                    <label for="identityType" class="">
                        Tipo
                    </label>
                </div>
                <div>
                    <select wire:model.live="identityType"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                        <option selected value="">Cualquiera</option>
                        <option value="Estado">Estado</option>
                        <option value="Servicio">Servicio</option>
                    </select>
                </div>
            </div>

            <!-- Identidad -->
            <div class="w-full">
                <div
                    class="mb-3 text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                    <label for="idIdentity" class="">
                        Identidad
                    </label>
                </div>
                <div>
                    <select wire:model.live="idIdentity"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                        <option selected value="">Escoge una opción</option>
                        @foreach ($identities as $identity)
                        <option value="{{ $identity->id }}">{{ $identity->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="text-sm text-red-500">@error('idIdentity') {{ $message }} @enderror</div>
            </div>

            <!-- Botón de búsqueda -->
            <div>
                <button wire:click="search"
                    class="bg-teal-700 hover:bg-teal-800 text-white font-bold py-2 px-4 rounded mt-4">
                    Buscar
                </button>
            </div>
        </div>
    </div>

    <div class="bg-white shadow-xl rounded-2xl p-4">

        <h2 class="text-xl mb-4 tracking-wider text-gray-900 pb-3 border-b-2 border-teal-600">Tokens</h2>
        <div class="flex flex-row gap-12 justify-between items-end mb-8">
            <!-- Token API -->
            <div class="w-full">
                <div class="">
                    <label for="tokenAPI" class="leading-7 text-sm text-gray-600">
                        Token API
                    </label>
                </div>
                <div>
                    <input type="text" id="tokenAPI" wire:model.live="tokenAPI"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        placeholder="Token API">
                </div>
                <div class="text-sm text-red-500">@error('tokenAPI') {{ $message }} @enderror</div>
            </div>

            <!-- Token Identidad -->
            <div class="w-full">
                <div class="">
                    <label for="tokenIdentidad" class="leading-7 text-sm text-gray-600">
                        Token Identidad
                    </label>
                </div>
                <div>
                    <input type="text" id="tokenIdentidad" wire:model.live="tokenIdentidad"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        placeholder="Token Identidad">
                </div>
            </div>
        </div>

        <h2 class="text-xl mb-4 tracking-wider text-gray-900 pb-3 border-b-2 border-teal-600">Ligas</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            {{-- Consultar Materias --}}
            <div class="w-full">
                <div class="">
                    <label for="consultar_materias" class="leading-7 text-sm text-gray-600">
                        Consultar Materias
                    </label>
                </div>
                <div>
                    <input type="text" id="consultar_materias" wire:model.live="consultar_materias"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        placeholder="Liga Consultar Materias">
                </div>
            </div>

            {{-- Registrar Exhorto --}}
            <div class="w-full">
                <div class="">
                    <label for="registrar_exhorto" class="leading-7 text-sm text-gray-600">
                        Registrar Exhorto
                    </label>
                </div>
                <div>
                    <input type="text" id="registrar_exhorto" wire:model.live="registrar_exhorto"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        placeholder="Liga Registrar Exhorto">
                </div>
            </div>

            {{-- Archivo Exhorto --}}
            <div class="w-full">
                <div class="">
                    <label for="archivo_exhorto" class="leading-7 text-sm text-gray-600">
                        Registrar Archivo Exhorto
                    </label>
                </div>
                <div>
                    <input type="text" id="archivo_exhorto" wire:model.live="archivo_exhorto"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        placeholder="Liga Registrar Archivo Exhorto">
                </div>
            </div>

            {{-- Consultar Exhorto --}}
            <div class="w-full">
                <div class="">
                    <label for="consultar_exhorto" class="leading-7 text-sm text-gray-600">
                        Consultar Exhorto
                    </label>
                </div>
                <div>
                    <input type="text" id="consultar_exhorto" wire:model.live="consultar_exhorto"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        placeholder="Liga Consultar Exhorto">
                </div>
            </div>

            {{-- Respuesta Exhorto --}}
            <div class="w-full">
                <div class="">
                    <label for="respuesta_exhorto" class="leading-7 text-sm text-gray-600">
                        Respuesta Exhorto
                    </label>
                </div>
                <div>
                    <input type="text" id="respuesta_exhorto" wire:model.live="respuesta_exhorto"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        placeholder="Liga Respuesta Exhorto">
                </div>
            </div>

            {{-- Archivo Respuesta --}}
            <div class="w-full">
                <div class="">
                    <label for="archivo_respuesta" class="leading-7 text-sm text-gray-600">
                        Respuesta Exhorto Archivo
                    </label>
                </div>
                <div>
                    <input type="text" id="archivo_respuesta" wire:model.live="archivo_respuesta"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        placeholder="Liga Respuesta Exhorto Archivo">
                </div>
            </div>

            {{-- Actualizar Exhorto --}}
            <div class="w-full">
                <div class="">
                    <label for="actualizar_exhorto" class="leading-7 text-sm text-gray-600">
                        Registrar Actualizar Exhorto
                    </label>
                </div>
                <div>
                    <input type="text" id="actualizar_exhorto" wire:model.live="actualizar_exhorto"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        placeholder="Liga Actualizar Exhorto">
                </div>
            </div>

            {{-- Promoción Exhorto --}}
            <div class="w-full">
                <div class="">
                    <label for="promocion_exhorto" class="leading-7 text-sm text-gray-600">
                        Registrar Promoción Exhorto
                    </label>
                </div>
                <div>
                    <input type="text" id="promocion_exhorto" wire:model.live="promocion_exhorto"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        placeholder="Liga Registrar Promoción Exhorto">
                </div>
            </div>

            {{-- Archivo Promoción --}}
            <div class="sm:col-span-2">
                <div class="">
                    <label for="archivo_promocion" class="leading-7 text-sm text-gray-600">
                        Registrar Archivo Promoción
                    </label>
                </div>
                <div>
                    <input type="text" id="archivo_promocion" wire:model.live="archivo_promocion"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        placeholder="Liga Registrar Archivo Promoción">
                </div>
            </div>
        </div>

        <div>
            <button wire:click="save" class="bg-teal-700 hover:bg-teal-800 text-white font-bold py-2 px-4 rounded mt-4">
                Guardar
            </button>
        </div>
    </div>
</div>