@extends('layouts.admin')

@section('title', 'Ubah User')
@section('page_title', 'Ubah user')

@section('content')
<div class="max-w-2xl bg-sheet border border-rule rounded-lg p-6 sm:p-8">
    <h2 class="text-base font-semibold text-ink">Perbarui akun user</h2>
    <p class="mt-1 text-sm text-graphite">Kosongkan kolom password jika tidak ingin mengganti password lama.</p>

    <form method="POST" action="{{ route('admin.users.update', $user->id_user) }}" class="mt-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="nama_lengkap" class="block text-sm font-medium text-ink mb-1.5">Nama lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required maxlength="100" aria-invalid="{{ $errors->has('nama_lengkap') ? 'true' : 'false' }}" class="w-full rounded-md border {{ $errors->has('nama_lengkap') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
            @error('nama_lengkap')
                <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="username" class="block text-sm font-medium text-ink mb-1.5">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required minlength="4" maxlength="50" aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}" class="w-full rounded-md border {{ $errors->has('username') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
                @error('username')
                    <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-ink mb-1.5">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="100" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" class="w-full rounded-md border {{ $errors->has('email') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
                @error('email')
                    <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-medium text-ink mb-1.5">Password baru (opsional)</label>
                <input type="password" id="password" name="password" minlength="8" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" class="w-full rounded-md border {{ $errors->has('password') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
                @error('password')
                    <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-ink mb-1.5">Konfirmasi password baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}" class="w-full rounded-md border {{ $errors->has('password_confirmation') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
                @error('password_confirmation')
                    <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="pt-4 border-t border-rule flex items-center gap-3">
            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-cobalt rounded-md hover:bg-cobalt-dark cursor-pointer">
                Simpan perubahan
            </button>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-sm font-medium text-ink border border-rule rounded-md hover:bg-paper">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection