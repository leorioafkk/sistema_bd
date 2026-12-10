<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RoleControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_role_is_marked_fixed_and_its_edit_endpoint_is_blocked(): void
    {
        $admin = $this->createAdminUser();
        $adminRole = Role::query()->where('name', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.roles.index'));

        $response->assertOk();
        $response->assertSee('Rol fijo: no se puede editar ni eliminar.');
        $response->assertSee('Administrar roles y permisos.');
        $response->assertDontSee('roles.manage');
        $response->assertDontSee(route('admin.roles.edit', $adminRole));

        $this->get(route('admin.roles.edit', $adminRole))
            ->assertRedirect(route('admin.roles.index'))
            ->assertSessionHas('status', 'El rol administrador está protegido y no se puede modificar.');
    }

    public function test_admin_role_name_and_permissions_cannot_be_changed_or_deleted(): void
    {
        $admin = $this->createAdminUser();
        $adminRole = Role::query()->where('name', 'admin')->firstOrFail();
        $permission = Permission::query()->where('name', 'roles.manage')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.roles.update', $adminRole), [
                'name' => 'super-admin',
                'description' => 'Rol actualizado',
                'permission_ids' => [],
            ])
            ->assertRedirect(route('admin.roles.index'))
            ->assertSessionHas('status', 'El rol administrador está protegido y no se puede modificar.');

        $this->assertDatabaseHas('roles', [
            'id' => $adminRole->getKey(),
            'name' => 'admin',
        ]);
        $this->assertDatabaseHas('role_permissions', [
            'role_id' => $adminRole->getKey(),
            'permission_id' => $permission->getKey(),
        ]);

        $this->delete(route('admin.roles.destroy', $adminRole))
            ->assertRedirect(route('admin.roles.index'))
            ->assertSessionHas('status', 'El rol administrador no se puede eliminar.');

        $this->assertDatabaseHas('roles', [
            'id' => $adminRole->getKey(),
            'name' => 'admin',
        ]);
    }

    public function test_admin_can_still_update_a_non_admin_role(): void
    {
        $admin = $this->createAdminUser();
        $role = Role::query()->create([
            'name' => 'assistant',
            'description' => 'Rol inicial',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.roles.update', $role), [
            'name' => 'catalog-assistant',
            'description' => 'Rol actualizado',
            'permission_ids' => [],
        ]);

        $response->assertRedirect(route('admin.roles.index'));
        $this->assertDatabaseHas('roles', [
            'id' => $role->getKey(),
            'name' => 'catalog-assistant',
            'description' => 'Rol actualizado',
        ]);
    }

    public function test_permission_form_shows_descriptions_instead_of_internal_names(): void
    {
        $admin = $this->createAdminUser();
        $role = Role::query()->create(['name' => 'librarian']);
        $permission = Permission::query()->create([
            'name' => 'books.manage',
            'description' => 'Administrar libros.',
        ]);
        $role->permissions()->attach($permission);

        $response = $this->actingAs($admin)->get(route('admin.roles.edit', $role));

        $response->assertOk();
        $response->assertSee('Administrar libros.');
        $response->assertDontSee('books.manage');
    }

    private function createAdminUser(): User
    {
        $role = Role::query()->create([
            'name' => 'admin',
            'description' => 'Administrador',
        ]);
        $permission = Permission::query()->create([
            'name' => 'roles.manage',
            'description' => 'Administrar roles y permisos.',
        ]);
        $role->permissions()->attach($permission);

        return User::factory()->create(['role_id' => $role->getKey()]);
    }
}
