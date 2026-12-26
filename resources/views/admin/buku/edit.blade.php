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
            <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" required maxlength="200" aria-invalid="{{ $errors->has('judul') ? 'true' : 'false' }}" class="w-full rounded-md border {{ $errors->has('judul') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
            @error('judul')
                <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="penulis" class="block text-sm font-medium text-ink mb-1.5">Penulis</label>
                <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $buku->penulis) }}" required maxlength="150" aria-invalid="{{ $errors->has('penulis') ? 'true' : 'false' }}" class="w-full rounded-md border {{ $errors->has('penulis') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
                @error('penulis')
                    <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="penerbit" class="block text-sm font-medium text-ink mb-1.5">Penerbit</label>
                <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" required maxlength="150" aria-invalid="{{ $errors->has('penerbit') ? 'true' : 'false' }}" class="w-full rounded-md border {{ $errors->has('penerbit') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
                @error('penerbit')
                    <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="id_kategori" class="block text-sm font-medium text-ink mb-1.5">Kategori</label>
                <select id="id_kategori" name="id_kategori" required aria-invalid="{{ $errors->has('id_kategori') ? 'true' : 'false' }}" class="w-full rounded-md border {{ $errors->has('id_kategori') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
                    <option value="">Pilih kategori</option>
                    @foreach ($daftarKategori as $kategori)
                        <option value="{{ $kategori->id_kategori }}" @selected((string) old('id_kategori', $buku->id_kategori) === (string) $kategori->id_kategori)>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('id_kategori')
                    <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tahun_terbit" class="block text-sm font-medium text-ink mb-1.5">Tahun terbit</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required min="1000" max="{{ (int) date('Y') + 1 }}" step="1" maxlength="4" inputmode="numeric" oninput="if (this.value.length > 4) this.value = this.value.slice(0, 4);" aria-invalid="{{ $errors->has('tahun_terbit') ? 'true' : 'false' }}" class="w-full rounded-md border {{ $errors->has('tahun_terbit') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink tabular-nums focus:border-cobalt focus:outline-none">
                @error('tahun_terbit')
                    <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-medium text-ink mb-1.5">Deskripsi (opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="2000" aria-invalid="{{ $errors->has('deskripsi') ? 'true' : 'false' }}" class="w-full rounded-md border {{ $errors->has('deskripsi') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
            <p class="mt-1 text-xs text-graphite">Maksimal 2000 karakter.</p>
            @error('deskripsi')
                <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="cover_gambar" class="block text-sm font-medium text-ink mb-1.5">Gambar cover (opsional)</label>
            @if (! empty($buku->cover_gambar))
                <div class="mb-3 flex flex-wrap items-center gap-4 rounded-md border border-rule bg-paper p-3">
                    <img src="{{ Storage::disk('public')->url($buku->cover_gambar) }}"
                         alt="Cover {{ $buku->judul }}"
                         class="h-24 w-18 rounded border border-rule object-cover shrink-0">
                    <div class="space-y-1.5 text-xs text-graphite">
                        <p class="font-medium text-ink">Cover saat ini terpasang</p>
                        <label class="inline-flex items-center gap-2 cursor-pointer text-crimson">
                            <input type="checkbox" name="hapus_cover" value="1" class="rounded border-rule">
                            <span>Hapus gambar cover saat ini</span>
                        </label>
                    </div>
                </div>
            @endif
            <input type="file"
                   id="cover_gambar"
                   name="cover_gambar"
                   accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp"
                   aria-invalid="{{ $errors->has('cover_gambar') ? 'true' : 'false' }}"
                   class="block w-full text-sm text-graphite file:mr-4 file:rounded-md file:border file:border-rule file:bg-paper file:px-4 file:py-2 file:text-sm file:font-medium file:text-ink hover:file:bg-cobalt-tint cursor-pointer">
            @error('cover_gambar')
                <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
            @enderror
            <p class="mt-1.5 text-xs text-graphite">Format JPG, PNG, atau WebP, ukuran maksimal 2 MB. Kosongkan jika tidak ingin mengganti cover.</p>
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
                   aria-invalid="{{ $errors->has('file_dokumen') ? 'true' : 'false' }}"
                   class="block w-full text-sm text-graphite file:mr-4 file:rounded-md file:border file:border-rule file:bg-paper file:px-4 file:py-2 file:text-sm file:font-medium file:text-ink hover:file:bg-cobalt-tint cursor-pointer">
            @error('file_dokumen')
                <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
            @enderror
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