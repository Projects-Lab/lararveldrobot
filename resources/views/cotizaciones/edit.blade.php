<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Cotización') }} - {{ $cotizacion->numero }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('cotizaciones.update', $cotizacion) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="md:col-span-2">
                                <x-input-label for="cliente_id" value="Cliente" />
                                <select id="cliente_id" name="cliente_id"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required
                                >
                                    @foreach($clientes as $cliente)
                                        <option value="{{ $cliente->id }}"
                                            {{ (string)old('cliente_id', $cotizacion->cliente_id) === (string)$cliente->id ? 'selected' : '' }}>
                                            {{ $cliente->nombre }} ({{ $cliente->documento }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('cliente_id')" />
                            </div>

                            <div>
                                <x-input-label for="fecha" value="Fecha" />
                                <x-text-input
                                    id="fecha"
                                    name="fecha"
                                    type="date"
                                    class="mt-1 block w-full"
                                    value="{{ old('fecha', optional($cotizacion->fecha)->toDateString()) }}"
                                    required
                                />
                                <x-input-error class="mt-2" :messages="$errors->get('fecha')" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="notas" value="Notas" />
                            <textarea
                                id="notas"
                                name="notas"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                rows="3"
                            >{{ old('notas', $cotizacion->notas) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('notas')" />
                        </div>

                        <div class="border rounded-md">
                            <div class="p-4 flex items-center justify-between">
                                <div class="font-semibold">Items</div>
                                <button type="button" id="add-item"
                                    class="inline-flex items-center px-3 py-2 bg-gray-800 text-white rounded-md text-xs uppercase tracking-widest hover:bg-gray-700">
                                    Agregar item
                                </button>
                            </div>

                            <div class="p-4 overflow-x-auto">
                                <table class="min-w-full text-sm">
                                    <thead>
                                        <tr class="text-left border-b">
                                            <th class="py-2 pr-4">Producto</th>
                                            <th class="py-2 pr-4">Descripción</th>
                                            <th class="py-2 pr-4">Cantidad</th>
                                            <th class="py-2 pr-4">Precio</th>
                                            <th class="py-2 pr-4">Acción</th>
                                        </tr>
                                    </thead>

                                    <tbody id="items-body">
                                        @php
                                            $oldProducto = old('producto_id');
                                            $oldDesc = old('descripcion');
                                            $oldCant = old('cantidad');
                                            $oldPrecio = old('precio');

                                            if (is_array($oldProducto)) {
                                                $rows = count($oldProducto);
                                                $items = [];
                                                for ($i = 0; $i < $rows; $i++) {
                                                    $items[] = [
                                                        'producto_id' => $oldProducto[$i] ?? '',
                                                        'descripcion' => $oldDesc[$i] ?? '',
                                                        'cantidad' => $oldCant[$i] ?? 1,
                                                        'precio' => $oldPrecio[$i] ?? 0,
                                                    ];
                                                }
                                            } else {
                                                $items = $cotizacion->items->map(fn ($it) => [
                                                    'producto_id' => $it->producto_id,
                                                    'descripcion' => $it->descripcion,
                                                    'cantidad' => $it->cantidad,
                                                    'precio' => $it->precio,
                                                ])->toArray();

                                                if (count($items) === 0) {
                                                    $items = [[
                                                        'producto_id' => '',
                                                        'descripcion' => '',
                                                        'cantidad' => 1,
                                                        'precio' => 0,
                                                    ]];
                                                }
                                            }
                                        @endphp

                                        @foreach($items as $it)
                                            <tr class="border-b item-row">
                                                <td class="py-2 pr-4">
                                                    <select name="producto_id[]"
                                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                        required
                                                    >
                                                        <option value="" disabled {{ empty($it['producto_id']) ? 'selected' : '' }}>Selecciona</option>
                                                        @foreach($productos as $producto)
                                                            <option value="{{ $producto->id }}"
                                                                {{ (string)$it['producto_id'] === (string)$producto->id ? 'selected' : '' }}>
                                                                {{ $producto->nombre }} ({{ $producto->codigo }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>

                                                <td class="py-2 pr-4">
                                                    <input type="text" name="descripcion[]"
                                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                        maxlength="255"
                                                        value="{{ $it['descripcion'] ?? '' }}"
                                                    />
                                                </td>

                                                <td class="py-2 pr-4">
                                                    <input type="number" name="cantidad[]"
                                                        step="0.01" min="0.01" required
                                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                        value="{{ $it['cantidad'] ?? 1 }}"
                                                    />
                                                </td>

                                                <td class="py-2 pr-4">
                                                    <input type="number" name="precio[]"
                                                        step="0.01" min="0" required
                                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                        value="{{ $it['precio'] ?? 0 }}"
                                                    />
                                                </td>

                                                <td class="py-2 pr-4">
                                                    <button type="button" class="text-red-600 hover:underline remove-item">Quitar</button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <x-input-error class="mt-2" :messages="$errors->get('producto_id')" />
                                <x-input-error class="mt-2" :messages="$errors->get('cantidad')" />
                                <x-input-error class="mt-2" :messages="$errors->get('precio')" />
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>Actualizar</x-primary-button>
                            <a href="{{ route('cotizaciones.show', $cotizacion) }}" class="text-sm text-gray-600 hover:text-gray-900">
                                Volver
                            </a>
                        </div>
                    </form>

                    <template id="row-template">
                        <tr class="border-b item-row">
                            <td class="py-2 pr-4">
                                <select name="producto_id[]"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required
                                >
                                    <option value="" disabled selected>Selecciona</option>
                                    @foreach($productos as $producto)
                                        <option value="{{ $producto->id }}">{{ $producto->nombre }} ({{ $producto->codigo }})</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="py-2 pr-4">
                                <input type="text" name="descripcion[]"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    maxlength="255"
                                />
                            </td>
                            <td class="py-2 pr-4">
                                <input type="number" name="cantidad[]"
                                    step="0.01" min="0.01" required value="1"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                />
                            </td>
                            <td class="py-2 pr-4">
                                <input type="number" name="precio[]"
                                    step="0.01" min="0" required value="0"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                />
                            </td>
                            <td class="py-2 pr-4">
                                <button type="button" class="text-red-600 hover:underline remove-item">Quitar</button>
                            </td>
                        </tr>
                    </template>

                    <script>
                        (function () {
                            const body = document.getElementById('items-body');
                            const addBtn = document.getElementById('add-item');
                            const tpl = document.getElementById('row-template');

                            function addRow() {
                                const frag = tpl.content.cloneNode(true);
                                body.appendChild(frag);
                            }

                            body.addEventListener('click', function (e) {
                                if (e.target && e.target.classList.contains('remove-item')) {
                                    const row = e.target.closest('tr');
                                    row.remove();

                                    if (body.querySelectorAll('tr').length === 0) {
                                        addRow();
                                    }
                                }
                            });

                            addBtn.addEventListener('click', addRow);
                        })();
                    </script>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>