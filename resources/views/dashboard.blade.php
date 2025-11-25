@vite(['resources/js/charts/main.js'])

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2> 
    
    </x-slot>

    @livewire('dashboard.dashboard')
</x-app-layout>

<script>
</script>