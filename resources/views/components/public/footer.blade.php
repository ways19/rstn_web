<!-- Comprehensive Footer (Public) -->
@php
    $footerAddress = $siteContact['address'];
    $footerPhone = $siteContact['phone'];
    $footerEmail = $siteContact['email'];
    $footerTelHref = $siteContact['emergency_href'];
    $footerWaHref = $siteContact['whatsapp_href'];

    $footerFeaturedServices = \App\Models\Service::where('is_active', true)
        ->where('category', 'unggulan')
        ->latest('created_at')
        ->latest('id')
        ->take(6)
        ->get(['title', 'slug']);
@endphp
<footer style="background-color: #00555e;" class="text-white pt-11 pb-8 border-t border-white/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8">
            <!-- Col 1: Logo & Identity -->
            <div class="lg:col-span-3 space-y-3.5">
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('logo.png') }}" alt="Logo RSUD R.A.A. Tjokronegoro"
                        class="h-11 w-auto bg-white p-1 rounded-lg shrink-0"
                        onerror="this.src='https://ui-avatars.com/api/?name=RSTN&background=007B83&color=fff'">
                    <div class="min-w-0">
                        <span
                            class="text-white font-bold text-sm sm:text-base block leading-tight">{{ $siteContact['site_name'] ?? 'RSUD R.A.A. Tjokronegoro' }}</span>
                        <span class="text-xs text-teal-100 font-medium block mt-0.5">Kabupaten Purworejo</span>
                    </div>
                </div>
                <p class="text-xs sm:text-[13px] text-white/90 leading-relaxed">
                    Rumah Sakit Umum Daerah Kabupaten Purworejo dengan pelayanan kesehatan profesional, aman, dan
                    berorientasi pada keselamatan pasien.
                </p>
            </div>

            <!-- Col 2: Quick Links -->
            <div class="lg:col-span-3">
                <h4
                    class="text-white font-semibold text-xs sm:text-sm uppercase tracking-wider mb-3.5 border-b border-white/20 pb-2">
                    Navigasi Utama</h4>
                <ul class="space-y-2 text-[13px] text-white/90">
                    <li><a href="{{ route('about') }}" class="hover:text-white hover:underline transition">Profil &amp;
                            Visi Misi</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-white hover:underline transition">Layanan
                            Rawat Jalan &amp; Inap</a></li>
                    <li><a href="{{ route('doctors') }}" class="hover:text-white hover:underline transition">Dokter
                            Spesialis</a></li>
                    <li><a href="{{ route('information.registration-flow') }}"
                            class="hover:text-white hover:underline transition">Alur Pendaftaran</a></li>
                    <li><a href="{{ route('information') }}"
                            class="hover:text-white hover:underline transition">Ketersediaan Tempat Tidur</a></li>
                    <li><a href="{{ route('information.inpatient-tariff') }}"
                            class="hover:text-white hover:underline transition">Tarif Rawat Inap</a></li>
                    <li><a href="{{ route('news') }}" class="hover:text-white hover:underline transition">Berita &amp;
                            Informasi PKRS</a></li>
                </ul>
            </div>

            <!-- Col 3: Layanan Unggulan (Otomatis 6 Terbaru dari Database) -->
            <div class="lg:col-span-3">
                <h4
                    class="text-white font-semibold text-xs sm:text-sm uppercase tracking-wider mb-3.5 border-b border-white/20 pb-2">
                    Layanan Unggulan</h4>
                <ul class="space-y-2 text-[13px] text-white/90">
                    @forelse($footerFeaturedServices as $fService)
                        <li class="flex items-center space-x-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-white shrink-0"></span>
                            <a href="{{ route('services.detail', $fService->slug) }}"
                                class="hover:text-white hover:underline transition truncate"
                                title="{{ $fService->title }}">
                                {{ $fService->title }}
                            </a>
                        </li>
                    @empty
                        <li class="flex items-center space-x-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-white shrink-0"></span>
                            <a href="{{ route('services', ['kategori' => 'unggulan']) }}"
                                class="hover:text-white hover:underline transition">Lihat Semua Layanan Unggulan</a>
                        </li>
                    @endforelse
                </ul>
            </div>

            <!-- Col 4: Kontak & Alamat -->
            <div class="lg:col-span-3">
                <h4
                    class="text-white font-semibold text-xs sm:text-sm uppercase tracking-wider mb-3.5 border-b border-white/20 pb-2">
                    Kontak &amp; Lokasi</h4>
                <address class="not-italic text-[13px] text-white/90 space-y-2.5">
                    <p class="flex items-start space-x-2">
                        <svg class="w-4 h-4 text-teal-400 mt-1 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>{{ \App\Models\Setting::get('address', 'Jalan Soekarno Hatta, Borokulon, Banyuurip, Kabupaten Purworejo, Jawa Tengah 54171') }}</span>
                    </p>
                    <p class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-teal-400 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                            </path>
                        </svg>
                        <span>Telp: {{ \App\Models\Setting::get('phone', '(0275) 2973040') }}</span>
                    </p>
                    <p class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-teal-400 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                        <span>{{ \App\Models\Setting::get('email', 'rsutjokronegoro@purworejokab.go.id') }}</span>
                    </p>
                    @foreach ($siteContact['extra_contacts'] ?? [] as $extra)
                        <p class="flex items-start space-x-2">
                            @if ($extra['type'] === 'whatsapp')
                                <svg class="w-4 h-4 text-white mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z" />
                                </svg>
                            @elseif($extra['type'] === 'phone')
                                <svg class="w-4 h-4 text-white mt-0.5 shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            @elseif($extra['type'] === 'email')
                                <svg class="w-4 h-4 text-white mt-0.5 shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            @else
                                <svg class="w-4 h-4 text-white mt-0.5 shrink-0" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            @endif
                            <a href="{{ $extra['href'] }}"
                                @if ($extra['is_external']) target="_blank" rel="noopener noreferrer" @endif
                                class="hover:text-white hover:underline transition break-all leading-snug">
                                {{ $extra['label'] }}: {{ $extra['value'] }}
                            </a>
                        </p>
                    @endforeach
                </address>
            </div>
        </div>

        <!-- Bottom Copyright & Disclaimer -->
        <div
            class="mt-12 pt-6 border-t border-slate-800 text-center md:flex md:justify-between md:items-center text-xs sm:text-sm text-slate-400">
            <p>&copy; {{ date('Y') }}
                {{ \App\Models\Setting::get('site_name', 'RSUD R.A.A. Tjokronegoro Purworejo') }}. Hak Cipta Dilindungi
                Undang-Undang.</p>
            <div class="mt-3 md:mt-0 space-x-4">
                <a href="{{ route('sitemap') }}" class="hover:text-slate-200">Peta Situs (Sitemap)</a>
                <span>•</span>
                <a href="{{ route('robots') }}" class="hover:text-slate-200">Robots.txt</a>
                <span>•</span>
                <a href="{{ route('contact') }}" class="hover:text-slate-200">Pengaduan Masyarakat</a>
            </div>
        </div>
    </div>
