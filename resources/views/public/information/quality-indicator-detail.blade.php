@php
    $pageTitle = ($item['title'] ?? 'Indikator Mutu') . ' Tahun ' . ($item['year'] ?? date('Y'));
    $pageDesc = $item['summary'] ?: ('Laporan capaian ' . $pageTitle . ' RSUD R.A.A. Tjokronegoro Purworejo.');

    $values = $item['monthly_data'] ?? [];
    $labels = $item['chart_labels'] ?? [];
    $targetVal = $item['target_value'] ?? null;
    $targetType = $item['target_type'] ?? 'min';
    $isBarChart = count($values) > 0 && count($values) <= 4;

    $avgValue = count($values) ? round(array_sum($values) / count($values), 2) : null;
    $maxValue = count($values) ? max($values) : null;
    $minValue = count($values) ? min($values) : null;

    // SVG Chart Coordinate Calculator (Server-side crisp vector chart)
    $svgW = 760;
    $svgH = 310;
    $padL = 54;
    $padR = 26;
    $padT = 34;
    $padB = 42;
    $plotW = $svgW - $padL - $padR;
    $plotH = $svgH - $padT - $padB;

    $allNums = $values;
    if ($targetVal !== null) {
        $allNums[] = $targetVal;
    }

    $yMin = 0;
    $yMax = 100;
    if (count($allNums)) {
        $dataMin = min($allNums);
        $dataMax = max($allNums);
        if ($targetType === 'max' && $dataMax <= 20) {
            $yMin = 0;
            $yMax = max(10, ceil(($dataMax + 3) / 5) * 5);
        } elseif ($dataMin >= 50) {
            $yMin = max(0, floor(($dataMin - 8) / 10) * 10);
            $yMax = 100;
        } else {
            $yMin = 0;
            $yMax = max(100, ceil($dataMax / 10) * 10);
        }
    }
    $ySpan = max(1, $yMax - $yMin);
    $yToPx = fn (float $v) => round($padT + $plotH - (($v - $yMin) / $ySpan) * $plotH, 2);

    $points = [];
    $n = count($values);
    foreach ($values as $i => $val) {
        $x = $n <= 1
            ? round($padL + $plotW / 2, 2)
            : round($padL + ($isBarChart ? (($i + 0.5) / $n) * $plotW : ($i / ($n - 1)) * $plotW), 2);
        $y = $yToPx((float) $val);
        $metTarget = $targetVal === null
            ? true
            : ($targetType === 'max' ? ((float) $val <= (float) $targetVal) : ((float) $val >= (float) $targetVal));
        $points[] = [
            'x' => $x,
            'y' => $y,
            'val' => (float) $val,
            'label' => $labels[$i] ?? ('P' . ($i + 1)),
            'met' => $metTarget,
        ];
    }

    $polylinePoints = implode(' ', array_map(fn ($p) => "{$p['x']},{$p['y']}", $points));
    $areaPath = '';
    if (count($points) >= 2 && !$isBarChart) {
        $first = $points[0];
        $last = $points[count($points) - 1];
        $bottomY = $padT + $plotH;
        $areaPath = "M {$first['x']} {$bottomY} L " . implode(' L ', array_map(fn ($p) => "{$p['x']} {$p['y']}", $points)) . " L {$last['x']} {$bottomY} Z";
    }

    $yTicks = [];
    $tickCount = 5;
    for ($t = 0; $t <= $tickCount; $t++) {
        $tv = $yMin + ($ySpan * ($t / $tickCount));
        $yTicks[] = ['val' => round($tv, 1), 'y' => $yToPx($tv)];
    }
    $targetY = $targetVal !== null ? $yToPx((float) $targetVal) : null;
@endphp

<x-layouts.app
    :title="$pageTitle . ' — Indikator Mutu RSUD R.A.A. Tjokronegoro'"
    :meta-description="$pageDesc"
    :og-image="$item['image'] ?: null"
    og-type="article"
