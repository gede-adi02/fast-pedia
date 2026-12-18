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

        if ($kataKunci !== '' && $idKategori !== null) {
            $daftarBuku = $this->cariBuku($kataKunci)
                ->where('id_kategori', $idKategori)
                ->values();
        } elseif ($kataKunci !== '') {
            $daftarBuku = $this->cariBuku($kataKunci);
        } elseif ($idKategori !== null) {
            $daftarBuku = $this->filterBukuByKategori($idKategori);
        } else {
            $daftarBuku = $this->getDaftarKatalog();
        }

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

    public function cariBuku(string $kataKunci): Collection
    {
        return BukuModel::searchBuku($kataKunci);
    }
}