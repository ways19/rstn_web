@php
    $data = $emergencyData ?? \App\Modules\Content\Services\EmergencyReferralDataService::get();
    $pageTitle = $page->title ?? 'Rujukan Gawat Darurat';
    $pageDesc = $page->description ?: 'Informasi mengenai layanan IGD 24 jam, ambulans, dan prosedur rujukan gawat darurat RSUD R.A.A. Tjokronegoro.';

    $criticalIcons = [
        'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
        'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'M13 10V3L4 14h7v7l9-11h-7z',
        'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
    ];
    $criticalItems = $data['critical_items'] ?? [];
    $ambulanceFeatures = $data['ambulance_features'] ?? [];
    $procedureSteps = $data['procedure_steps'] ?? [];
@endphp

<x-layouts.app :title="$pageTitle . ' — RSUD R.A.A. Tjokronegoro'" :meta-description="$pageDesc">

    <x-page-header
        :title="$pageTitle"
        :description="$pageDesc"
    />

    {{-- Breadcrumb --}}
    <div class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200/60 dark:border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <span class="font-medium text-slate-500">Informasi</span>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-semibold text-[#007b83] dark:text-teal-400">{{ $pageTitle }}</span>
            </nav>
        </div>
    </div>

    <section class="pt-5 sm:pt-6 pb-12 sm:pb-14 bg-slate-50/60 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8 sm:space-y-10">

            {{-- BAGIAN 1: KONDISI KRITIS & LAYANAN AMBULANS --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

                {{-- Kartu Kiri: Kapan Harus Menghubungi IGD --}}
                <div class="lg:col-span-7 bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs overflow-hidden flex flex-col justify-between">
                    <div class="h-1.5 w-full bg-gradient-to-r from-rose-600 via-rose-500 to-amber-500"></div>
                    <div class="p-6 sm:p-8 space-y-6 flex-1 flex flex-col justify-between">
                        <div class="space-y-3">
                            @if(!empty($data['critical_badge']))
                                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-50 dark:bg-rose-950/60 border border-rose-200/80 dark:border-rose-900 text-rose-700 dark:text-rose-300 text-[11px] font-bold uppercase tracking-wider">
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-500 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-rose-600"></span>
                                    </span>
                                    <span>{{ $data['critical_badge'] }}</span>
                                </div>
                            @endif
                            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                                {{ $data['critical_title'] ?? 'Kapan Harus Segera Menghubungi IGD?' }}
                            </h2>
                            @if(!empty($data['critical_subtitle']))
                                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                                    {{ $data['critical_subtitle'] }}
                                </p>
                            @endif
                        </div>

                        @if(count($criticalItems))
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                @foreach($criticalItems as $idx => $item)
                                    <div class="p-4 rounded-2xl bg-rose-50/50 dark:bg-rose-950/25 border border-rose-100 dark:border-rose-900/50 flex items-start gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-rose-100 dark:bg-rose-900/60 text-rose-600 dark:text-rose-300 flex items-center justify-center shrink-0">
                                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $criticalIcons[$idx % count($criticalIcons)] }}"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white">{{ $item['title'] ?? '' }}</h3>
                                            @if(!empty($item['description']))
                                                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">{{ $item['description'] }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="pt-2 flex flex-wrap items-center gap-3">
                            <a href="tel:{{ $siteContact['emergency_href'] }}"
                               class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs sm:text-sm shadow-sm transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>Hotline IGD: {{ $siteContact['emergency_phone'] }}</span>
                            </a>
                            @if(!empty($siteContact['igd_whatsapp_href']))
                                <a href="https://wa.me/{{ $siteContact['igd_whatsapp_href'] }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm shadow-sm transition">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                                    <span>WA IGD: {{ $siteContact['igd_whatsapp'] }}</span>
                                </a>
                            @endif
                            <x-public.unit-contacts placement="igd" variant="inline" />
                        </div>
                    </div>
                </div>

                {{-- Kartu Kanan: Layanan Ambulans & Evakuasi Medis --}}
                <div class="lg:col-span-5 bg-gradient-to-br from-[#005b64] via-[#007b83] to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-sm flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center">
                            <svg class="w-6 h-6 text-teal-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                        </div>
                        <div>
                            @if(!empty($data['ambulance_badge']))
                                <span class="text-[11px] font-bold uppercase tracking-widest text-teal-200">{{ $data['ambulance_badge'] }}</span>
                            @endif
                            <h2 class="text-xl sm:text-2xl font-extrabold mt-1">{{ $data['ambulance_title'] ?? 'Layanan Ambulans Siaga' }}</h2>
                            @if(!empty($data['ambulance_desc']))
                                <p class="text-xs sm:text-sm text-teal-100/90 mt-1.5 leading-relaxed">
                                    {{ $data['ambulance_desc'] }}
                                </p>
                            @endif
                        </div>

                        @if(count($ambulanceFeatures))
                            <ul class="space-y-3 pt-1 text-xs sm:text-sm">
                                @foreach($ambulanceFeatures as $feature)
                                    <li class="flex items-start gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-teal-400/20 text-teal-200 flex items-center justify-center shrink-0 mt-0.5 text-xs font-bold">✓</span>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-white/15 flex items-center justify-between gap-3">
                        <div>
                            <span class="text-[10.5px] uppercase tracking-wider text-teal-200 block">{{ $data['ambulance_hours_label'] ?: 'Siaga Setiap Hari' }}</span>
                            <span class="text-sm sm:text-base font-extrabold">{{ $data['ambulance_hours_value'] ?: '24 Jam Non-Stop' }}</span>
                        </div>
                        <a href="{{ route('services.detail', 'igd-24-jam') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/25 text-white font-bold text-xs transition shrink-0">
                            <span>{{ $data['ambulance_button_text'] ?: 'Profil IGD' }}</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- BAGIAN 2: PROSEDUR RUJUKAN DARURAT --}}
            @if(count($procedureSteps))
                <div id="prosedur-rujukan" class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs p-6 sm:p-8 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                        <div>
                            @if(!empty($data['procedure_badge']))
                                <span class="text-[11px] font-bold uppercase tracking-widest text-[#007b83] dark:text-teal-400">{{ $data['procedure_badge'] }}</span>
                            @endif
                            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white mt-0.5">{{ $data['procedure_title'] ?? 'Prosedur Rujukan Gawat Darurat' }}</h2>
                        </div>
                        @if(!empty($data['procedure_subtitle']))
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $data['procedure_subtitle'] }}</p>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
                        @foreach($procedureSteps as $idx => $step)
                            <div class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/70 space-y-2.5">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 rounded-xl bg-[#007b83] text-white font-extrabold text-sm flex items-center justify-center shadow-2xs shrink-0">
                                        {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">{{ $step['title'] ?? '' }}</h3>
                                </div>
                                @if(!empty($step['description']))
                                    <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">
                                        {{ $step['description'] }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </section>

</x-layouts.app>
