<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissionDefinitions = [
            'users.manage' => 'Crear, editar y eliminar usuarios.',
            'roles.manage' => 'Administrar roles y permisos.',
            'categories.manage' => 'Administrar categorías.',
            'books.manage' => 'Administrar libros.',
            'loans.create' => 'Solicitar préstamos.',
            'loans.approve' => 'Aprobar solicitudes de préstamo.',
            'loans.return' => 'Registrar devoluciones.',
            'reports.view' => 'Consultar reportes.',
        ];

        $permissions = collect($permissionDefinitions)->mapWithKeys(
            fn (string $description, string $name): array => [
                $name => Permission::query()->firstOrCreate(
                    ['name' => $name],
                    ['description' => $description],
                ),
            ],
        );

        $roleDefinitions = [
            'admin' => [
                'description' => 'Administrador con acceso a todos los módulos.',
                'permissions' => array_keys($permissionDefinitions),
            ],
            'librarian' => [
                'description' => 'Bibliotecario que administra el catálogo y los préstamos.',
                'permissions' => [
                    'categories.manage',
                    'books.manage',
                    'loans.approve',
                    'loans.return',
                    'reports.view',
                ],
            ],
            'member' => [
                'description' => 'Usuario lector que puede solicitar préstamos.',
                'permissions' => ['loans.create'],
            ],
        ];

        foreach ($roleDefinitions as $name => $definition) {
            $role = Role::query()->firstOrCreate(
                ['name' => $name],
                ['description' => $definition['description']],
            );

            $role->permissions()->sync(
                collect($definition['permissions'])
                    ->map(fn (string $permissionName): int => $permissions[$permissionName]->getKey())
                    ->all(),
            );
        }
    }
}
