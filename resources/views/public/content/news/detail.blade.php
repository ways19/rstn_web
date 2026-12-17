<x-layouts.app
    :title="$item['title'] . ' — RSUD R.A.A. Tjokronegoro'"
    :meta-description="$item['excerpt']"
    :og-image="$item['image'] ?? null"
    og-type="article"
>

    @php
        $isEdu = stripos($item['category'], 'Artikel') !== false || stripos($item['category'], 'Edukasi') !== false;
        $parentTitle = $isEdu ? 'Edukasi Kesehatan' : 'Berita';
        $parentRoute = $isEdu ? route('media.education') : route('news');
        $articleAuthor = $isEdu ? 'Tim Promosi Kesehatan Rumah Sakit (PKRS)' : 'Humas RSUD R.A.A. Tjokronegoro';
        $publicationAt = $item['published_at'] ?? $item['created_at'];
        $hasPublicationTime = $publicationAt && $publicationAt->format('H:i:s') !== '00:00:00';
        $articleImage = !empty($item['image'])
            ? (preg_match('#^https?://#i', (string) $item['image']) ? $item['image'] : asset(ltrim((string) $item['image'], '/')))
            : asset('logo.png');
    @endphp

    @push('head')
        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => $item['title'],
            'description' => $item['excerpt'] ?: \Illuminate\Support\Str::limit(strip_tags((string) ($item['content'] ?? '')), 160),
            'image' => [$articleImage],
            'author' => [
                '@type' => 'Organization',
                'name' => $articleAuthor,
            ],
            'publisher' => [
                '@type' => 'Hospital',
                'name' => 'RSUD R.A.A. Tjokronegoro Purworejo',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('logo.png'),
                ],
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => url()->current(),
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $parentTitle, 'item' => $parentRoute],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $item['title'], 'item' => url()->current()],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endpush

    {{-- Breadcrumb Dinamis --}}
    <div class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200/60 dark:border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex flex-wrap items-center gap-2 py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Beranda</a>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <a href="{{ $parentRoute }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">{{ $parentTitle }}</a>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-semibold text-[#007b83] dark:text-teal-400 truncate max-w-md">{{ $item['title'] }}</span>
                @if($isEdu)
                    <span class="ml-2 rounded-full border border-teal-200 dark:border-teal-800 bg-teal-50 dark:bg-teal-900/40 px-3 py-0.5 text-xs font-bold uppercase tracking-wider text-[#007b83] dark:text-teal-300">{{ $item['category'] }}</span>
                @endif
            </nav>
        </div>
    </div>

    <!-- Article Content -->
    <section class="pt-6 sm:pt-8 pb-12 sm:pb-16 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
                
                <!-- Article Body -->
                <div class="lg:col-span-8 space-y-8">
                    <div class="space-y-3">
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 dark:text-white leading-tight">
                            {{ $item['title'] }}
                        </h1>
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
                            <span>{{ $publicationAt->translatedFormat('d M Y') }}{{ $hasPublicationTime ? ' • ' . $publicationAt->format('H:i') . ' WIB' : '' }}</span>
                            <span>&bull;</span>
                            <span>Oleh: {{ $isEdu ? 'Tim Promosi Kesehatan Rumah Sakit (PKRS)' : 'Humas RSUD R.A.A. Tjokronegoro' }}</span>
                        </div>
                    </div>

                    <div class="rounded-3xl overflow-hidden shadow-lg border border-slate-100 dark:border-slate-800 bg-slate-100 dark:bg-slate-800">
                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="w-full max-h-[460px] object-cover">
                    </div>

                    <div class="prose max-w-none text-slate-700 dark:text-slate-300 text-sm sm:text-base leading-relaxed space-y-4">
                        <div class="leading-relaxed whitespace-pre-line">
                            {{ $item['content'] }}
                        </div>

                        <p class="pt-2 text-xs sm:text-sm text-slate-500 dark:text-slate-400 italic">
                            RSUD R.A.A. Tjokronegoro senantiasa berkomitmen untuk menghadirkan pelayanan kesehatan prima yang Handal, Modern, dan Berbudaya bagi seluruh lapisan masyarakat.
                        </p>
                    </div>

                    <div class="pt-6 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <a href="{{ $parentRoute }}" class="text-xs sm:text-sm font-bold text-[#007b83] dark:text-teal-400 hover:underline inline-flex items-center gap-1.5">
                            <span>&larr;</span>
                            <span>Kembali ke {{ $parentTitle }}</span>
                        </a>
                        <span class="text-xs text-slate-400">Publikasi Resmi RSTN</span>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-4">
                    <div class="lg:sticky lg:top-24 space-y-6">
                        <div class="bg-slate-50 dark:bg-slate-800/60 p-6 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-xs">
                            <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-4 border-b border-slate-200 dark:border-slate-700 pb-2">
                                {{ $isEdu ? 'Edukasi Terkait' : 'Berita Lainnya' }}
                            </h3>
                            <div class="space-y-4">
                                @foreach($relatedNews as $rel)
                                    @php
                                        $relIsEdu = stripos($rel['category'] ?? '', 'Artikel') !== false || stripos($rel['category'] ?? '', 'Edukasi') !== false;
                                        $relUrl = $relIsEdu ? route('education.detail', $rel['slug']) : route('news.detail', $rel['slug']);
                                    @endphp
                                    <a href="{{ $relUrl }}" class="flex items-center space-x-3 group">
                                        <img src="{{ $rel['image'] }}" alt="{{ $rel['title'] }}" class="w-16 h-16 rounded-xl object-cover shrink-0">
                                        <div>
                                            <span class="text-xs font-bold text-slate-800 dark:text-slate-200 group-hover:text-[#007b83] dark:group-hover:text-teal-400 transition block leading-snug line-clamp-2">{{ $rel['title'] }}</span>
                                            <span class="text-[11px] text-slate-400 mt-1 block">{{ $rel['date'] }}</span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Bagikan Berita / Artikel -->
                        @php
                            $rawShareUrl = url()->current();
                            $rawShareTitle = $item['title'] . ' — RSUD R.A.A. Tjokronegoro';
                            $shareUrl = urlencode($rawShareUrl);
                            $shareTitle = urlencode($rawShareTitle);
                            $mailSubject = rawurlencode($rawShareTitle);
                            $mailBody = rawurlencode("Baca berita resmi RSUD R.A.A. Tjokronegoro:\n\n" . $item['title'] . "\n" . $rawShareUrl);
                        @endphp
                        <div x-data="{
                                copied: false,
                                copyLink() {
                                    const url = @js(url()->current());
                                    if (navigator.clipboard && navigator.clipboard.writeText) {
                                        navigator.clipboard.writeText(url).then(() => {
                                            this.copied = true;
                                            setTimeout(() => this.copied = false, 2000);
                                        });
                                    } else {
                                        const input = document.createElement('input');
                                        input.value = url;
                                        document.body.appendChild(input);
                                        input.select();
                                        document.execCommand('copy');
                                        document.body.removeChild(input);
                                        this.copied = true;
                                        setTimeout(() => this.copied = false, 2000);
                                    }
                                }
                            }"
                            class="bg-slate-50 dark:bg-slate-800/60 p-6 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-xs space-y-4 print:hidden">
                            <div>
                                <h4 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white uppercase tracking-wider">
                                    {{ $isEdu ? 'Bagikan Artikel Ini' : 'Bagikan Berita Ini' }}
                                </h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                    Sebarkan informasi resmi ini kepada keluarga, rekan, atau masyarakat.
                                </p>
                            </div>
                            <div class="grid grid-cols-2 gap-2.5">
                                <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-900/30 dark:hover:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800 text-xs font-bold transition">
                                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.758.469 3.469 1.344 4.969L2 22l5.219-1.375a9.93 9.93 0 004.812 1.25c5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.094c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.312-4.984-4.375-5.141-4.578-.141-.203-1.234-1.641-1.234-3.125s.781-2.219 1.062-2.516c.281-.297.609-.375.813-.375h.594c.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.031.547-.094.203-.141.328-.281.5-.141.172-.297.375-.422.5-.141.141-.297.297-.125.594.172.297.766 1.266 1.641 2.047 1.125 1 2.078 1.312 2.375 1.469.297.141.469.125.641-.078.172-.203.734-.859.938-1.156.203-.297.391-.25.656-.156.266.094 1.688.797 1.984.938.297.156.484.219.563.344.078.125.078.719-.172 1.422z"/>
                                    </svg>
                                    <span>WhatsApp</span>
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl bg-blue-50 hover:bg-blue-100 dark:bg-blue-900/30 dark:hover:bg-blue-900/50 text-blue-700 dark:text-blue-300 border border-blue-200/80 dark:border-blue-800 text-xs font-bold transition">
                                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
                                    </svg>
                                    <span>Facebook</span>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-700/60 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-slate-600 text-xs font-bold transition">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                    </svg>
                                    <span>X / Twitter</span>
                                </a>
                                <button type="button"
                                        @click="copyLink()"
                                        class="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl bg-teal-50 hover:bg-teal-100 dark:bg-teal-900/30 dark:hover:bg-teal-900/50 text-[#007b83] dark:text-teal-300 border border-teal-200/80 dark:border-teal-800 text-xs font-bold transition cursor-pointer">
                                    <svg x-show="!copied" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                    </svg>
                                    <svg x-show="copied" x-cloak class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span x-text="copied ? 'Tersalin!' : 'Salin Link'">Salin Link</span>
                                </button>
                                <button type="button"
                                        @click="window.print()"
                                        class="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 dark:bg-amber-900/30 dark:hover:bg-amber-900/50 text-amber-800 dark:text-amber-300 border border-amber-200/80 dark:border-amber-800 text-xs font-bold transition cursor-pointer">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                    </svg>
                                    <span>{{ $isEdu ? 'Cetak Artikel' : 'Cetak Berita' }}</span>
                                </button>
                                <a href="mailto:?subject={{ $mailSubject }}&body={{ $mailBody }}"
                                   class="inline-flex items-center justify-center gap-2 px-3.5 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 dark:bg-rose-900/30 dark:hover:bg-rose-900/50 text-rose-700 dark:text-rose-300 border border-rose-200/80 dark:border-rose-800 text-xs font-bold transition">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span>Kirim E-mail</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</x-layouts.app>
