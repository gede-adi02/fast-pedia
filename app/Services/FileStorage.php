<?php

namespace App\Services;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileStorage
{
    private string $basePath;

    private string $disk;

    public function __construct(string $basePath = 'buku', string $disk = 'local')
    {
        $this->basePath = trim(str_replace('\\', '/', $basePath), '/');
        $this->disk = $disk;
    }

    public function simpanFile(UploadedFile $file): string
    {
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'pdf');
        $fileName = Str::uuid()->toString() . '.' . $extension;

        $path = $this->storage()->putFileAs($this->basePath, $file, $fileName);

        if ($path === false) {
            throw new RuntimeException('Gagal menyimpan file dokumen.');
        }

        return $path;
    }

    public function hapusFile(?string $pathFile): bool
    {
        $normalized = $this->normalizePath($pathFile);

        if ($normalized === null) {
            return false;
        }

        $storage = $this->storage();

        if (! $storage->exists($normalized)) {
            return false;
        }

        return $storage->delete($normalized);
    }

    public function cekFile(?string $pathFile): bool
    {
        $normalized = $this->normalizePath($pathFile);

        if ($normalized === null) {
            return false;
        }

        return $this->storage()->exists($normalized);
    }

    public function ambilFile(?string $pathFile, ?string $namaUnduhan = null): ?StreamedResponse
    {
        $normalized = $this->normalizePath($pathFile);

        if ($normalized === null) {
            return null;
        }

        $storage = $this->storage();

        if (! $storage->exists($normalized)) {
            return null;
        }

        $extension = pathinfo($normalized, PATHINFO_EXTENSION) ?: 'pdf';
        $rawName = $namaUnduhan !== null
            ? preg_replace('/\.pdf$/i', '', $namaUnduhan) ?? ''
            : '';
        $baseName = $rawName !== '' ? Str::slug($rawName) : '';
        $downloadName = $baseName !== ''
            ? $baseName . '.' . $extension
            : basename($normalized);

        return $storage->download(
            $normalized,
            $downloadName,
            ['Content-Type' => 'application/pdf']
        );
    }

    private function storage(): FilesystemAdapter
    {
        $disk = Storage::disk($this->disk);

        if (! $disk instanceof FilesystemAdapter) {
            throw new RuntimeException('Disk penyimpanan tidak mendukung operasi ini.');
        }

        return $disk;
    }

    private function normalizePath(?string $pathFile): ?string
    {
        if ($pathFile === null) {
            return null;
        }

        $normalized = ltrim(str_replace('\\', '/', trim($pathFile)), '/');

        if (
            $normalized === ''
            || str_contains($normalized, '..')
            || str_contains($normalized, "\0")
            || ($this->basePath !== '' && ! str_starts_with($normalized, $this->basePath . '/'))
        ) {
            return null;
        }

        return $normalized;
    }
}