<x-layouts.app title="Penawaran Terbaru & Brosur Pelayanan — RSUD R.A.A. Tjokronegoro" meta-description="Temukan informasi penawaran terbaru, paket pemeriksaan kesehatan, promo layanan medis, dan brosur resmi RSUD R.A.A. Tjokronegoro Purworejo.">

    {{-- Banner Header --}}
    <x-page-header
        title="Penawaran Terbaru"
        description="Informasi paket pemeriksaan kesehatan, program unggulan, dan brosur resmi pelayanan RSUD R.A.A. Tjokronegoro Purworejo"
    />

    {{-- Breadcrumb Dinamis --}}
    <div class="bg-slate-50 border-b border-slate-200/60">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-2.5 sm:py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ url('/') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Beranda</a>
                <span class="text-slate-300">&rsaquo;</span>
                <span class="font-semibold text-[#007b83]">Penawaran Terbaru</span>
            </nav>
        </div>
    </div>

    {{-- Main Content Section --}}
    <section class="pt-4 sm:pt-5 pb-12 sm:pb-16 bg-slate-50/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            {{-- Tombol Navigasi Kembali (di luar pembungkus) --}}
            <div>
                <a href="{{ url('/') }}" 
                   class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-slate-600 hover:text-[#007b83] transition group select-none">
                    <span class="w-8 h-8 rounded-xl bg-white border border-slate-200/90 flex items-center justify-center text-slate-500 group-hover:border-teal-300 group-hover:bg-teal-50 group-hover:text-[#007b83] shadow-2xs transition">
                        <svg class="w-4 h-4 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                    </span>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>

            {{-- Search & Counter Bar --}}
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900">
                        Katalog Penawaran Terbaru
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Menampilkan {{ $offers->total() }} penawaran dan paket pelayanan aktif.
                    </p>
                </div>
                <form action="{{ route('offers.index') }}" method="GET" class="w-full sm:w-80">
                    <div class="relative">
                        <input type="text" 
                               name="q" 
                               value="{{ $search ?? '' }}" 
                               placeholder="Cari brosur penawaran..." 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl text-xs bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:bg-white transition">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </form>
            </div>

            {{-- Grid of Offers (Bersih, Visual Flyer Poster & Tombol Selengkapnya Persis Slider Beranda) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                @forelse($offers as $item)
                    <div class="bg-white rounded-2xl p-3 border border-slate-200/90 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                        <a href="{{ $item->url ?? route('offers.show', $item->slug) }}" class="block">
                            {{-- Brosur Flyer Image --}}
                            <div class="w-full aspect-square rounded-xl overflow-hidden bg-slate-100 relative">
                                <img src="{{ $item->image_url }}" 
                                     alt="{{ $item->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                                     loading="lazy">
                            </div>

                            {{-- Tombol Selengkapnya Hijau Toska --}}
                            <div class="mt-3">
                                <span class="w-full block text-center py-2.5 px-4 rounded-xl bg-[#007b83] group-hover:bg-[#005b64] text-white font-bold text-xs tracking-wide shadow-xs transition-all duration-200">
                                    {{ $item->cta_text ?: 'Selengkapnya' }}
                                </span>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-3xl p-12 text-center text-slate-400 border border-slate-200/80">
                        <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <h3 class="text-sm font-bold text-slate-700">Belum Ada Brosur Penawaran</h3>
                        <p class="text-xs text-slate-400 mt-1">Silakan periksa kembali nanti untuk penawaran dan paket terbaru.</p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($offers->hasPages())
                <div class="pt-6">
                    {{ $offers->links() }}
                </div>
            @endif

        </div>
    </section>

</x-layouts.app>