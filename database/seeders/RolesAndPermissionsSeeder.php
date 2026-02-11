<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'clientes.ver',
            'clientes.crear',
            'clientes.editar',
            'clientes.eliminar',

            'productos.ver',
            'productos.crear',
            'productos.editar',
            'productos.eliminar',

            'cotizaciones.ver',
            'cotizaciones.crear',
            'cotizaciones.editar',
            'cotizaciones.eliminar',
            'cotizaciones.aprobar',

            'cobros.ver',
            'cobros.crear',
            'cobros.editar',
            'cobros.eliminar',
            'cobros.registrar_pago',

            'admin.usuarios.ver',
            'admin.usuarios.asignar_rol',
        ];

        $roles = [
            'admin',
            'ventas',
            'cartera',
            'bodega',
            'gerencia',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions($permissions);

        $adminEmail = env('ADMIN_EMAIL');
        $adminPassword = env('ADMIN_PASSWORD');
        $adminName = env('ADMIN_NAME', 'Administrador');

        if ($adminEmail && $adminPassword) {
            $adminUser = User::firstOrCreate(
                ['email' => $adminEmail],
                ['name' => $adminName, 'password' => Hash::make($adminPassword)]
            );

            $adminUser->assignRole($adminRole);
        }
    }
}
