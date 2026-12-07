<x-layouts.admin :title="'Edit Halaman ' . $page->title">
    <div class="max-w-5xl space-y-5"
         x-data="{
             showHeader: false,
             activeTab: 'schedule',
             sessions: @js(array_values($visitingData['sessions'] ?? [])),
             rules: @js(array_values($visitingData['rules'] ?? [])),
             addSession() { this.sessions.push({ label: '', time: '', zone: 'WIB' }); },
             removeSession(i) { this.sessions.splice(i, 1); },
             addRule() { this.rules.push({ title: '', desc: '' }); },
             removeRule(i) { this.rules.splice(i, 1); }
         }">

        {{-- HEADER --}}
        <x-admin.page-editor-header
            :title="'Edit Halaman ' . $page->title"
            subtitle="Kelola jadwal jam besuk rawat inap, catatan penting, dan pedoman tata tertib pengunjung."
            :public-url="route('information.visiting-rules')"
        />

        <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="visiting_rules_structured" value="1">
            <input type="hidden" name="slug" value="{{ $page->slug }}">
            <input type="hidden" name="category" value="{{ $page->category ?: 'Informasi' }}">
            <input type="hidden" name="content" value="{{ $page->content ?: 'Visiting Rules Structured Content' }}">

            <x-admin.page-banner-fields :page="$page" />

            {{-- TAB NAVIGASI RINGKAS --}}
            <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-2xl bg-white border border-slate-200/90 shadow-2xs">
                <button type="button" @click="activeTab = 'schedule'"
                        :class="activeTab === 'schedule' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Jadwal Jam Besuk</span>
                    <span :class="activeTab === 'schedule' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="sessions.length"></span>
                </button>
                <button type="button" @click="activeTab = 'rules'"
                        :class="activeTab === 'rules' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Pedoman &amp; Kontak</span>
                    <span :class="activeTab === 'rules' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="rules.length"></span>
                </button>
            </div>

            {{-- TAB 1: JADWAL JAM BESUK --}}
            <div x-show="activeTab === 'schedule'" class="space-y-5 text-xs">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Jadwal Jam Berkunjung</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Atur sesi waktu besuk pasien rawat inap dan catatan di bawahnya.</p>
                        </div>
                        <button type="button" @click="addSession()"
                                class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer self-start sm:self-auto">
                            + Tambah Sesi
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Label Kecil</label>
                            <input type="text" name="visiting[schedule_label]" value="{{ $visitingData['schedule_label'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Jadwal</label>
                            <input type="text" name="visiting[schedule_title]" value="{{ $visitingData['schedule_title'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Keterangan Hari</label>
                            <input type="text" name="visiting[schedule_subtitle]" value="{{ $visitingData['schedule_subtitle'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                    </div>

                    {{-- Daftar Sesi Jam Besuk --}}
                    <div class="space-y-2.5">
                        <template x-for="(s, idx) in sessions" :key="idx">
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-200/80 items-center">
                                <div class="sm:col-span-4">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nama Sesi</label>
                                    <input type="text" :name="'visiting[sessions][' + idx + '][label]'" x-model="s.label"
                                           placeholder="Contoh: Sesi Pagi"
                                           class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none">
                                </div>
                                <div class="sm:col-span-5">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Rentang Waktu</label>
                                    <input type="text" :name="'visiting[sessions][' + idx + '][time]'" x-model="s.time"
                                           placeholder="Contoh: 10:00 – 12:00"
                                           class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-teal-600 outline-none">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Zona</label>
                                    <input type="text" :name="'visiting[sessions][' + idx + '][zone]'" x-model="s.zone"
                                           placeholder="WIB"
                                           class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                                </div>
                                <div class="sm:col-span-1 flex sm:justify-end sm:pt-4">
                                    <button type="button" @click="removeSession(idx)" class="px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition cursor-pointer">✕</button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Catatan Peringatan Jam Berkunjung</label>
                        <textarea name="visiting[notice_text]" rows="2"
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ $visitingData['notice_text'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            {{-- TAB 2: PEDOMAN & KONTAK --}}
            <div x-show="activeTab === 'rules'" x-cloak class="space-y-5 text-xs">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Daftar Pedoman Selama Berkunjung</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Tampil dalam grid kartu 3 kolom di website publik.</p>
                        </div>
                        <button type="button" @click="addRule()"
                                class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer self-start sm:self-auto">
                            + Tambah Pedoman
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Bagian Pedoman</label>
                            <input type="text" name="visiting[rules_title]" value="{{ $visitingData['rules_title'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Subjudul / Imbauan</label>
                            <input type="text" name="visiting[rules_subtitle]" value="{{ $visitingData['rules_subtitle'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <template x-for="(rule, idx) in rules" :key="idx">
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-200/80 items-start">
                                <div class="sm:col-span-4">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Judul Pedoman</label>
                                    <input type="text" :name="'visiting[rules][' + idx + '][title]'" x-model="rule.title"
                                           placeholder="Contoh: Batas Jumlah Pengunjung"
                                           class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none">
                                </div>
                                <div class="sm:col-span-7">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Penjelasan</label>
                                    <textarea rows="2" :name="'visiting[rules][' + idx + '][desc]'" x-model="rule.desc"
                                              class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none"></textarea>
                                </div>
                                <div class="sm:col-span-1 flex sm:justify-end sm:pt-5">
                                    <button type="button" @click="removeRule(idx)" class="px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition cursor-pointer">✕</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-3">
                    <h2 class="text-sm font-extrabold text-slate-900">Kartu Bantuan / Pertanyaan Bawah</h2>
                    <p class="text-[11px] text-slate-400">Nomor telepon dan email otomatis mengikuti data dari menu <strong>Pengaturan Umum RS</strong>.</p>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Kartu</label>
                        <input type="text" name="visiting[contact_title]" value="{{ $visitingData['contact_title'] ?? '' }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Kartu</label>
                        <textarea name="visiting[contact_text]" rows="2"
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ $visitingData['contact_text'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            {{-- STICKY SAVE BAR --}}
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-lg flex items-center justify-between gap-4 sticky bottom-4 z-20">
                <span class="text-xs text-slate-500">Perubahan langsung diterapkan ke halaman <strong>Tata Tertib Jam Berkunjung</strong>.</span>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer shrink-0">
                    ✓ Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
