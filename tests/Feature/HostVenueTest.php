<?php

namespace Tests\Feature;

use App\Models\Amenity;
use App\Models\MahjongTable;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HostVenueTest extends TestCase
{
    use RefreshDatabase;

    private User $host;

    protected function setUp(): void
    {
        parent::setUp();
        $this->host = User::factory()->host()->create();
        Storage::fake('public');
    }

    private function venueData(array $override = []): array
    {
        return array_merge([
            'name' => 'Lucky Tiles', 'city' => 'Jakarta', 'address' => 'Jl. Melati 1',
            'description' => 'Tempat nyaman', 'open_time' => '10:00', 'close_time' => '23:00',
        ], $override);
    }

    public function test_host_pages_open(): void
    {
        $venue = Venue::factory()->for($this->host, 'host')->create();

        foreach ([route('host.venues.index'), route('host.venues.create'), route('host.venues.edit', $venue), route('host.venues.tables.index', $venue)] as $url) {
            $this->actingAs($this->host)->get($url)->assertOk();
        }
    }

    public function test_host_creates_venue_pending(): void
    {
        $amenity = Amenity::create(['name' => 'AC']);

        $this->actingAs($this->host)->post(route('host.venues.store'), $this->venueData([
            'amenities' => [$amenity->id],
            'photo' => UploadedFile::fake()->image('venue.jpg'),
        ]))->assertRedirect(route('host.venues.index'));

        $venue = Venue::firstOrFail();
        $this->assertSame('pending', $venue->status);
        $this->assertTrue($venue->host->is($this->host));
        $this->assertCount(1, $venue->amenities);
        Storage::disk('public')->assertExists($venue->photo);
    }

    public function test_venue_validation(): void
    {
        $this->actingAs($this->host)->post(route('host.venues.store'), $this->venueData([
            'open_time' => '20:00', 'close_time' => '10:00',
            'photo' => UploadedFile::fake()->create('file.pdf', 100),
        ]))->assertSessionHasErrors(['close_time', 'photo']);

        $this->post(route('host.venues.store'), $this->venueData([
            'photo' => UploadedFile::fake()->image('big.jpg')->size(3000),
        ]))->assertSessionHasErrors('photo');
    }

    public function test_host_updates_and_deletes_own_venue(): void
    {
        $venue = Venue::factory()->for($this->host, 'host')->create();

        $this->actingAs($this->host)->put(route('host.venues.update', $venue), $this->venueData(['name' => 'Nama Baru']));
        $this->assertSame('Nama Baru', $venue->fresh()->name);

        $this->delete(route('host.venues.destroy', $venue));
        $this->assertModelMissing($venue);
    }

    public function test_host_cannot_edit_other_host_venue(): void
    {
        $otherVenue = Venue::factory()->create();

        $this->actingAs($this->host)->get(route('host.venues.edit', $otherVenue))->assertForbidden();
        $this->put(route('host.venues.update', $otherVenue), $this->venueData())->assertForbidden();
        $this->delete(route('host.venues.destroy', $otherVenue))->assertForbidden();
        $this->get(route('host.venues.tables.index', $otherVenue))->assertForbidden();
    }

    public function test_host_crud_table(): void
    {
        $venue = Venue::factory()->for($this->host, 'host')->create();

        $this->actingAs($this->host)->post(route('host.venues.tables.store', $venue), [
            'name' => 'Meja 1', 'type' => 'regular', 'price_per_hour' => 50000, 'is_active' => '1',
        ])->assertRedirect(route('host.venues.tables.index', $venue));
        $table = MahjongTable::firstOrFail();

        $this->put(route('host.venues.tables.update', [$venue, $table]), [
            'name' => 'VIP 1', 'type' => 'vip', 'price_per_hour' => 90000,
        ]);
        $table->refresh();
        $this->assertSame('vip', $table->type);
        $this->assertFalse($table->is_active);

        $this->delete(route('host.venues.tables.destroy', [$venue, $table]));
        $this->assertModelMissing($table);
    }

    public function test_table_validation(): void
    {
        $venue = Venue::factory()->for($this->host, 'host')->create();

        $this->actingAs($this->host)->post(route('host.venues.tables.store', $venue), [
            'name' => '', 'type' => 'super', 'price_per_hour' => 500,
        ])->assertSessionHasErrors(['name', 'type', 'price_per_hour']);
    }

    public function test_host_cannot_touch_table_of_other_venue(): void
    {
        $myVenue = Venue::factory()->for($this->host, 'host')->create();
        $otherTable = MahjongTable::factory()->create();

        // meja milik venue lain lewat URL venue sendiri -> 404 (scopeBindings)
        $this->actingAs($this->host)->delete(route('host.venues.tables.destroy', [$myVenue, $otherTable]))->assertNotFound();
        // meja lewat URL venue orang lain -> 403
        $this->delete(route('host.venues.tables.destroy', [$otherTable->venue, $otherTable]))->assertForbidden();
        $this->assertModelExists($otherTable);
    }
}
