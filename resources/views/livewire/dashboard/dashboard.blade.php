<div class="container mx-auto">

    {{-- Búsqueda --}}
    <div class="flex justify-center sm:justify-end mb-12">
        <div class="flex flex-col w-full sm:w-80 px-4">
            <label for="year_selector"
                class="text-left text-sm font-medium text-gray-900 uppercase border-b-2 border-teal-600 mb-2">
                Año
            </label>
            <select wire:model.live="selectedyear" id="year_selector"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-teal-500 focus:border-teal-500">
                @foreach ($years as $year)
                <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Totales - Exhortos Recibidos - Exhortos Enviados --}}
    <div class="grid gap-4 grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-3 justify-between items-center mb-12">

        <div class="grid grid-flow-row sm:col-span-2 md:col-span-2 lg:col-span-1 justify-stretch gap-4 h-full">
            <div class="flex flex-col bg-white shadow-xl rounded-2xl justify-center items-center">
                <p class="mb-2 font-sans font-semibold leading-normal uppercase text-sm">
                    Total de Exhortos Recibidos:
                </p>
                <h2 class="text-3xl font-bold text-teal-600 text-center">
                    {{$this->dashboard['exhortosRecibidos']}}
                </h2>
            </div>

            <div class="flex flex-col bg-white shadow-xl rounded-2xl justify-center items-center">
                <p class="mb-2 font-sans font-semibold leading-normal uppercase text-sm">
                    Total de Exhortos Enviados:
                </p>
                <h2 class="text-3xl font-bold text-teal-600 text-center">
                    {{$this->dashboard['exhortosEnviados']}}
                </h2>
            </div>
        </div>

        <div class="h-full">
            <livewire:dashboard.exhortos-recibidos-chart :year="$selectedyear" />
        </div>

        <div class="h-full">
            <livewire:dashboard.exhortos-enviados-chart :year="$selectedyear" />
        </div>
    </div>

    {{-- Materias Recibidas - Materias Enviadas --}}
    <div class="grid gap-4 grid-cols-1 sm:grid-cols-1 md:grid-cols-2 justify-between items-center mb-12">

        <div class="h-full">
            <livewire:dashboard.materias-recibidas-chart :year="$selectedyear" />
        </div>

        <div class="h-full">
            <livewire:dashboard.materias-recibidas-total-chart :year="$selectedyear" />
        </div>
    </div>

    <div class="grid gap-4 grid-cols-1 justify-between items-center mb-12">
        <div class="h-full">
            <livewire:dashboard.exhortos-por-estado-chart :year="$selectedyear" />
        </div>
    </div>
</div>