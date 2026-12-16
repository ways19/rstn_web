<x-layouts.app :title="$offer->title . ' — Penawaran RSUD R.A.A. Tjokronegoro'" :meta-description="$offer->excerpt ?: 'Informasi lengkap brosur dan penawaran ' . $offer->title . ' di RSUD R.A.A. Tjokronegoro Purworejo.'" :og-image="$offer->image ? asset('storage/' . $offer->image) : null">

    {{-- Breadcrumb Dinamis --}}
    <div class="bg-slate-50 border-b border-slate-200/60">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-2.5 sm:py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ url('/') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Beranda</a>
                <span class="text-slate-300">&rsaquo;</span>
                <a href="{{ route('offers.index') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Penawaran Terbaru</a>
                <span class="text-slate-300">&rsaquo;</span>
                <span class="font-semibold text-[#007b83] truncate max-w-[200px] sm:max-w-md">{{ $offer->title }}</span>
            </nav>
        </div>
    </div>

    {{-- Main Container (Brosur Full View) --}}
    <section class="pt-4 sm:pt-6 pb-12 sm:pb-16 bg-slate-50/70" x-data="{ lightboxOpen: false }">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Top Navigation & Action Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-3xl border border-slate-200/90 shadow-xs">
                <div>
                    @if($offer->badge)
                        <span class="inline-block px-3 py-1 rounded-full text-[11px] font-extrabold bg-teal-50 text-[#007b83] border border-teal-200 mb-2">
                            {{ $offer->badge }}
                        </span>
                    @endif
                    <h1 class="text-xl sm:text-2xl lg:text-3xl font-black text-slate-900 leading-tight">
                        {{ $offer->title }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Brosur resmi pelayanan RSUD R.A.A. Tjokronegoro Purworejo
                    </p>
                </div>
                <div class="flex items-center gap-2.5 shrink-0">
                    @if($offer->service)
                        <a href="{{ route('services.detail', $offer->service->slug) }}" 
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] border border-teal-200 font-bold text-xs transition">
                            <span>Detail Layanan Medis</span>
                            <span class="text-[11px]">&rarr;</span>
                        </a>
                    @endif
                    <a href="{{ route('offers.index') }}" 
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-700 font-bold text-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Semua Brosur</span>
                    </a>
                </div>
            </div>

            {{-- Brosur Full Poster Display (Clean, High-Res Card) --}}
            <div class="bg-white rounded-3xl p-4 sm:p-8 border border-slate-200/90 shadow-md space-y-6">
                
                {{-- Brosur Image Container with Zoom Trigger --}}
                <div class="relative overflow-hidden rounded-2xl bg-slate-900/5 border border-slate-200 flex items-center justify-center group cursor-pointer"
                     @click="lightboxOpen = true">
                    <img src="{{ $offer->image_url }}" 
                         alt="{{ $offer->title }}" 
                         class="w-full max-h-[85vh] object-contain mx-auto transition-transform duration-300 group-hover:scale-[1.01]"
                         loading="lazy">
                    
                    {{-- Hover Overlay Hint --}}
                    <div class="absolute inset-0 bg-slate-950/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center pointer-events-none">
                        <span class="px-4 py-2 rounded-xl bg-white/95 text-slate-900 font-bold text-xs shadow-lg flex items-center gap-2 backdrop-blur-xs">
                            <svg class="w-4 h-4 text-[#007b83]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                            <span>Klik untuk Memperbesar Gambar (Zoom)</span>
                        </span>
                    </div>
                </div>

                {{-- Action Buttons Row Below Image --}}
                <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" 
                                @click="lightboxOpen = true"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white font-bold text-xs shadow-xs transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                            <span>Perbesar Gambar</span>
                        </button>

                        <a href="{{ $offer->image_url }}" target="_blank" download 
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Buka Gambar Asli</span>
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if($offer->service)
                            <a href="{{ route('services.detail', $offer->service->slug) }}" 
                               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] border border-teal-200 font-bold text-xs shadow-xs transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Lihat Jadwal Dokter &amp; Fasilitas</span>
                            </a>
                        @endif

                        <a href="https://wa.me/{{ $siteContact['humas_whatsapp_href'] }}?text={{ urlencode('Halo RSUD R.A.A. Tjokronegoro, saya ingin menanyakan informasi mengenai ' . $offer->title) }}" 
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.972.583 1.961.94 2.796.94 3.183 0 5.769-2.587 5.77-5.766.001-3.187-2.575-5.77-5.77-5.77-5.727zm6.732 5.765c-.001 3.712-3.02 6.731-6.732 6.731-.99 0-2.023-.275-2.883-.785l-3.218.844.86-3.136c-.57-.962-.89-2.054-.889-3.204.001-3.712 3.021-6.731 6.733-6.731 3.711 0 6.729 3.019 6.729 6.731zm-3.093 1.831c-.17-.085-.997-.492-1.151-.548-.154-.057-.266-.085-.378.085-.112.17-.433.548-.531.66-.098.113-.196.128-.365.043-.17-.085-.717-.264-1.365-.842-.505-.45-8.46-.006-1.033-.119-.187-.113-.199-.029-.284.056-.085.085-.196.226-.294.34-.098.113-.196.141-.365.056-.17-.085-1.077-.398-2.051-1.267-.758-.676-1.27-1.512-1.419-1.767-.149-.255-.016-.393.069-.477.076-.076.17-.198.255-.297.085-.099.113-.17.17-.283.056-.113.028-.212-.014-.297-.042-.085-.378-.91-.518-1.246-.136-.328-.275-.283-.378-.289-.098-.005-.21-.006-.322-.006-.112 0-.294.042-.448.212-.154.17-.588.575-.588 1.402 0 .827.602 1.626.686 1.739.084.113 1.185 1.809 2.871 2.538.401.173.714.277.958.355.403.128.77.11 1.06.067.324-.048.997-.407 1.137-.801.14-.393.14-.73.098-.801-.042-.07-.154-.113-.324-.198z"/></svg>
                            <span>Konsultasi Layanan via WhatsApp</span>
                        </a>
                    </div>
                </div>

                {{-- Deskripsi & Ketentuan Tambahan --}}
                @if(!empty($offer->description))
                    <div class="pt-6 border-t border-slate-100">
                        <h3 class="text-base font-extrabold text-slate-900 mb-3 flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-[#007b83] rounded-full"></span>
                            <span>Informasi &amp; Syarat Ketentuan Penawaran</span>
                        </h3>
                        <div class="prose prose-sm max-w-none text-slate-600 leading-relaxed space-y-3">
                            {!! \App\Support\HtmlSanitizer::clean($offer->description) !!}
                        </div>
                    </div>
                @endif

            </div>

            {{-- Penawaran & Brosur Lainnya --}}
            @if(isset($relatedOffers) && $relatedOffers->isNotEmpty())
                <div class="pt-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">
                            Brosur Penawaran Lainnya
                        </h2>
                        <a href="{{ route('offers.index') }}" class="text-xs font-bold text-[#007b83] hover:underline">
                            Lihat Semua &rarr;
                        </a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($relatedOffers as $rel)
                            <div class="relative bg-white rounded-2xl p-3 border border-slate-200/90 shadow-xs hover:shadow-lg transition flex flex-col justify-between group cursor-pointer">
                                <div>
                                    <a href="{{ route('offers.show', $rel->slug) }}" class="block overflow-hidden rounded-xl bg-slate-100 aspect-square">
                                        <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    </a>
                                    <h4 class="font-bold text-xs text-slate-900 mt-2.5 group-hover:text-[#007b83] transition line-clamp-2 leading-snug">
                                        <a href="{{ route('offers.show', $rel->slug) }}" class="after:absolute after:inset-0">{{ $rel->title }}</a>
                                    </h4>
                                </div>
                                <div class="pt-2">
                                    <a href="{{ route('offers.show', $rel->slug) }}" class="w-full py-2 px-3 rounded-lg bg-[#007b83] hover:bg-[#005b64] text-white font-bold text-[11px] text-center block transition">
                                        Selengkapnya
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

        {{-- Interactive Lightbox Modal for Full Image Zoom --}}
        <div x-show="lightboxOpen" 
             x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 bg-slate-950/90 backdrop-blur-md flex items-center justify-center p-4 sm:p-6"
             @keydown.escape.window="lightboxOpen = false">
            
            {{-- Close Button --}}
            <button type="button" 
                    @click="lightboxOpen = false" 
                    class="absolute top-4 right-4 sm:top-6 sm:right-6 w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition cursor-pointer z-10"
                    aria-label="Tutup Pratinjau">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            {{-- Zoomed Image --}}
            <div class="relative max-w-5xl max-h-[92vh] flex items-center justify-center" @click.away="lightboxOpen = false">
                <img src="{{ $offer->image_url }}" 
                     alt="{{ $offer->title }}" 
                     class="max-w-full max-h-[90vh] object-contain rounded-2xl shadow-2xl border border-white/10">
            </div>
        </div>

    </section>

</x-layouts.app>