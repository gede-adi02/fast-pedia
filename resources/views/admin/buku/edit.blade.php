@extends('layouts.admin')

@section('title', 'Ubah Buku')
@section('page_title', 'Ubah buku')

@section('content')
<div class="max-w-3xl bg-sheet border border-rule rounded-lg p-6 sm:p-8">
    <h2 class="text-base font-semibold text-ink">Perbarui data buku</h2>
    <p class="mt-1 text-sm text-graphite">Kosongkan unggahan PDF apabila tidak ingin mengganti dokumen lama.</p>

    <form method="POST" action="{{ route('admin.buku.update', $buku->id_buku) }}" enctype="multipart/form-data" class="mt-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="judul" class="block text-sm font-medium text-ink mb-1.5">Judul buku</label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" required maxlength="200" class="w-full rounded-md border border-rule bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="penulis" class="block text-sm font-medium text-ink mb-1.5">Penulis</label>
                <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $buku->penulis) }}" required maxlength="150" class="w-full rounded-md border border-rule bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
            </div>

            <div>
                <label for="penerbit" class="block text-sm font-medium text-ink mb-1.5">Penerbit</label>
                <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" required maxlength="150" class="w-full rounded-md border border-rule bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="id_kategori" class="block text-sm font-medium text-ink mb-1.5">Kategori</label>
                <select id="id_kategori" name="id_kategori" required class="w-full rounded-md border border-rule bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
                    <option value="">Pilih kategori</option>
                    @foreach ($daftarKategori as $kategori)
                        <option value="{{ $kategori->id_kategori }}" @selected((string) old('id_kategori', $buku->id_kategori) === (string) $kategori->id_kategori)>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="tahun_terbit" class="block text-sm font-medium text-ink mb-1.5">Tahun terbit</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required min="1000" max="{{ (int) date('Y') + 1 }}" class="w-full rounded-md border border-rule bg-sheet px-3.5 py-2 text-sm text-ink tabular-nums focus:border-cobalt focus:outline-none">
            </div>
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-medium text-ink mb-1.5">Deskripsi (opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="w-full rounded-md border border-rule bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
        </div>

        <div>
            <label for="file_dokumen" class="block text-sm font-medium text-ink mb-1.5">Ganti dokumen PDF (opsional)</label>
            <div class="mb-2.5 rounded-md border border-rule bg-paper px-3.5 py-2.5 text-xs text-graphite flex flex-wrap items-center justify-between gap-2">
                <span class="truncate">File saat ini: {{ basename($buku->file_dokumen) }}</span>
                <span class="tabular-nums shrink-0">{{ $buku->ukuran_file_formatted }}</span>
            </div>
            <input type="file"
                   id="file_dokumen"
                   name="file_dokumen"
                   accept="application/pdf,.pdf"
                   class="block w-full text-sm text-graphite file:mr-4 file:rounded-md file:border file:border-rule file:bg-paper file:px-4 file:py-2 file:text-sm file:font-medium file:text-ink hover:file:bg-cobalt-tint cursor-pointer">
            <p class="mt-1.5 text-xs text-graphite">Hanya format PDF, ukuran maksimal 20 MB.</p>
        </div>

        <div class="pt-4 border-t border-rule flex items-center gap-3">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-cobalt rounded-md hover:bg-cobalt-dark cursor-pointer">
                Simpan perubahan
            </button>
            <a href="{{ route('admin.buku.index') }}" class="px-4 py-2 text-sm font-medium text-ink border border-rule rounded-md hover:bg-paper">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection