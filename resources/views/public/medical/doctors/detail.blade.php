<x-layouts.app :title="$doctor['name'] . ' — Dokter Spesialis RSUD R.A.A. Tjokronegoro'" :meta-description="'Profil dokter spesialis ' . $doctor['name'] . ' (' . $doctor['speciality'] . ') di RSUD R.A.A. Tjokronegoro Purworejo. Informasi keahlian medis, jadwal praktik poliklinik, dan pendaftaran antrean online.'" :og-image="$doctor['photo'] ?? null">

{{-- Breadcrumb di sebelah kiri --}}
<div class="bg-slate-50 border-b border-slate-200/60">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <nav class="flex flex-wrap items-center gap-2 py-3.5 sm:py-4 text-xs sm:text-sm" aria-label="Breadcrumb">
            <a href="{{ url('/') }}" class="font-medium text-slate-500 hover:text-[#007b83]">Beranda</a>
            <span class="text-slate-300">&rsaquo;</span>
            <a href="{{ route('doctors') }}" class="font-medium text-slate-500 hover:text-[#007b83]">Jadwal Dokter</a>
            <span class="text-slate-300">&rsaquo;</span>
            <span class="font-semibold text-[#007b83]">{{ $doctor['name'] }}</span>
        </nav>
    </div>
</div>

