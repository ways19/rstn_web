@php
    $rooms = array_values($tariffData['rooms'] ?? []);
    $notes = array_values($tariffData['notes'] ?? []);
    $pageTitle = $page->title ?? 'Tarif Rawat Inap';
    $pageDescription = $page->description ?? 'Informasi tarif kamar per hari, kapasitas, jumlah tempat tidur, serta fasilitas masing-masing kelas perawatan di RSUD R.A.A. Tjokronegoro.';

    $totalBeds = 0;
    $lowestTariff = null;
    $highestTariff = null;
    foreach ($rooms as $r) {
        if (preg_match_all('/(\d+)\s*TT/i', (string) ($r['bed_count'] ?? ''), $matches)) {
            foreach ($matches[1] as $num) {
                $totalBeds += (int) $num;
            }
        }
        $tariffStr = (string) ($r['tariff_display'] ?? '');
        if (preg_match('/Rp\.?\s*([\d\.]+)/i', $tariffStr, $m)) {
            $val = (int) str_replace('.', '', $m[1]);
            if ($val > 0) {
                if ($lowestTariff === null || $val < $lowestTariff) {
                    $lowestTariff = $val;
                }
                if ($highestTariff === null || $val > $highestTariff) {
                    $highestTariff = $val;
                }
            }
        }
    }
    $lowestTariffFormatted = $lowestTariff !== null ? 'Rp ' . number_format($lowestTariff, 0, ',', '.') : '-';
    $highestTariffFormatted = $highestTariff !== null ? 'Rp ' . number_format($highestTariff, 0, ',', '.') : null;
@endphp

<x-layouts.app
    :title="$pageTitle . ' — RSUD R.A.A. Tjokronegoro'"
    :meta-description="$pageDescription"
