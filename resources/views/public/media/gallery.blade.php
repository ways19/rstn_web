<x-layouts.app :title="($headerTitle ?? 'Galeri Foto & Video') . ' — RSUD R.A.A. Tjokronegoro'" meta-description="Galeri dokumentasi visual fasilitas rumah sakit, kegiatan pelayanan, dan video edukasi kesehatan resmi RSUD R.A.A. Tjokronegoro Purworejo.">

    {{-- Banner Gedung Header Resmi RSUD --}}
    <x-page-header
        :title="$headerTitle ?? 'Galeri Foto & Video'"
        :description="$headerDesc ?? 'Dokumentasi foto, video, dan kegiatan RSUD R.A.A. Tjokronegoro Purworejo.'"
    />

    {{-- Breadcrumb Dinamis --}}
    <div class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200/60 dark:border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-2.5 sm:py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <span class="font-medium text-slate-500">Media</span>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-semibold text-[#007b83] dark:text-teal-400">Galeri Foto &amp; Video</span>
            </nav>
        </div>
    </div>

    {{-- MAIN GALLERY SECTION (UNIFIED 3-COLUMN CLEAN VISUAL LAYOUT) --}}
    <section class="pt-4 pb-16 sm:pb-20 bg-white dark:bg-slate-950 min-h-[70vh]"
             x-data="{
                activeFilter: 'semua',
                perPage: 20,
                visibleLimit: 20,
                photos: @js($photos),
                videos: @js($videos),
                lightboxPhoto: null,
                lightboxIndex: 0,
                activeVideoModal: null,

                setFilter(filter) {
                    this.activeFilter = filter;
                    this.visibleLimit = this.perPage;
                },

                loadMore() {
                    this.visibleLimit += this.perPage;
                },

                get allItems() {
                    const photoItems = this.photos.map((p, i) => {
                        const cat = p.category || 'Foto';
                        const isKegiatan = /kegiatan|pkrs|acara|penyuluhan/i.test(cat);
                        return {
                            uid: 'photo-' + (p.id ?? i),
                            type: isKegiatan ? 'kegiatan' : 'foto',
                            badge: cat.toUpperCase(),
                            title: p.title || 'Dokumentasi RSUD',
                            desc: p.desc || (p.location ? p.location + ' • Tahun ' + (p.date || '') : ''),
                            image: p.image,
                            date: p.date || '',
                            raw: p
                        };
                    });

                    const videoItems = this.videos.map((v, i) => ({
                        uid: 'video-' + (v.id ?? i),
                        type: 'video',
                        badge: 'VIDEO',
                        title: v.title || 'Video RSUD',
                        desc: v.desc || '',
                        image: v.thumbnail,
                        youtube_id: v.youtube_id,
                        duration: v.duration || '',
                        raw: v
                    }));

                    return [...photoItems, ...videoItems];
                },

                get filteredItems() {
                    if (this.activeFilter === 'semua') return this.allItems;
                    return this.allItems.filter(item => item.type === this.activeFilter);
                },

                get visibleItems() {
                    return this.filteredItems.slice(0, this.visibleLimit);
                },

                get hasMore() {
                    return this.filteredItems.length > this.visibleLimit;
                },

                get remainingCount() {
                    return Math.max(0, this.filteredItems.length - this.visibleLimit);
                },

                get photoOnlyItems() {
                    return this.filteredItems.filter(item => item.type !== 'video');
                },

                countBy(type) {
                    if (type === 'semua') return this.allItems.length;
                    return this.allItems.filter(item => item.type === type).length;
                },

                openItem(item) {
                    if (item.type === 'video') {
                        this.activeVideoModal = item;
                        document.body.classList.add('overflow-hidden');
                    } else {
                        const idx = this.photoOnlyItems.findIndex(p => p.uid === item.uid);
                        this.lightboxIndex = idx >= 0 ? idx : 0;
                        this.lightboxPhoto = item;
                        document.body.classList.add('overflow-hidden');
                    }
                },

                closeModals() {
                    this.lightboxPhoto = null;
                    this.activeVideoModal = null;
                    document.body.classList.remove('overflow-hidden');
                },

                nextPhoto() {
                    if (!this.photoOnlyItems.length) return;
                    this.lightboxIndex = (this.lightboxIndex + 1) % this.photoOnlyItems.length;
                    this.lightboxPhoto = this.photoOnlyItems[this.lightboxIndex];
                },

                prevPhoto() {
                    if (!this.photoOnlyItems.length) return;
                    this.lightboxIndex = (this.lightboxIndex - 1 + this.photoOnlyItems.length) % this.photoOnlyItems.length;
                    this.lightboxPhoto = this.photoOnlyItems[this.lightboxIndex];
                }
             }"
             @keydown.escape.window="closeModals()"
             @keydown.arrow-right.window="if (lightboxPhoto) nextPhoto()"
             @keydown.arrow-left.window="if (lightboxPhoto) prevPhoto()">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- BAR FILTER PILLS RINGKAS (SEMUA, FOTO, VIDEO, KEGIATAN) --}}
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button"
                        @click="setFilter('semua')"
                        :class="activeFilter === 'semua'
                            ? 'bg-[#007b83] text-white border-[#007b83] shadow-sm font-bold'
                            : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:border-slate-300 hover:bg-slate-50 font-semibold'"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full border text-xs sm:text-[13px] transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>Semua</span>
                    <span :class="activeFilter === 'semua' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
                          class="px-2 py-0.5 rounded-full text-[11px] font-bold leading-none"
                          x-text="countBy('semua')"></span>
                </button>

                <button type="button"
                        @click="setFilter('foto')"
                        :class="activeFilter === 'foto'
                            ? 'bg-[#007b83] text-white border-[#007b83] shadow-sm font-bold'
                            : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:border-slate-300 hover:bg-slate-50 font-semibold'"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full border text-xs sm:text-[13px] transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Foto</span>
                    <span :class="activeFilter === 'foto' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
                          class="px-2 py-0.5 rounded-full text-[11px] font-bold leading-none"
                          x-text="countBy('foto')"></span>
                </button>

                <button type="button"
                        @click="setFilter('video')"
                        :class="activeFilter === 'video'
                            ? 'bg-[#007b83] text-white border-[#007b83] shadow-sm font-bold'
                            : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:border-slate-300 hover:bg-slate-50 font-semibold'"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full border text-xs sm:text-[13px] transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Video</span>
                    <span :class="activeFilter === 'video' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
                          class="px-2 py-0.5 rounded-full text-[11px] font-bold leading-none"
                          x-text="countBy('video')"></span>
                </button>

                <button type="button"
                        @click="setFilter('kegiatan')"
                        :class="activeFilter === 'kegiatan'
                            ? 'bg-[#007b83] text-white border-[#007b83] shadow-sm font-bold'
                            : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:border-slate-300 hover:bg-slate-50 font-semibold'"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full border text-xs sm:text-[13px] transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"/>
                    </svg>
                    <span>Kegiatan</span>
                    <span :class="activeFilter === 'kegiatan' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300'"
                          class="px-2 py-0.5 rounded-full text-[11px] font-bold leading-none"
                          x-text="countBy('kegiatan')"></span>
                </button>
            </div>

            {{-- UNIFIED 3-COLUMN GALLERY GRID --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <template x-for="item in visibleItems" :key="item.uid">
                    <article @click="openItem(item)"
                             class="group relative aspect-[16/10] w-full rounded-2xl overflow-hidden bg-slate-900 shadow-sm hover:shadow-xl transition-all duration-300 cursor-pointer">

                        {{-- Background Image / Video Thumbnail --}}
                        <img :src="item.image"
                             :alt="item.title"
                             loading="lazy"
                             decoding="async"
                             class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out"
                             onerror="this.onerror=null; this.src='{{ asset('images/rsud-building.png') }}';">

                        {{-- Dark Gradient Scrim --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-black/15 group-hover:from-black/90 transition-colors"></div>

                        {{-- Top-Left Category Badge --}}
                        <div class="absolute top-3.5 left-3.5 z-10">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/35 backdrop-blur-xs border border-white/15 text-[10px] font-bold uppercase tracking-wider text-white/95">
                                <template x-if="item.type === 'video'">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </template>
                                <template x-if="item.type !== 'video'">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </template>
                                <span x-text="item.badge"></span>
                            </span>
                        </div>

                        {{-- Center Play Button (Khusus Video) --}}
                        <template x-if="item.type === 'video'">
                            <div class="absolute inset-0 z-10 flex items-center justify-center pointer-events-none">
                                <div class="w-12 h-12 rounded-full bg-white/30 backdrop-blur-sm border border-white/50 text-white flex items-center justify-center shadow-lg group-hover:scale-110 group-hover:bg-[#007b83] group-hover:border-[#007b83] transition-all duration-300">
                                    <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </div>
                            </div>
                        </template>

                        {{-- Bottom Title & Short Caption --}}
                        <div class="absolute inset-x-0 bottom-0 z-10 p-4 sm:p-5">
                            <h3 class="text-sm sm:text-[15px] font-extrabold text-white leading-snug line-clamp-2 drop-shadow-xs"
                                x-text="item.title"></h3>
                            <p x-show="item.desc"
                               class="text-[11.5px] text-white/80 leading-relaxed line-clamp-2 mt-1"
                               x-text="item.desc"></p>
                        </div>

                    </article>
                </template>
            </div>

            {{-- Tombol Tampilkan Lebih Banyak (Per 20 Card) --}}
            <div x-show="hasMore" x-cloak class="pt-4 flex flex-col items-center justify-center gap-2.5 text-center">
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Menampilkan <strong class="text-slate-700 dark:text-slate-200" x-text="visibleItems.length"></strong> dari <strong class="text-slate-700 dark:text-slate-200" x-text="filteredItems.length"></strong> dokumentasi
                </p>
                <button type="button"
                        @click="loadMore()"
                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-white dark:bg-slate-900 border border-[#007b83] text-[#007b83] dark:text-teal-300 hover:bg-[#007b83] hover:text-white font-bold text-xs sm:text-sm shadow-2xs transition cursor-pointer">
                    <span>Tampilkan Lebih Banyak</span>
                    <span class="px-2 py-0.5 rounded-full bg-teal-50 dark:bg-teal-950/60 text-[11px] font-extrabold text-[#007b83] dark:text-teal-300"
                          x-text="'+' + Math.min(perPage, remainingCount)"></span>
                </button>
            </div>

            {{-- State Kosong --}}
            <div x-show="filteredItems.length === 0"
                 x-cloak
                 class="text-center py-16 rounded-2xl border border-dashed border-slate-200 dark:border-slate-800 space-y-2">
                <p class="text-sm font-bold text-slate-700 dark:text-slate-200">Belum ada dokumentasi pada kategori ini.</p>
                <button type="button" @click="setFilter('semua')"
                        class="px-4 py-1.5 rounded-full bg-[#007b83] text-white text-xs font-bold hover:bg-[#005f66] transition cursor-pointer">
                    Lihat Semua Galeri
                </button>
            </div>

        </div>

        {{-- ========================================================= --}}
        {{-- LIGHTBOX MODAL FOTO (TERBUKA SAAT KARTU FOTO DIKLIK)      --}}
        {{-- ========================================================= --}}
        <div x-show="lightboxPhoto !== null"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-xs"
             role="dialog"
             aria-modal="true"
             @click.self="closeModals()">
            <template x-if="lightboxPhoto">
                <div class="relative max-w-4xl w-full bg-white dark:bg-slate-900 rounded-3xl overflow-hidden shadow-2xl border border-slate-200 dark:border-slate-800">
                    <div class="flex items-center justify-between px-5 py-3 bg-slate-50 dark:bg-slate-800 border-b border-slate-200/80 dark:border-slate-700">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#007b83] dark:text-teal-300" x-text="lightboxPhoto.badge"></span>
                        <button type="button" @click="closeModals()"
                                class="w-8 h-8 rounded-full bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 text-slate-700 dark:text-slate-200 flex items-center justify-center text-xs font-bold cursor-pointer">
                            ✕
                        </button>
                    </div>

                    <div class="relative bg-slate-950 flex items-center justify-center min-h-[280px] sm:min-h-[440px]">
                        <img :src="lightboxPhoto.image"
                             :alt="lightboxPhoto.title"
                             class="max-w-full max-h-[68vh] object-contain"
                             onerror="this.onerror=null; this.src='{{ asset('images/rsud-building.png') }}';">

                        <button type="button" x-show="photoOnlyItems.length > 1" @click="prevPhoto()"
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/60 hover:bg-[#007b83] text-white flex items-center justify-center text-base font-bold cursor-pointer transition">
                            &#10094;
                        </button>
                        <button type="button" x-show="photoOnlyItems.length > 1" @click="nextPhoto()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/60 hover:bg-[#007b83] text-white flex items-center justify-center text-base font-bold cursor-pointer transition">
                            &#10095;
                        </button>
                    </div>

                    <div class="px-5 py-4 bg-white dark:bg-slate-900">
                        <h4 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white" x-text="lightboxPhoto.title"></h4>
                        <p x-show="lightboxPhoto.desc" class="text-xs text-slate-500 dark:text-slate-400 mt-1" x-text="lightboxPhoto.desc"></p>
                    </div>
                </div>
            </template>
        </div>

        {{-- ========================================================= --}}
        {{-- VIDEO PLAYER MODAL (TERBUKA SAAT KARTU VIDEO DIKLIK)      --}}
        {{-- ========================================================= --}}
        <div x-show="activeVideoModal !== null"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 overflow-y-auto bg-slate-950/85 backdrop-blur-xs"
             role="dialog"
             aria-modal="true"
             @click.self="closeModals()">
            <template x-if="activeVideoModal">
                <div class="relative max-w-2xl w-full max-h-[90vh] flex flex-col bg-white dark:bg-slate-900 rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl border border-slate-200 dark:border-slate-800 my-auto">
                    <div class="shrink-0 flex items-center justify-between px-4 sm:px-5 py-2.5 bg-slate-50 dark:bg-slate-800 border-b border-slate-200/80 dark:border-slate-700">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#007b83] dark:text-teal-300">Video Dokumentasi</span>
                        <button type="button" @click="closeModals()"
                                class="w-7 h-7 rounded-full bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 text-slate-700 dark:text-slate-200 flex items-center justify-center text-xs font-bold cursor-pointer">
                            ✕
                        </button>
                    </div>

                    <div class="relative aspect-video w-full max-h-[62vh] bg-black shrink-0">
                        <iframe :src="'https://www.youtube.com/embed/' + activeVideoModal.youtube_id + '?autoplay=1&rel=0&modestbranding=1'"
                                :title="activeVideoModal.title"
                                class="absolute inset-0 w-full h-full border-0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen></iframe>
                    </div>

                    <div class="shrink-0 px-4 sm:px-5 py-3 bg-white dark:bg-slate-900 flex flex-col sm:flex-row sm:items-center justify-between gap-2 overflow-y-auto">
                        <div class="min-w-0">
                            <h4 class="text-sm font-extrabold text-slate-900 dark:text-white leading-snug" x-text="activeVideoModal.title"></h4>
                            <p x-show="activeVideoModal.desc" class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 line-clamp-2" x-text="activeVideoModal.desc"></p>
                        </div>
                        <a :href="'https://www.youtube.com/watch?v=' + activeVideoModal.youtube_id"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-200 shrink-0 transition self-start sm:self-center">
                            <span>Buka di YouTube &nearr;</span>
                        </a>
                    </div>
                </div>
            </template>
        </div>

    </section>

</x-layouts.app>
