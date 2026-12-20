<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Venue extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function host()
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    public function tables()
    {
        return $this->hasMany(MahjongTable::class);
    }

    public function amenities()
    {
        return $this->belongsToMany(Amenity::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Semua booking di venue ini (lewat meja)
    public function bookings()
    {
        return $this->hasManyThrough(Booking::class, MahjongTable::class);
    }

    // Venue::approved() -> hanya venue yang sudah disetujui admin
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function photoUrl(): string
    {
        if (! $this->photo) {
            return asset('images/venue-placeholder.svg');
        }

        // Foto bawaan data demo ada di public/images, foto upload host ada di storage
        return str_starts_with($this->photo, 'images/') ? asset($this->photo) : Storage::url($this->photo);
    }

    // Jam disimpan "10:00:00", ditampilkan "10:00"
    public function openHour(): string
    {
        return substr($this->open_time, 0, 5);
    }

    public function closeHour(): string
    {
        return substr($this->close_time, 0, 5);
    }
}
