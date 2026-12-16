<x-layouts.app title="RSUD R.A.A. Tjokronegoro Purworejo — Melayani dengan Sepenuh Hati" meta-description="Website Resmi RSUD R.A.A. Tjokronegoro Purworejo. Rumah Sakit Umum Daerah terakreditasi Paripurna dengan IGD 24 Jam, poliklinik spesialis lengkap, pendaftaran online, dan kamar rawat inap modern.">

<!-- ========================================================================= -->
<!-- 1. HERO CAROUSEL & STATUS HUB TERPADU (COMPACT, MODERN & INFORMATIF)     -->
<!-- ========================================================================= -->
@php
    $defaultSlides = [
        [
            'badge' => 'Pusat Rujukan Kesehatan Terpercaya di Purworejo',
            'title' => 'Layanan Medis Modern & Profesional',
            'desc' => 'Berkomitmen memberikan pelayanan kesehatan paripurna dengan sentuhan humanis, didukung dokter spesialis berpengalaman dan teknologi medis mutakhir.',
            'ctaText' => 'Pendaftaran Online',
            'ctaLink' => 'https://sapa.rstjokronegoro.id/jadwal-dokter',
            'ctaText2' => 'Jadwal Dokter',
            'ctaLink2' => route('doctors'),
            'bg' => asset('storage/services/cSWTml91OTgVb2p60xpxJDSrXtoHMMQ3YHQfPVaS.png')
        ],
        [
            'badge' => 'Cepat, Tepat, dan Mengutamakan Keselamatan',
            'title' => 'IGD 24 Jam & Ambulans Siaga Darurat',
            'desc' => 'Tim medis gawat darurat bersertifikasi siap melayani penanganan darurat 24 jam dengan ruang resusitasi berstandar dan armada ambulans siaga.',
            'ctaText' => 'Hubungi Hotline IGD',
            'ctaLink' => 'tel:' . ($siteContact['emergency_href'] ?? '0275321118'),
            'ctaText2' => 'Alur Gawat Darurat',
            'ctaLink2' => route('services.detail', ['slug' => 'igd-24-jam', 'from' => 'beranda']),
            'bg' => asset('storage/services/Rx7LhAAa9CbkjS3vhvQF7Ji2SgEvaLrakdtZJ329.jpg')
        ],
        [
            'badge' => 'Pemulihan Optimal untuk Anda dan Keluarga',
            'title' => 'Fasilitas Rawat Inap Nyaman & Higienis',
            'desc' => 'Akomodasi perawatan dari Kelas III hingga VVIP berstandar akreditasi Paripurna KARS, mengutamakan keselamatan, ketenangan, dan kenyamanan pemulihan pasien.',
            'ctaText' => 'Ketersediaan Kamar',
            'ctaLink' => route('information'),
            'ctaText2' => 'Profil Rawat Inap',
            'ctaLink2' => route('services', ['kategori' => 'rawat-inap']),
            'bg' => asset('storage/services/IbnsVvz32LMAKW8FhPqq4fRSTD0MtCru0zhMPy71.jpg')
        ]
    ];

    $emergencyHref = $siteContact['emergency_href'] ?? '0275321118';
    $dynamicSlides = (!empty($banners) && $banners->isNotEmpty()) ? $banners->map(function($b, $idx) use ($emergencyHref) {
        $ctaLink = $b->cta_url ?: ($idx === 0 ? 'https://sapa.rstjokronegoro.id/jadwal-dokter' : ($idx === 1 ? ('tel:' . $emergencyHref) : route('information')));
        $ctaText2 = $idx === 0 ? 'Jadwal Dokter' : ($idx === 1 ? 'Alur Gawat Darurat' : 'Profil Rawat Inap');
        $ctaLink2 = $idx === 0 ? route('doctors') : ($idx === 1 ? route('services.detail', ['slug' => 'igd-24-jam', 'from' => 'beranda']) : route('services', ['kategori' => 'rawat-inap']));

        $img = $b->image;
        if (!empty($img) && !str_starts_with($img, 'http://') && !str_starts_with($img, 'https://')) {
            $img = asset(ltrim($img, '/'));
        }

        return [
            'badge' => $b->subtitle ?: 'RSUD R.A.A. Tjokronegoro',
            'title' => $b->title,
            'desc' => $b->description ?: 'Melayani dengan Sepenuh Hati, Profesional, dan Mengutamakan Keselamatan Pasien.',
            'ctaText' => $b->cta_text ?: 'Pendaftaran Online',
            'ctaLink' => $ctaLink,
            'ctaText2' => $ctaText2,
            'ctaLink2' => $ctaLink2,
            'bg' => $img ?: asset('storage/services/cSWTml91OTgVb2p60xpxJDSrXtoHMMQ3YHQfPVaS.png'),
        ];
    })->values()->toArray() : $defaultSlides;
