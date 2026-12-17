@php
    $data = $qualityData ?? \App\Modules\Content\Services\QualityIndicatorDataService::get();
    $pageTitle = $page->title ?? 'Indikator Mutu';
    $pageDesc = ($page && $page->description)
        ? $page->description
        : 'Capaian Indikator Nasional Mutu (INM) pelayanan dan keselamatan pasien.';

    $items = array_values(array_map(function ($it) {
        $it['detail_url'] = route('information.quality-indicators.detail', $it['slug']);
        return $it;
    }, $data['items'] ?? []));

    $years = array_values(array_unique(array_filter(array_map(fn ($i) => (string) ($i['year'] ?? ''), $items))));
    rsort($years, SORT_NATURAL);
@endphp

<x-layouts.app :title="$pageTitle . ' — RSUD R.A.A. Tjokronegoro'" :meta-description="$pageDesc">

    @push('head')
        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Informasi', 'item' => route('information')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $pageTitle, 'item' => url()->current()],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endpush

    <x-page-header
        :title="$pageTitle"
        :description="$pageDesc"
    />

    {{-- Breadcrumb --}}
    <div class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200/60 dark:border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Beranda</a>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-medium text-slate-500">Informasi</span>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-semibold text-[#007b83] dark:text-teal-400">{{ $pageTitle }}</span>
            </nav>
        </div>
    </div>

    <script>
        window.renderQiMiniChart = function (item, idx) {
            const vals = Array.isArray(item.monthly_data) ? item.monthly_data.map(Number).filter(v => !Number.isNaN(v)) : [];
            if (!vals.length) return '';
            const labels = Array.isArray(item.chart_labels) ? item.chart_labels : [];
            const target = item.target_value !== null && item.target_value !== undefined && item.target_value !== '' ? Number(item.target_value) : null;
            const isMax = item.target_type === 'max';
            const isEval = item.status === 'evaluasi';
            const W = 320, H = 135, padL = 34, padR = 14, padT = 18, padB = 24;
            const plotW = W - padL - padR, plotH = H - padT - padB;

            const all = target !== null ? [...vals, target] : [...vals];
            let yMin = 0, yMax = 100;
            const dMin = Math.min(...all), dMax = Math.max(...all);
            if (isMax && dMax <= 20) {
                yMin = 0; yMax = Math.max(10, Math.ceil((dMax + 3) / 5) * 5);
            } else if (dMin >= 50) {
                yMin = Math.max(0, Math.floor((dMin - 8) / 10) * 10); yMax = 100;
            } else {
                yMin = 0; yMax = Math.max(100, Math.ceil(dMax / 10) * 10);
            }
            const span = Math.max(1, yMax - yMin);
            const yPx = v => +(padT + plotH - ((v - yMin) / span) * plotH).toFixed(1);
            const isBar = vals.length <= 4;

            const pts = vals.map((v, i) => {
                const x = vals.length <= 1
                    ? +(padL + plotW / 2).toFixed(1)
                    : +(padL + (isBar ? ((i + 0.5) / vals.length) * plotW : (i / (vals.length - 1)) * plotW)).toFixed(1);
                const y = yPx(v);
                const met = target === null ? true : (isMax ? v <= target : v >= target);
                return { x, y, v, label: labels[i] || '', met };
            });

            const gradId = 'qigrad-' + idx + '-' + String(item.year || '0');
            const strokeColor = isEval ? '#d97706' : '#007b83';
            const ticks = [yMin, Math.round((yMin + yMax) / 2), yMax];

            let svg = `<svg viewBox="0 0 ${W} ${H}" class="w-full h-full" xmlns="http://www.w3.org/2000/svg">`;
            svg += `<defs><linearGradient id="${gradId}" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="${strokeColor}" stop-opacity="0.24"/><stop offset="100%" stop-color="${strokeColor}" stop-opacity="0.02"/></linearGradient></defs>`;

            ticks.forEach(tv => {
                const ty = yPx(tv);
                svg += `<line x1="${padL}" y1="${ty}" x2="${W - padR}" y2="${ty}" stroke="#e2e8f0" stroke-width="0.9"/>`;
                svg += `<text x="${padL - 5}" y="${ty + 3}" text-anchor="end" fill="#94a3b8" font-size="8.5" font-weight="600">${tv}%</text>`;
            });

            if (target !== null) {
                const ty = yPx(target);
                svg += `<line x1="${padL}" y1="${ty}" x2="${W - padR}" y2="${ty}" stroke="#f59e0b" stroke-width="1.6" stroke-dasharray="4 3"/>`;
            }

            if (isBar) {
                pts.forEach(p => {
                    const bh = Math.max(6, (padT + plotH) - p.y);
                    const fill = p.met ? '#007b83' : '#f59e0b';
                    svg += `<rect x="${(p.x - 24).toFixed(1)}" y="${p.y}" width="48" height="${bh.toFixed(1)}" rx="6" fill="${fill}" opacity="0.92"/>`;
                    svg += `<text x="${p.x}" y="${(p.y - 4).toFixed(1)}" text-anchor="middle" fill="#0f172a" font-size="9" font-weight="800">${p.v}%</text>`;
                    svg += `<text x="${p.x}" y="${H - 7}" text-anchor="middle" fill="#64748b" font-size="9" font-weight="700">${p.label}</text>`;
                });
            } else {
                const bY = padT + plotH;
                const linePts = pts.map(p => `${p.x},${p.y}`).join(' ');
                if (pts.length >= 2) {
                    const areaPath = `M ${pts[0].x} ${bY} L ${pts.map(p => `${p.x} ${p.y}`).join(' L ')} L ${pts[pts.length - 1].x} ${bY} Z`;
                    svg += `<path d="${areaPath}" fill="url(#${gradId})"/>`;
                }
                svg += `<polyline points="${linePts}" fill="none" stroke="${strokeColor}" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>`;
                pts.forEach((p, pi) => {
                    const dotFill = p.met ? '#007b83' : '#e11d48';
                    svg += `<circle cx="${p.x}" cy="${p.y}" r="3.2" fill="${dotFill}" stroke="#ffffff" stroke-width="1.3"/>`;
                    if (pi === 0 || pi === Math.floor(pts.length / 2) || pi === pts.length - 1) {
                        svg += `<text x="${p.x}" y="${H - 7}" text-anchor="middle" fill="#64748b" font-size="8.5" font-weight="600">${p.label}</text>`;
                    }
                });
            }

            svg += '</svg>';
            return svg;
        };
    </script>

    <section class="pt-6 pb-14 sm:pb-16 bg-slate-50/70 dark:bg-slate-950"
             x-data="{
                 activeYear: @js(request()->query('tahun') && in_array((string) request()->query('tahun'), $years, true) ? (string) request()->query('tahun') : 'all'),
                 activeStatus: 'all',
                 search: '',
                 items: @js($items),
                 years: @js($years),
                 baseUrl: @js(route('information.quality-indicators')),

                 selectYear(yr) {
                     this.activeYear = String(yr);
                     const nextUrl = this.activeYear === 'all'
                         ? this.baseUrl
                         : this.baseUrl + '?tahun=' + encodeURIComponent(this.activeYear);
                     window.history.replaceState({}, '', nextUrl);
                 },

                 get yearAndSearchItems() {
                     const q = this.search.toLowerCase().trim();
                     return this.items.filter(item => {
                         if (this.activeYear !== 'all' && String(item.year || '') !== this.activeYear) return false;
                         if (!q) return true;
                         return (item.title || '').toLowerCase().includes(q)
                             || (item.summary || '').toLowerCase().includes(q)
                             || (item.period || '').toLowerCase().includes(q);
                     });
                 },

                 get filteredItems() {
                     return this.yearAndSearchItems.filter(item => {
                         if (this.activeStatus !== 'all' && (item.status || 'tercapai') !== this.activeStatus) return false;
                         return true;
                     });
                 },

                 get countTotal() {
                     return this.yearAndSearchItems.length;
                 },

                 get countTercapai() {
                     return this.yearAndSearchItems.filter(i => (i.status || 'tercapai') === 'tercapai').length;
                 },

                 get countEvaluasi() {
                     return this.yearAndSearchItems.filter(i => i.status === 'evaluasi').length;
                 },

                 renderMiniChart(item, idx) {
                     return window.renderQiMiniChart(item, idx);
                 }
             }">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- TOOLBAR FILTER & PENCARIAN (1 BARIS RINGKAS) --}}
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-2xs p-3.5 sm:p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    {{-- Filter Tahun --}}
                    <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-slate-100/90 dark:bg-slate-800">
                        <button type="button"
                                @click="selectYear('all')"
                                :class="activeYear === 'all'
                                    ? 'bg-[#007b83] text-white shadow-xs'
                                    : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">
                            Semua Tahun
                        </button>
                        <template x-for="yr in years" :key="yr">
                            <button type="button"
                                    @click="selectYear(yr)"
                                    :class="activeYear === yr
                                        ? 'bg-[#007b83] text-white shadow-xs'
                                        : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white'"
                                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer"
                                    x-text="'Tahun ' + yr">
                            </button>
                        </template>
                    </div>

                    <span class="hidden sm:inline-block w-px h-6 bg-slate-200 dark:bg-slate-700 mx-0.5"></span>

                    {{-- Filter Status Interaktif + Jumlah --}}
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button"
                                @click="activeStatus = 'all'"
                                :class="activeStatus === 'all'
                                    ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 border-transparent shadow-xs'
                                    : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:border-slate-300'"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-bold transition cursor-pointer">
                            <span>Semua</span>
                            <span class="px-1.5 py-0.5 rounded-md text-[10px] font-black bg-black/10 dark:bg-black/20" x-text="countTotal"></span>
                        </button>
                        <button type="button"
                                @click="activeStatus = 'tercapai'"
                                :class="activeStatus === 'tercapai'
                                    ? 'bg-emerald-600 text-white border-transparent shadow-xs'
                                    : 'bg-emerald-50/80 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border-emerald-200/80 dark:border-emerald-900 hover:bg-emerald-100/80'"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-bold transition cursor-pointer">
                            <span>Tercapai</span>
                            <span class="px-1.5 py-0.5 rounded-md text-[10px] font-black bg-black/10" x-text="countTercapai"></span>
                        </button>
                        <button type="button"
                                @click="activeStatus = 'evaluasi'"
                                :class="activeStatus === 'evaluasi'
                                    ? 'bg-amber-500 text-white border-transparent shadow-xs'
                                    : 'bg-amber-50/80 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border-amber-200/80 dark:border-amber-900 hover:bg-amber-100/80'"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-bold transition cursor-pointer">
                            <span>Evaluasi</span>
                            <span class="px-1.5 py-0.5 rounded-md text-[10px] font-black bg-black/10" x-text="countEvaluasi"></span>
                        </button>
                    </div>
                </div>

                {{-- Pencarian --}}
                <div class="relative w-full lg:w-72 shrink-0">
                    <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text"
                           x-model="search"
                           placeholder="Cari indikator mutu..."
                           class="w-full h-9 pl-9 pr-8 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/80 focus:bg-white dark:focus:bg-slate-900 text-xs text-slate-800 dark:text-slate-100 placeholder-slate-400 outline-none focus:border-[#007b83] transition">
                    <button type="button" x-show="search" x-cloak @click="search = ''"
                            class="absolute inset-y-0 right-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer text-xs">
                        ✕
                    </button>
                </div>
            </div>

            {{-- GRID KARTU INDIKATOR MUTU DENGAN GRAFIK VISUAL --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                <template x-for="(item, idx) in filteredItems" :key="item.slug || idx">
                    <a :href="item.detail_url"
                       class="group bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-2xs hover:shadow-xl hover:-translate-y-0.5 hover:border-teal-300 dark:hover:border-teal-700 transition-all duration-200 overflow-hidden flex flex-col justify-between">

                        <div>
                            {{-- VISUAL GRAFIK HEADER (Gambar Unggahan ATAU Grafik SVG Otomatis) --}}
                            <div class="relative aspect-[16/9] w-full bg-gradient-to-br from-slate-50 via-white to-teal-50/40 dark:from-slate-800 dark:via-slate-900 dark:to-teal-950/30 border-b border-slate-100 dark:border-slate-800 overflow-hidden">
                                {{-- Badge Tahun & Status di atas grafik --}}
                                <div class="absolute top-2.5 left-3 right-3 z-10 flex items-center justify-between gap-2 pointer-events-none">
                                    <span class="px-2.5 py-0.5 rounded-lg bg-white/90 dark:bg-slate-900/90 backdrop-blur-xs text-[#007b83] dark:text-teal-300 border border-teal-200/70 dark:border-teal-800 text-[10px] font-extrabold shadow-2xs"
                                          x-text="item.year"></span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold shadow-2xs backdrop-blur-xs"
                                          :class="item.status === 'evaluasi'
                                              ? 'bg-amber-50/95 text-amber-700 border border-amber-200'
                                              : 'bg-emerald-50/95 text-emerald-700 border border-emerald-200'"
                                          x-text="item.status === 'evaluasi' ? 'Dalam Evaluasi' : 'Tercapai'"></span>
                                </div>

                                {{-- Jika Admin mengunggah gambar grafik khusus --}}
                                <template x-if="item.image">
                                    <img :src="item.image" :alt="item.title" loading="lazy"
                                         class="w-full h-full object-contain bg-white p-2 pt-8 group-hover:scale-105 transition-transform duration-500">
                                </template>

                                {{-- Jika belum ada gambar unggahan -> Render Grafik Tren SVG Otomatis --}}
                                <template x-if="!item.image">
                                    <div class="w-full h-full flex items-end px-2 pt-7 pb-1" x-html="renderMiniChart(item, idx)"></div>
                                </template>
                            </div>

                            {{-- ISI KARTU --}}
                            <div class="p-5 space-y-3">
                                <div class="space-y-1">
                                    <span class="block text-[11px] font-semibold text-slate-400" x-text="item.period"></span>
                                    <h3 class="text-sm sm:text-[15px] font-extrabold text-slate-900 dark:text-white leading-snug line-clamp-2 group-hover:text-[#007b83] dark:group-hover:text-teal-400 transition"
                                        x-text="item.title"></h3>
                                </div>

                                {{-- Target vs Capaian --}}
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-100 dark:border-slate-700/80">
                                        <span class="block text-[9.5px] font-bold uppercase tracking-wider text-slate-400">Target</span>
                                        <span class="block text-xs font-extrabold text-slate-700 dark:text-slate-200 mt-0.5 truncate" x-text="item.target || '-'"></span>
                                    </div>
                                    <div class="px-3 py-2 rounded-xl border"
                                         :class="item.status === 'evaluasi'
                                             ? 'bg-amber-50/70 dark:bg-amber-950/30 border-amber-200/70 dark:border-amber-900'
                                             : 'bg-teal-50/70 dark:bg-teal-950/30 border-teal-200/70 dark:border-teal-900'">
                                        <span class="block text-[9.5px] font-bold uppercase tracking-wider"
                                              :class="item.status === 'evaluasi' ? 'text-amber-600 dark:text-amber-400' : 'text-[#007b83] dark:text-teal-400'">Capaian</span>
                                        <span class="block text-xs font-black mt-0.5 truncate"
                                              :class="item.status === 'evaluasi' ? 'text-amber-700 dark:text-amber-300' : 'text-[#007b83] dark:text-teal-300'"
                                              x-text="item.achievement || '-'"></span>
                                    </div>
                                </div>

                                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed line-clamp-2"
                                   x-text="item.summary"></p>
                            </div>
                        </div>

                        <div class="px-5 py-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/30 flex items-center justify-between text-xs">
                            <span class="font-bold text-[#007b83] dark:text-teal-400 group-hover:translate-x-0.5 transition-transform inline-flex items-center gap-1">
                                <span>Lihat Detail Grafik</span>
                                <span>&rarr;</span>
                            </span>
                            <span class="text-[10.5px] font-semibold text-slate-400">INM {{ $years[0] ?? date('Y') }}</span>
                        </div>
                    </a>
                </template>
            </div>

            {{-- STATE KOSONG --}}
            <div x-show="filteredItems.length === 0" x-cloak
                 class="bg-white dark:bg-slate-900 rounded-3xl border border-dashed border-slate-200 dark:border-slate-800 p-12 text-center space-y-2.5">
                <p class="text-sm font-bold text-slate-800 dark:text-white">Indikator mutu tidak ditemukan</p>
                <p class="text-xs text-slate-500">Coba ubah kata kunci pencarian atau pilih semua tahun.</p>
                <button type="button" @click="selectYear('all'); activeStatus = 'all'; search = '';"
                        class="px-4 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold transition cursor-pointer">
                    Tampilkan Semua Indikator
                </button>
            </div>

        </div>
    </section>

</x-layouts.app>
