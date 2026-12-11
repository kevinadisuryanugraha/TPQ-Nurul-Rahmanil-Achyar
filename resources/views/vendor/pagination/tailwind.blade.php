@if ($paginator->hasPages())
    @php
        /* Pagination brand emerald — konsisten dgn skin tabel (table-system.css).
           Halaman aktif: emerald solid; link: putih ringan; nol blue/hitam default. */
        $base = 'inline-flex items-center h-8 min-w-8 px-2 mx-[3px] rounded-lg text-xs font-bold border transition';
        $idle = $base.' border-transparent text-gray-500 hover:bg-[#eef3f0] hover:border-[#e2e9e5] hover:text-[#0b1f19] focus:outline-none focus:ring-2 focus:ring-emerald-500/35';
        $current = $base.' border-[#064e3b] bg-[#064e3b] text-[#f8faf9]';
        $disabled = $base.' border-transparent text-gray-400 opacity-40 pointer-events-none';
        $info = 'text-xs font-medium text-[#5c7168]';
    @endphp
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}">

        <div class="flex gap-2 items-center justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="{{ $disabled }}">‹</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $idle }}" aria-label="{{ __('pagination.previous') }}">‹</a>
            @endif

            <span class="{{ $info }}">Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $idle }}" aria-label="{{ __('pagination.next') }}">›</a>
            @else
                <span class="{{ $disabled }}">›</span>
            @endif
        </div>

        <div class="hidden sm:flex-1 sm:flex sm:gap-2 sm:items-center sm:justify-between">
            <div>
                <p class="{{ $info }}">
                    Menampilkan
                    @if ($paginator->firstItem())
                        <span class="font-bold text-[#0b1f19]">{{ $paginator->firstItem() }}</span>–<span class="font-bold text-[#0b1f19]">{{ $paginator->lastItem() }}</span>
                    @else
                        {{ $paginator->count() }}
                    @endif
                    dari <span class="font-bold text-[#0b1f19]">{{ $paginator->total() }}</span> data
                </p>
            </div>

            <div class="flex items-center">
                {{-- Previous --}}
                @if ($paginator->onFirstPage())
                    <span class="{{ $disabled }}" aria-label="{{ __('pagination.previous') }}">‹</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $idle }}" aria-label="{{ __('pagination.previous') }}">‹</a>
                @endif

                {{-- Halaman --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="{{ $base }} border-transparent text-gray-400">…</span>
                    @endif
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="{{ $current }}" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="{{ $idle }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $idle }}" aria-label="{{ __('pagination.next') }}">›</a>
                @else
                    <span class="{{ $disabled }}" aria-label="{{ __('pagination.next') }}">›</span>
                @endif
            </div>
        </div>
    </nav>
@endif
