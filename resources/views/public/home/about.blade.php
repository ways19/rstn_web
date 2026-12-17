<x-layouts.app title="Tentang Kami — Profil RSUD R.A.A. Tjokronegoro Purworejo" meta-description="Profil resmi, visi misi, sejarah, jajaran direksi, tata nilai budaya SIAP, dan komitmen mutu pelayanan kesehatan RSUD R.A.A. Tjokronegoro Purworejo.">

    {{-- 1. BREADCRUMB DINAMIS (BERSIH & ELEGAN) --}}
    <div class="bg-white/80 dark:bg-slate-900/80 border-b border-slate-200/60 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Beranda</a>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-semibold text-[#007b83] dark:text-teal-400">Tentang Rumah Sakit</span>
            </nav>
        </div>
    </div>

    {{-- 2. HERO SECTION PROFIL (CLEAN, MODERN & BEBAS SUMPEK) --}}
    <section class="relative bg-gradient-to-b from-teal-50/60 via-white to-slate-50/60 dark:from-slate-900 dark:via-slate-900/90 dark:to-slate-900 pt-6 sm:pt-8 pb-8 sm:pb-10 border-b border-slate-200/70 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                
                <!-- Sisi Kiri: Identitas Resmi, Judul Halaman, Motto & Komitmen RSUD -->
                <div class="lg:col-span-7 space-y-4">
                    @if(!empty($profile['hero_badge']))
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-teal-50 dark:bg-teal-900/40 text-[#007b83] dark:text-teal-300 text-xs font-bold border border-teal-200/80 dark:border-teal-800 shadow-2xs">
                                <span>⭐</span>
                                <span>{{ $profile['hero_badge'] }}</span>
                            </span>
                        </div>
                    @endif

                    <!-- Judul Halaman Utama & Subjudul Motto -->
                    <div class="space-y-1.5">
                        <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-black text-slate-900 dark:text-white leading-[1.15] tracking-tight">
                            {{ $profile['page_title'] ?? 'Tentang RSUD R.A.A. Tjokronegoro' }}
                        </h1>
                        <p class="text-lg sm:text-xl font-bold text-[#007b83] dark:text-teal-400 leading-snug">
                            {{ $profile['hero_title'] }}
                        </p>
                    </div>

                    <p class="text-slate-600 dark:text-slate-300 text-sm sm:text-base leading-relaxed max-w-2xl">
                        {{ $profile['hero_description'] }}
                    </p>

                    <!-- Quick Action Links -->
                    <div class="pt-2 flex flex-wrap items-center gap-3 text-xs font-bold">
                        <a href="{{ route('services') }}" 
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#00656c] text-white shadow-xs hover:shadow transition">
                            <span>Lihat Layanan Medis</span>
                            <span class="text-xs">&rarr;</span>
                        </a>
                        <a href="#visi-misi" 
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:text-[#007b83] hover:border-teal-300 transition shadow-2xs">
                            <span>Visi, Misi, Tugas &amp; Fungsi</span>
                            <span class="text-xs">&darr;</span>
                        </a>
                        <a href="#lokasi-kontak" 
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:text-[#007b83] hover:border-teal-300 transition shadow-2xs">
                            <svg class="w-3.5 h-3.5 text-[#007b83] dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Lokasi &amp; Kontak</span>
                            <span class="text-xs">&darr;</span>
                        </a>
                    </div>
                </div>

                <!-- Sisi Kanan: 4 Quick Fact Chips Dinamis -->
                <div class="lg:col-span-5 grid grid-cols-2 gap-3 sm:gap-4">
                    <div class="p-4 sm:p-5 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/90 dark:border-slate-700 shadow-sm hover:border-teal-300 hover:shadow-md transition group">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-2xl sm:text-3xl font-black text-[#007b83] dark:text-teal-400 group-hover:scale-105 transition-transform">{{ $totalBeds }}+</span>
                            <span class="text-teal-600 dark:text-teal-400 text-xl">🛏️</span>
                        </div>
                        <span class="text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-200 block">{{ $profile['stat_beds_label'] }}</span>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400 block mt-0.5">{{ $profile['stat_beds_sub'] }}</span>
                    </div>

                    <div class="p-4 sm:p-5 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/90 dark:border-slate-700 shadow-sm hover:border-teal-300 hover:shadow-md transition group">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-2xl sm:text-3xl font-black text-[#007b83] dark:text-teal-400 group-hover:scale-105 transition-transform">{{ $doctorCount }}+</span>
                            <span class="text-teal-600 dark:text-teal-400 text-xl">🩺</span>
                        </div>
                        <span class="text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-200 block">{{ $profile['stat_doctors_label'] }}</span>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400 block mt-0.5">{{ $profile['stat_doctors_sub'] }}</span>
                    </div>

                    <div class="p-4 sm:p-5 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/90 dark:border-slate-700 shadow-sm hover:border-teal-300 hover:shadow-md transition group">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-2xl sm:text-3xl font-black text-[#007b83] dark:text-teal-400 group-hover:scale-105 transition-transform">16 Poli</span>
                            <span class="text-teal-600 dark:text-teal-400 text-xl">🏥</span>
                        </div>
                        <span class="text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-200 block">{{ $profile['stat_polis_label'] }}</span>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400 block mt-0.5">{{ $profile['stat_polis_sub'] }}</span>
                    </div>

                    <div class="p-4 sm:p-5 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200/90 dark:border-slate-700 shadow-sm hover:border-rose-300 hover:shadow-md transition group">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-2xl sm:text-3xl font-black text-rose-600 dark:text-rose-400 group-hover:scale-105 transition-transform">24/7</span>
                            <span class="text-rose-600 dark:text-rose-400 text-xl">🚑</span>
                        </div>
                        <span class="text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-200 block">{{ $profile['stat_emergency_label'] }}</span>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400 block mt-0.5">{{ $profile['stat_emergency_sub'] }}</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 3. SAMBUTAN DIREKTUR RUMAH SAKIT --}}
    <section class="py-8 sm:py-12 bg-white dark:bg-slate-900 border-b border-slate-100 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-center">
                
                <!-- Foto & Identitas Resmi Direktur -->
                <div class="lg:col-span-5 flex flex-col items-center text-center">
                    <div class="relative w-64 sm:w-72 lg:w-80 aspect-4/5 rounded-3xl overflow-hidden shadow-2xl border-4 border-white dark:border-slate-800 bg-slate-100 dark:bg-slate-800 group">
                        <img 
                            src="{{ $direktur['welcome_photo'] ?? $direktur['photo'] }}" 
                            alt="{{ $direktur['name'] }}" 
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent pointer-events-none"></div>
                        <div class="absolute bottom-4 inset-x-4 text-center pointer-events-none">
                            <span class="inline-block px-3 py-1 rounded-full bg-teal-600 text-white text-[10px] font-black uppercase tracking-wider shadow-xs mb-1">
                                {{ $direktur['division'] ?? 'Pimpinan Rumah Sakit' }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-5 space-y-1">
                        <h3 class="text-lg sm:text-xl font-black text-slate-900 dark:text-white leading-snug">
                            {{ $direktur['name'] }}
                        </h3>
                        <p class="text-xs sm:text-sm font-bold text-[#007b83] dark:text-teal-400">
                            {{ $direktur['role'] }}
                        </p>
                        @if(!empty($direktur['nip']) && $direktur['nip'] !== '-')
                            <p class="text-[11px] font-mono text-slate-500 dark:text-slate-400">
                                NIP. {{ $direktur['nip'] }}
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Teks Sambutan & Komitmen Direktur -->
                <div class="lg:col-span-7 space-y-5">
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white leading-snug">
                        {{ $profile['director_welcome_title'] }}
                    </h2>

                    <div class="prose prose-sm text-slate-600 dark:text-slate-300 space-y-3.5 leading-relaxed text-sm">
                        <p>
                            {{ $profile['director_welcome_p1'] }}
                        </p>
                        <p>
                            {{ $profile['director_welcome_p2'] }}
                        </p>
                    </div>

                </div>

            </div>
        </div>
    </section>

    {{-- 4. SEJARAH SINGKAT & KILAS RSUD --}}
    <section class="py-8 sm:py-12 bg-slate-50 dark:bg-slate-950 border-b border-slate-100 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-center">
                
                <div class="lg:col-span-6 space-y-4">
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white leading-snug">
                        {{ $profile['history_title'] }}
                    </h2>
                    
                    <div class="prose prose-sm text-slate-600 dark:text-slate-300 space-y-3 leading-relaxed text-sm">
                        {!! nl2br(e($profile['history_text'])) !!}
                    </div>

                    <!-- Milestone Chips -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3">
                        <div class="p-3.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 shadow-2xs">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Diresmikan</span>
                            <span class="text-xs sm:text-sm font-black text-slate-900 dark:text-white block mt-0.5">{{ $profile['inauguration_date'] }}</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 shadow-2xs">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Operasional Penuh</span>
                            <span class="text-xs sm:text-sm font-black text-[#007b83] dark:text-teal-300 block mt-0.5">{{ $profile['operational_date'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="rounded-3xl overflow-hidden shadow-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
                        <img 
                            src="{{ !empty($profile['hospital_photo']) ? $profile['hospital_photo'] : asset('images/rsud-building.png') }}" 
                            alt="Gedung RSUD R.A.A. Tjokronegoro" 
                            class="w-full h-auto max-h-[460px] object-cover object-center"
                            onerror="this.src='{{ asset('images/rsud-building.png') }}'"
                        >
                        <div class="p-5 bg-white dark:bg-slate-800 border-t border-slate-100 dark:border-slate-700">
                            <div class="flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600 dark:text-slate-300">
                                <span class="flex items-center gap-1.5 font-bold">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span>Akreditasi: <strong class="text-teal-700 dark:text-teal-400">Paripurna (KARS)</strong></span>
                                </span>
                                <span class="font-bold">Kelas RS: <strong class="text-slate-800 dark:text-white">RSUD Kelas C</strong></span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- 5. VISI & MISI RUMAH SAKIT --}}
    <section id="visi-misi" class="py-6 sm:py-8 bg-white dark:bg-slate-900 border-b border-slate-100 dark:border-slate-800 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-4 sm:mb-5 space-y-1">
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">Visi &amp; Misi Rumah Sakit</h2>
                <p class="text-slate-600 dark:text-slate-300 text-xs sm:text-sm">Landasan utama bagi seluruh civitas hospitalia dalam memberikan pelayanan kesehatan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Visi Card -->
                <div class="bg-gradient-to-br from-teal-50/80 via-white to-white dark:from-slate-800 dark:via-slate-800 dark:to-slate-800 p-5 sm:p-6 rounded-3xl shadow-sm border border-teal-100 dark:border-slate-700 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-xl bg-teal-100/80 dark:bg-teal-900/60 text-[#007b83] dark:text-teal-300 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold text-[#007b83] dark:text-teal-400 uppercase tracking-wider block leading-none">Visi Rumah Sakit</span>
                                <h3 class="text-lg font-black text-slate-900 dark:text-slate-100 mt-1 leading-tight">Arah Jangka Panjang</h3>
                            </div>
                        </div>
                        <p class="text-base sm:text-lg text-slate-800 dark:text-slate-200 leading-relaxed font-black italic">
                            “{{ $profile['vision'] }}”
                        </p>
                    </div>
                    
                    <div class="mt-4 pt-3.5 border-t border-teal-100 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-400">
                        Menjadi landasan komitmen bagi seluruh aparatur dan civitas hospitalia RSUD R.A.A. Tjokronegoro.
                    </div>
                </div>

                <!-- Misi Card -->
                <div class="bg-white dark:bg-slate-800 p-5 sm:p-6 rounded-3xl shadow-sm border border-slate-200 dark:border-slate-700 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-200 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="text-[11px] font-bold text-[#007b83] dark:text-teal-400 uppercase tracking-wider block leading-none">Misi Rumah Sakit</span>
                                <h3 class="text-lg font-black text-slate-900 dark:text-slate-100 mt-1 leading-tight">Pilar Pelaksanaan</h3>
                            </div>
                        </div>
                        <ul class="space-y-2.5 text-slate-600 dark:text-slate-300 text-sm leading-snug">
                            @foreach($profile['missions'] as $idx => $mission)
                                <li class="flex items-start gap-2.5">
                                    <span class="w-5 h-5 rounded-full bg-teal-50 dark:bg-teal-900/50 text-[#007b83] dark:text-teal-300 flex items-center justify-center font-bold text-[11px] shrink-0 mt-0.5">{{ $idx + 1 }}</span>
                                    <span>{{ $mission }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. TUGAS POKOK & FUNGSI RSUD R.A.A. TJOKRONEGORO --}}
    <section id="tugas-fungsi" class="py-6 sm:py-8 bg-slate-50 dark:bg-slate-950 border-b border-slate-100 dark:border-slate-800 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <div class="text-center max-w-2xl mx-auto space-y-1">
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight">Tugas Pokok &amp; Fungsi</h2>
                <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm">
                    Peran dan fungsi utama RSUD R.A.A. Tjokronegoro Kabupaten Purworejo.
                </p>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs overflow-hidden">
                {{-- Bagian Atas: Tugas Pokok --}}
                <div class="p-5 sm:p-6 text-white" style="background: linear-gradient(90deg, #00555e, #007b83);">
                    <div class="flex flex-col sm:flex-row sm:items-start gap-2.5 sm:gap-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[11px] font-extrabold uppercase tracking-wider text-white shrink-0 self-start">
                            Tugas Pokok
                        </span>
                        <p class="text-xs sm:text-sm font-medium text-white/95 leading-relaxed">
                            {{ $profile['tugas_pokok'] }}
                        </p>
                    </div>
                </div>

                {{-- Bagian Bawah: Daftar Fungsi --}}
                <div class="p-5 sm:p-6 space-y-3.5">
                    <div class="text-xs font-extrabold uppercase tracking-wider text-[#007b83] dark:text-teal-400">
                        Fungsi Rumah Sakit
                    </div>

                    @php
                        $fungsiItems = is_array($profile['fungsi_items'] ?? null) ? array_values($profile['fungsi_items']) : [];
                    @endphp

                    <ol class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2.5">
                        @foreach($fungsiItems as $idx => $fungsiText)
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 mt-0.5 rounded-full bg-teal-50 dark:bg-teal-950/80 text-[#007b83] dark:text-teal-300 border border-teal-200/80 dark:border-teal-800 font-bold text-[11px] flex items-center justify-center shrink-0">
                                    {{ chr(97 + ($idx % 26)) }}
                                </span>
                                <span class="text-xs sm:text-sm text-slate-700 dark:text-slate-300 leading-snug">
                                    {{ $fungsiText }}
                                </span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. JAJARAN MANAJEMEN, PEJABAT STRUKTURAL & DIREKSI (BAGAN INTERAKTIF & DETAIL PROFIL) --}}
    <section id="pejabat" class="pt-3 sm:pt-5 pb-6 sm:pb-8 bg-gradient-to-b from-slate-50 via-slate-100/50 to-white dark:from-slate-950 dark:via-slate-900/60 dark:to-slate-950 border-b border-slate-100 dark:border-slate-800 relative overflow-hidden"
             x-data="{
                pejabatTab: 'pejabat',
                openOrgChartModal: false,
                showModal: false,
                detailTab: 'jabatan',
                active: {
                    name: '',
                    role: '',
                    division: '',
                    sub: '',
                    nip: '',
                    pangkat: '',
                    ttl: '',
                    photo: '',
                    bio: '',
                    quote: '',
                    career_history: [],
                    education_history: [],
                    badgeColor: 'teal'
                },
                openDetail(person, division, badgeColor = 'teal') {
                    this.detailTab = 'jabatan';
                    let career = [];
                    if (person.career_history) {
                        if (Array.isArray(person.career_history)) {
                            career = person.career_history;
                        } else if (typeof person.career_history === 'string') {
                            try { career = JSON.parse(person.career_history); } catch(e) { career = []; }
                        }
                    }
                    let education = [];
                    if (person.education_history) {
                        if (Array.isArray(person.education_history)) {
                            education = person.education_history;
                        } else if (typeof person.education_history === 'string') {
                            try { education = JSON.parse(person.education_history); } catch(e) { education = []; }
                        }
                    }

                    this.active = {
                        name: person.name || '-',
                        role: person.role || '-',
                        division: division || person.division || 'Pejabat Struktural',
                        sub: person.sub || '',
                        nip: (person.nip && person.nip !== '-') ? person.nip : '',
                        pangkat: person.pangkat || (person.role && person.role.includes('Direktur') ? 'Pembina Tingkat I (IV/b)' : 'Penata / Pembina'),
                        ttl: person.ttl || (person.role && person.role.includes('Direktur') ? 'Kebumen, 12 November 1979' : '-'),
                        photo: person.photo || '',
                        bio: person.bio || 'Mengoordinasikan dan melaksanakan tugas operasional serta mengawal standar mutu pelayanan kesehatan di RSUD R.A.A. Tjokronegoro.',
                        quote: person.quote || '',
                        career_history: career,
                        education_history: education,
                        badgeColor: badgeColor
                    };
                    this.showModal = true;
                    document.body.classList.add('overflow-hidden');
                    this.$nextTick(() => {
                        if (this.$refs.historyContainer) {
                            this.$refs.historyContainer.scrollTop = 0;
                        }
                    });
                },
                closeDetail() {
                    this.showModal = false;
                    document.body.classList.remove('overflow-hidden');
                },
                isHigherEdu(edu) {
                    const deg = (edu?.degree || '').trim().toLowerCase();
                    const inst = (edu?.institution || '').trim().toLowerCase();
                    if (/^(sd|sdn|mi|smp|smpn|sltp|mts|sma|sman|smu|smun|smk|smkn|slta|ma|spk|smea|stm)\b/i.test(deg)) {
                        return false;
                    }
                    if (inst && !inst.startsWith('pendidikan')) {
                        return true;
                    }
                    return /\b(sarjana|magister|doktor|profesi|spesialis|diploma|ners|akademi|universitas|institut|stie|stikes|poltekkes|d[1-4]|s[1-3])\b/i.test(deg);
                }
             }"
             @keydown.escape.window="closeDetail()">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 sm:space-y-6">
            
            <!-- Section Header + 2-Tab Switcher (Pejabat Struktural | Bagan Struktur Organisasi) -->
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <div class="space-y-1.5">
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">Jajaran Manajemen &amp; Pejabat Struktural</h2>
                    <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm">Struktur organisasi dan kepemimpinan RSUD R.A.A. Tjokronegoro.</p>
                </div>

                <div class="inline-flex items-center gap-1 p-1 rounded-2xl bg-slate-200/75 dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 shadow-2xs">
                    <button type="button"
                            @click="pejabatTab = 'pejabat'"
                            :class="pejabatTab === 'pejabat'
                                ? 'bg-[#007b83] text-white shadow-xs font-bold'
                                : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white font-semibold'"
                            class="px-4 py-2 rounded-xl text-xs sm:text-[13px] transition cursor-pointer flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Pejabat Struktural</span>
                    </button>
                    <button type="button"
                            @click="pejabatTab = 'bagan'"
                            :class="pejabatTab === 'bagan'
                                ? 'bg-[#007b83] text-white shadow-xs font-bold'
                                : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white font-semibold'"
                            class="px-4 py-2 rounded-xl text-xs sm:text-[13px] transition cursor-pointer flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/></svg>
                        <span>Bagan Struktur Organisasi</span>
                    </button>
                </div>
            </div>

            <!-- TAB 1: BAGAN POHON ORGANISASI / PEJABAT STRUKTURAL -->
            <div x-show="pejabatTab === 'pejabat'" class="space-y-8 sm:space-y-10">

                <!-- 1. PUNCAK BAGAN: DIREKTUR UTAMA (CARD SEUKURAN DENGAN KOTAK DI BAWAHNYA) -->
                @if($direktur['is_active'] ?? true)
                <div class="w-full max-w-[280px] sm:max-w-[295px] md:max-w-[300px] mx-auto relative z-10">
                    <div class="bg-white dark:bg-slate-800 rounded-2xl overflow-hidden border border-slate-200/90 dark:border-slate-700 shadow-xs hover:shadow-md hover:border-teal-500 transition-all duration-300 flex flex-col justify-between group">
                        
                        <!-- Area Pas Foto Portrait Resmi Direktur (Proporsional 3:4 dari Kepala s.d. Dada) -->
                        <div class="relative w-full aspect-[3/4] bg-gradient-to-b from-[#b91c1c] via-[#c81e1e] to-[#991b1b] overflow-hidden flex items-center justify-center">
                            @if(!empty($direktur['photo']))
                                <img src="{{ $direktur['photo'] }}" 
                                     alt="{{ $direktur['name'] }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                     style="object-position: center top;">
                            @else
                                <!-- Siluet Pas Foto Resmi ASN jika belum ada foto -->
                                <svg class="w-full h-full text-slate-900/80 drop-shadow-md" viewBox="0 0 200 250" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="100" cy="85" r="38" fill="#e2e8f0" fill-opacity="0.85"/>
                                    <path d="M88 120H112V145H88V120Z" fill="#cbd5e1" fill-opacity="0.9"/>
                                    <path d="M70 145L100 165L130 145L118 135H82L70 145Z" fill="#ffffff"/>
                                    <path d="M96 155L100 195L104 155L100 150L96 155Z" fill="#1e293b"/>
                                    <path d="M30 250C30 195 55 155 78 145L100 168L122 145C145 155 170 195 170 250H30Z" fill="#1e293b"/>
                                    <circle cx="65" cy="180" r="4" fill="#fbbf24"/>
                                </svg>
                            @endif
                        </div>

                        <!-- Area Konten & Keterangan Pejabat Direktur -->
                        <div class="p-3 sm:p-3.5 flex-1 flex flex-col justify-between space-y-2 text-center">
                            <div class="space-y-1">
                                <h3 class="text-xs sm:text-sm font-extrabold text-slate-900 dark:text-white leading-snug group-hover:text-[#007b83] transition">
                                    {{ $direktur['name'] }}
                                </h3>

                                <div>
                                    <span class="inline-block px-2 py-0.5 rounded-md bg-teal-50 dark:bg-teal-950/80 text-[#007b83] dark:text-teal-300 text-[10px] sm:text-[10.5px] font-bold border border-teal-200 dark:border-teal-800">
                                        {{ $direktur['role'] }}
                                    </span>
                                </div>

                                @if(!empty($direktur['nip']) && $direktur['nip'] !== '-')
                                    <div class="pt-0.5 text-[10px] text-slate-500 dark:text-slate-400 font-mono">
                                        <span class="text-slate-400 font-sans">NIP:</span> {{ $direktur['nip'] }}
                                    </div>
                                @endif
                                @if(!empty($direktur['pangkat']) && $direktur['pangkat'] !== '-')
                                    <div class="text-[9.5px] text-slate-500 dark:text-slate-400">
                                        <span class="text-slate-400">Pangkat:</span> {{ $direktur['pangkat'] }}
                                    </div>
                                @endif
                            </div>

                            <!-- Tombol CTA Detail Profil -->
                            <button type="button" 
                                    @click="openDetail({{ json_encode($direktur) }}, 'Pimpinan Tertinggi RSUD', 'teal')" 
                                    class="w-full h-[30px] px-3 rounded-lg text-xs font-bold text-white bg-slate-900 hover:bg-[#007b83] dark:bg-slate-700 dark:hover:bg-[#007b83] shadow-2xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <span>Lihat Profil Detail</span>
                            </button>
                        </div>
                    </div>
                </div>
                @endif

                <!-- CONNECTOR BAGAN HIRARKI DARI DIREKTUR KE 3 PILAR (DESKTOP) -->
                <div class="hidden md:flex flex-col items-center justify-center mt-2 mb-5 sm:mb-6 relative z-0">
                    <div class="w-0.5 h-5 bg-teal-500"></div>
                    <div class="w-3/4 max-w-4xl h-0.5 bg-slate-300 dark:bg-slate-700 relative">
                        <div class="absolute -left-1.5 -top-1 w-3 h-3 rounded-full bg-teal-500 ring-2 ring-white dark:ring-slate-900 shadow-sm" title="Pilar I: Bagian Sekretariat"></div>
                        <div class="absolute left-1/2 -translate-x-1/2 -top-1 w-3 h-3 rounded-full bg-blue-500 ring-2 ring-white dark:ring-slate-900 shadow-sm" title="Pilar II: Bidang Pelayanan"></div>
                        <div class="absolute -right-1.5 -top-1 w-3 h-3 rounded-full bg-purple-500 ring-2 ring-white dark:ring-slate-900 shadow-sm" title="Pilar III: Bidang Penunjang"></div>
                    </div>
                    <div class="w-3/4 max-w-4xl flex justify-between">
                        <div class="w-0.5 h-3 bg-teal-500"></div>
                        <div class="w-0.5 h-3 bg-blue-500"></div>
                        <div class="w-0.5 h-3 bg-purple-500"></div>
                    </div>
                </div>

                <!-- 2. TIGA PILAR UTAMA (SEKRETARIAT, PELAYANAN, PENUNJANG) -->
                <div class="space-y-8 sm:space-y-10">

                    <!-- ================= PILAR I: BAGIAN SEKRETARIAT ================= -->
                    <div class="bg-slate-50/80 dark:bg-slate-800/40 p-4 sm:p-6 rounded-3xl border border-slate-200/80 dark:border-slate-800 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 dark:border-slate-700 pb-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-md bg-teal-100 dark:bg-teal-900/60 text-teal-800 dark:text-teal-300 text-[9.5px] font-black uppercase tracking-wider">Pilar I</span>
                                    <h3 class="text-base sm:text-lg font-black text-slate-900 dark:text-white">Bagian Sekretariat</h3>
                                </div>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Tata Usaha, Perencanaan, Keuangan, Kepegawaian &amp; Pengelolaan Umum</p>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg bg-white dark:bg-slate-800 text-teal-700 dark:text-teal-300 border border-slate-200 dark:border-slate-700 text-[11px] font-extrabold shadow-2xs w-max">
                                {{ count($pejabatSekretariat) }} Pejabat Struktural
                            </span>
                        </div>

                        <!-- Grid Card Pejabat Sekretariat (Terpusat Otomatis saat < 4 Kartu) -->
                        <div class="flex flex-wrap justify-center gap-3.5 sm:gap-4">
                            @foreach($pejabatSekretariat as $p)
                                <div class="w-full sm:w-[calc(50%-0.5rem)] lg:w-[calc(25%-0.75rem)] bg-white dark:bg-slate-800 rounded-2xl overflow-hidden border border-slate-200/90 dark:border-slate-700 shadow-xs hover:shadow-md hover:border-teal-400 transition-all duration-300 flex flex-col justify-between group">
                                    
                                    <!-- Foto Pejabat Portrait Resmi (Proporsional 3:4 dari Kepala s.d. Dada) -->
                                    <div class="relative w-full aspect-[3/4] bg-gradient-to-b from-[#b91c1c] via-[#c81e1e] to-[#991b1b] overflow-hidden flex items-center justify-center">
                                        @if(!empty($p['photo']))
                                            <img src="{{ $p['photo'] }}" 
                                                 alt="{{ $p['name'] }}" 
                                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                                 style="object-position: center top;">
                                        @else
                                            <!-- Siluet Pas Foto Resmi ASN jika foto belum diunggah -->
                                            <svg class="w-full h-full text-slate-900/80 drop-shadow-md" viewBox="0 0 200 250" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="100" cy="85" r="38" fill="#e2e8f0" fill-opacity="0.85"/>
                                                <path d="M88 120H112V145H88V120Z" fill="#cbd5e1" fill-opacity="0.9"/>
                                                <path d="M70 145L100 165L130 145L118 135H82L70 145Z" fill="#ffffff"/>
                                                <path d="M96 155L100 195L104 155L100 150L96 155Z" fill="#1e293b"/>
                                                <path d="M30 250C30 195 55 155 78 145L100 168L122 145C145 155 170 195 170 250H30Z" fill="#1e293b"/>
                                                <circle cx="65" cy="180" r="4" fill="#fbbf24"/>
                                            </svg>
                                        @endif
                                    </div>

                                    <!-- Keterangan Pejabat -->
                                    <div class="p-3 sm:p-3.5 flex-1 flex flex-col justify-between space-y-2">
                                        <div class="space-y-1">
                                            <h4 class="font-extrabold text-xs text-slate-900 dark:text-white leading-snug group-hover:text-[#007b83] transition line-clamp-2" title="{{ $p['name'] }}">
                                                {{ $p['name'] }}
                                            </h4>

                                            <span class="inline-block px-1.5 py-0.5 rounded bg-teal-50 dark:bg-teal-950/80 text-[#007b83] dark:text-teal-300 text-[10px] font-bold">
                                                {{ $p['role'] }}
                                            </span>

                                            @if(!empty($p['sub']))
                                                <p class="text-[10px] text-slate-500 dark:text-slate-400 line-clamp-1" title="{{ $p['sub'] }}">
                                                    {{ $p['sub'] }}
                                                </p>
                                            @endif

                                            @if(!empty($p['nip']) && $p['nip'] !== '-')
                                                <p class="text-[9.5px] font-mono text-slate-400 dark:text-slate-400 pt-0.5">
                                                    NIP: {{ $p['nip'] }}
                                                </p>
                                            @endif
                                            @if(!empty($p['pangkat']) && $p['pangkat'] !== '-')
                                                <p class="text-[9px] text-slate-500 dark:text-slate-400">
                                                    <span class="text-slate-400">Pangkat:</span> {{ $p['pangkat'] }}
                                                </p>
                                            @endif
                                        </div>

                                        <!-- Tombol Detail -->
                                        <button type="button" 
                                                @click="openDetail({{ json_encode($p) }}, 'Bagian Sekretariat', 'teal')" 
                                                class="w-full h-[30px] px-2.5 rounded-lg text-xs font-bold text-white bg-slate-900 hover:bg-[#007b83] dark:bg-slate-700 dark:hover:bg-[#007b83] shadow-2xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            <span>Lihat Profil Detail</span>
                                        </button>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- ================= PILAR II: BIDANG PELAYANAN ================= -->
                    <div class="bg-slate-50/80 dark:bg-slate-800/40 p-4 sm:p-6 rounded-3xl border border-slate-200/80 dark:border-slate-800 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 dark:border-slate-700 pb-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-md bg-blue-100 dark:bg-blue-900/60 text-blue-800 dark:text-blue-300 text-[9.5px] font-black uppercase tracking-wider">Pilar II</span>
                                    <h3 class="text-base sm:text-lg font-black text-slate-900 dark:text-white">Bidang Pelayanan</h3>
                                </div>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Pelayanan Medis, IGD, Rawat Jalan, Rawat Inap &amp; Asuhan Keperawatan</p>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg bg-white dark:bg-slate-800 text-blue-700 dark:text-blue-300 border border-slate-200 dark:border-slate-700 text-[11px] font-extrabold shadow-2xs w-max">
                                {{ count($pejabatPelayanan) }} Pejabat Struktural
                            </span>
                        </div>

                        <!-- Grid Card Pejabat Pelayanan (Ukuran Card & Gambar Presisi Sama dengan Pilar I) -->
                        <div class="flex flex-wrap justify-center gap-3.5 sm:gap-4">
                            @foreach($pejabatPelayanan as $p)
                                <div class="w-full sm:w-[calc(50%-0.5rem)] lg:w-[calc(25%-0.75rem)] bg-white dark:bg-slate-800 rounded-2xl overflow-hidden border border-slate-200/90 dark:border-slate-700 shadow-xs hover:shadow-md hover:border-blue-400 transition-all duration-300 flex flex-col justify-between group">
                                    
                                    <!-- Foto Pejabat Portrait Resmi (Proporsional 3:4 dari Kepala s.d. Dada) -->
                                    <div class="relative w-full aspect-[3/4] bg-gradient-to-b from-[#b91c1c] via-[#c81e1e] to-[#991b1b] overflow-hidden flex items-center justify-center">
                                        @if(!empty($p['photo']))
                                            <img src="{{ $p['photo'] }}" 
                                                 alt="{{ $p['name'] }}" 
                                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                                 style="object-position: center top;">
                                        @else
                                            <!-- Siluet Pas Foto Resmi ASN jika foto belum diunggah -->
                                            <svg class="w-full h-full text-slate-900/80 drop-shadow-md" viewBox="0 0 200 250" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="100" cy="85" r="38" fill="#e2e8f0" fill-opacity="0.85"/>
                                                <path d="M88 120H112V145H88V120Z" fill="#cbd5e1" fill-opacity="0.9"/>
                                                <path d="M70 145L100 165L130 145L118 135H82L70 145Z" fill="#ffffff"/>
                                                <path d="M96 155L100 195L104 155L100 150L96 155Z" fill="#1e293b"/>
                                                <path d="M30 250C30 195 55 155 78 145L100 168L122 145C145 155 170 195 170 250H30Z" fill="#1e293b"/>
                                                <circle cx="65" cy="180" r="4" fill="#fbbf24"/>
                                            </svg>
                                        @endif
                                    </div>

                                    <!-- Keterangan Pejabat -->
                                    <div class="p-3 sm:p-3.5 flex-1 flex flex-col justify-between space-y-2">
                                        <div class="space-y-1">
                                            <h4 class="font-extrabold text-xs text-slate-900 dark:text-white leading-snug group-hover:text-blue-600 transition line-clamp-2" title="{{ $p['name'] }}">
                                                {{ $p['name'] }}
                                            </h4>

                                            <span class="inline-block px-1.5 py-0.5 rounded bg-blue-50 dark:bg-blue-950/80 text-blue-700 dark:text-blue-300 text-[10px] font-bold">
                                                {{ $p['role'] }}
                                            </span>

                                            @if(!empty($p['sub']))
                                                <p class="text-[10px] text-slate-500 dark:text-slate-400 line-clamp-1" title="{{ $p['sub'] }}">
                                                    {{ $p['sub'] }}
                                                </p>
                                            @endif

                                            @if(!empty($p['nip']) && $p['nip'] !== '-')
                                                <p class="text-[9.5px] font-mono text-slate-400 dark:text-slate-400 pt-0.5">
                                                    NIP: {{ $p['nip'] }}
                                                </p>
                                            @endif
                                            @if(!empty($p['pangkat']) && $p['pangkat'] !== '-')
                                                <p class="text-[9px] text-slate-500 dark:text-slate-400">
                                                    <span class="text-slate-400">Pangkat:</span> {{ $p['pangkat'] }}
                                                </p>
                                            @endif
                                        </div>

                                        <!-- Tombol Detail -->
                                        <button type="button" 
                                                @click="openDetail({{ json_encode($p) }}, 'Bidang Pelayanan', 'blue')" 
                                                class="w-full h-[30px] px-2.5 rounded-lg text-xs font-bold text-white bg-slate-900 hover:bg-blue-600 dark:bg-slate-700 dark:hover:bg-blue-600 shadow-2xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            <span>Lihat Profil Detail</span>
                                        </button>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- ================= PILAR III: BIDANG PENUNJANG ================= -->
                    <div class="bg-slate-50/80 dark:bg-slate-800/40 p-4 sm:p-6 rounded-3xl border border-slate-200/80 dark:border-slate-800 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 dark:border-slate-700 pb-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded-md bg-purple-100 dark:bg-purple-900/60 text-purple-800 dark:text-purple-300 text-[9.5px] font-black uppercase tracking-wider">Pilar III</span>
                                    <h3 class="text-base sm:text-lg font-black text-slate-900 dark:text-white">Bidang Penunjang</h3>
                                </div>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">Laboratorium, Radiologi, Farmasi, Gizi, Rekam Medis, CSSD &amp; IPSRS</p>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg bg-white dark:bg-slate-800 text-purple-700 dark:text-purple-300 border border-slate-200 dark:border-slate-700 text-[11px] font-extrabold shadow-2xs w-max">
                                {{ count($pejabatPenunjang) }} Pejabat Struktural
                            </span>
                        </div>

                        <!-- Grid Card Pejabat Penunjang (Ukuran Card & Gambar Presisi Sama dengan Pilar I) -->
                        <div class="flex flex-wrap justify-center gap-3.5 sm:gap-4">
                            @foreach($pejabatPenunjang as $p)
                                <div class="w-full sm:w-[calc(50%-0.5rem)] lg:w-[calc(25%-0.75rem)] bg-white dark:bg-slate-800 rounded-2xl overflow-hidden border border-slate-200/90 dark:border-slate-700 shadow-xs hover:shadow-md hover:border-purple-400 transition-all duration-300 flex flex-col justify-between group">
                                    
                                    <!-- Foto Pejabat Portrait Resmi (Proporsional 3:4 dari Kepala s.d. Dada) -->
                                    <div class="relative w-full aspect-[3/4] bg-gradient-to-b from-[#b91c1c] via-[#c81e1e] to-[#991b1b] overflow-hidden flex items-center justify-center">
                                        @if(!empty($p['photo']))
                                            <img src="{{ $p['photo'] }}" 
                                                 alt="{{ $p['name'] }}" 
                                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                                 style="object-position: center top;">
                                        @else
                                            <!-- Siluet Pas Foto Resmi ASN jika foto belum diunggah -->
                                            <svg class="w-full h-full text-slate-900/80 drop-shadow-md" viewBox="0 0 200 250" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="100" cy="85" r="38" fill="#e2e8f0" fill-opacity="0.85"/>
                                                <path d="M88 120H112V145H88V120Z" fill="#cbd5e1" fill-opacity="0.9"/>
                                                <path d="M70 145L100 165L130 145L118 135H82L70 145Z" fill="#ffffff"/>
                                                <path d="M96 155L100 195L104 155L100 150L96 155Z" fill="#1e293b"/>
                                                <path d="M30 250C30 195 55 155 78 145L100 168L122 145C145 155 170 195 170 250H30Z" fill="#1e293b"/>
                                                <circle cx="65" cy="180" r="4" fill="#fbbf24"/>
                                            </svg>
                                        @endif
                                    </div>

                                    <!-- Keterangan Pejabat -->
                                    <div class="p-3 sm:p-3.5 flex-1 flex flex-col justify-between space-y-2">
                                        <div class="space-y-1">
                                            <h4 class="font-extrabold text-xs text-slate-900 dark:text-white leading-snug group-hover:text-purple-600 transition line-clamp-2" title="{{ $p['name'] }}">
                                                {{ $p['name'] }}
                                            </h4>

                                            <span class="inline-block px-1.5 py-0.5 rounded bg-purple-50 dark:bg-purple-950/80 text-purple-700 dark:text-purple-300 text-[10px] font-bold">
                                                {{ $p['role'] }}
                                            </span>

                                            @if(!empty($p['sub']))
                                                <p class="text-[10px] text-slate-500 dark:text-slate-400 line-clamp-1" title="{{ $p['sub'] }}">
                                                    {{ $p['sub'] }}
                                                </p>
                                            @endif

                                            @if(!empty($p['nip']) && $p['nip'] !== '-')
                                                <p class="text-[9.5px] font-mono text-slate-400 dark:text-slate-400 pt-0.5">
                                                    NIP: {{ $p['nip'] }}
                                                </p>
                                            @endif
                                            @if(!empty($p['pangkat']) && $p['pangkat'] !== '-')
                                                <p class="text-[9px] text-slate-500 dark:text-slate-400">
                                                    <span class="text-slate-400">Pangkat:</span> {{ $p['pangkat'] }}
                                                </p>
                                            @endif
                                        </div>

                                        <!-- Tombol Detail -->
                                        <button type="button" 
                                                @click="openDetail({{ json_encode($p) }}, 'Bidang Penunjang', 'purple')" 
                                                class="w-full h-[30px] px-2.5 rounded-lg text-xs font-bold text-white bg-slate-900 hover:bg-purple-600 dark:bg-slate-700 dark:hover:bg-purple-600 shadow-2xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            <span>Lihat Profil Detail</span>
                                        </button>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>

            </div>

            <!-- TAB 2: BAGAN STRUKTUR ORGANISASI (GAMBAR RESMI + LIGHTBOX ZOOM) -->
            <div x-show="pejabatTab === 'bagan'"
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="max-w-5xl mx-auto">
                @if(!empty($profile['org_chart_image']))
                    <div class="relative bg-white dark:bg-slate-800/90 p-3 sm:p-4 rounded-3xl border border-slate-200/90 dark:border-slate-700/80 shadow-sm hover:shadow-md transition-all duration-300 group overflow-hidden cursor-pointer"
                         @click="openOrgChartModal = true">
                        <img src="{{ $profile['org_chart_image'] }}"
                             alt="Bagan Struktur Organisasi RSUD R.A.A. Tjokronegoro Purworejo"
                             class="w-full h-auto rounded-2xl object-contain max-h-[620px] mx-auto group-hover:scale-[1.01] transition duration-300">

                        <div class="absolute inset-0 bg-slate-950/20 opacity-0 group-hover:opacity-100 transition duration-200 flex items-center justify-center rounded-3xl">
                            <span class="px-4 py-2 rounded-xl bg-slate-900/90 text-white text-xs font-bold shadow-lg backdrop-blur-xs flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                                <span>Klik untuk Memperbesar Bagan</span>
                            </span>
                        </div>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center justify-center gap-2 text-xs">
                        <button type="button"
                                @click="openOrgChartModal = true"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#007b83] hover:bg-[#00636a] text-white font-bold shadow-2xs transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                            <span>Perbesar Bagan</span>
                        </button>
                        <a href="{{ $profile['org_chart_image'] }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-[#007b83] hover:text-[#007b83] font-bold transition">
                            <span>Buka di Tab Baru &nearr;</span>
                        </a>
                    </div>

                    <!-- Lightbox Pratinjau Penuh Bagan Struktur Organisasi -->
                    <div x-show="openOrgChartModal"
                         x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-sm"
                         @keydown.escape.window="openOrgChartModal = false">
                        <div class="relative max-w-6xl w-full bg-transparent p-2 text-right" @click.away="openOrgChartModal = false">
                            <button type="button"
                                    @click="openOrgChartModal = false"
                                    class="text-white hover:text-rose-400 font-black text-base px-3 py-1.5 cursor-pointer transition">
                                ✕ Tutup
                            </button>
                            <img src="{{ $profile['org_chart_image'] }}"
                                 alt="Bagan Struktur Organisasi RSUD R.A.A. Tjokronegoro Purworejo"
                                 class="w-full h-auto max-h-[85vh] object-contain rounded-2xl shadow-2xl mx-auto bg-white">
                        </div>
                    </div>
                @else
                    <div class="p-10 rounded-3xl bg-white dark:bg-slate-800/80 border border-dashed border-slate-200 dark:border-slate-700 text-center space-y-2 max-w-lg mx-auto">
                        <span class="text-3xl block">🗂️</span>
                        <h3 class="text-sm font-extrabold text-slate-800 dark:text-white">Bagan Struktur Organisasi Belum Tersedia</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Gambar bagan struktur organisasi resmi sedang dalam proses pembaruan.
                        </p>
                    </div>
                @endif
            </div>

        </div>

        <!-- ======================================================== -->
        <!-- MODAL POP-UP DETAIL PROFIL PEJABAT STRUKTURAL (ALPINE) -->
        <!-- ======================================================== -->
        <div x-show="showModal" 
             x-cloak 
             class="fixed inset-0 z-50 overflow-y-auto" 
             role="dialog" 
             aria-modal="true">
            
            <!-- Backdrop Blur -->
            <div x-show="showModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="closeDetail()"
                 class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm transition-opacity"></div>

            <!-- Modal Dialog Box -->
            <div class="min-h-full flex items-center justify-center p-3 sm:p-4 md:p-6 text-center">
                <div x-show="showModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     @click.outside="closeDetail()"
                     class="relative transform rounded-3xl bg-white dark:bg-slate-900 text-left shadow-2xl border border-slate-200 dark:border-slate-800 transition-all max-w-3xl w-full flex flex-col max-h-[90vh] md:h-[min(84vh,560px)] overflow-hidden">

                    <!-- Header Modal with Icon & Close Button -->
                    <div class="shrink-0 flex items-center justify-between px-6 sm:px-8 py-3.5 border-b border-slate-100 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-800/60">
                        <div class="flex items-center gap-2 text-amber-700 dark:text-amber-400 font-extrabold text-xs sm:text-sm">
                            <span class="text-base sm:text-lg">👤</span>
                            <span>Profil Lengkap / Biografi Pejabat</span>
                        </div>
                        <button type="button" 
                                @click="closeDetail()" 
                                class="w-8 h-8 rounded-full bg-slate-200/70 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 flex items-center justify-center transition cursor-pointer"
                                title="Tutup (Esc)">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Body Modal: Kolom Kiri Tetap di Tempat (Tanpa Scroll), Scroll Hanya Satu di Kolom Kanan -->
                    <div class="flex-1 min-h-0 overflow-y-auto md:overflow-hidden p-4 sm:p-6">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 sm:gap-6 md:h-full md:min-h-0 items-stretch">
                            
                            <!-- KOLOM KIRI (md:col-span-5): Diam di Tempat / Tidak Ikut Ter-scroll -->
                            <div class="md:col-span-5 flex flex-col justify-center bg-slate-50/80 dark:bg-slate-800/40 rounded-2xl p-4 border border-slate-200/70 dark:border-slate-700/60 shrink-0 overflow-hidden">
                                <div class="flex flex-col items-center text-center space-y-2.5">
                                    <!-- Foto Pejabat Bulat Berlatar Merah (Wajah Jelas, Tajam & Proporsional) -->
                                    <div class="relative w-24 h-24 sm:w-28 sm:h-28 rounded-full overflow-hidden bg-gradient-to-b from-[#b91c1c] via-[#c81e1e] to-[#991b1b] border-4 border-white dark:border-slate-700 shadow-md ring-2 ring-teal-500/20 shrink-0 mx-auto flex items-center justify-center">
                                        <template x-if="active.photo">
                                            <img :src="active.photo" 
                                                 :alt="'Foto ' + active.name" 
                                                 class="w-full h-full object-cover object-top">
                                        </template>
                                        <template x-if="!active.photo">
                                            <!-- Siluet Pas Foto Resmi ASN jika foto belum diunggah -->
                                            <svg class="w-full h-full text-slate-900/80 drop-shadow-md" viewBox="0 0 200 250" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="100" cy="85" r="38" fill="#e2e8f0" fill-opacity="0.85"/>
                                                <path d="M88 120H112V145H88V120Z" fill="#cbd5e1" fill-opacity="0.9"/>
                                                <path d="M70 145L100 165L130 145L118 135H82L70 145Z" fill="#ffffff"/>
                                                <path d="M96 155L100 195L104 155L100 150L96 155Z" fill="#1e293b"/>
                                                <path d="M30 250C30 195 55 155 78 145L100 168L122 145C145 155 170 195 170 250H30Z" fill="#1e293b"/>
                                                <circle cx="65" cy="180" r="4" fill="#fbbf24"/>
                                            </svg>
                                        </template>
                                    </div>

                                    <!-- Nama & Jabatan Pejabat -->
                                    <div class="space-y-1 w-full">
                                        <h3 class="text-sm sm:text-base font-black text-slate-900 dark:text-white leading-snug" x-text="active.name"></h3>
                                        <div>
                                            <span class="inline-block px-2.5 py-0.5 rounded-md text-[10.5px] font-extrabold bg-amber-50 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300 border border-amber-200 dark:border-amber-800" x-text="active.role"></span>
                                        </div>
                                        <p class="text-[10.5px] text-slate-500 dark:text-slate-400 font-medium" x-text="active.division + (active.sub ? ' • ' + active.sub : '')"></p>
                                    </div>

                                    <!-- Box Data Kepegawaian (NIP, Pangkat/Gol, TTL) - Selalu Tampil Utuh -->
                                    <div class="w-full bg-white dark:bg-slate-800/90 rounded-xl p-3 border border-slate-200/70 dark:border-slate-700 text-left space-y-2 shadow-2xs">
                                        <div class="flex items-center justify-between gap-2 text-[11px]">
                                            <span class="text-[9.5px] uppercase tracking-wider text-slate-400 font-bold shrink-0">NIP</span>
                                            <span class="font-mono font-bold text-slate-800 dark:text-slate-200 text-[11px] truncate" x-text="active.nip || '-'"></span>
                                        </div>
                                        <div class="flex items-center justify-between gap-2 text-[11px] pt-1.5 border-t border-slate-100 dark:border-slate-700/60">
                                            <span class="text-[9.5px] uppercase tracking-wider text-slate-400 font-bold shrink-0">Pangkat/Gol</span>
                                            <span class="font-semibold text-slate-800 dark:text-slate-200 text-[11px] text-right" x-text="active.pangkat || '-'"></span>
                                        </div>
                                        <div class="flex items-center justify-between gap-2 text-[11px] pt-1.5 border-t border-slate-100 dark:border-slate-700/60">
                                            <span class="text-[9.5px] uppercase tracking-wider text-slate-400 font-bold shrink-0">TTL</span>
                                            <span class="font-semibold text-slate-800 dark:text-slate-200 text-[11px] text-right" x-text="active.ttl || '-'"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- KOLOM KANAN (md:col-span-7): Tab Navigasi (Jabatan | Pendidikan) + Satu-Satunya Area Scroll -->
                            <div class="md:col-span-7 md:h-full md:min-h-0 flex flex-col overflow-hidden">
                                <div class="flex-1 min-h-0 flex flex-col overflow-hidden">
                                    
                                    <!-- TAB SWITCHER NAVIGASI (KIRI: JABATAN | KANAN: PENDIDIKAN) -->
                                    <div class="shrink-0 flex items-center gap-2 mb-3 pb-3 border-b border-slate-100 dark:border-slate-800 overflow-x-auto">
                                        <button type="button" 
                                                @click="detailTab = 'jabatan'; if ($refs.historyContainer) $refs.historyContainer.scrollTop = 0;"
                                                :class="detailTab === 'jabatan' 
                                                    ? 'bg-[#007b83] text-white shadow-xs font-bold' 
                                                    : 'bg-slate-100 hover:bg-slate-200 text-slate-600 dark:bg-slate-800 dark:text-slate-300 font-medium'"
                                                class="px-3.5 py-1.5 rounded-xl text-xs transition cursor-pointer flex items-center gap-1.5 shrink-0">
                                            <span>💼</span>
                                            <span>Riwayat Jabatan</span>
                                        </button>
                                        <button type="button" 
                                                @click="detailTab = 'pendidikan'; if ($refs.historyContainer) $refs.historyContainer.scrollTop = 0;"
                                                :class="detailTab === 'pendidikan' 
                                                    ? 'bg-[#007b83] text-white shadow-xs font-bold' 
                                                    : 'bg-slate-100 hover:bg-slate-200 text-slate-600 dark:bg-slate-800 dark:text-slate-300 font-medium'"
                                                class="px-3.5 py-1.5 rounded-xl text-xs transition cursor-pointer flex items-center gap-1.5 shrink-0">
                                            <span>🎓</span>
                                            <span>Riwayat Pendidikan</span>
                                        </button>
                                    </div>

                                    <!-- KONTEN TAB RIWAYAT (BISA DI-SCROLL KE BAWAH SECARA MANDIRI) -->
                                    <div x-ref="historyContainer" class="flex-1 min-h-0 overflow-y-auto pr-1.5 sm:pr-2 space-y-4" style="scrollbar-width: thin; scrollbar-color: #007b83 #f1f5f9;">

                                        <!-- TAB 1 (KIRI): 💼 RIWAYAT JABATAN -->
                                        <div x-show="detailTab === 'jabatan'" 
                                             x-cloak
                                             x-transition:enter="transition ease-out duration-200"
                                             x-transition:enter-start="opacity-0 translate-y-1"
                                             x-transition:enter-end="opacity-100 translate-y-0"
                                             class="space-y-4">
                                            
                                            <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100 dark:border-slate-800">
                                                <span class="w-6 h-6 rounded-lg bg-teal-50 dark:bg-teal-900/50 text-[#007b83] dark:text-teal-300 text-xs flex items-center justify-center font-bold">💼</span>
                                                <h4 class="text-xs sm:text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">Riwayat Jabatan</h4>
                                            </div>

                                            <template x-if="active.career_history && active.career_history.length > 0">
                                                <div class="border-l-2 border-[#007b83]/30 dark:border-teal-500/40 ml-2.5 pl-4 space-y-4 py-1">
                                                    <template x-for="(career, idx) in active.career_history" :key="idx">
                                                        <div class="relative group">
                                                            <template x-if="idx === 0">
                                                                <div class="absolute -left-[22px] mt-1 flex items-center justify-center pointer-events-none">
                                                                    <span class="absolute w-4 h-4 rounded-full bg-teal-400/70 dark:bg-teal-300/80 animate-ping"></span>
                                                                    <span class="absolute w-3.5 h-3.5 rounded-full bg-teal-400/30 dark:bg-teal-400/40 animate-pulse"></span>
                                                                    <span class="relative w-2.5 h-2.5 rounded-full bg-teal-500 dark:bg-teal-300 ring-2 ring-white dark:ring-slate-800 shadow-[0_0_12px_#0d9488]"></span>
                                                                </div>
                                                            </template>
                                                            <template x-if="idx > 0">
                                                                <span class="absolute -left-[21px] mt-1.5 w-2.5 h-2.5 rounded-full bg-[#007b83] dark:bg-teal-400 ring-2 ring-white dark:ring-slate-800 shadow-[0_0_6px_rgba(13,148,136,0.6)]"></span>
                                                            </template>
                                                            
                                                            <div class="space-y-0.5">
                                                                <h5 class="text-xs sm:text-sm font-extrabold text-slate-900 dark:text-white leading-snug" x-text="career.position"></h5>
                                                                <p class="text-xs text-slate-500 dark:text-slate-400 leading-snug" x-text="career.institution"></p>
                                                                
                                                                <template x-if="career.details && career.details.length > 0">
                                                                    <ul class="pt-1.5 space-y-1 text-[11px] text-slate-600 dark:text-slate-300">
                                                                        <template x-for="(subItem, sIdx) in career.details" :key="sIdx">
                                                                            <li class="flex items-center gap-1.5">
                                                                                <span class="w-1.5 h-1.5 rounded-full bg-teal-500 shrink-0"></span>
                                                                                <span x-text="subItem"></span>
                                                                            </li>
                                                                        </template>
                                                                    </ul>
                                                                </template>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </template>

                                            <template x-if="!active.career_history || active.career_history.length === 0">
                                                <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/40 border border-slate-100 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <p class="font-bold text-slate-800 dark:text-slate-200" x-text="active.role"></p>
                                                    <p class="text-[11px] text-slate-500 dark:text-slate-400" x-text="active.division + (active.sub ? ' • ' + active.sub : '')"></p>
                                                    <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300 border border-emerald-200/60">Aktif Menjabat</span>
                                                </div>
                                            </template>
                                        </div>

                                        <!-- TAB 2 (TENGAH): 🎓 RIWAYAT PENDIDIKAN -->
                                        <div x-show="detailTab === 'pendidikan'" 
                                             x-cloak
                                             x-transition:enter="transition ease-out duration-200"
                                             x-transition:enter-start="opacity-0 translate-y-1"
                                             x-transition:enter-end="opacity-100 translate-y-0"
                                             class="space-y-4">
                                            
                                            <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100 dark:border-slate-800">
                                                <span class="w-6 h-6 rounded-lg bg-blue-50 dark:bg-blue-900/50 text-blue-600 dark:text-blue-300 text-xs flex items-center justify-center font-bold">🎓</span>
                                                <h4 class="text-xs sm:text-sm font-black text-slate-900 dark:text-white uppercase tracking-wider">Riwayat Pendidikan</h4>
                                            </div>

                                            <template x-if="active.education_history && active.education_history.length > 0">
                                                <div class="space-y-3 py-1">
                                                    <template x-for="(edu, idx) in active.education_history" :key="idx">
                                                        <div :class="isHigherEdu(edu)
                                                                ? 'bg-slate-50/70 dark:bg-slate-800/90 border-l-[#026aa7] dark:border-l-sky-500 px-4 py-3.5 sm:px-5 sm:py-4 items-start'
                                                                : 'bg-slate-50/70 dark:bg-slate-800/60 border-l-slate-400 dark:border-l-slate-500 px-4 py-3 sm:px-5 sm:py-3.5 items-center'"
                                                             class="rounded-xl border border-slate-200/80 dark:border-slate-700/80 border-l-4 shadow-2xs hover:shadow-xs transition flex justify-between gap-3">
                                                            <div class="min-w-0 flex-1">
                                                                <h5 :class="isHigherEdu(edu)
                                                                        ? 'text-sm font-extrabold text-slate-800 dark:text-white'
                                                                        : 'text-sm font-semibold text-slate-700 dark:text-slate-200'"
                                                                    class="leading-snug"
                                                                    x-text="edu.degree"></h5>
                                                                <p x-show="edu.institution && !edu.institution.toLowerCase().startsWith('pendidikan') && edu.institution.trim().toLowerCase() !== (edu.degree || '').trim().toLowerCase()"
                                                                   class="text-xs sm:text-[13px] text-slate-500 dark:text-slate-400 mt-1.5 leading-normal"
                                                                   x-text="edu.institution"></p>
                                                            </div>
                                                            <div class="shrink-0" x-show="edu.year">
                                                                <span :class="isHigherEdu(edu)
                                                                        ? 'inline-block px-3 py-1 rounded-full text-xs font-bold text-[#026aa7] dark:text-sky-300 bg-sky-50 dark:bg-sky-950/60 border border-sky-200/80 dark:border-sky-800'
                                                                        : 'text-xs font-semibold text-slate-500 dark:text-slate-400'"
                                                                      x-text="edu.year">
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </template>

                                            <template x-if="!active.education_history || active.education_history.length === 0">
                                                <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-700/40 border border-slate-100 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-300 space-y-1">
                                                    <p class="font-bold text-slate-800 dark:text-slate-200">Pendidikan Kedinasan &amp; Profesi</p>
                                                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Pendidikan formal dan sertifikasi kompetensi sesuai standar jabatan ASN/Kemenkes RI.</p>
                                                    <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 dark:bg-blue-950 dark:text-blue-300 border border-blue-200/60">Terverifikasi</span>
                                                </div>
                                            </template>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Footer Info & Tombol Tutup Sesuai Referensi -->
                    <div class="shrink-0 px-6 sm:px-8 py-3 bg-slate-50/80 dark:bg-slate-800/40 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
                        <span class="text-[11px] text-slate-400">RSUD R.A.A. Tjokronegoro Purworejo</span>
                        <button type="button" 
                                @click="closeDetail()" 
                                class="px-6 py-1.5 rounded-xl bg-slate-900 hover:bg-[#007b83] text-white text-xs font-bold transition shadow-xs cursor-pointer">
                            Tutup
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </section>

    {{-- 8. MAKLUMAT PELAYANAN (RINGKAS, BERSIH & MODERN) --}}
    <section class="pt-5 sm:pt-6 pb-6 sm:pb-10 bg-slate-50/70 dark:bg-slate-950/70 border-t border-slate-200/60 dark:border-slate-800">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3.5 text-center" x-data="{ openModal: false }">
            <div class="space-y-1">
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white">Maklumat Pelayanan</h2>
                <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm max-w-lg mx-auto">
                    Komitmen pelayanan kesehatan bermutu, profesional, dan akuntabel bagi masyarakat.
                </p>
            </div>
            
            @if(!empty($profile['maklumat_image']))
                {{-- TAMPILAN GAMBAR MAKLUMAT RESMI (CLEAN & SIMPLE) --}}
                <div class="relative bg-white dark:bg-slate-800/90 p-2 sm:p-2.5 rounded-2xl border border-slate-200/90 dark:border-slate-700/80 shadow-xs hover:shadow-md transition-all duration-300 group overflow-hidden max-w-xl mx-auto cursor-pointer"
                     @click="openModal = true">
                    <img src="{{ $profile['maklumat_image'] }}" 
                         alt="Maklumat Pelayanan RSUD R.A.A. Tjokronegoro" 
                         class="w-full h-auto rounded-xl object-contain max-h-[380px] mx-auto group-hover:scale-[1.01] transition duration-300">
                    
                    <div class="absolute inset-0 bg-slate-950/25 opacity-0 group-hover:opacity-100 transition duration-200 flex items-center justify-center rounded-2xl">
                        <span class="px-4 py-2 rounded-xl bg-slate-900/90 text-white text-xs font-bold shadow-lg backdrop-blur-xs flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                            <span>Klik untuk Memperbesar</span>
                        </span>
                    </div>
                </div>

                <!-- Modal Lightbox Pratinjau Penuh -->
                <div x-show="openModal" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-sm"
                     style="display: none;"
                     @keydown.escape.window="openModal = false">
                    <div class="relative max-w-5xl w-full bg-transparent p-2 text-right" @click.away="openModal = false">
                        <button type="button" 
                                @click="openModal = false" 
                                class="text-white hover:text-rose-400 font-black text-xl p-2 cursor-pointer transition">
                            ✕ Tutup
                        </button>
                        <img src="{{ $profile['maklumat_image'] }}" 
                             alt="Maklumat Pelayanan RSUD R.A.A. Tjokronegoro" 
                             class="w-full h-auto max-h-[85vh] object-contain rounded-2xl shadow-2xl mx-auto">
                    </div>
                </div>
            @else
                {{-- Placeholder jika gambar belum diunggah --}}
                <div class="p-6 rounded-2xl border border-dashed border-slate-200 dark:border-slate-700 text-center text-slate-400 max-w-md mx-auto text-xs">
                    Gambar Maklumat Pelayanan belum tersedia.
                </div>
            @endif
        </div>
    </section>

    {{-- 9. KONTAK & LOKASI KAMI (GOOGLE MAPS & INFORMASI ALAMAT RESMI) --}}
    @php
        $mapCoords = trim($profile['contact_coordinates'] ?? '-7.7403, 109.9958');
        $mapCoordsClean = preg_replace('/\s+/', '', $mapCoords);
        $telClean = $siteContact['phone_href'];
        $waClean = $siteContact['whatsapp_href'];
    @endphp
    <section id="lokasi-kontak" class="py-10 sm:py-14 bg-white dark:bg-slate-900 border-t border-slate-200/70 dark:border-slate-800 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
            
            <!-- Header Section -->
            <div class="text-center max-w-2xl mx-auto space-y-1.5">
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">{{ $profile['contact_title'] ?? 'Kontak & Lokasi Kami' }}</h2>
                <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm">
                    {{ $profile['contact_subtitle'] ?? 'Hubungi kami atau temukan lokasi RSUD R.A.A. Tjokronegoro Purworejo pada peta berikut.' }}
                </p>
            </div>

            <!-- Grid 2 Kolom: Kiri (Peta + Layanan Informasi), Kanan (Alamat, Telepon, Email, Jam Operasional) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">

                <!-- KOLOM KIRI (7 Kolom): Peta Interaktif Google Maps & Card Layanan Informasi -->
                <div class="lg:col-span-7 flex flex-col gap-5">
                    
                    <!-- Card Peta Google Maps -->
                    <div class="rounded-3xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 shadow-sm flex flex-col flex-1">
                        <!-- Header Bar Peta -->
                        <div class="bg-slate-900 dark:bg-slate-950 px-5 py-3 flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-white flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-teal-400"></span>
                                <span>{{ $profile['contact_map_label'] ?? 'Peta Lokasi RSUD R.A.A. Tjokronegoro' }}</span>
                            </span>
                            <span class="text-[11px] font-mono text-slate-300 bg-slate-800 px-2.5 py-0.5 rounded-full border border-slate-700">
                                Koordinat: {{ $mapCoords }}
                            </span>
                        </div>

                        <!-- Area Iframe Google Maps -->
                        <div class="relative w-full h-[300px] sm:h-[340px] lg:h-auto lg:flex-1 lg:min-h-[260px]">
                            <iframe
                                src="https://maps.google.com/maps?q={{ urlencode($mapCoordsClean) }}%20(RSUD%20R.A.A.%20Tjokronegoro%20Purworejo)&t=&z=16&ie=UTF8&iwloc=B&output=embed"
                                title="{{ $profile['contact_map_label'] ?? 'Lokasi RSUD R.A.A. Tjokronegoro Purworejo' }}"
                                class="w-full h-full border-0"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen>
                            </iframe>

                            <!-- Tombol Floating Petunjuk Arah -->
                            <a href="https://www.google.com/maps/dir/?api=1&destination={{ urlencode($mapCoordsClean) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-900/95 hover:bg-[#007b83] text-white text-xs font-bold shadow-lg backdrop-blur-xs transition">
                                <svg class="w-4 h-4 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>Petunjuk Arah</span>
                            </a>
                        </div>
                    </div>

                    <!-- Card Layanan Informasi (Ringkas & Sejajar dengan Kolom Kanan) -->
                    <div class="rounded-2xl bg-gradient-to-br from-slate-900 via-slate-900 to-[#005b64] p-5 text-white shadow-sm border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1 min-w-0">
                            <h3 class="text-sm sm:text-base font-extrabold tracking-tight">{{ $profile['contact_info_title'] ?? 'Layanan Informasi' }}</h3>
                            <p class="text-xs text-slate-300 leading-relaxed line-clamp-2">
                                {{ $profile['contact_info_desc'] ?? 'Punya pertanyaan mengenai jadwal dokter, fasilitas, atau pendaftaran? Tim Customer Service kami siap melayani Anda setiap hari kerja.' }}
                            </p>
                        </div>
                        <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0">
                            <a href="https://wa.me/{{ $siteContact['humas_whatsapp_href'] }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-xs transition whitespace-nowrap">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                </svg>
                                <span>WhatsApp</span>
                            </a>
                            <a href="{{ route('tanya-admin') }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold border border-white/15 transition whitespace-nowrap">
                                <span>Hubungi Kami</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- KOLOM KANAN (5 Kolom): Kartu Alamat, Telepon, Email & Jam Operasional -->
                <div class="lg:col-span-5 flex flex-col gap-4">

                    <!-- Kartu Alamat -->
                    <div class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-800/80 border border-slate-200/90 dark:border-slate-700 shadow-2xs hover:border-teal-300 transition flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-teal-50 dark:bg-teal-950/70 text-[#007b83] dark:text-teal-400 border border-teal-100 dark:border-teal-800/60 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Alamat</h3>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                {{ $siteContact['address'] }}
                            </p>
                        </div>
                    </div>

                    <!-- Kartu Telepon -->
                    <div class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-800/80 border border-slate-200/90 dark:border-slate-700 shadow-2xs hover:border-teal-300 transition flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-teal-50 dark:bg-teal-950/70 text-[#007b83] dark:text-teal-400 border border-teal-100 dark:border-teal-800/60 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div class="space-y-0.5">
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Telepon</h3>
                            <a href="tel:{{ $telClean }}" class="text-sm sm:text-base font-black text-[#007b83] dark:text-teal-400 hover:underline block">
                                {{ $siteContact['phone'] }}
                            </a>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $profile['contact_phone_note'] ?? 'Layanan 24 Jam (UGD)' }}</p>
                        </div>
                    </div>

                    <!-- Kartu Email -->
                    <div class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-800/80 border border-slate-200/90 dark:border-slate-700 shadow-2xs hover:border-teal-300 transition flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-teal-50 dark:bg-teal-950/70 text-[#007b83] dark:text-teal-400 border border-teal-100 dark:border-teal-800/60 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="space-y-0.5 min-w-0">
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Email</h3>
                            <a href="mailto:{{ $siteContact['email'] }}" class="text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 hover:text-[#007b83] dark:hover:text-teal-400 transition break-all block">
                                {{ $siteContact['email'] }}
                            </a>
                        </div>
                    </div>

                    <!-- Kartu Jam Operasional -->
                    <div class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-800/80 border border-slate-200/90 dark:border-slate-700 shadow-2xs space-y-4">
                        <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200/80 dark:border-slate-700">
                            <svg class="w-5 h-5 text-[#007b83] dark:text-teal-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Jam Operasional</h3>
                        </div>

                        <div class="space-y-3 text-xs sm:text-sm">
                            <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-200/60 dark:border-slate-700/60">
                                <span class="text-slate-600 dark:text-slate-300 font-medium">Instalasi Gawat Darurat</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border border-rose-200/80 dark:border-rose-800 text-xs font-extrabold">
                                    {{ $profile['contact_hours_igd'] ?? '24 Jam' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-200/60 dark:border-slate-700/60">
                                <span class="text-slate-600 dark:text-slate-300 font-medium">Poliklinik Rawat Jalan</span>
                                <span class="font-bold text-slate-800 dark:text-slate-100">{{ $profile['contact_hours_poli'] ?? '07:30 - 14:00' }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-600 dark:text-slate-300 font-medium">Administrasi &amp; Umum</span>
                                <span class="font-bold text-slate-800 dark:text-slate-100">{{ $profile['contact_hours_admin'] ?? 'Senin - Jumat' }}</span>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

</x-layouts.app>
