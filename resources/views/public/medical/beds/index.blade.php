<x-layouts.app title="Informasi Publik & Ketersediaan Tempat Tidur — RSUD R.A.A. Tjokronegoro"
    meta-description="Ketersediaan tempat tidur rawat inap terkini, tata tertib jam besuk, hak & kewajiban pasien, dan FAQ di RSUD R.A.A. Tjokronegoro Purworejo.">
    <!-- Header Banner -->
    <section class="bg-gradient-to-r from-slate-900 to-[#005b64] text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span
                    class="text-xs font-bold text-teal-300 uppercase tracking-widest bg-teal-500/20 px-3 py-1 rounded-full border border-teal-400/30">Transparansi
                    Layanan</span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mt-3 leading-tight">Informasi Publik &
                    Ketersediaan Kamar</h1>
                <p class="text-slate-300 text-sm sm:text-base mt-3 leading-relaxed">
                    Pantau ketersediaan bed rawat inap secara real-time, panduan tata tertib pengunjung, dan informasi
                    hak pasien.
                </p>
            </div>
        </div>
        </div>

        <script>
            function handleGoBack() {
                if (window.history.length > 1 && document.referrer && new URL(document.referrer, window.location.origin)
                    .origin === window.location.origin && document.referrer !== window.location.href) {
                    window.history.back();
                } else if (document.referrer && new URL(document.referrer, window.location.origin).origin === window.location
                    .origin && document.referrer !== window.location.href) {
                    window.location.href = document.referrer;
                } else {
                    window.location.href = "{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}";
                }
            }
        </script>

        <!-- Bed Monitoring Section -->
        <section id="bed" class="pt-4 pb-12 sm:pt-6 sm:pb-16 bg-white scroll-mt-20" x-data="{
            searchQuery: '',
            selectedClass: 'all',
            items: {{ Js::from($beds) }},
        
            get filteredBeds() {
                let list = this.items;
                if (this.selectedClass !== 'all') {
                    if (this.selectedClass === 'ICU/HCU') {
                        list = list.filter(b => b.kelas === 'ICU' || b.kelas === 'HCU');
                    } else {
                        list = list.filter(b => b.kelas === this.selectedClass);
                    }
                }
                if (this.searchQuery.trim() !== '') {
                    const q = this.searchQuery.toLowerCase().trim();
                    list = list.filter(b =>
                        (b.ruangan && b.ruangan.toLowerCase().includes(q)) ||
                        (b.kelas && b.kelas.toLowerCase().includes(q))
                    );
                }
                return list;
            }
        }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
                <!-- Header -->
                <div
                    class="border-b border-slate-100 pb-4 sm:pb-5 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-2">
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Ketersediaan Tempat Tidur (Bed Monitoring)
                        </h2>
                        <p class="text-slate-500 text-xs sm:text-sm max-w-2xl leading-relaxed">
                            Informasi ketersediaan bed rawat inap terhubung langsung secara real-time dengan sistem
                            SIMRS rumah sakit untuk kemudahan pasien &amp; keluarga.
                        </p>
                    </div>
                    <a href="{{ route('information.inpatient-tariff') }}"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-teal-50 hover:bg-[#007b83] text-[#007b83] hover:text-white border border-teal-200/90 hover:border-[#007b83] text-xs font-bold transition shadow-2xs shrink-0 self-start sm:self-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                        </svg>
                        <span>Lihat Tarif Kamar Rawat Inap</span>
                    </a>
                </div>

                <!-- 4 KPI Summary Cards -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                    <!-- Total Kapasitas -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/90 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-400 mb-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total
                                Kapasitas</span>
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>
                        <div class="flex items-baseline gap-1.5">
                            <span
                                class="text-2xl sm:text-3xl font-black text-slate-900">{{ $summary['total_kapasitas'] ?? 0 }}</span>
                            <span class="text-xs font-semibold text-slate-400">Tempat Tidur</span>
                        </div>
                        <span class="text-[11px] text-slate-400 mt-1 block">Dari
                            {{ $summary['total_ruangan'] ?? count($beds) }} unit ruangan</span>
                    </div>

                    <!-- Tempat Tidur Kosong (Tersedia) -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-teal-50/70 border border-teal-200/90 shadow-2xs">
                        <div class="flex items-center justify-between text-[#007b83] mb-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-teal-800">Bed Tersedia
                                (Kosong)</span>
                            <svg class="w-5 h-5 text-[#007b83]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex items-baseline gap-1.5">
                            <span
                                class="text-2xl sm:text-3xl font-black text-[#007b83]">{{ $summary['total_kosong'] ?? 0 }}</span>
                            <span class="text-xs font-semibold text-teal-700">Bed Siap Pakai</span>
                        </div>
                        <span class="text-[11px] text-teal-700 mt-1 block">Dapat langsung dipesan/dihuni</span>
                    </div>

                    <!-- Tempat Tidur Terisi -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/90 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-400 mb-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Bed Terisi</span>
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div class="flex items-baseline gap-1.5">
                            <span
                                class="text-2xl sm:text-3xl font-black text-slate-800">{{ $summary['total_isi'] ?? 0 }}</span>
                            <span class="text-xs font-semibold text-slate-400">Pasien Rawat Inap</span>
                        </div>
                        <span class="text-[11px] text-slate-400 mt-1 block">Dipesan:
                            {{ $summary['total_dipesan'] ?? 0 }} bed</span>
                    </div>

                    <!-- Okupansi (BOR) -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/90 shadow-2xs">
                        <div class="flex items-center justify-between text-slate-400 mb-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Tingkat Okupansi
                                (BOR)</span>
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div class="flex items-baseline gap-1.5">
                            <span
                                class="text-2xl sm:text-3xl font-black text-slate-900">{{ $summary['tingkat_okupansi'] ?? 0 }}%</span>
                            <span class="text-xs font-semibold text-slate-400">Bed Occupancy Rate</span>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-1.5 mt-2 overflow-hidden">
                            <div class="bg-[#007b83] h-1.5 rounded-full"
                                style="width: {{ $summary['tingkat_okupansi'] ?? 0 }}%;"></div>
                        </div>
                    </div>
                </div>

                <!-- Filter Kelas & Search Bar Interaktif -->
                <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3 pt-2">
                    <!-- Filter Tabs Kelas -->
                    <div
                        class="flex items-center gap-1.5 overflow-x-auto pb-1.5 md:pb-0 scrollbar-none text-xs font-semibold">
                        <button type="button" @click="selectedClass = 'all'"
                            :class="selectedClass === 'all' ? 'bg-[#007b83] text-white shadow-xs font-bold' :
                                'bg-slate-100 hover:bg-slate-200/80 text-slate-600'"
                            class="px-3 py-1.5 rounded-xl transition cursor-pointer whitespace-nowrap">
                            Semua Kelas
                        </button>
                        <button type="button" @click="selectedClass = 'VVIP'"
                            :class="selectedClass === 'VVIP' ? 'bg-[#007b83] text-white shadow-xs font-bold' :
                                'bg-slate-100 hover:bg-slate-200/80 text-slate-600'"
                            class="px-3 py-1.5 rounded-xl transition cursor-pointer whitespace-nowrap">
                            VVIP
                        </button>
                        <button type="button" @click="selectedClass = 'VIP'"
                            :class="selectedClass === 'VIP' ? 'bg-[#007b83] text-white shadow-xs font-bold' :
                                'bg-slate-100 hover:bg-slate-200/80 text-slate-600'"
                            class="px-3 py-1.5 rounded-xl transition cursor-pointer whitespace-nowrap">
                            VIP
                        </button>
                        <button type="button" @click="selectedClass = 'Kelas I'"
                            :class="selectedClass === 'Kelas I' ? 'bg-[#007b83] text-white shadow-xs font-bold' :
                                'bg-slate-100 hover:bg-slate-200/80 text-slate-600'"
                            class="px-3 py-1.5 rounded-xl transition cursor-pointer whitespace-nowrap">
                            Kelas I
                        </button>
                        <button type="button" @click="selectedClass = 'Kelas II'"
                            :class="selectedClass === 'Kelas II' ? 'bg-[#007b83] text-white shadow-xs font-bold' :
                                'bg-slate-100 hover:bg-slate-200/80 text-slate-600'"
                            class="px-3 py-1.5 rounded-xl transition cursor-pointer whitespace-nowrap">
                            Kelas II
                        </button>
                        <button type="button" @click="selectedClass = 'Kelas III'"
                            :class="selectedClass === 'Kelas III' ? 'bg-[#007b83] text-white shadow-xs font-bold' :
                                'bg-slate-100 hover:bg-slate-200/80 text-slate-600'"
                            class="px-3 py-1.5 rounded-xl transition cursor-pointer whitespace-nowrap">
                            Kelas III
                        </button>
                        <button type="button" @click="selectedClass = 'ICU/HCU'"
                            :class="selectedClass === 'ICU/HCU' ? 'bg-[#007b83] text-white shadow-xs font-bold' :
                                'bg-slate-100 hover:bg-slate-200/80 text-slate-600'"
                            class="px-3 py-1.5 rounded-xl transition cursor-pointer whitespace-nowrap">
                            ICU &amp; HCU
                        </button>
                        <button type="button" @click="selectedClass = 'Isolasi'"
                            :class="selectedClass === 'Isolasi' ? 'bg-[#007b83] text-white shadow-xs font-bold' :
                                'bg-slate-100 hover:bg-slate-200/80 text-slate-600'"
                            class="px-3 py-1.5 rounded-xl transition cursor-pointer whitespace-nowrap">
                            Isolasi
                        </button>
                    </div>

                    <!-- Search Bar Input -->
                    <div class="relative w-full md:w-72 shrink-0">
                        <input type="text" x-model="searchQuery" placeholder="Cari nama ruangan..."
                            class="w-full pl-9 pr-3.5 py-1.5 bg-slate-50 hover:bg-white focus:bg-white rounded-xl border border-slate-200 text-xs focus:ring-1 focus:ring-[#007b83] focus:outline-none transition">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2 pointer-events-none" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <button x-show="searchQuery" @click="searchQuery = ''" type="button"
                            class="absolute right-2.5 top-2 text-slate-400 hover:text-slate-600 text-xs font-bold">&times;</button>
                    </div>
                </div>

                <!-- Info Jumlah Tampil -->
                <div class="flex items-center justify-between text-xs text-slate-500 pt-1">
                    <span>
                        Menampilkan <strong class="text-slate-800" x-text="filteredBeds.length"></strong> dari
                        {{ count($beds) }} data ruangan &amp; kelas
                    </span>
                    <span class="text-[11px] text-slate-400 hidden sm:inline">
                        Sumber Data: Terkoneksi API SIMRS GOS2 RSUD
                    </span>
                </div>

                <!-- Grid Kartu Tempat Tidur (Modern & Responsif) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5">
                    <template x-for="bed in filteredBeds" :key="bed.id">
                        <div
                            class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-teal-300 transition-all duration-200 p-4 sm:p-5 flex flex-col justify-between group">
                            <div>
                                <!-- Header Kartu: Nama Ruangan & Badge Kelas -->
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <h3 class="text-sm sm:text-base font-bold text-slate-900 group-hover:text-[#007b83] transition-colors truncate"
                                            x-text="bed.ruangan"></h3>
                                        <span class="text-[11px] text-slate-400 font-medium block">Ruang
                                            Perawatan</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-md text-[10.5px] font-bold border shrink-0"
                                        :class="{
                                            'bg-amber-50 text-amber-800 border-amber-200': bed.kelas === 'VVIP' ||
                                                bed.kelas === 'VIP',
                                            'bg-teal-50 text-teal-800 border-teal-200': bed.kelas === 'Kelas I' || bed
                                                .kelas === 'Kelas II' || bed.kelas === 'Kelas III',
                                            'bg-purple-50 text-purple-800 border-purple-200': bed
                                                .kelas === 'ICU' || bed.kelas === 'HCU',
                                            'bg-rose-50 text-rose-800 border-rose-200': bed.kelas === 'Isolasi',
                                            'bg-slate-100 text-slate-700 border-slate-200': !['VVIP', 'VIP', 'Kelas I',
                                                'Kelas II', 'Kelas III', 'ICU', 'HCU', 'Isolasi'
                                            ].includes(bed.kelas)
                                        }"
                                        x-text="bed.kelas"></span>
                                </div>

                                <!-- Bagian Angka Ketersediaan -->
                                <div
                                    class="my-4 p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                                    <div>
                                        <span
                                            class="text-[10.5px] font-bold uppercase tracking-wider text-slate-500 block">Kosong
                                            (Tersedia)</span>
                                        <div class="flex items-baseline gap-1 mt-0.5">
                                            <span class="text-3xl font-black tracking-tight"
                                                :class="bed.kosong > 0 ? 'text-[#007b83]' : 'text-rose-600'"
                                                x-text="bed.kosong"></span>
                                            <span class="text-xs font-semibold text-slate-400">Bed</span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10.5px] font-bold border"
                                            :class="bed.kosong > 0 ? 'bg-emerald-50 text-emerald-700 border-emerald-200' :
                                                'bg-rose-50 text-rose-700 border-rose-200'">
                                            <span class="w-1.5 h-1.5 rounded-full"
                                                :class="bed.kosong > 0 ? 'bg-emerald-500' : 'bg-rose-500'"></span>
                                            <span x-text="bed.kosong > 0 ? 'Tersedia' : 'Penuh'"></span>
                                        </span>
                                        <span class="text-[11px] text-slate-400 block mt-1">
                                            Kapasitas: <strong class="text-slate-700 font-bold"
                                                x-text="bed.total"></strong>
                                        </span>
                                    </div>
                                </div>

                                <!-- Progress Bar Okupansi -->
                                <div class="space-y-1">
                                    <div class="flex justify-between text-[10.5px] text-slate-500 font-medium">
                                        <span>Terisi: <strong class="text-slate-700" x-text="bed.isi"></strong>
                                            Bed</span>
                                        <span x-text="bed.occupancy_percent + '% Terisi'"></span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="h-1.5 rounded-full transition-all duration-500"
                                            :class="bed.kosong > 0 ? 'bg-[#007b83]' : 'bg-rose-500'"
                                            :style="'width: ' + bed.occupancy_percent + '%;'"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Kartu -->
                            <div
                                class="pt-3 mt-3 border-t border-slate-100 flex items-center justify-between text-[10.5px] text-slate-400">
                                <span>Dipesan: <strong class="text-slate-600" x-text="bed.dipesan"></strong></span>
                                <span class="text-teal-700 font-semibold" x-show="bed.kosong > 0">Bisa Dihuni
                                    &rarr;</span>
                                <span class="text-rose-500 font-semibold" x-show="bed.kosong === 0">Kamar Penuh</span>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Empty State Jika Pencarian Kosong -->
                <div x-show="filteredBeds.length === 0"
                    class="text-center py-12 bg-slate-50 rounded-2xl border border-slate-200 p-6 space-y-2">
                    <svg class="w-10 h-10 text-slate-300 mx-auto" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-sm font-bold text-slate-700">Ruangan atau Kelas Tidak Ditemukan</p>
                    <p class="text-xs text-slate-500">Silakan sesuaikan filter kelas atau kata kunci pencarian Anda.
                    </p>
                    <button type="button" @click="searchQuery = ''; selectedClass = 'all'"
                        class="mt-2 text-xs font-bold text-[#007b83] hover:underline cursor-pointer">
                        Reset Semua Filter
                    </button>
                </div>
            </div>
        </section>
</x-layouts.app>
