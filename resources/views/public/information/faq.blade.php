@php
    $data = $faqData ?? \App\Modules\Content\Services\FaqDataService::get();
    $pageTitle = $page->title ?: 'FAQ (Tanya Jawab)';
    $pageDesc = $page->description ?: 'Jawaban atas pertanyaan yang paling sering diajukan mengenai layanan, pendaftaran, BPJS, dan fasilitas RSUD R.A.A. Tjokronegoro.';

    $faqItems = array_values($data['items'] ?? []);
    $faqCategories = array_values(array_unique(array_merge(
        ['Semua'],
        array_values($data['categories'] ?? []),
        array_values(array_filter(array_column($faqItems, 'category')))
    )));
    $defaultOpenId = $faqItems[0]['id'] ?? null;

    $searchPlaceholder = $data['search_placeholder'] ?: 'Cari pertanyaan... (misal: BPJS, IGD, jadwal dokter, parkir)';
    $ctaTitle = $data['cta_title'] ?: 'Masih Punya Pertanyaan Lain?';
    $ctaDescription = $data['cta_description'] ?: 'Tim layanan informasi kami siap membantu menjawab pertanyaan Anda.';
    $ctaContactLabel = $data['cta_contact_label'] ?: 'Hubungi Kami';
    $rawContactUrl = trim((string) ($data['cta_contact_url'] ?? '/hubungi'));
    $ctaContactHref = preg_match('#^https?://#i', $rawContactUrl)
        ? $rawContactUrl
        : url($rawContactUrl !== '' ? $rawContactUrl : '/hubungi');
    $ctaWhatsappLabel = $data['cta_whatsapp_label'] ?: '💬 WhatsApp CS';
@endphp

<x-layouts.app :title="$pageTitle . ' — RSUD R.A.A. Tjokronegoro'" :meta-description="$pageDesc">

    @if(count($faqItems))
        @push('head')
            <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => array_values(array_map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq['question'] ?? '',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => strip_tags((string) ($faq['answer'] ?? '')),
                    ],
                ], $faqItems)),
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
            </script>
            <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Informasi', 'item' => route('information')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $pageTitle, 'item' => url()->current()],
                ],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
            </script>
        @endpush
    @endif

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
                <span class="font-semibold text-[#007b83] dark:text-teal-400">FAQ</span>
            </nav>
        </div>
    </div>

    <section class="pt-5 sm:pt-6 pb-12 sm:pb-14 bg-slate-50/60 dark:bg-slate-950"
             x-data="{
                search: '',
                activeCategory: 'Semua',
                openId: {{ Js::from($defaultOpenId) }},
                categories: {{ Js::from($faqCategories) }},
                items: {{ Js::from($faqItems) }},
                get filtered() {
                    const q = this.search.toLowerCase().trim();
                    return this.items.filter(item => {
                        const matchCat = this.activeCategory === 'Semua' || item.category === this.activeCategory;
                        const matchQ = !q || item.q.toLowerCase().includes(q) || item.a.toLowerCase().includes(q) || item.category.toLowerCase().includes(q);
                        return matchCat && matchQ;
                    });
                },
                toggle(id) {
                    this.openId = this.openId === id ? null : id;
                }
             }">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 space-y-7">

            {{-- Kotak Pencarian & Filter Kategori --}}
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/90 dark:border-slate-800 shadow-xs p-5 sm:p-6 space-y-4">
                <div class="relative">
                    <svg class="w-4.5 h-4.5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text"
                           x-model="search"
                           placeholder="{{ $searchPlaceholder }}"
                           class="w-full pl-11 pr-10 py-3 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs sm:text-sm text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:bg-white dark:focus:bg-slate-900 transition">
                    <button type="button"
                            x-show="search"
                            x-cloak
                            @click="search = ''"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-slate-200/80 hover:bg-slate-300 dark:bg-slate-700 text-slate-600 dark:text-slate-200 text-xs flex items-center justify-center cursor-pointer">
                        &times;
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <template x-for="cat in categories" :key="cat">
                        <button type="button"
                                @click="activeCategory = cat"
                                :class="activeCategory === cat
                                    ? 'bg-[#007b83] text-white border-[#007b83] font-bold shadow-2xs'
                                    : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:border-teal-300 hover:text-[#007b83] font-semibold'"
                                class="px-3.5 py-1.5 rounded-full border text-xs transition cursor-pointer"
                                x-text="cat">
                        </button>
                    </template>
                </div>
            </div>

            {{-- Daftar Accordion FAQ --}}
            <div class="space-y-3">
                <template x-for="item in filtered" :key="item.id">
                    <div class="bg-white dark:bg-slate-900 rounded-2xl border transition overflow-hidden"
                         :class="openId === item.id ? 'border-[#007b83]/60 shadow-sm' : 'border-slate-200/90 dark:border-slate-800 hover:border-slate-300 dark:hover:border-slate-700'">
                        <button type="button"
                                @click="toggle(item.id)"
                                class="w-full px-5 py-4 flex items-center justify-between gap-4 text-left cursor-pointer">
                            <div class="space-y-1 min-w-0">
                                <span class="inline-block px-2 py-0.5 rounded-md bg-teal-50 dark:bg-teal-950/70 text-[#007b83] dark:text-teal-300 text-[10px] font-bold uppercase tracking-wider" x-text="item.category"></span>
                                <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white leading-snug" x-text="item.q"></h3>
                            </div>
                            <span class="w-7 h-7 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-300 flex items-center justify-center shrink-0 transition-transform duration-200"
                                  :class="openId === item.id ? 'rotate-180 bg-teal-50 text-[#007b83] dark:bg-teal-950 dark:text-teal-300' : ''">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </span>
                        </button>
                        <div x-show="openId === item.id" x-cloak x-transition class="px-5 pb-5 pt-0.5 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed border-t border-slate-100 dark:border-slate-800/80">
                            <p class="pt-3 whitespace-pre-line" x-text="item.a"></p>
                        </div>
                    </div>
                </template>

                {{-- Empty State Pencarian --}}
                <div x-show="filtered.length === 0" x-cloak class="bg-white dark:bg-slate-900 rounded-3xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center space-y-2.5">
                    <p class="text-sm font-bold text-slate-800 dark:text-white">Pertanyaan tidak ditemukan</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Coba gunakan kata kunci lain atau pilih kategori "Semua".</p>
                    <button type="button"
                            @click="search = ''; activeCategory = 'Semua';"
                            class="mt-1 px-4 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold transition cursor-pointer">
                        Reset Pencarian
                    </button>
                </div>
            </div>

            {{-- CTA Bantuan Lanjutan --}}
            <div class="bg-teal-50/80 dark:bg-teal-950/30 rounded-3xl border border-teal-200/80 dark:border-teal-900/60 p-6 sm:p-7 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white">{{ $ctaTitle }}</h3>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                        {{ $ctaDescription }}
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <a href="{{ $ctaContactHref }}"
                       class="px-4 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white font-bold text-xs shadow-xs transition">
                        {{ $ctaContactLabel }}
                    </a>
                    <a href="https://wa.me/{{ $siteContact['humas_whatsapp_href'] }}" target="_blank" rel="noopener noreferrer"
                       class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition">
                        {{ $ctaWhatsappLabel }}
                    </a>
                    <x-public.unit-contacts placement="pendaftaran" variant="inline" />
                </div>
            </div>

        </div>
    </section>

</x-layouts.app>