</footer>

@php
    $ftrEmergencyRaw = \App\Models\Setting::get('emergency_phone', \App\Models\Setting::get('phone', '02752973040'));
    $ftrEmergencyTel = preg_replace('/[^0-9+]/', '', $ftrEmergencyRaw);

    $ftrWaRaw = \App\Models\Setting::get('whatsapp', '08112521118');
    $ftrWaClean = preg_replace('/[^0-9]/', '', $ftrWaRaw);
    if (str_starts_with($ftrWaClean, '0')) {
        $ftrWaClean = '62' . substr($ftrWaClean, 1);
    }
@endphp

<!-- Mobile Sticky Quick Action Bar -->
<div
    class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 dark:bg-slate-900/95 backdrop-blur-md border-t border-slate-200 dark:border-slate-800 px-2 py-1.5 shadow-2xl grid grid-cols-4 text-center text-[11px] font-semibold">
    <!-- 1. IGD -->
    <a href="tel:{{ $ftrEmergencyTel }}"
        class="flex flex-col items-center justify-center text-red-600 dark:text-red-400 py-1 hover:opacity-80 transition group">
        <div class="p-1 rounded-xl group-hover:bg-red-50 dark:group-hover:bg-red-950/40 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                </path>
            </svg>
        </div>
        <span class="mt-0.5">IGD</span>
    </a>

    <!-- 2. Dokter (Jadwal & Spesialis) -->
    <a href="{{ route('doctors') }}"
        class="flex flex-col items-center justify-center text-slate-700 dark:text-slate-200 py-1 hover:text-teal-600 dark:hover:text-teal-400 transition group">
        <div
            class="p-1 rounded-xl text-teal-700 dark:text-teal-400 group-hover:bg-teal-50 dark:group-hover:bg-teal-950/40 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </div>
        <span class="mt-0.5">Dokter</span>
    </a>

    <!-- 3. Kamar (Ketersediaan Bed Rawat Inap) -->
    <a href="{{ route('information') }}#bed"
        class="flex flex-col items-center justify-center text-slate-700 dark:text-slate-200 py-1 hover:text-blue-600 dark:hover:text-blue-400 transition group">
        <div
            class="p-1 rounded-xl text-blue-600 dark:text-blue-400 group-hover:bg-blue-50 dark:group-hover:bg-blue-950/40 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
            </svg>
        </div>
        <span class="mt-0.5">Kamar</span>
    </a>

    <!-- 4. Hotline (WhatsApp Resmi) -->
    <a href="https://wa.me/{{ $ftrWaClean }}" target="_blank" rel="noopener"
        class="flex flex-col items-center justify-center text-emerald-600 dark:text-emerald-400 py-1 hover:opacity-80 transition group">
        <div class="p-1 rounded-xl group-hover:bg-emerald-50 dark:group-hover:bg-emerald-950/40 transition">
            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                <path
                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
            </svg>
        </div>
        <span class="mt-0.5">Hotline</span>
    </a>
</div>
