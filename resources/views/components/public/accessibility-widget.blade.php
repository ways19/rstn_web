{{-- ========================================================================= --}}
{{-- ACCESSIBILITY WIDGET / MENU AKSESIBILITAS (SISI KIRI BAWAH, CTRL+U)       --}}
{{-- ========================================================================= --}}
<style>
    /* 1. Kontras Tinggi */
    html.a11y-contrast-high {
        filter: contrast(1.35) saturate(1.15);
    }
    html.a11y-contrast-grayscale {
        filter: grayscale(1) contrast(1.15);
    }

    /* 2. Sorot Tautan */
    html.a11y-highlight-links a:not([data-a11y-widget] *),
    html.a11y-highlight-links button:not([data-a11y-widget]):not([data-a11y-widget] *) {
        outline: 2px solid #f59e0b !important;
        outline-offset: 2px !important;
        text-decoration: underline !important;
        text-decoration-thickness: 2px !important;
    }

    /* 3. Perbesar Teks (3 level via root font-size) */
    html.a11y-text-1 { font-size: 112.5% !important; }
    html.a11y-text-2 { font-size: 122% !important; }
    html.a11y-text-3 { font-size: 132% !important; }

    /* 4. Spasi Teks */
    html.a11y-text-spacing body *:not([data-a11y-widget]):not([data-a11y-widget] *) {
        letter-spacing: 0.08em !important;
        word-spacing: 0.18em !important;
        line-height: 1.8 !important;
    }

    /* 5. Jeda Animasi */
    html.a11y-pause-animations *,
    html.a11y-pause-animations *::before,
    html.a11y-pause-animations *::after {
        animation-duration: 0.001ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.001ms !important;
        scroll-behavior: auto !important;
    }

    /* 6. Sembunyikan Gambar */
    html.a11y-hide-images img:not([data-a11y-widget] *),
    html.a11y-hide-images picture:not([data-a11y-widget] *),
    html.a11y-hide-images video:not([data-a11y-widget] *) {
        opacity: 0 !important;
        visibility: hidden !important;
    }

    /* 7. Ramah Disleksia / Baca Mudah */
    html.a11y-readable-font body *:not([data-a11y-widget]):not([data-a11y-widget] *) {
        font-family: Arial, Verdana, Tahoma, sans-serif !important;
        line-height: 1.75 !important;
    }

    /* 8. Kursor Besar */
    html.a11y-big-cursor,
    html.a11y-big-cursor * {
        cursor: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='36' height='36' viewBox='0 0 36 36'%3E%3Cpath d='M4 2 L4 30 L11 23 L17 34 L21 32 L15 21 L25 21 Z' fill='%23007b83' stroke='%23ffffff' stroke-width='2.5' stroke-linejoin='round'/%3E%3C/svg%3E") 4 2, auto !important;
    }
</style>

