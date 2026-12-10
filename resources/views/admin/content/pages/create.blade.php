<x-layouts.admin title="Tambah Halaman Baru — Admin">
    <div class="space-y-6" x-data="{
        title: '{{ old('title', '') }}',
        slug: '{{ old('slug', '') }}',
        slugEdited: false,
        slugify(text) {
            return text.toString().toLowerCase().trim()
                .replace(/\s+/g, '-')
                .replace(/[^\w\-]+/g, '')
                .replace(/\-\-+/g, '-')
                .replace(/^-+/, '')
                .replace(/-+$/, '');
        }
    }">
        <!-- Header Page -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white tracking-tight">Tambah Halaman
                    Baru</h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Buat halaman konten baru yang
                    nantinya dapat ditautkan di menu atau tab referensi.</p>
            </div>
            <a href="{{ route('admin.pages.index') }}"
                class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 transition">
                &larr; Kembali ke Daftar
            </a>
        </div>

        <!-- Form Card -->
        <div
            class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 shadow-sm">
            <form action="{{ route('admin.pages.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label
                            class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2">Judul
                            Halaman *</label>
                        <input type="text" name="title" x-model="title"
                            @input="if(!slugEdited) slug = slugify(title)" required
                            placeholder="Contoh: Maklumat Standar Pelayanan"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-[#0e9384] focus:outline-none">
                    </div>

                    <div>
                        <label
                            class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2">Kategori
                            *</label>
                        <input type="text" name="category" list="categoryList"
                            value="{{ old('category', 'Profil') }}" required placeholder="Pilih / ketik kategori..."
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-[#0e9384] focus:outline-none">
                        <datalist id="categoryList">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">
                            @endforeach
                            <option value="Profil">
                            <option value="PPID">
                            <option value="Layanan">
                            <option value="Informasi">
                        </datalist>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label
                            class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Slug
                            URL (Otomatis / Kustom) *</label>
                        <span class="text-[11px] text-teal-600 font-semibold">⚡ Auto-slug live</span>
                    </div>
                    <input type="text" name="slug" x-model="slug" @input="slugEdited = true"
                        placeholder="maklumat-standar-pelayanan"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 text-xs sm:text-sm font-mono focus:ring-2 focus:ring-[#0e9384] focus:outline-none">
                </div>

                <!-- Summernote Visual WYSIWYG Editor -->
                <div>
                    <label
                        class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2">Isi
                        Konten Halaman (Editor Visual) *</label>
                    <div class="summernote-wrapper">
                        <textarea id="summernote" name="content">{!! old('content', '<p>Tuliskan konten halaman di sini...</p>') !!}</textarea>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t border-slate-100 dark:border-slate-800">
                    <label
                        class="flex items-center space-x-2 text-xs font-semibold text-slate-700 dark:text-slate-300 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked
                            class="rounded text-[#0e9384] focus:ring-[#0e9384]">
                        <span>Publikasikan Halaman Ini (Status Aktif)</span>
                    </label>

                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl font-bold text-xs sm:text-sm text-white bg-[#0e9384] hover:bg-[#0b7a6d] shadow-md transition cursor-pointer flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        <span>Simpan Halaman</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
        <style>
            .note-editor.note-frame {
                border: 1px solid #e2e8f0 !important;
                border-radius: 1rem !important;
                overflow: hidden;
            }

            .dark .note-editor.note-frame {
                border-color: #334155 !important;
            }

            .note-toolbar {
                background: #f8fafc !important;
                border-bottom: 1px solid #e2e8f0 !important;
                padding: 8px !important;
            }

            .dark .note-toolbar {
                background: #1e293b !important;
                border-bottom-color: #334155 !important;
            }

            .note-editable {
                min-height: 380px !important;
                padding: 20px !important;
                font-family: inherit !important;
                font-size: 14px !important;
                line-height: 1.7 !important;
            }

            .dark .note-editable {
                background-color: #0f172a !important;
                color: #f1f5f9 !important;
            }
        </style>
    @endpush

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
        <script>
            $(document).ready(function() {
                $('#summernote').summernote({
                    placeholder: 'Tuliskan rincian dokumen atau halaman di sini...',
                    tabsize: 2,
                    height: 400,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['fontname', ['fontname']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture', 'video']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ]
                });
            });
        </script>
    @endpush
</x-layouts.admin>
