<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché de permisos de Spatie
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. CREAR PERMISOS (Granulares por acción) - Cambiado a 'web'
        $permisos = [
            'ver productos',
            'crear productos',
            'editar productos',
            'eliminar productos',
            'gestionar categorias',
            'verificar alumnos qr',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
        }

        // 2. CREAR ROLES Y ASIGNARLES SUS PERMISOS - Cambiado a 'web'
        $roleAdmin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $roleAdmin->givePermissionTo(Permission::all());

        $roleVendedor = Role::firstOrCreate(['name' => 'estudiante_vendedor', 'guard_name' => 'web']);
        $roleVendedor->givePermissionTo([
            'ver productos',
            'crear productos',
            'editar productos',
            'eliminar productos',
            'verificar alumnos qr',
        ]);

        $roleComprador = Role::firstOrCreate(['name' => 'estudiante_comprador', 'guard_name' => 'web']);
        $roleComprador->givePermissionTo([
            'ver productos',
            'verificar alumnos qr',
        ]);

        // 3. ASIGNAR ROLES A USUARIOS DE PRUEBA
        $admin = User::firstOrCreate(
            ['email' => 'admin@itsch.edu.mx'],
            [
                'name' => 'Administrador ITSCH',
                'password' => Hash::make('password123'),
                'control_number' => '00000001',
                'is_verified_student' => true,
                'verification_qr_code' => 'QR-ADMIN-001',
            ]
        );
        $admin->assignRole($roleAdmin);

        $vendedor = User::firstOrCreate(
            ['email' => '23030101@itsch.edu.mx'],
            [
                'name' => 'Juan Vendedor ITSCH',
                'password' => Hash::make('password123'),
                'control_number' => '23030101',
                'is_verified_student' => true,
                'verification_qr_code' => 'QR-VEND-101',
            ]
        );
        $vendedor->assignRole($roleVendedor);

        $comprador = User::firstOrCreate(
            ['email' => '23030202@itsch.edu.mx'],
            [
                'name' => 'Ana Compradora ITSCH',
                'password' => Hash::make('password123'),
                'control_number' => '23030202',
                'is_verified_student' => true,
                'verification_qr_code' => 'QR-COMP-202',
            ]
        );
        $comprador->assignRole($roleComprador);
    }
}