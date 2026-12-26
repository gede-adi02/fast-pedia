@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')

@section('content')
<div class="bg-rule border border-rule rounded-lg overflow-hidden grid grid-cols-2 lg:grid-cols-4 gap-px">
    <div class="bg-sheet p-4 sm:p-6">
        <p class="text-xs sm:text-sm text-graphite">Total buku</p>
        <p class="mt-1.5 sm:mt-2 text-2xl sm:text-3xl font-semibold text-ink tabular-nums">{{ $totalBuku }}</p>
    </div>
    <div class="bg-sheet p-4 sm:p-6">
        <p class="text-xs sm:text-sm text-graphite">Kategori</p>
        <p class="mt-1.5 sm:mt-2 text-2xl sm:text-3xl font-semibold text-ink tabular-nums">{{ $totalKategori }}</p>
    </div>
    <div class="bg-sheet p-4 sm:p-6">
        <p class="text-xs sm:text-sm text-graphite">Pengguna terdaftar</p>
        <p class="mt-1.5 sm:mt-2 text-2xl sm:text-3xl font-semibold text-ink tabular-nums">{{ $totalUser }}</p>
    </div>
    <div class="bg-sheet p-4 sm:p-6">
        <p class="text-xs sm:text-sm text-graphite">Admin</p>
        <p class="mt-1.5 sm:mt-2 text-2xl sm:text-3xl font-semibold text-ink tabular-nums">{{ $totalAdmin }}</p>
    </div>
</div>

<section class="mt-8 bg-sheet border border-rule rounded-lg">
    <div class="px-6 py-4 border-b border-rule flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-base font-semibold text-ink">Buku terbaru</h2>
            <p class="text-sm text-graphite">Lima entri terakhir yang ditambahkan ke koleksi.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.buku.create') }}" class="px-3.5 py-2 text-sm font-medium text-white bg-cobalt rounded-md hover:bg-cobalt-dark">
                Tambah buku
            </a>
            <a href="{{ route('admin.buku.index') }}" class="px-3.5 py-2 text-sm font-medium text-ink border border-rule rounded-md hover:bg-paper">
                Lihat semua
            </a>
        </div>
    </div>

    @if ($bukuTerbaru->isEmpty())
        <div class="p-8 text-center">
            <p class="text-sm text-graphite">Belum ada data buku yang ditambahkan.</p>
            <a href="{{ route('admin.buku.create') }}" class="mt-3 inline-block text-sm font-medium text-cobalt hover:underline">
                Tambah buku pertama
            </a>
        </div>
    @else
        <div class="md:hidden divide-y divide-rule">
            @foreach ($bukuTerbaru as $buku)
                <div class="p-4 flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-medium text-ink leading-snug">{{ $buku->judul }}</p>
                        <p class="mt-0.5 text-xs text-graphite truncate">{{ $buku->penulis }}</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-graphite">
                            <span class="inline-flex rounded px-2 py-0.5 bg-cobalt-tint text-cobalt font-medium">
                                {{ $buku->kategori?->nama_kategori ?? 'Tanpa kategori' }}
                            </span>
                            <span class="tabular-nums">{{ $buku->tahun_terbit }}</span>
                            <span class="tabular-nums">{{ $buku->ukuran_file_formatted }}</span>
                        </div>
                    </div>
                    <a href="{{ route('admin.buku.edit', $buku->id_buku) }}" class="shrink-0 px-3 py-1.5 text-xs font-medium text-cobalt border border-rule rounded-md hover:bg-paper">
                        Ubah
                    </a>
                </div>
            @endforeach
        </div>

        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-paper border-b border-rule text-graphite">
                    <tr>
                        <th class="px-6 py-3 font-medium">Judul</th>
                        <th class="px-6 py-3 font-medium">Penulis</th>
                        <th class="px-6 py-3 font-medium">Kategori</th>
                        <th class="px-6 py-3 font-medium">Tahun</th>
                        <th class="px-6 py-3 font-medium">Ukuran</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rule">
                    @foreach ($bukuTerbaru as $buku)
                        <tr class="hover:bg-paper/60">
                            <td class="px-6 py-3.5 font-medium text-ink">{{ $buku->judul }}</td>
                            <td class="px-6 py-3.5 text-graphite">{{ $buku->penulis }}</td>
                            <td class="px-6 py-3.5 text-graphite">{{ $buku->kategori?->nama_kategori ?? 'Tanpa kategori' }}</td>
                            <td class="px-6 py-3.5 text-graphite tabular-nums">{{ $buku->tahun_terbit }}</td>
                            <td class="px-6 py-3.5 text-graphite tabular-nums">{{ $buku->ukuran_file_formatted }}</td>
                            <td class="px-6 py-3.5 text-right">
                                <a href="{{ route('admin.buku.edit', $buku->id_buku) }}" class="font-medium text-cobalt hover:underline">Ubah</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection