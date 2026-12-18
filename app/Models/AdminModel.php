<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdminModel extends PenggunaModel
{
    protected $table = 'admin';

    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'nama_lengkap',
        'username',
        'password_hash',
    ];

    public function buku(): HasMany
    {
        return $this->hasMany(BukuModel::class, 'id_admin', 'id_admin');
    }

    public static function getAllAdmin(): Collection
    {
        return static::query()
            ->orderBy('nama_lengkap')
            ->get();
    }

    public static function getAdminById(int $id): ?static
    {
        return static::query()->find($id);
    }

    public static function insertAdmin(array $data): bool
    {
        return static::query()->create($data)->exists;
    }

    public static function updateAdmin(int $id, array $data): bool
    {
        $admin = static::query()->find($id);

        if (! $admin) {
            return false;
        }

        return $admin->update($data);
    }

    public static function deleteAdmin(int $id): bool
    {
        $admin = static::query()->find($id);

        if (! $admin) {
            return false;
        }

        return (bool) $admin->delete();
    }
}