@extends('layouts.base')

@section('body')
@php
    $userLogin = Auth::guard('user')->user();
@endphp

<div class="min-h-screen flex flex-col bg-paper">
    <header class="bg-sheet border-b border-rule sticky top-0 z-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-8 min-w-0">
                <a href="{{ route('user.dashboard') }}" class="inline-flex items-center gap-2.5 text-ink shrink-0">
                    <svg class="w-6 h-6 text-cobalt" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <rect x="4" y="5" width="7" height="22" rx="1" stroke="currentColor" stroke-width="2"/>
                        <rect x="13" y="8" width="6" height="19" rx="1" stroke="currentColor" stroke-width="2"/>
                        <path d="M21 7L27 25" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <line x1="2" y1="27" x2="30" y2="27" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <span class="font-serif text-xl font-semibold">FASTpedia</span>
                </a>

                <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi utama">
                    <a href="{{ route('user.dashboard') }}"
                       class="px-3 py-1.5 text-sm rounded-md {{ request()->routeIs('user.dashboard') ? 'bg-cobalt-tint text-cobalt font-medium' : 'text-graphite hover:text-ink hover:bg-paper' }}">
                        Beranda
                    </a>
                    <a href="{{ route('user.katalog.index') }}"
                       class="px-3 py-1.5 text-sm rounded-md {{ request()->routeIs('user.katalog.*') ? 'bg-cobalt-tint text-cobalt font-medium' : 'text-graphite hover:text-ink hover:bg-paper' }}">
                        Katalog buku
                    </a>
                </nav>
            </div>

            <div class="hidden md:flex items-center gap-3 shrink-0">
                <x-theme-toggle />
                <span class="text-sm text-graphite truncate max-w-40">{{ $userLogin?->nama_lengkap ?? 'Pengguna' }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 text-sm font-medium text-ink border border-rule rounded-md hover:bg-paper cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>

            <div class="flex items-center gap-2 md:hidden shrink-0">
                <x-theme-toggle compact />
                <button type="button" id="user-menu-toggle" class="p-2 -mr-2 text-graphite hover:text-ink rounded-md" aria-label="Toggle menu" aria-expanded="false" aria-controls="user-mobile-menu">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        </div>

        <div id="user-mobile-menu" class="hidden md:hidden border-t border-rule bg-sheet px-4 py-3 space-y-1">
            <a href="{{ route('user.dashboard') }}" class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('user.dashboard') ? 'bg-cobalt-tint text-cobalt font-medium' : 'text-graphite' }}">
                Beranda
            </a>
            <a href="{{ route('user.katalog.index') }}" class="block px-3 py-2 text-sm rounded-md {{ request()->routeIs('user.katalog.*') ? 'bg-cobalt-tint text-cobalt font-medium' : 'text-graphite' }}">
                Katalog buku
            </a>
            <div class="pt-2 mt-2 border-t border-rule flex items-center justify-between px-3">
                <span class="text-sm text-graphite truncate">{{ $userLogin?->nama_lengkap ?? 'Pengguna' }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-crimson cursor-pointer">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <x-flash />
        @yield('content')
    </main>

    <footer class="border-t border-rule bg-sheet mt-auto">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-graphite">
            <span>FASTpedia - Perpustakaan digital Fakultas Sains dan Teknologi</span>
            <span>Seluruh dokumen tersedia dalam format PDF</span>
        </div>
    </footer>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.getElementById('user-menu-toggle');
    var menu = document.getElementById('user-mobile-menu');
    if (toggle && menu) {
        toggle.addEventListener('click', function () {
            var isHidden = menu.classList.toggle('hidden');
            toggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });
    }
});
</script>
@endpush