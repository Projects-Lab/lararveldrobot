<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Cotización') }} {{ $cotizacion->numero }}
            </h2>

            <div class="flex items-center gap-3">
                @if($cotizacion->estado === 'borrador')
                    @can('cotizaciones.editar')
                        <a href="{{ route('cotizaciones.edit', $cotizacion) }}"
                           class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-md text-xs uppercase tracking-widest hover:bg-gray-700">
                            Editar
                        </a>
                    @endcan

                    @can('cotizaciones.aprobar')
                        <form method="POST" action="{{ route('cotizaciones.aprobar', $cotizacion) }}">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-xs uppercase tracking-widest hover:bg-indigo-500"
                                onclick="return confirm('¿Aprobar cotización? Después no podrás editar.')">
                                Aprobar
                            </button>
                        </form>
                    @endcan
                @endif

                <a href="{{ route('cotizaciones.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Volver</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-2">
                        <div class="text-sm text-gray-500">Cliente</div>
                        <div class="font-semibold">{{ $cotizacion->cliente?->nombre }}</div>
                        <div class="text-sm text-gray-600">
                            Documento: {{ $cotizacion->cliente?->documento }}
                        </div>
                    </div>

                    <div>
                        <div class="text-sm text-gray-500">Fecha</div>
                        <div class="font-semibold">{{ optional($cotizacion->fecha)->format('d/m/Y') }}</div>

                        <div class="mt-2 text-sm text-gray-500">Estado</div>
                        <div class="font-semibold">{{ strtoupper($cotizacion->estado) }}</div>
                    </div>

                    <div class="md:col-span-3">
                        <div class="text-sm text-gray-500">Notas</div>
                        <div class="text-gray-800">{{ $cotizacion->notas }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left border-b">
                                <th class="py-2 pr-4">Producto</th>
                                <th class="py-2 pr-4">Descripción</th>
                                <th class="py-2 pr-4">Cantidad</th>
                                <th class="py-2 pr-4">Precio</th>
                                <th class="py-2 pr-4">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cotizacion->items as $item)
                                <tr class="border-b">
                                    <td class="py-2 pr-4">
                                        {{ $item->producto?->nombre }} ({{ $item->producto?->codigo }})
                                    </td>
                                    <td class="py-2 pr-4">{{ $item->descripcion }}</td>
                                    <td class="py-2 pr-4">{{ number_format($item->cantidad, 2) }}</td>
                                    <td class="py-2 pr-4">{{ number_format($item->precio, 2) }}</td>
                                    <td class="py-2 pr-4">{{ number_format($item->total_linea, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4 flex justify-end">
                        <div class="w-full max-w-sm space-y-1 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-semibold">{{ number_format($cotizacion->subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total</span>
                                <span class="font-semibold">{{ number_format($cotizacion->total, 2) }}</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>