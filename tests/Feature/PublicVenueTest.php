<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MahjongTable;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicVenueTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_approved_venues(): void
    {
        Venue::factory()->approved()->create(['name' => 'Rumah Kong Senayan']);

        $this->get(route('home'))->assertOk()->assertSee('Rumah Kong Senayan');
    }

    public function test_index_lists_only_approved(): void
    {
        Venue::factory()->approved()->create(['name' => 'Disetujui']);
        Venue::factory()->pending()->create(['name' => 'Menunggu']);

        $this->get(route('venues.index'))->assertSee('Disetujui')->assertDontSee('Menunggu');
    }

    public function test_filter_by_city_and_search(): void
    {
        Venue::factory()->create(['name' => 'Lucky Bandung', 'city' => 'Bandung']);
        Venue::factory()->create(['name' => 'Dragon Jakarta', 'city' => 'Jakarta']);

        $this->get(route('venues.index', ['city' => 'Bandung']))->assertSee('Lucky Bandung')->assertDontSee('Dragon Jakarta');
        $this->get(route('venues.index', ['q' => 'dragon']))->assertSee('Dragon Jakarta')->assertDontSee('Lucky Bandung');
    }

    public function test_pending_venue_show_404(): void
    {
        $this->get(route('venues.show', Venue::factory()->pending()->create()))->assertNotFound();
    }

    public function test_show_lists_booked_slots_for_date(): void
    {
        $table = MahjongTable::factory()->create();
        $date = now()->addDay()->toDateString();
        Booking::factory()->for($table, 'table')->create(['date' => $date, 'start_time' => '17:00', 'end_time' => '19:00']);
        Booking::factory()->for($table, 'table')->create(['date' => $date, 'start_time' => '20:00', 'end_time' => '22:00', 'status' => 'cancelled']);

        $this->get(route('venues.show', [$table->venue, 'date' => $date]))
            ->assertOk()
            ->assertSee('data-slot="'.$table->id.'-17:00" data-state="booked"', false)
            ->assertSee('data-slot="'.$table->id.'-18:00" data-state="booked"', false)
            ->assertSee('data-slot="'.$table->id.'-20:00" data-state="free"', false); // yang dibatalkan tidak dihitung
    }
}
