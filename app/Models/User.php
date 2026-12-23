<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Tabel lama CI3: `user` (id_user, username, password, level, status_akun, ...).
 * Password sudah bcrypt (password_hash) sehingga kompatibel dengan Hash Laravel.
 */
class User extends Authenticatable
{
    use HasFactory;

    protected $table = 'user';

    protected $primaryKey = 'id_user';

    public $timestamps = false;

    /** Tabel tidak punya kolom remember_token. */
    protected $rememberTokenName = '';

    protected $fillable = ['username', 'password', 'level'];

    protected $hidden = ['password'];

    public const LEVEL_ADMIN = 'Admin';

    public const LEVEL_OWNER = 'Owner';

    public const LEVEL_GUDANG = 'Gudang';

    public const LEVEL_SUPERADMIN = 'Superadmin';

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function isSuperadmin(): bool
    {
        return $this->level === self::LEVEL_SUPERADMIN;
    }
}
