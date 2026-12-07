@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="text-xs text-slate-500 dark:text-slate-400">
            Menampilkan
            <span class="font-bold text-slate-700 dark:text-slate-200">{{ $paginator->firstItem() }}</span>
            &ndash;
            <span class="font-bold text-slate-700 dark:text-slate-200">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-bold text-slate-700 dark:text-slate-200">{{ $paginator->total() }}</span>
            data
        </div>

        <div class="inline-flex flex-wrap items-center justify-center gap-1.5">
            {{-- Tombol Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <span class="px-3.5 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-400 dark:text-slate-600 cursor-not-allowed select-none">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="px-3.5 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-[#007b83] dark:text-teal-400 hover:bg-teal-50 dark:hover:bg-slate-800 hover:border-[#007b83] transition">
                    Sebelumnya
                </a>
            @endif

            {{-- Nomor Halaman --}}
            @foreach ($elements as $element)
                {{-- Pemisah "..." --}}
                @if (is_string($element))
                    <span class="min-w-[36px] h-9 px-2 inline-flex items-center justify-center text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-400 select-none">
                        {{ $element }}
                    </span>
                @endif

                {{-- Array Link Halaman --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="min-w-[36px] h-9 px-2.5 inline-flex items-center justify-center text-xs font-bold rounded-xl text-white shadow-xs select-none"
                                  style="background-color: #007b83;">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="min-w-[36px] h-9 px-2.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-[#007b83] dark:text-teal-400 hover:bg-teal-50 dark:hover:bg-slate-800 hover:border-[#007b83] transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Tombol Selanjutnya --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="px-3.5 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-[#007b83] dark:text-teal-400 hover:bg-teal-50 dark:hover:bg-slate-800 hover:border-[#007b83] transition">
                    Selanjutnya
                </a>
            @else
                <span class="px-3.5 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-400 dark:text-slate-600 cursor-not-allowed select-none">
                    Selanjutnya
                </span>
            @endif
        </div>
    </nav>
@endif
