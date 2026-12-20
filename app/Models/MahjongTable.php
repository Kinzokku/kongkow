<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MahjongTable extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Cek apakah meja kosong di tanggal & jam tertentu.
    // Bentrok kalau: mulai_lama < selesai_baru DAN selesai_lama > mulai_baru
    // Contoh: 17-19 dan 18-20 bentrok, tapi 17-19 dan 19-21 tidak (bersebelahan).
    public function isAvailable(string $date, string $start, string $end): bool
    {
        return ! $this->bookings()
            ->active()
            ->whereDate('date', $date)
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->exists();
    }
}
