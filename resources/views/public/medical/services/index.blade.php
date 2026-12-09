@php
    $normalizedCategory = match($category) {
        'medical-check-up' => 'mcu',
        'instalasi-gizi' => 'gizi',
        'ibs' => 'bedah-sentral',
        default => $category,
    };

    $categoryMeta = [
        'semua' => [
            'title' => 'Layanan Medis & Fasilitas',
            'description' => 'Ragam fasilitas diagnostik, kuratif, dan rehabilitatif berteknologi modern untuk keselamatan dan kenyamanan pasien.',
        ],
        'unggulan' => [
            'title' => 'Layanan Unggulan',
            'description' => 'Layanan medis unggulan berteknologi modern yang didukung oleh tim dokter spesialis dan subspesialis berpengalaman.',
        ],
        'rawat-jalan' => [
            'title' => 'Instalasi Rawat Jalan',
            'description' => 'Layanan pemeriksaan, konsultasi, dan tindakan poliklinik spesialis dengan fasilitas ruang tunggu yang nyaman.',
        ],
        'rawat-inap' => [
            'title' => 'Instalasi Rawat Inap',
            'description' => 'Fasilitas perawatan inap dari kelas reguler hingga VVIP serta ruang intensif yang mengutamakan kenyamanan dan keselamatan pasien.',
        ],
        'penunjang' => [
            'title' => 'Penunjang Medis',
            'description' => 'Layanan penunjang medis meliputi instalasi farmasi, laboratorium klinik, radiologi digital, dan rehabilitasi medik.',
        ],
        'penunjang-non-medis' => [
            'title' => 'Penunjang Non Medis',
            'description' => 'Layanan penunjang non medis meliputi Instalasi Sanitasi (CSSD, Laundry, Kesling) dan Instalasi Gizi rumah sakit.',
        ],
    ];

    $activeMeta = $categoryMeta[$normalizedCategory] ?? $categoryMeta['semua'];
    $headerTitle = $activeMeta['title'];
    $headerDescription = $activeMeta['description'];
@endphp
<x-layouts.app :title="$headerTitle . ' — RSUD R.A.A. Tjokronegoro'" :meta-description="$headerDescription">

