<?php

namespace App\Models;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriModel extends Model
{
    use HasFactory;

    protected $table = 'kategori';

    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function buku(): HasMany
    {
        return $this->hasMany(BukuModel::class, 'id_kategori', 'id_kategori');
    }

    public static function getAllKategori(): Collection
    {
        return static::query()
            ->orderBy('nama_kategori')
            ->get();
    }

    public static function paginateKategori(int $perPage = 15): LengthAwarePaginator
    {
        return static::query()
            ->withCount('buku')
            ->orderBy('nama_kategori')
            ->paginate($perPage);
    }

    public static function insertKategori(array $data): bool
    {
        return static::query()->create($data)->exists;
    }

    public static function updateKategori(int $id, array $data): bool
    {
        $kategori = static::query()->find($id);

        if (! $kategori) {
            return false;
        }

        return $kategori->update($data);
    }

    public static function deleteKategori(int $id): bool
    {
        $kategori = static::query()->find($id);

        if (! $kategori || $kategori->buku()->exists()) {
            return false;
        }

        return (bool) $kategori->delete();
    }
}