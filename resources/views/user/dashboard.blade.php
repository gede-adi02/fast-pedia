@extends('layouts.user')

@section('title', 'Beranda')

@section('content')
<section class="bg-sheet border border-rule rounded-lg p-5 sm:p-10">
    <div class="max-w-2xl">
        <h1 class="font-serif text-3xl sm:text-4xl font-medium text-ink leading-tight">
            Cari referensi akademik Fakultas Sains dan Teknologi
        </h1>
        <p class="mt-3 text-sm sm:text-base text-graphite leading-relaxed">
            Saat ini tersedia <span class="font-medium text-ink tabular-nums">{{ $totalBuku }}</span> dokumen buku dalam <span class="font-medium text-ink tabular-nums">{{ $totalKategori }}</span> kategori siap dibaca dan diunduh.
        </p>

        <form method="GET" action="{{ route('user.katalog.index') }}" class="mt-6 flex flex-col sm:flex-row gap-3">
            <input type="search"
                   name="q"
                   aria-label="Cari judul, penulis, atau penerbit"
                   placeholder="Cari judul, penulis, atau penerbit"
                   class="flex-1 rounded-md border border-rule bg-sheet px-4 py-2.5 text-sm text-ink placeholder:text-graphite/60 focus:border-cobalt focus:outline-none">
            <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-cobalt rounded-md hover:bg-cobalt-dark cursor-pointer shrink-0">
                Cari buku
            </button>
        </form>
    </div>
</section>

<section class="mt-10">
    <div class="flex items-end justify-between gap-4 pb-4 border-b border-rule">
        <div>
            <h2 class="text-lg font-semibold text-ink">Koleksi terbaru</h2>
            <p class="text-sm text-graphite">Enam buku yang terakhir ditambahkan ke perpustakaan.</p>
        </div>
        <a href="{{ route('user.katalog.index') }}" class="text-sm font-medium text-cobalt hover:underline shrink-0">
            Buka katalog lengkap
        </a>
    </div>

    @if ($bukuTerbaru->isEmpty())
        <div class="mt-6 bg-sheet border border-rule rounded-lg p-8 text-center text-sm text-graphite">
            Belum ada buku yang tersedia pada katalog saat ini.
        </div>
    @else
        <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($bukuTerbaru as $buku)
                <a href="{{ route('user.katalog.show', $buku->id_buku) }}" class="group flex flex-col h-full">
                    <x-book-plate :buku="$buku" />
                    <div class="mt-3 flex-1">
                        <h3 class="text-base font-medium text-ink transition-colors duration-200 group-hover:text-cobalt leading-snug">
                            {{ $buku->judul }}
                        </h3>
                        <p class="mt-1 text-sm text-graphite">{{ $buku->penulis }}</p>
                    </div>
                    <div class="mt-2 pt-2 border-t border-rule flex items-center justify-between text-xs text-graphite">
                        <span>{{ $buku->penerbit }}</span>
                        <span class="tabular-nums">{{ $buku->ukuran_file_formatted }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>
@endsection