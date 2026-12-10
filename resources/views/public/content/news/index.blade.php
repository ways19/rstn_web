<x-layouts.app title="Berita, Artikel & Edukasi Kesehatan — RSUD R.A.A. Tjokronegoro"
    meta-description="Publikasi resmi, berita kegiatan, siaran pers, dan tips kesehatan dari dokter spesialis RSUD R.A.A. Tjokronegoro Purworejo.">
    <!-- Header Banner -->
    <section class="bg-gradient-to-r from-slate-900 to-[#005b64] text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span
                    class="text-xs font-bold text-teal-300 uppercase tracking-widest bg-teal-500/20 px-3 py-1 rounded-full border border-teal-400/30">Publikasi
                    & Edukasi</span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mt-3 leading-tight">Berita & Informasi Terkini
                </h1>
                <p class="text-slate-300 text-sm sm:text-base mt-3 leading-relaxed">
                    Informasi aktual seputar aktivitas pelayanan rumah sakit dan wawasan hidup sehat untuk masyarakat.
                </p>
            </div>
        </div>
    </section>

    {{-- Banner Header --}}
    <x-page-header :title="$headerTitle ?? 'Berita & Publikasi Resmi'" :description="$headerDesc ??
        'Informasi aktual seputar aktivitas pelayanan, pengumuman resmi, dan kegiatan RSUD R.A.A. Tjokronegoro Purworejo'" />

    {{-- Breadcrumb Dinamis --}}
    <div class="bg-slate-50 border-b border-slate-200/60 dark:bg-slate-900 dark:border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-2.5 sm:py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ route('home') }}"
                    class="font-medium text-slate-500 hover:text-[#007b83] transition">Beranda</a>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-semibold text-[#007b83] dark:text-teal-400">Berita</span>
            </nav>
        </div>
    </div>

    {{-- Main Content Section --}}
    <section class="pt-4 sm:pt-6 pb-12 sm:pb-16 bg-slate-50/70 dark:bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Toolbar: Filter & Pencarian Berita --}}
            <div
                class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white dark:bg-slate-800 p-4 sm:p-5 rounded-2xl border border-slate-200/80 dark:border-slate-700 shadow-xs">
                <div class="text-xs sm:text-sm text-slate-600 dark:text-slate-300">
                    Menampilkan <span
                        class="font-bold text-[#007b83] dark:text-teal-400">{{ $newsList->total() }}</span> berita resmi
                    rumah sakit
                </div>
                <form action="{{ route('news') }}" method="GET" class="w-full sm:w-80 relative">
                    <input type="text" name="q" value="{{ $search ?? '' }}"
                        placeholder="Cari berita atau pengumuman..."
                        class="w-full pl-10 pr-12 py-2.5 text-xs rounded-xl bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:bg-white transition">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    @if ($search)
                        <a href="{{ route('news') }}"
                            class="text-xs text-rose-500 absolute right-3 top-1/2 -translate-y-1/2 hover:underline">Reset</a>
                    @endif
                </form>
            </div>

            {{-- News Content Grid --}}
            @if ($newsList->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                    @foreach ($newsList as $item)
                        <article
                            class="bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-xs hover:shadow-lg transition-all duration-300 border border-slate-200/90 dark:border-slate-700 flex flex-col justify-between group">

                            {{-- Foto / Thumbnail Berita --}}
                            <a href="{{ route('news.detail', $item->slug) }}"
                                class="relative h-40 overflow-hidden bg-slate-100 dark:bg-slate-700 block">
                                @if ($item->image)
                                    <img src="{{ Str::startsWith($item->image, ['http://', 'https://', '/']) ? $item->image : asset($item->image) }}"
                                        alt="{{ $item->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        onerror="this.src='https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=800&q=80'">
                                @else
                                    <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=800&q=80"
                                        alt="{{ $item->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @endif
                            </a>

                            {{-- Isi Konten Berita --}}
                            <div class="p-4 flex-grow flex flex-col justify-between space-y-3">
                                <div class="space-y-1.5">
                                    @php($publicationAt = $item->published_at ?? $item->created_at)
                                    <span class="text-[11px] text-slate-400 dark:text-slate-500 font-medium block">
                                        {{ $publicationAt->translatedFormat('d M Y') . ($publicationAt->format('H:i:s') !== '00:00:00' ? ', ' . $publicationAt->format('H:i') . ' WIB' : '') }}
                                    </span>
                                    <h2
                                        class="text-sm font-bold text-slate-900 dark:text-white leading-snug line-clamp-2 group-hover:text-[#007b83] dark:group-hover:text-teal-400 transition">
                                        <a href="{{ route('news.detail', $item->slug) }}">
                                            {{ $item->title }}
                                        </a>
                                    </h2>
                                    <p class="text-xs text-slate-600 dark:text-slate-300 line-clamp-2 leading-relaxed">
                                        {{ $item->excerpt }}
                                    </p>
                                </div>

                                <div
                                    class="pt-3 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between">
                                    <span class="text-[11px] text-slate-400 dark:text-slate-500">Humas RSUD</span>
                                    <a href="{{ route('news.detail', $item->slug) }}"
                                        class="text-xs font-bold text-[#007b83] dark:text-teal-400 group-hover:underline inline-flex items-center gap-1">
                                        <span>Baca Berita</span>
                                        <span class="text-xs">&rarr;</span>
                                    </a>
                                </div>
                            </div>

                        </article>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if ($newsList->hasPages())
                    <div class="pt-6">
                        {{ $newsList->links() }}
                    </div>
                @endif
            @else
                <div
                    class="text-center py-16 bg-white dark:bg-slate-800 rounded-3xl border border-slate-200/90 dark:border-slate-700 space-y-3">
                    <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    <h3 class="text-sm sm:text-base font-bold text-slate-800 dark:text-slate-200">Belum Ada Warta &amp;
                        Berita</h3>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto">Silakan periksa kembali nanti untuk pembaruan
                        informasi dan rilis berita resmi rumah sakit.</p>
                </div>
            @endif

        </div>
    </section>

</x-layouts.app>
