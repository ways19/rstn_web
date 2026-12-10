<x-layouts.app
    :title="($page->title ?? 'Profil PPID') . ' — RSUD R.A.A. Tjokronegoro'"
    :meta-description="$page->description ?? 'Profil PPID RSUD R.A.A. Tjokronegoro.'"
>

    {{-- Header --}}
    <x-page-header
        :title="$page->title"
        :description="$page->description"
    />

    {{-- Submenu Profil PPID --}}
    <x-submenus.ppid-profile active="profile" />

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
        $legalBases = $data['legal_bases'] ?? [];
        $divisions = $data['divisions'] ?? [];
        $portalEppidHref = preg_match('#^https?://#i', (string) ($data['portal_eppid'] ?? '')) ? $data['portal_eppid'] : ('https://' . ltrim((string) ($data['portal_eppid'] ?? ''), '/'));
        $websiteRsudHref = preg_match('#^https?://#i', (string) ($data['website_rsud'] ?? '')) ? $data['website_rsud'] : ('https://' . ltrim((string) ($data['website_rsud'] ?? ''), '/'));
        $phoneHref = preg_replace('/[^0-9+]/', '', (string) ($data['phone'] ?? ''));
    @endphp

    {{-- Konten Terstruktur dari CMS --}}
    <section class="bg-slate-50 pb-16 pt-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-10">

                {{-- 1. GAMBARAN UMUM --}}
                <section>
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        <div class="lg:col-span-8 space-y-3.5">
                            <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
                                <span class="w-1.5 h-6 rounded-full bg-[#007b83]"></span>
                                <span>Gambaran Umum</span>
                            </h3>
                            <div class="space-y-3 text-sm leading-7 text-slate-600">
                                @if(!empty($data['intro_paragraph_1']))
                                    <p>{{ $data['intro_paragraph_1'] }}</p>
                                @endif
                                @if(!empty($data['intro_paragraph_2']))
                                    <p>{{ $data['intro_paragraph_2'] }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="lg:col-span-4 rounded-2xl bg-slate-50 border border-slate-200/90 p-5 space-y-3.5">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200/80">
                                <span class="w-8 h-8 rounded-xl bg-[#007b83] text-white flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </span>
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900 leading-tight">Identitas Resmi</p>
                                    <p class="text-[11px] text-slate-500">PPID Pelaksana RSUD</p>
                                </div>
                            </div>
                            <div class="space-y-2.5 text-xs">
                                <div>
                                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Dasar Pembentukan</p>
                                    <p class="font-semibold text-slate-800 mt-0.5">{{ $data['sk_number'] ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Instansi Induk</p>
                                    <p class="font-semibold text-slate-800 mt-0.5">{{ $data['parent_institution'] ?? '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Prinsip Layanan</p>
                                    <p class="font-semibold text-[#007b83] mt-0.5">{{ $data['service_principle'] ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                @if(count($legalBases) > 0)
                    <hr class="border-slate-200/80">

                    {{-- 2. DASAR HUKUM --}}
                    <section class="space-y-5">
                        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                            <div>
                                <h3 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
                                    <span class="w-1.5 h-6 rounded-full bg-[#007b83]"></span>
                                    <span>Dasar Hukum</span>
                                </h3>
                                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                                    Landasan regulasi penyelenggaraan pelayanan informasi publik di RSUD R.A.A. Tjokronegoro.
                                </p>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold self-start sm:self-auto">
                                {{ count($legalBases) }} Regulasi Utama
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                            @foreach($legalBases as $idx => $legal)
                                <div class="flex items-start gap-3.5 rounded-2xl border border-slate-200/90 bg-white p-4 hover:border-teal-300 hover:shadow-xs transition">
                                    <span class="w-9 h-9 rounded-xl bg-teal-50 text-[#007b83] border border-teal-100 text-xs font-extrabold flex items-center justify-center shrink-0">
                                        {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <div class="min-w-0">
                                        @if(!empty($legal['title']))
                                            <p class="text-xs font-bold text-slate-900">{{ $legal['title'] }}</p>
                                        @endif
                                        @if(!empty($legal['description']))
                                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ $legal['description'] }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                <hr class="border-slate-200/80">

                {{-- 3. STRUKTUR KEANGGOTAAN PPID PELAKSANA --}}
                <section class="space-y-6">
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
                            <span class="w-1.5 h-6 rounded-full bg-[#007b83]"></span>
                            <span>Struktur Keanggotaan PPID Pelaksana</span>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">
                            Susunan tim pengelola informasi publik berdasarkan {{ $data['sk_number'] ?? 'SK Direktur' }}.
                        </p>
                    </div>

                    {{-- Pimpinan Utama --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="rounded-2xl border border-teal-200/80 border-l-4 border-l-[#007b83] bg-teal-50/40 p-5 flex items-start gap-4">
                            <span class="w-11 h-11 rounded-xl bg-[#007b83] text-white flex items-center justify-center shrink-0 shadow-xs">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </span>
                            <div class="min-w-0">
                                <span class="inline-block text-[10.5px] font-extrabold uppercase tracking-wider text-[#007b83]">Atasan PPID Pelaksana</span>
                                <p class="text-sm sm:text-base font-extrabold text-slate-900 mt-0.5 leading-snug">{{ $data['atasan_name'] ?? '-' }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $data['atasan_position'] ?? '' }}</p>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-teal-200/80 border-l-4 border-l-[#007b83] bg-teal-50/40 p-5 flex items-start gap-4">
                            <span class="w-11 h-11 rounded-xl bg-[#007b83] text-white flex items-center justify-center shrink-0 shadow-xs">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </span>
                            <div class="min-w-0">
                                <span class="inline-block text-[10.5px] font-extrabold uppercase tracking-wider text-[#007b83]">PPID Pelaksana</span>
                                <p class="text-sm sm:text-base font-extrabold text-slate-900 mt-0.5 leading-snug">{{ $data['pelaksana_name'] ?? '-' }}</p>
                                <p class="text-xs text-slate-500 mt-0.5">{{ $data['pelaksana_position'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Bidang Pelaksana --}}
                    @if(count($divisions) > 0)
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                            @foreach($divisions as $dIdx => $div)
                                <div class="rounded-2xl border border-slate-200/90 bg-white overflow-hidden flex flex-col shadow-2xs">
                                    <div class="bg-slate-50 px-5 py-4 border-b border-slate-200/80 flex items-center gap-3 min-h-[76px]">
                                        <span class="w-8 h-8 rounded-lg bg-[#007b83] text-white text-xs font-extrabold flex items-center justify-center shrink-0">
                                            {{ str_pad((string) ($dIdx + 1), 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <h4 class="text-sm font-extrabold text-slate-900 leading-snug">
                                            {{ $div['title'] ?? 'Bidang PPID' }}
                                        </h4>
                                    </div>
                                    <div class="p-5 space-y-4 flex-1">
                                        @if(!empty($div['ketua_name']))
                                            <div class="rounded-xl bg-teal-50/70 border border-teal-100 p-3">
                                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#007b83]">Ketua Bidang</span>
                                                <p class="text-xs sm:text-[13px] font-bold text-slate-900 mt-0.5">{{ $div['ketua_name'] }}</p>
                                                @if(!empty($div['ketua_position']))
                                                    <p class="text-[11px] text-slate-500">{{ $div['ketua_position'] }}</p>
                                                @endif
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
                </section>

                <hr class="border-slate-200/80">

                {{-- 4. LAYANAN & PORTAL INFORMASI --}}
                <section class="space-y-5">
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
                            <span class="w-1.5 h-6 rounded-full bg-[#007b83]"></span>
                            <span>Layanan &amp; Portal Informasi</span>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">
                            Kanal resmi akses dan permohonan Informasi Publik RSUD R.A.A. Tjokronegoro.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        @if(!empty($data['portal_eppid']))
                            <a href="{{ $portalEppidHref }}" target="_blank" rel="noopener noreferrer"
                               class="group flex items-center gap-4 rounded-2xl border border-slate-200/90 bg-slate-50/60 hover:bg-white hover:border-teal-300 hover:shadow-sm p-4 transition">
                                <span class="w-10 h-10 rounded-xl bg-teal-50 text-[#007b83] group-hover:bg-[#007b83] group-hover:text-white flex items-center justify-center shrink-0 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Portal Resmi e-PPID</p>
                                    <p class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-[#007b83] truncate mt-0.5 transition">{{ $data['portal_eppid'] }}</p>
                                </div>
                            </a>
                        @endif

                        @if(!empty($data['website_rsud']))
                            <a href="{{ $websiteRsudHref }}" target="_blank" rel="noopener noreferrer"
                               class="group flex items-center gap-4 rounded-2xl border border-slate-200/90 bg-slate-50/60 hover:bg-white hover:border-teal-300 hover:shadow-sm p-4 transition">
                                <span class="w-10 h-10 rounded-xl bg-teal-50 text-[#007b83] group-hover:bg-[#007b83] group-hover:text-white flex items-center justify-center shrink-0 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Laman Resmi RSUD</p>
                                    <p class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-[#007b83] truncate mt-0.5 transition">{{ $data['website_rsud'] }}</p>
                                </div>
                            </a>
                        @endif

                        @if(!empty($siteContact['ppid_email']))
                            <a href="mailto:{{ $siteContact['ppid_email'] }}"
                               class="group flex items-center gap-4 rounded-2xl border border-slate-200/90 bg-slate-50/60 hover:bg-white hover:border-teal-300 hover:shadow-sm p-4 transition">
                                <span class="w-10 h-10 rounded-xl bg-teal-50 text-[#007b83] group-hover:bg-[#007b83] group-hover:text-white flex items-center justify-center shrink-0 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Email Resmi</p>
                                    <p class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-[#007b83] truncate mt-0.5 transition">{{ $siteContact['ppid_email'] }}</p>
                                </div>
                            </a>
                        @endif

                        @if(!empty($siteContact['ppid_phone']))
                            <a href="tel:{{ $siteContact['ppid_phone_href'] }}"
                               class="group flex items-center gap-4 rounded-2xl border border-slate-200/90 bg-slate-50/60 hover:bg-white hover:border-teal-300 hover:shadow-sm p-4 transition">
                                <span class="w-10 h-10 rounded-xl bg-teal-50 text-[#007b83] group-hover:bg-[#007b83] group-hover:text-white flex items-center justify-center shrink-0 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Telepon</p>
                                    <p class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-[#007b83] truncate mt-0.5 transition">{{ $siteContact['ppid_phone'] }}</p>
                                </div>
                            </a>
                        @endif

                        @if(!empty($siteContact['address']))
                            <div class="md:col-span-2 flex items-center gap-4 rounded-2xl border border-slate-200/90 bg-slate-50/60 p-4">
                                <span class="w-10 h-10 rounded-xl bg-teal-50 text-[#007b83] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[10.5px] font-bold uppercase tracking-wider text-slate-400">Alamat Layanan PPID</p>
                                    <p class="text-xs sm:text-sm font-bold text-slate-800 mt-0.5">{{ $siteContact['address'] }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="mt-4">
                        <x-public.unit-contacts placement="ppid" title="Kontak PPID Tambahan" />
                    </div>
                </section>

            </div>
        </div>
    </section>

</x-layouts.app>
