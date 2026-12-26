<?php

namespace App\Http\Controllers;

use App\Models\BukuModel;
use App\Models\KategoriModel;
use App\Services\FileStorage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\MessageBag;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class BukuController extends Controller
{
    private MessageBag $dataErrors;

    private MessageBag $fileErrors;

    public function __construct(private readonly FileStorage $fileStorage)
    {
        $this->dataErrors = new MessageBag();
        $this->fileErrors = new MessageBag();
    }

    public function index(): View
    {
        $daftarBuku = BukuModel::paginateBuku(15);

        return view('admin.buku.index', compact('daftarBuku'));
    }

    public function create(): View
    {
        $daftarKategori = KategoriModel::getAllKategori();

        return view('admin.buku.create', compact('daftarKategori'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->extractPayload($request);
        $rawFile = $request->file('file_dokumen');
        $file = $rawFile instanceof UploadedFile ? $rawFile : null;

        $dataValid = $this->validasiDataBuku($data);
        $fileValid = $this->validasiFileDokumen($file);

        if (! $dataValid || ! $fileValid) {
            $errors = new MessageBag();
            $errors->merge($this->dataErrors);
            $errors->merge($this->fileErrors);

            return back()
                ->withErrors($errors)
                ->withInput();
        }

        $data['id_admin'] = Auth::guard('admin')->id();

        if (! $this->tambahBuku($data, $file)) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data buku atau file dokumen.');
        }

        return redirect()
            ->route('admin.buku.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function show(int $idBuku): View|RedirectResponse
    {
        $buku = $this->getDetailBuku($idBuku);

        if ($buku === null) {
            return redirect()
                ->route('user.katalog.index')
                ->with('error', 'Data buku tidak ditemukan.');
        }

        return view('user.katalog.show', compact('buku'));
    }

    public function edit(int $idBuku): View|RedirectResponse
    {
        $buku = $this->getDetailBuku($idBuku);

        if ($buku === null) {
            return redirect()
                ->route('admin.buku.index')
                ->with('error', 'Data buku tidak ditemukan.');
        }

        $daftarKategori = KategoriModel::getAllKategori();

        return view('admin.buku.edit', compact('buku', 'daftarKategori'));
    }

    public function update(Request $request, int $idBuku): RedirectResponse
    {
        $buku = BukuModel::query()->find($idBuku);

        if ($buku === null) {
            return redirect()
                ->route('admin.buku.index')
                ->with('error', 'Data buku tidak ditemukan.');
        }

        $data = $this->extractPayload($request);
        $rawFile = $request->file('file_dokumen');
        $file = $rawFile instanceof UploadedFile ? $rawFile : null;

        $dataValid = $this->validasiDataBuku($data);
        $fileValid = $file === null ? true : $this->validasiFileDokumen($file);

        if (! $dataValid || ! $fileValid) {
            $errors = new MessageBag();
            $errors->merge($this->dataErrors);
            $errors->merge($this->fileErrors);

            return back()
                ->withErrors($errors)
                ->withInput();
        }

        if (! $this->ubahBuku($idBuku, $data, $file, $buku)) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data buku.');
        }

        return redirect()
            ->route('admin.buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(int $idBuku): RedirectResponse
    {
        if ($this->getDetailBuku($idBuku) === null) {
            return redirect()
                ->route('admin.buku.index')
                ->with('error', 'Data buku tidak ditemukan.');
        }

        if (! $this->hapusBuku($idBuku)) {
            return redirect()
                ->route('admin.buku.index')
                ->with('error', 'Gagal menghapus data buku.');
        }

        return redirect()
            ->route('admin.buku.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }

    public function validasiDataBuku(array $data): bool
    {
        $maxYear = (int) date('Y') + 1;

        $validator = Validator::make($data, [
            'id_kategori' => ['required', 'integer', Rule::exists('kategori', 'id_kategori')],
            'judul' => ['required', 'string', 'max:200'],
            'penulis' => ['required', 'string', 'max:150'],
            'penerbit' => ['required', 'string', 'max:150'],
            'tahun_terbit' => ['required', 'integer', 'digits:4', 'min:1000', 'max:' . $maxYear],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
        ]);

        $this->dataErrors = $validator->errors();

        return ! $validator->fails();
    }

    public function validasiFileDokumen(?UploadedFile $file): bool
    {
        $validator = Validator::make(
            ['file_dokumen' => $file],
            ['file_dokumen' => ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:20480']]
        );

        $this->fileErrors = $validator->errors();

        return ! $validator->fails();
    }

    public function tambahBuku(array $data, UploadedFile $file): bool
    {
        $fileSize = $file->getSize();

        if ($fileSize === false || $fileSize > 4294967295) {
            return false;
        }

        try {
            $pathFile = $this->fileStorage->simpanFile($file);
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        $payload = [
            'id_kategori' => (int) $data['id_kategori'],
            'id_admin' => isset($data['id_admin']) ? (int) $data['id_admin'] : null,
            'judul' => trim((string) $data['judul']),
            'penulis' => trim((string) $data['penulis']),
            'penerbit' => trim((string) $data['penerbit']),
            'tahun_terbit' => (int) $data['tahun_terbit'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'file_dokumen' => $pathFile,
            'ukuran_file' => (int) $fileSize,
        ];

        try {
            $inserted = DB::transaction(fn (): bool => BukuModel::insertBuku($payload));
        } catch (Throwable $exception) {
            report($exception);
            $this->fileStorage->hapusFile($pathFile);

            return false;
        }

        if (! $inserted) {
            $this->fileStorage->hapusFile($pathFile);

            return false;
        }

        return true;
    }

    public function getDaftarBuku(): Collection
    {
        return BukuModel::getAllBuku();
    }

    public function getDetailBuku(int $idBuku): ?BukuModel
    {
        return BukuModel::getBukuById($idBuku);
    }

    public function ubahBuku(int $idBuku, array $data, ?UploadedFile $file = null, ?BukuModel $buku = null): bool
    {
        $buku ??= BukuModel::query()->find($idBuku);

        if ($buku === null) {
            return false;
        }

        $payload = [
            'id_kategori' => (int) $data['id_kategori'],
            'judul' => trim((string) $data['judul']),
            'penulis' => trim((string) $data['penulis']),
            'penerbit' => trim((string) $data['penerbit']),
            'tahun_terbit' => (int) $data['tahun_terbit'],
            'deskripsi' => $data['deskripsi'] ?? null,
        ];

        $pathLama = null;
        $pathBaru = null;

        if ($file !== null) {
            $fileSize = $file->getSize();

            if ($fileSize === false || $fileSize > 4294967295) {
                return false;
            }

            $pathLama = $buku->file_dokumen;

            try {
                $pathBaru = $this->fileStorage->simpanFile($file);
            } catch (Throwable $exception) {
                report($exception);

                return false;
            }

            $payload['file_dokumen'] = $pathBaru;
            $payload['ukuran_file'] = (int) $fileSize;
        }

        try {
            $updated = DB::transaction(fn (): bool => BukuModel::updateBuku($idBuku, $payload));
        } catch (Throwable $exception) {
            report($exception);
            if ($pathBaru !== null) {
                $this->fileStorage->hapusFile($pathBaru);
            }

            return false;
        }

        if (! $updated) {
            if ($pathBaru !== null) {
                $this->fileStorage->hapusFile($pathBaru);
            }

            return false;
        }

        if ($pathLama !== null && $pathBaru !== null && $pathLama !== $pathBaru) {
            $this->fileStorage->hapusFile($pathLama);
        }

        return true;
    }

    public function hapusBuku(int $idBuku): bool
    {
        $pathFile = BukuModel::getLokasiFile($idBuku);

        try {
            $deleted = DB::transaction(fn (): bool => BukuModel::deleteBuku($idBuku));
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        if (! $deleted) {
            return false;
        }

        if ($pathFile !== null) {
            $this->fileStorage->hapusFile($pathFile);
        }

        return true;
    }

    private function extractPayload(Request $request): array
    {
        $deskripsi = $request->filled('deskripsi') ? $request->input('deskripsi') : null;

        return [
            'id_kategori' => $request->input('id_kategori'),
            'judul' => is_string($request->input('judul')) ? trim($request->input('judul')) : $request->input('judul'),
            'penulis' => is_string($request->input('penulis')) ? trim($request->input('penulis')) : $request->input('penulis'),
            'penerbit' => is_string($request->input('penerbit')) ? trim($request->input('penerbit')) : $request->input('penerbit'),
            'tahun_terbit' => $request->input('tahun_terbit'),
            'deskripsi' => is_string($deskripsi) ? trim($deskripsi) : $deskripsi,
        ];
    }
}