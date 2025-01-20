<div class="w-full px-3 mb-6">
    <div class="bg-white shadow-xl rounded-2xl p-4 mb-4">
        <div class="flex flex-col md:flex-row gap-6 p-2 items-center">
            <!-- Tipo -->
            <div class="w-full">
                <div
                    class="mb-3 text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                    <label for="identityType">Tipo</label>
                </div>
                <div>
                    <select wire:model.live="identityType"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                        <option selected value="">Cualquiera</option>
                        <option value="Estado">Estado</option>
                        <option value="Servicio">Servicio</option>
                    </select>
                </div>
                <!-- Espacio reservado para errores (en blanco para Tipo) -->
                <div class="text-sm h-5">&nbsp;</div>
            </div>

            <!-- Identidad -->
            <div class="w-full">
                <div
                    class="mb-3 text-left text-sm font-medium text-gray-900 uppercase tracking-wider border-b-2 border-teal-600">
                    <label for="idIdentity">Identidad</label>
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
                <!-- Espacio reservado para errores -->
                <div class="text-sm h-5 text-red-500">
                    @error('idIdentity') {{ $message }} @enderror
                </div>
            </div>

            <!-- Botón de búsqueda -->
            <div class="w-full md:w-auto">
                <button wire:click="search"
                    class="bg-teal-700 hover:bg-teal-800 text-white font-bold py-2 px-4 rounded mt-4 w-full md:w-auto">
                    Buscar
                </button>
            </div>
        </div>

    </div>

    <div class="bg-white shadow-xl rounded-2xl p-4">

        {{-- Tokens --}}
        <h2 class="text-xl mb-4 tracking-wider text-gray-900 pb-3 border-b-2 border-teal-600">Tokens</h2>
        <div class="flex flex-col md:flex-row gap-6 mb-8">
            <!-- Token API -->
            <div class="w-full">
                <div class="flex items-center space-x-2">
                    <!-- Label -->
                    <label for="tokenAPI" class="leading-7 text-sm text-gray-600">
                        Token API
                    </label>
                    <!-- Botón con Popover -->
                    <div class="relative group inline-block">
                        <!-- Botón circular -->
                        <button
                            class="bg-teal-700 text-white w-5 h-5 flex items-center justify-center rounded-full hover:bg-teal-600 transition duration-300 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-teal-400 text-xs"
                            aria-label="Help">
                            ?
                        </button>
                        <!-- Popover -->
                        <div
                            class="opacity-0 invisible group-hover:opacity-100 group-hover:visible absolute left-full top-0 ml-2 w-48 bg-white text-gray-800 border border-gray-300 rounded-lg shadow-lg py-2 z-10 transition-opacity duration-300 ease-in-out text-sm">
                            <p class="px-4 py-2">Token con el que la API se identifica ante un estado o servicio</p>
                        </div>
                    </div>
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
                <div class="flex items-center space-x-2">
                    <!-- Label -->
                    <label for="tokenIdentidad" class="leading-7 text-sm text-gray-600">
                        Token Identidad
                    </label>
                    <!-- Botón con Popover -->
                    <div class="relative group inline-block">
                        <!-- Botón circular -->
                        <button
                            class="bg-teal-700 text-white w-5 h-5 flex items-center justify-center rounded-full hover:bg-teal-600 transition duration-300 ease-in-out transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-teal-400 text-xs"
                            aria-label="Help">
                            ?
                        </button>
                        <!-- Popover -->
                        <div
                            class="opacity-0 invisible group-hover:opacity-100 group-hover:visible absolute left-full top-0 ml-2 w-48 bg-white text-gray-800 border border-gray-300 rounded-lg shadow-lg py-2 z-10 transition-opacity duration-300 ease-in-out text-sm">
                            <p class="px-4 py-2">Token con el que un estado o servicio se identifica ante la API</p>
                        </div>
                    </div>
                </div>

                <div>
                    <input type="text" id="tokenIdentidad" wire:model.live="tokenIdentidad"
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                        placeholder="Token Identidad">
                </div>
            </div>
        </div>

        {{-- Ligas url --}}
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


        <!-- Botón de Guardar -->
        <div class="w-full sm:w-auto mt-3">
            <button wire:click="save"
                class="bg-teal-700 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded mt-4 w-full sm:w-auto"
                wire:loading.attr="disabled" wire:loading.class="bg-teal-700 cursor-not-allowed">
                <!-- Spinner que aparece cuando el modelo está cargando -->
                <span wire:loading.remove wire:target="save">
                    Guardar
                </span>
                <span wire:loading wire:target="save">
                    <svg aria-hidden="true" class="h-5 w-5 mr-3 inline-block text-teal-700 animate-spin fill-white"
                        viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                            fill="currentColor" />
                        <path
                            d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                            fill="currentFill" />
                    </svg>
                    Guardando...
                </span>
            </button>
        </div>
    </div>
</div>