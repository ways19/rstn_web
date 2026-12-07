<x-layouts.app title="Pendidikan & Pelatihan (Diklat) — RSUD R.A.A. Tjokronegoro">

    <x-page-header
        :title="$page->title ?: 'Pendidikan & Pelatihan (Diklat)'"
        :description="$page->description ?: 'Informasi mengenai pendidikan dan pelatihan di RSUD R.A.A. Tjokronegoro.'"
    />

    {{-- Submenu Pendidikan & Pelatihan --}}
    <x-submenus.diklat active="profile" />

    {{-- Breadcrumb --}}
    <div class="bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-5 text-sm" aria-label="Breadcrumb">
                <a href="{{ url('/informasi/diklat') }}" class="font-medium text-slate-500 hover:text-[#007b83]">
                    Informasi
                </a>
                <span class="text-slate-300">›</span>
                <span class="font-semibold text-[#007b83]">
                    Pendidikan &amp; Pelatihan
                </span>
            </nav>
        </div>
    </div>

    @php
        $data = \App\Modules\Content\Services\DiklatProfileDataService::get();
        $highlights = $data['highlights'] ?? [];
        $functions = $data['functions'] ?? [];
    @endphp

    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 pb-14 pt-2 space-y-8">

        {{-- 1. PROFIL SINGKAT (2 KOLOM MODERN) --}}
        <section class="rounded-2xl bg-white border border-slate-200/90 shadow-xs p-6 sm:p-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-8 space-y-3.5">
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
                        <span class="w-1.5 h-6 rounded-full bg-[#007b83]"></span>
                        <span>{{ $data['intro_title'] ?? 'Profil Singkat Unit Diklat' }}</span>
                    </h3>
                    @if(!empty($data['intro_subtitle']))
                        <p class="text-xs sm:text-sm text-slate-500">{{ $data['intro_subtitle'] }}</p>
                    @endif
                    @if(!empty($data['intro_text']))
                        <p class="text-sm leading-7 text-slate-600 pt-1">{{ $data['intro_text'] }}</p>
                    @endif
                </div>

                @if(count($highlights) > 0)
                    <div class="lg:col-span-4 rounded-2xl bg-slate-50 border border-slate-200/90 p-5 space-y-3">
                        <div class="flex items-center gap-2.5 pb-2.5 border-b border-slate-200/80">
                            <span class="w-8 h-8 rounded-xl bg-[#007b83] text-white flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                            </span>
                            <div>
                                <p class="text-xs font-extrabold text-slate-900 leading-tight">Cakupan Utama</p>
                                <p class="text-[11px] text-slate-500">Unit Diklat RSUD</p>
                            </div>
                        </div>
                        <ul class="space-y-2 text-xs text-slate-700 font-medium">
                            @foreach($highlights as $item)
                                <li class="flex items-center gap-2">
                                    <span class="w-4 h-4 rounded-full bg-teal-50 text-[#007b83] border border-teal-200 flex items-center justify-center text-[10px] font-bold shrink-0">✓</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </section>

        {{-- 2. FUNGSI UTAMA UNIT DIKLAT --}}
        @if(count($functions) > 0)
            <section class="space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2.5">
                            <span class="w-1.5 h-6 rounded-full bg-[#007b83]"></span>
                            <span>Fungsi Utama Unit Diklat</span>
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">
                            Bidang utama dalam pelaksanaan tugas penyelenggaraan pendidikan dan pelatihan.
                        </p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-teal-50 border border-teal-200/70 text-[#007b83] text-[11px] font-bold self-start sm:self-auto">
                        {{ count($functions) }} Bidang Utama
                    </span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    @foreach($functions as $idx => $fn)
                        <article class="rounded-2xl bg-white border border-slate-200/90 shadow-xs hover:border-teal-300 hover:shadow-md transition overflow-hidden flex flex-col">
                            <div class="bg-slate-50/90 px-5 py-4 border-b border-slate-200/80 flex items-center justify-between">
                                <span class="w-8 h-8 rounded-lg bg-[#007b83] text-white text-xs font-extrabold flex items-center justify-center">
                                    {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="w-9 h-9 rounded-xl bg-teal-50 text-[#007b83] border border-teal-100 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                </span>
                            </div>
                            <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                                <div class="space-y-2">
                                    <h4 class="text-sm sm:text-base font-extrabold text-slate-900 leading-snug">
                                        {{ $fn['title'] ?? '' }}
                                    </h4>
                                    <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed">
                                        {{ $fn['description'] ?? '' }}
                                    </p>
                                </div>
                                @if(!empty($fn['tag']))
                                    <div class="pt-3 border-t border-slate-100">
                                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-[#007b83]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#007b83]"></span>
                                            <span>{{ $fn['tag'] }}</span>
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- 3. KOMITMEN KAMI + AKSES PROGRAM --}}
        @if(!empty($data['commitment_title']) || !empty($data['commitment_text']))
            <section class="rounded-2xl p-6 sm:p-7 text-white shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-5"
                     style="background: linear-gradient(90deg, #00575e 0%, #007b83 100%);">
                <div class="flex items-start gap-4 max-w-3xl">
                    <span class="w-11 h-11 rounded-xl bg-white/15 border border-white/20 text-white flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </span>
                    <div>
                        <span class="text-[10.5px] font-extrabold uppercase tracking-widest text-teal-200">Komitmen Kami</span>
                        <h3 class="text-base sm:text-lg font-extrabold text-white mt-0.5 leading-snug">
                            {{ $data['commitment_title'] ?? '' }}
                        </h3>
                        <p class="text-xs sm:text-sm text-teal-50/90 mt-1.5 leading-relaxed">
                            {{ $data['commitment_text'] ?? '' }}
                        </p>
                    </div>
                </div>
                <a href="{{ route('information.education') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-white text-[#007b83] hover:bg-teal-50 text-xs font-extrabold shadow-xs transition shrink-0 self-start lg:self-center">
                    <span>Lihat Program Diklat</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </section>
        @endif

        <x-public.unit-contacts placement="diklat" title="Kontak Layanan Diklat" />

    </div>

</x-layouts.app>
