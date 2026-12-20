<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_open_play' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function table()
    {
        return $this->belongsTo(MahjongTable::class, 'mahjong_table_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    // Peserta Main Bareng (selain pembuat booking)
    public function participants()
    {
        return $this->belongsToMany(User::class, 'open_play_participants')
            ->withPivot('status', 'proof', 'note')
            ->withTimestamps();
    }

    // Booking yang masih "memakai" slot (semua kecuali yang dibatalkan)
    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'cancelled');
    }

    // Kursi terisi = pembuat booking + peserta Main Bareng
    public function seatsTaken(): int
    {
        return 1 + $this->participants()->wherePivot('status', 'joined')->count();
    }

    // Patungan Main Bareng: total dibagi 4 orang (dibulatkan ke atas)
    public function pricePerPerson(): int
    {
        return (int) ceil($this->total_price / 4);
    }

    public static function generateCode(): string
    {
        do {
            $code = 'KGW-'.strtoupper(Str::random(6));
        } while (self::where('code', $code)->exists());

        return $code;
    }

    public function startHour(): string
    {
        return substr($this->start_time, 0, 5);
    }

    public function endHour(): string
    {
        return substr($this->end_time, 0, 5);
    }
}
