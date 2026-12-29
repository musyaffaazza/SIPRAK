<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'username',
        'email',
        'avatar_url',
        'password_hash',
        'tipe_akun',
        'terakhir_login',
        'dibuat_pada',
    ];

    protected $hidden = [
        'password_hash',
    ];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'terakhir_login' => 'datetime',
            'dibuat_pada' => 'datetime',
        ];
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    /**
     * Determine whether this account is the administrator account.
     */
    public function isAdminAkun(): bool
    {
        return strtolower((string) $this->username) === 'admin';
    }

    public function hasRole(string $role): bool
    {
        if ($role === 'admin') {
            return $this->isAdminAkun();
        }

        if ($role === 'siswa') {
            return $this->tipe_akun === 'siswa' && $this->siswa()->exists();
        }

        if ($role === 'hubin' && strtolower((string) $this->username) === 'hubin') {
            return true;
        }

        $guru = $this->guru;
        if (!$guru) {
            return false;
        }

        $roles = (array) $guru->roles_list;

        return match ($role) {
            'wali-kelas' => $guru->rombelWali()->exists()
                || in_array('Wali Kelas', $roles, true),
            'kaprog' => $guru->jurusanKaprog()->exists()
                || in_array('Kaprog', $roles, true),
            'pembimbing' => in_array('Pembimbing PKL', $roles, true)
                || in_array('Pembimbing', $roles, true)
                || $guru->pembimbingPenugasan()->exists(),
            'hubin' => in_array('Hubin', $roles, true)
                || in_array('Hubinmas', $roles, true)
                || strtolower((string) $this->username) === 'hubin',
            default => false,
        };
    }

    public function getRememberTokenName()
    {
        return '';
    }

    public function guru()
    {
        return $this->hasOne(Guru::class, 'user_id');
    }

    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'user_id');
    }
}
