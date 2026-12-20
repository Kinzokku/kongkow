<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MahjongTable;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class HostBookingTest extends TestCase
{
    use RefreshDatabase;

    private User $host;
    private MahjongTable $table;

    protected function setUp(): void
    {
        parent::setUp();
        $this->host = User::factory()->host()->create();
        $venue = Venue::factory()->for($this->host, 'host')->create();
        $this->table = MahjongTable::factory()->for($venue)->create();
    }

    private function booking(string $status, array $extra = []): Booking
    {
        return Booking::factory()->for($this->table, 'table')->create(array_merge(['status' => $status], $extra));
    }

    public function test_host_sees_only_own_venue_bookings(): void
    {
        $this->booking('paid', ['code' => 'KGW-MINE01']);
        Booking::factory()->create(['code' => 'KGW-OTHER1']);

        $this->actingAs($this->host)->get(route('host.bookings.index'))
            ->assertOk()->assertSee('KGW-MINE01')->assertDontSee('KGW-OTHER1');
    }

    public function test_host_checks_in_and_completes_paid_booking(): void
    {
        $booking = $this->booking('paid');

        $this->actingAs($this->host)->patch(route('host.bookings.status', $booking), ['status' => 'checked_in']);
        $this->assertSame('checked_in', $booking->fresh()->status);

        $this->patch(route('host.bookings.status', $booking), ['status' => 'completed']);
        $this->assertSame('completed', $booking->fresh()->status);
    }

    public function test_invalid_transition_rejected(): void
    {
        $unpaid = $this->booking('pending_payment');
        $done = $this->booking('completed');

        $this->actingAs($this->host)->patch(route('host.bookings.status', $unpaid), ['status' => 'checked_in'])->assertSessionHas('error');
        $this->patch(route('host.bookings.status', $done), ['status' => 'checked_in'])->assertSessionHas('error');

        $this->assertSame('pending_payment', $unpaid->fresh()->status);
        $this->assertSame('completed', $done->fresh()->status);
    }

    public function test_host_cannot_update_other_venue_booking(): void
    {
        $other = Booking::factory()->create(['status' => 'paid']);

        $this->actingAs($this->host)->patch(route('host.bookings.status', $other), ['status' => 'checked_in'])->assertForbidden();
    }

    public function test_host_dashboard_revenue(): void
    {
        $this->booking('paid', ['total_price' => 100000, 'date' => today()]);
        $this->booking('completed', ['total_price' => 50000, 'date' => today()]);
        $this->booking('pending_payment', ['total_price' => 70000, 'date' => today()]);
        $this->booking('cancelled', ['total_price' => 90000, 'date' => today()]);

        $this->actingAs($this->host)->get(route('host.dashboard'))->assertOk()->assertSee('Rp 150.000');
    }

    public function test_player_dashboard_shows_upcoming_booking(): void
    {
        $player = User::factory()->create();
        $booking = Booking::factory()->for($player)->for($this->table, 'table')->create(['date' => now()->addDay()]);

        $this->actingAs($player)->get(route('player.dashboard'))->assertOk()->assertSee(route('bookings.show', $booking));
    }

    public function test_profile_update(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('profile.edit'))->assertOk();
        $this->put(route('profile.update'), ['name' => 'Nama Baru', 'phone' => '0899'])->assertSessionHas('success');

        $this->assertSame('Nama Baru', $user->fresh()->name);
    }

    public function test_profile_update_requires_current_password_for_new_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name, 'password' => 'passwordbaru', 'password_confirmation' => 'passwordbaru',
            'current_password' => 'salah',
        ])->assertSessionHasErrors('current_password');

        $this->put(route('profile.update'), [
            'name' => $user->name, 'password' => 'passwordbaru', 'password_confirmation' => 'passwordbaru',
            'current_password' => 'password',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('passwordbaru', $user->fresh()->password));
    }
}
