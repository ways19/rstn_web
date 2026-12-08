@php
    $docCards = collect($upgData['cards'] ?? [])->filter(fn ($c) => ($c['type'] ?? 'documents') === 'documents')->values();
    $categoryMap = collect($upgData['cards'] ?? [])->pluck('title', 'slug');
    $categoryColorMap = collect($upgData['cards'] ?? [])->pluck('color', 'slug');
    $initialTab = request('tab', 'documents');
    $docYears = $upgDocuments->pluck('year')->filter()->unique()->sortDesc()->values();

    $docsJson = $upgDocuments->map(function ($doc) use ($page, $categoryMap, $categoryColorMap) {
        return [
            'id' => $doc->id,
            'category_slug' => $doc->category_slug,
            'category_title' => $categoryMap[$doc->category_slug] ?? $doc->category_slug,
            'category_color' => $categoryColorMap[$doc->category_slug] ?? 'teal',
            'title' => $doc->title,
            'year' => $doc->year ? (string) $doc->year : '',
            'document_number' => $doc->document_number ?? '',
            'description' => $doc->description ?? '',
            'is_active' => (bool) $doc->is_active,
            'source_type' => $doc->external_url && !$doc->file_path ? 'link' : 'upload',
            'saved_source_type' => $doc->file_path ? 'upload' : ($doc->external_url ? 'link' : ''),
            'external_url' => $doc->external_url ?? '',
            'has_file' => !empty($doc->file_path),
            'file_name' => $doc->file_path ? basename($doc->file_path) : '',
            'file_path' => $doc->file_path ?? '',
            'preview_url' => $doc->embed_preview_url,
            'update_url' => route('admin.pages.upg-documents.update', [$page, $doc]),
            'delete_url' => route('admin.pages.upg-documents.destroy', [$page, $doc]),
        ];
    })->values();
@endphp

