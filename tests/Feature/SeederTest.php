<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_creates_accounts_and_data(): void
    {
        $this->seed();

        $this->assertSame('admin', User::where('email', 'admin@kongkow.test')->value('role'));
        $this->assertSame('host', User::where('email', 'host@kongkow.test')->value('role'));
        $this->assertSame('player', User::where('email', 'player@kongkow.test')->value('role'));
        $this->assertGreaterThanOrEqual(6, Venue::approved()->count());
        $this->assertTrue(Venue::where('status', 'pending')->exists());

        // semua status booking ada
        foreach (['pending_payment', 'paid', 'checked_in', 'completed', 'cancelled'] as $status) {
            $this->assertTrue(Booking::where('status', $status)->exists(), "status $status missing");
        }
        $this->assertTrue(\App\Models\Review::exists());

        // tidak ada jadwal bentrok di data demo
        foreach (Booking::active()->get() as $b) {
            $this->assertTrue(
                $b->table->bookings()->active()->whereKeyNot($b->id)->whereDate('date', $b->date)
                    ->where('start_time', '<', $b->end_time)->where('end_time', '>', $b->start_time)->doesntExist(),
                "booking {$b->code} overlaps"
            );
        }

        // halaman utama tiap role terbuka dengan data demo
        $this->get(route('home'))->assertOk();
        foreach (['admin', 'host', 'player'] as $role) {
            $this->actingAs(User::where('email', "$role@kongkow.test")->first())->get(route("$role.dashboard"))->assertOk();
        }
    }

    public function test_demo_player_has_only_a_few_bookings(): void
    {
        $this->seed();
        $putri = \App\Models\User::where('email', 'player@kongkow.test')->first();

        $this->assertSame(3, $putri->bookings()->count());
        $this->assertSame(1, $putri->bookings()->where('status', 'pending_payment')->count());
        $this->assertSame(1, $putri->bookings()->where('status', 'completed')->count());
        $this->assertSame(1, $putri->bookings()->where('is_open_play', true)->count());
        $this->assertSame(2, \DB::table('open_play_participants')->where('user_id', $putri->id)->count()); // 1 bergabung + 1 waitlist
    }
}
