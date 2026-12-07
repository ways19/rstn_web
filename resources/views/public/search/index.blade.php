<x-layouts.app
    :title="($query !== '' ? 'Pencarian: ' . $query . ' — ' : 'Pencarian — ') . 'RSUD R.A.A. Tjokronegoro Purworejo'"
    metaDescription="Pencarian global dokter spesialis, layanan medis, berita RS, edukasi kesehatan, dan halaman informasi di RSUD R.A.A. Tjokronegoro Purworejo."
>
    <x-page-header
        title="Pencarian"
        description="Temukan dokter spesialis, layanan medis, berita resmi, edukasi kesehatan, dan informasi rumah sakit."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pencarian', 'url' => null],
        ]"
    />

    @php
        $validTabs = ['semua', 'dokter', 'layanan', 'berita', 'edukasi', 'halaman', 'arsip'];
        $initialTab = in_array($activeTab, $validTabs, true) ? $activeTab : 'semua';
    @endphp

    <section class="py-8 sm:py-10 bg-slate-50/70 dark:bg-slate-950 min-h-[55vh]"
             x-data="{ activeTab: @js($initialTab) }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Kotak Pencarian Utama -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 sm:p-5 shadow-xs">
                <form action="{{ route('search') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <input
                            type="text"
                            name="q"
                            value="{{ $query }}"
                            placeholder="Cari dokter, layanan, berita, edukasi kesehatan, PPID, diklat..."
                            class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition"
                            autofocus
                        >
                    </div>
                    <button
                        type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-sm font-semibold shadow-xs transition cursor-pointer shrink-0"
                    >
                        Cari
                    </button>
                </form>

                <!-- Kata Kunci Populer -->
                <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                    <span class="text-slate-500 dark:text-slate-400 font-medium">Pencarian populer:</span>
                    @foreach(['IGD', 'Jantung', 'MCU', 'Hemodialisa', 'Pendaftaran', 'PPID', 'Diklat'] as $keyword)
                        <a href="{{ route('search', ['q' => $keyword]) }}"
                           class="px-2.5 py-1 rounded-full border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:border-[#007b83] hover:text-[#007b83] transition">
                            {{ $keyword }}
                        </a>
                    @endforeach
                </div>
            </div>

            @if($query === '')
                <!-- Belum memasukkan kata kunci -->
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-10 text-center">
                    <div class="w-12 h-12 mx-auto rounded-2xl flex items-center justify-center mb-3 text-[#007b83]" style="background-color: rgba(0, 123, 131, 0.08);">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h2 class="text-base font-bold text-slate-800 dark:text-white">Masukkan kata kunci pencarian</h2>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1 max-w-md mx-auto">
                        Ketik nama dokter, poliklinik, jenis layanan, berita kegiatan, artikel kesehatan, atau halaman informasi yang ingin Anda cari.
                    </p>
                </div>
            @else
                <!-- Ringkasan & Tab Filter Kategori -->
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                        Ditemukan <span class="font-bold text-[#007b83]">{{ $totalResults }}</span> hasil untuk kata kunci
                        <span class="font-bold text-slate-900 dark:text-white">"{{ $query }}"</span>
                    </p>

                    <div class="flex flex-wrap items-center gap-2">
                        @php
                            $tabs = [
                                ['key' => 'semua', 'label' => 'Semua', 'count' => $totalResults],
                                ['key' => 'dokter', 'label' => 'Dokter', 'count' => $doctors->count()],
                                ['key' => 'layanan', 'label' => 'Layanan', 'count' => $services->count()],
                                ['key' => 'berita', 'label' => 'Berita', 'count' => $news->count()],
                                ['key' => 'edukasi', 'label' => 'Edukasi', 'count' => $educations->count()],
                                ['key' => 'halaman', 'label' => 'Halaman', 'count' => $pages->count()],
                                ['key' => 'arsip', 'label' => 'Arsip SI PUTRI', 'count' => $archives->count()],
                            ];
                        @endphp
                        @foreach($tabs as $t)
                            <button
                                type="button"
                                @click="activeTab = '{{ $t['key'] }}'"
                                :class="activeTab === '{{ $t['key'] }}'
                                    ? 'bg-[#007b83] text-white border-[#007b83]'
                                    : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:border-[#007b83] hover:text-[#007b83]'"
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold border transition cursor-pointer"
                            >
                                <span>{{ $t['label'] }}</span>
                                <span
                                    :class="activeTab === '{{ $t['key'] }}' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400'"
                                    class="px-1.5 py-0.5 rounded-full text-[10px] font-bold"
                                >{{ $t['count'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                @if($totalResults === 0)
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-10 text-center">
                        <h2 class="text-base font-bold text-slate-800 dark:text-white">Hasil tidak ditemukan</h2>
                        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1 max-w-md mx-auto">
                            Tidak ada data dokter, layanan, berita, edukasi, atau halaman yang cocok dengan "{{ $query }}". Coba gunakan kata kunci yang lebih singkat atau umum.
                        </p>
                    </div>
                @else
                    <div class="space-y-8">

                        <!-- 1. DOKTER SPESIALIS -->
                        @if($doctors->isNotEmpty())
                            <div x-show="activeTab === 'semua' || activeTab === 'dokter'" class="space-y-3.5">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Dokter Spesialis ({{ $doctors->count() }})</h2>
                                    <a href="{{ route('doctors') }}" class="text-xs font-semibold text-[#007b83] hover:underline">Lihat semua dokter &rarr;</a>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($doctors as $doctor)
                                        <a href="{{ $doctor->profile_url }}"
                                           class="group bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 hover:border-[#007b83] hover:shadow-md transition flex items-start gap-3.5">
                                            <img src="{{ $doctor->photo }}"
                                                 alt="{{ $doctor->name }}"
                                                 class="w-14 h-16 rounded-xl object-cover object-top shrink-0 bg-slate-100 border border-slate-100 dark:border-slate-800">
                                            <div class="min-w-0 flex-1">
                                                @if($doctor->poli || $doctor->speciality)
                                                    <span class="inline-block text-[10px] font-bold text-[#007b83] px-2 py-0.5 rounded-full border truncate max-w-full" style="background-color: rgba(0, 123, 131, 0.08); border-color: rgba(0, 123, 131, 0.25);">
                                                        {{ $doctor->poli ?: $doctor->speciality }}
                                                    </span>
                                                @endif
                                                <h3 class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-[#007b83] transition mt-1 line-clamp-2">
                                                    {{ $doctor->name }}
                                                </h3>
                                                @if($doctor->speciality)
                                                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate mt-0.5">{{ $doctor->speciality }}</p>
                                                @endif
                                                @if($doctor->schedule)
                                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1.5 line-clamp-1">Jadwal: {{ $doctor->schedule }}</p>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- 2. LAYANAN MEDIS & FASILITAS -->
                        @if($services->isNotEmpty())
                            <div x-show="activeTab === 'semua' || activeTab === 'layanan'" class="space-y-3.5">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Layanan Medis &amp; Fasilitas ({{ $services->count() }})</h2>
                                    <a href="{{ route('services') }}" class="text-xs font-semibold text-[#007b83] hover:underline">Lihat semua layanan &rarr;</a>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($services as $service)
                                        <a href="{{ $service->detail_url }}"
                                           class="group bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden hover:border-[#007b83] hover:shadow-md transition flex flex-col">
                                            <div class="h-36 bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                                <img src="{{ $service->image_url }}"
                                                     alt="{{ $service->title }}"
                                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                            </div>
                                            <div class="p-4 flex-1 flex flex-col">
                                                @if($service->category)
                                                    <span class="inline-block self-start text-[10px] font-bold uppercase text-[#007b83] px-2 py-0.5 rounded-full border mb-1.5" style="background-color: rgba(0, 123, 131, 0.08); border-color: rgba(0, 123, 131, 0.25);">
                                                        {{ str_replace('_', ' ', $service->category) }}
                                                    </span>
                                                @endif
                                                <h3 class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-[#007b83] transition line-clamp-2">
                                                    {{ $service->title }}
                                                </h3>
                                                @if($service->excerpt || $service->description)
                                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 line-clamp-2">
                                                        {{ \Illuminate\Support\Str::limit(strip_tags($service->excerpt ?: $service->description), 110) }}
                                                    </p>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- 3. BERITA RS -->
                        @if($news->isNotEmpty())
                            <div x-show="activeTab === 'semua' || activeTab === 'berita'" class="space-y-3.5">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Berita RS ({{ $news->count() }})</h2>
                                    <a href="{{ route('news', ['q' => $query]) }}" class="text-xs font-semibold text-[#007b83] hover:underline">Lihat di halaman berita &rarr;</a>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($news as $item)
                                        <a href="{{ $item->url }}"
                                           class="group bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden hover:border-[#007b83] hover:shadow-md transition flex flex-col">
                                            @if($item->image)
                                                <div class="h-36 bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                                    <img src="{{ $item->image }}"
                                                         alt="{{ $item->title }}"
                                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                                </div>
                                            @endif
                                            <div class="p-4 flex-1 flex flex-col">
                                                <span class="text-[11px] font-medium text-slate-400">{{ $item->date }}</span>
                                                <h3 class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-[#007b83] transition mt-1 line-clamp-2">
                                                    {{ $item->title }}
                                                </h3>
                                                @if($item->excerpt || $item->content)
                                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 line-clamp-2">
                                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->excerpt ?: $item->content), 110) }}
                                                    </p>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- 4. EDUKASI KESEHATAN -->
                        @if($educations->isNotEmpty())
                            <div x-show="activeTab === 'semua' || activeTab === 'edukasi'" class="space-y-3.5">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Edukasi Kesehatan ({{ $educations->count() }})</h2>
                                    <a href="{{ route('media.education', ['q' => $query]) }}" class="text-xs font-semibold text-[#007b83] hover:underline">Lihat semua edukasi &rarr;</a>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach($educations as $item)
                                        <a href="{{ $item->url }}"
                                           class="group bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden hover:border-[#007b83] hover:shadow-md transition flex flex-col">
                                            @if($item->image)
                                                <div class="h-36 bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                                    <img src="{{ $item->image }}"
                                                         alt="{{ $item->title }}"
                                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                                </div>
                                            @endif
                                            <div class="p-4 flex-1 flex flex-col">
                                                <span class="text-[11px] font-medium text-slate-400">{{ $item->date }}</span>
                                                <h3 class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-[#007b83] transition mt-1 line-clamp-2">
                                                    {{ $item->title }}
                                                </h3>
                                                @if($item->excerpt || $item->content)
                                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 line-clamp-2">
                                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->excerpt ?: $item->content), 110) }}
                                                    </p>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- 5. HALAMAN & INFORMASI -->
                        @if($pages->isNotEmpty())
                            <div x-show="activeTab === 'semua' || activeTab === 'halaman'" class="space-y-3.5">
                                <h2 class="text-base font-bold text-slate-900 dark:text-white">Halaman &amp; Informasi ({{ $pages->count() }})</h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                                    @foreach($pages as $page)
                                        <a href="{{ $page->public_url }}"
                                           class="group bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 hover:border-[#007b83] hover:shadow-md transition flex flex-col justify-between">
                                            <div>
                                                <div class="flex items-center justify-between gap-2 mb-1">
                                                    <span class="text-[10px] font-bold uppercase text-[#007b83] px-2 py-0.5 rounded-full border" style="background-color: rgba(0, 123, 131, 0.08); border-color: rgba(0, 123, 131, 0.25);">
                                                        {{ $page->category ?: 'Informasi' }}
                                                    </span>
                                                    <span class="text-[11px] text-slate-400 truncate">{{ parse_url($page->public_url, PHP_URL_PATH) }}</span>
                                                </div>
                                                <h3 class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-[#007b83] transition mt-1">
                                                    {{ $page->title }}
                                                </h3>
                                                @if($page->snippet !== '')
                                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 line-clamp-2">
                                                        {{ \Illuminate\Support\Str::limit($page->snippet, 130) }}
                                                    </p>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- 6. ARSIP SI PUTRI -->
                        @if($archives->isNotEmpty())
                            <div x-show="activeTab === 'semua' || activeTab === 'arsip'" class="space-y-3.5">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Arsip SI PUTRI ({{ $archives->count() }})</h2>
                                    <a href="{{ route('siputri.index', ['q' => $query]) }}" class="text-xs font-semibold text-[#007b83] hover:underline">Buka portal SI PUTRI &rarr;</a>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                                    @foreach($archives as $archive)
                                        <a href="{{ route('siputri.index', ['q' => $archive->title]) }}"
                                           class="group bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 hover:border-[#007b83] hover:shadow-md transition flex flex-col justify-between">
                                            <div>
                                                <div class="flex items-center justify-between gap-2 mb-1">
                                                    <span class="text-[10px] font-bold uppercase text-[#007b83] px-2 py-0.5 rounded-full border" style="background-color: rgba(0, 123, 131, 0.08); border-color: rgba(0, 123, 131, 0.25);">
                                                        {{ $archive->category }}
                                                    </span>
                                                    <span class="text-[11px] text-slate-400">{{ $archive->year ?: '' }}</span>
                                                </div>
                                                <h3 class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-[#007b83] transition mt-1">
                                                    {{ $archive->title }}
                                                </h3>
                                                @if($archive->document_number)
                                                    <p class="text-[11px] text-slate-500 mt-0.5">No. {{ $archive->document_number }}</p>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Empty state khusus saat tab yang dipilih kosong -->
                        @foreach([
                            ['key' => 'dokter', 'empty' => $doctors->isEmpty(), 'label' => 'dokter'],
                            ['key' => 'layanan', 'empty' => $services->isEmpty(), 'label' => 'layanan'],
                            ['key' => 'berita', 'empty' => $news->isEmpty(), 'label' => 'berita'],
                            ['key' => 'edukasi', 'empty' => $educations->isEmpty(), 'label' => 'artikel edukasi kesehatan'],
                            ['key' => 'halaman', 'empty' => $pages->isEmpty(), 'label' => 'halaman informasi'],
                            ['key' => 'arsip', 'empty' => $archives->isEmpty(), 'label' => 'arsip SI PUTRI'],
                        ] as $emptyCheck)
                            @if($emptyCheck['empty'])
                                <div x-show="activeTab === '{{ $emptyCheck['key'] }}'" class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-8 text-center text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                                    Tidak ditemukan hasil {{ $emptyCheck['label'] }} untuk kata kunci "{{ $query }}".
                                </div>
                            @endif
                        @endforeach

                    </div>
                @endif
            @endif
        </div>
    </section>
</x-layouts.app>
