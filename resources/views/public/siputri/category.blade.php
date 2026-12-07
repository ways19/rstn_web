<x-layouts.app
    :title="($categoryName ? $categoryName . ' — SI PUTRI' : 'Pencarian Arsip — SI PUTRI') . ' | RSUD R.A.A. Tjokronegoro'"
    :metaDescription="'Daftar dokumen arsip ' . ($categoryName ?: 'SI PUTRI') . ' RSUD R.A.A. Tjokronegoro Purworejo.'"
>
    @push('styles')
    <style>
        .siputri-mini-book {
            position: relative;
            border-radius: 3px 7px 7px 3px;
            box-shadow: -2px 4px 10px rgba(15, 23, 42, 0.18);
        }
        .siputri-mini-book::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: linear-gradient(
                90deg,
                rgba(0, 0, 0, 0.32) 0%,
                rgba(255, 255, 255, 0.22) 14%,
                rgba(0, 0, 0, 0.16) 20%,
                transparent 30%
            );
            pointer-events: none;
        }
    </style>
    @endpush

    @php
        $bookThemes = [
            'SPO' => [
                'subtitle' => 'Kumpulan Standar Prosedur Operasional pelayanan medis, keperawatan, penunjang, dan administrasi RSUD.',
                'cover' => 'linear-gradient(145deg, #007b83 0%, #00555e 100%)',
                'foil' => '#99f6e4',
                'pillBg' => 'rgba(0, 123, 131, 0.10)',
                'pillText' => '#007b83',
                'code' => 'SPO',
            ],
            'Peraturan Direktur' => [
                'subtitle' => 'Kumpulan ketentuan, pedoman, dan regulasi internal yang ditetapkan oleh Direktur RSUD.',
                'cover' => 'linear-gradient(145deg, #065f46 0%, #064e3b 100%)',
                'foil' => '#fcd34d',
                'pillBg' => 'rgba(4, 120, 87, 0.10)',
                'pillText' => '#047857',
                'code' => 'PERDIR',
            ],
            'SK Direktur' => [
                'subtitle' => 'Daftar Surat Keputusan dan penetapan kebijakan operasional pimpinan RSUD.',
                'cover' => 'linear-gradient(145deg, #075985 0%, #0c4a6e 100%)',
                'foil' => '#bae6fd',
                'pillBg' => 'rgba(3, 105, 161, 0.10)',
                'pillText' => '#0369a1',
                'code' => 'SK',
            ],
            'Peraturan Bupati' => [
                'subtitle' => 'Regulasi Pemerintah Kabupaten Purworejo terkait tata kelola dan penyelenggaraan RSUD.',
                'cover' => 'linear-gradient(145deg, #92400e 0%, #78350f 100%)',
                'foil' => '#fde68a',
                'pillBg' => 'rgba(180, 83, 9, 0.10)',
                'pillText' => '#b45309',
                'code' => 'PERBUP',
            ],
        ];
        $headerSubtitle = $categoryName
            ? ($bookThemes[$categoryName]['subtitle'] ?? 'Daftar dokumen arsip digital kategori ' . $categoryName . ' RSUD R.A.A. Tjokronegoro Purworejo.')
            : 'Hasil pencarian dokumen arsip digital SI PUTRI RSUD R.A.A. Tjokronegoro Purworejo.';
        $formAction = $categoryName
            ? route('siputri.category', \Illuminate\Support\Str::slug($categoryName))
            : route('siputri.index');
    @endphp

    <section class="py-8 sm:py-10 bg-slate-50/70 dark:bg-slate-950 min-h-[65vh]"
             x-data="{
                 readerOpen: false,
                 readerTitle: '',
                 readerUrl: '',
                 readerDownloadUrl: '',
                 openReader(title, url, downloadUrl) {
                     this.readerTitle = title;
                     this.readerUrl = url;
                     this.readerDownloadUrl = downloadUrl;
                     this.readerOpen = true;
                     document.body.classList.add('overflow-hidden');
                 },
                 closeReader() {
                     this.readerOpen = false;
                     this.readerUrl = '';
                     document.body.classList.remove('overflow-hidden');
                 }
             }"
             @keydown.escape.window="if (readerOpen) closeReader()">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Navigasi Kembali & Pindah Kategori Cepat -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <a href="{{ route('siputri.index') }}"
                   class="inline-flex items-center gap-2 self-start px-4 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-200 hover:border-[#007b83] hover:text-[#007b83] shadow-2xs transition">
                    <span>&larr;</span>
                    <span>Kembali ke SI PUTRI</span>
                </a>

                <div class="flex flex-wrap items-center gap-1.5">
                    @foreach($allCategories as $cat)
                        @php
                            $isCurrent = $categoryName === $cat;
                            $catCount = (int) ($countsByCategory[$cat] ?? 0);
                        @endphp
                        <a href="{{ route('siputri.category', \Illuminate\Support\Str::slug($cat)) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold border transition {{ $isCurrent ? 'bg-[#007b83] text-white border-[#007b83]' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:border-[#007b83] hover:text-[#007b83]' }}">
                            <span>{{ $cat }}</span>
                            <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold {{ $isCurrent ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-500' }}">
                                {{ $catCount }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Kartu Daftar Dokumen Arsip -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden">
                <!-- Toolbar Pencarian & Filter Tahun -->
                <div class="px-5 sm:px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900 dark:text-white">
                            Daftar Dokumen {{ $categoryName ? '— ' . $categoryName : '' }}
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Menampilkan <strong class="text-slate-800 dark:text-white">{{ $archives->count() }}</strong> dari <strong class="text-[#007b83]">{{ number_format($archives->total()) }}</strong> dokumen
                        </p>
                    </div>

                    <form action="{{ $formAction }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
                        <div class="relative flex-1 lg:w-72">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input
                                type="text"
                                name="q"
                                value="{{ $search }}"
                                placeholder="Cari judul, nomor dokumen, atau unit..."
                                class="w-full h-10 pl-10 pr-3.5 text-xs sm:text-sm rounded-xl bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition"
                            >
                        </div>

                        <select
                            name="tahun"
                            onchange="this.form.submit()"
                            class="h-10 px-3 text-xs sm:text-sm rounded-xl bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 focus:outline-none focus:ring-2 focus:ring-[#007b83]"
                        >
                            <option value="">Semua Tahun</option>
                            @foreach($years as $yr)
                                <option value="{{ $yr }}" @selected((string) $selectedYear === (string) $yr)>{{ $yr }}</option>
                            @endforeach
                        </select>

                        <button
                            type="submit"
                            class="h-10 px-4 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs sm:text-sm font-semibold shadow-2xs transition cursor-pointer shrink-0"
                        >
                            Cari
                        </button>

                        @if($search !== '' || $selectedYear !== '')
                            <a href="{{ $formAction }}"
                               class="h-10 inline-flex items-center justify-center px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-semibold transition shrink-0">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                @if($archives->isEmpty())
                    <div class="p-12 text-center">
                        <div class="w-14 h-14 mx-auto rounded-2xl flex items-center justify-center mb-3 text-[#007b83]" style="background-color: rgba(0, 123, 131, 0.08);">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <h3 class="text-sm sm:text-base font-bold text-slate-800 dark:text-white">Belum ada dokumen arsip tersedia</h3>
                        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1 max-w-md mx-auto">
                            @if($search !== '' || $selectedYear !== '')
                                Tidak ditemukan dokumen yang sesuai dengan kata kunci atau tahun yang dipilih.
                            @else
                                Dokumen arsip pada kategori <strong>{{ $categoryName }}</strong> sedang dalam proses pengunggahan.
                            @endif
                        </p>
                    </div>
                @else
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($archives as $archive)
                            @php
                                $itemTheme = $bookThemes[$archive->category] ?? [
                                    'cover' => 'linear-gradient(145deg, #007b83 0%, #00555e 100%)',
                                    'foil' => '#99f6e4',
                                    'pillBg' => 'rgba(0, 123, 131, 0.10)',
                                    'pillText' => '#007b83',
                                    'code' => 'PDF',
                                ];
                            @endphp
                            <div class="px-5 sm:px-6 py-4 hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div class="flex items-start gap-4 min-w-0 flex-1">
                                    <div class="siputri-mini-book w-11 h-14 shrink-0 mt-0.5 flex flex-col items-center justify-center text-center px-1 select-none"
                                         style="background: {{ $itemTheme['cover'] }};">
                                        <span class="relative z-10 text-[8.5px] font-extrabold tracking-tight leading-none pl-1"
                                              style="color: {{ $itemTheme['foil'] }};">
                                            {{ $itemTheme['code'] }}
                                        </span>
                                        @if($archive->year)
                                            <span class="relative z-10 text-[8px] text-white/80 font-semibold mt-1 pl-1">{{ $archive->year }}</span>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2 mb-1">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] font-bold"
                                                  style="background-color: {{ $itemTheme['pillBg'] }}; color: {{ $itemTheme['pillText'] }};">
                                                {{ $archive->category }}
                                            </span>
                                            @if($archive->year)
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                                    Tahun {{ $archive->year }}
                                                </span>
                                            @endif
                                            @if($archive->document_number)
                                                <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400">
                                                    No. {{ $archive->document_number }}
                                                </span>
                                            @endif
                                        </div>

                                        <h3 class="text-sm sm:text-[15px] font-bold text-slate-900 dark:text-white leading-snug">
                                            {{ $archive->title }}
                                        </h3>

                                        @if($archive->description)
                                            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed mt-1 line-clamp-2">
                                                {{ $archive->description }}
                                            </p>
                                        @endif

                                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-1.5 text-[11px] text-slate-400">
                                            @if($archive->unit)
                                                <span>Unit: <strong class="font-semibold text-slate-600 dark:text-slate-300">{{ $archive->unit }}</strong></span>
                                            @endif
                                            @if($archive->published_date)
                                                <span>Ditetapkan {{ $archive->published_date->format('d M Y') }}</span>
                                            @endif
                                            <span>{{ number_format($archive->views) }} dibaca &bull; {{ number_format($archive->downloads) }} unduhan</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 shrink-0 md:pl-4">
                                    @if($archive->hasDocument())
                                        <button
                                            type="button"
                                            @click="openReader(@js($archive->title), @js($archive->embed_preview_url), @js(route('siputri.download', $archive)))"
                                            class="flex-1 md:flex-none inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:border-[#007b83] hover:text-[#007b83] text-xs font-semibold transition cursor-pointer"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            <span>Baca</span>
                                        </button>

                                        <a href="{{ route('siputri.download', $archive) }}"
                                           class="flex-1 md:flex-none inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-semibold shadow-2xs transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                            </svg>
                                            <span>Unduh</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400 italic">Berkas belum tersedia</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($archives->hasPages())
                        <div class="px-5 sm:px-6 py-4 border-t border-slate-100 dark:border-slate-800">
                            {{ $archives->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <!-- Modal Mode Baca Dokumen PDF -->
        <div x-show="readerOpen"
             x-transition.opacity
             class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-slate-950/75 backdrop-blur-xs"
             style="display: none;">
            <div @click.away="closeReader()"
                 class="bg-white dark:bg-slate-900 w-full max-w-5xl h-[88vh] rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-800 flex flex-col overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between gap-4" style="background-color: #00555e;">
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-white truncate" x-text="readerTitle"></h3>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a :href="readerUrl" target="_blank" rel="noopener noreferrer"
                           class="px-3 py-1.5 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">
                            Tab Baru
                        </a>
                        <a :href="readerDownloadUrl"
                           class="px-3 py-1.5 rounded-lg bg-white text-[#00555e] hover:bg-teal-50 text-xs font-bold transition">
                            Unduh
                        </a>
                        <button type="button" @click="closeReader()"
                                class="p-1.5 rounded-lg bg-white/15 hover:bg-white/25 text-white transition cursor-pointer"
                                aria-label="Tutup">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="flex-1 bg-slate-100 dark:bg-slate-950">
                    <iframe x-show="readerUrl" :src="readerUrl" class="w-full h-full border-0" title="Pratinjau Dokumen Arsip"></iframe>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
