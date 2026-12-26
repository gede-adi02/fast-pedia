@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="bg-sheet border border-rule rounded-lg p-8">
    <h2 class="text-2xl font-semibold text-ink">Masuk ke FASTpedia</h2>
    <p class="mt-1.5 text-sm text-graphite">Gunakan username dan password akun Anda.</p>

    <div class="mt-6">
        <x-flash />
    </div>

    <form method="POST" action="{{ route('login.proses') }}" class="space-y-4">
        @csrf

        <div>
            <label for="username" class="block text-sm font-medium text-ink mb-1.5">Username</label>
            <input type="text"
                   id="username"
                   name="username"
                   value="{{ old('username') }}"
                   required
                   autofocus
                   autocomplete="username"
                   aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}"
                   class="w-full rounded-md border {{ $errors->has('username') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink placeholder:text-graphite/60 focus:border-cobalt focus:outline-none">
            @error('username')
                <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-ink mb-1.5">Password</label>
            <input type="password"
                   id="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                   class="w-full rounded-md border {{ $errors->has('password') ? 'border-crimson' : 'border-rule' }} bg-sheet px-3.5 py-2 text-sm text-ink placeholder:text-graphite/60 focus:border-cobalt focus:outline-none">
            @error('password')
                <p class="mt-1 text-xs text-crimson">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="w-full mt-2 rounded-md bg-cobalt px-4 py-2.5 text-sm font-medium text-white hover:bg-cobalt-dark cursor-pointer">
            Login
        </button>
    </form>

    <p class="mt-6 pt-5 border-t border-rule text-sm text-graphite text-center">
        Belum punya akun pembaca?
        <a href="{{ route('register') }}" class="font-medium text-cobalt hover:underline">Daftar sekarang</a>
    </p>
</div>
@endsection