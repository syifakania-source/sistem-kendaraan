<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_KARYAWAN = 'karyawan';
    public const ROLE_ATASAN   = 'atasan';
    public const ROLE_PGA      = 'pga';

    protected $fillable = [
        'name',
        'email',
        'foto',
        'nip',
        'no_wa',
        'divisi',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    /** Nama route dashboard sesuai role. */
    public function dashboardRoute(): string
    {
        return match ($this->role) {
            self::ROLE_PGA    => 'pga.dashboard',
            self::ROLE_ATASAN => 'atasan.dashboard',
            default           => 'karyawan.dashboard',
        };
    }

    /** Label peran untuk ditampilkan di antarmuka. */
    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_PGA    => 'Admin PGA',
            self::ROLE_ATASAN => 'Atasan Pemohon',
            default           => 'Peminjam',
        };
    }

    /** URL foto profil, atau null bila belum ada. Dipakai sebagai $user->foto_url */
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }

    /** Inisial 1-2 huruf dari nama. Dipakai sebagai $user->inisial */
    public function getInisialAttribute(): string
    {
        return mb_strtoupper(
            collect(explode(' ', trim($this->name)))
                ->filter()
                ->take(2)
                ->map(fn ($w) => mb_substr($w, 0, 1))
                ->implode('')
        );
    }
}