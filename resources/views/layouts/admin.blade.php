@extends('layouts.base')

@section('body')
@php
    $adminLogin = Auth::guard('admin')->user();
    $navItems = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard'],
        ['label' => 'Data buku', 'route' => 'admin.buku.index', 'pattern' => 'admin.buku.*'],
        ['label' => 'Kategori', 'route' => 'admin.kategori.index', 'pattern' => 'admin.kategori.*'],
        ['label' => 'Kelola user', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*'],
        ['label' => 'Kelola admin', 'route' => 'admin.admins.index', 'pattern' => 'admin.admins.*'],
    ];
@endphp

<div class="min-h-screen flex bg-paper">
    <div id="admin-backdrop" class="fixed inset-0 bg-ink/40 dark:bg-black/65 z-30 hidden lg:hidden" aria-hidden="true"></div>

    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 w-60 bg-sheet border-r border-rule flex flex-col transform -translate-x-full transition-transform duration-150 lg:static lg:translate-x-0">
        <div class="h-16 px-6 flex items-center justify-between border-b border-rule">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2.5 text-ink">
                <svg class="w-6 h-6 text-cobalt shrink-0" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                    <rect x="4" y="5" width="7" height="22" rx="1" stroke="currentColor" stroke-width="2"/>
                    <rect x="13" y="8" width="6" height="19" rx="1" stroke="currentColor" stroke-width="2"/>
                    <path d="M21 7L27 25" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <line x1="2" y1="27" x2="30" y2="27" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
                <span class="font-serif text-xl font-semibold">FASTpedia</span>
            </a>
            <button type="button" id="admin-sidebar-close" class="lg:hidden p-1.5 text-graphite hover:text-ink rounded-md" aria-label="Tutup menu">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/>
                </svg>
            </button>
        </div>

        <nav class="flex-1 py-4 px-3 space-y-1" aria-label="Navigasi admin">
            @foreach ($navItems as $item)
                @php $active = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center px-3 py-2 text-sm rounded-md border-l-2 {{ $active ? 'border-cobalt bg-cobalt-tint text-cobalt font-medium' : 'border-transparent text-graphite hover:text-ink hover:bg-paper' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-rule">
            <div class="px-2">
                <p class="text-sm font-medium text-ink truncate">{{ $adminLogin?->nama_lengkap ?? 'Admin' }}</p>
                <p class="text-xs text-graphite truncate">{{ $adminLogin?->username ?? '' }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full px-3 py-2 text-sm text-left text-crimson hover:bg-crimson-tint rounded-md font-medium cursor-pointer">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
        <header class="h-16 bg-sheet border-b border-rule px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" id="admin-sidebar-open" class="lg:hidden p-2 -ml-2 text-graphite hover:text-ink rounded-md" aria-label="Buka menu" aria-expanded="false" aria-controls="admin-sidebar">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/>
                    </svg>
                </button>
                <h1 class="text-lg font-semibold text-ink truncate">@yield('page_title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <span class="hidden sm:inline text-sm text-graphite">Panel pengelola</span>
                <div class="hidden sm:block">
                    <x-theme-toggle />
                </div>
                <div class="sm:hidden">
                    <x-theme-toggle compact />
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            <div class="max-w-6xl mx-auto">
                <x-flash />
                @yield('content')
            </div>
        </main>
    </div>
</div>

<dialog id="confirm-delete-dialog" class="m-auto w-full max-w-md p-0 rounded-lg border border-rule bg-sheet text-ink backdrop:bg-ink/40 dark:backdrop:bg-black/70">
    <div class="p-6">
        <h2 id="confirm-delete-title" class="text-base font-semibold text-ink">Konfirmasi hapus</h2>
        <p id="confirm-delete-message" class="mt-2 text-sm leading-relaxed text-graphite">
            Data yang dihapus tidak dapat dikembalikan.
        </p>
        <div class="mt-6 flex items-center justify-end gap-3">
            <button type="button" id="confirm-delete-cancel" class="px-4 py-2 text-sm font-medium text-ink bg-sheet border border-rule rounded-md hover:bg-paper cursor-pointer">
                Batal
            </button>
            <button type="button" id="confirm-delete-submit" class="px-4 py-2 text-sm font-medium text-white bg-crimson rounded-md hover:opacity-90 cursor-pointer">
                Hapus
            </button>
        </div>
    </div>
</dialog>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var sidebar = document.getElementById('admin-sidebar');
    var backdrop = document.getElementById('admin-backdrop');
    var openBtn = document.getElementById('admin-sidebar-open');
    var closeBtn = document.getElementById('admin-sidebar-close');

    function setSidebar(open) {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
        if (openBtn) {
            openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
    }

    if (openBtn) openBtn.addEventListener('click', function () { setSidebar(true); });
    if (closeBtn) closeBtn.addEventListener('click', function () { setSidebar(false); });
    if (backdrop) backdrop.addEventListener('click', function () { setSidebar(false); });

    var dialog = document.getElementById('confirm-delete-dialog');
    var titleEl = document.getElementById('confirm-delete-title');
    var messageEl = document.getElementById('confirm-delete-message');
    var cancelBtn = document.getElementById('confirm-delete-cancel');
    var submitBtn = document.getElementById('confirm-delete-submit');
    var activeForm = null;

    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!dialog || typeof dialog.showModal !== 'function') return;
            event.preventDefault();
            activeForm = form;
            titleEl.textContent = form.getAttribute('data-confirm-title') || 'Konfirmasi hapus';
            messageEl.textContent = form.getAttribute('data-confirm-message') || 'Data yang dihapus tidak dapat dikembalikan.';
            dialog.showModal();
        });
    });

    if (cancelBtn) {
        cancelBtn.addEventListener('click', function () {
            activeForm = null;
            dialog.close();
        });
    }

    if (submitBtn) {
        submitBtn.addEventListener('click', function () {
            if (activeForm) {
                var target = activeForm;
                activeForm = null;
                dialog.close();
                target.submit();
            }
        });
    }

    if (dialog) {
        dialog.addEventListener('click', function (event) {
            var rect = dialog.getBoundingClientRect();
            var inside = rect.top <= event.clientY && event.clientY <= rect.top + rect.height
                && rect.left <= event.clientX && event.clientX <= rect.left + rect.width;
            if (!inside) {
                activeForm = null;
                dialog.close();
            }
        });
    }
});
</script>
@endpush