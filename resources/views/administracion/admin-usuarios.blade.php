<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Administración') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">
        <div class="sm:rounded-lg">
            <div class="grid grid-cols-1">
                @livewire('administracion.admin-usuarios')
            </div>
        </div>
    </div>
</x-app-layout> 