<div
    data-a11y-widget
    x-data="{
        open: false,
        state: {
            contrast: 0,          // 0=normal, 1=high contrast, 2=grayscale
            highlightLinks: false,
            textSize: 0,          // 0..3
            textSpacing: false,
            pauseAnimations: false,
            hideImages: false,
            readableFont: false,
            bigCursor: false
        },

        init() {
            try {
                const saved = JSON.parse(localStorage.getItem('rsud_a11y_prefs') || 'null');
                if (saved && typeof saved === 'object') {
                    this.state = { ...this.state, ...saved };
                }
            } catch (e) {}
            this.apply();
        },

        save() {
            try {
                localStorage.setItem('rsud_a11y_prefs', JSON.stringify(this.state));
            } catch (e) {}
            this.apply();
        },

        apply() {
            const root = document.documentElement;
            root.classList.remove('a11y-contrast-high', 'a11y-contrast-grayscale');
            if (this.state.contrast === 1) root.classList.add('a11y-contrast-high');
            if (this.state.contrast === 2) root.classList.add('a11y-contrast-grayscale');

            root.classList.toggle('a11y-highlight-links', !!this.state.highlightLinks);

            root.classList.remove('a11y-text-1', 'a11y-text-2', 'a11y-text-3');
            if (this.state.textSize > 0) root.classList.add('a11y-text-' + this.state.textSize);

            root.classList.toggle('a11y-text-spacing', !!this.state.textSpacing);
            root.classList.toggle('a11y-pause-animations', !!this.state.pauseAnimations);
            root.classList.toggle('a11y-hide-images', !!this.state.hideImages);
            root.classList.toggle('a11y-readable-font', !!this.state.readableFont);
            root.classList.toggle('a11y-big-cursor', !!this.state.bigCursor);
        },

        cycleContrast() {
            this.state.contrast = (this.state.contrast + 1) % 3;
            this.save();
        },

        cycleTextSize() {
            this.state.textSize = (this.state.textSize + 1) % 4;
            this.save();
        },

        toggle(key) {
            this.state[key] = !this.state[key];
            this.save();
        },

        resetAll() {
            this.state = {
                contrast: 0,
                highlightLinks: false,
                textSize: 0,
                textSpacing: false,
                pauseAnimations: false,
                hideImages: false,
                readableFont: false,
                bigCursor: false
            };
            this.save();
        },

        get activeCount() {
            let c = 0;
            if (this.state.contrast > 0) c++;
            if (this.state.highlightLinks) c++;
            if (this.state.textSize > 0) c++;
            if (this.state.textSpacing) c++;
            if (this.state.pauseAnimations) c++;
            if (this.state.hideImages) c++;
            if (this.state.readableFont) c++;
            if (this.state.bigCursor) c++;
            return c;
        },

        get contrastLabel() {
            if (this.state.contrast === 1) return 'Kontras Tinggi';
            if (this.state.contrast === 2) return 'Abu-abu (Mono)';
            return 'Kontras +';
        },

        get textSizeLabel() {
            if (this.state.textSize === 1) return 'Teks Besar (1)';
            if (this.state.textSize === 2) return 'Teks Besar (2)';
            if (this.state.textSize === 3) return 'Teks Besar (3)';
            return 'Perbesar Teks';
        }
    }"
    @keydown.window="if (($event.ctrlKey || $event.metaKey) && $event.key.toLowerCase() === 'u') { $event.preventDefault(); open = !open; } else if ($event.key === 'Escape' && open) { open = false; }"
    class="fixed left-4 bottom-5 z-50"
