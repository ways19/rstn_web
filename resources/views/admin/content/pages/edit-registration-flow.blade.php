<x-layouts.admin :title="'Edit Halaman ' . $page->title">
    <div class="max-w-5xl space-y-5"
         x-data="{
             showHeader: false,
             activeTab: 'requirements',
             uidCounter: 1,
             requirementCards: @js(array_values($rfData['requirement_cards'] ?? [])).map((c, idx) => ({
                 _uid: 'card_' + (idx + 1),
                 title: c.title || '',
                 desc: c.desc || '',
                 badge: c.badge || '',
                 highlight: Boolean(c.highlight),
                 items: Array.isArray(c.items) ? [...c.items] : []
             })),
             arrivalSteps: @js(array_values($rfData['arrival_steps'] ?? [])).map((s, idx) => ({
                 _uid: 'arr_' + (idx + 1),
                 title: s.title || '',
                 desc: s.desc || ''
             })),
             onlineSteps: @js(array_values($rfData['online_steps'] ?? [])).map((s, idx) => ({
                 _uid: 'on_' + (idx + 1),
                 title: s.title || '',
                 desc: s.desc || ''
             })),
             offlineSteps: @js(array_values($rfData['offline_steps'] ?? [])).map((s, idx) => ({
                 _uid: 'off_' + (idx + 1),
                 title: s.title || '',
                 desc: s.desc || ''
             })),
             nextUid(prefix) {
                 return prefix + '_' + Date.now() + '_' + (this.uidCounter++);
             },
             addCard() {
                 this.requirementCards.push({
                     _uid: this.nextUid('card'),
                     title: '',
                     desc: '',
                     badge: '',
                     highlight: false,
                     items: ['']
                 });
             },
             removeCard(i) {
                 this.requirementCards.splice(i, 1);
             },
             moveCard(i, dir) {
                 const target = i + dir;
                 if (target < 0 || target >= this.requirementCards.length) return;
                 const copy = [...this.requirementCards];
                 const [moved] = copy.splice(i, 1);
                 copy.splice(target, 0, moved);
                 this.requirementCards = copy;
             },
             addCardItem(cardIdx) {
                 this.requirementCards[cardIdx].items.push('');
             },
             removeCardItem(cardIdx, itemIdx) {
                 this.requirementCards[cardIdx].items.splice(itemIdx, 1);
             },
             addArrivalStep() {
                 this.arrivalSteps.push({ _uid: this.nextUid('arr'), title: '', desc: '' });
             },
             removeArrivalStep(i) {
                 this.arrivalSteps.splice(i, 1);
             },
             moveArrivalStep(i, dir) {
                 const target = i + dir;
                 if (target < 0 || target >= this.arrivalSteps.length) return;
                 const copy = [...this.arrivalSteps];
                 const [moved] = copy.splice(i, 1);
                 copy.splice(target, 0, moved);
                 this.arrivalSteps = copy;
             },
             addOnlineStep() {
                 this.onlineSteps.push({ _uid: this.nextUid('on'), title: '', desc: '' });
             },
             removeOnlineStep(i) {
                 this.onlineSteps.splice(i, 1);
             },
             moveOnlineStep(i, dir) {
                 const target = i + dir;
                 if (target < 0 || target >= this.onlineSteps.length) return;
                 const copy = [...this.onlineSteps];
                 const [moved] = copy.splice(i, 1);
                 copy.splice(target, 0, moved);
                 this.onlineSteps = copy;
             },
             addOfflineStep() {
                 this.offlineSteps.push({ _uid: this.nextUid('off'), title: '', desc: '' });
             },
             removeOfflineStep(i) {
                 this.offlineSteps.splice(i, 1);
             },
             moveOfflineStep(i, dir) {
                 const target = i + dir;
                 if (target < 0 || target >= this.offlineSteps.length) return;
                 const copy = [...this.offlineSteps];
                 const [moved] = copy.splice(i, 1);
                 copy.splice(target, 0, moved);
                 this.offlineSteps = copy;
             }
         }">

        {{-- HEADER --}}
        <x-admin.page-editor-header
            :title="'Edit Halaman ' . $page->title"
            subtitle="Kelola kartu persyaratan dokumen, visual alur kedatangan, tahapan pendaftaran online & langsung, serta kotak bantuan."
            :public-url="route('information.registration-flow')"
        />

        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-700 space-y-1">
                <p class="font-bold">Gagal menyimpan perubahan:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="registration_flow_structured" value="1">
            <input type="hidden" name="slug" value="{{ $page->slug }}">
            <input type="hidden" name="category" value="{{ $page->category ?: 'Informasi' }}">
            <input type="hidden" name="content" value="{{ $page->content ?: 'Registration Flow Structured Content' }}">

            <x-admin.page-banner-fields :page="$page" />

            {{-- TAB NAVIGASI RINGKAS --}}
            <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-2xl bg-white border border-slate-200/90 shadow-2xs">
                <button type="button" @click="activeTab = 'requirements'"
                        :class="activeTab === 'requirements' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Persyaratan</span>
                    <span :class="activeTab === 'requirements' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="requirementCards.length"></span>
                </button>
                <button type="button" @click="activeTab = 'arrival'"
                        :class="activeTab === 'arrival' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Alur Kedatangan</span>
                    <span :class="activeTab === 'arrival' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="arrivalSteps.length"></span>
                </button>
                <button type="button" @click="activeTab = 'methods'"
                        :class="activeTab === 'methods' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Online &amp; Langsung</span>
                </button>
                <button type="button" @click="activeTab = 'help'"
                        :class="activeTab === 'help' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Kotak Bantuan</span>
                </button>
            </div>

            {{-- TAB 1: PERSYARATAN DOKUMEN --}}
            <div x-show="activeTab === 'requirements'" class="space-y-5 text-xs">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Kartu Persyaratan Dokumen</h2>
                            <p class="text-[11px] text-slate-400 mt-0.5">Contoh: Pasien Umum, Pasien BPJS Kesehatan, Asuransi &amp; Kerja Sama.</p>
                        </div>
                        <button type="button" @click="addCard()"
                                class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer">
                            + Tambah Kartu
                        </button>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(card, cIdx) in requirementCards" :key="card._uid">
                            <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-teal-100/80 text-[#007b83] text-[10.5px] font-extrabold"
                                          x-text="'Kartu #' + (cIdx + 1)"></span>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" @click="moveCard(cIdx, -1)" :disabled="cIdx === 0"
                                                title="Geser ke atas"
                                                class="px-2 py-1 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 disabled:opacity-40 font-bold text-[11px] transition cursor-pointer">↑</button>
                                        <button type="button" @click="moveCard(cIdx, 1)" :disabled="cIdx === requirementCards.length - 1"
                                                title="Geser ke bawah"
                                                class="px-2 py-1 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 disabled:opacity-40 font-bold text-[11px] transition cursor-pointer">↓</button>
                                        <button type="button" @click="removeCard(cIdx)"
                                                class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] transition cursor-pointer">Hapus</button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                                    <div class="md:col-span-5">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Judul Kartu *</label>
                                        <input type="text" :name="'rf[requirement_cards][' + cIdx + '][title]'" x-model="card.title"
                                               placeholder="Contoh: Pasien BPJS Kesehatan"
                                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none">
                                    </div>
                                    <div class="md:col-span-4">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Label Badge (Opsional)</label>
                                        <input type="text" :name="'rf[requirement_cards][' + cIdx + '][badge]'" x-model="card.badge"
                                               placeholder="Contoh: Mobile JKN"
                                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                                    </div>
                                    <div class="md:col-span-3 flex items-end">
                                        <label class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-white border border-slate-200 cursor-pointer w-full">
                                            <input type="hidden" :name="'rf[requirement_cards][' + cIdx + '][highlight]'" value="0">
                                            <input type="checkbox" :name="'rf[requirement_cards][' + cIdx + '][highlight]'" value="1" x-model="card.highlight"
                                                   class="rounded border-slate-300 text-[#007b83] focus:ring-teal-600">
                                            <span class="text-[11px] font-bold text-slate-700">Kartu Highlight</span>
                                        </label>
                                    </div>
                                    <div class="md:col-span-12">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Deskripsi Singkat</label>
                                        <input type="text" :name="'rf[requirement_cards][' + cIdx + '][desc]'" x-model="card.desc"
                                               placeholder="Keterangan singkat jenis pasien..."
                                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                                    </div>
                                </div>

                                <div class="pt-2 border-t border-slate-200/70 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[10.5px] font-extrabold text-slate-600 uppercase tracking-wider">Poin Persyaratan (✓)</span>
                                        <button type="button" @click="addCardItem(cIdx)"
                                                class="px-2.5 py-1 rounded-lg bg-white hover:bg-teal-50 text-[#007b83] border border-teal-200 font-bold text-[11px] transition cursor-pointer">
                                            + Tambah Poin
                                        </button>
                                    </div>
                                    <div class="space-y-1.5">
                                        <template x-for="(point, pIdx) in card.items" :key="pIdx">
                                            <div class="flex items-center gap-2">
                                                <input type="text" :name="'rf[requirement_cards][' + cIdx + '][items][' + pIdx + ']'" x-model="card.items[pIdx]"
                                                       placeholder="Tuliskan dokumen persyaratan..."
                                                       class="flex-1 px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                                                <button type="button" @click="removeCardItem(cIdx, pIdx)"
                                                        class="px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition cursor-pointer">✕</button>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- TAB 2: VISUAL ALUR KEDATANGAN PASIEN --}}
            <div x-show="activeTab === 'arrival'" x-cloak class="space-y-5 text-xs">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2.5">Visual Alur Kedatangan Pasien</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Bagian</label>
                            <input type="text" name="rf[arrival_title]" value="{{ $rfData['arrival_title'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Subjudul</label>
                            <input type="text" name="rf[arrival_subtitle]" value="{{ $rfData['arrival_subtitle'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                    </div>

                    <div class="pt-2 space-y-3">
                        <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                            <div>
                                <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Tahapan Alur Kedatangan</h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">Nomor urut (01, 02, 03, ...) dibuat otomatis mengikuti urutan daftar.</p>
                            </div>
                            <button type="button" @click="addArrivalStep()"
                                    class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer">
                                + Tambah Tahap
                            </button>
                        </div>

                        <div class="space-y-3">
                            <template x-for="(step, idx) in arrivalSteps" :key="step._uid">
                                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-extrabold text-[#007b83]"
                                              x-text="'Tahap ' + String(idx + 1).padStart(2, '0')"></span>
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" @click="moveArrivalStep(idx, -1)" :disabled="idx === 0"
                                                    class="px-2 py-1 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 disabled:opacity-40 font-bold text-[11px] transition cursor-pointer">↑</button>
                                            <button type="button" @click="moveArrivalStep(idx, 1)" :disabled="idx === arrivalSteps.length - 1"
                                                    class="px-2 py-1 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 disabled:opacity-40 font-bold text-[11px] transition cursor-pointer">↓</button>
                                            <button type="button" @click="removeArrivalStep(idx)"
                                                    class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] transition cursor-pointer">Hapus</button>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-12 gap-2.5">
                                        <div class="md:col-span-4">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Judul Tahap</label>
                                            <input type="text" :name="'rf[arrival_steps][' + idx + '][title]'" x-model="step.title"
                                                   placeholder="Contoh: Pendaftaran"
                                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none">
                                        </div>
                                        <div class="md:col-span-8">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Deskripsi Singkat</label>
                                            <input type="text" :name="'rf[arrival_steps][' + idx + '][desc]'" x-model="step.desc"
                                                   placeholder="Jelaskan secara singkat tahapan yang dilalui pasien..."
                                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 3: PENDAFTARAN ONLINE & LANGSUNG --}}
            <div x-show="activeTab === 'methods'" x-cloak class="space-y-5 text-xs">
                {{-- Kartu Pendaftaran Online --}}
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2.5">Kartu Pendaftaran Online</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Label Kecil Atas</label>
                            <input type="text" name="rf[online_eyebrow]" value="{{ $rfData['online_eyebrow'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Kartu</label>
                            <input type="text" name="rf[online_title]" value="{{ $rfData['online_title'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Badge Kanan</label>
                            <input type="text" name="rf[online_badge]" value="{{ $rfData['online_badge'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div class="md:col-span-1">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Label Tombol CTA</label>
                            <input type="text" name="rf[online_cta_label]" value="{{ $rfData['online_cta_label'] ?? '' }}"
                                   placeholder="Mulai Pendaftaran Online (SAPA RSTN)"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">URL Tombol CTA</label>
                            <input type="text" name="rf[online_cta_url]" value="{{ $rfData['online_cta_url'] ?? '' }}"
                                   placeholder="https://sapa.rstjokronegoro.id/jadwal-dokter"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                    </div>

                    <div class="pt-2 space-y-3">
                        <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                            <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Langkah Pendaftaran Online</h3>
                            <button type="button" @click="addOnlineStep()"
                                    class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer">
                                + Tambah Langkah
                            </button>
                        </div>

                        <div class="space-y-3">
                            <template x-for="(step, idx) in onlineSteps" :key="step._uid">
                                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-extrabold text-[#007b83]"
                                              x-text="'Langkah ' + String(idx + 1).padStart(2, '0')"></span>
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" @click="moveOnlineStep(idx, -1)" :disabled="idx === 0"
                                                    class="px-2 py-1 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 disabled:opacity-40 font-bold text-[11px] transition cursor-pointer">↑</button>
                                            <button type="button" @click="moveOnlineStep(idx, 1)" :disabled="idx === onlineSteps.length - 1"
                                                    class="px-2 py-1 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 disabled:opacity-40 font-bold text-[11px] transition cursor-pointer">↓</button>
                                            <button type="button" @click="removeOnlineStep(idx)"
                                                    class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] transition cursor-pointer">Hapus</button>
                                        </div>
                                    </div>
                                    <div class="space-y-2">
                                        <input type="text" :name="'rf[online_steps][' + idx + '][title]'" x-model="step.title"
                                               placeholder="Judul langkah (misal: Pasien Umum — SAPA RSTN)"
                                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none">
                                        <textarea :name="'rf[online_steps][' + idx + '][desc]'" x-model="step.desc" rows="2"
                                                  placeholder="Deskripsi langkah..."
                                                  class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none"></textarea>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- Kartu Pendaftaran Langsung --}}
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2.5">Kartu Pendaftaran Langsung (Loket RS)</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Label Kecil Atas</label>
                            <input type="text" name="rf[offline_eyebrow]" value="{{ $rfData['offline_eyebrow'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Kartu</label>
                            <input type="text" name="rf[offline_title]" value="{{ $rfData['offline_title'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Badge Kanan</label>
                            <input type="text" name="rf[offline_badge]" value="{{ $rfData['offline_badge'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div class="md:col-span-3">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Catatan Informasi Bawah (ℹ)</label>
                            <input type="text" name="rf[offline_note]" value="{{ $rfData['offline_note'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                    </div>

                    <div class="pt-2 space-y-3">
                        <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                            <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Langkah Pendaftaran Langsung</h3>
                            <button type="button" @click="addOfflineStep()"
                                    class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer">
                                + Tambah Langkah
                            </button>
                        </div>

                        <div class="space-y-3">
                            <template x-for="(step, idx) in offlineSteps" :key="step._uid">
                                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-extrabold text-slate-700"
                                              x-text="'Langkah ' + String(idx + 1).padStart(2, '0')"></span>
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" @click="moveOfflineStep(idx, -1)" :disabled="idx === 0"
                                                    class="px-2 py-1 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 disabled:opacity-40 font-bold text-[11px] transition cursor-pointer">↑</button>
                                            <button type="button" @click="moveOfflineStep(idx, 1)" :disabled="idx === offlineSteps.length - 1"
                                                    class="px-2 py-1 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 disabled:opacity-40 font-bold text-[11px] transition cursor-pointer">↓</button>
                                            <button type="button" @click="removeOfflineStep(idx)"
                                                    class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] transition cursor-pointer">Hapus</button>
                                        </div>
                                    </div>
                                    <div class="space-y-2">
                                        <input type="text" :name="'rf[offline_steps][' + idx + '][title]'" x-model="step.title"
                                               placeholder="Judul langkah (misal: Datang ke Loket Pendaftaran)"
                                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none">
                                        <textarea :name="'rf[offline_steps][' + idx + '][desc]'" x-model="step.desc" rows="2"
                                                  placeholder="Deskripsi langkah..."
                                                  class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none"></textarea>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 4: KOTAK BANTUAN PENDAFTARAN --}}
            <div x-show="activeTab === 'help'" x-cloak class="space-y-5 text-xs">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="border-b border-slate-100 pb-2.5">
                        <h2 class="text-sm font-extrabold text-slate-900">Kotak Bantuan Pendaftaran</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Nomor Telepon, WhatsApp CS, dan Email otomatis mengikuti Pengaturan Kontak RSUD.</p>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Kotak Bantuan</label>
                            <input type="text" name="rf[help_title]" value="{{ $rfData['help_title'] ?? '' }}"
                                   placeholder="Butuh Bantuan Pendaftaran?"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                            <textarea name="rf[help_desc]" rows="2"
                                      placeholder="Hubungi layanan informasi kami apabila membutuhkan bantuan atau mengalami kendala saat mendaftar."
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ $rfData['help_desc'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- STICKY SAVE BAR --}}
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-lg flex items-center justify-between gap-4 sticky bottom-4 z-20">
                <span class="text-xs text-slate-500">Perubahan langsung diterapkan ke halaman publik Alur Pendaftaran.</span>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer shrink-0">
                    ✓ Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
