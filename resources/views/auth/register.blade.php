@extends('layouts.auth')

@section('title', 'Registrasi')

@section('content')
<div class="bg-sheet border border-rule rounded-lg p-8">
    <h2 class="text-2xl font-semibold text-ink">Buat akun pembaca</h2>
    <p class="mt-1.5 text-sm text-graphite">Isi data berikut untuk menelusuri dan mengunduh koleksi PDF.</p>

    <div class="mt-6">
        <x-flash />
    </div>

    <form method="POST" action="{{ route('register.proses') }}" class="space-y-4">
        @csrf

        <div>
            <label for="nama_lengkap" class="block text-sm font-medium text-ink mb-1.5">Nama lengkap</label>
            <input type="text"
                   id="nama_lengkap"
                   name="nama_lengkap"
                   value="{{ old('nama_lengkap') }}"
                   required
                   maxlength="100"
                   aria-invalid="{{ $errors->has('nama_lengkap') ? 'true' : 'false' }}"
                   class="w-full rounded-md border {{ $errors->has('nama_lengkap') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
            @error('nama_lengkap')
                <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="username" class="block text-sm font-medium text-ink mb-1.5">Username</label>
            <input type="text"
                   id="username"
                   name="username"
                   value="{{ old('username') }}"
                   required
                   minlength="4"
                   maxlength="50"
                   autocomplete="username"
                   aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}"
                   class="w-full rounded-md border {{ $errors->has('username') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
            @error('username')
                <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
            @enderror
            <p class="mt-1 text-xs text-graphite">Minimal 4 karakter (huruf, angka, garis bawah, atau tanda hubung).</p>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-ink mb-1.5">Email</label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   maxlength="100"
                   autocomplete="email"
                   aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                   class="w-full rounded-md border {{ $errors->has('email') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
            @error('email')
                <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-ink mb-1.5">Password</label>
            <input type="password"
                   id="password"
                   name="password"
                   required
                   minlength="8"
                   autocomplete="new-password"
                   aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                   class="w-full rounded-md border {{ $errors->has('password') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
            @error('password')
                <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
            @enderror
            <p class="mt-1 text-xs text-graphite">Minimal 8 karakter.</p>
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-ink mb-1.5">Konfirmasi password</label>
            <input type="password"
                   id="password_confirmation"
                   name="password_confirmation"
                   required
                   minlength="8"
                   autocomplete="new-password"
                   aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}"
                   class="w-full rounded-md border {{ $errors->has('password_confirmation') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink focus:border-cobalt focus:outline-none">
            @error('password_confirmation')
                <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full mt-2 rounded-md bg-cobalt px-4 py-2.5 text-sm font-medium text-white hover:bg-cobalt-dark cursor-pointer">
            Daftar
        </button>
    </form>

    <p class="mt-6 pt-5 border-t border-rule text-sm text-graphite text-center">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-medium text-cobalt hover:underline">Kembali ke login</a>
    </p>
</div>
@endsection