<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_an_inactive_user(): void
    {
        $admin = $this->createAdminUser();
        $memberRole = Role::query()->create([
            'name' => 'reader',
            'description' => 'Lector de la biblioteca.',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'role_id' => $memberRole->getKey(),
            'name' => 'Daniela Pérez',
            'email' => 'daniela@example.test',
            'password' => 'password-seguro',
            'status' => 'inactive',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'role_id' => $memberRole->getKey(),
            'name' => 'Daniela Pérez',
            'email' => 'daniela@example.test',
            'status' => 'inactive',
        ]);
    }

    public function test_admin_cannot_deactivate_its_own_account(): void
    {
        $admin = $this->createAdminUser();

        $response = $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'role_id' => $admin->role_id,
            'name' => $admin->name,
            'email' => $admin->email,
            'password' => '',
            'status' => 'inactive',
        ]);

        $response->assertInvalid(['user']);
        $this->assertDatabaseHas('users', [
            'id' => $admin->getKey(),
            'status' => 'active',
        ]);
    }

    private function createAdminUser(): User
    {
        $role = Role::query()->create([
            'name' => 'admin',
            'description' => 'Administrador',
        ]);
        $permission = Permission::query()->create([
            'name' => 'users.manage',
            'description' => 'Administrar usuarios.',
        ]);
        $role->permissions()->attach($permission);

        return User::factory()->create(['role_id' => $role->getKey()]);
    }
}