<!-- Doctor Detail Section -->
<section class="pt-6 sm:pt-8 pb-12 sm:pb-16 bg-slate-50/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
            
            <!-- ========================================================================= -->
            <!-- KOLOM KIRI: FOTO PROFIL DOKTER, RINGKASAN LOKASI & AKSI UTAMA            -->
            <!-- ========================================================================= -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Foto Profil Card -->
                <div class="rounded-3xl overflow-hidden bg-white border border-slate-200/80 shadow-sm p-4 text-center">
                    <div class="relative overflow-hidden rounded-2xl bg-slate-100 shadow-inner">
                        <img 
                            src="{{ $doctor['photo'] }}" 
                            alt="{{ $doctor['name'] }}" 
                            referrerpolicy="no-referrer" 
                            onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($doctor['name']) }}&background=f0fdfa&color=007b83&size=400&bold=true&font-size=0.38'" 
                            class="w-full aspect-[4/5] object-cover object-top"
                        >
                    </div>

                    <!-- Informasi Cepat Lokasi & Jadwal -->
                    <div class="mt-4 pt-4 border-t border-slate-100 space-y-2.5 text-left text-xs">
                        <div class="flex items-start gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <svg class="w-4 h-4 text-[#007b83] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <div class="min-w-0">
                                <span class="font-bold text-slate-800 block">Lokasi Pelayanan:</span>
                                <span class="text-slate-600 leading-snug">{{ $doctor->room_location }}</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <svg class="w-4 h-4 text-[#007b83] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div class="min-w-0">
                                <span class="font-bold text-slate-800 block">Jadwal Praktik:</span>
                                <span class="text-slate-600 leading-snug">{{ $doctor['schedule'] }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi Cepat -->
                    <div class="mt-5 space-y-2.5">
                        @if($doctor->is_active)
                            <a 
                                href="https://sapa.rstjokronegoro.id/jadwal-dokter" 
                                target="_blank" 
                                rel="noopener noreferrer"
                                class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl font-bold text-sm text-white bg-[#007b83] hover:bg-[#005b64] active:scale-[0.98] shadow-md shadow-teal-700/20 transition"
                            >
                                <span>Daftar</span>
                                <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        @else
                            <div class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl font-bold text-xs text-rose-700 bg-rose-50 border border-rose-200">
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                <span>Pendaftaran Tutup (Tidak Tersedia)</span>
                            </div>
                        @endif

                        <a 
                            href="{{ route('doctors') }}" 
                            class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl font-semibold text-xs text-slate-600 bg-white hover:bg-slate-100 border border-slate-200 transition"
                        >
                            <span>&larr;</span>
                            <span>Kembali ke Jadwal Dokter</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- ========================================================================= -->
            <!-- KOLOM KANAN: NAMA, SPESIALISASI, DESKRIPSI KEAHLIAN, KREDENSIAL & JADWAL -->
            <!-- ========================================================================= -->
            <div class="lg:col-span-8 space-y-6">
                
                <!-- HEADER UTAMA DOKTER (Nama & Spesialisasi Dipindah ke Sini) -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-teal-50 text-[#007b83] border border-teal-200">
                            🏥 Poliklinik {{ $doctor['poli'] }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                            {{ $doctor->room_location }}
                        </span>
                    </div>

                    <div>
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                            {{ $doctor['name'] }}
                        </h1>
                        <div class="flex flex-wrap items-center gap-2.5 mt-2.5">
                            <p class="text-base sm:text-lg font-bold text-[#007b83]">
                                {{ $doctor['speciality'] }}
                            </p>
                            @if(!empty($doctor['sub_speciality']))
                                <span class="text-xs sm:text-sm font-semibold text-slate-600 bg-slate-100 px-3 py-0.5 rounded-lg border border-slate-200">
                                    Sub-Spesialisasi: {{ $doctor['sub_speciality'] }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>


                <!-- PROFIL & KREDENSIAL (SATU KARTU BERTAB, RINGKAS) -->
                @php
                    $educations = is_array($doctor->education) ? array_values(array_filter($doctor->education)) : [];
                    $experiences = is_array($doctor->experience) ? array_values(array_filter($doctor->experience)) : [];
                    $trainings = is_array($doctor->training) ? array_values(array_filter($doctor->training)) : [];
                    $focusList = is_array($doctor->clinical_focus) ? $doctor->clinical_focus : [];
                    $tabs = [];
                    if (!empty($doctor->clinical_profile) || !empty($focusList)) {
                        $tabs['profil'] = ['label' => 'Profil', 'count' => null, 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'];
                    }
                    if (!empty($educations)) {
                        $tabs['education'] = ['label' => 'Pendidikan', 'count' => count($educations), 'icon' => 'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z'];
                    }
                    if (!empty($experiences)) {
                        $tabs['experience'] = ['label' => 'Pengalaman', 'count' => count($experiences), 'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m-4 0h16a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2z'];
                    }
                    if (!empty($trainings)) {
                        $tabs['training'] = ['label' => 'Pelatihan', 'count' => count($trainings), 'icon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z'];
                    }
                    $firstTab = array_key_first($tabs);
                    $lists = ['education' => $educations, 'experience' => $experiences, 'training' => $trainings];
                @endphp

                @if(!empty($tabs))
                    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden"
                         x-data="{ tab: '{{ $firstTab }}' }">

                        <!-- Tab bar -->
                        <div class="px-4 sm:px-6 pt-4 border-b border-slate-100">
                            <div class="flex gap-1 overflow-x-auto -mb-px" role="tablist">
                                @foreach($tabs as $key => $t)
                                    <button type="button" role="tab"
                                            @click="tab = '{{ $key }}'"
                                            :class="tab === '{{ $key }}' ? 'text-[#007b83] border-[#007b83]' : 'text-slate-500 border-transparent hover:text-slate-800 hover:border-slate-300'"
                                            class="shrink-0 inline-flex items-center gap-2 px-3 sm:px-4 py-3 text-sm font-bold border-b-2 transition whitespace-nowrap">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $t['icon'] }}"/></svg>
                                        {{ $t['label'] }}
                                        @if($t['count'])
                                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-full transition"
                                                  :class="tab === '{{ $key }}' ? 'bg-teal-50 text-[#007b83]' : 'bg-slate-100 text-slate-500'">{{ $t['count'] }}</span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="p-5 sm:p-6">
                            {{-- PROFIL --}}
                            @if(isset($tabs['profil']))
                                <div x-show="tab === 'profil'" x-transition.opacity.duration.200ms class="space-y-4">
                                    @if(!empty($doctor->clinical_profile))
                                        <p class="text-sm text-slate-600 leading-relaxed">{{ $doctor->clinical_profile }}</p>
                                    @endif
                                    @if(!empty($focusList))
                                        <div>
                                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2.5">Fokus Penanganan</span>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($focusList as $focus)
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-teal-50/70 border border-teal-100 text-xs font-semibold text-teal-900">
                                                        <svg class="w-3 h-3 text-[#007b83] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                        {{ $focus }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            {{-- PENDIDIKAN / PENGALAMAN / PELATIHAN : ornamen poin-poin ringkas --}}
                            @foreach($lists as $key => $items)
                                @if(!empty($items))
                                    <div x-show="tab === '{{ $key }}'" x-cloak x-transition.opacity.duration.200ms>
                                        <div class="space-y-2.5 max-h-72 overflow-y-auto pr-1">
                                            @foreach($items as $item)
                                                @if($key === 'education')
                                                    <div class="flex items-center gap-3 p-3.5 rounded-xl bg-white dark:bg-slate-800 border border-slate-200/90 dark:border-slate-700 border-l-4 border-l-[#0284c7] hover:border-slate-300 dark:hover:border-slate-600 transition shadow-2xs">
                                                        <span class="w-7 h-7 rounded-lg bg-sky-50 dark:bg-sky-950 text-sky-600 dark:text-sky-400 flex items-center justify-center text-xs shrink-0 font-bold">🎓</span>
                                                        <span class="text-xs sm:text-sm text-slate-800 dark:text-white leading-relaxed font-semibold">{{ $item }}</span>
                                                    </div>
                                                @else
                                                    <div class="flex items-start gap-3 p-3 rounded-2xl bg-slate-50/70 border border-slate-100 hover:border-teal-200 hover:bg-teal-50/20 transition">
                                                        <span class="w-7 h-7 rounded-xl bg-teal-50 border border-teal-200 text-[#007b83] flex items-center justify-center text-xs shrink-0 mt-0.5 shadow-2xs font-bold">
                                                            @if($key === 'experience') 💼
                                                            @else 📜
                                                            @endif
                                                        </span>
                                                        <span class="text-xs sm:text-sm text-slate-800 leading-relaxed font-medium">{{ $item }}</span>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- JADWAL PRAKTIK -->
                @php
                    $todayName = match(date('N')) {
                        '1' => 'Senin',
                        '2' => 'Selasa',
                        '3' => 'Rabu',
                        '4' => 'Kamis',
                        '5' => 'Jumat',
                        '6' => 'Sabtu',
                        '7' => 'Minggu',
                        default => ''
                    };
                    $isDoctorAvailable = (bool) ($doctor['is_active'] ?? true);
                @endphp
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-sm space-y-4">
                    <div class="flex items-center justify-between pb-1">
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900">Jadwal Praktik</h2>
                    </div>

                    <div class="overflow-x-auto border border-slate-200 rounded-2xl shadow-2xs">
                        <table class="w-full table-fixed divide-y divide-slate-200 text-left text-xs sm:text-sm min-w-[460px]">
                            <colgroup>
                                <col class="w-[36%]">
                                <col class="w-[32%]">
                                <col class="w-[32%]">
                            </colgroup>
                            <thead class="bg-slate-50/80 select-none cursor-default">
                                <tr>
                                    <th class="px-5 py-3.5 font-bold text-slate-700 whitespace-nowrap">Hari</th>
                                    <th class="px-5 py-3.5 font-bold text-slate-700 text-center whitespace-nowrap">Waktu Pelayanan</th>
                                    <th class="px-5 py-3.5 font-bold text-slate-700 text-center whitespace-nowrap">Status Praktik</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @php
                                    $scheduledDays = array_values(array_filter(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'], fn($d) => $doctor->hasDayInSchedule($d)));
                                @endphp
                                @forelse($scheduledDays as $day)
                                    @php
                                        $isToday = (strtolower(trim($day)) === strtolower($todayName));
                                        $isActive = $doctor->isDayActive($day);
                                    @endphp
                                    <tr class="{{ $isToday ? ($isActive ? 'bg-teal-50/50 hover:bg-teal-50/80' : 'bg-rose-50/40 hover:bg-rose-50/70') : 'hover:bg-slate-50/60' }} transition">
                                        <td class="px-5 py-3.5 font-bold whitespace-nowrap">
                                            <div class="flex items-center gap-2">
                                                <span class="w-2 h-2 rounded-full {{ $isActive ? 'bg-[#007b83]' : 'bg-rose-400' }}"></span>
                                                <span class="{{ $isToday ? ($isActive ? 'text-[#007b83] font-extrabold' : 'text-rose-700 font-extrabold') : ($isActive ? 'text-slate-900' : 'text-slate-600') }}">{{ $day }}</span>
                                                @if($isToday)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase {{ $isActive ? 'bg-teal-100 text-[#007b83] border border-teal-300' : 'bg-rose-100 text-rose-700 border border-rose-300' }}">
                                                        Hari Ini
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-5 py-3.5 font-bold whitespace-nowrap text-center {{ $isActive ? 'text-[#007b83]' : 'text-slate-400' }}">
                                            {{ $doctor->getTimeForDay($day) }}
                                        </td>
                                        <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                            @if($isActive)
                                                @if($isToday)
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs">
                                                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                                        <span>Buka Hari Ini</span>
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-teal-50 text-teal-800 border border-teal-200/70">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-teal-600"></span>
                                                        <span>Praktik</span>
                                                    </span>
                                                @endif
                                            @else
                                                @if($isToday)
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 shadow-2xs">
                                                        <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                                                        <span>Tutup / Libur Hari Ini</span>
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200/80">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                        <span>Libur</span>
                                                    </span>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-5 py-6 text-center text-slate-500 text-xs">
                                            Jadwal reguler: <strong class="text-slate-700">{{ $doctor['schedule'] }}</strong>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <p class="text-[11px] text-slate-400 italic">
                        * Jadwal pelayanan dapat menyesuaikan situasi darurat atau tindakan operasi darurat dokter penanggung jawab.
                    </p>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- Schema.org Structured Data (SEO Google Rich Snippet untuk Dokter / Physician) --}}
@push('scripts')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Physician',
    'name' => $doctor['name'],
    'medicalSpecialty' => $doctor['speciality'],
    'url' => url()->current(),
    'image' => !empty($doctor['photo']) ? asset($doctor['photo']) : null,
    'hospitalAffiliation' => [
        '@type' => 'Hospital',
        'name' => 'RSUD R.A.A. Tjokronegoro Purworejo',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $siteContact['address'],
            'addressLocality' => 'Purworejo',
            'addressRegion' => 'Jawa Tengah',
            'postalCode' => '54171',
            'addressCountry' => 'ID',
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
</script>
@endpush
</x-layouts.app>
