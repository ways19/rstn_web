<x-layouts.app
    :title="($page->title ?? 'Tugas dan Fungsi PPID') . ' — RSUD R.A.A. Tjokronegoro'"
    :meta-description="$page->description ?? 'Tugas dan Fungsi PPID RSUD R.A.A. Tjokronegoro.'"
>

    {{-- Header --}}
    <x-page-header
        :title="$page->title"
        :description="$page->description"
    />

    {{-- Submenu Profil PPID --}}
    <x-submenus.ppid-profile active="duties" />

    {{-- Breadcrumb --}}
    <div class="bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-5 text-sm" aria-label="Breadcrumb">
                <a href="{{ route('ppid.profile') }}" class="font-medium text-slate-500 hover:text-[#007b83]">
                    PPID
                </a>
                <span class="text-slate-300">›</span>
                <span class="font-semibold text-[#007b83]">
                    {{ $page->title }}
                </span>
            </nav>
        </div>
    </div>

    @php
        $data = $dutiesData ?? \App\Modules\Ppid\Services\PpidDutiesDataService::get();
        $mainDuties = $data['main_duties'] ?? [];
        $functions = $data['operational_functions'] ?? [];
        $authorities = $data['authorities'] ?? [];
    @endphp

    {{-- Konten Terstruktur dari CMS --}}
    <section class="bg-slate-50 pb-16 pt-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-10">

                {{-- 1. TUGAS UTAMA --}}
                @if(count($mainDuties) > 0)
                    <section class="space-y-5">
                        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                            <div>
                                <h3 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
                                    <span class="w-1.5 h-6 rounded-full bg-[#007b83]"></span>
                                    <span>Tugas Utama PPID Pelaksana</span>
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                                    Tanggung jawab pokok pengelolaan dan pelayanan informasi publik di RSUD R.A.A. Tjokronegoro.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($mainDuties as $idx => $duty)
                                <div class="flex items-start gap-3.5 rounded-2xl border border-slate-200/90 bg-slate-50/50 hover:bg-white hover:border-teal-300 hover:shadow-xs p-5 transition">
                                    <span class="w-9 h-9 rounded-xl bg-[#007b83] text-white text-xs font-extrabold flex items-center justify-center shrink-0">
                                        {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <div class="min-w-0">
                                        <h4 class="text-sm font-extrabold text-slate-900">{{ $duty['title'] ?? '' }}</h4>
                                        <p class="text-xs sm:text-[13px] text-slate-600 mt-1 leading-relaxed">{{ $duty['description'] ?? '' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if(count($functions) > 0)
                    <hr class="border-slate-200/80">

                    {{-- 2. FUNGSI OPERASIONAL --}}
                    <section class="space-y-5">
                        <div>
                            <h3 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
                                <span class="w-1.5 h-6 rounded-full bg-[#007b83]"></span>
                                <span>Fungsi Operasional</span>
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                                Pilar operasional layanan keterbukaan informasi publik rumah sakit.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            @foreach($functions as $idx => $fn)
                                <div class="rounded-2xl border border-slate-200/90 bg-white p-5 shadow-2xs hover:border-teal-300 hover:shadow-sm transition flex flex-col gap-3">
                                    <span class="w-10 h-10 rounded-xl bg-teal-50 text-[#007b83] border border-teal-100 flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </span>
                                    <div>
                                        <h4 class="text-sm font-extrabold text-slate-900">{{ $fn['title'] ?? '' }}</h4>
                                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">{{ $fn['description'] ?? '' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                @if(count($authorities) > 0)
                    <hr class="border-slate-200/80">

                    {{-- 3. KEWENANGAN --}}
                    <section class="space-y-4">
                        <h3 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
                            <span class="w-1.5 h-6 rounded-full bg-[#007b83]"></span>
                            <span>Kewenangan PPID Pelaksana</span>
                        </h3>

                        <ul class="space-y-2.5">
                            @foreach($authorities as $auth)
                                <li class="flex items-start gap-3 rounded-xl bg-slate-50/80 border border-slate-200/70 p-3.5 text-xs sm:text-sm text-slate-700 leading-relaxed">
                                    <span class="w-5 h-5 rounded-full bg-teal-50 text-[#007b83] border border-teal-200 flex items-center justify-center text-[11px] font-bold shrink-0 mt-0.5">✓</span>
                                    <span>{{ $auth }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                {{-- 4. CATATAN KERAHASIAAN MEDIS --}}
                @if(!empty($data['confidentiality_note']))
                    <div class="rounded-2xl bg-amber-50/80 border border-amber-200/90 p-5 flex items-start gap-3.5">
                        <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </span>
                        <div>
                            <h4 class="text-sm font-extrabold text-amber-900">{{ $data['confidentiality_title'] ?? 'Catatan Kerahasiaan Medis' }}</h4>
                            <p class="text-xs sm:text-[13px] text-amber-800/90 mt-1 leading-relaxed">{{ $data['confidentiality_note'] }}</p>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </section>

</x-layouts.app>
