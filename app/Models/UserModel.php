<?php

namespace App\Models;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class UserModel extends PenggunaModel
{
    protected $table = 'user';

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama_lengkap',
        'username',
        'email',
        'password_hash',
    ];

    public static function getAllUser(): Collection
    {
        return static::query()
            ->orderBy('nama_lengkap')
            ->get();
    }

    public static function paginateUser(int $perPage = 15): LengthAwarePaginator
    {
        return static::query()
            ->orderBy('nama_lengkap')
            ->paginate($perPage);
    }

    public static function getUserById(int $id): ?static
    {
        return static::query()->find($id);
    }

    public static function insertUser(array $data): bool
    {
        return static::query()->create($data)->exists;
    }

    public static function updateUser(int $id, array $data): bool
    {
        $user = static::query()->find($id);

        if (! $user) {
            return false;
        }

        return $user->update($data);
    }

    public static function deleteUser(int $id): bool
    {
        $user = static::query()->find($id);

        if (! $user) {
            return false;
        }

        return (bool) $user->delete();
    }

    public static function cekEmailTerdaftar(string $email, ?int $excludeId = null): bool
    {
        return static::query()
            ->where('email', trim($email))
            ->when(
                $excludeId !== null,
                fn ($query) => $query->where('id_user', '!=', $excludeId)
            )
            ->exists();
    }
}