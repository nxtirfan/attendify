<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'user'; // disesuaikan karena nama tabel kamu huruf besar

    protected $primaryKey = 'user_id';

    public $timestamps = false;

    protected $fillable = [
        'username',
        'nama_lengkap',
        'password',
        'role',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // Relasi ke Siswa
    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'user_id', 'user_id');
    }

    // Relasi ke Guru
    public function guru()
    {
        return $this->hasOne(Guru::class, 'user_id', 'user_id');
    }

    public function displayName(): string
    {
        if (! empty($this->nama_lengkap)) {
            return $this->nama_lengkap;
        }
        if ($this->role === 'Siswa' && $this->siswa?->nama_lengkap) {
            return $this->siswa->nama_lengkap;
        }
        if ($this->role === 'Guru' && $this->guru?->nama_lengkap) {
            return $this->guru->nama_lengkap;
        }

        return ucfirst($this->username ?: $this->role);
    }

    public function initials(): string
    {
        return static::initialsFromName($this->displayName(), 'AD');
    }

    public static function initialsFromName(?string $name, string $fallback = 'SW'): string
    {
        $words = preg_split('/\s+/u', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY);
        if (!$words) {
            return $fallback;
        }
        if (count($words) === 1) {
            return mb_strtoupper(mb_substr($words[0], 0, 2));
        }

        return mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
    }
}