@endphp
<section class="relative bg-slate-950 text-white overflow-hidden h-[440px] sm:h-[460px] lg:h-[490px] flex items-center"
         x-data="{ 
            currentSlide: 0, 
            slides: {{ Js::from($dynamicSlides) }},
            autoplay() {
                if (this.slides.length <= 1) return;
                setInterval(() => {
                    this.currentSlide = (this.currentSlide + 1) % this.slides.length;
                }, 7000);
            }
         }" 
         x-init="autoplay()">

    <!-- Background Images Slider with Smooth Transitions & Overlay -->
    <template x-for="(slide, index) in slides" :key="'bg-'+index">
        <div x-cloak 
             x-show="currentSlide === index"
             x-transition:enter="transition-opacity duration-1000 ease-out"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity duration-700 ease-in"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="absolute inset-0 pointer-events-none">
            <!-- Background Image (Selalu Mengisi Penuh Proporsional) -->
            <div class="absolute inset-0 bg-cover bg-center transition-all duration-1000 transform scale-100"
                 :style="`background-image: url('${slide.bg}');`"></div>
            <!-- Dark Gradient Overlay: Keeps text super readable while making the photo visible -->
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-950/65 to-slate-950/20"></div>
        </div>
    </template>

    <!-- Decorative Subtle Background Pattern -->
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#007b83_1px,transparent_1px)] [background-size:16px_16px] pointer-events-none"></div>

    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 pb-6 sm:pb-8">
        <!-- Hero Left: Konten Slide Dinamis (Tinggi Terkunci Sama di Semua Slide) -->
        <div class="max-w-2xl lg:max-w-3xl space-y-4 text-center lg:text-left">
            <div class="grid items-center">
                <template x-for="(slide, index) in slides" :key="index">
                    <div x-cloak
                         x-show="currentSlide === index"
                         x-transition:enter="transition ease-out duration-500"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-300"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="col-start-1 row-start-1 space-y-3.5 sm:space-y-4">
                        
                        <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-[#007b83]/30 border border-[#007b83]/60 text-white text-xs font-semibold tracking-wide max-w-full backdrop-blur-xs">
                            <span class="w-2 h-2 rounded-full bg-white animate-ping shrink-0"></span>
                            <span class="truncate" x-text="slide.badge"></span>
                        </div>

                        <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white leading-tight tracking-tight line-clamp-2" x-text="slide.title"></h1>
                        
                        <p class="text-slate-300 text-sm sm:text-base leading-relaxed max-w-xl mx-auto lg:mx-0 line-clamp-3" x-text="slide.desc"></p>
                        
                        <div class="pt-1.5 flex flex-wrap items-center justify-center lg:justify-start gap-3">
                            <a :href="slide.ctaLink" class="inline-flex items-center space-x-2 px-5 py-3 rounded-xl font-bold text-xs sm:text-sm text-white bg-[#007b83] hover:bg-[#005b64] shadow-lg shadow-teal-950/40 transition transform hover:-translate-y-0.5">
                                <span x-text="slide.ctaText"></span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                            <a :href="slide.ctaLink2" class="inline-flex items-center space-x-2 px-5 py-3 rounded-xl font-semibold text-xs sm:text-sm text-white bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/20 transition">
                                <span x-text="slide.ctaText2"></span>
                            </a>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Carousel Dot Indicators -->
            <div class="pt-2 flex items-center justify-center lg:justify-start space-x-2">
                <template x-for="(slide, index) in slides" :key="index">
                    <button @click="currentSlide = index" 
                            class="h-1.5 rounded-full transition-all duration-300 cursor-pointer"
                            :class="currentSlide === index ? 'w-8 bg-[#007b83]' : 'w-2 bg-white/30 hover:bg-white/60'"
                            :aria-label="`Slide ${index + 1}`">
                    </button>
                </template>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 2. QUICK ACTION HUB (4 AKSES UTAMA PASIEN MENEMPEL MULUS DI BAWAH HERO)   -->
<!-- ========================================================================= -->
<section id="home-quick-action-hub" class="relative z-30 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 sm:-mt-8">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        
        <!-- Action 1: Pendaftaran Online -->
        <a href="https://sapa.rstjokronegoro.id/jadwal-dokter" target="_blank" rel="noopener noreferrer" 
           class="group bg-white rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 border border-slate-200/90 hover:border-teal-300 flex items-center space-x-3.5 transform hover:-translate-y-1">
            <div class="w-11 h-11 rounded-xl bg-teal-50 text-[#007b83] flex items-center justify-center shrink-0 group-hover:bg-[#007b83] group-hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div class="min-w-0">
                <h3 class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-[#007b83] transition truncate">Pendaftaran Online</h3>
                <p class="text-[11px] text-slate-500 truncate mt-0.5">SAPA RSTN</p>
            </div>
        </a>

        <!-- Action 2: Jadwal Dokter -->
        <a href="{{ route('doctors') }}" 
           class="group bg-white rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 border border-slate-200/90 hover:border-blue-300 flex items-center space-x-3.5 transform hover:-translate-y-1">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div class="min-w-0">
                <h3 class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-blue-600 transition truncate">Jadwal Dokter</h3>
                <p class="text-[11px] text-slate-500 truncate mt-0.5">{{ count($doctors) }} Dokter Spesialis</p>
            </div>
        </a>

        <!-- Action 3: Ketersediaan Kamar -->
        <a href="{{ route('information') }}" 
           class="group bg-white rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 border border-slate-200/90 hover:border-amber-300 flex items-center space-x-3.5 transform hover:-translate-y-1">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 group-hover:bg-amber-600 group-hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
            <div class="min-w-0">
                <h3 class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-amber-600 transition truncate">Informasi Kamar</h3>
                <p class="text-[11px] text-slate-500 truncate mt-0.5">Bed Monitoring Live</p>
            </div>
        </a>

        <!-- Action 4: IGD 24 Jam Hotline -->
        <a href="tel:{{ $siteContact['emergency_href'] }}" 
           class="group bg-gradient-to-br from-red-600 to-rose-700 text-white rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 flex items-center space-x-3.5 transform hover:-translate-y-1">
            <div class="w-11 h-11 rounded-xl bg-white/20 text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            </div>
            <div class="min-w-0">
                <h3 class="text-xs sm:text-sm font-bold text-white truncate">IGD 24 Jam</h3>
                <p class="text-[11px] text-red-100 font-bold truncate mt-0.5">{{ $siteContact['emergency_phone'] }} &rarr;</p>
            </div>
        </a>

    </div>
</section>

<!-- ========================================================================= -->
<!-- FLOATING QUICK-ACTION SIDEBAR (MUNCUL SETELAH LEWAT 4 TOMBOL DI BERANDA)  -->
<!-- ========================================================================= -->
<aside
    x-data="{
        visible: false,
        checkScroll() {
            const hub = document.getElementById('home-quick-action-hub');
            if (!hub) return;
            const rect = hub.getBoundingClientRect();
            this.visible = rect.bottom < 88;
        }
    }"
    x-init="checkScroll()"
    @scroll.window.passive="checkScroll()"
    @resize.window.passive="checkScroll()"
    x-show="visible"
    x-cloak
    x-transition:enter="transition-opacity ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-in duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    aria-label="Akses Cepat Layanan"
    style="box-shadow: -6px 8px 28px rgba(15, 23, 42, 0.13), -2px 2px 8px rgba(0, 123, 131, 0.08);"
    class="hidden lg:flex fixed right-0 top-1/2 -translate-y-1/2 z-40 flex-col w-[96px] rounded-l-2xl bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border border-r-0 border-slate-200/80 dark:border-slate-700/80 overflow-hidden divide-y divide-slate-100 dark:divide-slate-800"
>
    {{-- 1. Pendaftaran Online --}}
    <a href="https://sapa.rstjokronegoro.id/jadwal-dokter"
       target="_blank"
       rel="noopener noreferrer"
       title="Pendaftaran Online SAPA RSTN"
       class="group flex flex-col items-center justify-center gap-2 px-3 py-4 text-center hover:bg-teal-50/70 dark:hover:bg-teal-950/40 transition">
        <svg class="w-7 h-7 transition-transform duration-200 group-hover:scale-110" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="4" y="6" width="20" height="18" rx="4" fill="#007b83"/>
            <path d="M10 6V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v1" stroke="#007b83" stroke-width="2" stroke-linecap="round"/>
            <rect x="9.5" y="4" width="9" height="4" rx="1.5" fill="#14b8a6"/>
            <path d="M14 11.5v7M10.5 15h7" stroke="#ccf2f4" stroke-width="2.2" stroke-linecap="round"/>
        </svg>
        <span class="text-[11px] font-semibold leading-tight text-slate-600 dark:text-slate-300 group-hover:text-[#007b83] dark:group-hover:text-teal-300 transition">
            Pendaftaran<br>Online
        </span>
    </a>

    {{-- 2. Jadwal Dokter --}}
    <a href="{{ route('doctors') }}"
       title="Jadwal Dokter Spesialis"
       class="group flex flex-col items-center justify-center gap-2 px-3 py-4 text-center hover:bg-teal-50/70 dark:hover:bg-teal-950/40 transition">
        <svg class="w-7 h-7 transition-transform duration-200 group-hover:scale-110" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="11.5" cy="9" r="3.75" fill="#007b83"/>
            <path d="M4.5 21.5c0-3.5 3.1-6 7-6 1.5 0 2.9.4 4 1.1" stroke="#007b83" stroke-width="2.2" stroke-linecap="round" fill="#007b83" fill-opacity="0.18"/>
            <circle cx="19" cy="18.5" r="5.5" fill="#ffffff" stroke="#14b8a6" stroke-width="2"/>
            <path d="M19 15.8v2.8l1.8 1.2" stroke="#007b83" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span class="text-[11px] font-semibold leading-tight text-slate-600 dark:text-slate-300 group-hover:text-[#007b83] dark:group-hover:text-teal-300 transition">
            Jadwal<br>Dokter
        </span>
    </a>

    {{-- 3. Hubungi Kami --}}
    <a href="{{ url('/hubungi') }}"
       title="Hubungi Kami — RSUD R.A.A. Tjokronegoro"
       class="group flex flex-col items-center justify-center gap-2 px-3 py-4 text-center hover:bg-teal-50/70 dark:hover:bg-teal-950/40 transition">
        <svg class="w-7 h-7 transition-transform duration-200 group-hover:scale-110" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6.8 5.8c.5-.5 1.3-.6 1.9-.2l2.6 1.8c.6.4.8 1.2.5 1.9l-1 2.1c-.2.5-.1 1 .2 1.4 1.2 1.5 2.6 2.9 4.1 4.1.4.3.9.4 1.4.2l2.1-1c.7-.3 1.5-.1 1.9.5l1.8 2.6c.4.6.3 1.4-.2 1.9l-1.2 1.2c-1.1 1.1-2.8 1.5-4.3.9-4.7-1.9-8.8-6-10.7-10.7-.6-1.5-.2-3.2.9-4.3l1-1.2z" fill="#007b83"/>
            <path d="M16.5 6.5a5 5 0 0 1 5 5" stroke="#14b8a6" stroke-width="2" stroke-linecap="round"/>
            <path d="M16.5 10a1.8 1.8 0 0 1 1.8 1.8" stroke="#14b8a6" stroke-width="2" stroke-linecap="round"/>
        </svg>
        <span class="text-[11px] font-semibold leading-tight text-slate-600 dark:text-slate-300 group-hover:text-[#007b83] dark:group-hover:text-teal-300 transition">
            Hubungi<br>Kami
        </span>
    </a>
</aside>

<!-- ========================================================================= -->
<!-- 3. LAYANAN MEDIS UNGGULAN (PERSIS ALA RSCM KENCANA)                       -->
<!-- ========================================================================= -->
<section class="pt-10 pb-5 sm:pt-12 sm:pb-6 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header di Atas Tengah (Persis seperti Bagian Dokter) -->
        <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Layanan Medis Unggulan
            </h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-1.5">
                Fasilitas dan penanganan medis spesialistik dengan standar pelayanan prima.
            </p>
        </div>

        <!-- Deretan Kartu Poster (Swiper Slider) -->
        <div class="swiper swiper-services overflow-visible">
            <div class="swiper-wrapper flex">
                @foreach($services as $svc)
                    <div class="swiper-slide !w-[260px] sm:!w-[280px] shrink-0">
                        <a href="{{ route('services.detail', ['slug' => $svc['slug'], 'from' => 'beranda']) }}"
                           class="block h-[360px] sm:h-[380px] rounded-2xl overflow-hidden relative shadow-md hover:shadow-2xl transition-all duration-300 group bg-slate-100"
                           style="border: none !important; outline: none !important;">
                            
                            <!-- Foto Layanan Poster Penuh -->
                            <img src="{{ $svc['image_card'] ?: $svc['image'] }}" 
                                 alt="{{ $svc['title'] }}" 
                                 class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 pointer-events-none"
                                 loading="lazy">

                            <!-- Gradient Vignette Gelap di Bawah -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/25 to-transparent pointer-events-none"></div>

                            <!-- Konten Bawah Kartu: Judul Besar + Selengkapnya > -->
                            <div class="absolute inset-x-0 bottom-0 p-5 z-10 text-white flex flex-col justify-end pointer-events-none">
                                <h3 class="text-lg sm:text-xl font-bold text-white leading-snug group-hover:text-teal-300 transition-colors drop-shadow-sm line-clamp-2">
                                    {{ $svc['title'] }}
                                </h3>
                                <div class="mt-2.5 flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-white/95 group-hover:text-teal-300 transition-colors">
                                    <span>Selengkapnya</span>
                                    <svg class="w-3.5 h-3.5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Navigasi Panah: Hanya Muncul Jika Kartu Lebih Dari 4 -->
        @if(count($services) > 4)
            <div class="flex items-center justify-center gap-3 mt-6">
                <button type="button" 
                        id="svcPrevBtn" 
                        aria-label="Sebelumnya"
                        class="w-10 h-10 rounded-full border border-slate-300 bg-white text-slate-600 hover:border-[#007b83] hover:text-[#007b83] transition shadow-xs flex items-center justify-center cursor-pointer active:scale-95 disabled:opacity-30 disabled:cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <div class="h-1 w-20 bg-slate-200 rounded-full overflow-hidden">
                    <div id="svcProgressBar" class="h-full bg-[#007b83] rounded-full transition-all duration-300" style="width: 33%;"></div>
                </div>
                <button type="button" 
                        id="svcNextBtn" 
                        aria-label="Berikutnya"
                        class="w-10 h-10 rounded-full border border-slate-300 bg-white text-slate-600 hover:border-[#007b83] hover:text-[#007b83] transition shadow-xs flex items-center justify-center cursor-pointer active:scale-95 disabled:opacity-30 disabled:cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        @endif

    </div>
</section>

@if(isset($offers) && $offers->count() > 0)
<!-- ========================================================================= -->
<!-- 3B. PENAWARAN TERBARU & BROSUR PELAYANAN (PERSIS ALA LAYANAN UNGGULAN)   -->
<!-- ========================================================================= -->
<section class="pt-4 pb-8 sm:pt-6 sm:pb-10 bg-white border-b border-slate-100 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Header Section: Judul di Tengah & Tombol Lihat semua di Kanan --}}
        <div class="relative mb-5 sm:mb-6 text-center">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#00585e] tracking-tight text-center">
                Penawaran Terbaru
            </h2>

            <div class="mt-3 sm:mt-0 sm:absolute sm:right-0 sm:top-1/2 sm:-translate-y-1/2">
                {{-- 'Lihat semua >' Pill Link --}}
                <a href="{{ route('offers.index') }}" 
                   class="inline-flex items-center gap-1 px-4 py-1.5 rounded-xl border border-[#007b83] text-[#007b83] hover:bg-[#007b83] hover:text-white font-semibold text-xs sm:text-sm transition-all duration-200 shadow-2xs">
                    <span>Lihat semua</span>
                    <span class="text-xs">&rsaquo;</span>
                </a>
            </div>
        </div>

        {{-- Deretan Kartu Poster Brosur (Swiper Slider Persis Layanan Unggulan) --}}
        <div class="swiper swiper-offers overflow-visible">
            <div class="swiper-wrapper flex">
                @foreach($offers as $offer)
                    @php
                        $offerUrl = ($offer instanceof \App\Models\Offer) 
                            ? route('offers.show', $offer->slug)
                            : route('services.detail', ['slug' => $offer->slug, 'from' => 'beranda']);
                    @endphp
                    <div class="swiper-slide !w-[260px] sm:!w-[280px] shrink-0">
                        <a href="{{ $offerUrl }}"
                           class="block rounded-2xl p-3 bg-white border border-slate-200/90 shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col justify-between"
                           style="border: 1px solid #e2e8f0 !important; outline: none !important;">
                            
                            {{-- Foto Brosur Poster Persegi --}}
                            <div class="w-full aspect-square rounded-xl overflow-hidden bg-slate-100 relative pointer-events-none select-none">
                                <img src="{{ $offer->image_url }}" 
                                     alt="{{ $offer->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 pointer-events-none select-none" 
                                     loading="lazy">
                            </div>

                            {{-- Tombol Selengkapnya Hijau Toska --}}
                            <div class="mt-3 pointer-events-none select-none">
                                <span class="w-full block text-center py-2 px-3 rounded-xl bg-[#007b83] group-hover:bg-[#005f65] text-white font-bold text-xs tracking-wide shadow-xs transition-all duration-200 pointer-events-none select-none">
                                    {{ $offer->cta_text ?? 'Selengkapnya' }}
                                </span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Navigasi Panah & Progress Bar: Hanya Muncul Jika Kartu Lebih Dari 4 --}}
        @if(count($offers) > 4)
            <div class="flex items-center justify-center gap-3 mt-8">
                <button type="button" 
                        id="offerPrevBtn" 
                        aria-label="Sebelumnya"
                        class="w-10 h-10 rounded-full border border-slate-300 bg-white text-slate-600 hover:border-[#007b83] hover:text-[#007b83] transition shadow-xs flex items-center justify-center cursor-pointer active:scale-95 disabled:opacity-30 disabled:cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <div class="h-1 w-20 bg-slate-200 rounded-full overflow-hidden">
                    <div id="offerProgressBar" class="h-full bg-[#007b83] rounded-full transition-all duration-300" style="width: 33%;"></div>
                </div>
                <button type="button" 
                        id="offerNextBtn" 
                        aria-label="Berikutnya"
                        class="w-10 h-10 rounded-full border border-slate-300 bg-white text-slate-600 hover:border-[#007b83] hover:text-[#007b83] transition shadow-xs flex items-center justify-center cursor-pointer active:scale-95 disabled:opacity-30 disabled:cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        @endif

    </div>
