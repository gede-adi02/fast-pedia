@extends('layouts.base')

@section('body')
<div class="min-h-screen grid lg:grid-cols-12">
    <div class="fixed top-4 right-4 z-30">
        <x-theme-toggle compact />
    </div>

    <aside class="bg-cobalt text-white lg:col-span-5 px-8 py-10 lg:px-12 lg:py-14 flex flex-col justify-between">
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-white">
                <svg class="w-8 h-8 shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <rect x="4" y="5" width="7" height="22" rx="1" stroke="currentColor" stroke-width="1.8"/>
                    <rect x="13" y="8" width="6" height="19" rx="1" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M21 7L27 25" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    <line x1="2" y1="27" x2="30" y2="27" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <span class="font-serif text-2xl font-semibold tracking-tight">FASTpedia</span>
            </a>
        </div>

        <div class="mt-12 lg:mt-0 max-w-md">
            <h1 class="font-serif text-3xl lg:text-4xl font-medium leading-tight text-white">
                Perpustakaan digital Fakultas Sains dan Teknologi
            </h1>
            <p class="mt-4 text-sm leading-relaxed text-white/80">
                Akses koleksi buku teks, referensi praktikum, dan dokumen PDF akademik yang terorganisasi berdasarkan bidang ilmu.
            </p>
        </div>

        <p class="mt-10 lg:mt-0 text-xs text-white/70">
            FASTpedia - Fakultas Sains dan Teknologi
        </p>
    </aside>

    <main class="lg:col-span-7 bg-paper flex items-center justify-center px-6 py-12 lg:px-12">
        <div class="w-full max-w-md">
            @yield('content')
        </div>
    </main>
</div>
@endsection