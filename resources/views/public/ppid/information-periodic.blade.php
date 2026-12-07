<x-layouts.app
    title="Informasi Berkala — RSUD R.A.A. Tjokronegoro"
    meta-description="Informasi Publik Berkala RSUD R.A.A. Tjokronegoro."
>

    {{-- Header --}}
    <x-page-header
        :title="$page->title"
        :description="$page->description"
    />

    {{-- Submenu Informasi Publik --}}
    <x-submenus.ppid-information active="periodic" />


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
    <section class="bg-slate-50 pb-16 pt-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="space-y-6">

                {{-- Info Bar Periode Informasi (Ringkas & Seimbang) --}}
                @php
                    $level1Sections = $sections->where('level', 1);
                    $totalPeriodicDocs = $sections->sum(fn ($s) => $s->placements->filter(fn ($pl) => $pl->document !== null)->count());
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs px-5 py-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 text-[#007b83] border border-teal-200/80 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-extrabold text-slate-900">Periode Informasi Tahun {{ date('Y') }}</span>
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-teal-50 text-[#007b83] border border-teal-200/80 text-[11px] font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#007b83]"></span>
                                    Diperbarui Berkala
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Daftar informasi publik yang wajib disediakan dan diumumkan secara berkala oleh PPID RSUD R.A.A. Tjokronegoro.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <div class="px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200/80 text-center min-w-20">
                            <span class="block text-sm font-black text-slate-900 leading-none">{{ $level1Sections->count() }}</span>
                            <span class="block text-[10px] font-semibold text-slate-500 mt-1">Bagian</span>
                        </div>
                        <div class="px-3.5 py-2 rounded-xl bg-teal-50/70 border border-teal-200/80 text-center min-w-20">
                            <span class="block text-sm font-black text-[#007b83] leading-none">{{ $totalPeriodicDocs }}</span>
                            <span class="block text-[10px] font-semibold text-teal-700 mt-1">Dokumen</span>
                        </div>
                    </div>
                </div>

                    {{-- ========================================================= --}}
                    {{-- SECTION DARI CMS --}}
                    {{-- ========================================================= --}}

                    @forelse($sections->where('level', 1) as $section)

                    {{-- ========================================================= --}}
                    {{-- LEVEL 1 --}}
                    {{-- ========================================================= --}}

                    <div class="pt-1">

                        <div class="mb-2 flex items-center gap-2.5">

                            <span class="h-6 w-1 shrink-0 rounded-full bg-[#007b83]"></span>

                            <h2 class="text-base font-bold uppercase tracking-wide text-[#172033] sm:text-lg">
                                {{ $section->title }}
                            </h2>

                        </div>


                        {{-- DOKUMEN LEVEL 1 --}}
                        @if ($section->placements->count())

                            <div class="divide-y divide-slate-100 rounded-xl border border-slate-200 bg-white shadow-sm">

                                @foreach($section->placements->sortBy('sort_order') as $placement)
                                    @if ($placement->document)
                                        @include('public.ppid.partials.document-row', ['document' => $placement->document])
                                    @endif
                                @endforeach

                            </div>

                        @endif


                        {{-- ========================================================= --}}
                        {{-- LEVEL 2 --}}
                        {{-- ========================================================= --}}

                        @foreach($section->children as $child)

                            <div class="mt-3 pl-3 sm:pl-5">

                                <div class="mb-1.5 flex items-center gap-2">

                                    <span class="text-lg font-bold text-[#007b83]">
                                        ›
                                    </span>

                                    <h3 class="text-sm font-bold uppercase text-[#007b83] sm:text-[15px]">
                                        {{ $child->title }}
                                    </h3>

                                </div>


                                {{-- DOKUMEN LEVEL 2 --}}
                                @if ($child->placements->count())

                                    <div class="ml-3 divide-y divide-slate-100 border-l-2 border-[#007b83] bg-white sm:ml-5">

                                        @foreach($child->placements->sortBy('sort_order') as $placement)
                                            @if ($placement->document)
                                                @include('public.ppid.partials.document-row', ['document' => $placement->document])
                                            @endif
                                        @endforeach

                                    </div>

                                @else

                                    <div class="ml-3 border-l-2 border-[#007b83] py-2 pl-4 text-sm text-slate-500 sm:ml-5">
                                        Belum ada dokumen pada section ini.
                                    </div>

                                @endif

                            </div>

                        @endforeach

                    </div>

                @empty

                    <div class="rounded-2xl border border-slate-200 bg-white px-6 py-10 text-center shadow-sm">

                        <p class="text-sm text-slate-500">
                            Belum ada informasi yang tersedia.
                        </p>

                    </div>

                @endforelse
                
                {{-- ========================================================= --}}
                {{-- CATATAN --}}
                {{-- ========================================================= --}}

                <div class="rounded-2xl border border-[#cfe9e7] bg-[#f7fbfb] px-6 py-5 sm:px-8">

                    <div class="flex items-start gap-3">

                        <div class="mt-0.5 text-[#007b83]">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="1.8"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M13 16h-1v-4h-1m1-4h.01M12 21a9 9 0 100-18 9 9 0 000 18z"
                                />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-sm font-semibold text-slate-800">
                                Informasi Dokumen
                            </h3>

                            <p class="mt-1 text-sm leading-6 text-slate-500">
                                Dokumen yang tercantum pada halaman ini merupakan informasi publik
                                yang disediakan oleh PPID RSUD R.A.A. Tjokronegoro dan diperbarui
                                sesuai dengan periode penyediaannya.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>

    @include('public.ppid.partials.document-preview-modal')

</x-layouts.app>