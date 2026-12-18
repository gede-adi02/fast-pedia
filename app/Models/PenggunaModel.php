<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

abstract class PenggunaModel extends Authenticatable
{
    use HasFactory;

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getRememberToken(): ?string
    {
        return null;
    }

    public function setRememberToken($value): void
    {
    }

    public function getRememberTokenName(): string
    {
        return '';
    }

    protected function idPengguna(): Attribute
    {
        return Attribute::get(fn (): int|string|null => $this->getKey());
    }

    public static function cekKredensial(string $username): ?static
    {
        return static::query()
            ->where('username', trim($username))
            ->first();
    }

    public static function cekUsernameTerdaftar(string $username, ?int $excludeId = null): bool
    {
        $query = static::query()->where('username', trim($username));

        if ($excludeId !== null) {
            $query->where($query->getModel()->getKeyName(), '!=', $excludeId);
        }

        return $query->exists();
    }
}