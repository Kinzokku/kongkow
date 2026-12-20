<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlayerPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_only_the_next_booking(): void
    {
        $player = User::factory()->create();
        $bookings = [];
        foreach (range(1, 3) as $i) {
            $bookings[$i] = Booking::factory()->for($player)->create(['date' => now()->addDays($i), 'status' => 'paid']);
        }

        $this->actingAs($player)->get(route('player.dashboard'))
            ->assertOk()
            ->assertSee(route('bookings.show', $bookings[1]))
            ->assertDontSee(route('bookings.show', $bookings[2]))
            ->assertDontSee('jam bermain'); // kartu statistik sudah dihapus
    }

    public function test_dashboard_reminds_unpaid_booking(): void
    {
        $player = User::factory()->create();
        $unpaid = Booking::factory()->for($player)->create(['date' => now()->addDays(5), 'status' => 'pending_payment']);

        $this->actingAs($player)->get(route('player.dashboard'))
            ->assertSee('belum dibayar')
            ->assertSee(route('payments.create', $unpaid));
    }

    public function test_dashboard_works_for_new_player(): void
    {
        $this->actingAs(User::factory()->create())->get(route('player.dashboard'))->assertOk();
    }

    public function test_dashboard_shows_my_play_together_requests(): void
    {
        $player = User::factory()->create();
        $host = User::factory()->create(['name' => 'Budi Pemilik Meja']);
        $booking = Booking::factory()->for($host)->create(['is_open_play' => true, 'status' => 'paid', 'date' => now()->addDay()]);
        $booking->participants()->attach($player->id, ['status' => 'waitlisted']);

        $this->actingAs($player)->get(route('player.dashboard'))
            ->assertSee($booking->table->venue->name)
            ->assertSee(route('open-plays.show', $booking));
    }

    public function test_my_bookings_tabs_filter_by_status(): void
    {
        $player = User::factory()->create();
        Booking::factory()->for($player)->create(['code' => 'KGW-UNPAID', 'status' => 'pending_payment']);
        Booking::factory()->for($player)->create(['code' => 'KGW-PAID01', 'status' => 'paid']);
        Booking::factory()->for($player)->create(['code' => 'KGW-DONE01', 'status' => 'completed']);

        $this->actingAs($player);
        $this->get(route('bookings.index', ['tab' => 'unpaid']))->assertSee('KGW-UNPAID')->assertDontSee('KGW-PAID01')->assertDontSee('KGW-DONE01');
        $this->get(route('bookings.index', ['tab' => 'paid']))->assertSee('KGW-PAID01')->assertDontSee('KGW-UNPAID');
        $this->get(route('bookings.index'))->assertSee('KGW-UNPAID')->assertSee('KGW-DONE01');
    }

    public function test_profile_avatar_upload(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name, 'avatar' => UploadedFile::fake()->image('me.jpg'),
        ])->assertSessionHasNoErrors();

        Storage::disk('public')->assertExists($user->fresh()->avatar);

        $this->put(route('profile.update'), ['name' => $user->name, 'avatar' => UploadedFile::fake()->create('x.pdf', 10)])
            ->assertSessionHasErrors('avatar');
    }
}
