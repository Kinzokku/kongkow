<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guarded = ['id'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Venue yang dimiliki user ini (kalau dia host)
    public function venues()
    {
        return $this->hasMany(Venue::class, 'host_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // Link tombol WhatsApp
    public function whatsappUrl()
    {
        if (! $this->phone) {
            return null;
        }

        // 0812-3456-789 -> 628123456789
        $phone = str_replace([' ', '-', '+'], '', $this->phone);
        if (substr($phone, 0, 1) == '0') {
            $phone = '62'.substr($phone, 1);
        }

        return 'https://wa.me/'.$phone;
    }

    public function avatarUrl(): ?string
    {
        return $this->avatar ? Storage::url($this->avatar) : null;
    }

    // Inisial nama untuk avatar default, mis. "Putri Lestari" -> "PL"
    public function initials(): string
    {
        $words = explode(' ', $this->name);
        $initials = strtoupper(substr($words[0], 0, 1));
        if (count($words) > 1) {
            $initials .= strtoupper(substr($words[1], 0, 1));
        }

        return $initials;
    }

    // Main Bareng yang diikuti user ini (sebagai peserta)
    public function joinedOpenPlays()
    {
        return $this->belongsToMany(Booking::class, 'open_play_participants')
            ->withPivot('status', 'proof', 'note')
            ->withTimestamps();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isHost(): bool
    {
        return $this->role === 'host';
    }

    public function isPlayer(): bool
    {
        return $this->role === 'player';
    }
}
