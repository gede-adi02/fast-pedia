@extends('layouts.base')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('body')
<main class="min-h-screen bg-transparent flex items-center justify-center px-6 py-12">
    <div class="w-full max-w-md bg-sheet border border-rule rounded-lg p-8 text-center">
        <p class="text-sm font-medium text-cobalt tabular-nums">404</p>
        <h1 class="mt-2 font-serif text-2xl font-medium text-ink">Halaman tidak ditemukan</h1>
        <p class="mt-3 text-sm leading-relaxed text-graphite">
            Halaman yang Anda cari tidak tersedia atau telah dipindahkan.
        </p>
        <a href="{{ route('home') }}" class="mt-6 inline-flex px-4 py-2 text-sm font-medium text-white bg-cobalt rounded-md hover:bg-cobalt-dark">
            Kembali ke beranda
        </a>
    </div>
</main>
@endsection
