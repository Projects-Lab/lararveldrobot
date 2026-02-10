<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Cliente') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('clientes.update', $cliente) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="nombre" value="Nombre" />
                            <x-text-input id="nombre" name="nombre" type="text" class="mt-1 block w-full"
                                value="{{ old('nombre', $cliente->nombre) }}" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('nombre')" />
                        </div>

                        <div>
                            <x-input-label for="documento" value="Documento" />
                            <x-text-input id="documento" name="documento" type="text" class="mt-1 block w-full"
                                value="{{ old('documento', $cliente->documento) }}" required />
                            <x-input-error class="mt-2" :messages="$errors->get('documento')" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="telefono" value="Teléfono" />
                                <x-text-input id="telefono" name="telefono" type="text" class="mt-1 block w-full"
                                    value="{{ old('telefono', $cliente->telefono) }}" />
                                <x-input-error class="mt-2" :messages="$errors->get('telefono')" />
                            </div>

                            <div>
                                <x-input-label for="email" value="Email" />
                                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                                    value="{{ old('email', $cliente->email) }}" />
                                <x-input-error class="mt-2" :messages="$errors->get('email')" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="direccion" value="Dirección" />
                            <x-text-input id="direccion" name="direccion" type="text" class="mt-1 block w-full"
                                value="{{ old('direccion', $cliente->direccion) }}" />
                            <x-input-error class="mt-2" :messages="$errors->get('direccion')" />
                        </div>

                        <div>
                            <x-input-label for="estado" value="Estado" />
                            <select id="estado" name="estado"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="1" {{ old('estado', (string)(int)$cliente->estado) == '1' ? 'selected' : '' }}>Activo</option>
                                <option value="0" {{ old('estado', (string)(int)$cliente->estado) == '0' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('estado')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>Actualizar</x-primary-button>
                            <a href="{{ route('clientes.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                                Volver
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>