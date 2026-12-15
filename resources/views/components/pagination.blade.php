@if ($paginator->total() > 0)
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-3 px-4 sm:px-5 py-3.5 border-t border-line bg-surface">
        <p class="text-xs text-muted tabular-nums">
            Menampilkan
            <span class="font-semibold text-ink">{{ $paginator->firstItem() }}</span>–<span class="font-semibold text-ink">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-semibold text-ink">{{ number_format($paginator->total(), 0, ',', '.') }}</span>
            data
        </p>

        @if ($paginator->hasPages())
            {{-- Mobile: Sebelumnya / Berikutnya --}}
            <div class="flex items-center gap-2 sm:hidden w-full justify-between">
                @if ($paginator->onFirstPage())
                    <span class="min-h-[44px] px-4 inline-flex items-center justify-center rounded-control border border-line bg-bg text-xs font-medium text-muted/50 cursor-not-allowed">
                        Sebelumnya
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="min-h-[44px] px-4 inline-flex items-center justify-center rounded-control border border-line bg-surface text-xs font-semibold text-navy-900 hover:bg-bg transition-colors">
                        Sebelumnya
                    </a>
                @endif

                <span class="text-xs font-medium text-muted tabular-nums">
                    Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
                </span>

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="min-h-[44px] px-4 inline-flex items-center justify-center rounded-control border border-line bg-surface text-xs font-semibold text-navy-900 hover:bg-bg transition-colors">
                        Berikutnya
                    </a>
                @else
                    <span class="min-h-[44px] px-4 inline-flex items-center justify-center rounded-control border border-line bg-bg text-xs font-medium text-muted/50 cursor-not-allowed">
                        Berikutnya
                    </span>
                @endif
            </div>

            {{-- Desktop & Tablet --}}
            <div class="hidden sm:flex items-center gap-1">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Halaman sebelumnya" class="min-w-[34px] min-h-[34px] px-2 inline-flex items-center justify-center rounded-control border border-line bg-bg text-muted/45 cursor-not-allowed">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="min-w-[34px] min-h-[34px] px-2 inline-flex items-center justify-center rounded-control border border-line bg-surface text-navy-900 hover:bg-bg transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    </a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="px-2 text-xs text-muted">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="min-w-[34px] min-h-[34px] px-2.5 inline-flex items-center justify-center rounded-control border border-navy-900 bg-navy-900 text-xs font-semibold text-white tabular-nums">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="min-w-[34px] min-h-[34px] px-2.5 inline-flex items-center justify-center rounded-control border border-line bg-surface text-xs font-medium text-ink hover:bg-bg transition-colors tabular-nums">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="min-w-[34px] min-h-[34px] px-2 inline-flex items-center justify-center rounded-control border border-line bg-surface text-navy-900 hover:bg-bg transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                @else
                    <span aria-disabled="true" aria-label="Halaman berikutnya" class="min-w-[34px] min-h-[34px] px-2 inline-flex items-center justify-center rounded-control border border-line bg-bg text-muted/45 cursor-not-allowed">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                    </span>
                @endif
            </div>
        @endif
    </nav>
@endif
