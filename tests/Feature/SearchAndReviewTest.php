<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MahjongTable;
use App\Models\Review;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class SearchAndReviewTest extends TestCase
{
    use RefreshDatabase;

    // ---------- Urutkan & filter harga ----------
    public function test_sort_by_cheapest_and_priciest(): void
    {
        MahjongTable::factory()->for(Venue::factory()->create(['name' => 'Venue Mahal']))->create(['price_per_hour' => 90000]);
        MahjongTable::factory()->for(Venue::factory()->create(['name' => 'Venue Murah']))->create(['price_per_hour' => 30000]);

        $this->get(route('venues.index', ['sort' => 'cheapest']))->assertSeeInOrder(['Venue Murah', 'Venue Mahal']);
        $this->get(route('venues.index', ['sort' => 'priciest']))->assertSeeInOrder(['Venue Mahal', 'Venue Murah']);
    }

    public function test_filter_by_max_price(): void
    {
        MahjongTable::factory()->for(Venue::factory()->create(['name' => 'Venue Mahal']))->create(['price_per_hour' => 90000]);
        MahjongTable::factory()->for(Venue::factory()->create(['name' => 'Venue Murah']))->create(['price_per_hour' => 30000]);

        $this->get(route('venues.index', ['max_price' => 50000]))->assertSee('Venue Murah')->assertDontSee('Venue Mahal');
    }

    // ---------- Grid slot jam ----------
    public function test_slot_grid_marks_booked_and_past_hours(): void
    {
        Carbon::setTestNow('2026-12-21 14:30:00');
        $table = MahjongTable::factory()->create();
        Booking::factory()->for($table, 'table')->create(['date' => '2026-12-21', 'start_time' => '17:00', 'end_time' => '19:00']);

        $this->get(route('venues.show', [$table->venue, 'date' => '2026-12-21']))
            ->assertSee('data-slot="'.$table->id.'-17:00" data-state="booked"', false)
            ->assertSee('data-slot="'.$table->id.'-13:00" data-state="past"', false)
            ->assertSee('data-slot="'.$table->id.'-15:00" data-state="free"', false);
    }

    // ---------- Rating & ulasan ----------
    private function completedBooking(User $player): Booking
    {
        return Booking::factory()->for($player)->create(['status' => 'completed']);
    }

    public function test_player_reviews_completed_booking(): void
    {
        $player = User::factory()->create();
        $booking = $this->completedBooking($player);

        $this->actingAs($player)->post(route('reviews.store', $booking), ['rating' => 5, 'comment' => 'Mejanya bagus!'])
            ->assertSessionHas('success');

        $review = Review::firstOrFail();
        $this->assertSame(5, $review->rating);
        $this->assertSame($booking->table->venue_id, $review->venue_id);
        $this->get(route('venues.show', $booking->table->venue))->assertSee('Mejanya bagus!');
    }

    public function test_review_validation_and_rules(): void
    {
        $player = User::factory()->create();

        // rating di luar 1-5
        $this->actingAs($player)->post(route('reviews.store', $this->completedBooking($player)), ['rating' => 6])->assertSessionHasErrors('rating');
        // booking belum selesai
        $this->post(route('reviews.store', Booking::factory()->for($player)->create(['status' => 'paid'])), ['rating' => 4])->assertSessionHas('error');
        // booking orang lain
        $this->post(route('reviews.store', $this->completedBooking(User::factory()->create())), ['rating' => 4])->assertForbidden();
        // dua kali
        $booking = $this->completedBooking($player);
        $this->post(route('reviews.store', $booking), ['rating' => 4]);
        $this->post(route('reviews.store', $booking), ['rating' => 3])->assertSessionHas('error');

        $this->assertSame(1, Review::count());
    }

    public function test_player_updates_and_deletes_own_review(): void
    {
        $player = User::factory()->create();
        $booking = $this->completedBooking($player);
        $this->actingAs($player)->post(route('reviews.store', $booking), ['rating' => 3]);
        $review = Review::firstOrFail();

        $this->put(route('reviews.update', $review), ['rating' => 4, 'comment' => 'Diperbarui']);
        $this->assertSame(4, $review->fresh()->rating);

        $this->actingAs(User::factory()->create())->delete(route('reviews.destroy', $review))->assertForbidden();

        $this->actingAs($player)->delete(route('reviews.destroy', $review));
        $this->assertModelMissing($review);
    }

    public function test_venue_card_shows_average_rating(): void
    {
        $venue = Venue::factory()->create();
        foreach ([4, 5] as $rating) {
            $booking = Booking::factory()->for(MahjongTable::factory()->for($venue), 'table')->create(['status' => 'completed']);
            Review::create(['booking_id' => $booking->id, 'user_id' => $booking->user_id, 'venue_id' => $venue->id, 'rating' => $rating]);
        }

        $this->get(route('venues.index'))->assertSee('4.5');
    }

    // ---------- Main Bareng: lokasi, waktu, urutan ----------
    public function test_open_play_filter_by_city_and_time(): void
    {
        $base = ['is_open_play' => true, 'status' => 'paid', 'date' => now()->addDay()];
        $inCity = fn (string $city) => MahjongTable::factory()->for(Venue::factory()->create(['city' => $city]))->create()->id;
        Booking::factory()->create($base + ['user_id' => User::factory()->create(['name' => 'Host Bekasi'])->id, 'mahjong_table_id' => $inCity('Bekasi'), 'start_time' => '19:00', 'end_time' => '21:00']);
        Booking::factory()->create($base + ['user_id' => User::factory()->create(['name' => 'Host Bandung'])->id, 'mahjong_table_id' => $inCity('Bandung'), 'start_time' => '13:00', 'end_time' => '15:00']);

        $this->actingAs(User::factory()->create());
        $this->get(route('open-plays.index', ['city' => 'Bekasi']))->assertSee('Host Bekasi')->assertDontSee('Host Bandung');
        $this->get(route('open-plays.index', ['time' => 'afternoon']))->assertSee('Host Bandung')->assertDontSee('Host Bekasi');
    }

    public function test_open_play_sort_by_cheapest(): void
    {
        $base = ['is_open_play' => true, 'status' => 'paid', 'date' => now()->addDay()];
        Booking::factory()->create($base + ['user_id' => User::factory()->create(['name' => 'Meja Mahal'])->id, 'total_price' => 400000]);
        Booking::factory()->create($base + ['user_id' => User::factory()->create(['name' => 'Meja Murah'])->id, 'total_price' => 80000, 'date' => now()->addDays(3)]);

        $this->actingAs(User::factory()->create())
            ->get(route('open-plays.index', ['sort' => 'cheapest']))
            ->assertSeeInOrder(['Meja Murah', 'Meja Mahal']);
    }

    public function test_open_play_list_uses_host_title(): void
    {
        Booking::factory()->create(['is_open_play' => true, 'status' => 'paid', 'date' => now()->addDay(), 'open_play_title' => 'MABAR SANTAI MALAM MINGGU']);

        $this->actingAs(User::factory()->create())->get(route('open-plays.index'))->assertSee('MABAR SANTAI MALAM MINGGU');
    }

    // ---------- Ulasan venue: ringkasan + halaman ----------
    public function test_venue_reviews_are_paginated_with_summary(): void
    {
        $venue = Venue::factory()->create();
        foreach (range(1, 7) as $i) {
            $booking = Booking::factory()->for(MahjongTable::factory()->for($venue), 'table')->create(['status' => 'completed']);
            Review::create(['booking_id' => $booking->id, 'user_id' => $booking->user_id, 'venue_id' => $venue->id,
                'rating' => $i <= 5 ? 5 : 3, 'comment' => "Komentar nomor $i", 'created_at' => now()->subDays(10 - $i)]);
        }

        $this->get(route('venues.show', $venue))
            ->assertSee('Komentar nomor 7')->assertSee('Komentar nomor 3')
            ->assertDontSee('Komentar nomor 2')
            ->assertSee('7 ulasan');

        $this->get(route('venues.show', [$venue, 'reviews' => 2]))->assertSee('Komentar nomor 1')->assertDontSee('Komentar nomor 7');
    }

    // ---------- Daftar sebagai host dari beranda ----------
    public function test_register_page_preselects_host_role(): void
    {
        $this->get(route('register', ['role' => 'host']))->assertSee('id="role-host" value="host" checked', false);
    }
}
