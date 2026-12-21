<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'google_id', 'avatar', 'profile_image', 'password', 'role', 'email_verified_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'google_id',
        'avatar',
        'profile_image',
        'password',
        'role',
        'email_verified_at',
    ];

    /**
     * Cek apakah pengguna memiliki peran Admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'Admin';
    }

    /**
     * Cek apakah pengguna memiliki peran Pelanggan.
     */
    public function isPelanggan(): bool
    {
        return $this->role === 'Pelanggan';
    }

    /**
     * Dapatkan URL foto profil pengguna (prioritas upload lokal, lalu avatar OAuth).
     */
    public function getProfileImageUrlAttribute(): ?string
    {
        if (! empty($this->profile_image)) {
            return asset('storage/'.$this->profile_image);
        }

        if (! empty($this->avatar)) {
            return $this->avatar;
        }

        return null;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
