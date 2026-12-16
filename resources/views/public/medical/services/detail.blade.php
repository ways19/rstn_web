<x-layouts.app :title="$service['title'] . ' — RSUD R.A.A. Tjokronegoro'" :meta-description="$service['excerpt'] ?: Str::limit(strip_tags($service['description'] ?? ''), 160)" :og-image="$service['image'] ?? null">
@if(! empty($subServices) && (is_countable($subServices) ? count($subServices) > 0 : $subServices->isNotEmpty()))
    <x-page-header :title="$service['title']" :description="$service['excerpt'] ?: Str::limit(strip_tags($service['description'] ?? ''), 160)" />
@endif

{{-- Breadcrumb --}}
@php
    $parentUrl = null;
    if (! empty($service->parent)) {
        if ($service->parent->slug === 'rawat-inap' || $service->parent->category === 'rawat-inap') {
            $parentUrl = route('services', ['kategori' => 'rawat-inap']);
        } elseif ($service->parent->slug === 'rawat-jalan' || $service->parent->category === 'rawat-jalan') {
            $parentUrl = route('services', ['kategori' => 'rawat-jalan']);
        } else {
            $parentUrl = route('services.detail', $service->parent->slug);
        }
    }
@endphp
<div class="bg-slate-50 border-b border-slate-200/60">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="py-2.5">
            <nav class="flex flex-wrap items-center gap-2 text-xs sm:text-sm" aria-label="Breadcrumb">
                @if(! empty($cameFromHome))
                    <a href="{{ route('home') }}" class="font-medium text-slate-500 hover:text-[#007b83]">Beranda</a>
                @else
                    <a href="{{ route('services') }}" class="font-medium text-slate-500 hover:text-[#007b83]">Layanan</a>
                    @if($service->category === 'penunjang-non-medis')
                        <span class="text-slate-300">&rsaquo;</span>
                        <a href="{{ route('services', ['kategori' => 'penunjang-non-medis']) }}" class="font-medium text-slate-500 hover:text-[#007b83]">Penunjang Non Medis</a>
                    @endif
                    @if(! empty($service->parent))
                        <span class="text-slate-300">&rsaquo;</span>
                        <a href="{{ $parentUrl }}" class="font-medium text-slate-500 hover:text-[#007b83]">{{ $service->parent->title }}</a>
                    @endif
                @endif
                <span class="text-slate-300">&rsaquo;</span>
                <span class="font-semibold text-[#007b83]">{{ $service['title'] }}</span>
                @if(! empty($service['tag']) && strtolower($service['tag']) !== 'poliklinik spesialis')
                    <span class="ml-1 rounded-full border border-teal-200 bg-teal-50 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-[#007b83]">{{ $service['tag'] }}</span>
                @endif
            </nav>
        </div>
    </div>
</div>

@if(! empty($subServices) && (is_countable($subServices) ? count($subServices) > 0 : $subServices->isNotEmpty()))
@php
    $isRawatInap = ($service->slug === 'rawat-inap' || $service->category === 'rawat-inap');
    $isRawatJalan = ($service->slug === 'rawat-jalan' || $service->category === 'rawat-jalan');
    $subTypeLabel = $isRawatInap ? 'Ruangan Rawat Inap' : ($isRawatJalan ? 'Poliklinik' : 'Unit Layanan');
