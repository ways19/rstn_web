<x-layouts.admin :title="'Edit Halaman ' . $page->title">
    <div class="max-w-5xl space-y-5"
         x-data="{
             showHeader: false,
             activeTab: 'critical',
             criticalItems: @js(array_values($emergencyData['critical_items'] ?? [])),
             ambulanceFeatures: @js(array_values($emergencyData['ambulance_features'] ?? [])),
             procedureSteps: @js(array_values($emergencyData['procedure_steps'] ?? [])),
             addCriticalItem() { this.criticalItems.push({ title: '', description: '' }); },
             removeCriticalItem(i) { this.criticalItems.splice(i, 1); },
             addAmbulanceFeature() { this.ambulanceFeatures.push(''); },
             removeAmbulanceFeature(i) { this.ambulanceFeatures.splice(i, 1); },
             addProcedureStep() { this.procedureSteps.push({ title: '', description: '' }); },
             removeProcedureStep(i) { this.procedureSteps.splice(i, 1); }
         }">

        {{-- HEADER --}}
        <x-admin.page-editor-header
            :title="'Edit Halaman ' . $page->title"
            subtitle="Kelola tanda kegawatan IGD, informasi Layanan Ambulans Siaga, dan langkah Prosedur Rujukan."
            :public-url="route('information.emergency-referral')"
        />

        <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="emergency_referral_structured" value="1">
            <input type="hidden" name="slug" value="{{ $page->slug }}">
            <input type="hidden" name="category" value="{{ $page->category ?: 'Informasi' }}">
            <input type="hidden" name="content" value="{{ $page->content ?: 'Emergency Referral Structured Content' }}">

            <x-admin.page-banner-fields :page="$page" hint="Nomor Hotline IGD otomatis mengikuti Pengaturan Kontak RSUD." />

            {{-- TAB NAVIGASI RINGKAS --}}
            <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-2xl bg-white border border-slate-200/90 shadow-2xs">
                <button type="button" @click="activeTab = 'critical'"
                        :class="activeTab === 'critical' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Kondisi Kritis</span>
                    <span :class="activeTab === 'critical' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="criticalItems.length"></span>
                </button>
                <button type="button" @click="activeTab = 'ambulance'"
                        :class="activeTab === 'ambulance' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Ambulans Siaga</span>
                    <span :class="activeTab === 'ambulance' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="ambulanceFeatures.length"></span>
                </button>
                <button type="button" @click="activeTab = 'procedure'"
                        :class="activeTab === 'procedure' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Prosedur Rujukan</span>
                    <span :class="activeTab === 'procedure' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="procedureSteps.length"></span>
                </button>
            </div>

            {{-- TAB 1: KONDISI KRITIS --}}
            <div x-show="activeTab === 'critical'" class="space-y-5 text-xs">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 space-y-4">
                    <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2.5">Kartu Kondisi Kritis (Kapan Menghubungi IGD)</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Label Badge Atas</label>
                            <input type="text" name="emergency[critical_badge]" value="{{ $emergencyData['critical_badge'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Teks Tombol Sekunder</label>
                            <input type="text" name="emergency[cta_button_text]" value="{{ $emergencyData['cta_button_text'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Bagian</label>
                            <input type="text" name="emergency[critical_title]" value="{{ $emergencyData['critical_title'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Keterangan Pengantar</label>
                            <textarea name="emergency[critical_subtitle]" rows="2"
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ $emergencyData['critical_subtitle'] ?? '' }}</textarea>
                        </div>
                    </div>

                    <div class="pt-2 space-y-3">
                        <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                            <div>
                                <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Daftar Tanda Kegawatan</h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">Tampil dalam kotak merah muda 2 kolom di kartu utama.</p>
                            </div>
                            <button type="button" @click="addCriticalItem()"
                                    class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer">
                                + Tambah Kondisi
                            </button>
                        </div>

                        <div class="space-y-2.5">
                            <template x-for="(item, idx) in criticalItems" :key="idx">
                                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[10.5px] font-extrabold text-rose-600 uppercase tracking-wider" x-text="'Kondisi #' + (idx + 1)"></span>
                                        <button type="button" @click="removeCriticalItem(idx)"
                                                class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-12 gap-2.5">
                                        <div class="md:col-span-5">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Judul Kondisi</label>
                                            <input type="text" :name="'emergency[critical_items][' + idx + '][title]'" x-model="item.title"
                                                   placeholder="Contoh: Nyeri Dada Hebat"
                                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none">
                                        </div>
                                        <div class="md:col-span-7">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Deskripsi Gejala</label>
                                            <input type="text" :name="'emergency[critical_items][' + idx + '][description]'" x-model="item.description"
                                                   placeholder="Contoh: Nyeri menekan, menjalar ke lengan/rahang, atau keringat dingin."
                                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 2: LAYANAN AMBULANS SIAGA --}}
            <div x-show="activeTab === 'ambulance'" x-cloak class="space-y-5 text-xs">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2.5">Kartu Layanan Ambulans Siaga</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Label Kecil Atas</label>
                            <input type="text" name="emergency[ambulance_badge]" value="{{ $emergencyData['ambulance_badge'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Kartu</label>
                            <input type="text" name="emergency[ambulance_title]" value="{{ $emergencyData['ambulance_title'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                            <textarea name="emergency[ambulance_desc]" rows="2"
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ $emergencyData['ambulance_desc'] ?? '' }}</textarea>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Label Jam Siaga</label>
                            <input type="text" name="emergency[ambulance_hours_label]" value="{{ $emergencyData['ambulance_hours_label'] ?? '' }}"
                                   placeholder="Siaga Setiap Hari"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Nilai Jam Siaga</label>
                            <input type="text" name="emergency[ambulance_hours_value]" value="{{ $emergencyData['ambulance_hours_value'] ?? '' }}"
                                   placeholder="24 Jam Non-Stop"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Teks Tombol Tautan Profil IGD</label>
                            <input type="text" name="emergency[ambulance_button_text]" value="{{ $emergencyData['ambulance_button_text'] ?? '' }}"
                                   placeholder="Profil IGD"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                    </div>

                    <div class="pt-2 space-y-3">
                        <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                            <div>
                                <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Poin Keunggulan Ambulans</h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">Daftar poin bercentang (✓) pada kartu Layanan Ambulans Siaga.</p>
                            </div>
                            <button type="button" @click="addAmbulanceFeature()"
                                    class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer">
                                + Tambah Poin
                            </button>
                        </div>

                        <div class="space-y-2">
                            <template x-for="(feat, idx) in ambulanceFeatures" :key="idx">
                                <div class="flex items-center gap-2">
                                    <input type="text" :name="'emergency[ambulance_features][' + idx + ']'" x-model="ambulanceFeatures[idx]"
                                           placeholder="Contoh: Dilengkapi monitor jantung, oksigen medis, dan perlengkapan resusitasi"
                                           class="flex-1 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:bg-white focus:ring-2 focus:ring-teal-600 outline-none">
                                    <button type="button" @click="removeAmbulanceFeature(idx)"
                                            class="px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition cursor-pointer">✕</button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 3: PROSEDUR RUJUKAN GAWAT DARURAT --}}
            <div x-show="activeTab === 'procedure'" x-cloak class="space-y-5 text-xs">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2.5">Bagian Prosedur Rujukan Gawat Darurat</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Label Kecil Atas</label>
                            <input type="text" name="emergency[procedure_badge]" value="{{ $emergencyData['procedure_badge'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Bagian</label>
                            <input type="text" name="emergency[procedure_title]" value="{{ $emergencyData['procedure_title'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Subjudul Kanan</label>
                            <input type="text" name="emergency[procedure_subtitle]" value="{{ $emergencyData['procedure_subtitle'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                    </div>

                    <div class="pt-2 space-y-3">
                        <div class="flex items-center justify-between border-t border-slate-100 pt-4">
                            <div>
                                <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Langkah Prosedur Rujukan</h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">Nomor urut (01, 02, 03, ...) dibuat otomatis mengikuti urutan daftar.</p>
                            </div>
                            <button type="button" @click="addProcedureStep()"
                                    class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer">
                                + Tambah Langkah
                            </button>
                        </div>

                        <div class="space-y-3">
                            <template x-for="(step, idx) in procedureSteps" :key="idx">
                                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold text-[#007b83]"
                                              x-text="'Langkah ' + String(idx + 1).padStart(2, '0')"></span>
                                        <button type="button" @click="removeProcedureStep(idx)"
                                                class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </div>
                                    <div class="space-y-2.5">
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Judul Langkah</label>
                                            <input type="text" :name="'emergency[procedure_steps][' + idx + '][title]'" x-model="step.title"
                                                   placeholder="Contoh: Stabilisasi Awal"
                                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Deskripsi Langkah</label>
                                            <textarea :name="'emergency[procedure_steps][' + idx + '][description]'" x-model="step.description" rows="2"
                                                      placeholder="Uraikan langkah yang perlu dilakukan pasien/keluarga/faskes..."
                                                      class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            {{-- STICKY SAVE BAR --}}
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-lg flex items-center justify-between gap-4 sticky bottom-4 z-20">
                <span class="text-xs text-slate-500">Perubahan langsung diterapkan ke halaman publik Rujukan Gawat Darurat.</span>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer shrink-0">
                    ✓ Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