<x-layouts.admin :title="'Edit Halaman ' . $page->title">
    <div class="max-w-5xl space-y-5"
         x-data="{
             activeTab: @js(in_array($initialTab, ['documents', 'cards']) ? $initialTab : 'documents'),
             showAddForm: {{ $errors->any() ? 'true' : 'false' }},
             addSourceType: 'upload',
             editModalOpen: false,
             editingDoc: {
                 id: null,
                 category_slug: '',
                 title: '',
                 year: '',
                 document_number: '',
                 description: '',
                 source_type: 'upload',
                 saved_source_type: '',
                 external_url: '',
                 has_file: false,
                 file_name: '',
                 file_path: '',
                 preview_url: '',
                 is_active: true,
                 update_url: ''
             },
             openEditModal(doc) {
                 this.editingDoc = { ...doc };
                 this.editModalOpen = true;
             },
             closeEditModal() {
                 this.editModalOpen = false;
             },
             filterCategory: '',
             filterYear: '',
             searchQuery: '',
             perPage: 10,
             currentPage: 1,
             docs: @js($docsJson),
             cards: @js(array_values($upgData['cards'] ?? [])),
             init() {
                 this.$watch('filterCategory', () => { this.currentPage = 1; });
                 this.$watch('filterYear', () => { this.currentPage = 1; });
                 this.$watch('searchQuery', () => { this.currentPage = 1; });
             },
             get filteredDocs() {
                 const q = this.searchQuery.trim().toLowerCase();
                 return this.docs.filter(d => {
                     if (this.filterCategory && d.category_slug !== this.filterCategory) return false;
                     if (this.filterYear && d.year !== this.filterYear) return false;
                     if (q) {
                         const hay = (d.title + ' ' + d.document_number + ' ' + d.description).toLowerCase();
                         if (!hay.includes(q)) return false;
                     }
                     return true;
                 });
             },
             get totalPages() {
                 return Math.max(1, Math.ceil(this.filteredDocs.length / this.perPage));
             },
             get paginatedDocs() {
                 const start = (this.currentPage - 1) * this.perPage;
                 return this.filteredDocs.slice(start, start + this.perPage);
             },
             get pageRangeStart() {
                 if (this.filteredDocs.length === 0) return 0;
                 return ((this.currentPage - 1) * this.perPage) + 1;
             },
             get pageRangeEnd() {
                 return Math.min(this.currentPage * this.perPage, this.filteredDocs.length);
             },
             countByCategory(slug) {
                 if (!slug) return this.docs.length;
                 return this.docs.filter(d => d.category_slug === slug).length;
             },
             badgeClass(color) {
                 const map = {
                     blue: 'bg-blue-50 text-blue-700 border-blue-200/70',
                     amber: 'bg-amber-50 text-amber-700 border-amber-200/70',
                     rose: 'bg-rose-50 text-rose-700 border-rose-200/70',
                     teal: 'bg-teal-50 text-[#007b83] border-teal-200/70',
                 };
                 return map[color] || map.teal;
             },
             addCard() {
                 this.cards.push({
                     slug: '',
                     type: 'documents',
                     title: '',
                     description: '',
                     button_label: 'Buka Dokumen',
                     color: 'teal',
                 });
             },
             removeCard(i) {
                 this.cards.splice(i, 1);
             }
         }">

        {{-- HEADER --}}
        <x-admin.page-editor-header
            :title="'Edit Halaman ' . $page->title"
            subtitle="Unggah dokumen PDF UPG agar bisa dibaca langsung di web, dan atur kategori layanan Unit Pengendalian Gratifikasi."
            :public-url="route('aduan.upg')"
            :has-header-toggle="false"
        />

        {{-- BAR TAB + TOMBOL TAMBAH DOKUMEN --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-2xl bg-white border border-slate-200/90 shadow-2xs self-start">
                <button type="button" @click="activeTab = 'documents'"
                        :class="activeTab === 'documents' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Dokumen UPG</span>
                    <span :class="activeTab === 'documents' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="docs.length"></span>
                </button>
                <button type="button" @click="activeTab = 'cards'"
                        :class="activeTab === 'cards' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Pengaturan Halaman &amp; Kartu</span>
                    <span :class="activeTab === 'cards' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="cards.length"></span>
                </button>
            </div>

            <button type="button"
                    x-show="activeTab === 'documents'"
                    @click="showAddForm = !showAddForm"
                    :class="showAddForm ? 'bg-slate-800 hover:bg-slate-900 text-white' : 'bg-[#007b83] hover:bg-[#00555e] text-white'"
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold shadow-xs transition cursor-pointer self-start sm:self-auto">
                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="showAddForm ? 'rotate-45' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span x-text="showAddForm ? 'Tutup Form' : 'Tambah Dokumen'">Tambah Dokumen</span>
            </button>
        </div>

        {{-- TAB 1: DOKUMEN UPG --}}
        <div x-show="activeTab === 'documents'" class="space-y-5 text-xs">

            {{-- FORM COLLAPSIBLE: TAMBAH DOKUMEN UPG --}}
            <form x-show="showAddForm"
                  x-cloak
                  x-transition
                  style="display: none;"
                  action="{{ route('admin.pages.upg-documents.store', $page) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                @csrf
                <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-3.5">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">Tambah Dokumen UPG Baru</h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Unggah berkas PDF agar pengunjung dapat langsung membaca dokumen di dalam website tanpa keluar ke Google Drive.</p>
                    </div>
                    <button type="button" @click="showAddForm = false" class="text-xs font-semibold text-slate-400 hover:text-slate-600 cursor-pointer shrink-0">
                        Tutup ✕
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <div class="md:col-span-4">
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kategori UPG *</label>
                        <select name="category_slug" required
                                class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs outline-none focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/15 transition">
                            @foreach($docCards as $dc)
                                <option value="{{ $dc['slug'] }}">{{ $dc['title'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-6">
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Judul Dokumen *</label>
                        <input type="text" name="title" required placeholder="Contoh: Laporan Gratifikasi Semester I Tahun 2026"
                               class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs outline-none focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/15 transition">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tahun</label>
                        <input type="number" name="year" value="{{ date('Y') }}" min="2000" max="2100"
                               class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs outline-none focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/15 transition">
                    </div>

                    <div class="md:col-span-4">
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nomor Dokumen (Opsional)</label>
                        <input type="text" name="document_number" placeholder="Contoh: 445/UPG/2026"
                               class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs outline-none focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/15 transition">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Sumber Dokumen *</label>
                        <select name="source_type" x-model="addSourceType"
                                class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs outline-none focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/15 transition">
                            <option value="upload">Upload File PDF (Disarankan)</option>
                            <option value="link">Tautan File (Google Drive / PDF URL)</option>
                        </select>
                    </div>
                    <div class="md:col-span-4">
                        <template x-if="addSourceType === 'upload'">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">File PDF (Maks. 20 MB) *</label>
                                <input type="file" name="file" accept="application/pdf" required
                                       class="block w-full text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 border border-slate-200 rounded-xl bg-slate-50/70 p-1 cursor-pointer">
                            </div>
                        </template>
                        <template x-if="addSourceType === 'link'">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">URL File *</label>
                                <input type="url" name="external_url" required placeholder="https://drive.google.com/file/d/.../view"
                                       class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs outline-none focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/15 transition">
                            </div>
                        </template>
                    </div>

                    <div class="md:col-span-9">
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ringkasan / Keterangan Singkat</label>
                        <input type="text" name="description" placeholder="Keterangan singkat isi dokumen..."
                               class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs outline-none focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/15 transition">
                    </div>
                    <div class="md:col-span-3 flex items-end gap-2">
                        <input type="hidden" name="is_active" value="1">
                        <button type="submit"
                                class="w-full h-10 px-4 rounded-xl bg-[#007b83] hover:bg-[#00555e] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                            Simpan Dokumen
                        </button>
                    </div>
                </div>
            </form>

            {{-- DAFTAR DOKUMEN TERSIMPAN --}}
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
                {{-- Header & Filter Bar --}}
                <div class="px-6 py-4 border-b border-slate-100 space-y-3">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Daftar Dokumen</h2>
                            <p class="text-[11px] text-slate-400 mt-0.5">
                                Tampil langsung di halaman UPG.
                            </p>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            @if($docYears->count() > 1)
                                <select x-model="filterYear"
                                        class="h-9 px-3 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-xs font-semibold text-slate-700 outline-none focus:border-[#007b83] cursor-pointer shrink-0">
                                    <option value="">Semua Tahun</option>
                                    @foreach($docYears as $yr)
                                        <option value="{{ $yr }}">{{ $yr }}</option>
                                    @endforeach
                                </select>
                            @endif

                            <div class="relative w-52">
                                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <input type="text"
                                       x-model="searchQuery"
                                       placeholder="Cari judul dokumen..."
                                       class="w-full h-9 pl-8 pr-7 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-xs text-slate-800 outline-none focus:border-[#007b83] transition">
                                <button type="button" x-show="searchQuery" x-cloak @click="searchQuery = ''"
                                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs cursor-pointer">✕</button>
                            </div>
                        </div>
                    </div>

                    {{-- Filter Kategori (Pill Interaktif Penuh 1 Baris Tanpa Kepotong) --}}
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button type="button"
                                    @click="filterCategory = ''"
                                    :class="filterCategory === '' ? 'bg-slate-900 text-white border-transparent shadow-2xs' : 'bg-slate-50 text-slate-600 border-slate-200 hover:border-slate-300'"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-[11px] font-bold transition cursor-pointer whitespace-nowrap">
                                <span>Semua</span>
                                <span class="px-1.5 py-0.5 rounded-md text-[10px] bg-black/10" x-text="countByCategory('')"></span>
                            </button>
                            @foreach($docCards as $dc)
                                <button type="button"
                                        @click="filterCategory = @js($dc['slug'])"
                                        :class="filterCategory === @js($dc['slug']) ? 'bg-[#007b83] text-white border-transparent shadow-2xs' : 'bg-slate-50 text-slate-600 border-slate-200 hover:border-[#007b83]/40 hover:text-[#007b83]'"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-[11px] font-bold transition cursor-pointer whitespace-nowrap">
                                    <span>{{ $dc['title'] }}</span>
                                    <span class="px-1.5 py-0.5 rounded-md text-[10px] bg-black/10" x-text="countByCategory(@js($dc['slug']))"></span>
                                </button>
                            @endforeach
                        </div>

                        <button type="button"
                                x-show="filterCategory || filterYear || searchQuery"
                                x-cloak
                                @click="filterCategory = ''; filterYear = ''; searchQuery = '';"
                                class="text-[11px] font-bold text-rose-500 hover:text-rose-700 hover:underline cursor-pointer whitespace-nowrap">
                            Reset Filter ✕
                        </button>
                    </div>
                </div>

                @if($upgDocuments->isEmpty())
                    <div class="p-10 text-center text-xs text-slate-400">
                        Belum ada dokumen PDF yang diunggah di CMS. Klik tombol <strong>+ Tambah Dokumen</strong> di atas untuk mengunggah dokumen pertama.
                    </div>
                @else
                    <div class="w-full overflow-hidden">
                        <table class="w-full table-fixed divide-y divide-slate-100 text-left text-xs">
                            <colgroup>
                                <col class="w-auto">
                                <col style="width: 150px;">
                                <col style="width: 64px;">
                                <col style="width: 76px;">
                                <col style="width: 206px;">
                            </colgroup>
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider text-[10.5px] text-center">
                                <tr>
                                    <th class="px-4 py-3">Dokumen</th>
                                    <th class="px-2 py-3">Kategori</th>
                                    <th class="px-2 py-3">Tahun</th>
                                    <th class="px-2 py-3">Status</th>
                                    <th class="px-4 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <template x-for="doc in paginatedDocs" :key="doc.id">
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="pl-6 pr-3 py-3.5 align-middle">
                                            <div class="flex items-start gap-3 min-w-0">
                                                <div class="w-9 h-9 rounded-xl bg-teal-50 text-[#007b83] flex items-center justify-center shrink-0 mt-0.5 border border-teal-100/80">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 3v6h6M9 13h6M9 17h6"/>
                                                    </svg>
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <div class="font-bold text-slate-900 leading-snug line-clamp-2" x-text="doc.title"></div>
                                                    <div x-show="doc.document_number || doc.description" class="text-[11px] text-slate-400 truncate mt-0.5"
                                                         x-text="(doc.document_number ? 'No. ' + doc.document_number + (doc.description ? ' — ' : '') : '') + doc.description"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-2 py-3.5 align-middle text-center">
                                            <span :class="badgeClass(doc.category_color)"
                                                  class="inline-block max-w-full truncate px-2.5 py-0.5 rounded-full text-[10px] font-bold border"
                                                  :title="doc.category_title"
                                                  x-text="doc.category_title"></span>
                                        </td>
                                        <td class="px-2 py-3.5 align-middle text-center font-semibold text-slate-600" x-text="doc.year || '-'"></td>
                                        <td class="px-2 py-3.5 align-middle text-center">
                                            <span :class="doc.is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500'"
                                                  class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase"
                                                  x-text="doc.is_active ? 'Aktif' : 'Non-aktif'"></span>
                                        </td>
                                        <td class="pl-2 pr-6 py-3.5 align-middle text-right">
                                            <div class="inline-flex items-center justify-end gap-1.5">
                                                <template x-if="doc.preview_url">
                                                    <a :href="doc.preview_url" target="_blank"
                                                       class="inline-flex items-center justify-center px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-slate-700 hover:border-[#007b83] hover:text-[#007b83] font-bold text-[11px] shadow-2xs transition">
                                                        Pratinjau
                                                    </a>
                                                </template>
                                                <button type="button"
                                                        @click="openEditModal(doc)"
                                                        class="inline-flex items-center justify-center px-2.5 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white font-bold text-[11px] shadow-2xs transition cursor-pointer">
                                                    Edit
                                                </button>
                                                <form :action="doc.delete_url" method="POST" class="inline-block" onsubmit="return confirm('Hapus dokumen ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="inline-flex items-center justify-center px-2.5 py-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-600 hover:border-rose-600 text-rose-600 hover:text-white font-bold text-[11px] shadow-2xs transition cursor-pointer">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="filteredDocs.length === 0" x-cloak>
                                    <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                        Tidak ada dokumen yang cocok dengan filter atau pencarian.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- FOOTER PAGINATION --}}
                    <div class="px-6 py-3.5 border-t border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="text-[11px] text-slate-500">
                            Menampilkan <span class="font-bold text-slate-800" x-text="pageRangeStart"></span>–<span class="font-bold text-slate-800" x-text="pageRangeEnd"></span>
                            dari <span class="font-bold text-[#007b83]" x-text="filteredDocs.length"></span> dokumen
                        </div>

                        <div x-show="totalPages > 1" x-cloak class="inline-flex items-center gap-1 self-start sm:self-auto">
                            <button type="button"
                                    @click="if (currentPage > 1) currentPage--"
                                    :disabled="currentPage === 1"
                                    class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 disabled:opacity-40 text-[11px] font-bold transition cursor-pointer">
                                &lsaquo; Sebelumnya
                            </button>
                            <template x-for="p in totalPages" :key="p">
                                <button type="button"
                                        @click="currentPage = p"
                                        :class="currentPage === p ? 'bg-[#007b83] text-white border-[#007b83]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                                        class="w-7 h-7 rounded-lg border text-[11px] font-bold transition cursor-pointer"
                                        x-text="p"></button>
                            </template>
                            <button type="button"
                                    @click="if (currentPage < totalPages) currentPage++"
                                    :disabled="currentPage === totalPages"
                                    class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 disabled:opacity-40 text-[11px] font-bold transition cursor-pointer">
                                Berikutnya &rsaquo;
                            </button>
                        </div>
                    </div>
                @endif
            </div>
            {{-- MODAL EDIT DOKUMEN UPG --}}
            <div x-show="editModalOpen"
                 x-cloak
                 style="display: none;"
                 @keydown.escape.window="if (editModalOpen) closeEditModal()"
                 @click.self="closeEditModal()"
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs overflow-y-auto">
                <form :action="editingDoc.update_url"
                      method="POST"
                      enctype="multipart/form-data"
                      class="w-full max-w-2xl max-h-[90vh] flex flex-col bg-white rounded-3xl border border-slate-200 shadow-2xl overflow-hidden text-xs">
                    @csrf
                    @method('PUT')

                    <div class="shrink-0 px-6 py-3.5 border-b border-slate-100 flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Edit Dokumen UPG</h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">Perbarui informasi, status tampil, atau ganti berkas PDF dokumen.</p>
                        </div>
                        <button type="button" @click="closeEditModal()" class="text-slate-400 hover:text-slate-600 font-bold text-sm cursor-pointer">✕</button>
                    </div>

                    <div class="flex-1 overflow-y-auto p-5 grid grid-cols-1 md:grid-cols-12 gap-3.5">
                        <div class="md:col-span-5">
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kategori UPG *</label>
                            <select name="category_slug" x-model="editingDoc.category_slug" required
                                    class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs outline-none focus:border-[#007b83]">
                                @foreach($docCards as $dc)
                                    <option value="{{ $dc['slug'] }}">{{ $dc['title'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-5">
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nomor Dokumen</label>
                            <input type="text" name="document_number" x-model="editingDoc.document_number" placeholder="Opsional"
                                   class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs outline-none focus:border-[#007b83]">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tahun</label>
                            <input type="number" name="year" x-model="editingDoc.year" min="2000" max="2100"
                                   class="w-full h-10 px-3 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs outline-none focus:border-[#007b83]">
                        </div>

                        <div class="md:col-span-12">
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Judul Dokumen *</label>
                            <input type="text" name="title" x-model="editingDoc.title" required
                                   class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs outline-none focus:border-[#007b83]">
                        </div>

                        <div class="md:col-span-12">
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ringkasan / Keterangan</label>
                            <input type="text" name="description" x-model="editingDoc.description" placeholder="Keterangan singkat isi dokumen..."
                                   class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs outline-none focus:border-[#007b83]">
                        </div>

                        {{-- INFO SUMBER DOKUMEN TERSIMPAN SAAT INI --}}
                        <div class="md:col-span-12">
                            <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl border border-teal-200/80 bg-teal-50/50">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-white border border-teal-200/80 text-[#007b83] flex items-center justify-center shrink-0">
                                        <template x-if="editingDoc.saved_source_type === 'upload'">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 3v6h6M9 13h6M9 17h6"/>
                                            </svg>
                                        </template>
                                        <template x-if="editingDoc.saved_source_type !== 'upload'">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                                            </svg>
                                        </template>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Dokumen Tersimpan:</span>
                                            <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold bg-white text-[#007b83] border border-teal-200/80"
                                                  x-text="editingDoc.saved_source_type === 'upload' ? 'File PDF Lokal' : (editingDoc.saved_source_type === 'link' ? 'Tautan URL' : 'Belum Ada')"></span>
                                        </div>
                                        <template x-if="editingDoc.saved_source_type === 'upload'">
                                            <div class="text-[11px] font-semibold text-slate-800 truncate mt-0.5"
                                                 :title="editingDoc.file_path"
                                                 x-text="editingDoc.file_name"></div>
                                        </template>
                                        <template x-if="editingDoc.saved_source_type === 'link'">
                                            <div class="text-[11px] font-semibold text-slate-800 truncate mt-0.5"
                                                 :title="editingDoc.external_url"
                                                 x-text="editingDoc.external_url"></div>
                                        </template>
                                        <template x-if="!editingDoc.saved_source_type">
                                            <div class="text-[11px] text-slate-400 mt-0.5">Belum ada berkas atau tautan yang tersimpan.</div>
                                        </template>
                                    </div>
                                </div>

                                <template x-if="editingDoc.preview_url || editingDoc.external_url">
                                    <a :href="editingDoc.saved_source_type === 'link' ? editingDoc.external_url : editingDoc.preview_url"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-white hover:bg-[#007b83] text-[#007b83] hover:text-white border border-teal-200 font-bold text-[11px] transition shrink-0">
                                        <span>Buka Dokumen</span>
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 3h7v7m0-7L10 14M5 5v14h14v-5"/>
                                        </svg>
                                    </a>
                                </template>
                            </div>
                        </div>

                        <div class="md:col-span-5">
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Sumber Dokumen *</label>
                            <select name="source_type" x-model="editingDoc.source_type"
                                    class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs outline-none focus:border-[#007b83]">
                                <option value="upload">File PDF Lokal</option>
                                <option value="link">Tautan URL (Google Drive / PDF)</option>
                            </select>
                        </div>

                        <div class="md:col-span-7">
                            <template x-if="editingDoc.source_type === 'upload'">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ganti File PDF (Kosongkan jika tetap)</label>
                                    <input type="file" name="file" accept="application/pdf"
                                           class="block w-full text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 border border-slate-200 rounded-xl bg-slate-50/70 p-1 cursor-pointer">
                                </div>
                            </template>
                            <template x-if="editingDoc.source_type === 'link'">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">URL File *</label>
                                    <input type="url" name="external_url" x-model="editingDoc.external_url" required placeholder="https://drive.google.com/file/d/.../view"
                                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs outline-none focus:border-[#007b83]">
                                </div>
                            </template>
                        </div>

                        <div class="md:col-span-12">
                            <label class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" x-model="editingDoc.is_active"
                                       class="rounded border-slate-300 text-[#007b83] focus:ring-teal-600">
                                <span class="text-xs font-bold text-slate-700">Tampilkan dokumen ini di halaman publik (Aktif)</span>
                            </label>
                        </div>
                    </div>

                    <div class="shrink-0 px-6 py-3.5 border-t border-slate-100 bg-slate-50/60 flex items-center justify-end gap-2">
                        <button type="button" @click="closeEditModal()"
                                class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 font-bold text-xs transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2 rounded-xl bg-[#007b83] hover:bg-[#00555e] text-white font-bold text-xs shadow-xs transition cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- TAB 2: PENGATURAN HALAMAN & KARTU UPG --}}
        <form x-show="activeTab === 'cards'" action="{{ route('admin.pages.update', $page) }}" method="POST" class="space-y-5 text-xs">
            @csrf
            @method('PUT')
            <input type="hidden" name="upg_structured" value="1">
            <input type="hidden" name="slug" value="{{ $page->slug }}">
            <input type="hidden" name="category" value="{{ $page->category ?: 'Aduan' }}">
            <input type="hidden" name="content" value="{{ $page->content ?: 'UPG Structured Content' }}">

            {{-- INFORMASI HALAMAN --}}
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Halaman *</label>
                        <input type="text" name="title" value="{{ old('title', $page->title) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                    </div>
                    <div class="flex items-end">
                        <label class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer w-full">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $page->is_active))
                                   class="rounded border-slate-300 text-[#007b83] focus:ring-teal-600">
                            <span class="text-xs font-bold text-slate-700">Aktifkan halaman ini di website publik</span>
                        </label>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Pengantar</label>
                        <textarea name="upg[intro]" rows="2"
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ old('upg.intro', $upgData['intro'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- DAFTAR KARTU DOKUMEN & FORMULIR UPG --}}
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">Kartu Layanan &amp; Kategori UPG</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Setiap kartu otomatis membuka halaman internal di dalam website.</p>
                    </div>
                    <button type="button" @click="addCard()"
                            class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer self-start sm:self-auto">
                        + Tambah Kartu
                    </button>
                </div>

                <div class="space-y-4">
                    <template x-for="(card, idx) in cards" :key="idx">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                            <input type="hidden" :name="'upg[cards][' + idx + '][slug]'" x-model="card.slug">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500" x-text="'Kartu #' + (idx + 1)"></span>
                                <button type="button" @click="removeCard(idx)"
                                        class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] transition cursor-pointer">
                                    Hapus
                                </button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                                <div class="md:col-span-4">
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Judul Kartu *</label>
                                    <input type="text" :name="'upg[cards][' + idx + '][title]'" x-model="card.title" required
                                           placeholder="Contoh: Laporan Gratifikasi"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs outline-none focus:ring-2 focus:ring-teal-600">
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Tipe Halaman</label>
                                    <select :name="'upg[cards][' + idx + '][type]'" x-model="card.type"
                                            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs outline-none focus:ring-2 focus:ring-teal-600">
                                        <option value="documents">Daftar Dokumen</option>
                                        <option value="form">Formulir Pelaporan</option>
                                    </select>
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Label Tombol</label>
                                    <input type="text" :name="'upg[cards][' + idx + '][button_label]'" x-model="card.button_label"
                                           placeholder="Buka Dokumen / Isi Formulir"
                                           class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs outline-none focus:ring-2 focus:ring-teal-600">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Warna</label>
                                    <select :name="'upg[cards][' + idx + '][color]'" x-model="card.color"
                                            class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs outline-none focus:ring-2 focus:ring-teal-600">
                                        <option value="blue">Biru</option>
                                        <option value="teal">Teal</option>
                                        <option value="amber">Amber</option>
                                        <option value="rose">Merah</option>
                                    </select>
                                </div>
                                <div class="md:col-span-12">
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Deskripsi Singkat</label>
                                    <textarea :name="'upg[cards][' + idx + '][description]'" x-model="card.description" rows="2"
                                              placeholder="Penjelasan singkat mengenai dokumen atau formulir ini..."
                                              class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs outline-none focus:ring-2 focus:ring-teal-600"></textarea>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- ACTION BAR --}}
            <div class="flex items-center justify-end gap-3 pt-1">
                <a href="{{ route('admin.pages.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#00555e] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
