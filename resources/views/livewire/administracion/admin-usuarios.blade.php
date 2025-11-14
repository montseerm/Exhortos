<div class="sm:rounded-lg">
    <div class="grid grid-cols-1">

        <div class="w-full px-3 mb-6">
            @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
            @endif

            <div class="flex w-full items-center justify-between gap-4 bg-teal-700 p-4 text-left underline-offset-2 
            hover:bg-teal-800 focus-visible:bg-teal-800 focus-visible:underline focus-visible:outline-none text-white shadow-xl rounded-t-lg">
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
                        @foreach ($users as $user)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3 border">{{ $user->name }}</td>
                            <td class="p-3 border">{{ $user->email }}</td>

                            <td class="p-3 border">
                                <select class="form-control w-full"
                                    wire:model="selectRol.{{ $user->id }}">
                            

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