</section>
@endif

<!-- ========================================================================= -->
<!-- 4. BANNER FASILITAS & KAPASITAS RSUD (GAYA RSCM KENCANA)                  -->
<!-- ========================================================================= -->
<section class="py-8 sm:py-10 bg-slate-50/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-3xl shadow-xl min-h-[310px] sm:min-h-[340px] flex items-center bg-[#00555e]">
            
            <!-- FOTO GEDUNG DI SISI KIRI (FADE OUT MULUS KE WARNA TEAL DI SISI KANAN) -->
            <div class="absolute inset-y-0 left-0 w-full lg:w-[58%] pointer-events-none overflow-hidden">
                <img src="{{ asset('images/rsud-building.png') }}" 
                     alt="Gedung RSUD R.A.A. Tjokronegoro" 
                     class="w-[115%] max-w-none h-full object-cover object-left -translate-x-8 sm:-translate-x-12 lg:-translate-x-16">
                <!-- Overlay Gradasi: Halus & Mulus (Smooth Easing Scrim Gradient) tanpa Garis Patahan -->
                <div class="absolute inset-0 building-gradient-overlay"></div>
            </div>

            <!-- KONTEN: SISI KIRI BEBAS GEDUNG (58%), SISI KANAN TEKS KOMPAK (42%) -->
            <div class="relative z-10 p-6 sm:p-8 lg:p-10 w-full">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center w-full">
                    
                    <!-- SISI KIRI (7 KOLOM / 58% LEBAR): AREA BEBAS LUAS UNTUK FASAD GEDUNG -->
                    <div class="lg:col-span-7 hidden lg:block pointer-events-none"></div>

                    <!-- SISI KANAN (5 KOLOM / 42% LEBAR): TEKS, METRIK & TOMBOL LEBIH KECIL & RAMPING -->
                    <div class="lg:col-span-5 space-y-2.5 text-white">
                        <h2 class="text-base sm:text-lg lg:text-xl font-extrabold text-white leading-snug drop-shadow-sm">
                            Layanan Medis &amp; Fasilitas RSUD
                        </h2>
                        <p class="text-[11px] text-teal-50/85 font-normal leading-relaxed max-w-sm">
                            Melayani masyarakat dengan fasilitas rawat inap representatif, dokter spesialis profesional, dan penanganan darurat siaga 24 jam.
                        </p>

                        <!-- 4 Angka Metrik Simpel & Ringkas -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 py-2 border-t border-b border-white/20">
                            <div>
                                <div class="text-base sm:text-lg font-bold text-white">{{ $stats[0]['number'] ?? '108' }}+</div>
                                <div class="text-[9px] sm:text-[10px] text-teal-100 font-medium mt-0.5">Tempat Tidur</div>
                            </div>
                            <div>
                                <div class="text-base sm:text-lg font-bold text-white">{{ $stats[1]['number'] ?? '31' }}+</div>
                                <div class="text-[9px] sm:text-[10px] text-teal-100 font-medium mt-0.5">Dokter Spesialis</div>
                            </div>
                            <div>
                                <div class="text-base sm:text-lg font-bold text-white">{{ $stats[2]['number'] ?? '18' }}+</div>
                                <div class="text-[9px] sm:text-[10px] text-teal-100 font-medium mt-0.5">Poliklinik</div>
                            </div>
                            <div>
                                <div class="text-base sm:text-lg font-bold text-rose-200">{{ $stats[3]['number'] ?? '24/7' }}</div>
                                <div class="text-[9px] sm:text-[10px] text-teal-100 font-medium mt-0.5">IGD &amp; Ambulans</div>
                            </div>
                        </div>

                        <!-- Tombol Kompak & Ramping -->
                        <div class="pt-0.5 flex items-center gap-2">
                            <a href="{{ route('services') }}" 
                               class="text-white font-bold text-[11px] px-3.5 py-1.5 rounded-lg shadow-sm transition transform hover:-translate-y-0.5"
                               style="background-color: #b45309;"
                               onmouseover="this.style.backgroundColor='#92400e'"
                               onmouseout="this.style.backgroundColor='#b45309'">
                                <span>Selengkapnya</span>
                            </a>
                            <a href="{{ route('about') }}" class="bg-white/20 hover:bg-white/30 text-white font-medium text-[11px] px-3 py-1.5 rounded-lg border border-white/25 backdrop-blur-md transition">
                                <span>Profil RSUD &rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 5. SMART DOCTOR FINDER (SOLUSI PENGHEMAT 65% PANJANG HALAMAN)             -->
