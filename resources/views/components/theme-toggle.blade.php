@props(['compact' => false])

<button
    type="button"
    data-theme-toggle
    aria-pressed="false"
    aria-label="Aktifkan mode malam"
    title="Mode malam"
    {{ $attributes->merge([
        'class' => 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-md border border-rule bg-sheet text-sm font-medium text-graphite transition-colors duration-150 hover:border-cobalt hover:bg-cobalt-tint hover:text-cobalt focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cobalt focus-visible:ring-offset-2 focus-visible:ring-offset-paper ' . ($compact ? 'h-9 w-9 p-0' : 'h-9 px-3')
    ]) }}
>
    <svg class="h-4 w-4 shrink-0 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
    </svg>
    <svg class="hidden h-4 w-4 shrink-0 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="4" />
        <path d="M12 2v2" />
        <path d="M12 20v2" />
        <path d="m4.93 4.93 1.41 1.41" />
        <path d="m17.66 17.66 1.41 1.41" />
        <path d="M2 12h2" />
        <path d="M20 12h2" />
        <path d="m6.34 17.66-1.41 1.41" />
        <path d="m19.07 4.93-1.41 1.41" />
    </svg>
    @if (! $compact)
        <span class="whitespace-nowrap dark:hidden">Mode malam</span>
        <span class="hidden whitespace-nowrap dark:inline">Mode terang</span>
    @endif
</button>