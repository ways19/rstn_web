<x-layouts.admin :title="$page->title ?: 'Tarif Rawat Inap'">
    <div
        class="max-w-6xl space-y-5"
        x-data="{
            showHeader: false,
            activeTab: 'rooms',
            rooms: @js(array_values($tariffData['rooms'] ?? [])),
            notes: @js(array_values($tariffData['notes'] ?? [])),
            addRoom() {
                this.rooms.push({
                    class_name: '',
                    category: 'reguler',
                    facilities: '',
                    capacity: '1 Kamar, kapasitas 1 orang',
                    bed_count: '',
                    tariff_display: 'Rp. ',
                    tariff_note: ''
                });
            },
            removeRoom(idx) {
                this.rooms.splice(idx, 1);
            },
            moveRoomUp(idx) {
                if (idx <= 0) return;
                const item = this.rooms.splice(idx, 1)[0];
                this.rooms.splice(idx - 1, 0, item);
            },
            moveRoomDown(idx) {
                if (idx >= this.rooms.length - 1) return;
                const item = this.rooms.splice(idx, 1)[0];
                this.rooms.splice(idx + 1, 0, item);
            },
            addNote() {
                this.notes.push('');
            },
            removeNote(idx) {
                this.notes.splice(idx, 1);
            }
        }"
    >

        {{-- HEADER --}}
        <x-admin.page-editor-header
            :title="$page->title ?: 'Tarif Rawat Inap'"
            subtitle="Kelola daftar tarif kamar rawat inap, fasilitas, kapasitas, jumlah tempat tidur, serta catatan pengecualian tarif."
            :public-url="route('information.inpatient-tariff')"
            :show-back="false"
        />

        <form action="{{ route('admin.inpatient-tariff.update') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="inpatient_tariff_structured" value="1">
            <input type="hidden" name="slug" value="{{ $page->slug }}">
            <input type="hidden" name="category" value="{{ $page->category ?: 'Informasi' }}">
            <input type="hidden" name="content" value="{{ $page->content ?: 'Inpatient Tariff Structured Content' }}">

            <x-admin.page-banner-fields :page="$page" />

            {{-- TAB NAVIGASI RINGKAS --}}
            <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-2xl bg-white border border-slate-200/90 shadow-2xs">
                <button
                    type="button"
                    @click="activeTab = 'rooms'"
                    :class="activeTab === 'rooms' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5"
                >
                    <span>Daftar Tarif Kamar</span>
                    <span
                        :class="activeTab === 'rooms' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                        class="px-1.5 py-0.5 rounded-full text-[10px]"
                        x-text="rooms.length"
                    ></span>
                </button>
                <button
                    type="button"
                    @click="activeTab = 'notes'"
                    :class="activeTab === 'notes' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5"
                >
                    <span>Catatan &amp; Kontak</span>
                    <span
                        :class="activeTab === 'notes' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                        class="px-1.5 py-0.5 rounded-full text-[10px]"
                        x-text="notes.length"
                    ></span>
                </button>
            </div>

            {{-- TAB 1: DAFTAR TARIF KAMAR --}}
            <div x-show="activeTab === 'rooms'" class="space-y-5 text-xs">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Daftar Kelas, Fasilitas &amp; Tarif Kamar</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Kelola baris kelas perawatan, fasilitas, kapasitas, jumlah TT, dan tarif kamar per hari.</p>
                        </div>
                        <button
                            type="button"
                            @click="addRoom()"
                            class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer self-start sm:self-auto shrink-0"
                        >
                            + Tambah Baris Kelas
                        </button>
                    </div>

                    {{-- REPEATER BARIS TARIF --}}
                    <div class="space-y-3">
                        <template x-for="(room, idx) in rooms" :key="idx">
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                                <div class="flex items-center justify-between gap-2 pb-2 border-b border-slate-200/70">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-lg bg-[#007b83] text-white text-[11px] font-bold flex items-center justify-center" x-text="idx + 1"></span>
                                        <span class="font-bold text-slate-800 text-xs" x-text="room.class_name || 'Baris Kelas Baru'"></span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            @click="moveRoomUp(idx)"
                                            :disabled="idx === 0"
                                            class="px-2 py-1 rounded-lg bg-white hover:bg-slate-100 disabled:opacity-40 text-slate-600 border border-slate-200 text-[11px] font-bold transition cursor-pointer"
                                            title="Pindah ke atas"
                                        >
                                            ↑
                                        </button>
                                        <button
                                            type="button"
                                            @click="moveRoomDown(idx)"
                                            :disabled="idx === rooms.length - 1"
                                            class="px-2 py-1 rounded-lg bg-white hover:bg-slate-100 disabled:opacity-40 text-slate-600 border border-slate-200 text-[11px] font-bold transition cursor-pointer"
                                            title="Pindah ke bawah"
                                        >
                                            ↓
                                        </button>
                                        <button
                                            type="button"
                                            @click="removeRoom(idx)"
                                            class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] transition cursor-pointer"
                                            title="Hapus baris"
                                        >
                                            Hapus
                                        </button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                                    <div class="md:col-span-5">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nama Kelas &amp; Ruangan</label>
                                        <input
                                            type="text"
                                            :name="'tariff[rooms][' + idx + '][class_name]'"
                                            x-model="room.class_name"
                                            placeholder="Contoh: KELAS III (KENARI)"
                                            class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-teal-600 outline-none"
                                        >
                                    </div>

                                    <div class="md:col-span-3">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Kategori Filter</label>
                                        <select
                                            :name="'tariff[rooms][' + idx + '][category]'"
                                            x-model="room.category"
                                            class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none"
                                        >
                                            @foreach($categories as $catKey => $catLabel)
                                                <option value="{{ $catKey }}">{{ $catLabel }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tarif / Hari</label>
                                        <input
                                            type="text"
                                            :name="'tariff[rooms][' + idx + '][tariff_display]'"
                                            x-model="room.tariff_display"
                                            placeholder="Rp. 126.000"
                                            class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-[#007b83] focus:ring-2 focus:ring-teal-600 outline-none"
                                        >
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Ket. Tarif (Opsional)</label>
                                        <input
                                            type="text"
                                            :name="'tariff[rooms][' + idx + '][tariff_note]'"
                                            x-model="room.tariff_note"
                                            placeholder="(non kelas)"
                                            class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none"
                                        >
                                    </div>

                                    <div class="md:col-span-7">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Fasilitas (pisahkan dengan koma)</label>
                                        <textarea
                                            rows="2"
                                            :name="'tariff[rooms][' + idx + '][facilities]'"
                                            x-model="room.facilities"
                                            placeholder="Tempat Tidur, Bed Set Cabinet, AC, Kamar Mandi Dalam"
                                            class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none"
                                        ></textarea>
                                    </div>

                                    <div class="md:col-span-3">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Kapasitas Kamar</label>
                                        <input
                                            type="text"
                                            :name="'tariff[rooms][' + idx + '][capacity]'"
                                            x-model="room.capacity"
                                            placeholder="1 Kamar, kapasitas 2 orang"
                                            class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none"
                                        >
                                    </div>

                                    <div class="md:col-span-2">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Jumlah TT</label>
                                        <input
                                            type="text"
                                            :name="'tariff[rooms][' + idx + '][bed_count]'"
                                            x-model="room.bed_count"
                                            placeholder="22 TT"
                                            class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none"
                                        >
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="pt-1 flex justify-end">
                        <button
                            type="button"
                            @click="addRoom()"
                            class="px-4 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer"
                        >
                            + Tambah Baris Kelas
                        </button>
                    </div>
                </div>
            </div>

            {{-- TAB 2: CATATAN & KONTAK --}}
            <div x-show="activeTab === 'notes'" x-cloak class="space-y-5 text-xs">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Catatan Pengecualian Tarif</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Daftar komponen layanan yang belum termasuk dalam tarif kamar per hari.</p>
                        </div>
                        <button
                            type="button"
                            @click="addNote()"
                            class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer self-start sm:self-auto"
                        >
                            + Tambah Catatan
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Kotak Catatan</label>
                            <input
                                type="text"
                                name="tariff[notes_title]"
                                value="{{ $tariffData['notes_title'] ?? '' }}"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none"
                            >
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Keterangan Regulasi / Disclaimer</label>
                            <input
                                type="text"
                                name="tariff[effective_note]"
                                value="{{ $tariffData['effective_note'] ?? '' }}"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none"
                            >
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        <template x-for="(note, idx) in notes" :key="idx">
                            <div class="flex items-center gap-2.5 p-2.5 rounded-2xl bg-slate-50 border border-slate-200/80">
                                <span class="w-6 h-6 rounded-full bg-amber-100 text-amber-800 font-bold text-[11px] flex items-center justify-center shrink-0" x-text="idx + 1"></span>
                                <input
                                    type="text"
                                    :name="'tariff[notes][' + idx + ']'"
                                    x-model="notes[idx]"
                                    placeholder="Contoh: Visit Dokter dan Pemeriksaan"
                                    class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none"
                                >
                                <button
                                    type="button"
                                    @click="removeNote(idx)"
                                    class="px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition cursor-pointer shrink-0"
                                >
                                    ✕
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-3">
                    <h2 class="text-sm font-extrabold text-slate-900">Kartu Bantuan / Pertanyaan Bawah</h2>
                    <p class="text-[11px] text-slate-400">Nomor WhatsApp dan telepon otomatis mengikuti data dari menu <strong>Pengaturan Umum RS</strong>.</p>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Kartu</label>
                        <input
                            type="text"
                            name="tariff[contact_title]"
                            value="{{ $tariffData['contact_title'] ?? '' }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none"
                        >
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Kartu</label>
                        <textarea
                            name="tariff[contact_text]"
                            rows="2"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none"
                        >{{ $tariffData['contact_text'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            {{-- STICKY SAVE BAR --}}
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-lg flex items-center justify-between gap-4 sticky bottom-4 z-20">
                <span class="text-xs text-slate-500">Perubahan langsung diterapkan ke halaman publik <strong>Tarif Rawat Inap</strong>.</span>
                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer shrink-0"
                >
                    ✓ Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
