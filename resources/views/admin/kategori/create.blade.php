@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page_title', 'Tambah kategori')

@section('content')
<div class="max-w-2xl bg-sheet border border-rule rounded-lg p-6 sm:p-8">
    <h2 class="text-base font-semibold text-ink">Kategori baru</h2>
    <p class="mt-1 text-sm text-graphite">Gunakan nama yang singkat dan jelas untuk pengelompokan katalog.</p>

    <form method="POST" action="{{ route('admin.kategori.store') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <label for="nama_kategori" class="block text-sm font-medium text-ink mb-1.5">Nama kategori</label>
            <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" required maxlength="100" aria-invalid="{{ $errors->has('nama_kategori') ? 'true' : 'false' }}" class="w-full rounded-md border {{ $errors->has('nama_kategori') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
            @error('nama_kategori')
                <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-medium text-ink mb-1.5">Deskripsi (opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="1000" aria-invalid="{{ $errors->has('deskripsi') ? 'true' : 'false' }}" class="w-full rounded-md border {{ $errors->has('deskripsi') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">{{ old('deskripsi') }}</textarea>
            <p class="mt-1 text-xs text-graphite">Maksimal 1000 karakter.</p>
            @error('deskripsi')
                <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-4 border-t border-rule flex items-center gap-3">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-cobalt rounded-md hover:bg-cobalt-dark cursor-pointer">
                Simpan kategori
            </button>
            <a href="{{ route('admin.kategori.index') }}" class="px-4 py-2 text-sm font-medium text-ink border border-rule rounded-md hover:bg-paper">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection