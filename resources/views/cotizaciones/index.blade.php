<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Cotizaciones') }}
            </h2>

            @can('cotizaciones.crear')
                <a href="{{ route('cotizaciones.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                    Nueva
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">

                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left border-b">
                                <th class="py-2 pr-4">Número</th>
                                <th class="py-2 pr-4">Cliente</th>
                                <th class="py-2 pr-4">Fecha</th>
                                <th class="py-2 pr-4">Estado</th>
                                <th class="py-2 pr-4">Total</th>
                                <th class="py-2 pr-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cotizaciones as $cotizacion)
                                <tr class="border-b">
                                    <td class="py-2 pr-4">
                                        <a class="text-indigo-600 hover:underline" href="{{ route('cotizaciones.show', $cotizacion) }}">
                                            {{ $cotizacion->numero }}
                                        </a>
                                    </td>
                                    <td class="py-2 pr-4">{{ $cotizacion->cliente?->nombre }}</td>
                                    <td class="py-2 pr-4">{{ optional($cotizacion->fecha)->format('d/m/Y') }}</td>
                                    <td class="py-2 pr-4">{{ strtoupper($cotizacion->estado) }}</td>
                                    <td class="py-2 pr-4">{{ number_format($cotizacion->total, 2) }}</td>
                                    <td class="py-2 pr-4">
                                        <a href="{{ route('cotizaciones.show', $cotizacion) }}" class="text-gray-700 hover:underline">Ver</a>

                                        @if($cotizacion->estado === 'borrador')
                                            @can('cotizaciones.editar')
                                                <a href="{{ route('cotizaciones.edit', $cotizacion) }}" class="ml-3 text-indigo-600 hover:underline">Editar</a>
                                            @endcan

                                            @can('cotizaciones.eliminar')
                                                <form action="{{ route('cotizaciones.destroy', $cotizacion) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="ml-3 text-red-600 hover:underline"
                                                        onclick="return confirm('¿Eliminar cotización?')">
                                                        Eliminar
                                                    </button>
                                                </form>
                                            @endcan
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-6 text-center text-gray-500">
                                        No hay cotizaciones.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $cotizaciones->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>