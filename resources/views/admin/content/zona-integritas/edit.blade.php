<x-layouts.admin title="Edit Halaman Zona Integritas">
    @php
        $documents = array_values($data['documents'] ?? []);
    @endphp

    <div class="max-w-5xl space-y-5"
         x-data="{
             activeTab: 'intro',
             activeDoc: 0
         }">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                    Edit Halaman Zona Integritas
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Kelola pengantar halaman, lima tab dokumen Zona Integritas, tautan Aduan, dan poster Komitmen Integritas.
                </p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('information.zona-integritas') }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-teal-200 bg-white text-[#007b83] hover:bg-teal-50 text-xs font-bold shadow-2xs transition">
                    <span>↗ Lihat di Web</span>
                </a>
                <a href="{{ route('admin.pages.index') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold shadow-2xs transition">
                    <span>← Kembali ke Daftar</span>
                </a>
            </div>
        </div>

        <form action="{{ route('admin.zona-integritas.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5 text-xs">
            @csrf
            @method('PUT')

            {{-- TAB NAVIGASI UTAMA --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-1.5 shadow-2xs grid grid-cols-2 gap-1.5">
                <button type="button" @click="activeTab = 'intro'"
                        :class="activeTab === 'intro' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3 py-2.5 rounded-xl text-xs font-bold transition cursor-pointer flex items-center justify-center gap-1.5">
                    <span>1. Pengantar Halaman</span>
                </button>
                <button type="button" @click="activeTab = 'documents'"
                        :class="activeTab === 'documents' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3 py-2.5 rounded-xl text-xs font-bold transition cursor-pointer flex items-center justify-center gap-1.5">
                    <span>2. Dokumen &amp; Tab Zona Integritas</span>
                    <span :class="activeTab === 'documents' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]">{{ count($documents) }}</span>
                </button>
            </div>

            {{-- TAB 1: PENGANTAR HALAMAN --}}
            <div x-show="activeTab === 'intro'" class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-sm font-extrabold text-slate-900">Pengantar Halaman</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Teks ini tampil pada bagian banner atas halaman publik Zona Integritas.</p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Pengantar *</label>
                        <input type="text" name="intro_title" value="{{ old('intro_title', $data['intro_title'] ?? '') }}" maxlength="255" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:ring-2 focus:ring-teal-600 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Pengantar *</label>
                        <textarea name="intro_desc" rows="3" maxlength="2000" required
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:ring-2 focus:ring-teal-600 outline-none">{{ old('intro_desc', $data['intro_desc'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- TAB 2: 5 DOKUMEN ZONA INTEGRITAS --}}
            <div x-show="activeTab === 'documents'" x-cloak class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
                {{-- Sub-tab Pemilih Dokumen --}}
                <div class="px-6 py-4 border-b border-slate-100 space-y-3">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">Kelola 5 Tab Dokumen Zona Integritas</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Pilih salah satu tab di bawah ini untuk mengatur judul, berkas PDF, tautan Aduan, atau poster.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach($documents as $idx => $doc)
                            <button type="button"
                                    @click="activeDoc = {{ $idx }}"
                                    :class="activeDoc === {{ $idx }} ? 'bg-[#007b83] text-white border-transparent shadow-2xs' : 'bg-slate-50 text-slate-600 border-slate-200 hover:border-[#007b83]/40 hover:text-[#007b83]'"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-[11px] font-bold transition cursor-pointer whitespace-nowrap">
                                <span :class="activeDoc === {{ $idx }} ? 'bg-white/20 text-white' : 'bg-slate-200/80 text-slate-600'"
                                      class="w-4 h-4 rounded-md inline-flex items-center justify-center text-[10px]">{{ $idx + 1 }}</span>
                                <span>{{ $doc['tab_label'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Form Per Dokumen --}}
                <div class="p-6">
                    @foreach($documents as $idx => $doc)
                        <div x-show="activeDoc === {{ $idx }}" @if($idx > 0) x-cloak @endif class="space-y-4">
                            <input type="hidden" name="documents[{{ $idx }}][key]" value="{{ $doc['key'] }}">
                            <input type="hidden" name="documents[{{ $idx }}][image]" value="{{ $doc['image'] ?? '' }}">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Tab *</label>
                                    <input type="text" name="documents[{{ $idx }}][tab_label]" value="{{ old("documents.$idx.tab_label", $doc['tab_label']) }}" maxlength="40" required
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:ring-2 focus:ring-teal-600 outline-none">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Dokumen *</label>
                                    <input type="text" name="documents[{{ $idx }}][title]" value="{{ old("documents.$idx.title", $doc['title']) }}" maxlength="255" required
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:ring-2 focus:ring-teal-600 outline-none">
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                                    <textarea name="documents[{{ $idx }}][description]" rows="2" maxlength="1000"
                                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:ring-2 focus:ring-teal-600 outline-none">{{ old("documents.$idx.description", $doc['description'] ?? '') }}</textarea>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">URL Google Drive atau Berkas Dokumen</label>
                                    <input type="text" name="documents[{{ $idx }}][document_url]" value="{{ old("documents.$idx.document_url", $doc['document_url'] ?? '') }}" maxlength="1000"
                                           placeholder="https://drive.google.com/file/d/.../view atau /storage/..."
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:ring-2 focus:ring-teal-600 outline-none">
                                    <p class="text-[11px] text-slate-400 mt-1">Unggah PDF di bawah ini jika ingin mengganti tautan dengan berkas lokal milik website.</p>
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Ganti atau Unggah File PDF</label>
                                    <input type="file" name="zi_files[{{ $idx }}][document_file]" accept="application/pdf,.pdf"
                                           class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-teal-50 file:px-3 file:py-1.5 file:font-bold file:text-[#007b83] hover:file:bg-teal-100 cursor-pointer">
                                </div>

                                @if(($doc['key'] ?? '') === 'komitmen-integritas')
                                    <div class="md:col-span-2 space-y-3 pt-2 border-t border-slate-100">
                                        <div>
                                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Poster Komitmen Integritas</label>
                                            <input type="file" name="zi_files[{{ $idx }}][image_file]" accept="image/jpeg,image/png,image/webp"
                                                   class="block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-teal-50 file:px-3 file:py-1.5 file:font-bold file:text-[#007b83] hover:file:bg-teal-100 cursor-pointer">
                                        </div>
                                        @if(!empty($doc['image_url']))
                                            <div class="flex flex-col sm:flex-row sm:items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-3">
                                                <img src="{{ $doc['image_url'] }}" alt="Poster Komitmen Integritas saat ini" class="max-h-32 w-auto rounded-lg object-contain">
                                                <label class="inline-flex items-center gap-2 text-xs font-bold text-rose-600 cursor-pointer">
                                                    <input type="checkbox" name="documents[{{ $idx }}][remove_image]" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                                    <span>Hapus poster saat ini</span>
                                                </label>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                <div>
                                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Label Tombol Aduan (Opsional)</label>
                                    <input type="text" name="documents[{{ $idx }}][action_label]" value="{{ old("documents.$idx.action_label", $doc['action_label'] ?? '') }}" maxlength="100"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:ring-2 focus:ring-teal-600 outline-none">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">URL Tujuan Tombol (Opsional)</label>
                                    <input type="text" name="documents[{{ $idx }}][action_url]" value="{{ old("documents.$idx.action_url", $doc['action_url_raw'] ?? '') }}" maxlength="1000" placeholder="/aduan/..."
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:ring-2 focus:ring-teal-600 outline-none">
                                </div>
                            </div>
                        </div>
                    @endforeach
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
