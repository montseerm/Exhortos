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
            {{-- Información del Archivo --}}
        </x-slot>

        <x-slot name="content">
            {{--
            <x-tables.dinamic-table class="mb-6 border-b-2 border-teal-600" title="Response" :array="$response" />
            <x-tables.dinamic-table class="mb-6 border-b-2 border-teal-600" title="Response: Archivo"
                :array="$responseDataArchivo" />
            <x-tables.dinamic-table class="mb-6 border-b-2 border-teal-600" title="Response: Acuse"
                :array="$responseDataAcuse" />
            <x-tables.dinamic-table title="Response: Error" :array="$responseError" /> --}}
        </x-slot>

        <x-slot name="footer">
            <x-secondary-button wire:click="closeModal">
                Cerrar
            </x-secondary-button>
        </x-slot>
    </x-dialog-modal>
</div>