<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Clientes') }}
            </h2>

            <a href="{{ route('clientes.create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                Nuevo
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">

                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left border-b">
                                <th class="py-2 pr-4">Nombre</th>
                                <th class="py-2 pr-4">Documento</th>
                                <th class="py-2 pr-4">Teléfono</th>
                                <th class="py-2 pr-4">Email</th>
                                <th class="py-2 pr-4">Estado</th>
                                <th class="py-2 pr-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clientes as $cliente)
                                <tr class="border-b">
                                    <td class="py-2 pr-4">{{ $cliente->nombre }}</td>
                                    <td class="py-2 pr-4">{{ $cliente->documento }}</td>
                                    <td class="py-2 pr-4">{{ $cliente->telefono }}</td>
                                    <td class="py-2 pr-4">{{ $cliente->email }}</td>
                                    <td class="py-2 pr-4">
                                        @if($cliente->estado)
                                            <span class="px-2 py-1 rounded bg-green-100 text-green-800">Activo</span>
                                        @else
                                            <span class="px-2 py-1 rounded bg-red-100 text-red-800">Inactivo</span>
                                        @endif
                                    </td>
                                    <td class="py-2 pr-4">
                                        <a href="{{ route('clientes.edit', $cliente) }}" class="text-indigo-600 hover:underline">Editar</a>

                                        <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ml-3 text-red-600 hover:underline"
                                                onclick="return confirm('¿Eliminar cliente?')">
                                                Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-6 text-center text-gray-500">
                                        No hay clientes.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $clientes->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>