@endphp
<!-- Daftar Sub-Layanan / Poliklinik / Ruangan (Card Simpel Tanpa Banner Foto) -->
<section class="pt-5 sm:pt-6 pb-14 bg-slate-50" x-data="{
    search: '',
    isRawatInap: {{ $isRawatInap ? 'true' : 'false' }},
    items: {{ Js::from($subServices->map(fn ($s) => [
        'id' => $s->id,
        'title' => $s->title,
        'slug' => $s->slug,
        'tag' => $s->tag,
        'icon_bg' => $s->icon_bg,
        'icon_svg' => $s->icon_svg,
        'facilities' => $s->preview_facilities ?? (is_array($s->facilities) ? array_slice($s->facilities, 0, 3) : []),
        'doctors_count' => (int) ($s->doctors_count ?? 0),
        'url' => route('services.detail', $s->slug),
    ])->values()) }},
    get filtered() {
        const q = this.search.toLowerCase().trim();
        if (!q) return this.items;
        return this.items.filter(item => 
            item.title.toLowerCase().includes(q) || (item.tag && item.tag.toLowerCase().includes(q))
        );
    }
}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
        <!-- Toolbar Pencarian Ringkas -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 sm:gap-4 text-xs sm:text-sm text-slate-500">
                <div>
                    <span class="font-bold text-slate-800" x-text="filtered.length + ' {{ $subTypeLabel }} Tersedia'"></span>
                    <span class="ml-1 hidden md:inline">&mdash; Klik {{ strtolower($subTypeLabel) }} untuk melihat detail fasilitas &amp; layanan</span>
                </div>
                @if($isRawatInap)
                    <a
                        href="{{ route('information') }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-teal-50 hover:bg-[#007b83] text-[#007b83] hover:text-white border border-teal-200 text-xs font-bold transition shadow-2xs group shrink-0 w-fit"
                    >
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        <span>Cek Ketersediaan Kamar (Bed)</span>
                        <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                @endif
            </div>
            <div class="relative w-full sm:w-72">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4 text-[#007b83]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input
                    type="text"
                    x-model="search"
                    placeholder="Cari {{ strtolower($subTypeLabel) }}..."
                    class="w-full pl-9 pr-8 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition shadow-2xs"
                >
                <button
                    type="button"
                    x-show="search"
                    @click="search = ''"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-rose-600 text-xs font-bold cursor-pointer"
                >
                    ✕
                </button>
            </div>
        </div>

        <!-- Grid Card (Bersih, Ringkas, dengan Ikon Tematik Modern) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-4">
            <template x-for="item in filtered" :key="item.id">
                <a
                    :href="item.url"
                    class="bg-white border border-slate-200/80 hover:border-[#007b83]/70 rounded-2xl p-4 transition-all duration-200 hover:shadow-md group flex items-center justify-between gap-3.5"
                >
                    <div class="flex items-center gap-3.5 min-w-0">
                        <!-- Ikon Medis Vektor Tematik di Kiri -->
                        <div class="w-12 h-12 sm:w-13 sm:h-13 rounded-2xl flex items-center justify-center shrink-0 transition-all duration-300 group-hover:scale-105 border shadow-2xs"
                             :class="item.icon_bg || 'bg-teal-50 text-[#007b83] border-teal-200/80'">
                            <div x-html="item.icon_svg" class="flex items-center justify-center"></div>
                        </div>

                        <div class="min-w-0 space-y-0.5">
                            <h2 class="text-sm sm:text-[15px] font-bold text-slate-900 group-hover:text-[#007b83] transition truncate" x-text="item.title"></h2>
                            
                            <template x-if="isRawatInap">
                                <div>
                                    <p class="text-xs text-slate-500 font-medium" x-text="item.tag || 'Kelas Perawatan'"></p>
                                </div>
                            </template>

                            <template x-if="!isRawatInap">
                                <div>
                                    <div class="flex items-center gap-1.5 text-xs text-slate-500">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                        <span class="truncate" x-text="item.doctors_count > 0 ? (item.doctors_count + ' Dokter Spesialis Siaga') : 'Poliklinik Spesialis'"></span>
                                    </div>
                                    <div class="pt-0.5" x-show="item.tag">
                                        <span class="inline-block text-[10px] font-semibold text-teal-700 bg-teal-50 px-2 py-0.5 rounded-md truncate max-w-[200px]" x-text="item.tag"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Tombol Panah Kanan Modern -->
                    <span class="w-8 h-8 rounded-xl bg-slate-50 group-hover:bg-[#007b83] text-slate-400 group-hover:text-white flex items-center justify-center shrink-0 transition-all duration-200 shadow-2xs group-hover:translate-x-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                    </span>
                </a>
            </template>
        </div>

        <!-- Empty Search State -->
        <div x-show="filtered.length === 0" x-cloak class="text-center py-12 bg-white rounded-2xl border border-slate-200">
            <p class="text-sm font-semibold text-slate-700" x-text="'{{ $subTypeLabel }} tidak ditemukan'"></p>
            <p class="text-xs text-slate-500 mt-1">Tidak ada {{ strtolower($subTypeLabel) }} yang cocok dengan kata kunci "<span class="font-semibold" x-text="search"></span>".</p>
            <button type="button" @click="search = ''" class="mt-3 px-4 py-1.5 rounded-xl text-xs font-semibold bg-teal-50 text-[#007b83] hover:bg-teal-100 transition cursor-pointer">
                Tampilkan Semua {{ $subTypeLabel }}
            </button>
        </div>
    </div>
</section>
@else
<!-- Detail Content -->
<section class="pt-4 pb-12 sm:pt-6 sm:pb-16 bg-slate-50 min-h-[70vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @php
            $rawPanoramas = method_exists($service, 'getPanoramaItems')
                ? $service->getPanoramaItems()
                : (! empty($service['image_360']) ? [['src' => $service['image_360'], 'label' => '']] : []);

            $panoramaItems = collect($rawPanoramas)->values()->map(function ($item, $idx) {
                $src = trim((string) ($item['src'] ?? ''));

                $isEmbed = str_contains($src, 'google.com/maps/embed')
                    || str_contains($src, 'kuula.co')
                    || str_contains($src, 'matterport.com')
                    || str_contains($src, 'panoraven.com')
                    || str_contains($src, '<iframe');

                if (! $isEmbed && $src !== '' && ! str_starts_with($src, 'http://') && ! str_starts_with($src, 'https://')) {
                    $src = asset(ltrim($src, '/'));
                }

                return [
                    'src' => $src,
                    'label' => trim((string) ($item['label'] ?? '')) ?: ('Sudut ' . ($idx + 1)),
                    'is_embed' => $isEmbed,
                    'is_iframe_html' => str_contains($src, '<iframe'),
                ];
            })->filter(fn ($i) => $i['src'] !== '')->values();

            $has360 = $panoramaItems->isNotEmpty();
            $galleryPhotos = collect(method_exists($service, 'getGalleryPhotos') ? $service->getGalleryPhotos() : (!empty($service['image']) ? [$service['image']] : []))->map(function($p) {
                if (str_starts_with($p, 'http://') || str_starts_with($p, 'https://')) {
                    return $p;
                }
                return asset(ltrim($p, '/'));
            })->values();
            $hasNormal = $galleryPhotos->isNotEmpty();
            $normalPhotoSource = $galleryPhotos->first();
            $hasAnyPhoto = $has360 || $hasNormal;
            $hasBoth = $has360 && $hasNormal;
            $panoramaSource = $has360 ? $panoramaItems->first()['src'] : null;
            $isEmbed360 = $has360 ? (bool) $panoramaItems->first()['is_embed'] : false;
            $initialViewMode = $has360 ? '360' : 'photo';
            $displayProcedures = (! empty($service->procedures) && is_array($service->procedures) && count($service->procedures) > 0)
                ? $service->procedures
                : \App\Models\Service::defaultProcedures();

            if ($service->category === 'darurat' && (empty($service->procedures) || (is_array($service->procedures) && str_contains(implode(' ', $service->procedures), 'SAPA RSTN')))) {
                $displayProcedures = [
                    'Pasien tiba di IGD langsung diarahkan ke Ruang Triase / Resusitasi untuk penanganan darurat tanpa antre.',
                    'Pemeriksaan derajat kegawatan serta tindakan penyelamatan jiwa (life-saving) oleh tim dokter & perawat jaga.',
                    'Keluarga atau pendamping pasien melakukan pendaftaran identitas & verifikasi berkas di loket admisi IGD.',
                    'Pemeriksaan penunjang darurat CITO (Laboratorium CITO, Rontgen Digital, atau EKG) sesuai indikasi medis.',
                    'Tindak lanjut perawatan: transfer ke Rawat Inap, Kamar Bedah (IBS), ICU, rujukan rumah sakit, atau rawat jalan.'
                ];
            }

            $hasDoctors = isset($poliDoctors) && $poliDoctors->isNotEmpty();
        @endphp

        @if($hasAnyPhoto && $has360)
            @push('styles')
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"/>
                <style>
                    .pnlm-container {
                        background: #0f172a !important;
                        font-family: inherit !important;
                    }
                    .pnlm-load-box {
                        background-color: rgba(15, 23, 42, 0.85) !important;
                        border-radius: 1rem !important;
                    }
                </style>
            @endpush
        @endif

        <!-- Tombol Kembali (Di Luar Pembungkus Card) -->
        <div class="mb-5 sm:mb-6">
            @if(! empty($cameFromHome))
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-600 hover:text-[#007b83] transition group">
                    <span class="w-7 h-7 rounded-lg bg-white border border-slate-200/90 shadow-2xs flex items-center justify-center text-slate-500 group-hover:bg-[#007b83] group-hover:text-white group-hover:border-[#007b83] transition">
                        <svg class="w-3.5 h-3.5 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </span>
                    <span>Kembali ke Beranda</span>
                </a>
            @elseif(! empty($service->parent))
                <a href="{{ $parentUrl }}" class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-600 hover:text-[#007b83] transition group">
                    <span class="w-7 h-7 rounded-lg bg-white border border-slate-200/90 shadow-2xs flex items-center justify-center text-slate-500 group-hover:bg-[#007b83] group-hover:text-white group-hover:border-[#007b83] transition">
                        <svg class="w-3.5 h-3.5 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </span>
                    <span>Kembali ke {{ $service->parent->title }}</span>
                </a>
            @else
                <a href="{{ route('services') }}" class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-600 hover:text-[#007b83] transition group">
                    <span class="w-7 h-7 rounded-lg bg-white border border-slate-200/90 shadow-2xs flex items-center justify-center text-slate-500 group-hover:bg-[#007b83] group-hover:text-white group-hover:border-[#007b83] transition">
                        <svg class="w-3.5 h-3.5 group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </span>
                    <span>Kembali ke Semua Layanan</span>
                </a>
            @endif
        </div>

        <div class="space-y-5 sm:space-y-6">
        <!-- BAGIAN ATAS: JUDUL & DESKRIPSI (KIRI) BERSAMPINGAN DENGAN FOTO/360° (KANAN) -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 sm:p-6 lg:p-7 space-y-6">
            
            <div class="grid grid-cols-1 {{ $hasNormal ? 'md:grid-cols-12 gap-6 lg:gap-8 items-start' : '' }}">
                <!-- Kolom Kiri: Judul Layanan & Deskripsi (50%) -->
                <div class="{{ $hasNormal ? 'md:col-span-6' : 'w-full' }} space-y-3.5">
                    <!-- Judul Layanan & Tag -->
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">{{ $service['title'] }}</h1>
                        @if(! empty($service['tag']))
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-teal-50 text-[#007b83] border border-teal-200">
                                {{ $service['tag'] }}
                            </span>
                        @endif
                    </div>

                    @php
                        $displayDesc = !empty($service['description']) ? $service['description'] : ($service['excerpt'] ?? '');
                    @endphp
                    @if(! empty($displayDesc))
                        <div class="text-sm sm:text-base text-slate-600 leading-relaxed space-y-2.5 font-normal">
                            {!! nl2br(e($displayDesc)) !!}
                        </div>
                    @endif

                    @if($service->category === 'rawat-inap' || (!empty($service->parent) && ($service->parent->category === 'rawat-inap' || $service->parent->slug === 'rawat-inap')))
                        <div class="pt-2">
                            <a
                                href="{{ route('information') }}"
                                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-[#007b83] text-[#007b83] hover:text-white border border-teal-200 hover:border-[#007b83] text-xs sm:text-sm font-bold transition-all shadow-2xs group"
                            >
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                </span>
                                <svg class="w-4 h-4 text-[#007b83] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                                <span>Cek Ketersediaan Kamar (Bed) Terkini</span>
                                <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>

                @if($hasNormal)
                    <!-- Kolom Kanan: FOTO UTAMA RUANGAN (GAMBAR UTAMA) -->
                    <div class="md:col-span-6 space-y-2">
                        <div 
                            class="relative rounded-2xl overflow-hidden bg-slate-900 h-72 sm:h-80 lg:h-[330px] xl:h-[360px] border border-slate-200 shadow-md group cursor-pointer"
                            @click="if (window.openServiceGallery) window.openServiceGallery(@js($galleryPhotos->toArray()), @js($service['title']), 0)"
                            role="button"
                            tabindex="0"
                            aria-label="Lihat foto utama {{ $service['title'] }}"
                        >
                            <img
                                src="{{ $normalPhotoSource }}"
                                alt="{{ $service['title'] }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                            >

                            <!-- Overlay Hover -->
                            <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="px-3.5 py-1.5 rounded-full bg-black/60 backdrop-blur-md text-white text-xs font-semibold flex items-center gap-2 border border-white/20 shadow-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                                    </svg>
                                    <span>Klik untuk melihat foto layar penuh</span>
                                </span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Tindakan Medis / Fasilitas & Kapabilitas -->
            @if(! empty($service['facilities']) && count($service['facilities']) > 0)
                @php
                    $facilityDescriptions = \App\Models\Service::defaultFacilityDescriptions();
                @endphp
                <div class="space-y-3 pt-4 border-t border-slate-100">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                        <div class="flex items-center gap-2">
                            <span class="w-1 h-3.5 rounded-full bg-[#007b83]"></span>
                            <span class="text-xs font-bold text-slate-900 uppercase tracking-wider">
                                @if($service->category === 'rawat-inap')
                                    Fasilitas &amp; Kelengkapan Ruangan
                                @elseif($service->category === 'darurat')
                                    Fasilitas &amp; Layanan Kedaruratan (24 Jam)
                                @elseif($service->category === 'penunjang')
                                    Fasilitas &amp; Layanan Penunjang Medis
                                @else
                                    Tindakan Medis &amp; Layanan Pemeriksaan
                                @endif
                            </span>
                        </div>
                        <span class="text-[11px] text-slate-400 font-medium">
                            @if($service->category === 'darurat')
                                {{ count($service['facilities']) }} Fasilitas Siaga 24 Jam
                            @elseif($service->category === 'rawat-inap')
                                {{ count($service['facilities']) }} Fasilitas Ruangan
                            @else
                                Tersedia {{ count($service['facilities']) }} Pelayanan
                            @endif
                        </span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                        @foreach($service['facilities'] as $fac)
                            @php
                                if (is_array($fac)) {
                                    $facTitle = $fac['title'] ?? ($fac['name'] ?? '');
                                    $facDesc = $fac['description'] ?? ($fac['desc'] ?? null);
                                } elseif (str_contains($fac, ':')) {
                                    [$facTitle, $facDesc] = explode(':', $fac, 2);
                                } elseif (str_contains($fac, ' - ') && mb_strlen($fac) > 40) {
                                    [$facTitle, $facDesc] = explode(' - ', $fac, 2);
                                } else {
                                    $facTitle = $fac;
                                    $key = mb_strtolower(trim($fac));
                                    $facDesc = $facilityDescriptions[$key] ?? null;
                                }

                                if (empty($facDesc) && ! empty($facTitle)) {
                                    $key = mb_strtolower(trim($facTitle));
                                    $facDesc = $facilityDescriptions[$key] ?? null;
                                }
                            @endphp
                            <div class="group p-3 sm:py-3.5 sm:px-4 rounded-xl bg-slate-50/70 hover:bg-white border border-slate-200/80 hover:border-teal-300 hover:shadow-2xs transition-all duration-200 flex items-center gap-3">
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-teal-50 border border-teal-200/70 text-[#007b83] flex items-center justify-center shrink-0 group-hover:bg-[#007b83] group-hover:text-white transition-colors duration-200 shadow-2xs">
                                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1 flex flex-col justify-center {{ !empty($facDesc) ? 'space-y-1' : '' }}">
                                    <h4 class="font-bold text-slate-900 text-xs sm:text-[13px] leading-snug group-hover:text-[#007b83] transition-colors">
                                        {{ trim($facTitle) }}
                                    </h4>
                                    @if(! empty($facDesc))
                                        <p class="text-slate-600 text-[11px] sm:text-xs leading-relaxed">
                                            {{ trim($facDesc) }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

        <!-- 3. BAGIAN BAWAH: DAFTAR DOKTER BERSAMPINGAN DENGAN ALUR PENDAFTARAN (SIDE-BY-SIDE) -->
        @php
            $isPoliSubService = ($service->parent && $service->parent->slug === 'rawat-jalan') || str_starts_with(strtolower($service->slug), 'poli-');
            $showProcedures = $isPoliSubService && !empty($displayProcedures);
        @endphp

        @if($hasDoctors || $showProcedures)
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 sm:gap-5 items-stretch">

            @if($hasDoctors)
                <!-- SISI KIRI: DAFTAR DOKTER SPESIALIS & JADWAL (7 COLS jika ada alur pendaftaran poli, 12 COLS jika tanpa alur) -->
                <div class="{{ $showProcedures ? 'md:col-span-7' : 'md:col-span-12' }} bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 flex flex-col justify-between space-y-3">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                        <div>
                            <span class="text-xs font-bold text-slate-900 uppercase tracking-wider block">Dokter Spesialis &amp; Jadwal Praktik</span>
                            <span class="text-[11px] text-slate-400">Pilih dokter untuk pendaftaran antrean</span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Aktif Melayani
                        </span>
                    </div>

                    <div class="space-y-3 flex-1 flex flex-col justify-center">
                        @foreach($poliDoctors as $doc)
                            <div class="p-3.5 rounded-xl bg-slate-50/80 border border-slate-200 hover:border-teal-400 transition space-y-2.5">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <img
                                            src="{{ $doc->photo ?: 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=200&q=80' }}"
                                            alt="{{ $doc->name }}"
                                            class="w-12 h-12 rounded-xl object-cover border border-teal-200 shrink-0"
                                        >
                                        <div class="min-w-0">
                                            <h3 class="text-xs sm:text-sm font-bold text-slate-900 leading-snug truncate">{{ $doc->name }}</h3>
                                            <p class="text-xs text-slate-500 truncate">{{ $doc->speciality ?: 'Dokter Penanggung Jawab Pelayanan' }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <a href="{{ $doc->profile_url }}" class="px-2.5 py-1.5 bg-white border border-slate-200 hover:border-teal-300 text-slate-700 text-xs font-semibold rounded-lg transition" title="Lihat Profil">
                                            Profil
                                        </a>
                                        <a href="https://sapa.rstjokronegoro.id/jadwal-dokter" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold rounded-lg transition shadow-2xs">
                                            Daftar
                                        </a>
                                    </div>
                                </div>

                                <!-- Jadwal Lengkap -->
                                <div class="bg-white p-2 rounded-lg border border-slate-200/70 text-xs space-y-1">
                                    @if(! empty($doc->schedule_items))
                                        @foreach($doc->schedule_items as $item)
                                            <div class="flex justify-between items-center text-slate-700">
                                                <span class="font-semibold text-slate-900">{{ $item['days'] }}</span>
                                                <span class="font-mono text-[11px] bg-slate-50 px-2 py-0.5 rounded border border-slate-200">{{ $item['time'] ?: '-' }}</span>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="text-slate-600 text-[11px]">{{ $doc->schedule ?: 'Jadwal praktik menyesuaikan operasional poliklinik.' }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-400 text-[11px]">Informasi jadwal dokter dapat berubah sewaktu-waktu</span>
                        <a href="{{ route('doctors') }}" class="font-bold text-[#007b83] hover:underline text-xs">Lihat Semua Dokter &rarr;</a>
                    </div>
                </div>
            @endif

            @if($showProcedures)
                <!-- SISI KANAN: ALUR PENDAFTARAN & PANDUAN KUNJUNGAN (5 COLS atau 12 COLS jika tanpa dokter) -->
                <div class="{{ $hasDoctors ? 'md:col-span-5' : 'md:col-span-12' }} bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 flex flex-col justify-between space-y-3">
                    <div class="border-b border-slate-100 pb-2">
                        <span class="text-xs font-bold text-slate-900 uppercase tracking-wider block">
                            {{ $service->category === 'darurat' ? 'Alur Pelayanan Gawat Darurat (IGD)' : 'Alur & Cara Pendaftaran' }}
                        </span>
                        <span class="text-xs text-slate-500">
                            {{ $service->category === 'darurat' ? 'Tata laksana penanganan pasien darurat 24 jam' : 'Panduan mudah berobat ke poli' }}
                        </span>
                    </div>

                    <!-- Langkah Vertikal Bersih Berurutan -->
                    <div class="space-y-2 text-xs flex-1 flex flex-col justify-center">
                        @foreach($displayProcedures as $index => $proc)
                            <div class="flex items-start gap-2.5 p-2 rounded-xl bg-slate-50 border border-slate-200/70">
                                <span class="w-5 h-5 rounded-full bg-[#007b83] text-white font-bold text-[10px] flex items-center justify-center shrink-0 mt-0.5 shadow-2xs">
                                    {{ $index + 1 }}
                                </span>
                                <div>
                                    <span class="text-slate-800 leading-snug block">
                                        {!! str_replace('SAPA RSTN', '<strong>SAPA RSTN</strong>', e(preg_replace('/^\d+[\.\)\-]\s*/', '', $proc))) !!}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Box Kontak Hotline Bawah -->
                    <div class="pt-2 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <span class="text-slate-500 text-[11px]">Bantuan Informasi:</span>
                        <div class="flex items-center gap-3">
                            <a href="tel:{{ $siteContact['emergency_href'] }}" class="font-bold text-red-600 hover:underline">{{ $siteContact['emergency_phone'] }}</a>
                            @if(!empty($siteContact['igd_whatsapp_href']) && (stripos($service->slug ?? '', 'igd') !== false || stripos($service->title ?? '', 'IGD') !== false || stripos($service->title ?? '', 'Gawat Darurat') !== false))
                                <a href="https://wa.me/{{ $siteContact['igd_whatsapp_href'] }}" target="_blank" rel="noopener noreferrer" class="font-bold text-emerald-600 hover:underline">WA IGD: {{ $siteContact['igd_whatsapp'] }}</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

        </div>
        @endif

        <!-- 4. FASILITAS RUANGAN: GALERI FOTO (3 KOLOM) & 360° VIRTUAL TOUR -->
        @php
            // Foto utama hanya tampil di kanan atas (sebelah judul & deskripsi), tidak diulang di galeri fasilitas
            $displayGallery = $galleryPhotos->slice(1)->filter(fn($p) => $p !== $normalPhotoSource)->values();
            $hasBottomMedia = $has360 || $displayGallery->isNotEmpty();
            $showBothTabs = $has360 && $displayGallery->isNotEmpty();
        @endphp
        @if($hasBottomMedia)
            <div
                x-data="{
                    activeMediaTab: '{{ $has360 && $displayGallery->isEmpty() ? '360' : 'photo' }}',
                    panoramas: @js($panoramaItems->toArray()),
                    activePanoIndex: 0,
                    autoRotate: false,
                    viewer: null,
                    isFullSphere: true,
                    panDirection: 1,
                    panTimer: null,
                    isDragging: false,
                    yawLimit: 180,
                    get activePano() {
                        return this.panoramas[this.activePanoIndex] || null;
                    },
                    activate360Tab() {
                        this.activeMediaTab = '360';
                        this.$nextTick(() => {
                            if (this.activePano?.is_embed) return;
                            if (!this.viewer) {
                                this.initViewer();
                            } else if (typeof this.viewer.resize === 'function') {
                                this.viewer.resize();
                            }
                        });
                    },
                    destroyViewer() {
                        if (this.panTimer) {
                            clearInterval(this.panTimer);
                            this.panTimer = null;
                        }
                        this.autoRotate = false;
                        if (this.viewer && typeof this.viewer.destroy === 'function') {
                            try { this.viewer.destroy(); } catch (e) {}
                        }
                        this.viewer = null;
                        if (this.$refs.panoContainer) {
                            this.$refs.panoContainer.innerHTML = '';
                        }
                    },
                    selectPano(idx) {
                        if (idx < 0 || idx >= this.panoramas.length || idx === this.activePanoIndex) return;
                        this.activePanoIndex = idx;
                        this.$nextTick(() => {
                            this.destroyViewer();
                            if (this.activePano && !this.activePano.is_embed) {
                                this.initViewer();
                            }
                        });
                    },
                    prevPano() {
                        if (this.panoramas.length <= 1) return;
                        this.selectPano((this.activePanoIndex - 1 + this.panoramas.length) % this.panoramas.length);
                    },
                    nextPano() {
                        if (this.panoramas.length <= 1) return;
                        this.selectPano((this.activePanoIndex + 1) % this.panoramas.length);
                    },
                    initViewer() {
                        if (!this.panoramas.length) return;
                        const current = this.activePano;
                        if (!current || current.is_embed) return;
                        const src = current.src;
                        const requestedIndex = this.activePanoIndex;

                        const bootWithDimensions = (w, h) => {
                            if (!window.pannellum || !this.$refs.panoContainer || this.activePanoIndex !== requestedIndex) return;
                            this.destroyViewer();
                            const ratio = (w && h) ? (w / h) : 2;
                            this.isFullSphere = (ratio >= 1.85 && ratio <= 2.18);

                            let haov = 360;
                            let vaov = 180;
                            let hfov = 75;
                            let minHfov = 40;
                            let maxHfov = 100;
                            let minPitch = -85;
                            let maxPitch = 85;
                            let minYaw = -180;
                            let maxYaw = 180;
                            let pitch = 0;

                            if (!this.isFullSphere) {
                                if (ratio > 2.18) {
                                    vaov = 56;
                                    haov = Math.min(350, Math.round(vaov * ratio));
                                    hfov = 62;
                                    minHfov = 35;
                                    maxHfov = 72;
                                    minPitch = -14;
                                    maxPitch = 14;
                                    this.yawLimit = Math.max(20, (haov / 2) - (hfov / 2) - 4);
                                    minYaw = -(haov / 2) + 5;
                                    maxYaw = (haov / 2) - 5;
                                } else {
                                    haov = 130;
                                    vaov = Math.round(haov / Math.max(1.2, ratio));
                                    hfov = 65;
                                    minHfov = 40;
                                    maxHfov = 75;
                                    minPitch = -12;
                                    maxPitch = 12;
                                    this.yawLimit = 25;
                                    minYaw = -55;
                                    maxYaw = 55;
                                }
                            }

                            this.viewer = window.pannellum.viewer(this.$refs.panoContainer, {
                                type: 'equirectangular',
                                panorama: src,
                                autoLoad: true,
                                autoRotate: 0,
                                compass: false,
                                showControls: false,
                                mouseZoom: true,
                                friction: 0.08,
                                pitch: pitch,
                                hfov: hfov,
                                minHfov: minHfov,
                                maxHfov: maxHfov,
                                haov: haov,
                                vaov: vaov,
                                minPitch: minPitch,
                                maxPitch: maxPitch,
                                minYaw: minYaw,
                                maxYaw: maxYaw,
                            });
                        };

                        const loadAndMeasure = () => {
                            const img = new Image();
                            img.onload = () => bootWithDimensions(img.naturalWidth, img.naturalHeight);
                            img.onerror = () => bootWithDimensions(2048, 1024);
                            img.src = src;
                        };

                        if (window.pannellum) {
                            loadAndMeasure();
                        } else {
                            const script = document.createElement('script');
                            script.src = 'https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js';
                            script.onload = loadAndMeasure;
                            document.head.appendChild(script);
                        }
                    },
                    startPingPongPan() {
                        if (this.panTimer) clearInterval(this.panTimer);
                        this.panTimer = setInterval(() => {
                            if (!this.viewer || !this.autoRotate || this.isDragging || this.activeMediaTab !== '360') return;
                            let currentYaw = this.viewer.getYaw();
                            let nextYaw = currentYaw + (this.panDirection * 0.25);
                            if (nextYaw >= this.yawLimit) {
                                nextYaw = this.yawLimit;
                                this.panDirection = -1;
                            } else if (nextYaw <= -this.yawLimit) {
                                nextYaw = -this.yawLimit;
                                this.panDirection = 1;
                            }
                            this.viewer.setYaw(nextYaw, false);
                        }, 30);
                    },
                    toggleAutoRotate() {
                        if (!this.viewer) return;
                        if (this.autoRotate) {
                            if (this.isFullSphere) {
                                this.viewer.stopAutoRotate();
                            } else {
                                if (this.panTimer) clearInterval(this.panTimer);
                            }
                            this.autoRotate = false;
                        } else {
                            if (this.isFullSphere) {
                                this.viewer.startAutoRotate(-2);
                            } else {
                                this.startPingPongPan();
                            }
                            this.autoRotate = true;
                        }
                    },
                    zoomIn() {
                        if (this.viewer) this.viewer.setHfov(this.viewer.getHfov() - 8);
                    },
                    zoomOut() {
                        if (this.viewer) this.viewer.setHfov(this.viewer.getHfov() + 8);
                    },
                    resetView() {
                        if (!this.viewer) return;
                        this.viewer.setPitch(0);
                        this.viewer.setYaw(0);
                    },
                    fullscreen() {
                        if (this.viewer) this.viewer.toggleFullscreen();
                    }
                }"
                x-init="if (activeMediaTab === '360' && activePano && !activePano.is_embed) initViewer()"
                @mousedown="isDragging = true"
                @mouseup.window="isDragging = false"
                @touchstart.passive="isDragging = true"
                @touchend.window="isDragging = false"
                class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 sm:p-6 space-y-4"
            >
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3">
                    <div>
                        <span class="text-xs font-bold text-slate-900 uppercase tracking-wider block">Fasilitas Ruangan</span>
                        @if($showBothTabs)
                            <p class="text-xs text-slate-500 mt-0.5">Dokumentasi foto fasilitas dan eksplorasi visual interaktif 360°.</p>
                        @elseif($has360)
                            <p class="text-xs text-slate-500 mt-0.5">Eksplorasi visual interaktif ruangan 360°.</p>
                        @else
                            <p class="text-xs text-slate-500 mt-0.5">Dokumentasi foto fasilitas ruangan pelayanan.</p>
                        @endif
                    </div>

                    @if($showBothTabs)
                        <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-semibold self-start sm:self-auto">
                            <button
                                type="button"
                                @click="activeMediaTab = 'photo'"
                                :class="activeMediaTab === 'photo' ? 'bg-white text-[#007b83] shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900'"
                                class="px-3.5 py-1.5 rounded-lg transition cursor-pointer flex items-center gap-1.5"
                            >
                                <span>📷</span>
                                <span>Foto Standar</span>
                                <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-teal-50 text-teal-800 font-bold border border-teal-200">
                                    {{ $displayGallery->count() }}
                                </span>
                            </button>
                            <button
                                type="button"
                                @click="activate360Tab()"
                                :class="activeMediaTab === '360' ? 'bg-white text-[#007b83] shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900'"
                                class="px-3.5 py-1.5 rounded-lg transition cursor-pointer flex items-center gap-1.5"
                            >
                                <span>🌐</span>
                                <span>360° Virtual Tour</span>
                                @if($panoramaItems->count() > 1)
                                    <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-teal-50 text-teal-800 font-bold border border-teal-200">
                                        {{ $panoramaItems->count() }}
                                    </span>
                                @endif
                            </button>
                        </div>
                    @endif
                </div>

                <!-- TAB KONTEN 1: GALERI FOTO (3 KOLOM ALIAS 3 GAMBAR) -->
                @if($displayGallery->isNotEmpty())
                    <div x-show="activeMediaTab === 'photo'" {{ $has360 && $displayGallery->isEmpty() ? 'x-cloak' : '' }} class="space-y-3">
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach($displayGallery->take(3) as $subIdx => $subPhoto)
                                @php
                                    $realPhotoIndex = $galleryPhotos->search($subPhoto);
                                    if ($realPhotoIndex === false) $realPhotoIndex = $subIdx;
                                @endphp
                                <div
                                    @click="if (window.openServiceGallery) window.openServiceGallery(@js($galleryPhotos->toArray()), @js($service['title']), {{ $realPhotoIndex }})"
                                    class="relative aspect-video rounded-2xl overflow-hidden border border-slate-200 bg-slate-900 group cursor-pointer shadow-2xs hover:shadow-md transition"
                                    role="button"
                                    tabindex="0"
                                    aria-label="Lihat foto {{ $subIdx + 1 }} {{ $service['title'] }}"
                                >
                                    <img
                                        src="{{ $subPhoto }}"
                                        alt="{{ $service['title'] }} - Foto {{ $subIdx + 1 }}"
                                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        loading="lazy"
                                    >

                                    <!-- Hover overlay -->
                                    <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <span class="px-3 py-1 rounded-full bg-black/60 backdrop-blur-md text-white text-[11px] font-semibold flex items-center gap-1.5 border border-white/20 shadow-md">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                                            <span>Lihat Ukuran Penuh</span>
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($displayGallery->count() > 3)
                            <div class="flex items-center justify-between text-xs text-slate-500 pt-1">
                                <span>Menampilkan 3 dari {{ $displayGallery->count() }} foto dokumentasi lainnya</span>
                                <button
                                    type="button"
                                    @click="if (window.openServiceGallery) window.openServiceGallery(@js($galleryPhotos->toArray()), @js($service['title']), 1)"
                                    class="text-[#007b83] font-bold hover:underline inline-flex items-center gap-1 cursor-pointer"
                                >
                                    <span>Lihat Semua Foto ({{ $galleryPhotos->count() }})</span>
                                    <span>&rarr;</span>
                                </button>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- TAB KONTEN 2: 360° VIRTUAL TOUR (MENDUKUNG MULTI-SCENE) -->
                @if($has360)
                    <div x-show="activeMediaTab === '360'" {{ $displayGallery->isNotEmpty() ? 'x-cloak' : '' }} class="w-full space-y-3">
                        <div class="relative rounded-2xl overflow-hidden bg-slate-900 h-80 sm:h-96 lg:h-[420px] border border-slate-200 shadow-md">
                            {{-- Embed 360° (Google Maps, Kuula, Matterport, iframe, dsb.) --}}
                            <template x-if="activePano && activePano.is_embed">
                                <div class="w-full h-full">
                                    <template x-if="activePano.is_iframe_html">
                                        <div class="w-full h-full [&>iframe]:w-full [&>iframe]:h-full [&>iframe]:border-0" x-html="activePano.src"></div>
                                    </template>
                                    <template x-if="!activePano.is_iframe_html">
                                        <iframe :src="activePano.src" class="w-full h-full border-0" allowfullscreen loading="lazy"></iframe>
                                    </template>
                                </div>
                            </template>

                            {{-- Pannellum Equirectangular 360° Viewer --}}
                            <div x-show="activePano && !activePano.is_embed" class="w-full h-full relative">
                                <div x-ref="panoContainer" class="w-full h-full cursor-grab active:cursor-grabbing"></div>

                                <!-- Overlay Badge Kiri Atas -->
                                <div class="absolute top-3 left-3 z-10 pointer-events-none">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-black/55 backdrop-blur-md text-white border border-white/15 inline-flex items-center gap-2 shadow-xs">
                                        <span class="w-2 h-2 rounded-full bg-teal-400 animate-pulse"></span>
                                        <span x-text="panoramas.length > 1 ? ('360° • ' + (activePano?.label || 'Sudut ' + (activePanoIndex + 1))) : '360° Virtual Tour Interaktif'"></span>
                                    </span>
                                </div>

                                <!-- Tombol Buka Mode Jelajah 360° Layar Penuh (Kanan Atas) -->
                                <div class="absolute top-3 right-3 z-10">
                                    <a href="{{ route('virtual-tour.room', $service->slug) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold bg-[#007b83]/90 hover:bg-[#007b83] text-white border border-teal-300/35 backdrop-blur-md shadow-md transition">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/></svg>
                                        <span>Mode Jelajah 360°</span>
                                    </a>
                                </div>

                                <!-- Bottom Floating Controls -->
                                <div class="absolute bottom-3 right-3 z-10 flex items-center pointer-events-none">
                                    <div class="flex items-center gap-1.5 ml-auto pointer-events-auto bg-black/55 hover:bg-black/70 backdrop-blur-md p-1.5 rounded-xl border border-white/20 shadow-lg transition">
                                        <!-- Putar Otomatis -->
                                        <button
                                            type="button"
                                            @click="toggleAutoRotate()"
                                            class="w-8 h-8 rounded-lg hover:bg-white/20 text-white flex items-center justify-center transition cursor-pointer"
                                            :title="autoRotate ? 'Jeda Putaran' : 'Putar Otomatis'"
                                        >
                                            <svg x-show="!autoRotate" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                            <svg x-show="autoRotate" x-cloak class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                                        </button>

                                        <!-- Zoom In -->
                                        <button
                                            type="button"
                                            @click="zoomIn()"
                                            class="w-8 h-8 rounded-lg hover:bg-white/20 text-white flex items-center justify-center transition cursor-pointer"
                                            title="Perbesar (+)"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                        </button>

                                        <!-- Zoom Out -->
                                        <button
                                            type="button"
                                            @click="zoomOut()"
                                            class="w-8 h-8 rounded-lg hover:bg-white/20 text-white flex items-center justify-center transition cursor-pointer"
                                            title="Perkecil (-)"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/></svg>
                                        </button>

                                        <!-- Reset View -->
                                        <button
                                            type="button"
                                            @click="resetView()"
                                            class="w-8 h-8 rounded-lg hover:bg-white/20 text-slate-200 flex items-center justify-center transition cursor-pointer"
                                            title="Reset Arah Pandang"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                                        </button>

                                        <!-- Fullscreen -->
                                        <button
                                            type="button"
                                            @click="fullscreen()"
                                            class="w-8 h-8 rounded-lg bg-[#007b83] hover:bg-teal-500 text-white flex items-center justify-center transition shadow-xs cursor-pointer"
                                            title="Layar Penuh"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15"/></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Pemilih Sudut / Scene 360° (Muncul otomatis jika lebih dari 1 foto 360°) --}}
                        <div x-show="panoramas.length > 1" x-cloak class="flex flex-wrap items-center justify-between gap-2 pt-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <template x-for="(p, idx) in panoramas" :key="idx">
                                    <button
                                        type="button"
                                        @click="selectPano(idx)"
                                        :class="activePanoIndex === idx
                                            ? 'bg-[#007b83] text-white border-[#007b83] shadow-xs font-bold'
                                            : 'bg-slate-50 hover:bg-teal-50 text-slate-700 hover:text-[#007b83] border-slate-200 font-semibold'"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs transition cursor-pointer"
                                    >
                                        <span class="w-4 h-4 rounded-full text-[10px] flex items-center justify-center font-extrabold"
                                              :class="activePanoIndex === idx ? 'bg-white/20 text-white' : 'bg-slate-200/80 text-slate-600'"
                                              x-text="idx + 1"></span>
                                        <span x-text="p.label || ('Sudut ' + (idx + 1))"></span>
                                    </button>
                                </template>
                            </div>
                            <div class="inline-flex items-center gap-1.5 shrink-0">
                                <button
                                    type="button"
                                    @click="prevPano()"
                                    class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer"
                                    title="Sudut Sebelumnya"
                                >&larr;</button>
                                <span class="text-[11px] font-semibold text-slate-500 px-1" x-text="(activePanoIndex + 1) + ' / ' + panoramas.length"></span>
                                <button
                                    type="button"
                                    @click="nextPano()"
                                    class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer"
                                    title="Sudut Berikutnya"
                                >&rarr;</button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif
        <!-- 4. FOOTER POLIKLINIK / RUANGAN LAINNYA -->
        @if(! empty($relatedServices) && count($relatedServices) > 0)
            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs shadow-2xs">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-bold text-slate-800 shrink-0">
                        {{ ! empty($service->parent) ? ($service->category === 'rawat-inap' ? 'Ruangan Rawat Inap Lainnya:' : 'Poliklinik Lainnya:') : 'Layanan Terkait:' }}
                    </span>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($relatedServices as $rel)
                            <a href="{{ route('services.detail', $rel['slug']) }}" class="px-3 py-1 rounded-lg bg-slate-50 hover:bg-teal-50 text-slate-700 hover:text-[#007b83] border border-slate-200/80 hover:border-teal-200 transition font-medium">
                                {{ $rel['title'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ route('services') }}" class="text-[#007b83] font-bold hover:underline shrink-0 flex items-center gap-1">
                    <span>Lihat Semua Layanan</span>
                    <span>&rarr;</span>
                </a>
            </div>
        @endif
        </div>

    </div>
</section>

@endif

    {{-- Lightbox Galeri Foto Layanan (Sama persis seperti di Fasilitas Diklat) --}}
    <div
        id="facility-lightbox"
        class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/90 p-4 select-none"
        role="dialog"
        aria-modal="true"
        aria-label="Galeri foto layanan"
    >
        <button
            type="button"
            id="facility-lightbox-close"
            class="absolute right-5 top-5 z-10 flex h-11 w-11 items-center justify-center rounded-full bg-white/15 text-3xl text-white hover:bg-white/30 cursor-pointer transition"
            aria-label="Tutup galeri"
        >&times;</button>

        <button
            type="button"
            id="facility-lightbox-prev"
            class="absolute left-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/15 text-3xl text-white hover:bg-white/30 cursor-pointer transition sm:left-6"
            aria-label="Foto sebelumnya"
        >&#8249;</button>

        <div class="flex max-h-[90vh] w-full max-w-5xl flex-col items-center gap-4">
            <p id="facility-lightbox-title" class="text-center text-lg font-semibold text-white"></p>

            <img
                id="facility-lightbox-image"
                src=""
                alt=""
                class="max-h-[65vh] max-w-full rounded-lg object-contain shadow-2xl"
            >

            <p id="facility-lightbox-counter" class="text-sm text-white/80"></p>

            <div
                id="facility-lightbox-thumbnails"
                class="flex max-w-full gap-2 overflow-x-auto py-2 px-1"
            ></div>
        </div>

        <button
            type="button"
            id="facility-lightbox-next"
            class="absolute right-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/15 text-3xl text-white hover:bg-white/30 cursor-pointer transition sm:right-6"
            aria-label="Foto berikutnya"
        >&#8250;</button>
    </div>

    {{-- Script Lightbox Galeri Layanan --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lightbox = document.getElementById('facility-lightbox');
            const image = document.getElementById('facility-lightbox-image');
            const title = document.getElementById('facility-lightbox-title');
            const counter = document.getElementById('facility-lightbox-counter');
            const thumbnails = document.getElementById('facility-lightbox-thumbnails');
            const closeButton = document.getElementById('facility-lightbox-close');
            const prevButton = document.getElementById('facility-lightbox-prev');
            const nextButton = document.getElementById('facility-lightbox-next');

            if (!lightbox || !image || !thumbnails) return;

            let photos = [];
            let currentIndex = 0;
            let previousFocus = null;

            function showPhoto(index) {
                if (!photos.length) return;

                currentIndex = (index + photos.length) % photos.length;
                image.src = photos[currentIndex];
                image.alt = (title.textContent || 'Layanan') + ' - Foto ' + (currentIndex + 1);
                counter.textContent = 'Foto ' + (currentIndex + 1) + ' dari ' + photos.length;

                thumbnails.querySelectorAll('button').forEach((button, i) => {
                    const active = i === currentIndex;
                    button.classList.toggle('ring-2', active);
                    button.classList.toggle('ring-white', active);
                    button.classList.toggle('opacity-100', active);
                    button.classList.toggle('opacity-60', !active);
                    button.setAttribute('aria-pressed', active ? 'true' : 'false');
                    if (active) {
                        button.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                    }
                });
            }

            window.openServiceGallery = function(photosList, galleryTitle, startIndex = 0) {
                photos = (photosList || []).filter(photo => typeof photo === 'string' && photo.trim() !== '');
                if (!photos.length) return;

                previousFocus = document.activeElement;
                title.textContent = galleryTitle || 'Galeri Layanan';
                thumbnails.replaceChildren();

                photos.forEach((photo, index) => {
                    const button = document.createElement('button');
                    const thumb = document.createElement('img');

                    button.type = 'button';
                    button.className = 'shrink-0 overflow-hidden rounded border border-white/30 cursor-pointer transition hover:opacity-100 opacity-60';
                    button.setAttribute('aria-label', 'Lihat foto ' + (index + 1));
                    button.setAttribute('aria-pressed', 'false');

                    thumb.src = photo;
                    thumb.alt = '';
                    thumb.loading = 'lazy';
                    thumb.className = 'h-14 w-20 object-cover';

                    button.appendChild(thumb);
                    button.addEventListener('click', () => showPhoto(index));
                    thumbnails.appendChild(button);
                });

                showPhoto(startIndex);
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                document.body.style.overflow = 'hidden';
                if (closeButton) closeButton.focus();
            };

            function closeGallery() {
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                image.src = '';
                document.body.style.overflow = '';

                if (previousFocus && typeof previousFocus.focus === 'function') {
                    previousFocus.focus();
                }
            }

            if (closeButton) closeButton.addEventListener('click', closeGallery);
            if (prevButton) prevButton.addEventListener('click', () => showPhoto(currentIndex - 1));
            if (nextButton) nextButton.addEventListener('click', () => showPhoto(currentIndex + 1));

            lightbox.addEventListener('click', event => {
                if (event.target === lightbox) closeGallery();
            });

            document.addEventListener('keydown', event => {
                if (lightbox.classList.contains('hidden')) return;

                if (event.key === 'Escape') closeGallery();
                if (event.key === 'ArrowLeft') showPhoto(currentIndex - 1);
                if (event.key === 'ArrowRight') showPhoto(currentIndex + 1);
            });
        });
    </script>
</x-layouts.app>
