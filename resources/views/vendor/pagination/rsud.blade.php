@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();

        // Bangun daftar nomor halaman ringkas agar selalu muat dalam 1 baris
        $pages = [];
        if ($last <= 7) {
            for ($i = 1; $i <= $last; $i++) {
                $pages[] = $i;
            }
        } else {
            $pages[] = 1;
            $start = max(2, $current - 1);
            $end = min($last - 1, $current + 1);

            if ($current <= 3) {
                $start = 2;
                $end = 4;
            } elseif ($current >= $last - 2) {
                $start = $last - 3;
                $end = $last - 1;
            }

            if ($start > 2) {
                $pages[] = '...';
            }
            for ($i = $start; $i <= $end; $i++) {
                $pages[] = $i;
            }
            if ($end < $last - 1) {
                $pages[] = '...';
            }
            $pages[] = $last;
        }
    @endphp

    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <div class="text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap">
            Menampilkan
            <span class="font-bold text-slate-700 dark:text-slate-200">{{ $paginator->firstItem() }}</span>
            &ndash;
            <span class="font-bold text-slate-700 dark:text-slate-200">{{ $paginator->lastItem() }}</span>
            dari
            <span class="font-bold text-slate-700 dark:text-slate-200">{{ $paginator->total() }}</span>
            data
        </div>

        <div class="inline-flex flex-nowrap items-center justify-center gap-1.5 overflow-x-auto max-w-full">
            {{-- Tombol Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <span class="px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-400 dark:text-slate-600 cursor-not-allowed select-none whitespace-nowrap">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-[#007b83] dark:text-teal-400 hover:bg-teal-50 dark:hover:bg-slate-800 hover:border-[#007b83] transition whitespace-nowrap">
                    Sebelumnya
                </a>
            @endif

            {{-- Nomor Halaman Ringkas --}}
            @foreach ($pages as $item)
                @if ($item === '...')
                    <span class="min-w-[34px] h-9 px-1.5 inline-flex items-center justify-center text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-400 select-none">
                        &hellip;
                    </span>
                @elseif ($item === $current)
                    <span aria-current="page"
                          class="min-w-[34px] h-9 px-2 inline-flex items-center justify-center text-xs font-bold rounded-xl text-white shadow-xs select-none"
                          style="background-color: #007b83;">
                        {{ $item }}
                    </span>
                @else
                    <a href="{{ $paginator->url($item) }}"
                       class="min-w-[34px] h-9 px-2 inline-flex items-center justify-center text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-[#007b83] dark:text-teal-400 hover:bg-teal-50 dark:hover:bg-slate-800 hover:border-[#007b83] transition">
                        {{ $item }}
                    </a>
                @endif
            @endforeach

            {{-- Tombol Selanjutnya --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-[#007b83] dark:text-teal-400 hover:bg-teal-50 dark:hover:bg-slate-800 hover:border-[#007b83] transition whitespace-nowrap">
                    Selanjutnya
                </a>
            @else
                <span class="px-3 py-2 text-xs font-semibold rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-400 dark:text-slate-600 cursor-not-allowed select-none whitespace-nowrap">
                    Selanjutnya
                </span>
            @endif
        </div>
    </nav>
@endif
