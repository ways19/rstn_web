@php
    $docCards = collect($upgData['cards'] ?? [])->filter(fn ($c) => ($c['type'] ?? 'documents') === 'documents')->values();
    $categoryMap = collect($upgData['cards'] ?? [])->pluck('title', 'slug');
    $initialTab = request('tab', 'documents');
@endphp

<x-layouts.admin :title="'Edit Halaman ' . $page->title">
    <div class="max-w-5xl space-y-5"
         x-data="{
             activeTab: @js(in_array($initialTab, ['documents', 'cards']) ? $initialTab : 'documents'),
             filterCategory: '',
             addSourceType: 'upload',
             cards: @js(array_values($upgData['cards'] ?? [])),
             addCard() {
                 this.cards.push({
                     slug: '',
                     type: 'documents',
                     title: '',
                     description: '',
                     button_label: 'Buka Dokumen',
                     url: '',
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

        {{-- TAB NAVIGASI RINGKAS --}}
        <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-2xl bg-white border border-slate-200/90 shadow-2xs">
            <button type="button" @click="activeTab = 'documents'"
                    :class="activeTab === 'documents' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                <span>Dokumen UPG</span>
                <span :class="activeTab === 'documents' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                      class="px-1.5 py-0.5 rounded-full text-[10px]">{{ $upgDocuments->count() }}</span>
            </button>
            <button type="button" @click="activeTab = 'cards'"
                    :class="activeTab === 'cards' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                <span>Pengaturan Halaman &amp; Kartu</span>
                <span :class="activeTab === 'cards' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                      class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="cards.length"></span>
            </button>
        </div>

        {{-- TAB 1: DOKUMEN UPG --}}
        <div x-show="activeTab === 'documents'" class="space-y-5 text-xs">
            {{-- FORM TAMBAH DOKUMEN --}}
            <form action="{{ route('admin.pages.upg-documents.store', $page) }}" method="POST" enctype="multipart/form-data"
                  class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                @csrf
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-sm font-extrabold text-slate-900">+ Tambah Dokumen UPG</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Unggah berkas PDF agar pengunjung dapat langsung membaca dokumen di dalam website tanpa keluar ke Google Drive.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <div class="md:col-span-4">
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori UPG *</label>
                        <select name="category_slug" required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-xs outline-none focus:ring-2 focus:ring-teal-600">
                            @foreach($docCards as $dc)
                                <option value="{{ $dc['slug'] }}">{{ $dc['title'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-5">
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Dokumen *</label>
                        <input type="text" name="title" required placeholder="Contoh: Laporan Gratifikasi Semester I Tahun 2026"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs outline-none focus:ring-2 focus:ring-teal-600">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Tahun</label>
                        <input type="number" name="year" value="{{ date('Y') }}" min="2000" max="2100"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs outline-none focus:ring-2 focus:ring-teal-600">
                    </div>

                    <div class="md:col-span-4">
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Nomor Dokumen (Opsional)</label>
                        <input type="text" name="document_number" placeholder="Contoh: 445/UPG/2026"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs outline-none focus:ring-2 focus:ring-teal-600">
                    </div>
                    <div class="md:col-span-4">
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Sumber Dokumen *</label>
                        <select name="source_type" x-model="addSourceType"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-xs outline-none focus:ring-2 focus:ring-teal-600">
                            <option value="upload">Upload File PDF (Disarankan)</option>
                            <option value="link">Tautan File (Google Drive / PDF URL)</option>
                        </select>
                    </div>
                    <div class="md:col-span-4">
                        <template x-if="addSourceType === 'upload'">
                            <div>
                                <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">File PDF (Maks. 20 MB) *</label>
                                <input type="file" name="file" accept="application/pdf" required
                                       class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-slate-50">
                            </div>
                        </template>
                        <template x-if="addSourceType === 'link'">
                            <div>
                                <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">URL File *</label>
                                <input type="url" name="external_url" required placeholder="https://drive.google.com/file/d/.../view"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs outline-none focus:ring-2 focus:ring-teal-600">
                            </div>
                        </template>
                    </div>

                    <div class="md:col-span-9">
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Ringkasan / Keterangan Singkat</label>
                        <input type="text" name="description" placeholder="Keterangan singkat isi dokumen..."
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs outline-none focus:ring-2 focus:ring-teal-600">
                    </div>
                    <div class="md:col-span-3 flex items-end">
                        <input type="hidden" name="is_active" value="1">
                        <button type="submit"
                                class="w-full px-4 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#00555e] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                            + Simpan Dokumen
                        </button>
                    </div>
                </div>
            </form>

            {{-- DAFTAR DOKUMEN UPG --}}
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">Daftar Dokumen Tersimpan</h2>
                        <p class="text-xs text-slate-400">Dokumen ini tampil langsung di halaman kategori UPG dan dapat dibaca di dalam web.</p>
                    </div>
                    <select x-model="filterCategory"
                            class="h-9 rounded-xl border border-slate-200 bg-white px-3 text-xs text-slate-700 outline-none focus:border-[#007b83]">
                        <option value="">Semua Kategori</option>
                        @foreach($docCards as $dc)
                            <option value="{{ $dc['slug'] }}">{{ $dc['title'] }}</option>
                        @endforeach
                    </select>
                </div>

                @if($upgDocuments->isEmpty())
                    <div class="p-8 text-center text-xs text-slate-400">
                        Belum ada dokumen PDF yang diunggah di CMS. Saat ini halaman publik otomatis menampilkan isi folder Google Drive yang tersemat di dalam web.
                    </div>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($upgDocuments as $doc)
                            <div x-show="filterCategory === '' || filterCategory === '{{ $doc->category_slug }}'"
                                 class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/70 transition">
                                <div class="min-w-0 space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-teal-50 text-[#007b83]">
                                            {{ $categoryMap[$doc->category_slug] ?? $doc->category_slug }}
                                        </span>
                                        @if($doc->year)
                                            <span class="text-[11px] font-bold text-slate-500">{{ $doc->year }}</span>
                                        @endif
                                        @if($doc->document_number)
                                            <span class="text-[11px] text-slate-400">No. {{ $doc->document_number }}</span>
                                        @endif
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $doc->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $doc->is_active ? 'Aktif' : 'Non-aktif' }}
                                        </span>
                                    </div>
                                    <div class="font-bold text-slate-900">{{ $doc->title }}</div>
                                    @if($doc->description)
                                        <div class="text-[11px] text-slate-500">{{ $doc->description }}</div>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    @if($doc->embed_preview_url)
                                        <a href="{{ $doc->embed_preview_url }}" target="_blank"
                                           class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-slate-700 hover:border-[#007b83] hover:text-[#007b83] font-bold text-[11px] transition">
                                            Pratinjau
                                        </a>
                                    @endif
                                    <form action="{{ route('admin.pages.upg-documents.destroy', [$page, $doc]) }}" method="POST"
                                          onsubmit="return confirm('Hapus dokumen ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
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
                        <p class="text-xs text-slate-400 mt-0.5">Setiap kartu otomatis membuka halaman internal di dalam website. URL Google Drive / Form opsional akan disematkan langsung di halaman tersebut.</p>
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
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Tautan Sematan Opsional (Folder Google Drive / Google Form — kosongkan jika hanya pakai PDF dari CMS)</label>
                                    <input type="url" :name="'upg[cards][' + idx + '][url]'" x-model="card.url"
                                           placeholder="https://drive.google.com/drive/folders/... atau https://docs.google.com/forms/..."
                                           class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs outline-none focus:ring-2 focus:ring-teal-600">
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
