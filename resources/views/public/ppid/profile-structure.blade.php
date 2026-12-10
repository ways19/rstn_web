<x-layouts.app
    :title="($page->title ?? 'Struktur PPID') . ' — RSUD R.A.A. Tjokronegoro'"
    :meta-description="$page->description ?? 'Struktur PPID RSUD R.A.A. Tjokronegoro.'"
>

    {{-- Header --}}
    <x-page-header
        :title="$page->title"
        :description="$page->description"
    />

    {{-- Submenu Profil PPID --}}
    <x-submenus.ppid-profile active="structure" />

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
        $data = $ppidData ?? \App\Modules\Ppid\Services\PpidProfileDataService::get();
        $divisions = $data['divisions'] ?? [];
    @endphp

    {{-- Bagan Organisasi Dinamis dari CMS --}}
    <section class="bg-slate-50 pb-16 pt-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-8">

                {{-- Header Ringkas --}}
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                    <div>
                        <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
                            <span class="w-1.5 h-6 rounded-full bg-[#007b83]"></span>
                            <span>Bagan Struktur Organisasi PPID Pelaksana</span>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">
                            Susunan organisasi pengelola informasi publik berdasarkan {{ $data['sk_number'] ?? 'SK Direktur' }}.
                        </p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-teal-50 border border-teal-200/70 text-[#007b83] text-[11px] font-bold self-start sm:self-auto">
                        {{ count($divisions) }} Bidang Pelaksana
                    </span>
                </div>

                {{-- Kanvas Bagan Organisasi --}}
                <div class="rounded-2xl bg-slate-50/80 border border-slate-200/80 p-5 sm:p-8">

                    {{-- LEVEL 1: ATASAN PPID PELAKSANA --}}
                    <div class="max-w-md mx-auto">
                        <div class="rounded-2xl bg-white border border-teal-200/90 border-t-4 border-t-[#007b83] shadow-sm p-5 flex items-center gap-4">
                            <span class="w-12 h-12 rounded-xl bg-[#007b83] text-white flex items-center justify-center shrink-0 shadow-xs">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <span class="inline-block px-2 py-0.5 rounded-md bg-teal-50 text-[#007b83] text-[10px] font-extrabold uppercase tracking-wider">
                                    Atasan PPID Pelaksana
                                </span>
                                <p class="text-sm sm:text-base font-extrabold text-slate-900 mt-1 leading-snug">
                                    {{ $data['atasan_name'] ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $data['atasan_position'] ?? '' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Garis Penghubung Level 1 -> Level 2 --}}
                    <div class="flex flex-col items-center">
                        <div class="w-0.5 h-7 bg-teal-300"></div>
                    </div>

                    {{-- LEVEL 2: PPID PELAKSANA --}}
                    <div class="max-w-md mx-auto">
                        <div class="rounded-2xl bg-white border border-slate-200 border-l-4 border-l-[#007b83] shadow-sm p-5 flex items-center gap-4">
                            <span class="w-12 h-12 rounded-xl bg-teal-50 text-[#007b83] border border-teal-100 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <span class="inline-block px-2 py-0.5 rounded-md bg-slate-100 text-[#007b83] text-[10px] font-extrabold uppercase tracking-wider">
                                    PPID Pelaksana
                                </span>
                                <p class="text-sm sm:text-base font-extrabold text-slate-900 mt-1 leading-snug">
                                    {{ $data['pelaksana_name'] ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $data['pelaksana_position'] ?? '' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    @if(count($divisions) > 0)
                        {{-- Garis Cabang (Desktop) --}}
                        <div class="hidden lg:block">
                            <div class="w-0.5 h-7 bg-teal-300 mx-auto"></div>
                            @if(count($divisions) >= 2)
                                <div class="w-2/3 mx-auto h-0.5 bg-teal-300"></div>
                                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                                    @foreach($divisions as $idx => $div)
                                        @if($idx < 3)
                                            <div class="flex justify-center"><div class="w-0.5 h-6 bg-teal-300"></div></div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="lg:hidden flex justify-center">
                            <div class="w-0.5 h-6 bg-teal-300"></div>
                        </div>

                        {{-- LEVEL 3: BIDANG PELAKSANA --}}
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                            @foreach($divisions as $dIdx => $div)
                                <div class="rounded-2xl bg-white border border-slate-200/90 shadow-xs overflow-hidden flex flex-col">
                                    <div class="bg-slate-50/90 px-5 py-4 border-b border-slate-200/80 flex items-center gap-3 min-h-[76px]">
                                        <span class="w-8 h-8 rounded-lg bg-[#007b83] text-white text-xs font-extrabold flex items-center justify-center shrink-0">
                                            {{ str_pad((string) ($dIdx + 1), 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <h4 class="text-sm font-extrabold text-slate-900 leading-snug">
                                            {{ $div['title'] ?? 'Bidang PPID' }}
                                        </h4>
                                    </div>
                                    <div class="p-5 space-y-4 flex-1">
                                        @if(!empty($div['ketua_name']))
                                            <div class="rounded-xl bg-teal-50/70 border border-teal-100 p-3.5 flex items-start gap-3">
                                                <span class="w-8 h-8 rounded-lg bg-[#007b83] text-white flex items-center justify-center shrink-0 mt-0.5">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                </span>
                                                <div class="min-w-0">
                                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#007b83]">Ketua Bidang</span>
                                                    <p class="text-xs sm:text-[13px] font-bold text-slate-900 mt-0.5 leading-snug">{{ $div['ketua_name'] }}</p>
                                                    @if(!empty($div['ketua_position']))
                                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $div['ketua_position'] }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif

                                        @if(!empty($div['members']))
                                            <div class="space-y-2.5">
                                                <span class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Anggota</span>
                                                <div class="divide-y divide-slate-100">
                                                    @foreach($div['members'] as $mem)
                                                        <div class="py-2 first:pt-0 last:pb-0">
                                                            <p class="text-xs font-semibold text-slate-800">{{ $mem['name'] ?? '' }}</p>
                                                            @if(!empty($mem['position']))
                                                                <p class="text-[11px] text-slate-500">{{ $mem['position'] }}</p>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Kartu Dokumen Resmi SK & Struktur PPID --}}
                <div class="rounded-2xl border border-slate-200/90 bg-white p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-2xs">
                    <div class="flex items-start sm:items-center gap-4">
                        <span class="w-11 h-11 rounded-xl bg-teal-50 text-[#007b83] border border-teal-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </span>
                        <div>
                            <h4 class="text-sm font-extrabold text-slate-900">Dokumen Resmi Struktur &amp; SK Tim PPID</h4>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Lihat salinan Keputusan Direktur RSUD R.A.A. Tjokronegoro tentang Susunan Tim PPID Pelaksana.
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('ppid.profile.team') }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#006168] text-white text-xs font-bold shadow-xs transition shrink-0">
                        <span>Lihat Dokumen SK</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>

            </div>
        </div>
    </section>

</x-layouts.app>
