<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class EnsureUserIsActiveTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_existing_session_is_terminated_after_user_is_deactivated(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('home'));

        $user->update(['status' => 'inactive']);
        $this->app['auth']->forgetGuards();

        $response = $this->get(route('loans.index'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'Tu cuenta está inactiva. Contacta al administrador.');
        $this->assertGuest();
    }

    public function test_active_user_can_continue_to_access_protected_pages(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('loans.index'));

        $response->assertOk();
        $this->assertAuthenticatedAs($user);
    }
}