>
    {{-- Tombol Bulat Pemicu Menu Aksesibilitas (Sisi Kiri Bawah) --}}
    <button
        type="button"
        @click="open = !open"
        :aria-expanded="open.toString()"
        aria-label="Aksesibilitas"
        title="Aksesibilitas"
        style="box-shadow: 0 8px 24px rgba(0, 123, 131, 0.35), 0 2px 6px rgba(15, 23, 42, 0.15);"
        class="relative w-12 h-12 rounded-full bg-[#007b83] hover:bg-[#006168] text-white flex items-center justify-center ring-4 ring-white/90 dark:ring-slate-900 transition-transform duration-200 hover:scale-105 cursor-pointer"
    >
        {{-- Ikon Universal Accessibility --}}
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="4.5" r="1.75" fill="currentColor" stroke="none"/>
            <path d="M5 8.5h14"/>
            <path d="M12 8.5v6"/>
            <path d="M9 20l3-5.5 3 5.5"/>
        </svg>

        {{-- Badge jumlah fitur aktif --}}
        <span
            x-show="activeCount > 0"
            x-cloak
            x-text="activeCount"
            class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 rounded-full bg-amber-400 text-slate-900 text-[10px] font-extrabold flex items-center justify-center ring-2 ring-white"
        ></span>
    </button>

    {{-- Panel Menu Aksesibilitas --}}
    <div
        x-show="open"
        x-cloak
        @click.outside="open = false"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-3 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-3 scale-95"
        style="box-shadow: 0 20px 50px rgba(15, 23, 42, 0.22);"
        class="absolute left-0 bottom-16 w-[310px] sm:w-[340px] max-h-[78vh] flex flex-col rounded-2xl overflow-hidden bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700"
        role="dialog"
        aria-label="Menu Aksesibilitas"
    >
        {{-- Header Panel --}}
        <div class="bg-gradient-to-r from-[#00666e] to-[#00858f] px-4 py-3.5 text-white flex items-center justify-between shrink-0">
            <div>
                <h2 class="text-sm font-extrabold tracking-tight leading-tight">
                    Menu Aksesibilitas
                </h2>
                <p class="text-[11px] text-teal-100 mt-0.5">Pintasan cepat: CTRL + U</p>
            </div>
            <button
                type="button"
                @click="open = false"
                aria-label="Tutup Menu Aksesibilitas"
                class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center text-white transition cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Grid 8 Fitur Aksesibilitas --}}
        <div class="p-3.5 overflow-y-auto grid grid-cols-2 gap-2.5" style="scrollbar-width: thin;">

            {{-- 1. Kontras + --}}
            <button type="button" @click="cycleContrast()"
                    :class="state.contrast > 0
                        ? 'bg-teal-50 dark:bg-teal-950/60 border-[#007b83] text-[#007b83] dark:text-teal-300 ring-1 ring-[#007b83]/30'
                        : 'bg-white dark:bg-slate-800 border-slate-200/80 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-teal-300'"
                    class="relative rounded-xl border p-3.5 flex flex-col items-center justify-center gap-2 text-center transition cursor-pointer shadow-2xs">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 3a9 9 0 0 1 0 18V3z" fill="currentColor" stroke="none"/>
                </svg>
                <span class="text-xs font-bold leading-tight" x-text="contrastLabel"></span>
                <div class="flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full" :class="state.contrast >= 1 ? 'bg-[#007b83]' : 'bg-slate-200 dark:bg-slate-600'"></span>
                    <span class="w-1.5 h-1.5 rounded-full" :class="state.contrast >= 2 ? 'bg-[#007b83]' : 'bg-slate-200 dark:bg-slate-600'"></span>
                </div>
            </button>

            {{-- 2. Sorot Tautan --}}
            <button type="button" @click="toggle('highlightLinks')"
                    :class="state.highlightLinks
                        ? 'bg-teal-50 dark:bg-teal-950/60 border-[#007b83] text-[#007b83] dark:text-teal-300 ring-1 ring-[#007b83]/30'
                        : 'bg-white dark:bg-slate-800 border-slate-200/80 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-teal-300'"
                    class="relative rounded-xl border p-3.5 flex flex-col items-center justify-center gap-2 text-center transition cursor-pointer shadow-2xs">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                </svg>
                <span class="text-xs font-bold leading-tight">Sorot Tautan</span>
            </button>

            {{-- 3. Perbesar Teks --}}
            <button type="button" @click="cycleTextSize()"
                    :class="state.textSize > 0
                        ? 'bg-teal-50 dark:bg-teal-950/60 border-[#007b83] text-[#007b83] dark:text-teal-300 ring-1 ring-[#007b83]/30'
                        : 'bg-white dark:bg-slate-800 border-slate-200/80 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-teal-300'"
                    class="relative rounded-xl border p-3.5 flex flex-col items-center justify-center gap-2 text-center transition cursor-pointer shadow-2xs">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19h5M6.5 19V9M4 9h5"/>
                    <path d="M13 19h7M16.5 19V5M11.5 5h10"/>
                </svg>
                <span class="text-xs font-bold leading-tight" x-text="textSizeLabel"></span>
                <div class="flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full" :class="state.textSize >= 1 ? 'bg-[#007b83]' : 'bg-slate-200 dark:bg-slate-600'"></span>
                    <span class="w-1.5 h-1.5 rounded-full" :class="state.textSize >= 2 ? 'bg-[#007b83]' : 'bg-slate-200 dark:bg-slate-600'"></span>
                    <span class="w-1.5 h-1.5 rounded-full" :class="state.textSize >= 3 ? 'bg-[#007b83]' : 'bg-slate-200 dark:bg-slate-600'"></span>
                </div>
            </button>

            {{-- 4. Spasi Teks --}}
            <button type="button" @click="toggle('textSpacing')"
                    :class="state.textSpacing
                        ? 'bg-teal-50 dark:bg-teal-950/60 border-[#007b83] text-[#007b83] dark:text-teal-300 ring-1 ring-[#007b83]/30'
                        : 'bg-white dark:bg-slate-800 border-slate-200/80 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-teal-300'"
                    class="relative rounded-xl border p-3.5 flex flex-col items-center justify-center gap-2 text-center transition cursor-pointer shadow-2xs">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M7 12h10"/>
                    <path d="M5 9l-3 3 3 3"/>
                    <path d="M19 9l3 3-3 3"/>
                </svg>
                <span class="text-xs font-bold leading-tight">Spasi Teks</span>
            </button>

            {{-- 5. Jeda Animasi --}}
            <button type="button" @click="toggle('pauseAnimations')"
                    :class="state.pauseAnimations
                        ? 'bg-teal-50 dark:bg-teal-950/60 border-[#007b83] text-[#007b83] dark:text-teal-300 ring-1 ring-[#007b83]/30'
                        : 'bg-white dark:bg-slate-800 border-slate-200/80 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-teal-300'"
                    class="relative rounded-xl border p-3.5 flex flex-col items-center justify-center gap-2 text-center transition cursor-pointer shadow-2xs">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9" stroke-dasharray="3 3"/>
                    <path d="M10 9v6M14 9v6"/>
                </svg>
                <span class="text-xs font-bold leading-tight">Jeda Animasi</span>
            </button>

            {{-- 6. Sembunyikan Gambar --}}
            <button type="button" @click="toggle('hideImages')"
                    :class="state.hideImages
                        ? 'bg-teal-50 dark:bg-teal-950/60 border-[#007b83] text-[#007b83] dark:text-teal-300 ring-1 ring-[#007b83]/30'
                        : 'bg-white dark:bg-slate-800 border-slate-200/80 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-teal-300'"
                    class="relative rounded-xl border p-3.5 flex flex-col items-center justify-center gap-2 text-center transition cursor-pointer shadow-2xs">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                    <path d="M3 16l5-5 4 4 3-3 6 6"/>
                    <path d="M3 3l18 18"/>
                </svg>
                <span class="text-xs font-bold leading-tight">Sembunyikan Gambar</span>
            </button>

            {{-- 7. Font Mudah Dibaca --}}
            <button type="button" @click="toggle('readableFont')"
                    :class="state.readableFont
                        ? 'bg-teal-50 dark:bg-teal-950/60 border-[#007b83] text-[#007b83] dark:text-teal-300 ring-1 ring-[#007b83]/30'
                        : 'bg-white dark:bg-slate-800 border-slate-200/80 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-teal-300'"
                    class="relative rounded-xl border p-3.5 flex flex-col items-center justify-center gap-2 text-center transition cursor-pointer shadow-2xs">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19L10 5l6 14"/>
                    <path d="M6.5 14h7"/>
                    <path d="M17 10h3M18.5 10v9"/>
                </svg>
                <span class="text-xs font-bold leading-tight">Font Mudah Baca</span>
            </button>

            {{-- 8. Kursor Besar --}}
            <button type="button" @click="toggle('bigCursor')"
                    :class="state.bigCursor
                        ? 'bg-teal-50 dark:bg-teal-950/60 border-[#007b83] text-[#007b83] dark:text-teal-300 ring-1 ring-[#007b83]/30'
                        : 'bg-white dark:bg-slate-800 border-slate-200/80 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-teal-300'"
                    class="relative rounded-xl border p-3.5 flex flex-col items-center justify-center gap-2 text-center transition cursor-pointer shadow-2xs">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 3l14 7-6 2-2 6L5 3z"/>
                </svg>
                <span class="text-xs font-bold leading-tight">Kursor Besar</span>
            </button>
        </div>

        {{-- Footer Panel --}}
        <div class="px-3.5 py-3 bg-white dark:bg-slate-900 border-t border-slate-200/80 dark:border-slate-800 flex items-center justify-between gap-2 shrink-0">
            <button
                type="button"
                @click="resetAll()"
                :disabled="activeCount === 0"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 disabled:opacity-40 disabled:pointer-events-none transition cursor-pointer"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <span>Reset Semua</span>
            </button>

            <span class="text-[10.5px] font-semibold text-slate-400">
                Aksesibilitas RSUD
            </span>
        </div>
    </div>
</div>
