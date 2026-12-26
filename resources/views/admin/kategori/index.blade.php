@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('page_title', 'Kategori')

@section('content')
<div class="bg-sheet border border-rule rounded-lg">
    <div class="px-6 py-4 border-b border-rule flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-base font-semibold text-ink">Daftar kategori</h2>
            <p class="text-sm text-graphite">Kategori yang masih dipakai oleh buku tidak dapat dihapus.</p>
        </div>
        <a href="{{ route('admin.kategori.create') }}" class="inline-flex justify-center px-4 py-2 text-sm font-medium text-white bg-cobalt rounded-md hover:bg-cobalt-dark shrink-0">
            Tambah kategori
        </a>
    </div>

    @if ($daftarKategori->isEmpty())
        <div class="p-8 text-center">
            <p class="text-sm text-graphite">Belum ada kategori buku.</p>
            <a href="{{ route('admin.kategori.create') }}" class="mt-3 inline-block text-sm font-medium text-cobalt hover:underline">
                Tambah kategori pertama
            </a>
        </div>
    @else
        <div class="md:hidden divide-y divide-rule">
            @foreach ($daftarKategori as $kategori)
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-medium text-ink">{{ $kategori->nama_kategori }}</p>
                            <p class="mt-0.5 text-xs text-graphite line-clamp-2">{{ $kategori->deskripsi ?: 'Belum ada deskripsi.' }}</p>
                        </div>
                        <span class="shrink-0 inline-flex rounded px-2 py-0.5 text-xs font-medium bg-cobalt-tint text-cobalt tabular-nums">
                            {{ $kategori->buku_count }} buku
                        </span>
                    </div>
                    <div class="flex items-center gap-2 pt-2 border-t border-rule/60">
                        <a href="{{ route('admin.kategori.edit', $kategori->id_kategori) }}" class="flex-1 text-center px-3 py-1.5 text-xs font-medium text-cobalt border border-rule rounded-md hover:bg-paper">
                            Ubah
                        </a>
                        @if ($kategori->buku_count > 0)
                            <button type="button" disabled aria-disabled="true" class="flex-1 px-3 py-1.5 text-xs font-medium text-graphite/60 border border-rule rounded-md cursor-not-allowed" title="Kategori masih digunakan oleh data buku">
                                Hapus
                            </button>
                        @else
                            <form method="POST"
                                  action="{{ route('admin.kategori.destroy', $kategori->id_kategori) }}"
                                  class="flex-1"
                                  data-confirm
                                  data-confirm-title="Hapus kategori"
                                  data-confirm-message="Kategori {{ $kategori->nama_kategori }} akan dihapus permanen.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full px-3 py-1.5 text-xs font-medium text-crimson border border-crimson/30 rounded-md hover:bg-crimson-tint cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-paper border-b border-rule text-graphite">
                    <tr>
                        <th class="px-6 py-3 font-medium">Nama kategori</th>
                        <th class="px-6 py-3 font-medium">Deskripsi</th>
                        <th class="px-6 py-3 font-medium text-right">Jumlah buku</th>
                        <th class="px-6 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rule">
                    @foreach ($daftarKategori as $kategori)
                        <tr class="hover:bg-paper/60">
                            <td class="px-6 py-3.5 font-medium text-ink whitespace-nowrap">{{ $kategori->nama_kategori }}</td>
                            <td class="px-6 py-3.5 text-graphite max-w-md">{{ $kategori->deskripsi ?: 'Belum ada deskripsi.' }}</td>
                            <td class="px-6 py-3.5 text-right text-graphite tabular-nums">{{ $kategori->buku_count }}</td>
                            <td class="px-6 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.kategori.edit', $kategori->id_kategori) }}" class="font-medium text-cobalt hover:underline mr-4">
                                    Ubah
                                </a>
                                @if ($kategori->buku_count > 0)
                                    <button type="button" disabled aria-disabled="true" class="text-graphite/60 cursor-not-allowed" title="Kategori masih digunakan oleh data buku">Hapus</button>
                                @else
                                    <form method="POST"
                                          action="{{ route('admin.kategori.destroy', $kategori->id_kategori) }}"
                                          class="inline"
                                          data-confirm
                                          data-confirm-title="Hapus kategori"
                                          data-confirm-message="Kategori {{ $kategori->nama_kategori }} akan dihapus permanen.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-crimson hover:underline cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($daftarKategori->hasPages())
            <div class="px-6 py-4 border-t border-rule">
                {{ $daftarKategori->links() }}
            </div>
        @endif
    @endif
</div>
@endsection