<!-- ========================================================================= -->
<section class="pt-8 pb-12 sm:pt-10 sm:pb-14 bg-gradient-to-b from-teal-50/40 via-white to-slate-50/50 border-y border-teal-100/60" 
         x-data="{ 
            selectedSpeciality: 'semua',
            searchQuery: '',
            doctors: {{ Js::from($doctors) }},
            get filteredDoctors() {
                return this.doctors.filter(doc => {
                    const matchSpec = this.selectedSpeciality === 'semua' || doc.speciality === this.selectedSpeciality || doc.poli === this.selectedSpeciality;
                    const matchSearch = doc.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || 
                                        (doc.speciality && doc.speciality.toLowerCase().includes(this.searchQuery.toLowerCase())) ||
                                        (doc.poli && doc.poli.toLowerCase().includes(this.searchQuery.toLowerCase()));
                    return matchSpec && matchSearch;
                });
            }
         }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Temukan Dokter & Jadwal Praktik
            </h2>
        </div>

        <!-- Quick Search & Filter Bar Cerdas -->
        <div class="max-w-3xl mx-auto bg-white p-2.5 sm:p-3 rounded-2xl shadow-sm border border-slate-200 mb-8 flex flex-col sm:flex-row gap-2">
            <div class="relative flex-grow">
                <input type="text" 
                       x-model="searchQuery" 
                       placeholder="Cari nama dokter (misal: dr. Amelia, anak, saraf, penyakit dalam)..." 
                       class="w-full px-4 py-2.5 pl-10 rounded-xl bg-slate-50/80 border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:bg-white transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            
            <select x-model="selectedSpeciality" 
                    class="px-3 py-2.5 rounded-xl bg-slate-50/80 border border-slate-200 text-xs font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-teal-600">
                <option value="semua">Semua Poliklinik / Spesialis</option>
                <template x-for="spec in [...new Set(doctors.map(d => d.speciality).filter(Boolean))]" :key="spec">
                    <option :value="spec" x-text="spec"></option>
                </template>
            </select>
            
            <a :href="`{{ route('doctors') }}?search=${encodeURIComponent(searchQuery)}`" 
               class="px-5 py-2.5 bg-[#007b83] hover:bg-[#005b64] text-white rounded-xl text-xs font-bold shadow-xs transition flex items-center justify-center gap-1.5 shrink-0">
                <span>Cari</span>
            </a>
        </div>

        <!-- DOCTORS HIGHLIGHT: HANYA MENAMPILKAN MAKSIMAL 4 KARTU (BUKAN 31+ KARTU SEKALIGUS) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <template x-for="doctor in filteredDoctors.slice(0, 4)" :key="doctor.id">
                <div class="bg-white rounded-2xl p-4 border border-slate-200/90 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="flex items-start gap-3">
                            <img :src="doctor.photo" 
                                 :alt="doctor.name" 
                                 class="w-14 h-18 rounded-xl object-cover object-top shrink-0 bg-slate-100 border border-slate-100 shadow-2xs">
                            <div class="min-w-0 flex-grow">
                                <span class="text-[10px] font-bold text-[#007b83] px-2 py-0.5 rounded-full border inline-block truncate max-w-full" style="background-color: rgba(0, 123, 131, 0.08); border-color: rgba(0, 123, 131, 0.25);" x-text="doctor.poli || doctor.speciality"></span>
                                <h3 class="text-xs font-bold text-slate-900 leading-snug mt-1 group-hover:text-[#007b83] transition line-clamp-2" x-text="doctor.name"></h3>
                                <p class="text-[11px] text-slate-500 mt-0.5 truncate" x-text="doctor.speciality"></p>
                            </div>
                        </div>
                        
                        <!-- Jadwal Singkat Praktik -->
                        <div class="mt-3 p-2 rounded-xl bg-slate-50 border border-slate-100 text-[11px]">
                            <span class="text-slate-400 block text-[10px] font-medium">Jadwal Praktik:</span>
                            <span class="font-semibold text-slate-700 line-clamp-1" x-text="doctor.schedule || 'Senin - Jumat'"></span>
                        </div>
                    </div>

                    <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-xs">
                        <a :href="`{{ url('/dokter') }}/${doctor.slug || doctor.id}`" class="font-bold text-[#007b83] hover:underline">
                            Profil &rarr;
                        </a>
                        <a href="https://sapa.rstjokronegoro.id/jadwal-dokter" target="_blank" rel="noopener noreferrer" 
                           class="px-2.5 py-1 rounded-lg bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-[11px] transition shadow-2xs">
                            Daftar
                        </a>
                    </div>
                </div>
            </template>
        </div>

        <!-- State Kosong jika Pencarian Tidak Ditemukan -->
        <div x-show="filteredDoctors.length === 0" class="text-center py-8 text-slate-500 text-xs">
            <p>Tidak ditemukan dokter untuk kriteria pencarian tersebut.</p>
            <a href="{{ route('doctors') }}" class="text-[#007b83] font-bold hover:underline mt-2 inline-block">
                Buka Direktori Lengkap Semua Dokter &rarr;
            </a>
        </div>

        <!-- Tombol CTA Menghemat Scroll: Arahkan ke Halaman Lengkap /dokter -->
        <div class="text-center">
            <a href="{{ route('doctors') }}" 
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white border border-[#007b83]/30 hover:border-[#007b83] hover:bg-[#007b83]/5 text-[#007b83] text-xs font-bold shadow-xs transition hover:shadow-md">
                <span>Lihat Semua {{ count($doctors) }} Dokter Spesialis & Jadwal Lengkap</span>
                <span>&rarr;</span>
            </a>
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 6. INFORMASI / BERITA & EDUKASI KESEHATAN (GAYA MINIMALIS ALA RSCM)      -->
<!-- ========================================================================= -->
<section class="pt-8 pb-12 sm:pt-10 sm:pb-14 bg-white dark:bg-slate-900 border-t border-slate-100 dark:border-slate-800" x-data="{ activeTab: 'berita' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header di Atas Tengah -->
        <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10">
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
                Berita &amp; Edukasi Kesehatan
            </h2>
            <p class="text-slate-500 dark:text-slate-400 text-xs sm:text-sm mt-2 leading-relaxed">
                Kabar terbaru seputar rumah sakit dan tips hidup sehat untuk Anda dan keluarga.
            </p>
        </div>

        <!-- Tombol Tab Toggle (Kapsul Pill Bersih ala RSCM) -->
        <div class="flex justify-center mb-8 sm:mb-10">
            <div class="inline-flex p-1 bg-white dark:bg-slate-800 rounded-full border border-slate-200 dark:border-slate-700 shadow-2xs">
                <button type="button" 
                        @click="activeTab = 'berita'"
                        :class="activeTab === 'berita' 
                            ? 'bg-[#007b83] text-white shadow-xs font-semibold' 
                            : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white font-medium'"
                        class="px-6 sm:px-8 py-2 rounded-full text-xs sm:text-sm transition-all duration-200 cursor-pointer">
                    Berita
                </button>
                <button type="button" 
                        @click="activeTab = 'edukasi'"
                        :class="activeTab === 'edukasi' 
                            ? 'bg-[#007b83] text-white shadow-xs font-semibold' 
                            : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white font-medium'"
                        class="px-6 sm:px-8 py-2 rounded-full text-xs sm:text-sm transition-all duration-200 cursor-pointer">
                    Edukasi Kesehatan
                </button>
            </div>
        </div>

        <!-- TAB 1: BERITA (MAKSIMAL 4 CARD) -->
        <div x-show="activeTab === 'berita'"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-6">
                @forelse(($beritaArticles ?? $news)->take(4) as $item)
                    @php
                        $itemImage = is_array($item) ? ($item['image'] ?? null) : $item->image;
                        if ($itemImage) {
                            $imageUrl = Str::startsWith($itemImage, ['http://', 'https://', '/']) ? $itemImage : asset($itemImage);
                        } else {
                            $imageUrl = 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=800&q=80';
                        }
                        $itemDate = is_array($item) 
                            ? ($item['date'] ?? '') 
                            : ($item->published_at ? $item->published_at->translatedFormat('d F Y') : ($item->created_at ? $item->created_at->translatedFormat('d F Y') : ''));
                        $itemTitle = is_array($item) ? ($item['title'] ?? '') : $item->title;
                        $itemSlug = is_array($item) ? ($item['slug'] ?? '') : $item->slug;
                    @endphp
                    <article class="relative bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-xs hover:shadow-md transition-all duration-300 border border-slate-200/90 dark:border-slate-700/80 flex flex-col justify-between group cursor-pointer">
                        <div class="flex flex-col flex-grow">
                            <!-- Thumbnail Gambar dengan soft gradient overlay -->
                            <a href="{{ route('news.detail', $itemSlug) }}" class="relative h-44 sm:h-48 overflow-hidden bg-slate-100 dark:bg-slate-700 block shrink-0">
                                <img src="{{ $imageUrl }}" 
                                     alt="{{ $itemTitle }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                     loading="lazy"
                                     onerror="this.src='https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=800&q=80'">
                                <div class="absolute inset-0 bg-gradient-to-t from-teal-900/35 via-teal-900/10 to-transparent pointer-events-none"></div>
                            </a>

                            <!-- Konten Judul & Tanggal -->
                            <div class="p-4 sm:p-5 flex flex-col justify-between flex-grow">
                                <h3 class="text-sm font-bold text-slate-800 dark:text-white leading-snug group-hover:text-[#007b83] dark:group-hover:text-teal-400 transition line-clamp-3">
                                    <a href="{{ route('news.detail', $itemSlug) }}" class="after:absolute after:inset-0">
                                        {{ $itemTitle }}
                                    </a>
                                </h3>
                                <div class="text-xs text-slate-400 dark:text-slate-500 font-normal mt-3">
                                    {{ $itemDate }}
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-12 text-slate-500 text-sm">
                        Belum ada berita terbaru saat ini.
                    </div>
                @endforelse
            </div>

            <!-- Tombol CTA Lihat Lebih Banyak Berita -->
            <div class="text-center mt-10">
                <a href="{{ route('news') }}" 
                   class="inline-flex items-center gap-1.5 px-6 py-2.5 rounded-lg border border-[#009b8d] text-[#009b8d] hover:bg-[#009b8d] hover:text-white bg-white dark:bg-slate-800 text-xs sm:text-sm font-medium transition-colors duration-200 shadow-2xs">
                    <span>Lihat lebih banyak</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <!-- TAB 2: EDUKASI KESEHATAN (MAKSIMAL 4 CARD) -->
        <div x-show="activeTab === 'edukasi'"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-6">
                @forelse(($edukasiArticles ?? $news)->take(4) as $item)
                    @php
                        $itemImage = is_array($item) ? ($item['image'] ?? null) : $item->image;
                        if ($itemImage) {
                            $imageUrl = Str::startsWith($itemImage, ['http://', 'https://', '/']) ? $itemImage : asset($itemImage);
                        } else {
                            $imageUrl = 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=800&q=80';
                        }
                        $itemDate = is_array($item) 
                            ? ($item['date'] ?? '') 
                            : ($item->published_at ? $item->published_at->translatedFormat('d F Y') : ($item->created_at ? $item->created_at->translatedFormat('d F Y') : ''));
                        $itemTitle = is_array($item) ? ($item['title'] ?? '') : $item->title;
                        $itemSlug = is_array($item) ? ($item['slug'] ?? '') : $item->slug;
                    @endphp
                    <article class="relative bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-xs hover:shadow-md transition-all duration-300 border border-slate-200/90 dark:border-slate-700/80 flex flex-col justify-between group cursor-pointer">
                        <div class="flex flex-col flex-grow">
                            <!-- Thumbnail Gambar dengan soft gradient overlay -->
                            <a href="{{ route('news.detail', $itemSlug) }}" class="relative h-44 sm:h-48 overflow-hidden bg-slate-100 dark:bg-slate-700 block shrink-0">
                                <img src="{{ $imageUrl }}" 
                                     alt="{{ $itemTitle }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                     loading="lazy"
                                     onerror="this.src='https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=800&q=80'">
                                <div class="absolute inset-0 bg-gradient-to-t from-teal-900/35 via-teal-900/10 to-transparent pointer-events-none"></div>
                            </a>

                            <!-- Konten Judul & Tanggal -->
                            <div class="p-4 sm:p-5 flex flex-col justify-between flex-grow">
                                <h3 class="text-sm font-bold text-slate-800 dark:text-white leading-snug group-hover:text-[#007b83] dark:group-hover:text-teal-400 transition line-clamp-3">
                                    <a href="{{ route('news.detail', $itemSlug) }}" class="after:absolute after:inset-0">
                                        {{ $itemTitle }}
                                    </a>
                                </h3>
                                <div class="text-xs text-slate-400 dark:text-slate-500 font-normal mt-3">
                                    {{ $itemDate }}
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-12 text-slate-500 text-sm">
                        Belum ada artikel edukasi kesehatan saat ini.
                    </div>
                @endforelse
            </div>

            <!-- Tombol CTA Lihat Lebih Banyak Edukasi Kesehatan -->
            <div class="text-center mt-10">
                <a href="{{ route('media.education') }}" 
                   class="inline-flex items-center gap-1.5 px-6 py-2.5 rounded-lg border border-[#009b8d] text-[#009b8d] hover:bg-[#009b8d] hover:text-white bg-white dark:bg-slate-800 text-xs sm:text-sm font-medium transition-colors duration-200 shadow-2xs">
                    <span>Lihat lebih banyak</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

    </div>
</section>

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
    .swiper-services,
    .swiper-offers {
        width: 100%;
        overflow: visible !important;
        padding-bottom: 8px;
    }
    .swiper-services .swiper-slide,
    .swiper-offers .swiper-slide {
        width: 250px !important;
    }
    @media (min-width: 640px) {
        .swiper-services .swiper-slide,
        .swiper-offers .swiper-slide {
            width: 280px !important;
        }
    }
    .building-gradient-overlay {
        background: linear-gradient(
            to top,
            #00555e 0%,
            rgba(0, 85, 94, 0.95) 25%,
            rgba(0, 85, 94, 0.70) 50%,
            rgba(0, 85, 94, 0.30) 75%,
            rgba(0, 85, 94, 0) 100%
        );
    }
    @media (min-width: 1024px) {
        .building-gradient-overlay {
            background: linear-gradient(
                to right,
                rgba(0, 85, 94, 0) 0%,
                rgba(0, 85, 94, 0) 25%,
                rgba(0, 85, 94, 0.02) 34%,
                rgba(0, 85, 94, 0.06) 43%,
                rgba(0, 85, 94, 0.14) 53%,
                rgba(0, 85, 94, 0.28) 64%,
                rgba(0, 85, 94, 0.48) 75%,
                rgba(0, 85, 94, 0.72) 86%,
                rgba(0, 85, 94, 0.90) 94%,
                #00555e 100%
            );
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        function initSwiperServices() {
            if (typeof Swiper === 'undefined') {
                setTimeout(initSwiperServices, 100);
                return;
            }
            const swiper = new Swiper('.swiper-services', {
                slidesPerView: 'auto',
                spaceBetween: 18,
                centerInsufficientSlides: true,
                grabCursor: true,
                speed: 400,
                freeMode: {
                    enabled: true,
                    sticky: true,
                    momentum: true,
                    momentumRatio: 0.8,
                    momentumVelocityRatio: 0.8,
                },
                navigation: {
                    nextEl: '#svcNextBtn',
                    prevEl: '#svcPrevBtn',
                },
                on: {
                    init: function (sw) {
                        updateProgress(sw);
                    },
                    slideChange: function (sw) {
                        updateProgress(sw);
                    },
                    progress: function (sw) {
                        updateProgress(sw);
                    }
                }
            });

            function updateProgress(sw) {
                const bar = document.getElementById('svcProgressBar');
                if (bar) {
                    const p = sw.progress !== undefined ? sw.progress : 0;
                    const minPercent = 33;
                    const calculated = Math.round(minPercent + p * (100 - minPercent));
                    bar.style.width = Math.min(100, Math.max(minPercent, calculated)) + '%';
                }
            }
        }

        function initSwiperOffers() {
            if (typeof Swiper === 'undefined') {
                setTimeout(initSwiperOffers, 100);
                return;
            }
            const swiperOffers = new Swiper('.swiper-offers', {
                slidesPerView: 'auto',
                spaceBetween: 18,
                centerInsufficientSlides: true,
                grabCursor: true,
                speed: 400,
                freeMode: {
                    enabled: true,
                    sticky: true,
                    momentum: true,
                    momentumRatio: 0.8,
                    momentumVelocityRatio: 0.8,
                },
                navigation: {
                    nextEl: '#offerNextBtn',
                    prevEl: '#offerPrevBtn',
                },
                on: {
                    init: function (sw) {
                        updateOfferProgress(sw);
                    },
                    slideChange: function (sw) {
                        updateOfferProgress(sw);
                    },
                    progress: function (sw) {
                        updateOfferProgress(sw);
                    }
                }
            });

            function updateOfferProgress(sw) {
                const bar = document.getElementById('offerProgressBar');
                if (bar) {
                    const p = sw.progress !== undefined ? sw.progress : 0;
                    const minPercent = 33;
                    const calculated = Math.round(minPercent + p * (100 - minPercent));
                    bar.style.width = Math.min(100, Math.max(minPercent, calculated)) + '%';
                }
            }
        }

        initSwiperServices();
        initSwiperOffers();
    });
</script>
@endpush

</x-layouts.app>
