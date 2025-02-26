<div>
    <h2 class="text-xl mb-4 tracking-wider text-gray-900 pb-3">
        {{ $title }}
    </h2>
    <div class="overflow-x-auto overflow-y-auto">
        <table class="table-auto w-full divide-y divide-gray-200">
            <!-- Encabezado -->
            <thead class="bg-gray-50">
                {{ $header ?? '' }}
            </thead>

            <!-- Cuerpo -->
            <tbody class="text-sm font-medium text-gray-700">
                {{ $body ?? '' }}
            </tbody>
        </table>
    </div>
</div>