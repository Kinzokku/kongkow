<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MahjongTable;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private User $player;
    private MahjongTable $table;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-21 08:00:00'); // "sekarang" dibuat tetap supaya test stabil
        $this->player = User::factory()->create();
        $venue = Venue::factory()->approved()->create(['open_time' => '10:00', 'close_time' => '23:00']);
        $this->table = MahjongTable::factory()->for($venue)->create(['price_per_hour' => 50000, 'is_active' => true]);
    }

    private function book(array $override = [])
    {
        return $this->actingAs($this->player)->post(route('bookings.store'), array_merge([
            'mahjong_table_id' => $this->table->id,
            'date' => '2026-12-22',
            'start_time' => '17:00',
            'hours' => 2,
        ], $override));
    }

    private function existingBooking(string $start, string $end, string $status = 'paid'): Booking
    {
        return Booking::factory()->for($this->table, 'table')->create([
            'date' => '2026-12-22', 'start_time' => $start, 'end_time' => $end, 'status' => $status,
        ]);
    }

    public function test_player_books_table(): void
    {
        $response = $this->book();

        $booking = Booking::firstOrFail();
        $response->assertRedirect(route('payments.create', $booking));
        $this->assertSame('pending_payment', $booking->status);
        $this->assertSame(100000, $booking->total_price);
        $this->assertSame('19:00', $booking->endHour());
        $this->assertTrue($booking->user->is($this->player));
        $this->assertMatchesRegularExpression('/^KGW-/', $booking->code);
    }

    public function test_adjacent_booking_allowed(): void
    {
        $this->existingBooking('19:00', '21:00');

        $this->book(['start_time' => '17:00', 'hours' => 2])->assertSessionHasNoErrors();
        $this->assertSame(2, Booking::count());
    }

    public function test_overlap_rejected(): void
    {
        $this->existingBooking('17:00', '19:00');

        $this->book(['start_time' => '18:00', 'hours' => 2])->assertSessionHasErrors('start_time');
        $this->assertSame(1, Booking::count());
    }

    public function test_cancelled_booking_frees_slot(): void
    {
        $this->existingBooking('17:00', '19:00', 'cancelled');

        $this->book()->assertSessionHasNoErrors();
    }

    public function test_booking_outside_hours_rejected(): void
    {
        $this->book(['start_time' => '09:00', 'hours' => 2])->assertSessionHasErrors('start_time');
        $this->book(['start_time' => '22:00', 'hours' => 2])->assertSessionHasErrors('start_time');
        $this->assertSame(0, Booking::count());
    }

    public function test_past_time_rejected(): void
    {
        Carbon::setTestNow('2026-12-22 18:30:00');

        $this->book(['start_time' => '18:00', 'hours' => 1])->assertSessionHasErrors('start_time');
        $this->book(['date' => '2026-12-21'])->assertSessionHasErrors('date');
    }

    public function test_date_beyond_30_days_rejected(): void
    {
        $this->book(['date' => '2027-01-25'])->assertSessionHasErrors('date');
    }

    public function test_start_time_must_be_full_hour(): void
    {
        $this->book(['start_time' => '17:30'])->assertSessionHasErrors('start_time');
    }

    public function test_cannot_book_pending_venue_or_inactive_table(): void
    {
        $this->table->update(['is_active' => false]);
        $this->book()->assertSessionHasErrors('mahjong_table_id');

        $this->table->update(['is_active' => true]);
        $this->table->venue->update(['status' => 'pending']);
        $this->book()->assertSessionHasErrors('mahjong_table_id');

        $this->assertSame(0, Booking::count());
    }

    public function test_host_cannot_book(): void
    {
        $this->actingAs(User::factory()->host()->create())
            ->post(route('bookings.store'), [])->assertForbidden();
    }

    public function test_pay_marks_paid_and_creates_payment(): void
    {
        $booking = Booking::factory()->for($this->player)->create();

        $this->actingAs($this->player)->get(route('payments.create', $booking))->assertOk();
        $this->post(route('payments.store', $booking), ['method' => 'qris'])
            ->assertRedirect(route('bookings.show', $booking));

        $booking->refresh();
        $this->assertSame('paid', $booking->status);
        $this->assertSame('qris', $booking->payment->method);
        $this->assertSame($booking->total_price, $booking->payment->amount);
    }

    public function test_pay_requires_valid_method(): void
    {
        $booking = Booking::factory()->for($this->player)->create();

        $this->actingAs($this->player)->post(route('payments.store', $booking), ['method' => 'bitcoin'])
            ->assertSessionHasErrors('method');
    }

    public function test_cannot_pay_twice_or_pay_cancelled(): void
    {
        foreach (['paid', 'cancelled'] as $status) {
            $booking = Booking::factory()->for($this->player)->create(['status' => $status]);

            $this->actingAs($this->player)->post(route('payments.store', $booking), ['method' => 'qris'])
                ->assertSessionHas('error');

            $this->assertSame($status, $booking->fresh()->status);
            $this->assertNull($booking->payment);
        }
    }

    public function test_cancel_unpaid_booking(): void
    {
        $booking = Booking::factory()->for($this->player)->create();

        $this->actingAs($this->player)->patch(route('bookings.cancel', $booking))->assertSessionHas('success');

        $this->assertSame('cancelled', $booking->fresh()->status);
    }

    public function test_cannot_cancel_paid(): void
    {
        $booking = Booking::factory()->for($this->player)->create(['status' => 'paid']);

        $this->actingAs($this->player)->patch(route('bookings.cancel', $booking))->assertSessionHas('error');

        $this->assertSame('paid', $booking->fresh()->status);
    }

    public function test_player_cannot_view_others_booking(): void
    {
        $other = Booking::factory()->create();

        $this->actingAs($this->player)->get(route('bookings.show', $other))->assertForbidden();
        $this->patch(route('bookings.cancel', $other))->assertForbidden();
        $this->post(route('payments.store', $other), ['method' => 'qris'])->assertForbidden();
    }

    public function test_my_bookings_lists_only_mine(): void
    {
        Booking::factory()->for($this->player)->create(['code' => 'KGW-MINE01']);
        Booking::factory()->create(['code' => 'KGW-OTHER1']);

        $this->actingAs($this->player)->get(route('bookings.index'))
            ->assertSee('KGW-MINE01')->assertDontSee('KGW-OTHER1');
    }
}
