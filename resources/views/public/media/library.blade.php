<x-layouts.app :title="($headerTitle ?? 'Perpustakaan Digital') . ' — RSUD R.A.A. Tjokronegoro'" meta-description="Perpustakaan Digital dan Pusat Unduhan Publik RSUD R.A.A. Tjokronegoro Purworejo: brosur kesehatan PKRS, panduan pasien, buletin rumah sakit, serta referensi jurnal medis.">

    {{-- Banner Gedung Header --}}
    <x-page-header
        :title="$headerTitle ?? 'Perpustakaan Digital'"
        :description="$headerDesc ?? 'Akses dan unduh brosur kesehatan, panduan pasien, buletin rumah sakit, serta referensi medis RSUD R.A.A. Tjokronegoro.'"
    />

    {{-- Breadcrumb Dinamis --}}
    <div class="bg-white dark:bg-slate-900 border-b border-slate-200/70 dark:border-slate-800">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-2.5 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Beranda</a>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-medium text-slate-500">Media</span>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-semibold text-[#007b83] dark:text-teal-400">Perpustakaan Digital</span>
            </nav>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- MAIN E-LIBRARY APPLICATION (ALPINE.JS)                                    --}}
    {{-- ========================================================================= --}}
    <div x-data="{
            activeCategory: @js($initialCategory ?? 'Semua'),
            activeTopic: @js($initialTopic ?? 'Semua'),
            activeYear: @js($initialYear ?? 'Semua'),
            searchQuery: @js($search ?? ''),
            sortBy: 'newest',
            viewMode: 'grid',
            currentPage: 1,
            perPage: 12,
            books: @js($books),
            categories: @js($categories),
            topics: @js($topics ?? ['Semua']),
            years: @js($years ?? ['Semua']),
            selectedBook: null,
            readerBook: null,
            readerLoading: false,
            readerProgressText: 'Menyiapkan buku...',
            readerProgressPercent: 0,
            readerError: '',
            readerPageLabel: '',
            readerCanPrev: false,
            readerCanNext: false,
            readerZoom: 1,
            readerFullscreen: false,
            readerPanning: false,
            readerPanStartX: 0,
            readerPanStartY: 0,
            readerPanScrollLeft: 0,
            readerPanScrollTop: 0,

            get isLeafletReader() {
                return Boolean(this.readerBook && /brosur|leaflet/i.test(String(this.readerBook.category || '')));
            },

            init() {
                this.$watch('activeCategory', () => { this.currentPage = 1; });
                this.$watch('activeTopic', () => { this.currentPage = 1; });
                this.$watch('activeYear', () => { this.currentPage = 1; });
                this.$watch('searchQuery', () => { this.currentPage = 1; });
                this.$watch('sortBy', () => { this.currentPage = 1; });
            },

            get hasActiveFilter() {
                return this.activeCategory !== 'Semua'
                    || this.activeTopic !== 'Semua'
                    || this.activeYear !== 'Semua'
                    || this.searchQuery.trim() !== '';
            },

            resetFilters() {
                this.activeCategory = 'Semua';
                this.activeTopic = 'Semua';
                this.activeYear = 'Semua';
                this.searchQuery = '';
                this.currentPage = 1;
            },

            matchesBaseFilters(b) {
                const q = this.searchQuery.toLowerCase().trim();
                const matchTopic = this.activeTopic === 'Semua' || (b.topic || 'Umum') === this.activeTopic;
                const matchYear = this.activeYear === 'Semua' || String(b.year || '') === String(this.activeYear);
                const matchSearch = !q
                    || (b.title && b.title.toLowerCase().includes(q))
                    || (b.author && b.author.toLowerCase().includes(q))
                    || (b.category && b.category.toLowerCase().includes(q))
                    || (b.topic && b.topic.toLowerCase().includes(q))
                    || (b.description && b.description.toLowerCase().includes(q));
                return matchTopic && matchYear && matchSearch;
            },

            get filteredBooks() {
                let list = this.books.filter(b => {
                    const matchCat = this.activeCategory === 'Semua' || b.category === this.activeCategory;
                    return matchCat && this.matchesBaseFilters(b);
                });

                if (this.sortBy === 'newest') {
                    list = [...list].sort((a, b) => String(b.year || '').localeCompare(String(a.year || '')));
                } else if (this.sortBy === 'az') {
                    list = [...list].sort((a, b) => String(a.title || '').localeCompare(String(b.title || '')));
                }
                return list;
            },

            get totalPages() {
                return Math.max(1, Math.ceil(this.filteredBooks.length / this.perPage));
            },

            get paginatedBooks() {
                const page = Math.min(Math.max(1, this.currentPage), this.totalPages);
                const start = (page - 1) * this.perPage;
                return this.filteredBooks.slice(start, start + this.perPage);
            },

            get paginationItems() {
                const total = this.totalPages;
                const current = Math.min(Math.max(1, this.currentPage), total);
                if (total <= 7) {
                    return Array.from({ length: total }, (_, i) => i + 1);
                }
                const items = [1];
                if (current > 3) items.push('...');
                const start = Math.max(2, current - 1);
                const end = Math.min(total - 1, current + 1);
                for (let i = start; i <= end; i++) {
                    items.push(i);
                }
                if (current < total - 2) items.push('...');
                items.push(total);
                return items;
            },

            goToPage(page) {
                const target = Math.min(Math.max(1, Number(page) || 1), this.totalPages);
                if (target === this.currentPage) return;
                this.currentPage = target;
                this.$nextTick(() => {
                    this.$refs.catalogSection?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            },

            countByCategory(cat) {
                if (cat === 'Semua') return this.books.filter(b => this.matchesBaseFilters(b)).length;
                return this.books.filter(b => b.category === cat && this.matchesBaseFilters(b)).length;
            },

            hasFile(url) {
                return url && url !== '#' && url.trim() !== '';
            },

            fileExtension(url) {
                if (!url) return 'pdf';
                const cleanUrl = String(url).split('?')[0].split('#')[0];
                const match = cleanUrl.match(/\.([a-z0-9]{2,5})$/i);
                return match ? match[1].toLowerCase() : 'pdf';
            },

            fileTypeLabel(url) {
                const ext = this.fileExtension(url);
                if (['jpg', 'jpeg', 'png', 'webp'].includes(ext)) return 'GAMBAR';
                return 'PDF';
            },

            isPdf(url) {
                if (!this.hasFile(url)) return false;
                const ext = this.fileExtension(url);
                return !['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'].includes(ext);
            },

            downloadFilename(book) {
                const cleanTitle = String(book?.title || 'Dokumen-Perpustakaan')
                    .replace(/[^a-zA-Z0-9\s().,&_-]+/g, '')
                    .replace(/\s+/g, ' ')
                    .trim();
                const ext = this.fileExtension(book?.download_url);
                return (cleanTitle || 'Dokumen-Perpustakaan') + '.' + ext;
            },

            openDetail(book) {
                this.selectedBook = book;
                document.body.classList.add('overflow-hidden');
            },

            closeDetail() {
                this.selectedBook = null;
                if (!this.readerBook) {
                    document.body.classList.remove('overflow-hidden');
                }
            },

            async openReader(book) {
                if (!book || !this.isPdf(book.download_url)) {
                    if (book?.download_url) {
                        window.open(book.download_url, '_blank', 'noopener,noreferrer');
                    }
                    return;
                }

                this.selectedBook = null;
                this.readerBook = book;
                this.readerLoading = true;
                this.readerError = '';
                this.readerZoom = 1;
                this.readerPageLabel = '';
                this.readerCanPrev = false;
                this.readerCanNext = false;
                this.readerProgressPercent = 5;
                this.readerProgressText = 'Mengunduh dokumen PDF...';
                document.body.classList.add('overflow-hidden');

                await this.$nextTick();

                try {
                    const hostEl = document.getElementById('rstn-flipbook-host') || this.$refs?.flipbookHost;
                    if (!hostEl) {
                        throw new Error('Wadah flipbook tidak ditemukan di halaman.');
                    }
                    if (typeof window.loadPdfFlipbook !== 'function') {
                        throw new Error('Modul flipbook belum termuat. Silakan muat ulang halaman.');
                    }

                    if (window.__rstnFlipbookReader) {
                        window.__rstnFlipbookReader.destroy();
                        window.__rstnFlipbookReader = null;
                    }

                    const { PdfFlipbookReader } = await window.loadPdfFlipbook();
                    if (!this.readerBook) return;

                    window.__rstnFlipbookReader = new PdfFlipbookReader(hostEl, {
                        onProgress: ({ stage, current, total }) => {
                            if (stage === 'downloading') {
                                this.readerProgressText = 'Mengunduh dokumen PDF...';
                                this.readerProgressPercent = 12;
                            } else if (stage === 'rendering' && total > 0) {
                                this.readerProgressText = `Menyiapkan halaman ${current} dari ${total}...`;
                                this.readerProgressPercent = Math.min(98, Math.round(15 + (current / total) * 83));
                            }
                        },
                        onReady: ({ pageLabel }) => {
                            this.readerPageLabel = pageLabel;
                            this.readerProgressPercent = 100;
                            this.readerLoading = false;
                        },
                        onPageChange: ({ canPrev, canNext, pageLabel }) => {
                            this.readerCanPrev = canPrev;
                            this.readerCanNext = canNext;
                            this.readerPageLabel = pageLabel;
                        },
                        onError: (err) => {
                            this.readerLoading = false;
                            const detail = err?.message ? ` (${err.message})` : '';
                            this.readerError = 'Dokumen PDF tidak dapat dimuat dalam mode buku.' + detail + ' Anda tetap dapat membukanya di tab baru.';
                        },
                    });

                    await window.__rstnFlipbookReader.load(book.reader_url || book.download_url);
                } catch (err) {
                    console.error(err);
                    this.readerLoading = false;
                    const detail = err?.message ? ` (${err.message})` : '';
                    this.readerError = 'Gagal memuat mode baca buku.' + detail + ' Silakan buka dokumen PDF di tab baru.';
                }
            },

            closeReader() {
                if (document.fullscreenElement) {
                    document.exitFullscreen?.().catch(() => {});
                }
                this.readerFullscreen = false;
                if (window.__rstnFlipbookReader) {
                    window.__rstnFlipbookReader.destroy();
                    window.__rstnFlipbookReader = null;
                }
                this.readerBook = null;
                this.readerLoading = false;
                this.readerError = '';
                this.readerZoom = 1;
                if (!this.selectedBook) {
                    document.body.classList.remove('overflow-hidden');
                }
            },

            prevPage() {
                if (window.__rstnFlipbookReader && !this.readerLoading) {
                    window.__rstnFlipbookReader.flipPrev();
                }
            },

            nextPage() {
                if (window.__rstnFlipbookReader && !this.readerLoading) {
                    window.__rstnFlipbookReader.flipNext();
                }
            },

            zoomIn() {
                this.readerZoom = Math.min(2.4, Math.round((this.readerZoom + 0.2) * 10) / 10);
            },

            zoomOut() {
                this.readerZoom = Math.max(0.8, Math.round((this.readerZoom - 0.2) * 10) / 10);
            },

            resetZoom() {
                this.readerZoom = 1;
            },

            handleReaderWheel(e) {
                if (!this.isLeafletReader || this.readerLoading || this.readerError) return;
                e.preventDefault();
                const step = e.deltaY < 0 ? 0.15 : -0.15;
                const next = Math.min(2.4, Math.max(0.8, Math.round((this.readerZoom + step) * 100) / 100));
                this.readerZoom = next;
            },

            startReaderPan(e) {
                if (!this.isLeafletReader || this.readerZoom <= 1 || this.readerLoading || this.readerError) return;
                if (e.button !== 0) return;
                e.preventDefault();
                const stage = e.currentTarget;
                this.readerPanning = true;
                this.readerPanStartX = e.clientX;
                this.readerPanStartY = e.clientY;
                this.readerPanScrollLeft = stage.scrollLeft;
                this.readerPanScrollTop = stage.scrollTop;
            },

            moveReaderPan(e) {
                if (!this.readerPanning) return;
                e.preventDefault();
                const stage = e.currentTarget;
                stage.scrollLeft = this.readerPanScrollLeft - (e.clientX - this.readerPanStartX);
                stage.scrollTop = this.readerPanScrollTop - (e.clientY - this.readerPanStartY);
            },

            stopReaderPan() {
                this.readerPanning = false;
            },

            toggleFullscreen() {
                const modalEl = document.getElementById('rstn-flipbook-modal') || this.$refs?.flipbookModal;
                if (!modalEl) return;
                if (!document.fullscreenElement) {
                    modalEl.requestFullscreen?.().catch(() => {});
                } else {
                    document.exitFullscreen?.().catch(() => {});
                }
            },

            handleFullscreenChange() {
                const modalEl = document.getElementById('rstn-flipbook-modal') || this.$refs?.flipbookModal;
                this.readerFullscreen = Boolean(document.fullscreenElement && modalEl && document.fullscreenElement === modalEl);
                this.readerZoom = 1;
                if (this.readerBook && !this.readerLoading && !this.readerError) {
                    requestAnimationFrame(() => {
                        requestAnimationFrame(() => {
                            window.__rstnFlipbookReader?.resize(this.readerFullscreen);
                        });
                    });
                }
            },

            handleReaderKeydown(e) {
                if (e.key === 'Escape') {
                    if (document.fullscreenElement) {
                        return;
                    }
                    if (this.readerBook) {
                        this.closeReader();
                    } else if (this.selectedBook) {
                        this.closeDetail();
                    }
                } else if (this.readerBook && !this.readerLoading && !this.readerError) {
                    if (e.key === 'ArrowRight') {
                        e.preventDefault();
                        this.nextPage();
                    } else if (e.key === 'ArrowLeft') {
                        e.preventDefault();
                        this.prevPage();
                    }
                }
            },

            theme(cat) {
                switch (cat) {
                    case 'E-Book & Referensi':
                    case 'E-Book':
                    case 'Buku Medis':
                    case 'Jurnal Medis':
                        return {
                            cover: 'from-[#007b83] to-[#005158]',
                            badge: 'bg-teal-50 text-[#007b83] border-teal-200 dark:bg-teal-950/70 dark:text-teal-300 dark:border-teal-800',
                            accent: 'bg-[#007b83]',
                            label: 'E-BOOK'
                        };
                    case 'Brosur & Leaflet':
                    case 'Brosur':
                    case 'Brosur PKRS':
                    case 'Leaflet':
                        return {
                            cover: 'from-emerald-600 to-teal-700',
                            badge: 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/70 dark:text-emerald-300 dark:border-emerald-800',
                            accent: 'bg-emerald-500',
                            label: 'BROSUR'
                        };
                    case 'Pedoman & Panduan':
                    case 'Panduan Pasien':
                    case 'Jurnal & Pedoman':
                    case 'Pedoman Klinis':
                    case 'SOP Medis':
                        return {
                            cover: 'from-indigo-600 to-slate-800',
                            badge: 'bg-indigo-50 text-indigo-700 border-indigo-200 dark:bg-indigo-950/70 dark:text-indigo-300 dark:border-indigo-800',
                            accent: 'bg-indigo-500',
                            label: 'PEDOMAN'
                        };
                    case 'Buletin':
                    case 'Buletin RS':
                        return {
                            cover: 'from-amber-500 to-orange-600',
                            badge: 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/70 dark:text-amber-300 dark:border-amber-800',
                            accent: 'bg-amber-500',
                            label: 'BULETIN'
                        };
                    default:
                        return {
                            cover: 'from-[#007b83] to-[#005158]',
                            badge: 'bg-teal-50 text-[#007b83] border-teal-200 dark:bg-teal-950/70 dark:text-teal-300 dark:border-teal-800',
                            accent: 'bg-[#007b83]',
                            label: 'E-DOC'
                        };
                }
            }
         }"
         @keydown.window="handleReaderKeydown($event)"
         @fullscreenchange.document="handleFullscreenChange()">

        {{-- ===================================================================== --}}
        {{-- BAGIAN 1: KATALOG KOLEKSI DIGITAL & PUSAT UNDUHAN                     --}}
        {{-- ===================================================================== --}}
        <section x-ref="catalogSection" class="py-8 sm:py-10 bg-slate-50/90 dark:bg-slate-950 scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

                {{-- TOOLBAR SARING DOKUMEN: PENCARIAN + BIDANG/TOPIK + TAHUN + RESET + JENIS DOKUMEN --}}
                <div class="bg-white dark:bg-slate-900 p-4 sm:p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-2xs space-y-4">
                    {{-- Baris 1: Pencarian + Saring Bidang + Saring Tahun + Urutkan + Reset --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 items-center">
                        {{-- Pencarian --}}
                        <div class="relative sm:col-span-2 lg:col-span-5">
                            <span class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </span>
                            <input type="text"
                                   x-model="searchQuery"
                                   placeholder="Cari judul dokumen, bidang (mis. Gizi), atau penulis..."
                                   class="w-full h-10 pl-10 pr-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-800/80 focus:bg-white dark:focus:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 text-xs sm:text-sm font-medium focus:outline-none focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/15 transition">
                            <button type="button"
                                    x-show="searchQuery"
                                    x-cloak
                                    @click="searchQuery = ''"
                                    class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-700 cursor-pointer"
                                    title="Hapus pencarian">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        {{-- Filter Bidang / Topik --}}
                        <div class="lg:col-span-3">
                            <select x-model="activeTopic"
                                    aria-label="Saring berdasarkan bidang atau topik"
                                    class="w-full h-10 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-800/80 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/15 cursor-pointer transition">
                                <template x-for="topic in topics" :key="topic">
                                    <option :value="topic" x-text="topic === 'Semua' ? 'Semua Bidang / Topik' : topic"></option>
                                </template>
                            </select>
                        </div>

                        {{-- Filter Tahun --}}
                        <div class="lg:col-span-2">
                            <select x-model="activeYear"
                                    aria-label="Saring berdasarkan tahun"
                                    class="w-full h-10 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-800/80 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/15 cursor-pointer transition">
                                <template x-for="yr in years" :key="yr">
                                    <option :value="yr" x-text="yr === 'Semua' ? 'Semua Tahun' : 'Tahun ' + yr"></option>
                                </template>
                            </select>
                        </div>

                        {{-- Urutkan + Tombol Reset --}}
                        <div class="sm:col-span-2 lg:col-span-2 flex items-center gap-2">
                            <select x-model="sortBy"
                                    aria-label="Urutkan dokumen"
                                    class="flex-1 h-10 px-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-800/80 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:border-[#007b83] cursor-pointer transition">
                                <option value="newest">Terbaru</option>
                                <option value="az">Judul A–Z</option>
                            </select>

                            <button type="button"
                                    @click="resetFilters()"
                                    x-show="hasActiveFilter"
                                    x-cloak
                                    class="h-10 px-3 rounded-xl border border-rose-200 dark:border-rose-800/70 bg-rose-50/80 hover:bg-rose-100 dark:bg-rose-950/40 dark:hover:bg-rose-900/50 text-xs font-bold text-rose-600 dark:text-rose-300 transition cursor-pointer shrink-0"
                                    title="Atur ulang semua filter">
                                Reset
                            </button>
                        </div>
                    </div>

                    {{-- Baris 2: Tab Jenis Dokumen + Jumlah Hasil + Mode Tampilan --}}
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pt-3.5 border-t border-slate-100 dark:border-slate-800">
                        {{-- Category Pills --}}
                        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 lg:pb-0">
                            <template x-for="cat in categories" :key="cat">
                                <button type="button"
                                        @click="activeCategory = cat"
                                        :class="activeCategory === cat
                                            ? 'bg-[#007b83] text-white font-bold shadow-xs'
                                            : 'bg-slate-100/90 hover:bg-slate-200/80 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 font-semibold'"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs whitespace-nowrap transition cursor-pointer shrink-0">
                                    <span x-text="cat"></span>
                                    <span :class="activeCategory === cat ? 'bg-white/25 text-white' : 'bg-white dark:bg-slate-900 text-slate-500 dark:text-slate-400'"
                                          class="px-1.5 py-0.2 rounded-full text-[10px] font-bold"
                                          x-text="countByCategory(cat)"></span>
                                </button>
                            </template>
                        </div>

                        {{-- Right Controls: Count & View Mode --}}
                        <div class="flex items-center justify-between lg:justify-end gap-3 shrink-0 pt-2 lg:pt-0 border-t lg:border-t-0 border-slate-100 dark:border-slate-800">
                            <span class="text-xs text-slate-500 dark:text-slate-400">
                                Menampilkan <strong class="text-slate-800 dark:text-white" x-text="filteredBooks.length"></strong> dari <span x-text="books.length"></span> dokumen
                            </span>

                            <div class="inline-flex p-0.5 rounded-lg bg-slate-100 dark:bg-slate-800 border border-slate-200/70 dark:border-slate-700">
                                <button type="button" @click="viewMode = 'grid'"
                                        :class="viewMode === 'grid' ? 'bg-white dark:bg-slate-700 text-[#007b83] dark:text-teal-300 shadow-2xs' : 'text-slate-400 hover:text-slate-600'"
                                        class="p-1.5 rounded-md transition cursor-pointer" title="Tampilan Grid">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                </button>
                                <button type="button" @click="viewMode = 'list'"
                                        :class="viewMode === 'list' ? 'bg-white dark:bg-slate-700 text-[#007b83] dark:text-teal-300 shadow-2xs' : 'text-slate-400 hover:text-slate-600'"
                                        class="p-1.5 rounded-md transition cursor-pointer" title="Tampilan Daftar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- GRID VIEW: KARTU COVER BUKU PORTRAIT 3:4 (CLEAN E-LIBRARY STYLE) --}}
                <div x-show="viewMode === 'grid'" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-6">
                    <template x-for="book in paginatedBooks" :key="book.id">
                        <article @click="openDetail(book)"
                                 :title="book.title"
                                 class="group flex flex-col cursor-pointer">

                            {{-- Sampul / Cover Portrait 3:4 --}}
                            <div class="relative aspect-[3/4] w-full rounded-2xl overflow-hidden shadow-sm group-hover:shadow-xl group-hover:-translate-y-1 transition-all duration-300 border border-slate-200/80 dark:border-slate-800 bg-slate-100 dark:bg-slate-900">

                                {{-- Badge Jenis Dokumen di pojok kanan atas --}}
                                <span class="absolute top-3 right-3 z-20 max-w-[58%] truncate px-2 py-0.5 rounded-md bg-slate-900/55 backdrop-blur-xs text-white text-[9.5px] font-bold tracking-wide border border-white/15"
                                      x-text="book.category">
                                </span>

                                {{-- Jika ada gambar sampul yang diunggah --}}
                                <template x-if="book.cover">
                                    <img :src="book.cover"
                                         :alt="book.title"
                                         loading="lazy"
                                         decoding="async"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out"
                                         onerror="this.onerror=null; this.style.display='none';">
                                </template>

                                {{-- Jika belum ada sampul -> Cover Buku Digital Otomatis yang Elegan --}}
                                <template x-if="!book.cover">
                                    <div :class="theme(book.category).cover"
                                         class="relative w-full h-full bg-gradient-to-br p-4 sm:p-5 flex flex-col justify-between text-white overflow-hidden">
                                        {{-- Efek punggung buku di sisi kiri --}}
                                        <div class="absolute inset-y-0 left-0 w-2.5 bg-black/20"></div>
                                        <div class="absolute inset-y-0 left-2.5 w-px bg-white/20"></div>
                                        {{-- Aksen geometris halus --}}
                                        <div class="pointer-events-none absolute -right-8 -top-8 w-32 h-32 rounded-full bg-white/10"></div>
                                        <div class="pointer-events-none absolute -right-6 -bottom-10 w-36 h-36 rounded-2xl rotate-12 bg-black/15 border border-white/10"></div>

                                        {{-- Header Cover --}}
                                        <div class="relative z-10 flex items-center pl-2 pr-24">
                                            <span class="text-[9px] font-black uppercase tracking-widest text-white/85 truncate">RSUD Tjokronegoro</span>
                                        </div>

                                        {{-- Judul & Penulis di Tengah Cover --}}
                                        <div class="relative z-10 pl-2 my-auto space-y-2.5 py-2">
                                            <div class="w-8 h-1 rounded-full bg-white/60"></div>
                                            <h4 class="text-sm sm:text-base font-black leading-snug line-clamp-4 drop-shadow-xs" x-text="book.title"></h4>
                                            <p class="text-[10.5px] text-white/80 font-medium line-clamp-2" x-text="book.author"></p>
                                        </div>

                                        {{-- Footer Cover --}}
                                        <div class="relative z-10 flex items-center justify-between gap-2 pl-2 pt-2 border-t border-white/15 text-[10px] font-semibold text-white/85">
                                            <span class="truncate" x-text="book.topic || 'E-Library'"></span>
                                            <span class="font-mono font-bold shrink-0" x-text="book.year"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            {{-- Tombol Aksi di Bawah Cover --}}
                            <div class="pt-2.5">
                                <div>
                                    <template x-if="hasFile(book.download_url)">
                                        <div class="grid grid-cols-2 gap-1.5">
                                            <template x-if="isPdf(book.download_url)">
                                                <button type="button"
                                                        @click.stop="openReader(book)"
                                                        class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold text-[#007b83] bg-teal-50 hover:bg-teal-100 dark:bg-teal-950/60 dark:text-teal-300 border border-teal-200/70 dark:border-teal-800 transition cursor-pointer">
                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                                    <span>Baca</span>
                                                </button>
                                            </template>
                                            <template x-if="!isPdf(book.download_url)">
                                                <a :href="book.download_url"
                                                   target="_blank"
                                                   rel="noopener noreferrer"
                                                   @click.stop
                                                   class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold text-[#007b83] bg-teal-50 hover:bg-teal-100 dark:bg-teal-950/60 dark:text-teal-300 border border-teal-200/70 dark:border-teal-800 transition">
                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    <span>Baca</span>
                                                </a>
                                            </template>
                                            <a :href="book.download_url"
                                               :download="downloadFilename(book)"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               @click.stop
                                               class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold text-white bg-[#007b83] hover:bg-[#005f66] shadow-2xs transition">
                                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                <span>Unduh</span>
                                            </a>
                                        </div>
                                    </template>

                                    <template x-if="!hasFile(book.download_url)">
                                        <button type="button"
                                                @click.stop="openDetail(book)"
                                                class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg text-[11px] font-bold text-[#007b83] bg-teal-50/90 hover:bg-teal-100 dark:bg-teal-950/60 dark:text-teal-300 border border-teal-200/70 dark:border-teal-800 transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253"/></svg>
                                            <span>Info Akses</span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                        </article>
                    </template>
                </div>

                {{-- LIST VIEW: TAMPILAN DAFTAR RINGKAS & CEPAT PINDAI --}}
                <div x-show="viewMode === 'list'" x-cloak class="space-y-3">
                    <template x-for="book in paginatedBooks" :key="'list-' + book.id">
                        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/90 dark:border-slate-800 p-4 shadow-2xs hover:shadow-md hover:border-teal-300 dark:hover:border-teal-700 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-start gap-3.5 min-w-0 flex-1">
                                <div :class="theme(book.category).cover"
                                     class="w-11 h-14 rounded-xl bg-gradient-to-br text-white flex flex-col items-center justify-center shrink-0 shadow-xs">
                                    <span class="text-[8px] font-black uppercase" x-text="theme(book.category).label"></span>
                                    <span class="text-[10px] font-mono font-bold mt-0.5" x-text="book.year"></span>
                                </div>
                                <div class="min-w-0 flex-1 space-y-1">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span :class="theme(book.category).badge"
                                              class="px-2 py-0.5 rounded-md text-[10px] font-bold border"
                                              x-text="book.category"></span>
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300 border border-slate-200/70 dark:border-slate-700"
                                              x-text="book.topic || 'Umum'"></span>
                                    </div>
                                    <h3 @click="openDetail(book)"
                                        class="text-sm font-extrabold text-slate-900 dark:text-white hover:text-[#007b83] transition cursor-pointer"
                                        x-text="book.title"></h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400" x-text="book.author + (book.description ? ' — ' + book.description : '')"></p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" @click="openDetail(book)"
                                        class="px-3 py-2 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 transition cursor-pointer">
                                    Detail
                                </button>
                                <template x-if="hasFile(book.download_url)">
                                    <a :href="book.download_url" :download="downloadFilename(book)" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-[#007b83] hover:bg-[#005f66] transition">
                                        <span>Unduh</span>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- PAGINASI HALAMAN (OTOMATIS MUNCUL JIKA > 12 DOKUMEN) --}}
                <div x-show="filteredBooks.length > 0 && totalPages > 1"
                     x-cloak
                     class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-slate-200/80 dark:border-slate-800">
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Halaman <strong class="text-slate-800 dark:text-white" x-text="currentPage"></strong> dari <strong class="text-slate-800 dark:text-white" x-text="totalPages"></strong>
                        <span class="text-slate-400 dark:text-slate-500" x-text="'(' + filteredBooks.length + ' dokumen)'"></span>
                    </p>

                    <nav class="inline-flex items-center gap-1.5" aria-label="Navigasi halaman katalog">
                        <button type="button"
                                @click="goToPage(currentPage - 1)"
                                :disabled="currentPage <= 1"
                                :class="currentPage <= 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer'"
                                class="inline-flex items-center justify-center h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-700 dark:text-slate-200 transition"
                                title="Halaman sebelumnya">
                            &larr; <span class="hidden sm:inline ml-1">Sebelumnya</span>
                        </button>

                        <template x-for="(item, idx) in paginationItems" :key="'pg-' + idx + '-' + item">
                            <span class="inline-flex">
                                <template x-if="item === '...'">
                                    <span class="inline-flex items-center justify-center w-9 h-9 text-xs font-bold text-slate-400">...</span>
                                </template>
                                <template x-if="item !== '...'">
                                    <button type="button"
                                            @click="goToPage(item)"
                                            :class="currentPage === item
                                                ? 'bg-[#007b83] text-white border-[#007b83] shadow-xs'
                                                : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800'"
                                            class="inline-flex items-center justify-center min-w-9 h-9 px-2.5 rounded-xl border text-xs font-bold transition cursor-pointer"
                                            x-text="item">
                                    </button>
                                </template>
                            </span>
                        </template>

                        <button type="button"
                                @click="goToPage(currentPage + 1)"
                                :disabled="currentPage >= totalPages"
                                :class="currentPage >= totalPages ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer'"
                                class="inline-flex items-center justify-center h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-bold text-slate-700 dark:text-slate-200 transition"
                                title="Halaman berikutnya">
                            <span class="hidden sm:inline mr-1">Berikutnya</span> &rarr;
                        </button>
                    </nav>
                </div>

                {{-- STATE KOSONG --}}
                <div x-show="filteredBooks.length === 0"
                     x-cloak
                     class="text-center py-14 bg-white dark:bg-slate-900 rounded-3xl border border-dashed border-slate-200 dark:border-slate-800 space-y-2.5">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800 dark:text-white">Dokumen tidak ditemukan</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Coba kata kunci lain atau tampilkan semua kategori koleksi.</p>
                    <button type="button"
                            @click="resetFilters()"
                            class="px-4 py-2 rounded-xl bg-[#007b83] text-white text-xs font-bold hover:bg-[#005f66] transition cursor-pointer">
                        Tampilkan Semua Koleksi
                    </button>
                </div>

            </div>
        </section>

        {{-- ===================================================================== --}}
        {{-- BAGIAN 2: PORTAL AKSES JURNAL & REFERENSI EKSTERNAL (WHITE BAND)      --}}
        {{-- ===================================================================== --}}
        <section class="py-10 sm:py-12 bg-white dark:bg-slate-900 border-y border-slate-200/70 dark:border-slate-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                <div class="text-center max-w-2xl mx-auto space-y-1">
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white">
                        Portal Jurnal &amp; Perpustakaan Eksternal
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                        Akses cepat ke jurnal dan referensi kesehatan nasional maupun internasional.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="https://e-resources.perpusnas.go.id/" target="_blank" rel="noopener noreferrer"
                       class="group relative overflow-hidden rounded-2xl p-5 bg-slate-50/70 hover:bg-white dark:bg-slate-800/60 dark:hover:bg-slate-800 border border-slate-200/80 dark:border-slate-700 hover:border-teal-400 hover:shadow-md transition-all flex flex-col justify-between gap-4">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#007b83] to-teal-700 text-white flex items-center justify-center font-black text-xs shadow-xs">PN</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-teal-50 text-[#007b83] dark:bg-teal-950 dark:text-teal-300">Nasional</span>
                            </div>
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white group-hover:text-[#007b83] transition">e-Resources Perpusnas RI</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Database jurnal internasional, e-book, dan literatur ilmiah gratis dari Perpustakaan Nasional.</p>
                        </div>
                        <div class="inline-flex items-center gap-1 text-xs font-bold text-[#007b83] dark:text-teal-400">
                            <span>Buka Portal</span>
                            <span class="group-hover:translate-x-0.5 transition-transform">&nearr;</span>
                        </div>
                    </a>

                    <a href="https://garuda.kemdikbud.go.id/" target="_blank" rel="noopener noreferrer"
                       class="group relative overflow-hidden rounded-2xl p-5 bg-slate-50/70 hover:bg-white dark:bg-slate-800/60 dark:hover:bg-slate-800 border border-slate-200/80 dark:border-slate-700 hover:border-sky-400 hover:shadow-md transition-all flex flex-col justify-between gap-4">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-sky-600 to-blue-700 text-white flex items-center justify-center font-black text-xs shadow-xs">GR</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-sky-700 dark:bg-sky-950 dark:text-sky-300">Akreditasi</span>
                            </div>
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white group-hover:text-sky-700 dark:group-hover:text-sky-400 transition">Garuda Kemdikbud</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Garba Rujukan Digital yang menghimpun jurnal ilmiah terakreditasi perguruan tinggi Indonesia.</p>
                        </div>
                        <div class="inline-flex items-center gap-1 text-xs font-bold text-sky-700 dark:text-sky-400">
                            <span>Buka Portal</span>
                            <span class="group-hover:translate-x-0.5 transition-transform">&nearr;</span>
                        </div>
                    </a>

                    <a href="https://perpustakaan.kemkes.go.id/" target="_blank" rel="noopener noreferrer"
                       class="group relative overflow-hidden rounded-2xl p-5 bg-slate-50/70 hover:bg-white dark:bg-slate-800/60 dark:hover:bg-slate-800 border border-slate-200/80 dark:border-slate-700 hover:border-emerald-400 hover:shadow-md transition-all flex flex-col justify-between gap-4">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-600 to-green-700 text-white flex items-center justify-center font-black text-xs shadow-xs">KK</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">Kemenkes</span>
                            </div>
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white group-hover:text-emerald-700 dark:group-hover:text-emerald-400 transition">Perpustakaan Kemenkes RI</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Repositori pedoman klinis, regulasi kesehatan, dan publikasi resmi Kementerian Kesehatan.</p>
                        </div>
                        <div class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 dark:text-emerald-400">
                            <span>Buka Portal</span>
                            <span class="group-hover:translate-x-0.5 transition-transform">&nearr;</span>
                        </div>
                    </a>

                    <a href="https://pubmed.ncbi.nlm.nih.gov/" target="_blank" rel="noopener noreferrer"
                       class="group relative overflow-hidden rounded-2xl p-5 bg-slate-50/70 hover:bg-white dark:bg-slate-800/60 dark:hover:bg-slate-800 border border-slate-200/80 dark:border-slate-700 hover:border-indigo-400 hover:shadow-md transition-all flex flex-col justify-between gap-4">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-slate-800 text-white flex items-center justify-center font-black text-xs shadow-xs">PM</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300">Global</span>
                            </div>
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white group-hover:text-indigo-700 dark:group-hover:text-indigo-400 transition">PubMed &amp; Literatur Medis</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Indeks literatur biomedis dan riset kedokteran berbasis bukti (Evidence-Based Medicine).</p>
                        </div>
                        <div class="inline-flex items-center gap-1 text-xs font-bold text-indigo-700 dark:text-indigo-400">
                            <span>Buka Portal</span>
                            <span class="group-hover:translate-x-0.5 transition-transform">&nearr;</span>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        {{-- ===================================================================== --}}
        {{-- MODAL DETAIL DOKUMEN (INFORMATIF & RESPONSIF)                         --}}
        {{-- ===================================================================== --}}
        <div x-show="selectedBook !== null"
             x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs"
             role="dialog"
             aria-modal="true"
             @click.self="closeDetail()">
            <template x-if="selectedBook">
                <div class="w-full max-w-lg bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden">
                    <div :class="theme(selectedBook.category).cover" class="bg-gradient-to-r p-5 text-white flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-white/20 text-[10.5px] font-bold" x-text="selectedBook.category"></span>
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-black/20 text-[10.5px] font-bold" x-text="selectedBook.topic || 'Umum'"></span>
                            </div>
                            <h3 class="text-base sm:text-lg font-black leading-snug" x-text="selectedBook.title"></h3>
                        </div>
                        <button type="button" @click="closeDetail()"
                                class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center text-xs font-bold shrink-0 cursor-pointer">
                            ✕
                        </button>
                    </div>

                    <div class="p-5 sm:p-6 space-y-4">
                        <div class="grid grid-cols-2 gap-3 text-xs">
                            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-100 dark:border-slate-700">
                                <div class="text-[10px] font-bold uppercase text-slate-400">Penulis / Penyusun</div>
                                <div class="font-semibold text-slate-800 dark:text-slate-100 mt-0.5" x-text="selectedBook.author"></div>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-100 dark:border-slate-700">
                                <div class="text-[10px] font-bold uppercase text-slate-400">Tahun Terbit</div>
                                <div class="font-semibold text-slate-800 dark:text-slate-100 mt-0.5" x-text="selectedBook.year || '-'"></div>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Ringkasan Dokumen</div>
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed"
                               x-text="selectedBook.description || 'Publikasi dan bahan referensi resmi RSUD R.A.A. Tjokronegoro Purworejo untuk mendukung edukasi kesehatan masyarakat dan peningkatan mutu pelayanan.'"></p>
                        </div>

                        <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2">
                            <template x-if="hasFile(selectedBook.download_url)">
                                <div class="flex items-center gap-2 w-full sm:w-auto">
                                    <template x-if="isPdf(selectedBook.download_url)">
                                        <button type="button"
                                                @click="openReader(selectedBook)"
                                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-[#007b83] bg-teal-50 hover:bg-teal-100 transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                            <span>Baca Online</span>
                                        </button>
                                    </template>
                                    <template x-if="!isPdf(selectedBook.download_url)">
                                        <a :href="selectedBook.download_url" target="_blank" rel="noopener noreferrer"
                                           class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-[#007b83] bg-teal-50 hover:bg-teal-100 transition">
                                            <span>Baca Online</span>
                                        </a>
                                    </template>
                                    <a :href="selectedBook.download_url" :download="downloadFilename(selectedBook)" target="_blank" rel="noopener noreferrer"
                                       class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-[#007b83] hover:bg-[#005f66] shadow-xs transition">
                                        <span>Unduh</span>
                                    </a>
                                </div>
                            </template>

                            <template x-if="!hasFile(selectedBook.download_url)">
                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                    Tautan unduhan dokumen digital sedang dalam proses pembaruan.
                                </div>
                            </template>

                            <button type="button" @click="closeDetail()"
                                    class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-xs font-bold text-slate-700 dark:text-slate-200 transition cursor-pointer">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        {{-- ===================================================================== --}}
        {{-- MODAL FLIPBOOK READER (MODE BACA BUKU 3D KHUSUS PDF)                  --}}
        {{-- ===================================================================== --}}
        <div x-show="readerBook !== null"
             x-cloak
             id="rstn-flipbook-modal"
             x-ref="flipbookModal"
             class="fixed inset-0 z-[60] flex flex-col bg-slate-950/95 backdrop-blur-md text-white select-none"
             role="dialog"
             aria-modal="true"
             aria-label="Mode Baca Buku">

            {{-- TOP TOOLBAR --}}
            <div class="shrink-0 flex items-center justify-between gap-3 px-4 sm:px-6 py-3 bg-slate-900/90 border-b border-white/10">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-[#007b83]/25 border border-teal-400/30 text-teal-300 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-xs sm:text-sm font-bold text-white truncate" x-text="readerBook?.title || 'Membaca Dokumen'"></h3>
                        <p class="text-[11px] text-slate-400 truncate" x-text="(readerBook?.category || 'Dokumen') + (readerBook?.year ? ' · ' + readerBook.year : '')"></p>
                    </div>
                </div>

                {{-- AKSI ZOOM, FULLSCREEN, UNDUH, TUTUP --}}
                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                    {{-- Zoom Controls --}}
                    <div class="hidden sm:flex items-center bg-white/5 border border-white/10 rounded-xl p-0.5">
                        <button type="button" @click="zoomOut()" :disabled="readerZoom <= 0.8"
                                title="Perkecil"
                                class="w-7 h-7 rounded-lg hover:bg-white/10 disabled:opacity-35 flex items-center justify-center text-sm font-bold transition cursor-pointer">
                            &minus;
                        </button>
                        <button type="button" @click="resetZoom()"
                                title="Reset Zoom"
                                class="px-2 h-7 text-[11px] font-mono font-bold text-slate-200 hover:text-white cursor-pointer"
                                x-text="Math.round(readerZoom * 100) + '%'"></button>
                        <button type="button" @click="zoomIn()" :disabled="readerZoom >= 2.4"
                                title="Perbesar"
                                class="w-7 h-7 rounded-lg hover:bg-white/10 disabled:opacity-35 flex items-center justify-center text-sm font-bold transition cursor-pointer">
                            +
                        </button>
                    </div>

                    {{-- Fullscreen --}}
                    <button type="button" @click="toggleFullscreen()"
                            :title="readerFullscreen ? 'Keluar Layar Penuh' : 'Layar Penuh'"
                            class="hidden sm:inline-flex items-center justify-center w-8 h-8 rounded-xl bg-white/5 hover:bg-white/15 border border-white/10 text-slate-200 transition cursor-pointer">
                        <svg x-show="!readerFullscreen" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                        <svg x-show="readerFullscreen" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 4v5H4m11-5v5h5M9 20v-5H4m11 5v-5h5"/></svg>
                    </button>

                    {{-- Unduh PDF --}}
                    <template x-if="readerBook">
                        <a :href="readerBook.download_url"
                           :download="downloadFilename(readerBook)"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#007b83] hover:bg-[#00646b] text-white text-xs font-bold transition">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span class="hidden sm:inline">Unduh</span>
                        </a>
                    </template>

                    {{-- Tutup --}}
                    <button type="button" @click="closeReader()"
                            title="Tutup (Esc)"
                            class="w-8 h-8 rounded-xl bg-white/10 hover:bg-rose-500/80 text-white flex items-center justify-center text-xs font-bold transition cursor-pointer">
                        ✕
                    </button>
                </div>
            </div>

            {{-- CENTER BOOK STAGE --}}
            <div data-flipbook-stage
                 @wheel="handleReaderWheel($event)"
                 @mousedown="startReaderPan($event)"
                 @mousemove="moveReaderPan($event)"
                 @mouseup="stopReaderPan()"
                 @mouseleave="stopReaderPan()"
                 :class="[
                    readerZoom > 1 ? 'overflow-auto items-start justify-start' : 'overflow-hidden items-center justify-center',
                    isLeafletReader && readerZoom > 1 ? (readerPanning ? 'cursor-grabbing' : 'cursor-grab') : ''
                 ]"
                 class="relative flex-1 min-h-0 flex px-4 sm:px-10 py-4">

                {{-- Loading State --}}
                <div x-show="readerLoading" class="flex flex-col items-center justify-center text-center gap-3 max-w-xs w-full z-30">
                    <div class="w-12 h-12 rounded-2xl bg-teal-500/15 border border-teal-400/30 flex items-center justify-center">
                        <svg class="w-6 h-6 text-teal-400 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                    </div>
                    <div class="space-y-1 w-full">
                        <p class="text-xs sm:text-sm font-bold text-white" x-text="readerProgressText"></p>
                        <div class="w-full h-1.5 rounded-full bg-white/10 overflow-hidden">
                            <div class="h-full bg-teal-400 rounded-full transition-all duration-300" :style="'width: ' + readerProgressPercent + '%'"></div>
                        </div>
                    </div>
                </div>

                {{-- Error / CORS Fallback State --}}
                <div x-show="!readerLoading && readerError" x-cloak class="max-w-md w-full bg-slate-900 border border-white/10 rounded-3xl p-6 text-center space-y-4 z-30">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-amber-500/15 border border-amber-400/30 text-amber-300 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed" x-text="readerError"></p>
                    <div class="flex items-center justify-center gap-2">
                        <template x-if="readerBook">
                            <a :href="readerBook.reader_url || readerBook.download_url" target="_blank" rel="noopener noreferrer"
                               class="px-4 py-2 rounded-xl bg-[#007b83] hover:bg-[#00646b] text-white text-xs font-bold transition">
                                Buka PDF di Tab Baru
                            </a>
                        </template>
                        <button type="button" @click="closeReader()"
                                class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>

                {{-- ZONA KLIK KIRI & KANAN (KLIK AREA KIRI = SEBELUMNYA, KLIK AREA KANAN = BERIKUTNYA) --}}
                <div x-show="!readerLoading && !readerError && (readerCanPrev || readerCanNext)"
                     class="absolute inset-0 z-10 grid grid-cols-2">
                    <button type="button"
                            @click="prevPage()"
                            :disabled="!readerCanPrev"
                            aria-label="Halaman Sebelumnya"
                            title="Klik area kiri untuk halaman sebelumnya"
                            :class="readerCanPrev ? 'cursor-pointer group' : 'cursor-default'"
                            class="w-full h-full bg-transparent focus:outline-none flex items-center justify-start pl-3 sm:pl-5">
                        <span x-show="readerCanPrev"
                              class="hidden sm:flex w-11 h-11 rounded-full bg-white/10 group-hover:bg-[#007b83] border border-white/15 items-center justify-center text-white shadow-lg backdrop-blur-xs transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                        </span>
                    </button>

                    <button type="button"
                            @click="nextPage()"
                            :disabled="!readerCanNext"
                            aria-label="Halaman Berikutnya"
                            title="Klik area kanan untuk halaman berikutnya"
                            :class="readerCanNext ? 'cursor-pointer group' : 'cursor-default'"
                            class="w-full h-full bg-transparent focus:outline-none flex items-center justify-end pr-3 sm:pr-5">
                        <span x-show="readerCanNext"
                              class="hidden sm:flex w-11 h-11 rounded-full bg-white/10 group-hover:bg-[#007b83] border border-white/15 items-center justify-center text-white shadow-lg backdrop-blur-xs transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </span>
                    </button>
                </div>

                {{-- Flipbook Canvas Container --}}
                <div x-show="!readerError"
                     :class="readerLoading ? 'opacity-0 pointer-events-none absolute' : 'opacity-100 pointer-events-none'"
                     class="shrink-0 flex items-center justify-center m-auto"
                     :style="'zoom: ' + readerZoom">
                    <div id="rstn-flipbook-host" x-ref="flipbookHost" class="flipbook-host drop-shadow-[0_24px_45px_rgba(0,0,0,0.65)]"></div>
                </div>
            </div>

            {{-- BOTTOM NAVIGATION BAR --}}
            <div x-show="!readerError" class="shrink-0 px-4 sm:px-6 py-2.5 bg-slate-900/90 border-t border-white/10 flex flex-wrap items-center justify-between gap-2">
                <p x-show="!isLeafletReader" class="hidden md:block text-[11px] text-slate-400">
                    Tip: Klik sisi kiri / kanan buku atau tekan tombol panah <span class="font-mono text-slate-200">←</span> <span class="font-mono text-slate-200">→</span> untuk membalik halaman
                </p>
                <p x-show="isLeafletReader" x-cloak class="hidden md:block text-[11px] text-slate-400">
                    Tip: Gunakan <span class="font-semibold text-teal-300">scroll mouse</span> untuk memperbesar / memperkecil brosur &bull; Klik &amp; geser saat diperbesar
                </p>

                <div class="flex items-center justify-center gap-2 mx-auto md:mx-0">
                    <button type="button"
                            @click="prevPage()"
                            :disabled="readerLoading || !readerCanPrev"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white/10 hover:bg-[#007b83] disabled:opacity-30 text-xs font-bold transition cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                        <span>Sebelumnya</span>
                    </button>

                    <span class="px-3.5 py-1.5 rounded-xl bg-white/5 border border-white/10 text-xs font-semibold text-teal-300 min-w-[130px] text-center"
                          x-text="readerPageLabel || 'Memuat...'"></span>

                    <button type="button"
                            @click="nextPage()"
                            :disabled="readerLoading || !readerCanNext"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white/10 hover:bg-[#007b83] disabled:opacity-30 text-xs font-bold transition cursor-pointer">
                        <span>Berikutnya</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <style>
            .flipbook-page.--left .flipbook-spine-shadow {
                box-shadow: inset -14px 0 24px -10px rgba(15, 23, 42, 0.28);
            }
            .flipbook-page.--right .flipbook-spine-shadow {
                box-shadow: inset 14px 0 24px -10px rgba(15, 23, 42, 0.28);
            }
            .flipbook-page {
                cursor: pointer;
            }
        </style>

    </div>

</x-layouts.app>
