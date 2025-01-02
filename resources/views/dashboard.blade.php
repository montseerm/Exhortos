@vite(['resources/js/charts/main.js'])

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="mt-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="sm:rounded-lg">
                <div class="grid grid-cols-2">
                    <div class="w-full max-w-full px-3 mb-6">
                        <div
                            class="relative flex flex-col min-w-0 break-words bg-white shadow-xl rounded-2xl bg-clip-border">
                            <div class="flex-auto p-4">
                                <div class="flex flex-row -mx-3">
                                    <div class="flex-none max-w-full px-3">
                                        <p class="mb-0 font-sans font-semibold leading-normal uppercase text-sm">
                                            Total de Exhortos Enviados:
                                        </p>
                                        <h5 class="mb-2 font-bold">{{$exhortosEnviados}}</h5>
                                        {{-- <div>
                                            <canvas id="exhortosEnviadosChart" width="400" height="200"></canvas>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="w-full max-w-full px-3 mb-6">
                        <div
                            class="relative flex flex-col min-w-0 break-words bg-white shadow-xl rounded-2xl bg-clip-border">
                            <div class="flex-auto p-4">
                                <div class="flex flex-row -mx-3">
                                    <div class="flex-none max-w-full px-3">
                                        <p class="mb-0 font-sans font-semibold leading-normal uppercase text-sm">
                                            Total de Exhortos Recibidos:
                                        </p>
                                        <h5 class="mb-2 font-bold">{{$exhortosRecibidos}}</h5>
                                        {{-- <div>
                                            <canvas id="exhortosRecibidosChart" width="400" height="200"></canvas>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="sm:rounded-lg">
                <div class="grid grid-cols-2">
                    <div class="w-full px-3 mb-6">
                        <div class="bg-white shadow-xl rounded-2xl p-4">
                            <p class="mb-4 font-semibold text-sm uppercase text-center">
                                Exhortos Enviados
                            </p>
                            <div class="grid justify-items-center items-center">
                                <div class="w-[100%] h-[300px] grid justify-items-center items-center">
                                    <canvas id="exhortosEnviadosChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="w-full px-3 mb-6">
                        <div class="bg-white shadow-xl rounded-2xl p-4">
                            <p class="mb-4 font-semibold text-sm uppercase text-center">
                                Exhortos Recibidos
                            </p>
                            <div class="grid justify-items-center items-center">
                                <div class="w-[100%] h-[300px] grid justify-items-center items-center">
                                    <canvas id="exhortosRecibidosChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="sm:rounded-lg">
                <div class="grid grid-cols-1">
                    <div class="w-full px-3 mb-6">
                        <div class="bg-white shadow-xl rounded-2xl p-4">
                            <p class="mb-4 font-semibold text-sm uppercase text-center">
                                Exhortos Enviados por Estado
                            </p>
                            <div class="grid justify-items-center items-center">
                                <div class="w-[100%] h-[100%] grid justify-items-center items-center">
                                    <canvas id="exhortosEnviadosPorEstadoChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="sm:rounded-lg">
                <div class="grid grid-cols-1">
                    <div class="w-full px-3 mb-6">
                        <div class="bg-white shadow-xl rounded-2xl p-4">
                            <p class="mb-4 font-semibold text-sm uppercase text-center">
                                Exhortos Recibidos por Estado
                            </p>
                            <div class="grid justify-items-center items-center">
                                <div class="w-[100%] h-[100%] grid justify-items-center items-center">
                                    <canvas id="exhortosRecibidosPorEstadoChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    const exhortosEnviadosChart = @json($exhortosEnviadosChart);
    const exhortosRecibidosChart = @json($exhortosRecibidosChart);
    const exhortosEnviadosPorEstadoChart = @json($exhortosEnviadosPorEstadoChart);
    const exhortosRecibidosPorEstadoChart = @json($exhortosRecibidosPorEstadoChart);
</script>