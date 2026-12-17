<x-layouts.app
    :title="$page->title . ' — RSUD R.A.A. Tjokronegoro'"
    :meta-description="$page->description ?: \Illuminate\Support\Str::limit(strip_tags((string) $page->content), 155)"
>
    <x-page-header
        :title="$page->title"
        :description="$page->description ?: 'Informasi resmi RSUD R.A.A. Tjokronegoro Kabupaten Purworejo.'"
    />

    {{-- Breadcrumb --}}
    <div class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200/60 dark:border-slate-800">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-3">
            <nav class="flex items-center space-x-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                <a href="{{ route('home') }}" class="hover:text-[#007b83] dark:hover:text-teal-400 transition">Beranda</a>
                <span>/</span>
                @if($page->category)
                    <span>{{ $page->category }}</span>
                    <span>/</span>
                @endif
                <span class="text-slate-800 dark:text-slate-200 font-semibold truncate">{{ $page->title }}</span>
            </nav>
        </div>
    </div>

    <section class="py-10 sm:py-14 bg-white dark:bg-slate-950">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-8">
            <article class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-xs p-6 sm:p-10">
                <div class="prose prose-slate dark:prose-invert max-w-none prose-headings:text-slate-900 dark:prose-headings:text-white prose-a:text-[#007b83] dark:prose-a:text-teal-400">
                    {!! \App\Support\HtmlSanitizer::clean($page->content) !!}
                </div>
            </article>

            @if($page->file_attachment)
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-2xl border border-teal-200/80 dark:border-teal-800/60 bg-teal-50/70 dark:bg-teal-950/40 p-5">
                    <div class="flex items-center space-x-3.5">
                        <div class="w-11 h-11 rounded-xl bg-[#007b83] text-white flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900 dark:text-white">Dokumen Lampiran</h2>
                            <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">Unduh atau lihat dokumen resmi terkait halaman ini.</p>
                        </div>
                    </div>
                    <a
                        href="{{ asset('storage/' . ltrim($page->file_attachment, '/')) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow-xs transition shrink-0"
                    >
                        Buka / Unduh Dokumen
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
