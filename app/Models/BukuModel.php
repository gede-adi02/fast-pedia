<?php

namespace App\Models;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BukuModel extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'id_kategori',
        'id_admin',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'deskripsi',
        'file_dokumen',
        'cover_gambar',
        'ukuran_file',
    ];

    protected function casts(): array
    {
        return [
            'id_kategori' => 'integer',
            'id_admin' => 'integer',
            'tahun_terbit' => 'integer',
            'ukuran_file' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriModel::class, 'id_kategori', 'id_kategori');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(AdminModel::class, 'id_admin', 'id_admin');
    }

    protected function ukuranFileFormatted(): Attribute
    {
        return Attribute::get(function (): string {
            $bytes = (int) $this->ukuran_file;

            if ($bytes < 1024) {
                return $bytes . ' B';
            }

            if ($bytes < 1048576) {
                return number_format($bytes / 1024, 1) . ' KB';
            }

            if ($bytes < 1073741824) {
                return number_format($bytes / 1048576, 2) . ' MB';
            }

            return number_format($bytes / 1073741824, 2) . ' GB';
        });
    }

    public static function insertBuku(array $data): bool
    {
        return static::query()->create($data)->exists;
    }

    public static function getAllBuku(): Collection
    {
        return static::query()
            ->with(['kategori', 'admin'])
            ->orderByDesc('created_at')
            ->get();
    }

    public static function getBukuById(int $id): ?static
    {
        return static::query()
            ->with(['kategori', 'admin'])
            ->find($id);
    }

    public static function updateBuku(int $id, array $data): bool
    {
        $buku = static::query()->find($id);

        if (! $buku) {
            return false;
        }

        return $buku->update($data);
    }

    public static function deleteBuku(int $id): bool
    {
        $buku = static::query()->find($id);

        if (! $buku) {
            return false;
        }

        return (bool) $buku->delete();
    }

    public static function paginateBuku(int $perPage = 15, string $kataKunci = '', ?int $idKategori = null): LengthAwarePaginator
    {
        $keyword = trim($kataKunci);

        return static::query()
            ->with(['kategori', 'admin'])
            ->when(
                $idKategori !== null,
                fn (Builder $query) => $query->where('id_kategori', $idKategori)
            )
            ->when(
                $keyword !== '',
                fn (Builder $query) => static::applySearch($query, $keyword)
            )
            ->orderByDesc('created_at')
            ->paginate($perPage);
    }

    public static function searchBuku(string $kataKunci, ?int $idKategori = null): Collection
    {
        $keyword = trim($kataKunci);

        if ($keyword === '') {
            return $idKategori !== null
                ? static::getBukuByKategori($idKategori)
                : static::getAllBuku();
        }

        return static::query()
            ->with(['kategori', 'admin'])
            ->when(
                $idKategori !== null,
                fn (Builder $query) => $query->where('id_kategori', $idKategori)
            )
            ->tap(fn (Builder $query) => static::applySearch($query, $keyword))
            ->orderByDesc('created_at')
            ->get();
    }

    private static function applySearch(Builder $query, string $keyword): void
    {
        $driver = $query->getConnection()->getDriverName();
        $supportsFullText = in_array($driver, ['mysql', 'mariadb'], true);
        $likeTerm = $supportsFullText
            ? '%' . addcslashes($keyword, '%_\\') . '%'
            : '%' . $keyword . '%';

        $query->where(function (Builder $subQuery) use ($keyword, $likeTerm, $supportsFullText): void {
            if ($supportsFullText && mb_strlen($keyword) >= 3) {
                $subQuery->whereFullText(
                    ['judul', 'penulis', 'penerbit', 'deskripsi'],
                    $keyword
                )
                    ->orWhere('judul', 'like', $likeTerm)
                    ->orWhere('penulis', 'like', $likeTerm)
                    ->orWhere('penerbit', 'like', $likeTerm)
                    ->orWhere('deskripsi', 'like', $likeTerm);
            } else {
                $subQuery->where('judul', 'like', $likeTerm)
                    ->orWhere('penulis', 'like', $likeTerm)
                    ->orWhere('penerbit', 'like', $likeTerm)
                    ->orWhere('deskripsi', 'like', $likeTerm);
            }
        });
    }

    public static function getBukuByKategori(int $idKategori): Collection
    {
        return static::query()
            ->with(['kategori', 'admin'])
            ->where('id_kategori', $idKategori)
            ->orderByDesc('created_at')
            ->get();
    }

    public static function getLokasiFile(int $idBuku): ?string
    {
        return static::query()
            ->where('id_buku', $idBuku)
            ->value('file_dokumen');
    }
}