<x-layouts.admin :title="$isEdit ? 'Edit Arsip SI PUTRI' : 'Tambah Arsip SI PUTRI'">
    <div class="max-w-3xl space-y-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                    {{ $isEdit ? 'Edit Dokumen Arsip SI PUTRI' : 'Tambah Dokumen Arsip SI PUTRI' }}
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Unggah file PDF/dokumen langsung atau tempelkan link dokumen (misalnya Google Drive).
                </p>
            </div>
            <a href="{{ route('admin.siputri.index') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 transition">
                &larr; Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                <p class="font-bold">Periksa kembali isian berikut:</p>
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ $isEdit ? route('admin.siputri.update', $archive) : route('admin.siputri.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-6 shadow-2xs space-y-5">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <!-- Judul -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                    Judul Dokumen Arsip <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title', $archive->title) }}" required
                       placeholder="Contoh: SPO Penerimaan Pasien Baru Rawat Inap"
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#007b83] focus:bg-white">
            </div>

            <!-- Kategori & Nomor Dokumen -->
            @php
                $currentCategory = old('category', $archive->category);
                $isCustomCategory = $currentCategory !== '' && $currentCategory !== null && ! $categories->contains($currentCategory);
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div x-data="{
                    selected: @js($isCustomCategory ? '__custom__' : ($currentCategory ?: '')),
                    customValue: @js($isCustomCategory ? $currentCategory : ''),
                    get finalValue() {
                        return this.selected === '__custom__' ? this.customValue : this.selected;
                    }
                }">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                        Kategori Arsip <span class="text-rose-500">*</span>
                    </label>
                    <input type="hidden" name="category" :value="finalValue">
                    <select x-model="selected"
                            required
                            class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#007b83] focus:bg-white">
                        <option value="" disabled>-- Pilih Kategori Arsip --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                        <option value="__custom__">+ Tambah Kategori Baru...</option>
                    </select>

                    <div x-show="selected === '__custom__'" x-transition class="mt-2" style="display: none;">
                        <input type="text"
                               x-model="customValue"
                               :required="selected === '__custom__'"
                               placeholder="Ketik nama kategori baru (misal: Panduan, Pedoman)..."
                               class="w-full px-3.5 py-2 text-sm rounded-xl border border-[#007b83]/50 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#007b83]">
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Pilih kategori yang tersedia atau pilih "+ Tambah Kategori Baru...".</p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                        Nomor Dokumen / SK / SPO <span class="text-slate-400 font-normal">(opsional)</span>
                    </label>
                    <input type="text" name="document_number" value="{{ old('document_number', $archive->document_number) }}"
                           placeholder="Contoh: 445/123/SPO/2026"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#007b83] focus:bg-white">
                </div>
            </div>

            <!-- Unit, Tahun, Tanggal -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                        Unit / Instalasi <span class="text-slate-400 font-normal">(opsional)</span>
                    </label>
                    <input type="text" name="unit" value="{{ old('unit', $archive->unit) }}"
                           placeholder="Contoh: IGD, Farmasi, Manajemen"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#007b83] focus:bg-white">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                        Tahun
                    </label>
                    <input type="number" name="year" value="{{ old('year', $archive->year) }}" min="1990" max="2100"
                           placeholder="2026"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#007b83] focus:bg-white">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                        Tanggal Penetapan <span class="text-slate-400 font-normal">(opsional)</span>
                    </label>
                    <input type="date" name="published_date"
                           value="{{ old('published_date', $archive->published_date ? $archive->published_date->format('Y-m-d') : '') }}"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#007b83] focus:bg-white">
                </div>
            </div>

            <!-- Keterangan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                    Keterangan Singkat <span class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <textarea name="description" rows="3"
                          placeholder="Ringkasan isi atau ruang lingkup dokumen arsip..."
                          class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#007b83] focus:bg-white">{{ old('description', $archive->description) }}</textarea>
            </div>

            <!-- File Upload & Link Eksternal -->
            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                        Upload File Dokumen (PDF / DOC / DOCX / XLS — Maks. 5 MB)
                    </label>
                    <input type="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx"
                           class="w-full text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#007b83] file:text-white hover:file:bg-[#005b64] cursor-pointer">

                    @if($isEdit && $archive->hasLocalFile())
                        <div class="mt-2 flex items-center justify-between gap-3 text-xs bg-white dark:bg-slate-900 px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700">
                            <a href="{{ route('siputri.preview', $archive) }}" target="_blank" class="text-[#007b83] font-semibold hover:underline truncate">
                                Lihat file tersimpan ({{ basename($archive->file_path) }})
                            </a>
                            <label class="inline-flex items-center gap-1.5 text-rose-600 font-semibold cursor-pointer shrink-0">
                                <input type="checkbox" name="remove_file" value="1" class="rounded border-rose-300 text-rose-600">
                                <span>Hapus file</span>
                            </label>
                        </div>
                    @endif
                </div>

                <div class="border-t border-slate-200 dark:border-slate-700 pt-3">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                        Atau Tempel Link Dokumen (Google Drive / URL PDF)
                    </label>
                    <input type="url" name="external_url" value="{{ old('external_url', $archive->external_url) }}"
                           placeholder="https://drive.google.com/file/d/..."
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#007b83]">
                    <p class="text-[11px] text-slate-400 mt-1">Jika file diupload langsung, file lokal akan diprioritaskan. Link Google Drive otomatis mendukung mode baca & unduh.</p>
                </div>
            </div>

            <!-- Status Aktif -->
            <div class="flex items-center justify-between pt-2">
                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1"
                           @checked(old('is_active', $archive->is_active ?? true))
                           class="w-4 h-4 rounded border-slate-300 text-[#007b83] focus:ring-[#007b83]">
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-200">Tampilkan di halaman publik SI PUTRI</span>
                </label>

                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs sm:text-sm font-bold shadow transition cursor-pointer">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Arsip' }}
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