>

    @push('head')
        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Indikator Mutu', 'item' => route('information.quality-indicators')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $item['title'], 'item' => url()->current()],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endpush

    {{-- Breadcrumb Dinamis (Mirip Halaman Detail Berita) --}}
    <div class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200/60 dark:border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex flex-wrap items-center gap-2 py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Beranda</a>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <a href="{{ route('information.quality-indicators') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Indikator Mutu</a>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-semibold text-[#007b83] dark:text-teal-400 truncate max-w-md">{{ $item['title'] }}</span>
                <span class="ml-1 rounded-full border border-teal-200 dark:border-teal-800 bg-teal-50 dark:bg-teal-900/40 px-2.5 py-0.5 text-[11px] font-bold text-[#007b83] dark:text-teal-300">
                    Tahun {{ $item['year'] }}
                </span>
            </nav>
        </div>
    </div>

    {{-- Konten Utama + Sidebar --}}
    <section class="py-8 sm:py-12 bg-slate-50/50 dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                {{-- KOLOM UTAMA (8 COLS) --}}
                <div class="lg:col-span-8 space-y-6">

                    {{-- Header Judul & Metadata --}}
                    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 p-6 sm:p-8 shadow-2xs space-y-5">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider {{ $item['status'] === 'evaluasi' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    {{ $item['status'] === 'evaluasi' ? 'Dalam Evaluasi' : 'Target Tercapai' }}
                                </span>
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-teal-50 text-[#007b83] border border-teal-200/70">
                                    Indikator Mutu {{ $item['year'] }}
                                </span>
                            </div>

                            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white leading-tight">
                                {{ $item['title'] }} Tahun {{ $item['year'] }}
                            </h1>

                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
                                <span>Periode: <strong class="text-slate-700 dark:text-slate-200">{{ $item['period'] ?: ('Tahun ' . $item['year']) }}</strong></span>
                                <span>&bull;</span>
                                <span>Sumber: <strong class="text-slate-700 dark:text-slate-200">Komite Mutu &amp; PMKP RSUD R.A.A. Tjokronegoro</strong></span>
                            </div>
                        </div>

                        {{-- KPI Mini-Cards --}}
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-1">
                            <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200/70 dark:border-slate-700">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Target Standar</span>
                                <span class="block text-sm sm:text-base font-extrabold text-slate-900 dark:text-white mt-0.5">{{ $item['target'] ?: '-' }}</span>
                            </div>
                            <div class="p-3.5 rounded-2xl border {{ $item['status'] === 'evaluasi' ? 'bg-amber-50/70 border-amber-200 dark:bg-amber-950/30 dark:border-amber-900' : 'bg-teal-50/70 border-teal-200 dark:bg-teal-950/30 dark:border-teal-900' }}">
                                <span class="block text-[10px] font-bold uppercase tracking-wider {{ $item['status'] === 'evaluasi' ? 'text-amber-600' : 'text-[#007b83]' }}">Capaian Terbaru</span>
                                <span class="block text-sm sm:text-base font-black mt-0.5 {{ $item['status'] === 'evaluasi' ? 'text-amber-700 dark:text-amber-300' : 'text-[#007b83] dark:text-teal-300' }}">{{ $item['achievement'] ?: '-' }}</span>
                            </div>
                            <div class="col-span-2 sm:col-span-1 p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200/70 dark:border-slate-700">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Rata-rata Periode</span>
                                <span class="block text-sm sm:text-base font-extrabold text-slate-900 dark:text-white mt-0.5">
                                    {{ $avgValue !== null ? number_format($avgValue, 2, ',', '.') . '%' : '-' }}
                                </span>
                            </div>
                        </div>

                        {{-- GRAFIK VISUAL UTAMA (Gambar Unggahan ATAU Grafik SVG Interaktif) --}}
                        <div class="rounded-2xl border border-slate-200/80 dark:border-slate-700/80 bg-gradient-to-b from-slate-50/80 to-white dark:from-slate-800/50 dark:to-slate-900 p-4 sm:p-5 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h2 class="text-xs sm:text-sm font-extrabold text-slate-800 dark:text-slate-100 uppercase tracking-wide">
                                        Grafik Capaian {{ $item['title'] }}
                                    </h2>
                                    <p class="text-[11px] text-slate-400">{{ $item['period'] }}</p>
                                </div>
                                @if(!$item['image'] && count($points))
                                    <div class="flex items-center gap-4 text-[11px] font-semibold text-slate-500">
                                        <span class="inline-flex items-center gap-1.5">
                                            <span class="w-3 h-3 rounded-full bg-[#007b83]"></span>
                                            Capaian (%)
                                        </span>
                                        @if($targetY !== null)
                                            <span class="inline-flex items-center gap-1.5">
                                                <span class="w-4 h-0.5 border-t-2 border-dashed border-amber-500"></span>
                                                Target ({{ $item['target'] }})
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            @if(!empty($item['image']))
                                <div class="rounded-xl overflow-hidden bg-white border border-slate-100 dark:border-slate-800">
                                    <img src="{{ $item['image'] }}" alt="Grafik {{ $item['title'] }}" class="w-full h-auto max-h-[480px] object-contain mx-auto">
                                </div>
                            @elseif(count($points))
                                <div class="w-full overflow-x-auto" x-data="{ hoverIdx: null }">
                                    <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="w-full min-w-[560px] h-auto select-none">
                                        <defs>
                                            <linearGradient id="qiAreaGrad" x1="0" y1="0" x2="0" y2="1">
                                                <stop offset="0%" stop-color="#007b83" stop-opacity="0.22" />
                                                <stop offset="100%" stop-color="#007b83" stop-opacity="0.01" />
                                            </linearGradient>
                                        </defs>

                                        {{-- Horizontal Gridlines & Y Labels --}}
                                        @foreach($yTicks as $tick)
                                            <line x1="{{ $padL }}" y1="{{ $tick['y'] }}" x2="{{ $svgW - $padR }}" y2="{{ $tick['y'] }}"
                                                  stroke="#e2e8f0" stroke-width="1" />
                                            <text x="{{ $padL - 10 }}" y="{{ $tick['y'] + 4 }}" text-anchor="end"
                                                  fill="#94a3b8" font-size="11" font-weight="600">{{ $tick['val'] }}%</text>
                                        @endforeach

                                        {{-- Target Reference Line --}}
                                        @if($targetY !== null)
                                            <line x1="{{ $padL }}" y1="{{ $targetY }}" x2="{{ $svgW - $padR }}" y2="{{ $targetY }}"
                                                  stroke="#f59e0b" stroke-width="2" stroke-dasharray="6 4" />
                                            <rect x="{{ $svgW - $padR - 86 }}" y="{{ max(6, $targetY - 22) }}" width="84" height="18" rx="6" fill="#fef3c7" stroke="#fcd34d" />
                                            <text x="{{ $svgW - $padR - 44 }}" y="{{ max(18, $targetY - 10) }}" text-anchor="middle"
                                                  fill="#b45309" font-size="10" font-weight="700">Target {{ $targetVal }}%</text>
                                        @endif

                                        @if($isBarChart)
                                            {{-- Bar Chart untuk data Semester / Triwulan --}}
                                            @php $barW = min(96, ($plotW / max(1, count($points))) * 0.45); @endphp
                                            @foreach($points as $idx => $p)
                                                @php $barH = max(4, ($padT + $plotH) - $p['y']); @endphp
                                                <rect x="{{ $p['x'] - $barW / 2 }}" y="{{ $p['y'] }}" width="{{ $barW }}" height="{{ $barH }}" rx="10"
                                                      fill="{{ $p['met'] ? '#007b83' : '#f59e0b' }}" opacity="0.9" />
                                                <text x="{{ $p['x'] }}" y="{{ $p['y'] - 8 }}" text-anchor="middle"
                                                      fill="#0f172a" font-size="12" font-weight="800">{{ number_format($p['val'], 2, ',', '.') }}%</text>
                                                <text x="{{ $p['x'] }}" y="{{ $svgH - 14 }}" text-anchor="middle"
                                                      fill="#64748b" font-size="12" font-weight="700">{{ $p['label'] }}</text>
                                            @endforeach
                                        @else
                                            {{-- Area + Line Chart untuk data 12 Bulan --}}
                                            @if($areaPath)
                                                <path d="{{ $areaPath }}" fill="url(#qiAreaGrad)" />
                                            @endif
                                            <polyline points="{{ $polylinePoints }}" fill="none" stroke="#007b83" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />

                                            @foreach($points as $idx => $p)
                                                <g @mouseenter="hoverIdx = {{ $idx }}" @mouseleave="hoverIdx = null" class="cursor-pointer">
                                                    <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}" r="14" fill="transparent" />
                                                    <circle cx="{{ $p['x'] }}" cy="{{ $p['y'] }}"
                                                            :r="hoverIdx === {{ $idx }} ? 7 : 4.5"
                                                            fill="{{ $p['met'] ? '#007b83' : '#e11d48' }}"
                                                            stroke="#ffffff" stroke-width="2" />
                                                    <text x="{{ $p['x'] }}" y="{{ max(16, $p['y'] - 11) }}" text-anchor="middle"
                                                          fill="{{ $p['met'] ? '#0f172a' : '#be123c' }}" font-size="10" font-weight="700">
                                                        {{ number_format($p['val'], ($p['val'] == floor($p['val']) ? 0 : 2), ',', '.') }}%
                                                    </text>
                                                    <text x="{{ $p['x'] }}" y="{{ $svgH - 14 }}" text-anchor="middle"
                                                          fill="#64748b" font-size="11" font-weight="600">{{ $p['label'] }}</text>
                                                </g>
                                            @endforeach
                                        @endif
                                    </svg>
                                </div>
                            @endif

                            <p class="text-[11px] text-center italic text-slate-400">
                                Keterangan Grafik: Capaian {{ $item['title'] }} Tahun {{ $item['year'] }} — RSUD R.A.A. Tjokronegoro Purworejo
                            </p>
                        </div>

                        {{-- ANALISIS & RINGKASAN --}}
                        <div class="space-y-3 pt-1">
                            <h2 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">Analisis &amp; Evaluasi Capaian</h2>
                            <div class="p-4 sm:p-5 rounded-2xl bg-slate-50/90 dark:bg-slate-800/60 border-l-4 border-[#007b83] text-sm text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line">{{ $item['summary'] }}</div>
                        </div>

                        {{-- TABEL RINCIAN PER BULAN / PERIODE --}}
                        @if(count($points))
                            <div class="space-y-2.5 pt-2">
                                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">Rincian Capaian per Periode</h2>
                                <div class="overflow-x-auto rounded-2xl border border-slate-200/80 dark:border-slate-700">
                                    <table class="w-full text-center text-xs border-collapse">
                                        <thead>
                                            <tr class="bg-slate-50 dark:bg-slate-800 text-slate-500 font-bold border-b border-slate-200/80 dark:border-slate-700">
                                                @foreach($points as $p)
                                                    <th class="px-2.5 py-2.5">{{ $p['label'] }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="bg-white dark:bg-slate-900">
                                                @foreach($points as $p)
                                                    <td class="px-2.5 py-3 font-extrabold {{ $p['met'] ? 'text-[#007b83] dark:text-teal-300' : 'text-rose-600 dark:text-rose-400 bg-rose-50/40 dark:bg-rose-950/20' }}">
                                                        {{ number_format($p['val'], ($p['val'] == floor($p['val']) ? 0 : 2), ',', '.') }}%
                                                    </td>
                                                @endforeach
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif

                        {{-- Action Footer --}}
                        <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
                            <a href="{{ route('information.quality-indicators') }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold transition">
                                &larr; Kembali ke Daftar Indikator
                            </a>

                            @if(!empty($item['document_url']))
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ $item['document_url'] }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow-xs transition">
                                        <span>Unduh PDF Lengkap &nearr;</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Navigasi Indikator Sebelumnya / Berikutnya --}}
                    @if($prevItem || $nextItem)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @if($prevItem)
                                <a href="{{ route('information.quality-indicators.detail', $prevItem['slug']) }}"
                                   class="group p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 hover:border-[#007b83] transition">
                                    <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">&larr; Indikator Sebelumnya</span>
                                    <div class="text-xs sm:text-sm font-extrabold text-slate-800 dark:text-white group-hover:text-[#007b83] mt-1 line-clamp-1">{{ $prevItem['title'] }}</div>
                                </a>
                            @else
                                <div></div>
                            @endif

                            @if($nextItem)
                                <a href="{{ route('information.quality-indicators.detail', $nextItem['slug']) }}"
                                   class="group p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/90 dark:border-slate-800 hover:border-[#007b83] transition text-left sm:text-right">
                                    <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Indikator Berikutnya &rarr;</span>
                                    <div class="text-xs sm:text-sm font-extrabold text-slate-800 dark:text-white group-hover:text-[#007b83] mt-1 line-clamp-1">{{ $nextItem['title'] }}</div>
                                </a>
                            @endif
                        </div>
                    @endif

                </div>

                {{-- SIDEBAR (4 COLS) --}}
                <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
                    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 p-5 shadow-2xs space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Indikator Mutu Lainnya</h3>
                            <span class="px-2 py-0.5 rounded-full bg-teal-50 dark:bg-teal-950/60 text-[#007b83] dark:text-teal-300 text-[10.5px] font-bold">{{ count($otherItems) }}</span>
                        </div>

                        <div class="space-y-2 max-h-[520px] overflow-y-auto pr-1" style="scrollbar-width: thin;">
                            @foreach($otherItems as $other)
                                <a href="{{ route('information.quality-indicators.detail', $other['slug']) }}"
                                   class="group flex items-start justify-between gap-3 p-3 rounded-2xl bg-slate-50/70 hover:bg-teal-50/70 dark:bg-slate-800/50 dark:hover:bg-slate-800 border border-transparent hover:border-teal-200/80 transition">
                                    <div class="min-w-0 flex-1 space-y-0.5">
                                        <div class="flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full shrink-0 {{ ($other['status'] ?? 'tercapai') === 'evaluasi' ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                                            <span class="text-[10px] font-bold text-slate-400">{{ $other['year'] }}</span>
                                        </div>
                                        <p class="text-xs font-bold text-slate-800 dark:text-slate-100 group-hover:text-[#007b83] leading-snug line-clamp-2">
                                            {{ $other['title'] }}
                                        </p>
                                    </div>
                                    <span class="shrink-0 px-2 py-0.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-700 text-[10.5px] font-extrabold text-[#007b83] dark:text-teal-300">
                                        {{ $other['achievement'] ?: '-' }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-3xl bg-gradient-to-br from-[#005b64] via-[#007b83] to-slate-900 p-5 text-white space-y-2.5 shadow-sm">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-white/15 text-[10px] font-bold uppercase tracking-wider text-teal-100">Komite Mutu &amp; PMKP</span>
                        <h4 class="text-sm font-extrabold leading-snug">Komitmen Peningkatan Mutu &amp; Keselamatan Pasien</h4>
                        <p class="text-xs text-teal-100/90 leading-relaxed">
                            Seluruh indikator mutu dipantau secara berkala setiap bulan sesuai standar Indikator Nasional Mutu (INM) Kementerian Kesehatan RI.
                        </p>
                    </div>
                </aside>

            </div>
        </div>
    </section>

</x-layouts.app>
