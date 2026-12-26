<?php

namespace App\Http\Controllers;

use App\Models\KategoriModel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriController extends Controller
{
    private MessageBag $validationErrors;

    public function __construct()
    {
        $this->validationErrors = new MessageBag();
    }

    public function index(): View
    {
        $daftarKategori = KategoriModel::paginateKategori(15);

        return view('admin.kategori.index', compact('daftarKategori'));
    }

    public function create(): View
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $namaKategori = $request->input('nama_kategori');
        $rawDeskripsi = $request->filled('deskripsi') ? $request->input('deskripsi') : null;

        $errors = new MessageBag();

        if (! $this->validasiDataKategori(is_string($namaKategori) ? trim($namaKategori) : '', null)) {
            $errors->merge($this->validationErrors);
        }

        $deskripsiValidator = Validator::make(
            ['deskripsi' => $rawDeskripsi],
            ['deskripsi' => ['nullable', 'string', 'max:1000']]
        );

        if ($deskripsiValidator->fails()) {
            $errors->merge($deskripsiValidator->errors());
        }

        if ($errors->isNotEmpty()) {
            return back()
                ->withErrors($errors)
                ->withInput();
        }

        $data = [
            'nama_kategori' => trim((string) $namaKategori),
            'deskripsi' => is_string($rawDeskripsi) ? trim($rawDeskripsi) : null,
        ];

        try {
            $berhasil = $this->tambahKategori($data);
        } catch (QueryException $exception) {
            report($exception);
            $berhasil = false;
        }

        if (! $berhasil) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan kategori.');
        }

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(int $idKategori): View|RedirectResponse
    {
        $kategori = KategoriModel::query()->find($idKategori);

        if ($kategori === null) {
            return redirect()
                ->route('admin.kategori.index')
                ->with('error', 'Data kategori tidak ditemukan.');
        }

        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, int $idKategori): RedirectResponse
    {
        if (! KategoriModel::query()->where('id_kategori', $idKategori)->exists()) {
            return redirect()
                ->route('admin.kategori.index')
                ->with('error', 'Data kategori tidak ditemukan.');
        }

        $namaKategori = $request->input('nama_kategori');
        $rawDeskripsi = $request->filled('deskripsi') ? $request->input('deskripsi') : null;

        $errors = new MessageBag();

        if (! $this->validasiDataKategori(is_string($namaKategori) ? trim($namaKategori) : '', $idKategori)) {
            $errors->merge($this->validationErrors);
        }

        $deskripsiValidator = Validator::make(
            ['deskripsi' => $rawDeskripsi],
            ['deskripsi' => ['nullable', 'string', 'max:1000']]
        );

        if ($deskripsiValidator->fails()) {
            $errors->merge($deskripsiValidator->errors());
        }

        if ($errors->isNotEmpty()) {
            return back()
                ->withErrors($errors)
                ->withInput();
        }

        $data = [
            'nama_kategori' => trim((string) $namaKategori),
            'deskripsi' => is_string($rawDeskripsi) ? trim($rawDeskripsi) : null,
        ];

        try {
            $berhasil = $this->ubahKategori($idKategori, $data);
        } catch (QueryException $exception) {
            report($exception);
            $berhasil = false;
        }

        if (! $berhasil) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui kategori.');
        }

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(int $idKategori): RedirectResponse
    {
        $kategori = KategoriModel::query()->find($idKategori);

        if ($kategori === null) {
            return redirect()
                ->route('admin.kategori.index')
                ->with('error', 'Data kategori tidak ditemukan.');
        }

        if ($kategori->buku()->exists()) {
            return redirect()
                ->route('admin.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh data buku.');
        }

        try {
            $berhasil = $this->hapusKategori($idKategori);
        } catch (QueryException $exception) {
            report($exception);
            $berhasil = false;
        }

        if (! $berhasil) {
            return redirect()
                ->route('admin.kategori.index')
                ->with('error', 'Gagal menghapus kategori.');
        }

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    public function getDaftarKategori(): Collection
    {
        return KategoriModel::getAllKategori();
    }

    public function validasiDataKategori(string $namaKategori, ?int $excludeId = null): bool
    {
        $uniqueRule = Rule::unique('kategori', 'nama_kategori');

        if ($excludeId !== null) {
            $uniqueRule->ignore($excludeId, 'id_kategori');
        }

        $validator = Validator::make(
            ['nama_kategori' => trim($namaKategori)],
            ['nama_kategori' => ['required', 'string', 'max:100', $uniqueRule]]
        );

        $this->validationErrors = $validator->errors();

        return ! $validator->fails();
    }

    public function tambahKategori(array $data): bool
    {
        return KategoriModel::insertKategori([
            'nama_kategori' => trim((string) $data['nama_kategori']),
            'deskripsi' => $data['deskripsi'] ?? null,
        ]);
    }

    public function ubahKategori(int $idKategori, array $data): bool
    {
        return KategoriModel::updateKategori($idKategori, [
            'nama_kategori' => trim((string) $data['nama_kategori']),
            'deskripsi' => $data['deskripsi'] ?? null,
        ]);
    }

    public function hapusKategori(int $idKategori): bool
    {
        return KategoriModel::deleteKategori($idKategori);
    }
}