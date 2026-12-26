@extends('layouts.user')

@section('title', $buku->judul)

@section('content')
<div class="mb-6">
    <a href="{{ route('user.katalog.index') }}" class="text-sm font-medium text-cobalt hover:underline">
        Kembali ke katalog
    </a>
</div>

<article class="bg-sheet border border-rule rounded-lg p-5 sm:p-10">
    <div class="grid md:grid-cols-12 gap-8 lg:gap-12 items-start">
        <div class="md:col-span-4 space-y-4">
            <x-book-plate :buku="$buku" size="lg" />

            <a href="{{ route('user.katalog.download', $buku->id_buku) }}"
               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-cobalt rounded-md hover:bg-cobalt-dark">
                Unduh PDF ({{ $buku->ukuran_file_formatted }})
            </a>
        </div>

        <div class="md:col-span-8">
            <span class="inline-flex rounded px-2.5 py-1 text-xs font-medium bg-cobalt-tint text-cobalt">
                {{ $buku->kategori?->nama_kategori ?? 'Tanpa kategori' }}
            </span>

            <h1 class="mt-3 font-serif text-3xl sm:text-4xl font-medium text-ink leading-tight">
                {{ $buku->judul }}
            </h1>

            <p class="mt-2 text-base text-graphite">
                {{ $buku->penulis }}
            </p>

            <dl class="mt-8 border-t border-rule divide-y divide-rule text-sm">
                <div class="py-3 grid sm:grid-cols-3 gap-1">
                    <dt class="text-graphite">Penerbit</dt>
                    <dd class="sm:col-span-2 text-ink font-medium">{{ $buku->penerbit }}</dd>
                </div>
                <div class="py-3 grid sm:grid-cols-3 gap-1">
                    <dt class="text-graphite">Tahun terbit</dt>
                    <dd class="sm:col-span-2 text-ink font-medium tabular-nums">{{ $buku->tahun_terbit }}</dd>
                </div>
                <div class="py-3 grid sm:grid-cols-3 gap-1">
                    <dt class="text-graphite">Ukuran dokumen</dt>
                    <dd class="sm:col-span-2 text-ink font-medium tabular-nums">{{ $buku->ukuran_file_formatted }}</dd>
                </div>
                <div class="py-3 grid sm:grid-cols-3 gap-1">
                    <dt class="text-graphite">Pengunggah</dt>
                    <dd class="sm:col-span-2 text-ink">{{ $buku->admin?->nama_lengkap ?? 'Admin tidak tersedia' }}</dd>
                </div>
            </dl>

            <section class="mt-8">
                <h2 class="text-sm font-semibold text-ink">Ringkasan</h2>
                <p class="mt-2 text-sm sm:text-base text-graphite leading-relaxed max-w-[65ch]">
                    {{ $buku->deskripsi ?: 'Belum ada ringkasan untuk dokumen ini.' }}
                </p>
            </section>
        </div>
    </div>
</article>
@endsection