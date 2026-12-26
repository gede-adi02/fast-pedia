@extends('layouts.base')

@section('body')
<div class="min-h-screen flex flex-col lg:grid lg:grid-cols-12 fast-brand-gradient">
    <div class="fixed top-4 right-4 z-30">
        <x-theme-toggle compact />
    </div>

    <aside class="bg-transparent text-white lg:col-span-5 px-6 pt-6 pb-2 lg:px-12 lg:py-14 flex flex-col justify-between">
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 lg:gap-3 text-white">
                <img src="{{ asset('images/logo-fast.png') }}" alt="Logo Fakultas Sains dan Teknologi" class="h-9 lg:h-11 w-auto shrink-0 object-contain">
                <span class="font-serif text-xl lg:text-2xl font-semibold tracking-tight">FASTpedia</span>
            </a>
            <p class="mt-2 text-xs text-white/80 lg:hidden pr-12">
                Perpustakaan digital Fakultas Sains dan Teknologi
            </p>
        </div>

        <div class="hidden lg:block max-w-md">
            <h1 class="font-serif text-3xl lg:text-4xl font-medium leading-tight text-white">
                Perpustakaan digital Fakultas Sains dan Teknologi
            </h1>
            <p class="mt-4 text-sm leading-relaxed text-white/80">
                Akses koleksi buku teks, referensi praktikum, dan dokumen PDF akademik yang terorganisasi berdasarkan bidang ilmu.
            </p>
        </div>

        <p class="hidden lg:block text-xs text-white/70">
            FASTpedia - Fakultas Sains dan Teknologi
        </p>
    </aside>

    <main class="flex-1 lg:col-span-7 bg-transparent flex items-start lg:items-center justify-center px-4 sm:px-6 pt-4 pb-10 lg:py-12 lg:px-12">
        <div class="w-full max-w-md shadow-xl rounded-lg">
            @yield('content')
        </div>
    </main>
</div>
@endsection