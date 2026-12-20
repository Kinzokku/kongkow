<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function registerData(array $override = []): array
    {
        return array_merge([
            'name' => 'Budi',
            'email' => 'budi@test.com',
            'phone' => '08123456789',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'player',
        ], $override);
    }

    public function test_register_as_player(): void
    {
        $this->post(route('register'), $this->registerData())->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertSame('player', User::first()->role);
    }

    public function test_register_as_host(): void
    {
        $this->post(route('register'), $this->registerData(['role' => 'host']));

        $this->assertSame('host', User::first()->role);
    }

    public function test_register_cannot_choose_admin(): void
    {
        $this->post(route('register'), $this->registerData(['role' => 'admin']))
            ->assertSessionHasErrors('role');

        $this->assertGuest();
    }

    public function test_register_validation(): void
    {
        User::factory()->create(['email' => 'budi@test.com']);

        $this->post(route('register'), $this->registerData([
            'password' => 'short',
            'password_confirmation' => 'beda',
        ]))->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_success(): void
    {
        $user = User::factory()->create();

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->post(route('login'), ['email' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->inactive()->create();

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_inactive_logged_in_user_is_logged_out(): void
    {
        $user = User::factory()->inactive()->create();

        $this->actingAs($user)->get(route('player.dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_player_cannot_open_admin_area(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_dashboard_redirects_by_role(): void
    {
        $this->actingAs(User::factory()->host()->create())
            ->get(route('dashboard'))
            ->assertRedirect(route('host.dashboard'));
    }

    public function test_logout(): void
    {
        $this->actingAs(User::factory()->create())->post(route('logout'));

        $this->assertGuest();
    }
}
