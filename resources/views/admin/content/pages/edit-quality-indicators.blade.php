<x-layouts.admin :title="'Edit Halaman ' . $page->title">
    <div class="max-w-5xl space-y-5"
         x-data="{
             showHeader: false,
             filterYear: 'all',
             searchItem: '',
             openIdx: null,
             items: @js(array_values(array_map(function ($it) {
                 $it['monthly_data_str'] = implode(', ', $it['monthly_data'] ?? []);
                 return $it;
             }, $qualityData['items'] ?? []))),
             addItem() {
                 this.items.unshift({
                     slug: '',
                     title: '',
                     year: '{{ date('Y') }}',
                     period: 'Januari – Desember {{ date('Y') }}',
                     target: '≥ 80%',
                     target_value: 80,
                     target_type: 'min',
                     achievement: '',
                     status: 'tercapai',
                     summary: '',
                     monthly_data_str: '',
                     image: '',
                     document_url: ''
                 });
                 this.filterYear = 'all';
                 this.searchItem = '';
                 this.openIdx = 0;
             },
             toggleItem(i) {
                 this.openIdx = this.openIdx === i ? null : i;
             },
             removeItem(i) {
                 if (confirm('Hapus indikator mutu ini dari daftar?')) {
                     this.items.splice(i, 1);
                     if (this.openIdx === i) this.openIdx = null;
                     else if (this.openIdx !== null && this.openIdx > i) this.openIdx--;
                 }
             },
             matchesItem(item) {
                 if (this.filterYear !== 'all' && String(item.year || '') !== this.filterYear) return false;
                 const q = this.searchItem.toLowerCase().trim();
                 if (!q) return true;
                 return (item.title || '').toLowerCase().includes(q) || String(item.year || '').includes(q);
             },
             get availableYears() {
                 const yrs = [...new Set(this.items.map(i => String(i.year || '')).filter(Boolean))];
                 return yrs.sort((a, b) => b.localeCompare(a));
             }
         }">

        {{-- HEADER --}}
        <x-admin.page-editor-header
            :title="'Edit Halaman ' . $page->title"
            subtitle="Klik salah satu indikator untuk membuka form edit, lalu simpan perubahan."
            :public-url="route('information.quality-indicators')"
        />

        <form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="quality_indicators_structured" value="1">
            <input type="hidden" name="slug" value="{{ $page->slug }}">
            <input type="hidden" name="category" value="{{ $page->category ?: 'Informasi' }}">
            <input type="hidden" name="content" value="{{ $page->content ?: 'Quality Indicators Structured Content' }}">

            {{-- PANEL HEADER & PENGANTAR (TERSEMBUNYI DEFAULT, BUKA LEWAT TOMBOL EDIT HEADER) --}}
            <x-admin.page-banner-fields :page="$page">
                <div class="md:col-span-2 pt-3 border-t border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Label Badge Atas</label>
                        <input type="text" name="quality[intro_badge]" value="{{ $qualityData['intro_badge'] ?? '' }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Pengantar</label>
                        <input type="text" name="quality[intro_title]" value="{{ $qualityData['intro_title'] ?? '' }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Pengantar</label>
                        <textarea name="quality[intro_desc]" rows="2"
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ $qualityData['intro_desc'] ?? '' }}</textarea>
                    </div>
                </div>
            </x-admin.page-banner-fields>

            {{-- DAFTAR CAPAIAN INDIKATOR MUTU (ACCORDION RINGKAS) --}}
            <div class="space-y-4 text-xs">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 space-y-4">
                    {{-- Toolbar Filter & Tambah --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3.5">
                        <div class="flex flex-wrap items-center gap-2 flex-1">
                            <input type="text" x-model="searchItem"
                                   placeholder="Cari nama indikator..."
                                   class="h-9 px-3.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-xs text-slate-700 outline-none focus:border-[#007b83] w-full sm:w-64">
                            <select x-model="filterYear"
                                    class="h-9 px-3 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 outline-none focus:border-[#007b83]">
                                <option value="all">Semua Tahun</option>
                                <template x-for="yr in availableYears" :key="yr">
                                    <option :value="yr" x-text="'Tahun ' + yr"></option>
                                </template>
                            </select>
                        </div>
                        <button type="button" @click="addItem()"
                                class="h-9 px-4 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white font-bold text-xs shadow-2xs transition cursor-pointer shrink-0">
                            + Tambah Indikator
                        </button>
                    </div>

                    {{-- Accordion Rows --}}
                    <div class="divide-y divide-slate-100 rounded-2xl border border-slate-200/80 overflow-hidden">
                        <template x-for="(item, idx) in items" :key="idx">
                            <div x-show="matchesItem(item)" class="bg-white">
                                {{-- Baris Ringkas (Selalu Tampil) --}}
                                <div @click="toggleItem(idx)"
                                     :class="openIdx === idx ? 'bg-teal-50/50' : 'hover:bg-slate-50/80'"
                                     class="px-4 py-3 flex items-center justify-between gap-3 cursor-pointer transition">
                                    <div class="flex items-center gap-3 min-w-0 flex-1">
                                        <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-extrabold flex items-center justify-center shrink-0"
                                              :class="openIdx === idx ? '!bg-[#007b83] !text-white' : ''"
                                              x-text="idx + 1"></span>

                                        <template x-if="item.image">
                                            <img :src="item.image" alt="" class="w-10 h-7 rounded-md object-contain bg-white border border-slate-200 shrink-0 hidden sm:block">
                                        </template>

                                        <div class="min-w-0 flex-1">
                                            <div class="font-bold text-slate-900 truncate" x-text="item.title || 'Indikator Baru (Belum diberi judul)'"></div>
                                            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-0.5 text-[11px] text-slate-500 mt-0.5">
                                                <span class="font-semibold text-[#007b83]" x-text="item.year"></span>
                                                <span>Target: <strong x-text="item.target || '-'"></strong></span>
                                                <span>Capaian: <strong class="text-slate-800" x-text="item.achievement || '-'"></strong></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        <span class="hidden sm:inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold"
                                              :class="item.status === 'evaluasi' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800'"
                                              x-text="item.status === 'evaluasi' ? 'Evaluasi' : 'Tercapai'"></span>
                                        <span class="px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-[11px] font-bold text-slate-600"
                                              x-text="openIdx === idx ? 'Tutup ▴' : 'Edit ▾'"></span>
                                        <button type="button" @click.stop="removeItem(idx)"
                                                class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </div>
                                </div>

                                {{-- Form Detail (Tampil hanya saat baris dibuka, tetap di DOM agar tersimpan semua) --}}
                                <div x-show="openIdx === idx"
                                     x-cloak
                                     style="display: none;"
                                     class="p-4 sm:p-5 bg-slate-50/70 border-t border-slate-100 space-y-3.5">
                                    <input type="hidden" :name="'quality[items][' + idx + '][slug]'" :value="item.slug || ''">

                                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                                        <div class="md:col-span-6">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nama Indikator Mutu *</label>
                                            <input type="text" :name="'quality[items][' + idx + '][title]'" x-model="item.title" required
                                                   placeholder="Contoh: Kepatuhan Kebersihan Tangan"
                                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none">
                                        </div>
                                        <div class="md:col-span-2">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Tahun *</label>
                                            <input type="text" :name="'quality[items][' + idx + '][year]'" x-model="item.year" required
                                                   placeholder="2025"
                                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                                        </div>
                                        <div class="md:col-span-4">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Periode Evaluasi</label>
                                            <input type="text" :name="'quality[items][' + idx + '][period]'" x-model="item.period"
                                                   placeholder="Januari – Desember 2025"
                                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                                        </div>

                                        <div class="md:col-span-4">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Target Standar</label>
                                            <input type="text" :name="'quality[items][' + idx + '][target]'" x-model="item.target"
                                                   placeholder="Contoh: ≥ 85%"
                                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                                        </div>
                                        <div class="md:col-span-4">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Realisasi / Capaian</label>
                                            <input type="text" :name="'quality[items][' + idx + '][achievement]'" x-model="item.achievement"
                                                   placeholder="Contoh: 94,05% (Des)"
                                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-[#007b83] focus:ring-2 focus:ring-teal-600 outline-none">
                                        </div>
                                        <div class="md:col-span-4">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Status Capaian</label>
                                            <select :name="'quality[items][' + idx + '][status]'" x-model="item.status"
                                                    class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none">
                                                <option value="tercapai">Tercapai</option>
                                                <option value="evaluasi">Dalam Evaluasi</option>
                                            </select>
                                        </div>

                                        <div class="md:col-span-12">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Ringkasan Analisis / Keterangan</label>
                                            <textarea :name="'quality[items][' + idx + '][summary]'" x-model="item.summary" rows="2"
                                                      placeholder="Jelaskan tren capaian, hasil evaluasi, dan tindak lanjut perbaikan..."
                                                      class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none"></textarea>
                                        </div>

                                        {{-- Upload Gambar Grafik --}}
                                        <div class="md:col-span-12 p-3 rounded-xl bg-white border border-slate-200/80 flex flex-col sm:flex-row items-start sm:items-center gap-3">
                                            <template x-if="item.image">
                                                <img :src="item.image" alt="Grafik" class="w-24 h-16 rounded-lg object-contain bg-slate-50 border border-slate-200 shrink-0">
                                            </template>
                                            <div class="flex-1 w-full grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                                <div>
                                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Upload Gambar Grafik / Infografis</label>
                                                    <input type="file" :name="'qi_images[' + idx + ']'" accept="image/jpeg,image/png,image/webp"
                                                           class="w-full text-[11px] text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-teal-50 file:text-[#007b83] cursor-pointer">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Atau URL Gambar Grafik</label>
                                                    <input type="text" :name="'quality[items][' + idx + '][image]'" x-model="item.image"
                                                           placeholder="Kosongkan untuk pakai grafik otomatis"
                                                           class="w-full px-2.5 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-[11px] outline-none focus:border-[#007b83]">
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Opsi Lanjutan Tersembunyi (Data Grafik Otomatis & Laporan PDF) --}}
                                        <div class="md:col-span-12">
                                            <details class="rounded-xl bg-white border border-slate-200/80 px-3.5 py-2.5">
                                                <summary class="text-[11px] font-bold text-slate-600 cursor-pointer select-none">
                                                    Opsi Lanjutan: Data Angka Bulanan &amp; File Laporan PDF (Opsional)
                                                </summary>
                                                <div class="pt-3 mt-2.5 border-t border-slate-100 grid grid-cols-1 md:grid-cols-12 gap-3">
                                                    <div class="md:col-span-8">
                                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Data Grafik Bulanan (Jan–Des, pisahkan koma)</label>
                                                        <input type="text" :name="'quality[items][' + idx + '][monthly_data_str]'" x-model="item.monthly_data_str"
                                                               placeholder="93.43, 93.54, 90.48, ..."
                                                               class="w-full px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-[11px] font-mono outline-none focus:border-[#007b83]">
                                                    </div>
                                                    <div class="md:col-span-4">
                                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Angka Target (%)</label>
                                                        <div class="flex items-center gap-1.5">
                                                            <input type="number" step="0.01" :name="'quality[items][' + idx + '][target_value]'" x-model="item.target_value"
                                                                   class="w-full px-2.5 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-[11px] outline-none focus:border-[#007b83]">
                                                            <select :name="'quality[items][' + idx + '][target_type]'" x-model="item.target_type"
                                                                    class="px-2 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-[11px] font-semibold outline-none">
                                                                <option value="min">≥ Min</option>
                                                                <option value="max">≤ Maks</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="md:col-span-6">
                                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Upload File Laporan PDF</label>
                                                        <input type="file" :name="'qi_documents[' + idx + ']'" accept=".pdf"
                                                               class="w-full text-[11px] text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-teal-50 file:text-[#007b83] cursor-pointer">
                                                    </div>
                                                    <div class="md:col-span-6">
                                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Atau Link Laporan PDF</label>
                                                        <input type="text" :name="'quality[items][' + idx + '][document_url]'" x-model="item.document_url"
                                                               placeholder="https://..."
                                                               class="w-full px-2.5 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-[11px] outline-none focus:border-[#007b83]">
                                                    </div>
                                                </div>
                                            </details>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- STICKY SAVE BAR --}}
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-lg flex items-center justify-between gap-4 sticky bottom-4 z-20">
                <span class="text-xs text-slate-500">Perubahan langsung diterapkan ke halaman publik Indikator Mutu.</span>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer shrink-0">
                    ✓ Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
