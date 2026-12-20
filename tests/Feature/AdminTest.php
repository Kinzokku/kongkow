<?php

namespace Tests\Feature;

use App\Models\Amenity;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_pages_open(): void
    {
        foreach (['admin.dashboard', 'admin.amenities.index', 'admin.users.index', 'admin.venues.index', 'admin.bookings.index'] as $route) {
            $this->actingAs($this->admin)->get(route($route))->assertOk();
        }
    }

    public function test_admin_crud_amenity(): void
    {
        $this->actingAs($this->admin)->post(route('admin.amenities.store'), ['name' => 'AC'])
            ->assertRedirect(route('admin.amenities.index'));
        $amenity = Amenity::where('name', 'AC')->firstOrFail();

        $this->put(route('admin.amenities.update', $amenity), ['name' => 'Full AC']);
        $this->assertSame('Full AC', $amenity->fresh()->name);

        $this->delete(route('admin.amenities.destroy', $amenity));
        $this->assertModelMissing($amenity);
    }

    public function test_amenity_validation(): void
    {
        Amenity::create(['name' => 'Parkir']);

        $this->actingAs($this->admin)->post(route('admin.amenities.store'), ['name' => ''])->assertSessionHasErrors('name');
        $this->post(route('admin.amenities.store'), ['name' => 'Parkir'])->assertSessionHasErrors('name');
    }

    public function test_admin_creates_user_with_role(): void
    {
        $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => 'Host Baru', 'email' => 'hostbaru@test.com', 'phone' => '0812',
            'password' => 'password123', 'role' => 'host', 'is_active' => '1',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', ['email' => 'hostbaru@test.com', 'role' => 'host']);
    }

    public function test_admin_deactivates_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin)->put(route('admin.users.update', $user), [
            'name' => $user->name, 'email' => $user->email, 'phone' => $user->phone,
            'role' => 'player', // is_active tidak dicentang
        ]);

        $this->assertFalse($user->fresh()->is_active);
    }

    public function test_user_page_only_manages_players_and_hosts(): void
    {
        $otherAdmin = User::factory()->admin()->create(['name' => 'Admin Lain']);

        $this->actingAs($this->admin);
        $this->get(route('admin.users.index'))->assertDontSee('Admin Lain');

        // admin tidak bisa diedit / dihapus walau lewat URL langsung
        $this->get(route('admin.users.edit', $otherAdmin))->assertForbidden();
        $this->delete(route('admin.users.destroy', $otherAdmin))->assertForbidden();
        $this->delete(route('admin.users.destroy', $this->admin))->assertForbidden();
        $this->assertModelExists($otherAdmin);

        // tidak bisa membuat admin baru dari form
        $this->post(route('admin.users.store'), [
            'name' => 'Calon Admin', 'email' => 'calon@test.com', 'password' => 'password123', 'role' => 'admin', 'is_active' => '1',
        ])->assertSessionHasErrors('role');
    }

    public function test_admin_approves_venue(): void
    {
        $venue = Venue::factory()->pending()->create();

        $this->actingAs($this->admin)->patch(route('admin.venues.status', $venue), ['status' => 'approved']);

        $this->assertSame('approved', $venue->fresh()->status);
    }

    public function test_user_search_respects_role_filter(): void
    {
        User::factory()->host()->create(['name' => 'Budi Host', 'email' => 'budihost@test.com']);
        User::factory()->create(['name' => 'Budi Pemain']); // player, nama cocok "budi"

        $this->actingAs($this->admin)->get(route('admin.users.index', ['search' => 'budi', 'role' => 'host']))
            ->assertSee('Budi Host')->assertDontSee('Budi Pemain');
    }

    public function test_host_cannot_access_admin(): void
    {
        $this->actingAs(User::factory()->host()->create())
            ->get(route('admin.users.index'))->assertForbidden();
    }
}
