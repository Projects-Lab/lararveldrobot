<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Administración de Usuarios') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">

                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left border-b">
                                <th class="py-2 pr-4">Nombre</th>
                                <th class="py-2 pr-4">Email</th>
                                <th class="py-2 pr-4">Rol</th>
                                <th class="py-2 pr-4">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                @php
                                    $currentRole = $user->getRoleNames()->first();
                                @endphp

                                <tr class="border-b">
                                    <td class="py-2 pr-4">{{ $user->name }}</td>
                                    <td class="py-2 pr-4">{{ $user->email }}</td>

                                    <td class="py-2 pr-4">
                                        <form method="POST" action="{{ route('admin.users.role', $user) }}" class="flex items-center gap-3">
                                            @csrf
                                            @method('PATCH')

                                            <select name="role"
                                                class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                <option value="" disabled {{ $currentRole ? '' : 'selected' }}>
                                                    Selecciona un rol
                                                </option>

                                                @foreach($roles as $role)
                                                    <option value="{{ $role->name }}" {{ $currentRole === $role->name ? 'selected' : '' }}>
                                                        {{ $role->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <x-primary-button>Guardar</x-primary-button>
                                        </form>

                                        <x-input-error class="mt-2" :messages="$errors->get('role')" />
                                    </td>

                                    <td class="py-2 pr-4 text-gray-500">
                                        ID: {{ $user->id }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-gray-500">
                                        No hay usuarios.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $users->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>