>

    <x-page-header
        :title="$pageTitle"
        :description="$pageDescription"
    />

    {{-- Breadcrumb & Real-time Bed Availability CTA --}}
    <div class="bg-white dark:bg-slate-900 border-b border-slate-200/70 dark:border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-3 py-3 text-xs sm:text-sm">
                <nav class="flex items-center gap-2" aria-label="Breadcrumb">
                    <span class="font-medium text-slate-500 dark:text-slate-400">Informasi</span>
                    <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                    <span class="font-semibold text-[#007b83] dark:text-teal-400">{{ $pageTitle }}</span>
                </nav>

                <a
                    href="{{ route('information') }}"
                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-teal-50 dark:bg-teal-950/60 border border-teal-200/80 dark:border-teal-800/80 text-xs font-semibold text-[#007b83] dark:text-teal-300 hover:bg-teal-100/80 dark:hover:bg-teal-900/60 transition"
                >
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span>Cek Ketersediaan Tempat Tidur (Real-time)</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <section
        class="py-8 sm:py-11 bg-slate-50/80 dark:bg-slate-950"
        x-data="{
            rooms: {{ Js::from($rooms) }},
            categories: {{ Js::from($categories) }},
            activeCategory: 'all',
            searchQuery: '',
            sortBy: 'default',

            parseTariffValue(tariff) {
                const match = (tariff || '').match(/Rp\.?\s*([\d\.]+)/i);
                if (!match) return Number.MAX_SAFE_INTEGER;
                return parseInt(match[1].replace(/\./g, ''), 10) || Number.MAX_SAFE_INTEGER;
            },

            get filteredRooms() {
                const q = this.searchQuery.toLowerCase().trim();
                const list = this.rooms.filter((item) => {
                    if (this.activeCategory !== 'all' && (item.category || 'reguler') !== this.activeCategory) {
                        return false;
                    }
                    if (!q) {
                        return true;
                    }
                    const haystack = [
                        item.class_name,
                        item.facilities,
                        item.capacity,
                        item.bed_count,
                        item.tariff_display,
                        item.tariff_note
                    ].join(' ').toLowerCase();
                    return haystack.includes(q);
                });

                if (this.sortBy === 'price_asc') {
                    return [...list].sort((a, b) => this.parseTariffValue(a.tariff_display) - this.parseTariffValue(b.tariff_display));
                }
                if (this.sortBy === 'price_desc') {
                    return [...list].sort((a, b) => {
                        const va = this.parseTariffValue(a.tariff_display);
                        const vb = this.parseTariffValue(b.tariff_display);
                        if (va === Number.MAX_SAFE_INTEGER && vb === Number.MAX_SAFE_INTEGER) return 0;
                        if (va === Number.MAX_SAFE_INTEGER) return 1;
                        if (vb === Number.MAX_SAFE_INTEGER) return -1;
                        return vb - va;
                    });
                }
                return list;
            },

            get groupedRooms() {
                if (this.sortBy !== 'default') {
                    if (this.filteredRooms.length === 0) return [];
                    return [{
                        key: this.activeCategory === 'all' ? 'sorted' : this.activeCategory,
                        label: this.sortBy === 'price_asc' ? 'Diurutkan dari Tarif Terendah' : 'Diurutkan dari Tarif Tertinggi',
                        items: this.filteredRooms
                    }];
                }

                const keys = Object.keys(this.categories);
                const groups = [];
                keys.forEach((key) => {
                    const items = this.filteredRooms.filter((r) => (r.category || 'reguler') === key);
                    if (items.length > 0) {
                        groups.push({
                            key,
                            label: this.categories[key],
                            items
                        });
                    }
                });
                return groups;
            },

            countByCategory(catKey) {
                if (catKey === 'all') return this.rooms.length;
                return this.rooms.filter((r) => (r.category || 'reguler') === catKey).length;
            },

            parseName(raw) {
                const text = (raw || '').trim();
                const match = text.match(/^(.+?)\s*\((.+)\)$/);
                if (match) {
                    return { main: match[1].trim(), sub: match[2].trim() };
                }
                return { main: text, sub: '' };
            },

            splitFacilities(text) {
                if (!text || text.trim() === '-') return [];
                return text.split(',').map((s) => s.trim()).filter(Boolean);
            },

            formatDash(val) {
                const clean = (val || '').trim();
                return clean === '' || clean === '-' ? '—' : clean;
            },

            isNumericTariff(tariff) {
                return /^Rp\.?\s*[\d\.]+/i.test((tariff || '').trim());
            },

            isSuite(room) {
                return /suite|vvip/i.test(room.class_name || '');
            },

            categoryMeta(cat) {
                switch (cat) {
                    case 'vip':
                        return {
                            subtitle: 'Fasilitas eksklusif dengan ruang privat & kenyamanan maksimal',
                            dot: 'bg-amber-500',
                            groupRow: 'bg-amber-50/85 dark:bg-amber-950/35',
                            groupText: 'text-amber-900 dark:text-amber-300',
                            groupBadge: 'bg-amber-100/90 dark:bg-amber-900/60 text-amber-800 dark:text-amber-200 border-amber-200/80 dark:border-amber-800',
                            rowHover: 'hover:bg-amber-50/40 dark:hover:bg-amber-950/20',
                            subBadge: 'bg-amber-50 dark:bg-amber-950/50 text-amber-800 dark:text-amber-300 border-amber-200/80 dark:border-amber-800/70',
                            chip: 'bg-amber-50/60 dark:bg-amber-950/30 text-slate-700 dark:text-slate-200 border-amber-200/70 dark:border-amber-900/60',
                            check: 'text-amber-600 dark:text-amber-400',
                            priceCell: 'bg-amber-50/35 dark:bg-amber-950/20',
                            priceText: 'text-amber-700 dark:text-amber-400',
                            activeTab: 'bg-amber-500 text-white shadow-sm'
                        };
                    case 'intensif':
                        return {
                            subtitle: 'Perawatan intensif dengan pemantauan medis & alat khusus 24 jam',
                            dot: 'bg-sky-500',
                            groupRow: 'bg-sky-50/85 dark:bg-sky-950/35',
                            groupText: 'text-sky-900 dark:text-sky-300',
                            groupBadge: 'bg-sky-100/90 dark:bg-sky-900/60 text-sky-800 dark:text-sky-200 border-sky-200/80 dark:border-sky-800',
                            rowHover: 'hover:bg-sky-50/40 dark:hover:bg-sky-950/20',
                            subBadge: 'bg-sky-50 dark:bg-sky-950/50 text-sky-800 dark:text-sky-300 border-sky-200/80 dark:border-sky-800/70',
                            chip: 'bg-sky-50/60 dark:bg-sky-950/30 text-slate-700 dark:text-slate-200 border-sky-200/70 dark:border-sky-900/60',
                            check: 'text-sky-600 dark:text-sky-400',
                            priceCell: 'bg-sky-50/30 dark:bg-sky-950/20',
                            priceText: 'text-sky-700 dark:text-sky-400',
                            activeTab: 'bg-sky-600 text-white shadow-sm'
                        };
                    case 'kebidanan':
                        return {
                            subtitle: 'Ruang perawatan khusus ibu hamil, persalinan & pasca melahirkan',
                            dot: 'bg-rose-500',
                            groupRow: 'bg-rose-50/80 dark:bg-rose-950/35',
                            groupText: 'text-rose-900 dark:text-rose-300',
                            groupBadge: 'bg-rose-100/90 dark:bg-rose-900/60 text-rose-800 dark:text-rose-200 border-rose-200/80 dark:border-rose-800',
                            rowHover: 'hover:bg-rose-50/35 dark:hover:bg-rose-950/20',
                            subBadge: 'bg-rose-50 dark:bg-rose-950/50 text-rose-700 dark:text-rose-300 border-rose-200/80 dark:border-rose-800/70',
                            chip: 'bg-rose-50/50 dark:bg-rose-950/25 text-slate-700 dark:text-slate-200 border-rose-200/70 dark:border-rose-900/60',
                            check: 'text-rose-500 dark:text-rose-400',
                            priceCell: 'bg-rose-50/25 dark:bg-rose-950/15',
                            priceText: 'text-rose-700 dark:text-rose-400',
                            activeTab: 'bg-rose-600 text-white shadow-sm'
                        };
                    case 'khusus':
                        return {
                            subtitle: 'Ruang isolasi khusus & layanan rawat gabung ibu dan bayi',
                            dot: 'bg-violet-500',
                            groupRow: 'bg-violet-50/80 dark:bg-violet-950/35',
                            groupText: 'text-violet-900 dark:text-violet-300',
                            groupBadge: 'bg-violet-100/90 dark:bg-violet-900/60 text-violet-800 dark:text-violet-200 border-violet-200/80 dark:border-violet-800',
                            rowHover: 'hover:bg-violet-50/35 dark:hover:bg-violet-950/20',
                            subBadge: 'bg-violet-50 dark:bg-violet-950/50 text-violet-700 dark:text-violet-300 border-violet-200/80 dark:border-violet-800/70',
                            chip: 'bg-violet-50/50 dark:bg-violet-950/25 text-slate-700 dark:text-slate-200 border-violet-200/70 dark:border-violet-900/60',
                            check: 'text-violet-500 dark:text-violet-400',
                            priceCell: 'bg-violet-50/25 dark:bg-violet-950/15',
                            priceText: 'text-violet-700 dark:text-violet-400',
                            activeTab: 'bg-violet-600 text-white shadow-sm'
                        };
                    default:
                        return {
                            subtitle: 'Pilihan kelas perawatan standar yang nyaman dan terjangkau',
                            dot: 'bg-[#007b83]',
                            groupRow: 'bg-teal-50/80 dark:bg-teal-950/35',
                            groupText: 'text-[#005b64] dark:text-teal-300',
                            groupBadge: 'bg-teal-100/90 dark:bg-teal-900/60 text-[#005b64] dark:text-teal-200 border-teal-200/80 dark:border-teal-800',
                            rowHover: 'hover:bg-teal-50/40 dark:hover:bg-teal-950/20',
                            subBadge: 'bg-teal-50 dark:bg-teal-950/50 text-[#007b83] dark:text-teal-300 border-teal-200/80 dark:border-teal-800/70',
                            chip: 'bg-teal-50/50 dark:bg-teal-950/25 text-slate-700 dark:text-slate-200 border-teal-200/60 dark:border-teal-900/60',
                            check: 'text-[#007b83] dark:text-teal-400',
                            priceCell: 'bg-teal-50/30 dark:bg-teal-950/20',
                            priceText: 'text-[#007b83] dark:text-teal-400',
                            activeTab: 'bg-[#007b83] text-white shadow-sm'
                        };
                }
            }
        }"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-7">

            {{-- RINGKASAN METRIK UNGGULAN --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
                <div class="relative overflow-hidden bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-xs">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-[#007b83] to-teal-400"></div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#007b83] to-teal-500 text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#007b83] dark:text-teal-400 block">Tarif Mulai Dari</span>
                            <div class="flex items-baseline gap-1.5 mt-1 tabular-nums">
                                <span class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white">{{ $lowestTariffFormatted }}</span>
                                <span class="text-xs font-medium text-slate-400">/ hari</span>
                            </div>
                            @if($highestTariffFormatted && $highestTariffFormatted !== $lowestTariffFormatted)
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Hingga {{ $highestTariffFormatted }} / hari</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="relative overflow-hidden bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-xs">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-sky-600 to-cyan-400"></div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-sky-600 to-cyan-500 text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v11m0-4h18m0 4v-6a2 2 0 00-2-2H5a2 2 0 00-2 2"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-sky-600 dark:text-sky-400 block">Total Kapasitas</span>
                            <div class="flex items-baseline gap-1.5 mt-1 tabular-nums">
                                <span class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white">{{ $totalBeds }}</span>
                                <span class="text-xs font-medium text-slate-400">Tempat Tidur (TT)</span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Tersebar di {{ count($categories) }} kategori perawatan</p>
                        </div>
                    </div>
                </div>

                <div class="relative overflow-hidden bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-xs">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-500 to-yellow-400"></div>
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-500 text-white flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 block">Pilihan Perawatan</span>
                            <div class="flex items-baseline gap-1.5 mt-1 tabular-nums">
                                <span class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white">{{ count($rooms) }}</span>
                                <span class="text-xs font-medium text-slate-400">Kelas &amp; Ruangan</span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Dari Kelas III hingga President Suite</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TABEL TARIF RAWAT INAP MODERN --}}
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-md shadow-slate-200/50 dark:shadow-none overflow-hidden">

                {{-- HEADER & TOOLBAR TABEL --}}
                <div class="px-5 py-5 sm:px-7 sm:py-6 border-b border-slate-200/80 dark:border-slate-800 bg-gradient-to-b from-slate-50/70 to-white dark:from-slate-800/40 dark:to-slate-900 space-y-4">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-5 rounded-full bg-[#007b83]"></span>
                                <h2 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white tracking-tight">
                                    {{ $tariffData['section_title'] ?? 'Daftar Tarif Kamar & Fasilitas Rawat Inap' }}
                                </h2>
                            </div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                Menampilkan <strong class="text-slate-700 dark:text-slate-200 tabular-nums" x-text="filteredRooms.length"></strong> dari <strong class="text-slate-700 dark:text-slate-200 tabular-nums" x-text="rooms.length"></strong> kelas perawatan yang tersedia.
                            </p>
                        </div>

                        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5">
                            <div class="relative flex-1 sm:w-64">
                                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <input
                                    type="text"
                                    x-model="searchQuery"
                                    placeholder="Cari kelas, ruang, fasilitas..."
                                    class="w-full pl-10 pr-8 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-800 dark:text-slate-100 placeholder-slate-400 shadow-2xs focus:outline-none focus:ring-2 focus:ring-[#007b83]/20 focus:border-[#007b83] transition"
                                >
                                <button
                                    type="button"
                                    x-show="searchQuery"
                                    x-cloak
                                    @click="searchQuery = ''"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs cursor-pointer"
                                    title="Hapus pencarian"
                                >
                                    ✕
                                </button>
                            </div>

                            <select
                                x-model="sortBy"
                                aria-label="Urutkan tarif"
                                class="py-2.5 pl-3.5 pr-8 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold text-slate-700 dark:text-slate-200 shadow-2xs focus:outline-none focus:ring-2 focus:ring-[#007b83]/20 focus:border-[#007b83] cursor-pointer"
                            >
                                <option value="default">Urutan Kategori</option>
                                <option value="price_asc">Tarif Terendah</option>
                                <option value="price_desc">Tarif Tertinggi</option>
                            </select>
                        </div>
                    </div>

                    {{-- Filter Pill Kategori --}}
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <button
                            type="button"
                            @click="activeCategory = 'all'"
                            :class="activeCategory === 'all'
                                ? 'bg-[#007b83] text-white shadow-sm font-semibold ring-2 ring-[#007b83]/20'
                                : 'bg-slate-100/90 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200/80 dark:hover:bg-slate-700 font-medium'"
                            class="px-3.5 py-2 rounded-xl text-xs transition-all cursor-pointer inline-flex items-center gap-2"
                        >
                            <span>Semua</span>
                            <span
                                :class="activeCategory === 'all' ? 'bg-white/20 text-white' : 'bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300'"
                                class="px-1.5 py-0.5 rounded-md text-[10px] font-bold tabular-nums"
                                x-text="countByCategory('all')"
                            ></span>
                        </button>

                        @foreach($categories as $catKey => $catLabel)
                            <button
                                type="button"
                                @click="activeCategory = '{{ $catKey }}'"
                                :class="activeCategory === '{{ $catKey }}'
                                    ? categoryMeta('{{ $catKey }}').activeTab + ' font-semibold'
                                    : 'bg-slate-100/90 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200/80 dark:hover:bg-slate-700 font-medium'"
                                class="px-3.5 py-2 rounded-xl text-xs transition-all cursor-pointer inline-flex items-center gap-2"
                            >
                                <span
                                    class="w-2 h-2 rounded-full shrink-0"
                                    :class="activeCategory === '{{ $catKey }}' ? 'bg-white' : categoryMeta('{{ $catKey }}').dot"
                                ></span>
                                <span>{{ $catLabel }}</span>
                                <span
                                    :class="activeCategory === '{{ $catKey }}' ? 'bg-white/20 text-white' : 'bg-white dark:bg-slate-700 text-slate-500 dark:text-slate-300'"
                                    class="px-1.5 py-0.5 rounded-md text-[10px] font-bold tabular-nums"
                                    x-text="countByCategory('{{ $catKey }}')"
                                ></span>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- DESKTOP TABLE --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="min-w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gradient-to-r from-[#005b64] via-[#006d75] to-[#007b83] text-white text-[11px] font-bold uppercase tracking-wider">
                                <th class="px-6 py-4 w-[22%]">Kelas &amp; Ruangan</th>
                                <th class="px-6 py-4 w-[39%]">Fasilitas Ruangan</th>
                                <th class="px-5 py-4 w-[15%]">Kapasitas</th>
                                <th class="px-4 py-4 w-[10%] text-center">Jumlah TT</th>
                                <th class="px-6 py-4 w-[14%] text-right">Tarif Kamar / Hari</th>
                            </tr>
                        </thead>

                        <template x-for="group in groupedRooms" :key="group.key">
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                                {{-- Baris Header Kategori Berwarna --}}
                                <tr class="border-y border-slate-200/70 dark:border-slate-800" :class="categoryMeta(group.key).groupRow">
                                    <td colspan="5" class="px-6 py-3">
                                        <div class="flex items-center justify-between gap-4">
                                            <div class="flex items-center gap-2.5">
                                                <span class="w-2.5 h-2.5 rounded-full shrink-0" :class="categoryMeta(group.key).dot"></span>
                                                <span class="text-xs font-extrabold uppercase tracking-wider" :class="categoryMeta(group.key).groupText" x-text="group.label"></span>
                                                <span
                                                    class="px-2 py-0.5 rounded-full text-[10.5px] font-bold border tabular-nums"
                                                    :class="categoryMeta(group.key).groupBadge"
                                                    x-text="group.items.length + ' Ruang'"
                                                ></span>
                                            </div>
                                            <span
                                                x-show="group.key !== 'sorted'"
                                                class="hidden lg:inline text-[11.5px] font-medium text-slate-500 dark:text-slate-400"
                                                x-text="categoryMeta(group.key).subtitle"
                                            ></span>
                                        </div>
                                    </td>
                                </tr>

                                {{-- Baris Data Kamar --}}
                                <template x-for="(room, idx) in group.items" :key="group.key + '-' + idx">
                                    <tr
                                        class="group transition-colors align-top"
                                        :class="[
                                            categoryMeta(room.category || 'reguler').rowHover,
                                            isSuite(room) ? 'bg-amber-50/20 dark:bg-amber-950/10' : 'bg-white dark:bg-slate-900'
                                        ]"
                                    >
                                        {{-- Kelas & Ruangan --}}
                                        <td class="px-6 py-4.5">
                                            <div class="flex flex-wrap items-center gap-1.5">
                                                <span class="font-extrabold text-[14px] text-slate-900 dark:text-white group-hover:text-[#007b83] dark:group-hover:text-teal-400 transition-colors leading-snug" x-text="parseName(room.class_name).main"></span>
                                                <template x-if="isSuite(room)">
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-md text-[9.5px] font-extrabold uppercase tracking-wide bg-amber-500 text-white shadow-2xs">
                                                        ★ Eksklusif
                                                    </span>
                                                </template>
                                            </div>
                                            <template x-if="parseName(room.class_name).sub">
                                                <div class="mt-1.5">
                                                    <span
                                                        class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg text-[11px] font-semibold border"
                                                        :class="categoryMeta(room.category || 'reguler').subBadge"
                                                    >
                                                        <span class="w-1.5 h-1.5 rounded-full shrink-0" :class="categoryMeta(room.category || 'reguler').dot"></span>
                                                        <span x-text="parseName(room.class_name).sub"></span>
                                                    </span>
                                                </div>
                                            </template>
                                        </td>

                                        {{-- Fasilitas Ruangan (Chip / Pill Modern) --}}
                                        <td class="px-6 py-4.5">
                                            <template x-if="splitFacilities(room.facilities).length > 0">
                                                <div class="flex flex-wrap gap-1.5">
                                                    <template x-for="(fac, fIdx) in splitFacilities(room.facilities)" :key="fIdx">
                                                        <span
                                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11.5px] font-medium border leading-tight"
                                                            :class="categoryMeta(room.category || 'reguler').chip"
                                                        >
                                                            <svg class="w-3 h-3 shrink-0" :class="categoryMeta(room.category || 'reguler').check" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                            </svg>
                                                            <span x-text="fac"></span>
                                                        </span>
                                                    </template>
                                                </div>
                                            </template>
                                            <template x-if="splitFacilities(room.facilities).length === 0">
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-50 dark:bg-slate-800/60 border border-dashed border-slate-200 dark:border-slate-700 text-xs text-slate-500 dark:text-slate-400 italic">
                                                    Mengikuti fasilitas kamar rawat inap ibu
                                                </span>
                                            </template>
                                        </td>

                                        {{-- Kapasitas --}}
                                        <td class="px-5 py-4.5">
                                            <template x-if="formatDash(room.capacity) !== '—'">
                                                <div class="flex items-start gap-2 text-xs text-slate-600 dark:text-slate-300 font-medium leading-relaxed">
                                                    <svg class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    </svg>
                                                    <span x-text="room.capacity"></span>
                                                </div>
                                            </template>
                                            <template x-if="formatDash(room.capacity) === '—'">
                                                <span class="text-xs text-slate-400">—</span>
                                            </template>
                                        </td>

                                        {{-- Jumlah TT --}}
                                        <td class="px-4 py-4.5 text-center">
                                            <template x-if="formatDash(room.bed_count) !== '—'">
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100/90 dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-200 tabular-nums">
                                                    <span x-text="room.bed_count"></span>
                                                </span>
                                            </template>
                                            <template x-if="formatDash(room.bed_count) === '—'">
                                                <span class="text-xs text-slate-400">—</span>
                                            </template>
                                        </td>

                                        {{-- Tarif / Hari --}}
                                        <td class="px-6 py-4.5 text-right whitespace-nowrap tabular-nums" :class="categoryMeta(room.category || 'reguler').priceCell">
                                            <div class="text-[15px] font-black tracking-tight" :class="categoryMeta(room.category || 'reguler').priceText" x-text="room.tariff_display"></div>
                                            <template x-if="room.tariff_note">
                                                <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-white/80 dark:bg-slate-800/80 border border-slate-200/70 dark:border-slate-700 text-[10.5px] font-semibold text-slate-500 dark:text-slate-400" x-text="room.tariff_note"></span>
                                            </template>
                                            <template x-if="!room.tariff_note && isNumericTariff(room.tariff_display)">
                                                <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400 mt-0.5">per hari</div>
                                            </template>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </template>
                    </table>
                </div>

                {{-- MOBILE GROUPED LIST --}}
                <div class="md:hidden">
                    <template x-for="group in groupedRooms" :key="'mob-' + group.key">
                        <div>
                            <div class="px-4 py-3 border-y border-slate-200/70 dark:border-slate-800 flex items-center justify-between gap-2" :class="categoryMeta(group.key).groupRow">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full shrink-0" :class="categoryMeta(group.key).dot"></span>
                                    <span class="text-xs font-extrabold uppercase tracking-wider" :class="categoryMeta(group.key).groupText" x-text="group.label"></span>
                                </div>
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-bold border tabular-nums"
                                    :class="categoryMeta(group.key).groupBadge"
                                    x-text="group.items.length + ' Ruang'"
                                ></span>
                            </div>

                            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                                <template x-for="(room, idx) in group.items" :key="'mob-row-' + idx">
                                    <div class="p-4 space-y-3" :class="isSuite(room) ? 'bg-amber-50/20 dark:bg-amber-950/10' : ''">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0 space-y-1">
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    <h3 class="text-sm font-extrabold text-slate-900 dark:text-white leading-snug" x-text="parseName(room.class_name).main"></h3>
                                                    <template x-if="isSuite(room)">
                                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase bg-amber-500 text-white">★ Eksklusif</span>
                                                    </template>
                                                </div>
                                                <template x-if="parseName(room.class_name).sub">
                                                    <span
                                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10.5px] font-semibold border"
                                                        :class="categoryMeta(room.category || 'reguler').subBadge"
                                                        x-text="parseName(room.class_name).sub"
                                                    ></span>
                                                </template>
                                            </div>
                                            <div class="text-right shrink-0 tabular-nums">
                                                <span class="text-sm font-black block" :class="categoryMeta(room.category || 'reguler').priceText" x-text="room.tariff_display"></span>
                                                <span class="text-[11px] text-slate-400 block" x-text="room.tariff_note || (isNumericTariff(room.tariff_display) ? 'per hari' : '')"></span>
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2 text-[11px] text-slate-600 dark:text-slate-300">
                                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 font-medium">
                                                Kapasitas: <strong class="text-slate-800 dark:text-slate-100" x-text="formatDash(room.capacity)"></strong>
                                            </span>
                                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 font-medium tabular-nums">
                                                Jumlah TT: <strong class="text-slate-800 dark:text-slate-100" x-text="formatDash(room.bed_count)"></strong>
                                            </span>
                                        </div>

                                        <template x-if="splitFacilities(room.facilities).length > 0">
                                            <div class="flex flex-wrap gap-1.5 pt-0.5">
                                                <template x-for="(fac, fIdx) in splitFacilities(room.facilities)" :key="fIdx">
                                                    <span
                                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-medium border"
                                                        :class="categoryMeta(room.category || 'reguler').chip"
                                                    >
                                                        <svg class="w-3 h-3 shrink-0" :class="categoryMeta(room.category || 'reguler').check" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        <span x-text="fac"></span>
                                                    </span>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- EMPTY STATE --}}
                <div x-show="filteredRooms.length === 0" x-cloak class="px-6 py-14 text-center space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-100">Data tarif kamar tidak ditemukan</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Coba pilih kategori lain atau hapus kata kunci pencarian Anda.</p>
                    </div>
                    <button
                        type="button"
                        @click="activeCategory = 'all'; searchQuery = ''; sortBy = 'default'"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-semibold transition cursor-pointer shadow-2xs"
                    >
                        Reset Filter &amp; Tampilkan Semua
                    </button>
                </div>

            </div>

            {{-- CATATAN TARIF & KONTAK INFORMASI --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch pt-1">
                @if(count($notes) > 0 || !empty($tariffData['effective_note']))
                    <div class="lg:col-span-8 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 shadow-xs overflow-hidden flex flex-col justify-between">
                        <div class="h-1 w-full bg-gradient-to-r from-amber-500 via-amber-400 to-orange-400"></div>
                        <div class="p-6 sm:p-7 space-y-5 flex-1 flex flex-col justify-between">
                            <div class="space-y-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/60 border border-amber-200/80 dark:border-amber-800 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <span class="text-[10.5px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 block">Informasi Penting</span>
                                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">
                                            {{ $tariffData['notes_title'] ?? 'Catatan tarif kamar belum termasuk :' }}
                                        </h3>
                                    </div>
                                </div>

                                @if(count($notes) > 0)
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                        @foreach($notes as $idx => $note)
                                            <div class="flex items-start gap-2.5 p-3 rounded-xl bg-slate-50/90 dark:bg-slate-800/50 border border-slate-100 dark:border-slate-800">
                                                <span class="w-6 h-6 rounded-lg bg-amber-100 dark:bg-amber-900/60 text-amber-700 dark:text-amber-300 text-xs font-extrabold flex items-center justify-center shrink-0 tabular-nums">
                                                    {{ $idx + 1 }}
                                                </span>
                                                <span class="text-xs sm:text-[13px] font-medium text-slate-700 dark:text-slate-200 leading-relaxed pt-0.5">{{ $note }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            @if(!empty($tariffData['effective_note']))
                                <div class="flex items-start gap-2.5 px-4 py-3 rounded-xl bg-teal-50/60 dark:bg-teal-950/30 border border-teal-100 dark:border-teal-900/60 text-[11.5px] sm:text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                                    <svg class="w-4 h-4 text-[#007b83] dark:text-teal-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>{{ $tariffData['effective_note'] }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="{{ (count($notes) > 0 || !empty($tariffData['effective_note'])) ? 'lg:col-span-4' : 'lg:col-span-12' }} relative overflow-hidden bg-gradient-to-br from-[#005b64] via-[#007b83] to-slate-900 text-white rounded-2xl p-6 sm:p-7 flex flex-col justify-between gap-6 shadow-sm">
                    <div class="pointer-events-none absolute -top-12 -right-12 w-40 h-40 rounded-full bg-white/10 blur-2xl"></div>
                    <div class="pointer-events-none absolute -bottom-10 -left-10 w-32 h-32 rounded-full bg-teal-300/15 blur-xl"></div>

                    <div class="relative space-y-3">
                        <div class="w-11 h-11 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center">
                            <svg class="w-5 h-5 text-teal-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                        </div>
                        <div class="space-y-1.5">
                            <span class="text-[10.5px] font-bold uppercase tracking-widest text-teal-200 block">Layanan Informasi</span>
                            <h3 class="text-base sm:text-lg font-extrabold leading-snug">
                                {{ $tariffData['contact_title'] ?? 'Butuh Informasi Lebih Lanjut?' }}
                            </h3>
                            <p class="text-xs sm:text-[13px] text-teal-50/90 leading-relaxed">
                                {{ $tariffData['contact_text'] ?? 'Hubungi layanan informasi RSUD R.A.A. Tjokronegoro untuk penjelasan kelas perawatan dan estimasi biaya.' }}
                            </p>
                        </div>
                    </div>

                    <div class="relative flex flex-wrap items-center gap-2.5">
                        @if(!empty($siteContact['humas_whatsapp_href']))
                            <a
                                href="https://wa.me/{{ $siteContact['humas_whatsapp_href'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-teal-50 text-[#007b83] font-bold text-xs transition shadow-sm flex-1 sm:flex-none"
                            >
                                <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                                <span>Chat WhatsApp</span>
                            </a>
                        @endif
                        @if(!empty($siteContact['phone_href']))
                            <a
                                href="tel:{{ $siteContact['phone_href'] }}"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/25 font-semibold text-xs transition flex-1 sm:flex-none"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <span>{{ $siteContact['phone'] }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </section>

</x-layouts.app>
