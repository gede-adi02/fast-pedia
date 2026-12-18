<?php

namespace App\Http\Controllers;

use App\Models\BukuModel;
use App\Services\FileStorage;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadController extends Controller
{
    public function __construct(private readonly FileStorage $fileStorage)
    {
    }

    public function download(int $idBuku): StreamedResponse|RedirectResponse
    {
        $buku = BukuModel::getBukuById($idBuku);

        if ($buku === null) {
            return redirect()
                ->route('user.katalog.index')
                ->with('error', 'Data buku tidak ditemukan.');
        }

        $response = $this->prosesDownload($idBuku, $buku->judul);

        if ($response === null) {
            return redirect()
                ->route('user.katalog.show', $idBuku)
                ->with('error', 'File dokumen tidak ditemukan.');
        }

        return $response;
    }

    public function prosesDownload(int $idBuku, ?string $namaUnduhan = null): ?StreamedResponse
    {
        $pathFile = BukuModel::getLokasiFile($idBuku);

        if (! $this->cekKeberadaanFile($pathFile)) {
            return null;
        }

        return $this->fileStorage->ambilFile($pathFile, $namaUnduhan);
    }

    public function cekKeberadaanFile(?string $pathFile): bool
    {
        if ($pathFile === null || trim($pathFile) === '') {
            return false;
        }

        return $this->fileStorage->cekFile($pathFile);
    }
}