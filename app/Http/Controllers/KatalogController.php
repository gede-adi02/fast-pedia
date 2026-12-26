<?php

namespace App\Http\Controllers;

use App\Models\BukuModel;
use App\Models\KategoriModel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KatalogController extends Controller
{
    public function index(Request $request): View
    {
        $rawQuery = $request->query('q');
        $kataKunci = is_string($rawQuery) ? trim($rawQuery) : '';

        $rawKategori = $request->query('kategori');
        $idKategori = is_scalar($rawKategori) && ctype_digit((string) $rawKategori) && (int) $rawKategori > 0
            ? (int) $rawKategori
            : null;

        $daftarBuku = BukuModel::paginateBuku(12, $kataKunci, $idKategori)->withQueryString();

        $daftarKategori = KategoriModel::getAllKategori();
        $pesanKosong = $daftarBuku->isEmpty() ? 'Data buku tidak ditemukan.' : null;

        return view('user.katalog.index', compact(
            'daftarBuku',
            'daftarKategori',
            'kataKunci',
            'idKategori',
            'pesanKosong'
        ));
    }

    public function getDaftarKatalog(): Collection
    {
        return BukuModel::getAllBuku();
    }

    public function filterBukuByKategori(int $idKategori): Collection
    {
        return BukuModel::getBukuByKategori($idKategori);
    }

    public function cariBuku(string $kataKunci, ?int $idKategori = null): Collection
    {
        return BukuModel::searchBuku($kataKunci, $idKategori);
    }
}