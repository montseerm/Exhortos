<div>
    <!-- Botón para abrir el modal -->
    <button wire:click="openModal"
        class="w-14 h-8 p-3 text-center text-white transition bg-teal-700 rounded-full shadow ripple hover:shadow-lg hover:bg-teal-600 focus:outline-none flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path
                d="M10 3c-5 0-9 5-9 7s4 7 9 7 9-5 9-7-4-7-9-7zm0 12c-2.5 0-4.5-3-4.5-5s2-5 4.5-5 4.5 3 4.5 5-2 5-4.5 5zm0-8a2 2 0 100 4 2 2 0 000-4z" />
        </svg>
    </button>

    <!-- Modal -->
    <x-dialog-modal wire:model="showModal">
        <x-slot name="title">
            {{-- Información de la respuesta --}}
        </x-slot>

        <x-slot name="content">
            <section class="border-b-4 mb-4 border-teal-600">
                <x-tables.dinamic-table title="Request" :array="$request" />
            </section>

            <section class="border-b-4 pb-4 mb-4 border-teal-600">
                <div x-data="{ activeSlide: 0, slides: 3, timer: null }"
                    x-init="timer = setInterval(() => activeSlide = (activeSlide + 1) % slides, 3000)"
                    class="relative group">

                    <!-- Contenedor del slider -->
                    <div class="relative overflow-hidden rounded-lg shadow-xl">
                        <div class="flex transition-transform duration-500 ease-in-out"
                            :style="`transform: translateX(-${activeSlide * 100}%)`">
                            <div class="p-3 min-w-full">
                                <x-tables.dinamic-table class="mb-6" title="Response" :array="$response" />
                            </div>
                            <div class="p-3 min-w-full">
                                <x-tables.dinamic-table class="mb-6" title="Response: Data" :array="$responseData" />
                            </div>
                            <div class="p-3 min-w-full">
                                <x-tables.dinamic-table title="Response: Error" :array="$responseError" />
                            </div>
                        </div>
                    </div>

                    <!-- Contenedor de botones debajo del slider -->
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
                            <x-tables.request-method-archivos-table title="Archivos" :archivos="$respuesta->archivos" />
                        </div>
                    </div>
                </div>
            </section>
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="closeModal">
                Cerrar
            </x-secondary-button>
        </x-slot>
    </x-dialog-modal>
</div>