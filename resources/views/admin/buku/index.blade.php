@extends('layouts.admin')

@section('title', 'Data Buku')
@section('page_title', 'Data buku')

@section('content')
<div class="bg-sheet border border-rule rounded-lg">
    <div class="px-6 py-4 border-b border-rule flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-base font-semibold text-ink">Koleksi buku</h2>
            <p class="text-sm text-graphite">Kelola metadata buku dan file dokumen PDF yang tersimpan.</p>
        </div>
        <a href="{{ route('admin.buku.create') }}" class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white bg-cobalt rounded-md hover:bg-cobalt-dark shrink-0">
            Tambah buku
        </a>
    </div>

    @if ($daftarBuku->isEmpty())
        <div class="p-8 text-center">
            <p class="text-sm text-graphite">Belum ada buku di dalam koleksi.</p>
            <a href="{{ route('admin.buku.create') }}" class="mt-3 inline-block text-sm font-medium text-cobalt hover:underline">
                Tambah buku pertama
            </a>
        </div>
    @else
        <div class="md:hidden divide-y divide-rule">
            @foreach ($daftarBuku as $buku)
                <div class="p-4 space-y-3">
                    <div>
                        <p class="font-medium text-ink leading-snug">{{ $buku->judul }}</p>
                        <p class="mt-0.5 text-xs text-graphite">{{ $buku->penulis }} &middot; {{ $buku->penerbit }}</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-graphite">
                            <span class="inline-flex rounded px-2 py-0.5 bg-cobalt-tint text-cobalt font-medium">
                                {{ $buku->kategori?->nama_kategori ?? 'Tanpa kategori' }}
                            </span>
                            <span class="tabular-nums">{{ $buku->tahun_terbit }}</span>
                            <span class="tabular-nums">{{ $buku->ukuran_file_formatted }}</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 pt-2 border-t border-rule/60">
                        <a href="{{ route('admin.buku.edit', $buku->id_buku) }}" class="flex-1 text-center px-3 py-1.5 text-xs font-medium text-cobalt border border-rule rounded-md hover:bg-paper">
                            Ubah
                        </a>
                        <form method="POST"
                              action="{{ route('admin.buku.destroy', $buku->id_buku) }}"
                              class="flex-1"
                              data-confirm
                              data-confirm-title="Hapus buku"
                              data-confirm-message="Buku {{ $buku->judul }} beserta file PDF terkait akan dihapus permanen.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full px-3 py-1.5 text-xs font-medium text-crimson border border-crimson/30 rounded-md hover:bg-crimson-tint cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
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
                        <th class="px-6 py-3 font-medium">Ukuran PDF</th>
                        <th class="px-6 py-3 font-medium">Pengunggah</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rule">
                    @foreach ($daftarBuku as $buku)
                        <tr class="hover:bg-paper/60">
                            <td class="px-6 py-3.5">
                                <p class="font-medium text-ink">{{ $buku->judul }}</p>
                                <p class="text-xs text-graphite">{{ $buku->penerbit }}</p>
                            </td>
                            <td class="px-6 py-3.5 text-graphite">{{ $buku->penulis }}</td>
                            <td class="px-6 py-3.5 text-graphite whitespace-nowrap">{{ $buku->kategori?->nama_kategori ?? 'Tanpa kategori' }}</td>
                            <td class="px-6 py-3.5 text-graphite tabular-nums">{{ $buku->tahun_terbit }}</td>
                            <td class="px-6 py-3.5 text-graphite tabular-nums whitespace-nowrap">{{ $buku->ukuran_file_formatted }}</td>
                            <td class="px-6 py-3.5 text-graphite whitespace-nowrap">{{ $buku->admin?->nama_lengkap ?? 'Admin tidak tersedia' }}</td>
                            <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.buku.edit', $buku->id_buku) }}" class="font-medium text-cobalt hover:underline mr-4">
                                    Ubah
                                </a>
                                <form method="POST"
                                      action="{{ route('admin.buku.destroy', $buku->id_buku) }}"
                                      class="inline"
                                      data-confirm
                                      data-confirm-title="Hapus buku"
                                      data-confirm-message="Buku {{ $buku->judul }} beserta file PDF terkait akan dihapus permanen.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-crimson hover:underline cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($daftarBuku->hasPages())
            <div class="px-6 py-4 border-t border-rule">
                {{ $daftarBuku->links() }}
            </div>
        @endif
    @endif
</div>
@endsection