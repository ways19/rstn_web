<x-layouts.app title="Dokter & Jadwal Praktik Spesialis — RSUD R.A.A. Tjokronegoro"
    meta-description="Direktori dokter spesialis dan jadwal praktik lengkap di RSUD R.A.A. Tjokronegoro Purworejo. Penyakit Dalam, Anak, Obgyn, Bedah, Jantung, Mata, dan lainnya.">
    <!-- Header Banner -->
    <section class="bg-gradient-to-r from-slate-900 to-[#005b64] text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span
                    class="text-xs font-bold text-teal-300 uppercase tracking-widest bg-teal-500/20 px-3 py-1 rounded-full border border-teal-400/30">Tenaga
                    Medis Spesialis</span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mt-3 leading-tight">Dokter & Jadwal Praktik
                </h1>
                <p class="text-slate-300 text-sm sm:text-base mt-3 leading-relaxed">
                    Temukan dokter spesialis terbaik kami, periksa jadwal hari praktik, dan lakukan reservasi antrean
                    poliklinik dengan mudah.
                </p>
            </div>
        </div>
    </section>

    <!-- Interactive Doctor Directory & Schedule via Alpine.js -->
    <section class="pt-3 sm:pt-5 pb-12 sm:pb-16 bg-slate-50" x-data="{
        // Data Direktori Semua Dokter
        allDoctors: {{ Js::from($doctors) }},
    
        // Data Filter Tanggal SIMRS Realtime
        selectedDate: '{{ $date ?? '' }}',
        simrsLoading: false,
        simrsData: {{ Js::from($simrsData['data'] ?? []) }},
        simrsStatus: '{{ $simrsData['status'] ?? 'success' }}',
        simrsMessage: '{{ $simrsData['message'] ?? '' }}',
    
        // Filter Pencarian & Poliklinik
        searchQuery: '',
        selectedPoli: 'semua',
    
        // Daftar Poliklinik Sesuai Mode Aktif
        get availablePolis() {
            if (this.selectedDate && this.simrsData.length > 0) {
                return [...new Set(this.simrsData.map(d => d.poli).filter(Boolean))].sort();
            }
            return [...new Set(this.allDoctors.map(d => d.poli).filter(Boolean))].sort();
        },
    
        // Filtered Direktori Semua Dokter (Default / Tanpa Filter Tanggal)
        get filteredAllDoctors() {
            return this.allDoctors.filter(doc => {
                const matchPoli = this.selectedPoli === 'semua' || doc.poli === this.selectedPoli;
                const q = this.searchQuery.toLowerCase().trim();
                const matchSearch = !q ||
                    (doc.name && doc.name.toLowerCase().includes(q)) ||
                    (doc.poli && doc.poli.toLowerCase().includes(q)) ||
                    (doc.speciality && doc.speciality.toLowerCase().includes(q)) ||
                    (doc.schedule && doc.schedule.toLowerCase().includes(q));
                return matchPoli && matchSearch;
            });
        },
    
        // Filtered Jadwal SIMRS (Ketika Filter Tanggal Dipilih)
        get filteredSimrsSchedules() {
            return this.simrsData.filter(item => {
                const matchPoli = this.selectedPoli === 'semua' || item.poli === this.selectedPoli;
                const q = this.searchQuery.toLowerCase().trim();
                const matchSearch = !q ||
                    (item.doctor_name && item.doctor_name.toLowerCase().includes(q)) ||
                    (item.poli && item.poli.toLowerCase().includes(q)) ||
                    (item.speciality && item.speciality.toLowerCase().includes(q));
                return matchPoli && matchSearch;
            });
        },
    
        // Ganti Tanggal SIMRS via AJAX
        fetchSchedule(targetDate) {
            if (!targetDate) {
                this.clearDateFilter();
                return;
            }
            this.selectedDate = targetDate;
            this.simrsLoading = true;
    
            fetch(`{{ route('api.doctors.simrs') }}?tanggal=${targetDate}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => res.json())
                .then(res => {
                    this.simrsStatus = res.status || 'success';
                    this.simrsMessage = res.message || '';
                    this.simrsData = res.data || [];
                    this.selectedPoli = 'semua';
                })
                .catch(err => {
                    console.error(err);
                    this.simrsStatus = 'error';
                    this.simrsMessage = 'Gagal menghubungi server SIMRS.';
                    this.simrsData = [];
                })
                .finally(() => {
                    this.simrsLoading = false;
                });
        },
    
        clearDateFilter() {
            this.selectedDate = '';
            this.simrsData = [];
            this.selectedPoli = 'semua';
            if (this.$refs && this.$refs.dateInput) {
                if (this.$refs.dateInput._flatpickr) {
                    this.$refs.dateInput._flatpickr.clear(false);
                }
                this.$refs.dateInput.value = '';
            }
        },
    
        openDatePicker() {
            if (this.$refs && this.$refs.dateInput) {
                const input = this.$refs.dateInput;
                if (input._flatpickr) {
                    input._flatpickr.open();
                    return;
                }
                try {
                    if (typeof input.showPicker === 'function') {
                        input.showPicker();
                    } else {
                        input.focus();
                    }
                } catch (e) {
                    try {
                        input.focus();
                    } catch (err) {}
                }
            }
        },
    
        resetAllFilters() {
            this.selectedDate = '';
            this.searchQuery = '';
            this.selectedPoli = 'semua';
            this.simrsData = [];
            if (this.$refs && this.$refs.dateInput) {
                if (this.$refs.dateInput._flatpickr) {
                    this.$refs.dateInput._flatpickr.clear(false);
                }
                this.$refs.dateInput.value = '';
            }
        },
    
        formatDateInput(dateStr) {
            if (!dateStr) return '';
            try {
                const parts = dateStr.split('-');
                if (parts.length === 3) {
                    return `${parts[2]}/${parts[1]}/${parts[0]}`;
                }
            } catch (e) {}
            return dateStr;
        },
    
        formatDateLabel(dateStr) {
            if (!dateStr) return '';
            try {
                const parts = dateStr.split('-');
                if (parts.length === 3) {
                    const d = new Date(parts[0], parts[1] - 1, parts[2]);
                    return d.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
                }
            } catch (e) {}
            return dateStr;
        },
    
        getDayName(dateStr) {
            if (!dateStr) return '';
            try {
                const parts = dateStr.split('-');
                if (parts.length === 3) {
                    const d = new Date(parts[0], parts[1] - 1, parts[2]);
                    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                    return days[d.getDay()] || '';
                }
            } catch (e) {}
            return '';
        }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Card Toolbar: Mode Semua Dokter & Filter Tanggal -->
            <div class="bg-white p-5 sm:p-6 rounded-3xl shadow-sm border border-slate-200/90 space-y-4">

                <!-- Baris 1: Tombol Semua Dokter & Filter Tanggal -->
                <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        {{-- Tombol Semua Dokter --}}
                        <button type="button" @click="clearDateFilter()"
                            :class="!selectedDate
                                ?
                                'bg-[#007b83] text-white shadow-sm ring-2 ring-[#007b83]/30 font-bold' :
                                'bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold'"
                            class="px-4 py-2.5 rounded-2xl text-xs sm:text-sm transition flex items-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span>Semua Dokter</span>
                        </button>

                        {{-- Filter Tanggal Praktik (Format DD/MM/YYYY) --}}
                        <div role="button" tabindex="0" @click.stop="openDatePicker()"
                            @keydown.enter.prevent="openDatePicker()" @keydown.space.prevent="openDatePicker()"
                            class="relative flex items-center gap-2 border rounded-2xl px-4 py-2.5 text-xs sm:text-sm transition select-none cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#007b83]/30"
                            :class="selectedDate
                                ?
                                'bg-teal-50/80 border-teal-300 ring-2 ring-[#007b83]/20 shadow-xs' :
                                'bg-slate-50 hover:bg-slate-100/90 border-slate-200 shadow-xs'">
                            <svg class="w-4 h-4 text-teal-700 shrink-0 pointer-events-none" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>

                            {{-- Tampilan Tanggal Terformat DD/MM/YYYY --}}
                            <div class="pointer-events-none whitespace-nowrap font-semibold">
                                <template x-if="selectedDate">
                                    <span class="text-slate-800">
                                        <span class="text-[#007b83] font-bold"
                                            x-text="getDayName(selectedDate) + ','"></span>
                                        <span class="text-slate-900 font-extrabold ml-1"
                                            x-text="formatDateInput(selectedDate)"></span>
                                    </span>
                                </template>
                                <template x-if="!selectedDate">
                                    <span class="text-slate-600 group-hover:text-slate-800 font-medium">Pilih Tanggal
                                        Praktik</span>
                                </template>
                            </div>

                            {{-- Input Date Asli (Tersembunyi & pointer-events-none agar kursor teks tidak muncul, dibuka lewat Flatpickr / showPicker()) --}}
                            <input type="date" x-ref="dateInput" :value="selectedDate"
                                @change="fetchSchedule($event.target.value)" min="{{ now()->format('Y-m-d') }}"
                                data-min-date="{{ now()->format('Y-m-d') }}"
                                class="absolute inset-0 opacity-0 pointer-events-none w-full h-full -z-10"
                                tabindex="-1" aria-hidden="true">

                            {{-- Tombol Reset / Clear Tanggal --}}
                            <button type="button" x-show="selectedDate" @click.stop="clearDateFilter()"
                                class="relative z-10 text-xs text-slate-400 hover:text-rose-600 hover:bg-rose-100/80 rounded-full w-5 h-5 flex items-center justify-center font-bold ml-1 transition cursor-pointer"
                                title="Kembali ke Semua Dokter">
                                ✕
                            </button>
                        </div>
                    </div>

                    <!-- Info Mode Tampilan (Hanya saat filter tanggal aktif) -->
                    <div class="text-xs text-slate-500 font-medium" x-show="selectedDate">
                        <span>Jadwal Tanggal: <strong class="text-teal-800"
                                x-text="formatDateLabel(selectedDate)"></strong></span>
                    </div>
                </div>

                <!-- Baris 2: Pencarian Dokter, Dropdown Poliklinik & Reset -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                    <!-- Search Dokter / Poli -->
                    <div class="md:col-span-6 relative">
                        <input type="text" x-model="searchQuery" placeholder="Cari nama dokter atau poliklinik..."
                            class="w-full px-4 py-2.5 pl-11 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600 text-xs sm:text-sm bg-white">
                        <svg class="w-4 h-4 text-slate-400 absolute left-4 top-3" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>

                    <!-- Dropdown Poliklinik -->
                    <div class="md:col-span-4">
                        <select x-model="selectedPoli"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-teal-600 text-slate-700 bg-white">
                            <option value="semua">Semua Poliklinik</option>
                            <template x-for="poli in availablePolis" :key="poli">
                                <option :value="poli" x-text="poli"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Reset Filter -->
                    <div class="md:col-span-2">
                        <button type="button" @click="resetAllFilters()"
                            class="w-full py-2.5 px-3 rounded-xl text-xs sm:text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                            Reset Filter
                        </button>
                    </div>
                </div>
            </div>

            {{-- SPINNER SAAT LOADING JADWAL TANGGAL --}}
            <div x-show="simrsLoading" class="text-center py-16 bg-white rounded-3xl border border-slate-200 shadow-sm">
                <div
                    class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-solid border-[#007b83] border-r-transparent align-[-0.125em]">
                </div>
            </div>

            {{-- ========================================================================= --}}
            {{-- MODE 1: SEMUA DOKTER (DEFAULT / JIKA TIDAK MENGGUNAKAN FILTER TANGGAL)    --}}
            {{-- ========================================================================= --}}
            <div x-show="!simrsLoading && !selectedDate">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                    <template x-for="doc in filteredAllDoctors" :key="doc.id">
                        <div
                            class="bg-white rounded-2xl overflow-hidden shadow-2xs hover:shadow-lg transition-all duration-300 border border-slate-200/80 flex flex-col justify-between group">
                            <div class="p-4 sm:p-5 pb-2">
                                <div class="flex items-start gap-3 sm:gap-3.5">
                                    <img :src="doc.photo" :alt="doc.name"
                                        class="w-16 h-20 sm:w-18 sm:h-22 rounded-xl object-cover object-top shrink-0 bg-slate-100 shadow-2xs border border-slate-100"
                                        loading="lazy"
                                        x-on:error="$el.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(doc.name) + '&background=f0fdfa&color=007b83&size=200&bold=true&font-size=0.38'">
                                    <div class="min-w-0 flex-1">
                                        <span
                                            class="text-[11px] font-bold text-teal-800 bg-teal-50 px-2 py-0.5 rounded-md inline-block mb-1 border border-teal-200/60 truncate max-w-full"
                                            x-text="doc.poli"></span>
                                        <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug group-hover:text-[#007b83] transition"
                                            x-text="doc.name"></h3>
                                        <p class="text-xs text-slate-500 mt-0.5 line-clamp-1" x-text="doc.speciality"
                                            x-show="doc.speciality"></p>
                                        <span x-show="doc.sub_speciality" class="text-[11px] text-slate-400 block"
                                            x-text="doc.sub_speciality"></span>
                                    </div>
                                </div>

                                <!-- Jadwal Praktik Box (Compact & Rapet) -->
                                <div class="mt-2.5 p-2.5 bg-slate-50/80 rounded-xl border border-slate-100">
                                    <div
                                        class="flex items-center gap-1.5 text-slate-500 text-[10px] sm:text-[11px] font-semibold mb-1.5 pb-1 border-b border-slate-200/50">
                                        <svg class="w-3.5 h-3.5 text-[#007b83] shrink-0" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Jadwal Pelayanan:</span>
                                    </div>
                                    <div class="space-y-1">
                                        <template x-for="(item, idx) in (doc.schedule_items || [])"
                                            :key="idx">
                                            <div
                                                class="flex items-center justify-between text-xs gap-2 px-2 py-1 bg-white rounded-lg border border-slate-200/70 shadow-2xs">
                                                <div class="flex items-center gap-1.5 min-w-0">
                                                    <span class="w-1.5 h-1.5 rounded-full shrink-0"
                                                        :class="item.time && item.time.toLowerCase().includes('libur') ?
                                                            'bg-rose-400' : 'bg-[#007b83]'"></span>
                                                    <span
                                                        class="font-semibold text-slate-700 truncate text-[11px] sm:text-xs"
                                                        x-text="item.days"></span>
                                                </div>
                                                <span class="font-bold shrink-0 text-right text-[11px] sm:text-xs"
                                                    :class="item.time && item.time.toLowerCase().includes('libur') ?
                                                        'text-rose-600' : 'text-slate-900'"
                                                    x-text="item.time" x-show="item.time"></span>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Aksi Semua Dokter: Tombol Lihat Profil -->
                            <div
                                class="px-4 sm:px-5 pb-4 pt-2.5 border-t border-slate-100 flex items-center justify-end mt-auto">
                                <a :href="'{{ url('/dokter') }}/' + (doc.slug || doc.id)"
                                    class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-bold text-white bg-[#007b83] hover:bg-[#005b64] active:scale-[0.98] rounded-xl shadow-xs transition">
                                    <span>Lihat Profil Dokter</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Empty State Semua Dokter -->
                <div x-show="filteredAllDoctors.length === 0"
                    class="text-center py-16 bg-white rounded-3xl border border-slate-200 shadow-sm">
                    <div
                        class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h4 class="text-base font-bold text-slate-800">Tidak ada dokter yang cocok</h4>
                    <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">Silakan sesuaikan kata kunci pencarian atau
                        pilih poliklinik lainnya.</p>
                    <div class="mt-4">
                        <button type="button" @click="resetAllFilters()"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-teal-50 text-[#007b83] hover:bg-teal-100 transition">
                            <span>Tampilkan Semua Dokter</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ========================================================================= --}}
            {{-- MODE 2: FILTER TANGGAL (JADWAL PRAKTIK & KUOTA SIMRS)                     --}}
            {{-- ========================================================================= --}}
            <div x-show="!simrsLoading && selectedDate">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                    <template x-for="item in filteredSimrsSchedules" :key="item.id_jadwal || item.raw_name">
                        <div
                            class="bg-white rounded-2xl overflow-hidden shadow-2xs hover:shadow-lg transition-all duration-300 border border-slate-200/80 flex flex-col justify-between group">
                            <div class="p-4 sm:p-5 pb-2">
                                <div class="flex items-start gap-3 sm:gap-3.5">
                                    <img :src="item.photo" :alt="item.doctor_name"
                                        class="w-16 h-20 sm:w-18 sm:h-22 rounded-xl object-cover object-top shrink-0 bg-slate-100 shadow-2xs border border-slate-100"
                                        loading="lazy"
                                        x-on:error="$el.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(item.doctor_name) + '&background=f0fdfa&color=007b83&size=200&bold=true&font-size=0.38'">
                                    <div class="min-w-0 flex-1">
                                        <span
                                            class="text-[11px] font-bold text-teal-800 bg-teal-50 px-2 py-0.5 rounded-md inline-block mb-1 border border-teal-200/60 truncate max-w-full"
                                            x-text="item.poli"></span>
                                        <h3 class="text-sm sm:text-base font-bold text-slate-900 leading-snug group-hover:text-[#007b83] transition"
                                            x-text="item.doctor_name"></h3>
                                        <p class="text-xs text-slate-500 mt-0.5 line-clamp-1" x-text="item.speciality"
                                            x-show="item.speciality"></p>
                                    </div>
                                </div>

                                <!-- Jam Pelayanan Box -->
                                <div
                                    class="mt-2.5 p-2.5 bg-slate-50/80 rounded-xl border border-slate-100 flex items-center justify-between">
                                    <div class="flex items-center gap-1.5 text-slate-600 text-xs">
                                        <svg class="w-3.5 h-3.5 text-[#007b83]" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span class="font-medium text-[11px] sm:text-xs">Jam Pelayanan:</span>
                                    </div>
                                    <span class="text-xs sm:text-sm font-bold text-slate-800"
                                        x-text="item.jam_pelayanan + ' WIB'"></span>
                                </div>
                            </div>

                            <!-- Footer Aksi Filter Tanggal: Lihat Profil di KIRI, Daftar Poli MUNCUL di KANAN -->
                            <div
                                class="px-4 sm:px-5 pb-4 pt-2.5 border-t border-slate-100 flex items-center justify-between mt-auto">
                                <template x-if="item.local_id">
                                    <a :href="'{{ url('/dokter') }}/' + (item.slug || item.local_id)"
                                        class="text-xs font-semibold text-[#007b83] hover:underline inline-flex items-center gap-1">
                                        <span>Lihat Profil</span>
                                        <span>&rarr;</span>
                                    </a>
                                </template>
                                <template x-if="!item.local_id">
                                    <span class="text-[11px] text-slate-400">Jadwal Live</span>
                                </template>
                                <a href="https://sapa.rstjokronegoro.id/jadwal-dokter" target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-white bg-[#007b83] hover:bg-[#005b64] rounded-lg shadow-2xs transition">
                                    <span>Daftar</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Empty / Error State Filter Tanggal -->
                <div x-show="filteredSimrsSchedules.length === 0"
                    class="text-center py-16 bg-white rounded-3xl border border-slate-200 shadow-sm">
                    <div
                        class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h4 class="text-base font-bold text-slate-800"
                        x-text="simrsStatus === 'error' ? 'Gagal Memuat Jadwal SIMRS' : 'Tidak ada jadwal praktik pada tanggal ini'">
                    </h4>
                    <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto"
                        x-text="simrsStatus === 'error' && simrsMessage ? simrsMessage : 'Silakan pilih tanggal praktik lain atau tampilkan semua dokter.'">
                    </p>
                    <div class="mt-4 flex items-center justify-center gap-2">
                        <button type="button" @click.stop="openDatePicker()"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-[#007b83] text-white hover:bg-[#005b64] transition cursor-pointer">
                            <span>Pilih Tanggal Lain</span>
                        </button>
                        <button type="button" @click="clearDateFilter()"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-teal-50 text-[#007b83] hover:bg-teal-100 transition cursor-pointer">
                            <span>Tampilkan Semua Dokter</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </section>
</x-layouts.app>
