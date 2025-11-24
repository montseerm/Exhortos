<div class="sm:rounded-lg">
    <div class="grid grid-cols-1">

        <div class="w-full px-3 mb-6">
            @if (session()->has('message'))
            <div x-data="{ show: true }"
                x-show="show"
                x-init="setTimeout(() => show = false, 3000)"
                class="flex items-center p-4 mb-4 text-green-800 bg-green-100 border border-green-300 rounded-lg shadow"
                role="alert">

                <svg class="w-5 h-5 me-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.707a1 1 0 00-1.414-1.414L9 9.586 7.707 8.293a1 1 0 00-1.414 1.414L9 12.414l4.707-4.707z"
                        clip-rule="evenodd" />
                </svg>

                <span class="text-base font-semibold leading-tight">
                    {{ session('message') }}
                </span>
            </div>
            @endif

            <div class="flex w-full items-center justify-between gap-4 bg-teal-700 p-4 text-left text-white shadow-xl rounded-t-lg">
                <h2 class="text-lg font-semibold">Administración de Usuarios</h2>
            </div>

            <div class="overflow-x-auto bg-white shadow-xl rounded-b-lg">
                <table class="able-auto w-full text-left border-collapse">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="p-3 border">Usuario</th>
                            <th class="p-3 border">Correo</th>
                            <th class="p-3 border">Rol</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($usuarios as $user)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3 border">{{ $user->name }}</td>
                            <td class="p-3 border">{{ $user->email }}</td>

                            <td class="p-3 border">
                                <select class="form-control w-full"
                                    wire:model.change="selectedRoles.{{ $user->id }}">

                                    @foreach ($roles as $role)
                                    <option value="{{ $role->name }}">
                                        {{ $role->name }}
                                    </option>
                                    @endforeach
                                </select>

                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>