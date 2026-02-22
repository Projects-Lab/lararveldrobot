<aside class="hidden md:flex md:flex-col w-64 bg-white border-r border-gray-200 h-full overflow-y-auto">
    <div class="h-16 flex items-center px-4 border-b border-gray-200">
        <a href="{{ route('dashboard') }}" class="font-semibold text-gray-800">
            {{ config('app.name', 'Sistema') }}
        </a>
    </div>

    <nav class="flex-1 px-3 py-4 space-y-1">
        <a href="{{ route('dashboard') }}"
            class="block px-3 py-2 rounded {{ request()->routeIs('dashboard') ? 'bg-gray-100 font-semibold' : 'hover:bg-gray-50' }}">
            Dashboard
        </a>

        @can('admin.usuarios.ver')
        <a href="{{ route('admin.users.index') }}"
            class="block px-3 py-2 rounded {{ request()->routeIs('admin.users.*') ? 'bg-gray-100 font-semibold' : 'hover:bg-gray-50' }}">
            Usuarios
        </a>
        @endcan

        @can('clientes.ver')
        <a href="{{ route('clientes.index') }}"
            class="block px-3 py-2 rounded {{ request()->routeIs('clientes.*') ? 'bg-gray-100 font-semibold' : 'hover:bg-gray-50' }}">
            Clientes
        </a>
        @endcan

        @can('productos.ver')
        <a href="{{ route('productos.index') }}"
            class="block px-3 py-2 rounded {{ request()->routeIs('productos.*') ? 'bg-gray-100 font-semibold' : 'hover:bg-gray-50' }}">
            Productos
        </a>
        @endcan

        @can('cotizaciones.ver')
        <a href="{{ route('cotizaciones.index') }}"
            class="block px-3 py-2 rounded {{ request()->routeIs('cotizaciones.*') ? 'bg-gray-100 font-semibold' : 'hover:bg-gray-50' }}">
            Cotizaciones
        </a>
        @endcan

        @can('cobros.ver')
        <span class="block px-3 py-2 text-gray-400">Cuentas de cobro (próximamente)</span>
        @endcan
    </nav>

    <div class="p-4 border-t border-gray-200 text-sm text-gray-500">
        {{ Auth::user()->name }}
    </div>
</aside>