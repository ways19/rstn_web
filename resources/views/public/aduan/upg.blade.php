<x-layouts.app
    title="Unit Pengendalian Gratifikasi (UPG) — RSUD R.A.A. Tjokronegoro Purworejo"
    metaDescription="Unit Pengendalian Gratifikasi (UPG) RSUD R.A.A. Tjokronegoro Purworejo — Akses Laporan Gratifikasi, Berita Acara Hibah, Konflik Kepentingan, dan Formulir Lapor Penerimaan Gratifikasi."
>
    <x-page-header
        :title="$page->title ?? 'Unit Pengendalian Gratifikasi'"
        :description="$upgData['intro']"
    />

    {{-- Breadcrumb Dinamis --}}
    <div class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200/60 dark:border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-2.5 sm:py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Beranda</a>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <a href="{{ route('aduan.pengaduan.online.pasien') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Aduan</a>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-semibold text-[#007b83] dark:text-teal-400">{{ $page->title ?? 'Unit Pengendalian Gratifikasi' }}</span>
            </nav>
        </div>
    </div>

    @php
        $themes = [
            'blue' => [
                'iconBg' => 'rgba(37, 99, 235, 0.10)',
                'iconText' => '#2563eb',
                'btnBg' => '#2563eb',
                'btnHover' => '#1d4ed8',
            ],
            'teal' => [
                'iconBg' => 'rgba(0, 123, 131, 0.10)',
                'iconText' => '#007b83',
                'btnBg' => '#007b83',
                'btnHover' => '#005b64',
            ],
            'amber' => [
                'iconBg' => 'rgba(217, 119, 6, 0.10)',
                'iconText' => '#d97706',
                'btnBg' => '#d97706',
                'btnHover' => '#b45309',
            ],
            'rose' => [
                'iconBg' => 'rgba(220, 38, 38, 0.10)',
                'iconText' => '#dc2626',
                'btnBg' => '#dc2626',
                'btnHover' => '#b91c1c',
            ],
        ];
    @endphp

    <section class="pt-5 sm:pt-6 pb-10 sm:pb-12 bg-slate-50/70 dark:bg-slate-950 min-h-[55vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- 4 Kartu Layanan & Dokumen UPG -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($upgData['cards'] as $idx => $card)
                    @php
                        $t = $themes[$card['color'] ?? 'teal'] ?? $themes['teal'];
                        $cardSlug = $card['slug'] ?? \Illuminate\Support\Str::slug($card['title'] ?? 'dokumen');
                        $href = route('aduan.upg.category', $cardSlug);
                        $docCount = (int) (($docCounts ?? collect())[$cardSlug] ?? 0);
                    @endphp
                    <div class="group bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-6 shadow-xs hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between text-center">
                        <div class="space-y-4">
                            <!-- Ikon -->
                            <div class="w-14 h-14 mx-auto rounded-2xl flex items-center justify-center transition-transform group-hover:scale-105"
                                 style="background-color: {{ $t['iconBg'] }}; color: {{ $t['iconText'] }};">
                                @if(($card['color'] ?? '') === 'blue')
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                @elseif(($card['color'] ?? '') === 'teal')
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                @elseif(($card['color'] ?? '') === 'amber')
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                @else
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                    </svg>
                                @endif
                            </div>

                            <div class="space-y-2">
                                <h2 class="text-base font-extrabold text-slate-900 dark:text-white leading-snug">
                                    {{ $card['title'] }}
                                </h2>
                                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                                    {{ $card['description'] }}
                                </p>
                                @if($docCount > 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold"
                                          style="background-color: {{ $t['iconBg'] }}; color: {{ $t['iconText'] }};">
                                        {{ $docCount }} Dokumen
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="pt-6">
                            <a href="{{ $href }}"
                               class="inline-flex items-center justify-center gap-1.5 w-full px-4 py-2.5 rounded-xl text-white text-xs font-bold shadow-xs transition hover:opacity-90"
                               style="background-color: {{ $t['btnBg'] }};">
                                <span>{{ $card['button_label'] ?: 'Buka Dokumen' }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Tautan Terkait Zona Integritas -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 sm:p-6 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">Kanal Integritas &amp; Pelaporan Lainnya</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Sampaikan laporan benturan kepentingan atau pelanggaran secara aman dan rahasia.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <a href="{{ route('aduan.lapor.benturan.kepentingan') }}"
                       class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-200 hover:border-[#007b83] hover:text-[#007b83] transition">
                        Lapor Benturan Kepentingan &rarr;
                    </a>
                    <a href="{{ route('aduan.whistle.blowing.system') }}"
                       class="px-4 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow-2xs transition">
                        Whistle Blowing System (WBS) &rarr;
                    </a>
                </div>
            </div>

        </div>
    </section>
</x-layouts.app>
