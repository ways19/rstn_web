<x-layouts.app
    title="Informasi Setiap Saat — RSUD R.A.A. Tjokronegoro"
    meta-description="{{ $page->description ?? 'Informasi setiap saat RSUD R.A.A. Tjokronegoro.' }}"
>

    <x-page-header
        :title="$page->title"
        :description="$page->description"
    />

    {{-- Submenu Informasi Publik --}}
    <x-submenus.ppid-information active="anytime" />

    {{-- Breadcrumb --}}
    <div class="bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <nav
                class="flex items-center gap-2 py-5 text-sm"
                aria-label="Breadcrumb"
            >
                <a
                    href="{{ route('ppid.profile') }}"
                    class="font-medium text-slate-500 hover:text-[#007b83]"
                >
                    PPID
                </a>

                <span class="text-slate-300">›</span>

                <a href="{{ route('ppid.information') }}" class="font-medium text-slate-500 hover:text-[#007b83]">
                    Informasi Publik
                </a>

                <span class="text-slate-300">›</span>

                <span class="font-semibold text-[#007b83]">
                    {{ $page->title }}
                </span>
            </nav>

        </div>
    </div>

    {{-- Konten --}}
    @php
        $level1Sections = $sections->where('level', 1);
        $yearsList = $availableYears ?? range((int) date('Y'), (int) date('Y') - 4);
        $activeYearInitial = $selectedYear !== null ? (string) $selectedYear : 'all';

        // Siapkan peta tahun dokumen per section untuk hitung jumlah live di Alpine.js
        $sectionDocYears = [];
        foreach ($sections as $sec) {
            $sectionDocYears[$sec->id] = $sec->placements
                ->filter(fn ($pl) => $pl->document !== null)
                ->map(fn ($pl) => (string) ($pl->document->year ?? ''))
                ->values()
                ->all();
        }
    @endphp
    <section class="bg-slate-50 pb-16 pt-2"
             x-data="{
                 activeYear: @js($activeYearInitial),
                 firstYear: @js((string) end($yearsList)),
                 lastYear: @js((string) $yearsList[0]),
                 baseUrl: @js(route('ppid.information.anytime')),
                 sectionDocs: @js($sectionDocYears),

                 selectYear(yr) {
                     this.activeYear = String(yr);
                     const nextUrl = this.activeYear === 'all'
                         ? this.baseUrl
                         : this.baseUrl + '?tahun=' + encodeURIComponent(this.activeYear);
                     window.history.replaceState({}, '', nextUrl);
                 },

                 matchesYear(docYear) {
                     if (this.activeYear === 'all') return true;
                     return String(docYear || '') === this.activeYear;
                 },

                 sectionCount(sectionId) {
                     const years = this.sectionDocs[sectionId] || [];
                     if (this.activeYear === 'all') return years.length;
                     return years.filter(y => String(y || '') === this.activeYear).length;
                 },

                 get totalVisibleDocs() {
                     return Object.keys(this.sectionDocs).reduce((sum, id) => sum + this.sectionCount(id), 0);
                 }
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="space-y-6">

                {{-- Info Bar Periode Informasi + Filter 5 Tahun Terakhir --}}
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
                    <div class="px-5 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-teal-50 text-[#007b83] border border-teal-200/80 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-sm font-extrabold text-slate-900"
                                          x-text="activeYear === 'all' ? ('Periode Informasi ' + firstYear + '–' + lastYear) : ('Periode Informasi Tahun ' + activeYear)">
                                        {{ $selectedYear ? ('Periode Informasi Tahun ' . $selectedYear) : ('Periode Informasi ' . end($yearsList) . '–' . $yearsList[0]) }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-teal-50 text-[#007b83] border border-teal-200/80 text-[11px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#007b83]"></span>
                                        Tersedia Setiap Saat
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Daftar informasi publik yang wajib disediakan dan dapat diakses setiap saat oleh PPID RSUD R.A.A. Tjokronegoro.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <div class="px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200/80 text-center min-w-20">
                                <span class="block text-sm font-black text-slate-900 leading-none">{{ $level1Sections->count() }}</span>
                                <span class="block text-[10px] font-semibold text-slate-500 mt-1">Bagian</span>
                            </div>
                            <div class="px-3.5 py-2 rounded-xl bg-teal-50/70 border border-teal-200/80 text-center min-w-20">
                                <span class="block text-sm font-black text-[#007b83] leading-none" x-text="totalVisibleDocs"></span>
                                <span class="block text-[10px] font-semibold text-teal-700 mt-1">Dokumen</span>
                            </div>
                        </div>
                    </div>

                    {{-- Filter Tahun (5 Tahun Terakhir) --}}
                    <div class="px-5 py-3 bg-slate-50/75 border-t border-slate-100 flex flex-wrap items-center gap-1.5">
                        <button type="button"
                                @click="selectYear('all')"
                                :class="activeYear === 'all'
                                    ? 'bg-[#007b83] text-white shadow-xs border-transparent'
                                    : 'bg-white text-slate-600 border-slate-200 hover:border-[#007b83] hover:text-[#007b83]'"
                                class="px-3 py-1.5 rounded-xl text-xs font-bold border transition cursor-pointer">
                            Semua Tahun
                        </button>
                        @foreach($yearsList as $yr)
                            <button type="button"
                                    @click="selectYear('{{ $yr }}')"
                                    :class="activeYear === '{{ $yr }}'
                                        ? 'bg-[#007b83] text-white shadow-xs border-transparent'
                                        : 'bg-white text-slate-600 border-slate-200 hover:border-[#007b83] hover:text-[#007b83]'"
                                    class="px-3 py-1.5 rounded-xl text-xs font-bold border transition cursor-pointer">
                                Tahun {{ $yr }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Struktur informasi --}}
                @forelse($sections as $section)

                    <div class="{{ $section->level == 1 ? 'pt-2' : 'mt-1 pl-2 sm:pl-4' }}">

                        {{-- Level 1 --}}
                        @if ($section->level == 1)

                            <div class="mb-3 flex items-center gap-3">
                                <span class="h-6 w-1 shrink-0 rounded-full bg-[#007b83]"></span>

                                <h2 class="text-base font-bold uppercase tracking-wide text-[#172033] sm:text-lg">
                                    {{ $section->title }}
                                </h2>
                            </div>

                        {{-- Level 2 --}}
                        @else

                            <div class="mb-2 flex items-center gap-2">
                                <span class="text-lg font-bold text-[#007b83]">
                                    ›
                                </span>

                                <h3 class="text-sm font-bold uppercase text-[#007b83] sm:text-[15px]">
                                    {{ $section->title }}
                                </h3>
                            </div>

                        @endif

                        {{-- Dokumen --}}
                        @if ($section->placements->count())

                            <div
                                x-show="sectionCount({{ $section->id }}) > 0"
                                class="divide-y divide-slate-100 {{
                                    $section->level == 1
                                        ? 'rounded-xl border border-slate-200 bg-white shadow-sm'
                                        : 'ml-3 border-l-2 border-[#007b83] pl-3 sm:ml-5'
                                }}"
                            >

                                @foreach($section->placements->sortBy('sort_order') as $placement)
                                    @if ($placement->document)
                                        @include('public.ppid.partials.document-row', [
                                            'document' => $placement->document,
                                            'showYearBadge' => true,
                                            'useYearFilter' => true,
                                        ])
                                    @endif
                                @endforeach

                            </div>

                            <div
                                x-show="sectionCount({{ $section->id }}) === 0"
                                x-cloak
                                class="{{
                                    $section->level == 1
                                        ? 'rounded-xl border border-slate-200 bg-white px-5 py-5 text-sm text-slate-500 shadow-sm'
                                        : 'ml-3 border-l-2 border-[#007b83] py-2 pl-4 text-sm text-slate-500 sm:ml-5'
                                }}"
                            >
                                Belum ada dokumen untuk tahun <span class="font-semibold text-slate-700" x-text="activeYear"></span> pada bagian ini.
                            </div>

                        @else

                            <div
                                class="{{
                                    $section->level == 1
                                        ? 'rounded-xl border border-slate-200 bg-white px-5 py-5 text-sm text-slate-500 shadow-sm'
                                        : 'ml-3 border-l-2 border-[#007b83] py-2 pl-4 text-sm text-slate-500 sm:ml-5'
                                }}"
                            >
                                Belum ada dokumen pada bagian ini.
                            </div>

                        @endif

                    </div>

                @empty

                    <div class="rounded-2xl border border-slate-200 bg-white px-6 py-10 text-center shadow-sm">
                        <p class="text-sm text-slate-500">
                            Belum ada informasi yang tersedia.
                        </p>
                    </div>

                @endforelse

                {{-- Catatan --}}
                <div class="rounded-2xl border border-[#cfe9e7] bg-[#f7fbfb] px-6 py-5 sm:px-8">
                    <p class="text-sm leading-6 text-slate-600">
                        Informasi yang tersedia setiap saat dapat diakses
                        oleh masyarakat melalui halaman ini.
                    </p>
                </div>

            </div>

        </div>
    </section>

    @include('public.ppid.partials.document-preview-modal')

</x-layouts.app>