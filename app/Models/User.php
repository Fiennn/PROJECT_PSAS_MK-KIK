<?php

namespace App\Models;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    public $timestamps = false;

    protected $fillable = [
        'username',
        'password',
        'role',
        'email',
        'foto_profil',
        'status_aktif',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => Role::class,
            'status_aktif' => 'boolean',
        ];
    }

    public function wisatawan()
    {
        return $this->hasOne(Wisatawan::class, 'id_user', 'id_user');
    }

    public function pemilikHomestay()
    {
        return $this->hasOne(PemilikHomestay::class, 'id_user', 'id_user');
    }

    public function displayName(): string
    {
        return $this->wisatawan?->nama_wisatawan
            ?? $this->pemilikHomestay?->nama_pemilik
            ?? $this->username;
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/', trim($this->displayName())) ?: [];
        $initials = collect($words)
            ->filter()
            ->take(2)
            ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : 'HG';
    }

    public function avatarUrl(): ?string
    {
        if (! $this->foto_profil) {
            return null;
        }

        return route('profil.avatar', $this);
    }

    public function dashboardUrl(): string
    {
        return route($this->role->dashboardRoute());
    }
}
