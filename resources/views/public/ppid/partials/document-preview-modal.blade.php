<div x-data="{
        openModal: false,
        loading: true,
        docTitle: '',
        previewUrl: '',
        originalUrl: '',
        downloadUrl: '',
        isUnavailable: false,
        open(payload) {
            this.docTitle = payload?.title || 'Pratinjau Dokumen';
            this.previewUrl = payload?.previewUrl || '';
            this.originalUrl = payload?.originalUrl || '';
            this.downloadUrl = payload?.downloadUrl || '';
            this.isUnavailable = Boolean(payload?.isUnavailable || !this.previewUrl);
            this.loading = !this.isUnavailable;
            this.openModal = true;
            document.body.classList.add('overflow-hidden');
        },
        close() {
            this.openModal = false;
            this.previewUrl = '';
            this.loading = false;
            document.body.classList.remove('overflow-hidden');
        }
     }"
     @ppid-open-preview.window="open($event.detail)"
     @keydown.escape.window="if (openModal) close()"
     x-show="openModal"
     x-cloak
     style="display: none;"
     class="fixed inset-0 z-[70] flex items-center justify-center p-2 sm:p-5 bg-slate-950/75 backdrop-blur-xs"
     @click.self="close()"
     role="dialog"
     aria-modal="true"
     aria-label="Pratinjau Dokumen PPID">

    <div class="w-full max-w-5xl h-[90vh] bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200/80 dark:border-slate-700 flex flex-col overflow-hidden"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95">

        {{-- HEADER MODAL --}}
        <div class="shrink-0 flex items-center justify-between gap-3 px-4 sm:px-5 py-3 bg-slate-50 dark:bg-slate-950 border-b border-slate-200/80 dark:border-slate-800">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-8 h-8 rounded-lg bg-[#e5f6f4] dark:bg-teal-950 text-[#007b83] dark:text-teal-300 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v6h6M9 13h6M9 17h6"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white truncate" x-text="docTitle"></h3>
                    <p class="text-[10.5px] text-slate-500 dark:text-slate-400">Pratinjau Dokumen PPID RSUD R.A.A. Tjokronegoro</p>
                </div>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                <template x-if="downloadUrl">
                    <a :href="downloadUrl"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#007b83] hover:bg-[#005f66] text-white text-xs font-bold transition">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span class="hidden sm:inline">Unduh</span>
                    </a>
                </template>

                <template x-if="originalUrl && !isUnavailable">
                    <a :href="originalUrl"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold transition">
                        <span class="hidden sm:inline">Tab Baru</span>
                        <span>&nearr;</span>
                    </a>
                </template>

                <button type="button"
                        @click="close()"
                        title="Tutup (Esc)"
                        class="w-8 h-8 rounded-xl bg-slate-200/70 hover:bg-rose-500 hover:text-white dark:bg-slate-800 dark:hover:bg-rose-600 text-slate-600 dark:text-slate-300 flex items-center justify-center text-xs font-bold transition cursor-pointer">
                    ✕
                </button>
            </div>
        </div>

        {{-- BODY PREVIEW --}}
        <div class="relative flex-1 min-h-0 bg-slate-100 dark:bg-slate-950">
            {{-- Loading Spinner --}}
            <div x-show="loading && !isUnavailable"
                 class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-2.5 bg-slate-100/90 dark:bg-slate-950/90">
                <div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-950 border border-teal-200 dark:border-teal-800 flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#007b83] dark:text-teal-400 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                </div>
                <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Memuat pratinjau dokumen...</p>
            </div>

            {{-- State Dokumen Belum Tersedia / Tautan Placeholder --}}
            <div x-show="isUnavailable"
                 x-cloak
                 class="h-full flex flex-col items-center justify-center text-center p-6 space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-800 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div class="max-w-md space-y-1">
                    <h4 class="text-sm font-bold text-slate-900 dark:text-white">Dokumen Belum Dapat Dipratinjau</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                        Tautan berkas untuk dokumen ini masih dalam proses pembaruan oleh admin PPID RSUD R.A.A. Tjokronegoro.
                    </p>
                </div>
                <button type="button"
                        @click="close()"
                        class="px-4 py-2 rounded-xl bg-[#007b83] hover:bg-[#005f66] text-white text-xs font-bold transition cursor-pointer">
                    Tutup
                </button>
            </div>

            {{-- Iframe Embed --}}
            <template x-if="openModal && previewUrl && !isUnavailable">
                <iframe :src="previewUrl"
                        @load="loading = false"
                        class="w-full h-full border-0 bg-white"
                        allow="autoplay"
                        allowfullscreen
                        title="Pratinjau Dokumen PPID"></iframe>
            </template>
        </div>
    </div>
</div>
