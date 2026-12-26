@extends('layouts.user')

@section('title', 'Katalog Buku')

@section('content')
<div class="pb-6 border-b border-rule flex flex-col md:flex-row md:items-end md:justify-between gap-4">
    <div>
        <h1 class="font-serif text-3xl font-medium text-ink">Katalog buku</h1>
        <p class="mt-1 text-sm text-graphite">
            @if ($kataKunci !== '' || $idKategori !== null)
                Menampilkan <span class="font-medium text-ink tabular-nums">{{ $daftarBuku->total() }}</span> hasil sesuai pencarian Anda.
            @else
                Telusuri seluruh koleksi digital perpustakaan.
            @endif
        </p>
    </div>

    <form method="GET" action="{{ route('user.katalog.index') }}" class="flex w-full md:w-auto gap-2">
        @if ($idKategori !== null)
            <input type="hidden" name="kategori" value="{{ $idKategori }}">
        @endif
        <input type="search"
               name="q"
               value="{{ $kataKunci }}"
               aria-label="Cari judul atau penulis"
               placeholder="Cari judul atau penulis"
               class="flex-1 md:w-72 rounded-md border border-rule bg-sheet px-3.5 py-2 text-sm text-ink placeholder:text-graphite/60 focus:border-cobalt focus:outline-none">
        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-cobalt rounded-md hover:bg-cobalt-dark cursor-pointer shrink-0">
            Cari
        </button>
    </form>
</div>

<div class="mt-6 lg:mt-8 grid lg:grid-cols-12 gap-6 lg:gap-8 items-start">
    <div class="lg:hidden -mx-4 px-4 sm:mx-0 sm:px-0 overflow-x-auto">
        <nav class="flex items-center gap-2 pb-1 whitespace-nowrap" aria-label="Filter kategori mobile">
            <a href="{{ route('user.katalog.index', array_filter(['q' => $kataKunci])) }}"
               class="inline-flex shrink-0 px-3.5 py-1.5 text-sm rounded-full border {{ $idKategori === null ? 'border-cobalt bg-cobalt text-white font-medium' : 'border-rule bg-sheet text-graphite' }}">
                Semua
            </a>
            @foreach ($daftarKategori as $kategori)
                <a href="{{ route('user.katalog.index', array_filter(['kategori' => $kategori->id_kategori, 'q' => $kataKunci])) }}"
                   class="inline-flex shrink-0 px-3.5 py-1.5 text-sm rounded-full border {{ $idKategori === (int) $kategori->id_kategori ? 'border-cobalt bg-cobalt text-white font-medium' : 'border-rule bg-sheet text-graphite' }}">
                    {{ $kategori->nama_kategori }}
                </a>
            @endforeach
        </nav>
    </div>

    <aside class="hidden lg:block lg:col-span-3">
        <div class="bg-sheet border border-rule rounded-lg p-4">
            <p class="px-2 pb-2 text-sm font-semibold text-ink border-b border-rule">Kategori</p>
            <nav class="mt-2 space-y-1" aria-label="Filter kategori">
                <a href="{{ route('user.katalog.index', array_filter(['q' => $kataKunci])) }}"
                   class="block px-3 py-2 text-sm rounded-md {{ $idKategori === null ? 'bg-cobalt-tint text-cobalt font-medium' : 'text-graphite hover:text-ink hover:bg-paper' }}">
                    Semua kategori
                </a>
                @foreach ($daftarKategori as $kategori)
                    <a href="{{ route('user.katalog.index', array_filter(['kategori' => $kategori->id_kategori, 'q' => $kataKunci])) }}"
                       class="block px-3 py-2 text-sm rounded-md {{ $idKategori === (int) $kategori->id_kategori ? 'bg-cobalt-tint text-cobalt font-medium' : 'text-graphite hover:text-ink hover:bg-paper' }}">
                        {{ $kategori->nama_kategori }}
                    </a>
                @endforeach
            </nav>
        </div>
    </aside>

    <div class="lg:col-span-9">
        @if ($pesanKosong !== null)
            <div class="bg-sheet border border-rule rounded-lg p-10 text-center">
                <p class="text-base font-medium text-ink">{{ $pesanKosong }}</p>
                <p class="mt-1.5 text-sm text-graphite">Coba kata kunci lain atau tampilkan semua kategori.</p>
                <a href="{{ route('user.katalog.index') }}" class="mt-4 inline-flex px-4 py-2 text-sm font-medium text-white bg-cobalt rounded-md hover:bg-cobalt-dark">
                    Reset pencarian
                </a>
            </div>
        @else
            <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach ($daftarBuku as $buku)
                    <a href="{{ route('user.katalog.show', $buku->id_buku) }}" class="group flex flex-col h-full">
                        <x-book-plate :buku="$buku" />
                        <div class="mt-3 flex-1">
                            <h2 class="text-base font-medium text-ink transition-colors duration-200 group-hover:text-cobalt leading-snug">
                                {{ $buku->judul }}
                            </h2>
                            <p class="mt-1 text-sm text-graphite">{{ $buku->penulis }}</p>
                        </div>
                        <div class="mt-2 pt-2 border-t border-rule flex items-center justify-between text-xs text-graphite">
                            <span class="truncate mr-2">{{ $buku->penerbit }}</span>
                            <span class="tabular-nums shrink-0">{{ $buku->ukuran_file_formatted }}</span>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($daftarBuku->hasPages())
                <div class="mt-8">
                    {{ $daftarBuku->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection