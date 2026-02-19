<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Producto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('productos.update', $producto) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="codigo" value="Código" />
                                <x-text-input id="codigo" name="codigo" type="text" class="mt-1 block w-full"
                                    value="{{ old('codigo', $producto->codigo) }}" required autofocus />
                                <x-input-error class="mt-2" :messages="$errors->get('codigo')" />
                            </div>

                            <div>
                                <x-input-label for="unidad" value="Unidad" />
                                <x-text-input id="unidad" name="unidad" type="text" class="mt-1 block w-full"
                                    value="{{ old('unidad', $producto->unidad) }}" />
                                <x-input-error class="mt-2" :messages="$errors->get('unidad')" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="nombre" value="Nombre" />
                            <x-text-input id="nombre" name="nombre" type="text" class="mt-1 block w-full"
                                value="{{ old('nombre', $producto->nombre) }}" required />
                            <x-input-error class="mt-2" :messages="$errors->get('nombre')" />
                        </div>

                        <div>
                            <x-input-label for="descripcion" value="Descripción" />
                            <textarea id="descripcion" name="descripcion"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                rows="4">{{ old('descripcion', $producto->descripcion) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('descripcion')" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="precio" value="Precio" />
                                <x-text-input id="precio" name="precio" type="number" step="0.01" min="0" class="mt-1 block w-full"
                                    value="{{ old('precio', $producto->precio) }}" required />
                                <x-input-error class="mt-2" :messages="$errors->get('precio')" />
                            </div>

                            <div>
                                <x-input-label for="costo" value="Costo" />
                                <x-text-input id="costo" name="costo" type="number" step="0.01" min="0" class="mt-1 block w-full"
                                    value="{{ old('costo', $producto->costo) }}" />
                                <x-input-error class="mt-2" :messages="$errors->get('costo')" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="estado" value="Estado" />
                            <select id="estado" name="estado"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="1" {{ old('estado', (string)(int)$producto->estado) == '1' ? 'selected' : '' }}>Activo</option>
                                <option value="0" {{ old('estado', (string)(int)$producto->estado) == '0' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('estado')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>Actualizar</x-primary-button>
                            <a href="{{ route('productos.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                                Volver
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>