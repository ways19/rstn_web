<x-layouts.app :title="($headerTitle ?? 'Edukasi Kesehatan') . ' — RSUD R.A.A. Tjokronegoro'" meta-description="Artikel kesehatan, tips hidup sehat, dan informasi medis terpercaya dari tenaga medis profesional RSUD R.A.A. Tjokronegoro Purworejo.">

    {{-- Banner Gedung Header --}}
    <x-page-header
        :title="$headerTitle ?? 'Edukasi Kesehatan'"
        :description="$headerDesc ?? 'Artikel edukatif, panduan pola hidup sehat, dan informasi medis terpercaya bagi masyarakat.'"
    />

    {{-- Breadcrumb Dinamis --}}
    <div class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200/60 dark:border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-2.5 sm:py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <span class="font-medium text-slate-500">Media</span>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-semibold text-[#007b83] dark:text-teal-400">Edukasi Kesehatan</span>
            </nav>
        </div>
    </div>

    {{-- Main Content --}}
    <section class="pt-4 sm:pt-6 pb-12 sm:pb-16 bg-slate-50 dark:bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Search & Filter Bar --}}
            <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row items-center justify-between gap-4 bg-white dark:bg-slate-800 p-4 sm:p-5 rounded-2xl shadow-xs border border-slate-100 dark:border-slate-700">
                <div class="text-sm font-medium text-slate-600 dark:text-slate-300">
                    Menampilkan <span class="font-bold text-[#007b83] dark:text-teal-400">{{ $articles->total() }}</span> artikel edukasi kesehatan
                </div>
                <form action="{{ route('media.education') }}" method="GET" class="w-full sm:w-80 relative">
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari topik kesehatan..." 
                           class="w-full pl-10 pr-4 py-2.5 text-xs sm:text-sm rounded-xl bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 focus:outline-none focus:ring-2 focus:ring-[#007b83]">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    @if($search)
                        <a href="{{ route('media.education') }}" class="text-xs text-rose-500 absolute right-3 top-1/2 -translate-y-1/2 hover:underline">Reset</a>
                    @endif
                </form>
            </div>

            {{-- Articles Grid --}}
            @if($articles->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                    @foreach($articles as $item)
                        <article class="relative bg-white dark:bg-slate-800 rounded-2xl overflow-hidden shadow-xs hover:shadow-lg transition-all duration-300 border border-slate-100 dark:border-slate-700 flex flex-col group cursor-pointer">
                            <div class="relative h-40 overflow-hidden bg-slate-100 dark:bg-slate-700">
                                <a href="{{ route('education.detail', $item->slug) }}" class="block w-full h-full">
                                    @if($item->image)
                                        <img src="{{ Str::startsWith($item->image, ['http://', 'https://', '/']) ? $item->image : asset($item->image) }}" 
                                             alt="{{ $item->title }}" 
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                             onerror="this.src='https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=800&q=80'">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1505751172876-fa1923c5c528?auto=format&fit=crop&w=800&q=80" 
                                             alt="{{ $item->title }}" 
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @endif
                                </a>
                                <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 text-[10px] font-semibold rounded-full bg-[#007b83] text-white shadow-xs pointer-events-none">
                                    {{ $item->category }}
                                </span>
                            </div>
                            <div class="p-4 flex-grow flex flex-col justify-between">
                                <div>
                                    <span class="text-[11px] text-slate-400 dark:text-slate-500 font-medium">{{ $item->date }}</span>
                                    <h2 class="text-sm font-bold text-slate-900 dark:text-slate-100 mt-1.5 leading-snug line-clamp-2 group-hover:text-[#007b83] dark:group-hover:text-teal-400 transition">
                                        <a href="{{ route('education.detail', $item->slug) }}" class="after:absolute after:inset-0">
                                            {{ $item->title }}
                                        </a>
                                    </h2>
                                    <p class="text-xs text-slate-600 dark:text-slate-300 mt-1.5 line-clamp-2 leading-relaxed">
                                        {{ $item->excerpt }}
                                    </p>
                                </div>
                                <div class="pt-3 mt-3 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between">
                                    <span class="text-[11px] text-slate-400 dark:text-slate-500">PKRS RSUD</span>
                                    <a href="{{ route('education.detail', $item->slug) }}" class="text-xs font-semibold text-[#007b83] dark:text-teal-400 group-hover:underline inline-flex items-center space-x-1">
                                        <span>Baca Edukasi</span>
                                        <span>&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-12">
                    {{ $articles->links() }}
                </div>
            @else
                <div class="text-center py-16 bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700">
                    <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    <h3 class="mt-3 text-base font-bold text-slate-800 dark:text-slate-200">Belum ada artikel edukasi kesehatan</h3>
                    <p class="mt-1 text-sm text-slate-500">Silakan kembali lagi nanti untuk tips dan panduan kesehatan terbaru.</p>
                </div>
            @endif

        </div>
    </section>

</x-layouts.app>
