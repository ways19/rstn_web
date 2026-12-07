@php
    $vData = \App\Modules\Content\Services\VisitingRulesDataService::get();
    $sessions = $vData['sessions'] ?? [];
    $rulesList = $vData['rules'] ?? [];
    $ruleStyles = [
        [
            'bg' => 'bg-teal-50 dark:bg-teal-950/60 text-[#007b83] dark:text-teal-300 border-teal-200/70 dark:border-teal-800',
            'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        [
            'bg' => 'bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-300 border-rose-200/70 dark:border-rose-900',
            'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
        ],
        [
            'bg' => 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-300 border-emerald-200/70 dark:border-emerald-900',
            'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'bg' => 'bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-300 border-sky-200/70 dark:border-sky-900',
            'icon' => 'M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15zM17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2',
        ],
        [
            'bg' => 'bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-300 border-indigo-200/70 dark:border-indigo-900',
            'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z',
        ],
        [
            'bg' => 'bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-300 border-amber-200/70 dark:border-amber-900',
            'icon' => 'M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636',
        ],
    ];
@endphp

<x-layouts.app
    :title="($page->title ?? 'Tata Tertib Jam Berkunjung') . ' — RSUD R.A.A. Tjokronegoro'"
    :meta-description="$page->description ?? 'Informasi jadwal jam besuk dan tata tertib pengunjung pasien rawat inap RSUD R.A.A. Tjokronegoro Purworejo.'"
>

    <x-page-header
        :title="$page->title ?? 'Tata Tertib Jam Berkunjung'"
        :description="$page->description ?? 'Jadwal jam besuk dan pedoman kunjungan pasien rawat inap demi kenyamanan serta keselamatan bersama.'"
    />

    {{-- Breadcrumb --}}
    <div class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200/60 dark:border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <span class="font-medium text-slate-500">Informasi</span>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-semibold text-[#007b83] dark:text-teal-400">{{ $page->title ?? 'Tata Tertib Jam Berkunjung' }}</span>
            </nav>
        </div>
    </div>

    <section class="pt-5 sm:pt-6 pb-12 sm:pb-14 bg-slate-50/60 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-8 sm:space-y-10">

            {{-- BAGIAN 1: JADWAL JAM BERKUNJUNG --}}
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs overflow-hidden">
                <div class="p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-teal-50 dark:bg-teal-950/70 text-[#007b83] dark:text-teal-400 border border-teal-200/70 dark:border-teal-800 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            @if(!empty($vData['schedule_label']))
                                <span class="text-[11px] font-bold uppercase tracking-widest text-[#007b83] dark:text-teal-400">{{ $vData['schedule_label'] }}</span>
                            @endif
                            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white mt-0.5">{{ $vData['schedule_title'] ?? 'Jadwal Jam Berkunjung' }}</h2>
                            @if(!empty($vData['schedule_subtitle']))
                                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $vData['schedule_subtitle'] }}</p>
                            @endif
                        </div>
                    </div>

                    @if(count($sessions) > 0)
                        <div class="grid grid-cols-2 gap-3 sm:gap-4 shrink-0">
                            @foreach($sessions as $session)
                                <div class="px-5 py-4 rounded-2xl bg-teal-50/80 dark:bg-teal-950/40 border border-teal-200/80 dark:border-teal-800/80 text-center min-w-[155px]">
                                    <span class="text-[10.5px] font-bold uppercase tracking-wider text-[#007b83] dark:text-teal-300 block">{{ $session['label'] ?? '' }}</span>
                                    <span class="text-lg sm:text-xl font-black text-slate-900 dark:text-white mt-1 block">{{ $session['time'] ?? '' }}</span>
                                    <span class="text-[11px] text-slate-500 dark:text-slate-400">{{ $session['zone'] ?? 'WIB' }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if(!empty($vData['notice_text']))
                    <div class="px-6 sm:px-8 py-3.5 bg-amber-50/80 dark:bg-amber-950/30 border-t border-amber-200/70 dark:border-amber-900/60 flex items-center gap-2.5 text-xs text-amber-900 dark:text-amber-200">
                        <span class="w-5 h-5 rounded-full bg-amber-200/80 dark:bg-amber-900/70 text-amber-800 dark:text-amber-200 flex items-center justify-center font-bold shrink-0">!</span>
                        <span>{{ $vData['notice_text'] }}</span>
                    </div>
                @endif
            </div>

            {{-- BAGIAN 2: KETENTUAN TATA TERTIB --}}
            @if(count($rulesList) > 0)
                <div class="space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                        <div>
                            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white mt-0.5">{{ $vData['rules_title'] ?? 'Pedoman Selama Berkunjung' }}</h2>
                        </div>
                        @if(!empty($vData['rules_subtitle']))
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $vData['rules_subtitle'] }}</p>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                        @foreach($rulesList as $idx => $rule)
                            @php $style = $ruleStyles[$idx % count($ruleStyles)]; @endphp
                            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 p-5 sm:p-6 shadow-2xs hover:border-teal-300 dark:hover:border-teal-700 hover:shadow-md transition space-y-3">
                                <div class="w-10 h-10 rounded-xl border {{ $style['bg'] }} flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $style['icon'] }}"/>
                                    </svg>
                                </div>
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">{{ $rule['title'] ?? '' }}</h3>
                                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed">{{ $rule['desc'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- BAGIAN 3: ADA PERTANYAAN --}}
            <div class="bg-teal-50/80 dark:bg-teal-950/30 rounded-3xl border border-teal-200/80 dark:border-teal-900/60 p-6 sm:p-7 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-5">
                <div class="space-y-1">
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900 dark:text-white">{{ $vData['contact_title'] ?? 'Ada Pertanyaan Mengenai Kunjungan?' }}</h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                        {{ $vData['contact_text'] ?? 'Hubungi layanan informasi RSUD R.A.A. Tjokronegoro untuk bantuan terkait ruang rawat inap dan fasilitas pengunjung.' }}
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    @if(!empty($siteContact['visiting_whatsapp_href']))
                        <a href="https://wa.me/{{ $siteContact['visiting_whatsapp_href'] }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/></svg>
                            <span>WhatsApp</span>
                        </a>
                    @else
                        <a href="tel:{{ $siteContact['phone_href'] }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-slate-100 hover:border-[#007b83] font-bold text-xs transition">
                            <span>📞 {{ $siteContact['phone'] }}</span>
                        </a>
                    @endif
                    <a href="mailto:{{ $siteContact['email'] }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-[#007b83] font-semibold text-xs transition">
                        <span>✉ {{ $siteContact['email'] }}</span>
                    </a>
                </div>
            </div>

        </div>
    </section>

</x-layouts.app>
