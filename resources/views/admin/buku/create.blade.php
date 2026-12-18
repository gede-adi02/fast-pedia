@extends('layouts.admin')

@section('title', 'Tambah Buku')
@section('page_title', 'Tambah buku')

@section('content')
<div class="max-w-3xl bg-sheet border border-rule rounded-lg p-6 sm:p-8">
    <h2 class="text-base font-semibold text-ink">Unggah buku baru</h2>
    <p class="mt-1 text-sm text-graphite">Lengkapi metadata dan lampirkan dokumen PDF maksimal 20 MB.</p>

    @if ($daftarKategori->isEmpty())
        <div class="mt-6 rounded-md border border-crimson/30 bg-crimson-tint px-4 py-3 text-sm text-crimson">
            Belum ada kategori tersedia.
            <a href="{{ route('admin.kategori.create') }}" class="font-medium underline">Tambah kategori terlebih dahulu</a>.
        </div>
    @endif

    <form method="POST" action="{{ route('admin.buku.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="judul" class="block text-sm font-medium text-ink mb-1.5">Judul buku</label>
            <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required maxlength="200" class="w-full rounded-md border border-rule bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="penulis" class="block text-sm font-medium text-ink mb-1.5">Penulis</label>
                <input type="text" id="penulis" name="penulis" value="{{ old('penulis') }}" required maxlength="150" class="w-full rounded-md border border-rule bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
            </div>

            <div>
                <label for="penerbit" class="block text-sm font-medium text-ink mb-1.5">Penerbit</label>
                <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit') }}" required maxlength="150" class="w-full rounded-md border border-rule bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="id_kategori" class="block text-sm font-medium text-ink mb-1.5">Kategori</label>
                <select id="id_kategori" name="id_kategori" required class="w-full rounded-md border border-rule bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
                    <option value="">Pilih kategori</option>
                    @foreach ($daftarKategori as $kategori)
                        <option value="{{ $kategori->id_kategori }}" @selected((string) old('id_kategori') === (string) $kategori->id_kategori)>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="tahun_terbit" class="block text-sm font-medium text-ink mb-1.5">Tahun terbit</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', date('Y')) }}" required min="1000" max="{{ (int) date('Y') + 1 }}" class="w-full rounded-md border border-rule bg-sheet px-3.5 py-2 text-sm text-ink tabular-nums focus:border-cobalt focus:outline-none">
            </div>
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-medium text-ink mb-1.5">Deskripsi (opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="w-full rounded-md border border-rule bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">{{ old('deskripsi') }}</textarea>
        </div>

        <div>
            <label for="file_dokumen" class="block text-sm font-medium text-ink mb-1.5">Dokumen PDF</label>
            <input type="file"
                   id="file_dokumen"
                   name="file_dokumen"
                   accept="application/pdf,.pdf"
                   required
                   class="block w-full text-sm text-graphite file:mr-4 file:rounded-md file:border file:border-rule file:bg-paper file:px-4 file:py-2 file:text-sm file:font-medium file:text-ink hover:file:bg-cobalt-tint cursor-pointer">
            <p class="mt-1.5 text-xs text-graphite">Hanya format PDF, ukuran maksimal 20 MB.</p>
        </div>

        <div class="pt-4 border-t border-rule flex items-center gap-3">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-cobalt rounded-md hover:bg-cobalt-dark cursor-pointer">
                Simpan buku
            </button>
            <a href="{{ route('admin.buku.index') }}" class="px-4 py-2 text-sm font-medium text-ink border border-rule rounded-md hover:bg-paper">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection