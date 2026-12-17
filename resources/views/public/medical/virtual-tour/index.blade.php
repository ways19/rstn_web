<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $initialRoom ? ($initialRoom['title'] . ' — Jelajah Virtual Tour 360° RSUD R.A.A. Tjokronegoro') : 'Jelajah Virtual Tour 360° — RSUD R.A.A. Tjokronegoro' }}</title>
    <meta name="description" content="Jelajahi ruangan, fasilitas rawat inap, dan layanan RSUD R.A.A. Tjokronegoro Purworejo secara interaktif dalam tampilan Virtual Tour 360°.">
    <meta name="theme-color" content="#007b83">
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"/>

    <style>
        [x-cloak] { display: none !important; }
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background: #0b1220;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .pnlm-container {
            background: #0b1220 !important;
            font-family: inherit !important;
        }
        .pnlm-load-box {
            background-color: rgba(15, 23, 42, 0.88) !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            border-radius: 1rem !important;
            backdrop-filter: blur(12px);
        }
        .pnlm-controls-container,
        .pnlm-compass {
            display: none !important;
        }
        /* Custom subtle scrollbar for finder & info drawer */
        .vt-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
        .vt-scroll::-webkit-scrollbar-track { background: transparent; }
        .vt-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.35); border-radius: 999px; }
    </style>
</head>
<body class="h-full w-full overflow-hidden bg-slate-950 text-white antialiased select-none">

<div id="virtualTourShell"
     x-ref="tourShell"
     class="relative w-full h-dvh overflow-hidden bg-slate-950"
     x-data="{
        rooms: {{ Js::from($rooms) }},
        categories: {{ Js::from($categories) }},
        activeRoom: {{ Js::from($initialRoom) }},
        activePanoIndex: 0,
        autoRotate: true,
        isFullscreen: false,
        isLoading: true,
        showFinder: false,
        showInfo: false,
        finderQuery: '',
        finderCategory: 'Semua',
        finderActiveIdx: 0,

        get panoramas() {
            return this.activeRoom?.panoramas || [];
        },

        get activePano() {
            return this.panoramas[this.activePanoIndex] || this.panoramas[0] || null;
        },

        get activeRoomIndex() {
            if (!this.activeRoom) return -1;
            return this.rooms.findIndex(r => r.slug === this.activeRoom.slug);
        },

        get filteredRooms() {
            const q = this.finderQuery.toLowerCase().trim();
            return this.rooms.filter(r => {
                const matchCat = this.finderCategory === 'Semua' || r.category === this.finderCategory;
                const matchQ = !q
                    || r.title.toLowerCase().includes(q)
                    || (r.category && r.category.toLowerCase().includes(q))
                    || (r.tag && r.tag.toLowerCase().includes(q))
                    || (r.meta && r.meta.toLowerCase().includes(q));
                return matchCat && matchQ;
            });
        },

        init() {
            if (this.activeRoom) {
                this.$nextTick(() => this.loadActiveScene());
            } else {
                this.isLoading = false;
            }

            document.addEventListener('fullscreenchange', () => {
                this.isFullscreen = !!document.fullscreenElement;
            });
        },

        destroyViewer() {
            if (window.__rstnPanoViewer) {
                try { window.__rstnPanoViewer.destroy(); } catch (_) {}
                window.__rstnPanoViewer = null;
            }
            if (this.$refs.panoStage) {
                this.$refs.panoStage.innerHTML = '';
            }
        },

        loadActiveScene() {
            const pano = this.activePano;
            if (!pano) {
                this.isLoading = false;
                return;
            }

            if (pano.is_embed) {
                this.destroyViewer();
                this.isLoading = false;
                return;
            }

            this.isLoading = true;
            this.destroyViewer();

            const mount = () => {
                if (typeof window.pannellum === 'undefined' || !this.$refs.panoStage) {
                    setTimeout(mount, 80);
                    return;
                }

                try {
                    const viewer = window.pannellum.viewer(this.$refs.panoStage, {
                        type: 'equirectangular',
                        panorama: pano.src,
                        autoLoad: true,
                        autoRotate: this.autoRotate ? -1.5 : 0,
                        autoRotateInactivityDelay: 3000,
                        compass: false,
                        showControls: false,
                        hfov: 75,
                        minHfov: 40,
                        maxHfov: 100,
                        pitch: 0,
                        yaw: 0,
                        friction: 0.08,
                        mouseZoom: true,
                        draggable: true,
                        sceneFadeDuration: 500,
                        previewMoveSpeed: 0.08,
                    });

                    viewer.on('load', () => {
                        this.isLoading = false;
                    });
                    viewer.on('error', () => {
                        this.isLoading = false;
                    });

                    window.__rstnPanoViewer = viewer;
                } catch (e) {
                    console.error('Virtual tour init error:', e);
                    this.isLoading = false;
                }
            };

            mount();
        },

        selectRoom(room) {
            if (!room) return;
            this.activeRoom = room;
            this.activePanoIndex = 0;
            this.showFinder = false;
            this.finderQuery = '';

            if (room.tour_url && window.history?.replaceState) {
                window.history.replaceState({ slug: room.slug }, '', room.tour_url);
            }
            document.title = room.title + ' — Jelajah Virtual Tour 360° RSUD R.A.A. Tjokronegoro';

            this.$nextTick(() => this.loadActiveScene());
        },

        selectPano(idx) {
            if (idx < 0 || idx >= this.panoramas.length || idx === this.activePanoIndex) return;
            this.activePanoIndex = idx;
            this.$nextTick(() => this.loadActiveScene());
        },

        nextRoom() {
            if (this.rooms.length < 2) return;
            const nextIdx = (this.activeRoomIndex + 1) % this.rooms.length;
            this.selectRoom(this.rooms[nextIdx]);
        },

        prevRoom() {
            if (this.rooms.length < 2) return;
            const prevIdx = (this.activeRoomIndex - 1 + this.rooms.length) % this.rooms.length;
            this.selectRoom(this.rooms[prevIdx]);
        },

        toggleAutoRotate() {
            this.autoRotate = !this.autoRotate;
            const v = window.__rstnPanoViewer;
            if (!v) return;
            if (this.autoRotate) {
                v.startAutoRotate(-1.8);
            } else {
                v.stopAutoRotate();
            }
        },

        zoomIn() {
            const v = window.__rstnPanoViewer;
            if (!v) return;
            v.setHfov(Math.max(45, v.getHfov() - 12), 350);
        },

        zoomOut() {
            const v = window.__rstnPanoViewer;
            if (!v) return;
            v.setHfov(Math.min(120, v.getHfov() + 12), 350);
        },

        resetView() {
            const v = window.__rstnPanoViewer;
            if (!v) return;
            v.lookAt(-2, 0, 105, 650);
        },

        toggleFullscreen() {
            const el = this.$refs.tourShell;
            if (!el) return;
            if (!document.fullscreenElement) {
                el.requestFullscreen?.().catch(() => {});
            } else {
                document.exitFullscreen?.().catch(() => {});
            }
        },

        openFinder() {
            this.showInfo = false;
            this.showFinder = true;
            this.finderActiveIdx = 0;
            this.$nextTick(() => this.$refs.finderInput?.focus());
        },

        handleKeydown(e) {
            if (this.showFinder) {
                if (e.key === 'Escape') {
                    this.showFinder = false;
                } else if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (this.filteredRooms.length > 0) {
                        this.finderActiveIdx = (this.finderActiveIdx + 1) % this.filteredRooms.length;
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (this.filteredRooms.length > 0) {
                        this.finderActiveIdx = (this.finderActiveIdx - 1 + this.filteredRooms.length) % this.filteredRooms.length;
                    }
                } else if (e.key === 'Enter' && this.filteredRooms[this.finderActiveIdx]) {
                    e.preventDefault();
                    this.selectRoom(this.filteredRooms[this.finderActiveIdx]);
                }
                return;
            }

            if (e.key === 'Escape' && this.showInfo) {
                this.showInfo = false;
            } else if (e.key === '/' && !['INPUT', 'TEXTAREA'].includes(document.activeElement?.tagName)) {
                e.preventDefault();
                this.openFinder();
            }
        }
     }"
     @keydown.window="handleKeydown($event)">

    {{-- ===================================================================== --}}
    {{-- 1. FULLSCREEN 360° VIEWPORT CANVAS / IFRAME                           --}}
    {{-- ===================================================================== --}}
    <template x-if="activeRoom">
        <div class="absolute inset-0 w-full h-full">
            {{-- Pannellum Equirectangular 360° Stage --}}
            <div x-show="activePano && !activePano.is_embed"
                 x-ref="panoStage"
                 class="w-full h-full cursor-grab active:cursor-grabbing"></div>

            {{-- External Embed 360° Fallback --}}
            <template x-if="activePano && activePano.is_embed">
                <div class="w-full h-full bg-slate-950">
                    <template x-if="activePano.is_iframe_html">
                        <div class="w-full h-full [&>iframe]:w-full [&>iframe]:h-full [&>iframe]:border-0" x-html="activePano.src"></div>
                    </template>
                    <template x-if="!activePano.is_iframe_html">
                        <iframe :src="activePano.src" class="w-full h-full border-0" allowfullscreen allow="fullscreen; accelerometer; gyroscope; magnetometer; vr; xr-spatial-tracking"></iframe>
                    </template>
                </div>
            </template>

            {{-- Subtle Top & Bottom Vignette so Floating Controls Always Pop --}}
            <div class="pointer-events-none absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-slate-950/65 via-slate-950/20 to-transparent z-10"></div>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-slate-950/70 via-slate-950/20 to-transparent z-10"></div>
        </div>
    </template>

    {{-- EMPTY STATE IF NO 360° ROOMS YET --}}
    <template x-if="!activeRoom">
        <div class="absolute inset-0 flex items-center justify-center p-6 bg-slate-950">
            <div class="max-w-md w-full text-center bg-slate-900/90 border border-white/10 rounded-3xl p-8 space-y-4 shadow-2xl">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-[#007b83]/20 border border-teal-400/30 text-teal-300 flex items-center justify-center">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/></svg>
                </div>
                <h1 class="text-lg font-extrabold text-white">Belum Ada Foto 360° Ruangan</h1>
                <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                    Unggah foto panorama 360° melalui menu Admin &rarr; Layanan &amp; Ruangan agar ruangan tampil otomatis di halaman Jelajah 360° ini.
                </p>
                <a href="{{ route('services') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#00636a] text-white text-xs font-bold transition">
                    &larr; Kembali ke Layanan
                </a>
            </div>
        </div>
    </template>

    {{-- LOADING OVERLAY --}}
    <div x-show="isLoading && activeRoom"
         x-transition.opacity.duration.300ms
         class="absolute inset-0 z-20 flex flex-col items-center justify-center bg-slate-950/80 backdrop-blur-sm pointer-events-none">
        <div class="flex flex-col items-center gap-3 px-6 py-5 rounded-2xl bg-slate-900/90 border border-white/10 shadow-2xl">
            <span class="w-9 h-9 rounded-full border-2 border-teal-400/30 border-t-teal-400 animate-spin"></span>
            <div class="text-center">
                <p class="text-xs sm:text-sm font-bold text-white">Memuat Virtual Tour 360°…</p>
                <p class="text-[11px] text-slate-400 mt-0.5" x-text="activeRoom?.title"></p>
            </div>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- 2. TOP FLOATING BAR (TERINSPIRASI RSCMTOUR.ID VIEWER BAR)             --}}
    {{-- ===================================================================== --}}
    <div x-show="activeRoom" class="absolute top-3 sm:top-4 inset-x-3 sm:inset-x-4 z-30 flex items-center justify-between gap-2 pointer-events-none">

        {{-- KIRI: Tombol Kembali + Identitas Ruangan Aktif --}}
        <div class="flex items-center gap-2 min-w-0 pointer-events-auto">
            <a :href="activeRoom?.detail_url || '{{ route('home') }}'"
               title="Kembali ke Detail Layanan"
               class="inline-flex items-center gap-1.5 h-10 sm:h-11 px-3 sm:px-3.5 rounded-2xl bg-slate-900/80 hover:bg-slate-900/95 text-white border border-white/15 backdrop-blur-md shadow-lg text-xs font-bold transition shrink-0">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6 6-6-6 6-6"/></svg>
                <span class="hidden sm:inline">Kembali</span>
            </a>

            {{-- Pill Judul Ruangan (Klik untuk buka Cari Ruangan) --}}
            <button type="button"
                    @click="openFinder()"
                    title="Klik untuk ganti ruangan (/)"
                    class="flex items-center gap-2.5 h-10 sm:h-11 pl-2.5 pr-3.5 rounded-2xl bg-slate-900/80 hover:bg-slate-900/95 border border-white/15 backdrop-blur-md shadow-lg text-left min-w-0 max-w-[230px] sm:max-w-sm transition cursor-pointer group">
                <span class="w-7 h-7 rounded-xl bg-[#007b83]/30 border border-teal-400/35 text-teal-300 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/></svg>
                </span>
                <span class="min-w-0 flex-1 leading-tight">
                    <strong class="block text-xs sm:text-[13px] font-extrabold text-white truncate group-hover:text-teal-300 transition" x-text="activeRoom?.title"></strong>
                    <small class="block text-[10.5px] text-slate-300/90 truncate" x-text="activeRoom?.meta || activeRoom?.category"></small>
                </span>
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
            </button>
        </div>

        {{-- KANAN: Aksi Info, Cari Ruangan, Layar Penuh --}}
        <div class="flex items-center gap-1.5 sm:gap-2 shrink-0 pointer-events-auto">
            {{-- Info Ruangan --}}
            <button type="button"
                    @click="showInfo = !showInfo"
                    :class="showInfo ? 'bg-[#007b83] border-teal-400/50 text-white' : 'bg-slate-900/80 hover:bg-slate-900/95 border-white/15 text-white'"
                    title="Informasi & Fasilitas Ruangan"
                    class="inline-flex items-center gap-1.5 h-10 sm:h-11 px-3 sm:px-3.5 rounded-2xl border backdrop-blur-md shadow-lg text-xs font-bold transition cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01"/></svg>
                <span class="hidden md:inline">Info Ruangan</span>
            </button>

            {{-- Cari Ruangan (Primary Teal Button) --}}
            <button type="button"
                    @click="openFinder()"
                    title="Cari Ruangan (/)"
                    class="inline-flex items-center gap-1.5 h-10 sm:h-11 px-3.5 sm:px-4 rounded-2xl bg-[#007b83] hover:bg-[#00666d] border border-teal-300/30 text-white shadow-lg text-xs font-bold transition cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" stroke-linejoin="round" d="m20 20-3.5-3.5"/></svg>
                <span class="hidden sm:inline">Cari Ruangan</span>
                <span x-show="rooms.length > 0" class="hidden lg:inline-flex items-center justify-center px-1.5 py-0.5 rounded-md bg-white/15 text-[10px] font-extrabold" x-text="rooms.length"></span>
            </button>

            {{-- Fullscreen --}}
            <button type="button"
                    @click="toggleFullscreen()"
                    :title="isFullscreen ? 'Keluar Layar Penuh' : 'Layar Penuh'"
                    class="inline-flex items-center justify-center h-10 sm:h-11 w-10 sm:w-11 rounded-2xl bg-slate-900/80 hover:bg-slate-900/95 border border-white/15 backdrop-blur-md shadow-lg text-white transition cursor-pointer">
                <svg x-show="!isFullscreen" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>
                <svg x-show="isFullscreen" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 4v5H4m11-5v5h5M9 20v-5H4m11 5v-5h5"/></svg>
            </button>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- 3. BOTTOM FLOATING CONTROLS & MULTI-ANGLE SCENE SWITCHER              --}}
    {{-- ===================================================================== --}}
    <div x-show="activeRoom" class="absolute bottom-4 inset-x-3 sm:inset-x-4 z-30 flex flex-col sm:flex-row items-center sm:items-end justify-between gap-2.5 pointer-events-none">

        {{-- KIRI BAWAH: Multi-Sudut 360° (Jika ruangan punya > 1 foto 360°) + Hint --}}
        <div class="flex flex-col items-center sm:items-start gap-2 pointer-events-auto max-w-full">
            <div x-show="panoramas.length > 1" x-cloak class="flex items-center gap-1.5 p-1.5 rounded-2xl bg-slate-900/80 border border-white/15 backdrop-blur-md shadow-xl overflow-x-auto max-w-[92vw] sm:max-w-xl vt-scroll">
                <template x-for="(p, idx) in panoramas" :key="idx">
                    <button type="button"
                            @click="selectPano(idx)"
                            :class="activePanoIndex === idx
                                ? 'bg-[#007b83] text-white shadow-xs font-bold'
                                : 'bg-white/5 hover:bg-white/15 text-slate-200 font-semibold'"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs whitespace-nowrap transition cursor-pointer shrink-0">
                        <span class="w-4 h-4 rounded-full text-[10px] flex items-center justify-center font-extrabold"
                              :class="activePanoIndex === idx ? 'bg-white/20 text-white' : 'bg-white/10 text-slate-300'"
                              x-text="idx + 1"></span>
                        <span x-text="p.label || ('Sudut ' + (idx + 1))"></span>
                    </button>
                </template>
            </div>

            <div class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-900/65 border border-white/10 backdrop-blur-md text-[11px] text-slate-300">
                <span class="w-2 h-2 rounded-full bg-teal-400 animate-pulse"></span>
                <span>Geser layar untuk melihat sekeliling 360° · Scroll untuk zoom</span>
            </div>
        </div>

        {{-- KANAN BAWAH: Navigasi Ruangan & Kontrol Kamera 360° --}}
        <div class="flex items-center gap-2 pointer-events-auto">
            {{-- Prev / Next Ruangan (jika > 1 ruangan 360°) --}}
            <div x-show="rooms.length > 1" x-cloak class="flex items-center gap-1 p-1.5 rounded-2xl bg-slate-900/80 border border-white/15 backdrop-blur-md shadow-xl">
                <button type="button" @click="prevRoom()" title="Ruangan Sebelumnya"
                        class="w-8 h-8 rounded-xl hover:bg-white/15 text-white flex items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <span class="px-1.5 text-[11px] font-bold text-slate-200 tabular-nums" x-text="(activeRoomIndex + 1) + ' / ' + rooms.length"></span>
                <button type="button" @click="nextRoom()" title="Ruangan Berikutnya"
                        class="w-8 h-8 rounded-xl hover:bg-white/15 text-white flex items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>

            {{-- Kontrol Pannellum (Auto-rotate, Zoom, Reset) --}}
            <div x-show="activePano && !activePano.is_embed" class="flex items-center gap-1 p-1.5 rounded-2xl bg-slate-900/80 border border-white/15 backdrop-blur-md shadow-xl">
                <button type="button" @click="toggleAutoRotate()" :title="autoRotate ? 'Jeda Putar Otomatis' : 'Putar Otomatis'"
                        :class="autoRotate ? 'bg-[#007b83] text-white' : 'hover:bg-white/15 text-white'"
                        class="w-8 h-8 rounded-xl flex items-center justify-center transition cursor-pointer">
                    <svg x-show="!autoRotate" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    <svg x-show="autoRotate" x-cloak class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                </button>
                <button type="button" @click="zoomIn()" title="Perbesar (+)"
                        class="w-8 h-8 rounded-xl hover:bg-white/15 text-white flex items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                </button>
                <button type="button" @click="zoomOut()" title="Perkecil (-)"
                        class="w-8 h-8 rounded-xl hover:bg-white/15 text-white flex items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/></svg>
                </button>
                <button type="button" @click="resetView()" title="Reset Arah Pandang"
                        class="w-8 h-8 rounded-xl hover:bg-white/15 text-slate-200 flex items-center justify-center transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- 4. SLIDE-OVER DRAWER: INFORMASI & FASILITAS RUANGAN                   --}}
    {{-- ===================================================================== --}}
    <aside x-show="showInfo && activeRoom"
           x-cloak
           x-transition:enter="transition ease-out duration-250"
           x-transition:enter-start="opacity-0 translate-x-6"
           x-transition:enter-end="opacity-100 translate-x-0"
           x-transition:leave="transition ease-in duration-200"
           x-transition:leave-start="opacity-100 translate-x-0"
           x-transition:leave-end="opacity-0 translate-x-6"
           class="absolute top-16 sm:top-20 right-3 sm:right-4 bottom-20 z-30 w-[calc(100vw-1.5rem)] sm:w-96 rounded-3xl bg-slate-900/92 border border-white/15 backdrop-blur-xl shadow-2xl flex flex-col overflow-hidden">

        <div class="px-5 py-4 border-b border-white/10 flex items-start justify-between gap-3">
            <div class="min-w-0">
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-teal-500/20 border border-teal-400/30 text-teal-300 text-[10px] font-bold uppercase tracking-wider" x-text="activeRoom?.category"></span>
                <h2 class="text-base font-extrabold text-white mt-1 leading-snug" x-text="activeRoom?.title"></h2>
                <p x-show="activeRoom?.tag" class="text-xs text-slate-400 mt-0.5" x-text="activeRoom?.tag"></p>
            </div>
            <button type="button" @click="showInfo = false"
                    class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-xs font-bold shrink-0 cursor-pointer">
                ✕
            </button>
        </div>

        <div class="flex-1 overflow-y-auto p-5 space-y-5 vt-scroll">
            <div x-show="activeRoom?.excerpt" class="space-y-1.5">
                <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Ringkasan Ruangan</h3>
                <p class="text-xs sm:text-sm text-slate-200 leading-relaxed" x-text="activeRoom?.excerpt"></p>
            </div>

            <div x-show="activeRoom?.facilities && activeRoom.facilities.length > 0" class="space-y-2">
                <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Fasilitas Tersedia</h3>
                <ul class="space-y-1.5">
                    <template x-for="(fac, idx) in (activeRoom?.facilities || [])" :key="idx">
                        <li class="flex items-start gap-2 text-xs text-slate-200 bg-white/5 border border-white/10 rounded-xl px-3 py-2">
                            <span class="text-teal-400 font-bold mt-0.5">✓</span>
                            <span x-text="fac"></span>
                        </li>
                    </template>
                </ul>
            </div>
        </div>

        <div class="p-4 border-t border-white/10 bg-slate-950/50 flex items-center gap-2">
            <a :href="activeRoom?.detail_url"
               class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#00666d] text-white text-xs font-bold transition">
                <span>Buka Halaman Detail Layanan</span>
                <span>&rarr;</span>
            </a>
        </div>
    </aside>

    {{-- ===================================================================== --}}
    {{-- 5. QUICK ROOM FINDER MODAL (TERINSPIRASI RSCMTOUR.ID FINDER)          --}}
    {{-- ===================================================================== --}}
    <div x-show="showFinder"
         x-cloak
         x-transition.opacity.duration.200ms
         class="fixed inset-0 z-50 flex items-start sm:items-center justify-center p-3 sm:p-6 bg-slate-950/75 backdrop-blur-sm"
         @click.self="showFinder = false">

        <div class="w-full max-w-xl bg-slate-900 border border-white/15 rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[85dvh] mt-10 sm:mt-0">
            {{-- Search Input Header --}}
            <div class="p-4 border-b border-white/10 flex items-center gap-2.5">
                <svg class="w-4 h-4 text-teal-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" stroke-linejoin="round" d="m20 20-3.5-3.5"/></svg>
                <input type="search"
                       x-ref="finderInput"
                       x-model="finderQuery"
                       @input="finderActiveIdx = 0"
                       placeholder="Cari ruangan, kelas rawat inap, atau poliklinik…"
                       class="w-full bg-transparent border-0 text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-0">
                <button type="button" @click="showFinder = false"
                        class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-slate-200 flex items-center justify-center text-xs font-bold shrink-0 cursor-pointer">
                    ✕
                </button>
            </div>

            {{-- Category Filter Pills --}}
            <div x-show="categories.length > 2" class="px-4 py-2.5 border-b border-white/10 flex items-center gap-1.5 overflow-x-auto vt-scroll">
                <template x-for="cat in categories" :key="cat">
                    <button type="button"
                            @click="finderCategory = cat; finderActiveIdx = 0"
                            :class="finderCategory === cat
                                ? 'bg-[#007b83] text-white font-bold'
                                : 'bg-white/5 hover:bg-white/15 text-slate-300 font-semibold'"
                            class="px-3 py-1 rounded-xl text-[11px] whitespace-nowrap transition cursor-pointer shrink-0"
                            x-text="cat"></button>
                </template>
            </div>

            {{-- Room List --}}
            <div class="flex-1 overflow-y-auto p-2.5 space-y-1.5 vt-scroll">
                <template x-for="(room, idx) in filteredRooms" :key="room.slug">
                    <button type="button"
                            @click="selectRoom(room)"
                            @mouseenter="finderActiveIdx = idx"
                            :class="[
                                activeRoom?.slug === room.slug
                                    ? 'bg-[#007b83]/25 border-teal-400/50'
                                    : (finderActiveIdx === idx ? 'bg-white/10 border-white/15' : 'bg-white/[0.03] border-transparent hover:bg-white/10')
                            ]"
                            class="w-full p-2.5 rounded-2xl border text-left flex items-center gap-3 transition cursor-pointer">
                        {{-- Thumbnail --}}
                        <div class="w-16 h-12 rounded-xl overflow-hidden bg-slate-800 border border-white/10 shrink-0 relative">
                            <template x-if="room.thumb">
                                <img :src="room.thumb" :alt="room.title" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!room.thumb">
                                <div class="w-full h-full flex items-center justify-center text-teal-300 text-[10px] font-extrabold">360°</div>
                            </template>
                            <span class="absolute bottom-1 right-1 px-1 py-0.5 rounded bg-slate-950/80 text-[8.5px] font-bold text-teal-300">360°</span>
                        </div>

                        {{-- Info --}}
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <strong class="text-xs sm:text-sm font-bold text-white truncate" x-text="room.title"></strong>
                                <span x-show="activeRoom?.slug === room.slug"
                                      class="px-1.5 py-0.5 rounded-md bg-teal-500/30 text-teal-200 text-[9.5px] font-extrabold shrink-0">Aktif</span>
                            </div>
                            <p class="text-[11px] text-slate-400 truncate mt-0.5" x-text="room.meta || room.category"></p>
                        </div>

                        {{-- Count of 360° angles --}}
                        <span class="px-2 py-1 rounded-lg bg-white/5 border border-white/10 text-[10px] font-bold text-slate-300 shrink-0"
                              x-text="room.panoramas.length + ' Sudut'"></span>
                    </button>
                </template>

                <div x-show="filteredRooms.length === 0" class="py-10 text-center space-y-1">
                    <p class="text-xs font-bold text-slate-300">Ruangan tidak ditemukan</p>
                    <p class="text-[11px] text-slate-500">Coba kata kunci atau kategori lain.</p>
                </div>
            </div>

            {{-- Footer Keyboard Hints --}}
            <div class="px-4 py-2.5 border-t border-white/10 bg-slate-950/60 flex items-center justify-between text-[10.5px] text-slate-400">
                <span>RSUD R.A.A. Tjokronegoro — Virtual Tour 360°</span>
                <span class="hidden sm:inline">
                    <kbd class="px-1.5 py-0.5 rounded bg-white/10 text-slate-200 font-mono">↑</kbd>
                    <kbd class="px-1.5 py-0.5 rounded bg-white/10 text-slate-200 font-mono">↓</kbd> pilih ·
                    <kbd class="px-1.5 py-0.5 rounded bg-white/10 text-slate-200 font-mono">Enter</kbd> buka ·
                    <kbd class="px-1.5 py-0.5 rounded bg-white/10 text-slate-200 font-mono">Esc</kbd> tutup
                </span>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>
</body>
</html>
