@php
    $rf = $rfData ?? \App\Modules\Content\Services\RegistrationFlowDataService::get();
    $requirementCards = $rf['requirement_cards'] ?? [];
    $arrivalSteps = $rf['arrival_steps'] ?? [];
    $onlineSteps = $rf['online_steps'] ?? [];
    $offlineSteps = $rf['offline_steps'] ?? [];
@endphp

<x-layouts.app :title="($rf['header_title'] ?? 'Alur Pendaftaran') . ' — RSUD R.A.A. Tjokronegoro'" :meta-description="$rf['header_desc'] ?? 'Panduan syarat dokumen dan alur pendaftaran pasien online maupun langsung di RSUD R.A.A. Tjokronegoro Purworejo.'">

    <x-page-header
        :title="$rf['header_title'] ?? 'Alur Pendaftaran'"
        :description="$rf['header_desc'] ?? 'Panduan persyaratan dokumen serta tahapan pendaftaran pasien secara online maupun langsung di RSUD R.A.A. Tjokronegoro.'"
    />

    {{-- Breadcrumb --}}
    <div class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200/60 dark:border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <span class="font-medium text-slate-500">Informasi</span>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-semibold text-[#007b83] dark:text-teal-400">{{ $rf['header_title'] ?? 'Alur Pendaftaran' }}</span>
            </nav>
        </div>
    </div>

    <section class="pt-5 sm:pt-6 pb-12 sm:pb-14 bg-slate-50/60 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-10 sm:space-y-12">

            {{-- BAGIAN 1: DOKUMEN PERSYARATAN --}}
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @foreach($requirementCards as $cIdx => $card)
                        @php $isHighlight = !empty($card['highlight']); @endphp

                        @if($isHighlight)
                            {{-- Kartu Highlight Teal RSUD --}}
                            <div class="bg-gradient-to-br from-[#005b64] to-[#007b83] rounded-3xl p-6 text-white shadow-md ring-1 ring-teal-500/30 flex flex-col justify-between space-y-4">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div class="w-11 h-11 rounded-2xl bg-white/15 border border-white/20 text-white flex items-center justify-center">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        </div>
                                        @if(!empty($card['badge']))
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/15 text-teal-100 border border-white/20">{{ $card['badge'] }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="text-base font-extrabold">{{ $card['title'] ?? '' }}</h3>
                                        @if(!empty($card['desc']))
                                            <p class="text-xs text-teal-100/90 mt-1">{{ $card['desc'] }}</p>
                                        @endif
                                    </div>
                                    @if(!empty($card['items']))
                                        <ul class="space-y-2.5 pt-2 text-xs text-teal-50">
                                            @foreach($card['items'] as $item)
                                                <li class="flex items-start gap-2.5">
                                                    <span class="w-4 h-4 rounded-full bg-white/20 text-white flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">✓</span>
                                                    <span>{{ $item }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                        @else
                            {{-- Kartu Putih Standar --}}
                            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 p-6 shadow-xs flex flex-col justify-between space-y-4">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div class="w-11 h-11 rounded-2xl bg-slate-100 dark:bg-slate-800 text-[#007b83] dark:text-teal-400 flex items-center justify-center">
                                            @if($cIdx === 0)
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            @else
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            @endif
                                        </div>
                                        @if(!empty($card['badge']))
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-teal-50 dark:bg-teal-950 text-[#007b83] dark:text-teal-300 border border-teal-200/80 dark:border-teal-800">{{ $card['badge'] }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <h3 class="text-base font-extrabold text-slate-900 dark:text-white">{{ $card['title'] ?? '' }}</h3>
                                        @if(!empty($card['desc']))
                                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $card['desc'] }}</p>
                                        @endif
                                    </div>
                                    @if(!empty($card['items']))
                                        <ul class="space-y-2.5 pt-2 text-xs text-slate-600 dark:text-slate-300">
                                            @foreach($card['items'] as $item)
                                                <li class="flex items-start gap-2.5">
                                                    <span class="w-4 h-4 rounded-full bg-teal-50 dark:bg-teal-950 text-[#007b83] dark:text-teal-400 flex items-center justify-center shrink-0 mt-0.5 text-[10px] font-bold">✓</span>
                                                    <span>{{ $item }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- BAGIAN 2: VISUAL ALUR KEDATANGAN --}}
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs p-6 sm:p-8 space-y-6">
                <div class="text-center max-w-xl mx-auto">
                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white mt-0.5">{{ $rf['arrival_title'] ?? 'Visual Alur Kedatangan Pasien' }}</h2>
                    @if(!empty($rf['arrival_subtitle']))
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $rf['arrival_subtitle'] }}</p>
                    @endif
                </div>

                @php
                    $stepCount = count($arrivalSteps);
                    $arrivalGridCols = match (true) {
                        $stepCount <= 3 => 'lg:grid-cols-3',
                        $stepCount === 4 => 'lg:grid-cols-4',
                        default => 'lg:grid-cols-5',
                    };
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 {{ $arrivalGridCols }} gap-4">
                    @foreach($arrivalSteps as $sIdx => $step)
                        <div class="p-4 rounded-2xl bg-slate-50/90 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/70 text-center space-y-2.5">
                            <span class="w-9 h-9 mx-auto rounded-xl bg-teal-50 dark:bg-teal-950/70 text-[#007b83] dark:text-teal-300 border border-teal-200/80 dark:border-teal-800 font-extrabold text-xs flex items-center justify-center">
                                {{ $step['no'] ?? str_pad((string) ($sIdx + 1), 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white">{{ $step['title'] ?? '' }}</h3>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-relaxed">{{ $step['desc'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- BAGIAN 3: PERBANDINGAN PENDAFTARAN ONLINE VS LANGSUNG --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Pendaftaran Online --}}
                <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs p-6 sm:p-7 flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                            <div>
                                @if(!empty($rf['online_eyebrow']))
                                    <span class="text-[10.5px] font-bold uppercase tracking-widest text-[#007b83] dark:text-teal-400">{{ $rf['online_eyebrow'] }}</span>
                                @endif
                                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">{{ $rf['online_title'] ?? 'Pendaftaran Online' }}</h3>
                            </div>
                            @if(!empty($rf['online_badge']))
                                <span class="px-3 py-1 rounded-full bg-teal-50 dark:bg-teal-950 text-[#007b83] dark:text-teal-300 border border-teal-200/80 dark:border-teal-800 text-[11px] font-bold">{{ $rf['online_badge'] }}</span>
                            @endif
                        </div>

                        <ol class="space-y-4 text-xs">
                            @foreach($onlineSteps as $oIdx => $step)
                                <li class="flex items-start gap-3">
                                    <span class="w-7 h-7 rounded-lg bg-teal-50 dark:bg-teal-950 text-[#007b83] dark:text-teal-300 font-extrabold flex items-center justify-center shrink-0">{{ str_pad((string) ($oIdx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <div>
                                        <p class="font-bold text-slate-900 dark:text-white">{{ $step['title'] ?? '' }}</p>
                                        @if(!empty($step['desc']))
                                            <p class="text-slate-500 dark:text-slate-400 mt-0.5 leading-relaxed">{{ $step['desc'] }}</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    @if(!empty($rf['online_cta_label']) && !empty($rf['online_cta_url']))
                        <div class="pt-2">
                            <a href="{{ $rf['online_cta_url'] }}" target="_blank" rel="noopener noreferrer"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white font-bold text-xs sm:text-sm shadow-xs transition">
                                <span>{{ $rf['online_cta_label'] }}</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Pendaftaran Langsung --}}
                <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs p-6 sm:p-7 flex flex-col justify-between space-y-5">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-3 pb-4 border-b border-slate-100 dark:border-slate-800">
                            <div>
                                @if(!empty($rf['offline_eyebrow']))
                                    <span class="text-[10.5px] font-bold uppercase tracking-widest text-slate-500 dark:text-slate-400">{{ $rf['offline_eyebrow'] }}</span>
                                @endif
                                <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">{{ $rf['offline_title'] ?? 'Pendaftaran Langsung' }}</h3>
                            </div>
                            @if(!empty($rf['offline_badge']))
                                <span class="px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-[11px] font-bold">{{ $rf['offline_badge'] }}</span>
                            @endif
                        </div>

                        <ol class="space-y-4 text-xs">
                            @foreach($offlineSteps as $fIdx => $step)
                                <li class="flex items-start gap-3">
                                    <span class="w-7 h-7 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-extrabold flex items-center justify-center shrink-0">{{ str_pad((string) ($fIdx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                    <div>
                                        <p class="font-bold text-slate-900 dark:text-white">{{ $step['title'] ?? '' }}</p>
                                        @if(!empty($step['desc']))
                                            <p class="text-slate-500 dark:text-slate-400 mt-0.5 leading-relaxed">{{ $step['desc'] }}</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    @if(!empty($rf['offline_note']))
                        <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-800/70 border border-slate-200/70 dark:border-slate-700 text-xs text-slate-600 dark:text-slate-300 flex items-center gap-2.5">
                            <span class="text-[#007b83] dark:text-teal-400 font-bold text-sm shrink-0">ℹ</span>
                            <span>{{ $rf['offline_note'] }}</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- BAGIAN 4: BUTUH BANTUAN --}}
            <div class="bg-teal-50/80 dark:bg-teal-950/30 rounded-3xl border border-teal-200/80 dark:border-teal-900/60 p-6 sm:p-7 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-5">
                <div class="space-y-1">
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white">{{ $rf['help_title'] ?? 'Butuh Bantuan Pendaftaran?' }}</h3>
                    @if(!empty($rf['help_desc']))
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                            {{ $rf['help_desc'] }}
                        </p>
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <a href="tel:{{ $siteContact['phone_href'] }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 hover:border-[#007b83] font-bold text-xs transition">
                        <span>📞 {{ $siteContact['phone'] }}</span>
                    </a>
                    <a href="https://wa.me/{{ $siteContact['humas_whatsapp_href'] }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition">
                        <span>💬 WhatsApp CS</span>
                    </a>
                    <a href="mailto:{{ $siteContact['email'] }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-[#007b83] font-semibold text-xs transition">
                        <span>✉ {{ $siteContact['email'] }}</span>
                    </a>
                    <x-public.unit-contacts placement="pendaftaran" variant="inline" />
                </div>
            </div>

        </div>
    </section>

</x-layouts.app>
