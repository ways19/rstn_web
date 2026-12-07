<div class="border-t border-[#edf0f3] pt-7 space-y-6"
     x-data="{
        cards: @js($rfData['requirement_cards'] ?? []),
        arrivalSteps: @js($rfData['arrival_steps'] ?? []),
        onlineSteps: @js($rfData['online_steps'] ?? []),
        offlineSteps: @js($rfData['offline_steps'] ?? []),
        addCardItem(cIdx) {
            if (!Array.isArray(this.cards[cIdx].items)) this.cards[cIdx].items = [];
            this.cards[cIdx].items.push('');
        },
        removeCardItem(cIdx, iIdx) {
            this.cards[cIdx].items.splice(iIdx, 1);
        },
        addArrivalStep() {
            this.arrivalSteps.push({ no: String(this.arrivalSteps.length + 1).padStart(2, '0'), title: '', desc: '' });
        },
        removeArrivalStep(idx) {
            this.arrivalSteps.splice(idx, 1);
        },
        addOnlineStep() {
            this.onlineSteps.push({ title: '', desc: '' });
        },
        removeOnlineStep(idx) {
            this.onlineSteps.splice(idx, 1);
        },
        addOfflineStep() {
            this.offlineSteps.push({ title: '', desc: '' });
        },
        removeOfflineStep(idx) {
            this.offlineSteps.splice(idx, 1);
        }
     }">

    <input type="hidden" name="registration_flow_structured" value="1">

    {{-- 1. HEADER BANNER --}}
    <div class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 space-y-4">
        <div>
            <h2 class="text-sm font-bold text-slate-900 dark:text-white">1. Header Halaman Alur Pendaftaran</h2>
            <p class="text-xs text-slate-500 mt-0.5">Judul dan deskripsi pengantar di bagian banner atas halaman.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Judul Header</label>
                <input type="text" name="rf[header_title]" value="{{ old('rf.header_title', $rfData['header_title'] ?? '') }}"
                       class="w-full h-10 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Deskripsi Singkat</label>
                <input type="text" name="rf[header_desc]" value="{{ old('rf.header_desc', $rfData['header_desc'] ?? '') }}"
                       class="w-full h-10 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
            </div>
        </div>
    </div>

    {{-- 2. KARTU PERSYARATAN DOKUMEN (3 KARTU) --}}
    <div class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 space-y-4">
        <div>
            <h2 class="text-sm font-bold text-slate-900 dark:text-white">2. Persyaratan Dokumen Pasien</h2>
            <p class="text-xs text-slate-500 mt-0.5">Atur 3 kartu persyaratan dokumen (Pasien Umum, Pasien BPJS Kesehatan, dan Asuransi &amp; Kerja Sama).</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <template x-for="(card, cIdx) in cards" :key="'rf-card-' + cIdx">
                <div :class="cIdx === 1 ? 'border-teal-300 dark:border-teal-700 bg-teal-50/40 dark:bg-teal-950/20' : 'border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900'"
                     class="p-4 rounded-2xl border space-y-3">
                    <input type="hidden" :name="'rf[requirement_cards][' + cIdx + '][highlight]'" :value="cIdx === 1 ? 1 : 0">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10.5px] font-extrabold uppercase tracking-wider text-[#007b83]" x-text="'Kartu #' + (cIdx + 1) + (cIdx === 1 ? ' (Highlight Teal)' : '')"></span>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Judul Kartu</label>
                        <input type="text" :name="'rf[requirement_cards][' + cIdx + '][title]'" x-model="card.title"
                               class="w-full h-9 px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-semibold text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Badge Pojok Kanan (Opsional)</label>
                        <input type="text" :name="'rf[requirement_cards][' + cIdx + '][badge]'" x-model="card.badge" placeholder="Contoh: Mobile JKN"
                               class="w-full h-9 px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Deskripsi Ringkas</label>
                        <textarea :name="'rf[requirement_cards][' + cIdx + '][desc]'" x-model="card.desc" rows="2"
                                  class="w-full px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]"></textarea>
                    </div>

                    <div class="space-y-2 pt-1 border-t border-slate-200/70 dark:border-slate-700">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300">Daftar Poin Syarat</span>
                            <button type="button" @click="addCardItem(cIdx)"
                                    class="px-2 py-0.5 rounded-md bg-teal-50 hover:bg-teal-100 text-[#007b83] text-[10.5px] font-bold border border-teal-200 transition cursor-pointer">
                                + Poin
                            </button>
                        </div>

                        <template x-for="(item, iIdx) in card.items" :key="'ci-' + cIdx + '-' + iIdx">
                            <div class="flex items-center gap-1.5">
                                <input type="text" :name="'rf[requirement_cards][' + cIdx + '][items][' + iIdx + ']'" x-model="card.items[iIdx]"
                                       placeholder="Tulis syarat dokumen..."
                                       class="flex-1 h-8 px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-[11.5px] text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                                <button type="button" @click="removeCardItem(cIdx, iIdx)"
                                        class="w-7 h-8 rounded-lg text-rose-500 hover:bg-rose-50 text-xs font-bold cursor-pointer shrink-0" title="Hapus poin">
                                    &times;
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- 3. VISUAL ALUR KEDATANGAN PASIEN --}}
    <div class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold text-slate-900 dark:text-white">3. Visual Alur Kedatangan Pasien</h2>
                <p class="text-xs text-slate-500 mt-0.5">Tahapan singkat dari pendaftaran hingga pelayanan poliklinik.</p>
            </div>
            <button type="button" @click="addArrivalStep()"
                    class="px-3 py-1.5 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] text-xs font-bold border border-teal-200 transition cursor-pointer">
                + Tambah Tahap
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Judul Bagian</label>
                <input type="text" name="rf[arrival_title]" value="{{ old('rf.arrival_title', $rfData['arrival_title'] ?? '') }}"
                       class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Subjudul</label>
                <input type="text" name="rf[arrival_subtitle]" value="{{ old('rf.arrival_subtitle', $rfData['arrival_subtitle'] ?? '') }}"
                       class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            <template x-for="(step, idx) in arrivalSteps" :key="'arr-' + idx">
                <div class="p-3.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="px-2 py-0.5 rounded-md bg-teal-50 text-[#007b83] text-[10.5px] font-extrabold" x-text="'Tahap ' + String(idx + 1).padStart(2, '0')"></span>
                        <button type="button" @click="removeArrivalStep(idx)" class="text-rose-500 hover:text-rose-700 text-[11px] font-bold cursor-pointer">&times; Hapus</button>
                    </div>
                    <input type="text" :name="'rf[arrival_steps][' + idx + '][title]'" x-model="step.title" placeholder="Judul tahap..."
                           class="w-full h-8 px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-semibold text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                    <textarea :name="'rf[arrival_steps][' + idx + '][desc]'" x-model="step.desc" rows="2" placeholder="Penjelasan singkat..."
                              class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-[11.5px] text-slate-700 dark:text-slate-200 outline-none focus:border-[#007b83]"></textarea>
                </div>
            </template>
        </div>
    </div>

    {{-- 4. PENDAFTARAN ONLINE VS PENDAFTARAN LANGSUNG --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Pendaftaran Online --}}
        <div class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">4A. Pendaftaran Online</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Langkah pendaftaran via SAPA RSTN &amp; Mobile JKN.</p>
                </div>
                <button type="button" @click="addOnlineStep()"
                        class="px-2.5 py-1 rounded-lg bg-teal-50 hover:bg-teal-100 text-[#007b83] text-[11px] font-bold border border-teal-200 transition cursor-pointer">
                    + Langkah
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Label Kecil</label>
                    <input type="text" name="rf[online_eyebrow]" value="{{ old('rf.online_eyebrow', $rfData['online_eyebrow'] ?? '') }}"
                           class="w-full h-9 px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Judul Kartu</label>
                    <input type="text" name="rf[online_title]" value="{{ old('rf.online_title', $rfData['online_title'] ?? '') }}"
                           class="w-full h-9 px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-semibold text-slate-800 dark:text-slate-100">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Badge</label>
                    <input type="text" name="rf[online_badge]" value="{{ old('rf.online_badge', $rfData['online_badge'] ?? '') }}"
                           class="w-full h-9 px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100">
                </div>
            </div>

            <div class="space-y-2.5">
                <template x-for="(step, idx) in onlineSteps" :key="'on-' + idx">
                    <div class="p-3 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[10.5px] font-extrabold text-[#007b83]" x-text="'Langkah ' + String(idx + 1).padStart(2, '0')"></span>
                            <button type="button" @click="removeOnlineStep(idx)" class="text-rose-500 hover:text-rose-700 text-[11px] font-bold cursor-pointer">&times; Hapus</button>
                        </div>
                        <input type="text" :name="'rf[online_steps][' + idx + '][title]'" x-model="step.title" placeholder="Judul langkah..."
                               class="w-full h-8 px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-semibold text-slate-800 dark:text-slate-100">
                        <textarea :name="'rf[online_steps][' + idx + '][desc]'" x-model="step.desc" rows="2" placeholder="Penjelasan langkah..."
                                  class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-[11.5px] text-slate-700 dark:text-slate-200"></textarea>
                    </div>
                </template>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-2 border-t border-slate-200/70 dark:border-slate-700">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Teks Tombol CTA</label>
                    <input type="text" name="rf[online_cta_label]" value="{{ old('rf.online_cta_label', $rfData['online_cta_label'] ?? '') }}"
                           class="w-full h-9 px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">URL Tombol CTA</label>
                    <input type="text" name="rf[online_cta_url]" value="{{ old('rf.online_cta_url', $rfData['online_cta_url'] ?? '') }}"
                           class="w-full h-9 px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100">
                </div>
            </div>
        </div>

        {{-- Pendaftaran Langsung --}}
        <div class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">4B. Pendaftaran Langsung (Loket RS)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Langkah pendaftaran langsung di gedung loket RSUD.</p>
                </div>
                <button type="button" @click="addOfflineStep()"
                        class="px-2.5 py-1 rounded-lg bg-teal-50 hover:bg-teal-100 text-[#007b83] text-[11px] font-bold border border-teal-200 transition cursor-pointer">
                    + Langkah
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Label Kecil</label>
                    <input type="text" name="rf[offline_eyebrow]" value="{{ old('rf.offline_eyebrow', $rfData['offline_eyebrow'] ?? '') }}"
                           class="w-full h-9 px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Judul Kartu</label>
                    <input type="text" name="rf[offline_title]" value="{{ old('rf.offline_title', $rfData['offline_title'] ?? '') }}"
                           class="w-full h-9 px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-semibold text-slate-800 dark:text-slate-100">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Badge</label>
                    <input type="text" name="rf[offline_badge]" value="{{ old('rf.offline_badge', $rfData['offline_badge'] ?? '') }}"
                           class="w-full h-9 px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100">
                </div>
            </div>

            <div class="space-y-2.5">
                <template x-for="(step, idx) in offlineSteps" :key="'off-' + idx">
                    <div class="p-3 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[10.5px] font-extrabold text-slate-600 dark:text-slate-300" x-text="'Langkah ' + String(idx + 1).padStart(2, '0')"></span>
                            <button type="button" @click="removeOfflineStep(idx)" class="text-rose-500 hover:text-rose-700 text-[11px] font-bold cursor-pointer">&times; Hapus</button>
                        </div>
                        <input type="text" :name="'rf[offline_steps][' + idx + '][title]'" x-model="step.title" placeholder="Judul langkah..."
                               class="w-full h-8 px-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-semibold text-slate-800 dark:text-slate-100">
                        <textarea :name="'rf[offline_steps][' + idx + '][desc]'" x-model="step.desc" rows="2" placeholder="Penjelasan langkah..."
                                  class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-[11.5px] text-slate-700 dark:text-slate-200"></textarea>
                    </div>
                </template>
            </div>

            <div class="pt-2 border-t border-slate-200/70 dark:border-slate-700">
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300 mb-1">Catatan Info di Bawah Kartu</label>
                <input type="text" name="rf[offline_note]" value="{{ old('rf.offline_note', $rfData['offline_note'] ?? '') }}"
                       class="w-full h-9 px-3 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100">
            </div>
        </div>
    </div>

    {{-- 5. BANNER BUTUH BANTUAN --}}
    <div class="p-5 rounded-2xl bg-teal-50/60 dark:bg-teal-950/20 border border-teal-200/80 dark:border-teal-800/60 space-y-3">
        <div>
            <h2 class="text-sm font-bold text-slate-900 dark:text-white">5. Banner Butuh Bantuan Pendaftaran</h2>
            <p class="text-xs text-slate-500 mt-0.5">Nomor telepon, WhatsApp CS, dan email otomatis mengikuti Pengaturan Kontak RSUD.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Judul Banner Bantuan</label>
                <input type="text" name="rf[help_title]" value="{{ old('rf.help_title', $rfData['help_title'] ?? '') }}"
                       class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Deskripsi Banner Bantuan</label>
                <input type="text" name="rf[help_desc]" value="{{ old('rf.help_desc', $rfData['help_desc'] ?? '') }}"
                       class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100">
            </div>
        </div>
    </div>
</div>
