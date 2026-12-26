@props(['buku', 'size' => 'sm'])

@php
    $palette = [
        'bg-[#1B4965]',
        'bg-[#1E5B57]',
        'bg-[#2F4558]',
        'bg-[#3C5368]',
    ];
    $colorClass = $palette[((int) $buku->id_kategori) % count($palette)];
    $paddingClass = $size === 'lg' ? 'p-8 min-h-80' : 'p-5 min-h-48 transition-all duration-200 ease-out group-hover:-translate-y-1 group-hover:shadow-lg';
    $titleClass = $size === 'lg' ? 'text-2xl leading-snug' : 'text-lg leading-snug line-clamp-3';
    $frameHeightClass = $size === 'lg' ? 'h-80 sm:h-96' : 'h-48 transition-all duration-200 ease-out group-hover:-translate-y-1 group-hover:shadow-lg';
    $hasCover = ! empty($buku->cover_gambar);
@endphp

@if ($hasCover)
    <div class="{{ $frameHeightClass }} rounded-md border border-rule bg-paper overflow-hidden">
        <img src="{{ Storage::disk('public')->url($buku->cover_gambar) }}"
             alt="Cover {{ $buku->judul }}"
             loading="lazy"
             class="w-full h-full object-cover">
    </div>
@else
    <div class="{{ $colorClass }} {{ $paddingClass }} text-white rounded-md border-l-4 border-white/25 flex flex-col justify-between">
        <span class="text-xs text-white/80">
            {{ $buku->kategori?->nama_kategori ?? 'Umum' }}
        </span>

        <div class="my-4">
            <p class="font-serif font-medium {{ $titleClass }}">{{ $buku->judul }}</p>
        </div>

        <div class="flex items-end justify-between gap-3 pt-3 border-t border-white/20 text-xs text-white/85">
            <span class="truncate">{{ $buku->penulis }}</span>
            <span class="tabular-nums shrink-0">{{ $buku->tahun_terbit }}</span>
        </div>
    </div>
@endif