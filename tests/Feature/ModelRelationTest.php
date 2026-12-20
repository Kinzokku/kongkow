<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\MahjongTable;
use App\Models\User;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationTest extends TestCase
{
    use RefreshDatabase;

    public function test_venue_belongs_to_host_and_has_tables(): void
    {
        $host = User::factory()->host()->create();
        $venue = Venue::factory()->for($host, 'host')->create();
        MahjongTable::factory()->count(2)->for($venue)->create();

        $this->assertTrue($venue->host->is($host));
        $this->assertCount(2, $venue->tables);
        $this->assertCount(1, $host->venues);
    }

    public function test_booking_code_format(): void
    {
        $this->assertMatchesRegularExpression('/^KGW-[A-Z0-9]{6}$/', Booking::generateCode());
    }

    public function test_approved_scope_hides_pending(): void
    {
        Venue::factory()->approved()->create();
        Venue::factory()->pending()->create();

        $this->assertSame(1, Venue::approved()->count());
    }

    public function test_rupiah_helper(): void
    {
        $this->assertSame('Rp 150.000', rupiah(150000));
    }
}