<div x-data="{
    allServices: {{ Js::from($allServices ?? $services) }},
    activeCategory: '{{ $normalizedCategory }}',
    searchQuery: '',
    openDropdown: false,

    categoryMeta: {{ Js::from($categoryMeta) }},

    rawatJalanPolis: {{ Js::from($rawatJalanPolis ?? []) }},

    get filteredPolis() {
        const q = this.searchQuery.toLowerCase().trim();
        if (!q) return this.rawatJalanPolis;
        return this.rawatJalanPolis.filter(p => p.title.toLowerCase().includes(q));
    },

    rawatInapRooms: {{ Js::from($rawatInapRooms ?? []) }},

    get filteredRooms() {
        const q = this.searchQuery.toLowerCase().trim();
        if (!q) return this.rawatInapRooms;
        return this.rawatInapRooms.filter(r =>
            r.title.toLowerCase().includes(q) || (r.tag && r.tag.toLowerCase().includes(q))
        );
    },

    get currentMeta() {
        return this.categoryMeta[this.activeCategory] || this.categoryMeta['semua'];
    },

    init() {
        window.addEventListener('popstate', () => {
            const params = new URLSearchParams(window.location.search);
            const rawCat = params.get('kategori') || 'semua';
            this.activeCategory = rawCat;
            const meta = this.categoryMeta[rawCat] || this.categoryMeta['semua'];
            document.title = meta.title + ' — RSUD R.A.A. Tjokronegoro';
        });
    },

    setCategory(cat) {
        this.activeCategory = cat;
        this.openDropdown = false;
        const meta = this.categoryMeta[cat] || this.categoryMeta['semua'];
        document.title = meta.title + ' — RSUD R.A.A. Tjokronegoro';
        const url = new URL(window.location);
        if (cat === 'semua') {
            url.searchParams.delete('kategori');
        } else {
            url.searchParams.set('kategori', cat);
        }
        window.history.pushState({}, '', url);
    },

    get filteredServices() {
        const q = this.searchQuery.toLowerCase().trim();
        const cat = this.activeCategory;

        return this.allServices.filter(svc => {
            // Card hanya untuk semua, unggulan, atau penunjang
            let matchCat = false;
            if (cat === 'semua') {
                matchCat = true;
            } else if (cat === 'unggulan') {
                matchCat = (svc.category === 'unggulan');
            } else if (cat === 'penunjang') {
                matchCat = (svc.category === 'penunjang');
            } else if (cat === 'penunjang-non-medis') {
                matchCat = (svc.category === 'penunjang-non-medis');
            }
            if (!matchCat) return false;

            // Filter Pencarian Teks
            if (!q) return true;

            const inTitle = svc.title && svc.title.toLowerCase().includes(q);
            const inExcerpt = svc.excerpt && svc.excerpt.toLowerCase().includes(q);
            const inTag = svc.tag && svc.tag.toLowerCase().includes(q);
            const inDesc = svc.description && svc.description.toLowerCase().includes(q);
            const inFacilities = Array.isArray(svc.facilities) && svc.facilities.some(f => {
                if (!f) return false;
                const txt = typeof f === 'object' ? ((f.title || '') + ' ' + (f.description || '')) : String(f);
                return txt.toLowerCase().includes(q);
            });

            return inTitle || inExcerpt || inTag || inDesc || inFacilities;
        });
    },

    resetAll() {
        this.activeCategory = 'semua';
        this.searchQuery = '';
        this.openDropdown = false;
        const meta = this.categoryMeta['semua'];
        document.title = meta.title + ' — RSUD R.A.A. Tjokronegoro';
        const url = new URL(window.location);
        url.searchParams.delete('kategori');
        window.history.pushState({}, '', url);
    }
}">

    <!-- Header Dinamis: Judul & Deskripsi Langsung Berganti Mengikuti Tombol yang Dipilih -->
    <section class="bg-slate-50 dark:bg-slate-950 pt-5 pb-2 sm:pt-6 sm:pb-3">
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl min-h-[160px] sm:min-h-[190px] lg:min-h-[210px] flex items-center px-6 py-7 sm:px-9 sm:py-8 shadow-sm"
                 style="background: linear-gradient(90deg, #00666e 0%, #007780 28%, #128e97 44%, #4fb2b9 58%, #9cd6da 72%, #dcf0f2 85%, #f6fbfb 100%);">
                {{-- Foto Gedung Full di Sisi Kanan, Melebur Panjang ke Gradasi Teal-Putih --}}
                <div class="pointer-events-none absolute inset-y-0 right-0 h-full overflow-hidden flex justify-end">
                    <img
                        src="{{ asset('images/rsud-building.png') }}"
                        alt="Gedung RSUD R.A.A. Tjokronegoro"
                        class="h-full w-auto max-w-none block opacity-25 md:opacity-100"
                        style="-webkit-mask-image: linear-gradient(to left, rgba(0,0,0,1) 0%, rgba(0,0,0,1) 42%, rgba(0,0,0,0.90) 54%, rgba(0,0,0,0.68) 66%, rgba(0,0,0,0.38) 78%, rgba(0,0,0,0.14) 88%, rgba(0,0,0,0) 99%, rgba(0,0,0,0) 100%); mask-image: linear-gradient(to left, rgba(0,0,0,1) 0%, rgba(0,0,0,1) 42%, rgba(0,0,0,0.90) 54%, rgba(0,0,0,0.68) 66%, rgba(0,0,0,0.38) 78%, rgba(0,0,0,0.14) 88%, rgba(0,0,0,0) 99%, rgba(0,0,0,0) 100%);"
                    >
                </div>

                <div class="relative z-10 max-w-xl lg:max-w-2xl">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight text-white drop-shadow-xs" x-text="currentMeta.title">
                        {{ $headerTitle }}
                    </h1>

                    <p class="text-teal-50/90 text-sm sm:text-[15px] mt-2 leading-relaxed max-w-xl" x-text="currentMeta.description">
                        {{ $headerDescription }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Breadcrumb Dinamis (Hanya muncul pada sub-menu / kategori layanan, tidak muncul di Semua Layanan) --}}
    <div x-show="activeCategory !== 'semua'" x-cloak class="bg-slate-50 border-b border-slate-200/60">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex flex-wrap items-center gap-2 py-2.5 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ route('services') }}" @click.prevent="resetAll()" class="font-medium text-slate-500 hover:text-[#007b83]">Layanan</a>
                <span class="text-slate-300">&rsaquo;</span>
                <span class="font-semibold text-[#007b83]" x-text="currentMeta.title">{{ $headerTitle }}</span>
            </nav>
        </div>
    </div>

    <!-- Filter Tabs & Service List -->
    <section class="pt-4 sm:pt-6 pb-12 sm:pb-16 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Toolbar 1 Baris (Single-Line Modern Toolbar): Kategori + Dropdown Lainnya + Search -->
        <div class="bg-white p-2.5 sm:px-3 sm:py-2.5 rounded-2xl shadow-xs border border-slate-200/90 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-2 relative z-30">
            <!-- Kiri: Tombol Kategori & Dropdown Lainnya dalam 1 Baris -->
            <div class="flex items-center gap-1 min-w-0 flex-1 flex-wrap lg:flex-nowrap py-0.5">
                <button
                    type="button"
                    @click="setCategory('semua')"
                    :class="activeCategory === 'semua' 
                        ? 'bg-[#007b83] text-white shadow-xs font-bold' 
                        : 'bg-slate-100 hover:bg-slate-200/80 text-slate-700 font-semibold'"
                    class="px-2.5 py-1.5 rounded-xl text-[11px] transition-all duration-150 whitespace-nowrap cursor-pointer select-none shrink-0"
                >
                    Semua ({{ count($allServices ?? $services) }})
                </button>

                <button
                    type="button"
                    @click="setCategory('unggulan')"
                    :class="activeCategory === 'unggulan' 
                        ? 'bg-[#007b83] text-white shadow-xs font-bold' 
                        : 'bg-slate-100 hover:bg-slate-200/80 text-slate-700 font-semibold'"
                    class="px-2.5 py-1.5 rounded-xl text-[11px] transition-all duration-150 whitespace-nowrap cursor-pointer select-none shrink-0"
                >
                    Layanan Unggulan
                </button>

                <!-- Gawat Darurat (Langsung ke Halaman Detail IGD 24 Jam) -->
                <a
                    href="{{ route('services.detail', 'igd-24-jam') }}"
                    class="px-2.5 py-1.5 rounded-xl text-[11px] font-semibold bg-slate-100 hover:bg-red-50 text-slate-700 hover:text-red-600 transition-all duration-150 whitespace-nowrap cursor-pointer select-none shrink-0"
                >
                    Gawat Darurat
                </a>

                <button
                    type="button"
                    @click="setCategory('rawat-jalan')"
                    :class="activeCategory === 'rawat-jalan' 
                        ? 'bg-[#007b83] text-white shadow-xs font-bold' 
                        : 'bg-slate-100 hover:bg-slate-200/80 text-slate-700 font-semibold'"
                    class="px-2.5 py-1.5 rounded-xl text-[11px] transition-all duration-150 whitespace-nowrap cursor-pointer select-none shrink-0"
                >
                    Rawat Jalan
                </button>

                <button
                    type="button"
                    @click="setCategory('rawat-inap')"
                    :class="activeCategory === 'rawat-inap' 
                        ? 'bg-[#007b83] text-white shadow-xs font-bold' 
                        : 'bg-slate-100 hover:bg-slate-200/80 text-slate-700 font-semibold'"
                    class="px-2.5 py-1.5 rounded-xl text-[11px] transition-all duration-150 whitespace-nowrap cursor-pointer select-none shrink-0"
                >
                    Rawat Inap
                </button>

                <button
                    type="button"
                    @click="setCategory('penunjang')"
                    :class="activeCategory === 'penunjang' 
                        ? 'bg-[#007b83] text-white shadow-xs font-bold' 
                        : 'bg-slate-100 hover:bg-slate-200/80 text-slate-700 font-semibold'"
                    class="px-2.5 py-1.5 rounded-xl text-[11px] transition-all duration-150 whitespace-nowrap cursor-pointer select-none shrink-0"
                >
                    Penunjang Medis
                </button>

                <button
                    type="button"
                    @click="setCategory('penunjang-non-medis')"
                    :class="activeCategory === 'penunjang-non-medis' 
                        ? 'bg-[#007b83] text-white shadow-xs font-bold' 
                        : 'bg-slate-100 hover:bg-slate-200/80 text-slate-700 font-semibold'"
                    class="px-2.5 py-1.5 rounded-xl text-[11px] transition-all duration-150 whitespace-nowrap cursor-pointer select-none shrink-0"
                >
                    Penunjang Non Medis
                </button>

                <!-- Dropdown Lainnya (Klik langsung masuk ke halaman detail layanan) -->
                <div class="relative inline-block shrink-0" @click.outside="openDropdown = false" @keydown.escape.window="openDropdown = false">
                    <button
                        type="button"
                        @click.stop="openDropdown = !openDropdown"
                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl text-[11px] bg-slate-100 hover:bg-slate-200/80 text-slate-700 font-semibold transition-all duration-150 whitespace-nowrap cursor-pointer select-none"
                    >
                        <span>Lainnya</span>
                        <svg class="w-3.5 h-3.5 shrink-0 transition-transform duration-200" :class="openDropdown ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div
                        x-show="openDropdown"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        x-cloak
                        class="absolute left-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-slate-200 py-1.5 z-50"
                    >
                        <div class="px-3.5 py-1.5 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            Instalasi &amp; Layanan Khusus
                        </div>
                        <a
                            href="{{ route('services.detail', 'bedah-sentral') }}"
                            class="w-full text-left px-3.5 py-2.5 text-xs flex items-center justify-between text-slate-700 hover:bg-teal-50 hover:text-[#007b83] font-medium transition cursor-pointer"
                        >
                            <span>Bedah Sentral (IBS)</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                        <a
                            href="{{ route('services.detail', 'hemodialisa') }}"
                            class="w-full text-left px-3.5 py-2.5 text-xs flex items-center justify-between text-slate-700 hover:bg-teal-50 hover:text-[#007b83] font-medium transition cursor-pointer"
                        >
                            <span>Hemodialisa (Cuci Darah)</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                        <a
                            href="{{ route('services.detail', 'medical-check-up') }}"
                            class="w-full text-left px-3.5 py-2.5 text-xs flex items-center justify-between text-slate-700 hover:bg-teal-50 hover:text-[#007b83] font-medium transition cursor-pointer"
                        >
                            <span>Medical Check Up (MCU)</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                        <a
                            href="{{ route('services.detail', 'farmasi') }}"
                            class="w-full text-left px-3.5 py-2.5 text-xs flex items-center justify-between text-slate-700 hover:bg-teal-50 hover:text-[#007b83] font-medium transition cursor-pointer"
                        >
                            <span>Farmasi (Apotek 24 Jam)</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                        <a
                            href="{{ route('services.detail', 'instalasi-gizi') }}"
                            class="w-full text-left px-3.5 py-2.5 text-xs flex items-center justify-between text-slate-700 hover:bg-teal-50 hover:text-[#007b83] font-medium transition cursor-pointer"
                        >
                            <span>Gizi &amp; Konsultasi Diet</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Kanan: Kolom Pencarian Ringkas (Fleksibel & Responsif di Dalam Container) -->
            <div class="relative w-full lg:w-44 xl:w-52 shrink-0">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-3.5 h-3.5 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input
                    type="text"
                    x-model="searchQuery"
                    placeholder="Cari layanan..."
                    class="w-full pl-8 pr-8 py-2 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-white focus:bg-white text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition"
                >
                <button
                    type="button"
                    x-show="searchQuery"
                    @click="searchQuery = ''"
                    class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-rose-600 transition cursor-pointer text-xs font-bold"
                    title="Hapus pencarian"
                >
                    ✕
                </button>
            </div>
        </div>



        <!-- Tampilan Khusus Rawat Jalan: Card-Card Poliklinik (Ikon Medis Modern & Profesional) -->
        <div x-show="activeCategory === 'rawat-jalan'" class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs sm:text-sm text-slate-500">
                <div>
                    <span class="font-bold text-slate-800" x-text="filteredPolis.length + ' Poliklinik Tersedia'"></span>
                    <span class="ml-1">&mdash; Klik poliklinik untuk melihat detail layanan &amp; jadwal dokter</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-4">
                <template x-for="item in filteredPolis" :key="item.id">
                    <a
                        :href="item.url"
                        class="bg-white border border-slate-200/80 hover:border-[#007b83]/70 rounded-2xl p-4 transition-all duration-200 hover:shadow-md group flex items-center justify-between gap-3.5"
                    >
                        <div class="flex items-center gap-3.5 min-w-0">
                            <!-- Ikon Medis Vektor Tematik & Modern di Kiri -->
                            <div class="w-12 h-12 sm:w-13 sm:h-13 rounded-2xl flex items-center justify-center shrink-0 transition-all duration-300 group-hover:scale-105 border shadow-2xs"
                                 :class="item.icon_bg || 'bg-teal-50 text-[#007b83] border-teal-200/80'">
                                <div x-html="item.icon_svg" class="flex items-center justify-center"></div>
                            </div>

                            <!-- Tulisan Poliklinik di Samping Ikon -->
                            <div class="min-w-0 space-y-0.5">
                                <h2 class="text-sm sm:text-[15px] font-bold text-slate-900 group-hover:text-[#007b83] transition truncate" x-text="item.title"></h2>
                                
                                <div class="flex items-center gap-1.5 text-xs text-slate-500">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                    <span class="truncate" x-text="item.doctors_count > 0 ? (item.doctors_count + ' Dokter Spesialis Siaga') : 'Dokter Spesialis Siaga'"></span>
                                </div>

                                <div class="pt-0.5" x-show="item.tag && item.tag.toLowerCase() !== 'poliklinik spesialis'">
                                    <span class="inline-block text-[10px] font-semibold text-teal-700 bg-teal-50 px-2 py-0.5 rounded-md truncate max-w-[200px]" x-text="item.tag"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Panah Kanan Modern -->
                        <span class="w-8 h-8 rounded-xl bg-slate-50 group-hover:bg-[#007b83] text-slate-400 group-hover:text-white flex items-center justify-center shrink-0 transition-all duration-200 shadow-2xs group-hover:translate-x-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </span>
                    </a>
                </template>
            </div>

            <!-- Empty State for Polis -->
            <div x-show="filteredPolis.length === 0" x-cloak class="text-center py-12 bg-white rounded-2xl border border-slate-200">
                <p class="text-sm font-semibold text-slate-700">Poliklinik tidak ditemukan</p>
                <p class="text-xs text-slate-500 mt-1">Tidak ada poliklinik yang cocok dengan kata kunci "<span class="font-semibold" x-text="searchQuery"></span>".</p>
                <button type="button" @click="searchQuery = ''" class="mt-3 px-4 py-1.5 rounded-xl text-xs font-semibold bg-teal-50 text-[#007b83] hover:bg-teal-100 transition cursor-pointer">
                    Tampilkan Semua Poliklinik
                </button>
            </div>
        </div>

        <!-- Tampilan Khusus Rawat Inap: Card-Card Ruangan Rawat Inap (Ikon Medis Modern & Profesional) -->
        <div x-show="activeCategory === 'rawat-inap'" class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs sm:text-sm">
                <div class="text-slate-500">
                    <span class="font-bold text-slate-800" x-text="filteredRooms.length + ' Ruangan Rawat Inap Tersedia'"></span>
                    <span class="ml-1 hidden sm:inline">&mdash; Klik ruangan untuk melihat fasilitas &amp; detail kelas perawatan</span>
                </div>

                <!-- Tombol Aksi Rawat Inap: Tarif & Cek Ketersediaan Kamar -->
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a
                        href="{{ route('information.inpatient-tariff') }}"
                        class="inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 hover:text-[#007b83] border border-slate-200/90 hover:border-[#007b83]/60 text-xs font-bold transition-all duration-200 shadow-2xs shrink-0"
                    >
                        <svg class="w-4 h-4 text-[#007b83]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                        </svg>
                        <span>Lihat Tarif Rawat Inap</span>
                    </a>
                    <a
                        href="{{ route('information') }}"
                        class="inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-[#007b83] text-[#007b83] hover:text-white border border-teal-200/90 hover:border-[#007b83] text-xs font-bold transition-all duration-200 shadow-2xs group shrink-0"
                    >
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <svg class="w-4 h-4 text-[#007b83] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        <span>Cek Ketersediaan Kamar (Bed)</span>
                        <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-4">
                <template x-for="item in filteredRooms" :key="item.id">
                    <a
                        :href="item.url"
                        class="bg-white border border-slate-200/80 hover:border-[#007b83]/70 rounded-2xl p-4 transition-all duration-200 hover:shadow-md group flex items-center justify-between gap-3.5"
                    >
                        <div class="flex items-center gap-3.5 min-w-0">
                            <!-- Ikon Medis Vektor Tematik Kamar di Kiri -->
                            <div class="w-12 h-12 sm:w-13 sm:h-13 rounded-2xl flex items-center justify-center shrink-0 transition-all duration-300 group-hover:scale-105 border shadow-2xs"
                                 :class="item.icon_bg || 'bg-blue-50 text-blue-600 border-blue-200/80'">
                                <div x-html="item.icon_svg" class="flex items-center justify-center"></div>
                            </div>

                            <!-- Tulisan di Samping Ikon Kamar -->
                            <div class="min-w-0 space-y-0.5">
                                <h2 class="text-sm sm:text-[15px] font-bold text-slate-900 group-hover:text-[#007b83] transition truncate" x-text="item.title"></h2>
                                <p class="text-xs text-slate-500 font-medium" x-text="item.tag || 'Kelas Perawatan'"></p>
                                <div class="flex flex-wrap gap-1 pt-0.5" x-show="item.facilities && item.facilities.length > 0">
                                    <template x-for="(fac, fIdx) in item.facilities.slice(0, 2)" :key="fIdx">
                                        <span class="inline-block text-[9.5px] font-semibold text-teal-800 bg-teal-50/80 px-1.5 py-0.5 rounded truncate max-w-[130px]" x-text="typeof fac === 'object' && fac ? fac.title : (typeof fac === 'string' && fac.includes(':') ? fac.split(':')[0] : fac)"></span>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Panah Kanan Modern -->
                        <span class="w-8 h-8 rounded-xl bg-slate-50 group-hover:bg-[#007b83] text-slate-400 group-hover:text-white flex items-center justify-center shrink-0 transition-all duration-200 shadow-2xs group-hover:translate-x-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </span>
                    </a>
                </template>
            </div>

            <!-- Empty State for Rooms -->
            <div x-show="filteredRooms.length === 0" x-cloak class="text-center py-12 bg-white rounded-2xl border border-slate-200">
                <p class="text-sm font-semibold text-slate-700">Ruangan rawat inap tidak ditemukan</p>
                <p class="text-xs text-slate-500 mt-1">Tidak ada ruangan yang cocok dengan kata kunci "<span class="font-semibold" x-text="searchQuery"></span>".</p>
                <button type="button" @click="searchQuery = ''" class="mt-3 px-4 py-1.5 rounded-xl text-xs font-semibold bg-teal-50 text-[#007b83] hover:bg-teal-100 transition cursor-pointer">
                    Tampilkan Semua Ruangan
                </button>
            </div>
        </div>

        <!-- Services Grid (Card untuk Semua Layanan, Layanan Unggulan, Penunjang Medis, dan Penunjang Non Medis) -->
        <div x-show="activeCategory === 'semua' || activeCategory === 'unggulan' || activeCategory === 'penunjang' || activeCategory === 'penunjang-non-medis'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
            <template x-for="svc in filteredServices" :key="svc.id">
                <article class="bg-white rounded-2xl overflow-hidden shadow-2xs hover:shadow-lg transition-all duration-300 border border-slate-200/80 flex flex-col justify-between group">
                    <div class="relative h-40 sm:h-44 overflow-hidden bg-slate-100">
                        <img 
                            :src="svc.image_card || svc.image || 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=800&q=80'" 
                            :alt="svc.title" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            loading="lazy"
                        >
                    </div>
                    <div class="p-4 sm:p-5 flex-grow flex flex-col justify-between">
                        <div>
                            <h2 class="text-sm sm:text-base font-bold text-slate-900 group-hover:text-[#007b83] transition leading-snug">
                                <a :href="svc.url ? svc.url : ((svc.slug === 'rawat-jalan' || svc.slug === 'rawat-inap') ? ('{{ route('services') }}?kategori=' + svc.slug) : ('{{ url('/layanan') }}/' + svc.slug))" x-text="svc.title"></a>
                            </h2>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed line-clamp-2" x-text="svc.excerpt"></p>

                            <!-- Fasilitas Utama -->
                            <div class="mt-3 pt-2.5 border-t border-slate-100" x-show="Array.isArray(svc.facilities) && svc.facilities.length > 0">
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block mb-1.5">Fasilitas Utama:</span>
                                <ul class="space-y-1 text-xs text-slate-600">
                                    <template x-for="(fac, fIdx) in (svc.facilities || []).slice(0, 3)" :key="fIdx">
                                        <li class="flex items-center space-x-2">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#007b83] shrink-0"></span>
                                            <span class="truncate" x-text="typeof fac === 'object' && fac ? fac.title : (typeof fac === 'string' && fac.includes(':') ? fac.split(':')[0] : fac)"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>

                        <div class="pt-3 mt-3.5 border-t border-slate-100 flex items-center justify-end">
                            <a :href="svc.url ? svc.url : ((svc.slug === 'rawat-jalan' || svc.slug === 'rawat-inap') ? ('{{ route('services') }}?kategori=' + svc.slug) : ('{{ url('/layanan') }}/' + svc.slug))" class="text-xs font-semibold text-[#007b83] group-hover:text-[#005b64] inline-flex items-center space-x-1.5 transition">
                                <span x-text="svc.cta_text || 'Detail Layanan'"></span>
                                <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </article>
            </template>
        </div>

        <!-- Empty State -->
        <div x-show="(activeCategory === 'semua' || activeCategory === 'unggulan' || activeCategory === 'penunjang' || activeCategory === 'penunjang-non-medis') && filteredServices.length === 0" class="text-center py-16 bg-white rounded-3xl border border-slate-200 shadow-sm">
            <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-teal-50 text-[#007b83] flex items-center justify-center font-bold">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <h4 class="text-base font-bold text-slate-800">Tidak ada layanan yang cocok</h4>
            <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                <template x-if="searchQuery">
                    <span>Tidak ditemukan layanan dengan kata kunci "<strong class="text-slate-800" x-text="searchQuery"></strong>".</span>
                </template>
                <template x-if="!searchQuery">
                    <span>Belum ada layanan pada kategori ini.</span>
                </template>
            </p>
            <div class="mt-4">
                <button
                    type="button"
                    @click="resetAll()"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-teal-50 text-[#007b83] hover:bg-teal-100 transition cursor-pointer"
                >
                    <span>Tampilkan Semua Layanan</span>
                </button>
            </div>
        </div>

    </div>
</section>

</div>
</x-layouts.app>
