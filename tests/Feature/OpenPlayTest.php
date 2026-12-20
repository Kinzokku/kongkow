<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OpenPlayTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;   // pembuat booking = host open play
    private User $player;  // yang mau gabung
    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->owner = User::factory()->create(['phone' => '0812-3456-789']);
        $this->player = User::factory()->create();
        $this->booking = $this->openBooking(['user_id' => $this->owner->id, 'total_price' => 200000]);
    }

    private function openBooking(array $extra = []): Booking
    {
        return Booking::factory()->create(array_merge([
            'is_open_play' => true, 'status' => 'paid', 'date' => now()->addDay(),
        ], $extra));
    }

    private function pivotStatus(?User $user = null): ?string
    {
        return $this->booking->participants()->where('user_id', ($user ?? $this->player)->id)->first()?->pivot->status;
    }

    private function decide(string $action, ?User $user = null)
    {
        return $this->actingAs($this->owner)->patch(route('open-plays.decide', [$this->booking, $user ?? $this->player]), ['action' => $action]);
    }

    public function test_list_shows_upcoming_open_play_only(): void
    {
        $named = fn (string $name) => User::factory()->create(['name' => $name])->id;
        $this->openBooking(['user_id' => $named('KGW-OPEN01')]);
        $this->openBooking(['user_id' => $named('KGW-PAST01'), 'date' => now()->subDay()]);
        $this->openBooking(['user_id' => $named('KGW-CANC01'), 'status' => 'cancelled']);
        $this->openBooking(['user_id' => $named('KGW-CLOS01'), 'is_open_play' => false]);

        $this->actingAs($this->player)->get(route('open-plays.index'))
            ->assertOk()
            ->assertSee('KGW-OPEN01')
            ->assertDontSee('KGW-PAST01')->assertDontSee('KGW-CANC01')->assertDontSee('KGW-CLOS01');
    }

    public function test_detail_page_shows_price_per_person_and_whatsapp(): void
    {
        $this->actingAs($this->player)->get(route('open-plays.show', $this->booking))
            ->assertOk()
            ->assertSee('Rp 50.000')              // 200.000 / 4
            ->assertSee('wa.me/628123456789', false); // 0812-3456-789 -> 628123456789
    }

    public function test_full_join_flow(): void
    {
        // 1. minta gabung
        $this->actingAs($this->player)->post(route('open-plays.request', $this->booking))->assertSessionHas('success');
        $this->assertSame('requested', $this->pivotStatus());
        $this->assertSame(1, $this->booking->seatsTaken()); // belum dihitung

        // 2. host masukkan ke waitlist
        $this->decide('waitlist')->assertSessionHas('success');
        $this->assertSame('waitlisted', $this->pivotStatus());

        // 3. pemain upload bukti bayar
        $this->actingAs($this->player)->post(route('open-plays.proof', $this->booking), [
            'proof' => UploadedFile::fake()->image('transfer.jpg'),
            'note' => 'Sudah transfer BCA',
        ])->assertSessionHas('success');
        $this->assertSame('payment_submitted', $this->pivotStatus());
        Storage::disk('public')->assertExists($this->booking->participants()->first()->pivot->proof);

        // 4. host terima
        $this->decide('admit')->assertSessionHas('success');
        $this->assertSame('joined', $this->pivotStatus());
        $this->assertSame(2, $this->booking->seatsTaken());
    }

    public function test_wrong_order_is_rejected(): void
    {
        $this->actingAs($this->player)->post(route('open-plays.request', $this->booking));

        // belum di-waitlist -> tidak bisa upload bukti
        $this->post(route('open-plays.proof', $this->booking), ['proof' => UploadedFile::fake()->image('a.jpg')])->assertSessionHas('error');
        // belum upload bukti -> host tidak bisa admit
        $this->decide('admit')->assertSessionHas('error');

        $this->assertSame('requested', $this->pivotStatus());
    }

    public function test_proof_must_be_image(): void
    {
        $this->actingAs($this->player)->post(route('open-plays.request', $this->booking));
        $this->decide('waitlist');

        $this->actingAs($this->player)->post(route('open-plays.proof', $this->booking), [
            'proof' => UploadedFile::fake()->create('bukti.pdf', 100),
        ])->assertSessionHasErrors('proof');
    }

    public function test_host_rejects_request(): void
    {
        $this->actingAs($this->player)->post(route('open-plays.request', $this->booking));
        $this->decide('reject');

        $this->assertSame('rejected', $this->pivotStatus());
        // sudah ditolak -> tidak bisa minta lagi
        $this->actingAs($this->player)->post(route('open-plays.request', $this->booking))->assertSessionHas('error');
    }

    public function test_only_owner_can_decide(): void
    {
        $this->actingAs($this->player)->post(route('open-plays.request', $this->booking));

        $this->actingAs(User::factory()->create())
            ->patch(route('open-plays.decide', [$this->booking, $this->player]), ['action' => 'waitlist'])
            ->assertForbidden();
    }

    public function test_cannot_request_own_booking_or_twice(): void
    {
        $this->actingAs($this->owner)->post(route('open-plays.request', $this->booking))->assertSessionHas('error');

        $this->actingAs($this->player)->post(route('open-plays.request', $this->booking));
        $this->post(route('open-plays.request', $this->booking))->assertSessionHas('error');
        $this->assertSame(1, $this->booking->participants()->count());
    }

    public function test_cannot_request_or_admit_when_full(): void
    {
        $this->booking->participants()->attach(User::factory()->count(3)->create(), ['status' => 'joined']);

        $this->actingAs($this->player)->post(route('open-plays.request', $this->booking))->assertSessionHas('error');
        $this->assertSame(4, $this->booking->seatsTaken());
    }

    public function test_cannot_request_closed_booking(): void
    {
        $closed = $this->openBooking(['is_open_play' => false]);

        $this->actingAs($this->player)->post(route('open-plays.request', $closed))->assertSessionHas('error');
    }

    public function test_participant_can_cancel(): void
    {
        $this->actingAs($this->player)->post(route('open-plays.request', $this->booking));
        $this->delete(route('open-plays.cancel', $this->booking))->assertSessionHas('success');

        $this->assertNull($this->pivotStatus());
    }

    public function test_owner_updates_open_play_settings(): void
    {
        $booking = Booking::factory()->for($this->player)->create(['is_open_play' => false]);

        $this->actingAs($this->player)->patch(route('bookings.open-play', $booking), [
            'is_open_play' => '1', 'open_play_title' => 'FUN MABAR INTERMEDIATE', 'open_play_description' => "Main santai\nNO TOXIC",
        ]);
        $booking->refresh();
        $this->assertTrue($booking->is_open_play);
        $this->assertSame('FUN MABAR INTERMEDIATE', $booking->open_play_title);
        $this->assertSame("Main santai\nNO TOXIC", $booking->open_play_description);

        $this->patch(route('bookings.open-play', Booking::factory()->create()), ['is_open_play' => '1'])->assertForbidden();
    }

    public function test_detail_shows_host_title_description_and_venue(): void
    {
        $this->booking->update(['open_play_title' => 'FUN MABAR INTERMEDIATE', 'open_play_description' => "Wajib datang tepat waktu\nNO TOXIC"]);

        $this->actingAs($this->player)->get(route('open-plays.show', $this->booking))
            ->assertSee('FUN MABAR INTERMEDIATE')
            ->assertSee($this->booking->table->venue->name)
            ->assertSee('Wajib datang tepat waktu');
    }
}
