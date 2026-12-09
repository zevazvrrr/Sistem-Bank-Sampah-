<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'saldo'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Relasi: satu user bisa punya satu data nasabah
    public function nasabah()
    {
        return $this->hasOne(\App\Models\Nasabah::class, 'user_id');
    }

    // Relasi: transaksi milik nasabah (user)
    public function transaksi()
    {
        return $this->hasMany(\App\Models\Transaksi::class, 'user_id');
    }

    // Relasi: riwayat penarikan saldo milik nasabah (user)
    public function penarikanSaldo()
    {
        return $this->hasMany(\App\Models\PenarikanSaldo::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isNasabah(): bool
    {
        return $this->role === 'nasabah';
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
