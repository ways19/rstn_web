<x-layouts.admin title="Kelola Perpustakaan Medis">
    <div class="space-y-6"
         x-data="{
            showHeaderSettings: false,
            editBookModal: false,
            editBookAction: '',
            editCoverPreview: '',
            editBook: { title: '', author: '', category: 'E-Book & Referensi', topic: 'Umum', year: '', description: '', cover_url: '', download_url: '' },
            openEditBook(index, book) {
                this.editBookAction = '{{ url('admin/media/library/book') }}/' + index;
                this.editCoverPreview = '';
                this.editBook = {
                    title: book.title || '',
                    author: book.author || '',
                    category: book.category || 'E-Book & Referensi',
                    topic: book.topic || 'Umum',
                    year: book.year || '{{ date('Y') }}',
                    description: book.description || '',
                    cover_url: book.cover || '',
                    download_url: (book.download_url && book.download_url !== '#') ? book.download_url : ''
                };
                if (this.$refs.editCoverInput) this.$refs.editCoverInput.value = '';
                this.editBookModal = true;
            },
            onEditCoverChange(event) {
                const file = event.target.files && event.target.files[0];
                this.editCoverPreview = file ? URL.createObjectURL(file) : '';
            }
         }"
         @keydown.escape.window="editBookModal = false">

        {{-- HEADER & NAVIGASI --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    Perpustakaan Digital (E-Library)
                </h1>
                <p class="mt-1 text-xs text-slate-500">
                    Kelola katalog dokumen digital (E-Book &amp; Referensi, Brosur &amp; Leaflet, Pedoman &amp; Panduan, serta Buletin).
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    @click="showHeaderSettings = !showHeaderSettings"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-slate-700 bg-white dark:bg-slate-800 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 rounded-xl shadow-2xs transition cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span x-text="showHeaderSettings ? 'Tutup Pengaturan Header' : 'Atur Header Banner'"></span>
                </button>

                <a
                    href="{{ url('media/perpustakaan') }}"
                    target="_blank"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-[#007b83] bg-teal-50 hover:bg-teal-100 dark:bg-teal-900/30 dark:text-teal-300 rounded-xl transition"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                    <span>Pratinjau Web</span>
                </a>

                <a
                    href="{{ route('admin.pages.index') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl shadow-xs transition"
                >
                    &larr; Kembali ke Daftar Halaman
                </a>
            </div>
        </div>

        @if(isset($errors) && $errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM 1: HEADER & DESKRIPSI PERPUSTAKAAN DIGITAL (TERSEMBUNYI DEFAULT) --}}
        <div x-show="showHeaderSettings"
             x-cloak
             style="display: none;"
             x-transition
             class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-6 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900 dark:text-white mb-1">
                Header &amp; Deskripsi Perpustakaan Digital
            </h2>
            <p class="text-xs text-slate-500 mb-5">
                Pengaturan teks banner judul dan pengantar di bagian atas halaman Perpustakaan Digital.
            </p>

            <form action="{{ route('admin.media.library.update') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Judul Banner Header
                        </label>
                        <input
                            type="text"
                            name="header_title"
                            value="{{ old('header_title', $headerTitle) }}"
                            required
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/10 outline-none"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Deskripsi Singkat Header
                        </label>
                        <input
                            type="text"
                            name="header_desc"
                            value="{{ old('header_desc', $headerDesc) }}"
                            required
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/10 outline-none"
                        >
                    </div>
                </div>

                <div class="flex justify-end pt-1">
                    <button
                        type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition"
                    >
                        Simpan Perubahan Header
                    </button>
                </div>
            </form>
        </div>

        {{-- FORM 2: TAMBAH BUKU / DOKUMEN BARU --}}
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-6 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-1">
                + Tambah Buku / Dokumen Referensi Klinis
            </h3>
            <p class="text-xs text-slate-500 mb-4">
                Masukkan buku panduan, jurnal, atau standar operasional prosedur ke dalam katalog perpustakaan.
            </p>

            <form action="{{ route('admin.media.library.book.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="lg:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Judul Buku / Publikasi Ilmiah *
                        </label>
                        <input
                            type="text"
                            name="title"
                            required
                            placeholder="Contoh: Pedoman Pelayanan Klinis Terpadu RSUD R.A.A. Tjokronegoro"
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Penulis / Tim Penyusun *
                        </label>
                        <input
                            type="text"
                            name="author"
                            required
                            placeholder="Contoh: Komite Medik RSUD R.A.A. Tjokronegoro"
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Jenis Dokumen *
                        </label>
                        <select
                            name="category"
                            required
                            class="w-full h-10 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]"
                        >
                            <option value="E-Book & Referensi">E-Book &amp; Referensi</option>
                            <option value="Brosur & Leaflet">Brosur &amp; Leaflet</option>
                            <option value="Pedoman & Panduan">Pedoman &amp; Panduan</option>
                            <option value="Buletin">Buletin</option>
                        </select>
                    </div>

                    <div x-data="{ topicSelect: @js(old('topic', 'Umum')), customTopic: '' }">
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Bidang / Topik *
                        </label>
                        <select
                            :name="topicSelect === '__custom__' ? '' : 'topic'"
                            x-model="topicSelect"
                            required
                            class="w-full h-10 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]"
                        >
                            @foreach($topicOptions as $topicOpt)
                                <option value="{{ $topicOpt }}">{{ $topicOpt }}</option>
                            @endforeach
                            <option value="__custom__">+ Topik Lainnya (Ketik Manual)...</option>
                        </select>
                        <template x-if="topicSelect === '__custom__'">
                            <input
                                type="text"
                                name="topic"
                                x-model="customTopic"
                                required
                                placeholder="Ketik nama bidang / topik baru..."
                                class="mt-2 w-full h-9 px-3 rounded-xl border border-teal-300 dark:border-teal-700 text-xs bg-teal-50/40 dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]"
                            >
                        </template>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Tahun Terbit *
                        </label>
                        <input
                            type="text"
                            name="year"
                            value="{{ date('Y') }}"
                            required
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]"
                        >
                    </div>

                    <div class="sm:col-span-2 lg:col-span-3">
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Ringkasan Singkat Dokumen (Opsional)
                        </label>
                        <input
                            type="text"
                            name="description"
                            placeholder="Jelaskan singkat isi dokumen agar pengunjung mudah memahami manfaatnya..."
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]"
                        >
                    </div>

                    <div class="sm:col-span-2 lg:col-span-3 p-4 rounded-2xl bg-slate-50/80 dark:bg-slate-900/50 border border-slate-200/80 dark:border-slate-700"
                         x-data="{
                             coverPreview: '',
                             coverUrl: '',
                             onFile(e) {
                                 const f = e.target.files && e.target.files[0];
                                 this.coverPreview = f ? URL.createObjectURL(f) : '';
                             }
                         }">
                        <div class="flex flex-col sm:flex-row items-start gap-4">
                            {{-- Kotak Pratinjau Sampul 3:4 --}}
                            <div class="w-20 aspect-[3/4] rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 flex items-center justify-center shrink-0 shadow-2xs">
                                <template x-if="coverPreview || coverUrl">
                                    <img :src="coverPreview || coverUrl"
                                         alt="Pratinjau Sampul"
                                         class="w-full h-full object-cover"
                                         onerror="this.onerror=null; this.style.display='none';">
                                </template>
                                <template x-if="!coverPreview && !coverUrl">
                                    <div class="text-center p-1.5 text-slate-400">
                                        <svg class="w-5 h-5 mx-auto mb-0.5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span class="text-[9px] font-semibold block leading-tight">Pratinjau Cover</span>
                                    </div>
                                </template>
                            </div>

                            <div class="flex-1 w-full grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                        Upload Gambar Sampul / Cover (Opsional, Max 500 KB)
                                    </label>
                                    <input
                                        type="file"
                                        name="cover_file"
                                        accept="image/jpeg,image/png,image/webp"
                                        @change="onFile($event)"
                                        class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 cursor-pointer"
                                    >
                                    <p class="text-[10.5px] text-slate-400 mt-1">Otomatis dikonversi ke WebP ringan. Kosongkan untuk cover otomatis.</p>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                        Atau URL Gambar Sampul
                                    </label>
                                    <input
                                        type="text"
                                        name="cover_url"
                                        x-model="coverUrl"
                                        placeholder="https://..."
                                        class="w-full h-10 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Upload Dokumen (PDF / Gambar, Max 5 MB)
                        </label>
                        <input
                            type="file"
                            name="file"
                            accept=".pdf,image/jpeg,image/png,image/webp"
                            class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 cursor-pointer"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Atau Link Dokumen / Google Drive
                        </label>
                        <input
                            type="text"
                            name="download_url"
                            placeholder="https://drive.google.com/..."
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]"
                        >
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button
                        type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition"
                    >
                        Simpan Buku ke Katalog
                    </button>
                </div>
            </form>
        </div>

        {{-- TABEL DAFTAR BUKU TERPASANG (MAX 10 BARIS + SCROLL & PENCARIAN CEPAT) --}}
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-sm"
             x-data="{
                 search: '',
                 filterCat: 'all',
                 filterTopic: 'all',
                 matches(title, author, category, topic, year) {
                     if (this.filterCat !== 'all' && category !== this.filterCat) {
                         return false;
                     }
                     if (this.filterTopic !== 'all' && topic !== this.filterTopic) {
                         return false;
                     }
                     const q = this.search.toLowerCase().trim();
                     if (!q) return true;
                     return title.includes(q) || author.includes(q) || category.toLowerCase().includes(q) || topic.toLowerCase().includes(q) || year.includes(q);
                 }
             }">
            <div class="p-6 border-b border-slate-100 dark:border-slate-700/60 space-y-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                        Katalog Buku &amp; Publikasi Ilmiah ({{ count($books) }})
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Daftar referensi yang dapat diakses dan diunduh oleh civitas hospitalia serta publik.
                    </p>
                </div>

                {{-- Bar Pencarian & Filter Cepat --}}
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
                    <div class="sm:col-span-5 relative">
                        <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </span>
                        <input type="text"
                               x-model="search"
                               placeholder="Cari judul, bidang, penulis..."
                               class="w-full h-9 pl-9 pr-8 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:bg-white focus:border-[#007b83] outline-none transition">
                        <button type="button"
                                x-show="search"
                                @click="search = ''"
                                class="absolute inset-y-0 right-2.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                                title="Hapus pencarian">
                            ✕
                        </button>
                    </div>

                    <div class="sm:col-span-3">
                        <select x-model="filterCat"
                                class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-[#007b83] outline-none">
                            <option value="all">Semua Jenis</option>
                            @foreach(collect($books)->pluck('category')->filter()->unique() as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-3">
                        <select x-model="filterTopic"
                                class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 focus:border-[#007b83] outline-none">
                            <option value="all">Semua Bidang</option>
                            @foreach(collect($books)->pluck('topic')->filter()->unique()->sort() as $topic)
                                <option value="{{ $topic }}">{{ $topic }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-1">
                        <button type="button"
                                @click="search = ''; filterCat = 'all'; filterTopic = 'all';"
                                class="w-full h-9 px-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 hover:bg-slate-50 text-xs font-semibold text-slate-600 dark:text-slate-300 transition cursor-pointer"
                                title="Reset Filter">
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            {{-- Kontainer Scroll Vertikal (Tinggi ~10 Baris + Sticky Header, Tanpa Scroll Horizontal) --}}
            <div class="overflow-x-hidden max-h-[620px] overflow-y-auto" style="scrollbar-width: thin;">
                <table class="w-full table-fixed divide-y divide-slate-100 dark:divide-slate-700 text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-900 text-slate-500 font-bold uppercase tracking-wider sticky top-0 z-10 shadow-2xs">
                        <tr>
                            <th class="w-[29%] pl-5 pr-3 py-3.5">Judul Dokumen</th>
                            <th class="w-[18%] px-3 py-3.5">Penulis / Tim</th>
                            <th class="w-[20%] px-3 py-3.5">Jenis &amp; Bidang</th>
                            <th class="w-[7%] px-2 py-3.5">Tahun</th>
                            <th class="w-[11%] px-2 py-3.5">Berkas</th>
                            <th class="w-[15%] pl-2 pr-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                        @forelse($books as $index => $book)
                            <tr x-show="matches(
                                    @js(strtolower($book['title'] ?? '')),
                                    @js(strtolower($book['author'] ?? '')),
                                    @js($book['category'] ?? ''),
                                    @js($book['topic'] ?? 'Umum'),
                                    @js(strtolower((string) ($book['year'] ?? '')))
                                )"
                                class="hover:bg-slate-50/70 dark:hover:bg-slate-900/50 transition">
                                <td class="pl-5 pr-3 py-3.5 align-middle break-words">
                                    <span class="font-bold text-slate-900 dark:text-white block leading-snug">
                                        {{ $book['title'] }}
                                    </span>
                                </td>
                                <td class="px-3 py-3.5 align-middle text-slate-700 dark:text-slate-300 break-words leading-snug">
                                    {{ $book['author'] }}
                                </td>
                                <td class="px-3 py-3.5 align-middle">
                                    <div class="flex flex-col items-start gap-1 max-w-full">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-teal-50 dark:bg-teal-900/40 text-[#007b83] dark:text-teal-300 leading-tight break-words max-w-full">
                                            {{ $book['category'] }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 dark:bg-slate-700/80 text-slate-600 dark:text-slate-300 leading-tight break-words max-w-full">
                                            {{ $book['topic'] ?? 'Umum' }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-2 py-3.5 align-middle text-slate-600 dark:text-slate-400">
                                    {{ $book['year'] }}
                                </td>
                                <td class="px-2 py-3.5 align-middle">
                                    @if(!empty($book['download_url']) && $book['download_url'] !== '#')
                                        @php
                                            $isImageFile = (bool) preg_match('/\.(jpg|jpeg|png|webp|gif|svg)(\?.*)?$/i', (string) $book['download_url']);
                                            $previewHref = $isImageFile
                                                ? $book['download_url']
                                                : route('media.library.pdf', ['index' => $index]);
                                        @endphp
                                        <a href="{{ $previewHref }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-[10.5px] font-bold text-[#007b83] bg-teal-50 hover:bg-teal-100 dark:bg-teal-900/40 dark:text-teal-300 transition whitespace-nowrap">
                                            <span>{{ $isImageFile ? 'Lihat Gambar' : 'Lihat PDF' }} &nearr;</span>
                                        </a>
                                    @else
                                        <span class="text-[11px] text-slate-400">Belum ada file</span>
                                    @endif
                                </td>
                                <td class="pl-2 pr-5 py-3.5 align-middle text-right whitespace-nowrap">
                                    <div class="inline-flex flex-nowrap justify-end items-center gap-1.5">
                                        <button
                                            type="button"
                                            @click="openEditBook({{ $index }}, {{ \Illuminate\Support\Js::from($book) }})"
                                            class="px-2 py-1 text-[10.5px] font-bold text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-lg transition cursor-pointer"
                                        >
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.media.library.book.destroy', $index) }}" method="POST" onsubmit="return confirm('Hapus buku ini dari perpustakaan?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="px-2 py-1 text-[10.5px] font-bold text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-xs text-slate-400">
                                    Belum ada buku/dokumen dalam katalog perpustakaan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- MODAL EDIT BUKU / DOKUMEN --}}
        <div x-show="editBookModal"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs"
             @click.self="editBookModal = false">
            <div class="w-full max-w-2xl max-h-[90vh] flex flex-col bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden">
                <div class="shrink-0 flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/50">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Edit Buku / Dokumen Perpustakaan</h3>
                    <button type="button" @click="editBookModal = false" class="w-7 h-7 rounded-full bg-slate-200/70 hover:bg-slate-300 text-slate-600 flex items-center justify-center text-xs font-bold cursor-pointer">✕</button>
                </div>

                <form :action="editBookAction" method="POST" enctype="multipart/form-data" class="flex-1 min-h-0 flex flex-col overflow-hidden">
                    @csrf
                    @method('PUT')

                    <div class="flex-1 min-h-0 overflow-y-auto p-5 sm:p-6 space-y-3.5" style="scrollbar-width: thin;">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Judul Buku / Publikasi Ilmiah *</label>
                                <input type="text" name="title" x-model="editBook.title" required
                                       class="w-full h-9 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Penulis / Tim Penyusun *</label>
                                <input type="text" name="author" x-model="editBook.author" required
                                       class="w-full h-9 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Jenis Dokumen *</label>
                                <select name="category" x-model="editBook.category" required
                                        class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                                    <option value="E-Book & Referensi">E-Book &amp; Referensi</option>
                                    <option value="Brosur & Leaflet">Brosur &amp; Leaflet</option>
                                    <option value="Pedoman & Panduan">Pedoman &amp; Panduan</option>
                                    <option value="Buletin">Buletin</option>
                                    <template x-if="editBook.category && !['E-Book & Referensi', 'Brosur & Leaflet', 'Pedoman & Panduan', 'Buletin'].includes(editBook.category)">
                                        <option :value="editBook.category" x-text="editBook.category"></option>
                                    </template>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Bidang / Topik *</label>
                                <select name="topic" x-model="editBook.topic" required
                                        class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                                    @foreach($topicOptions as $topicOpt)
                                        <option value="{{ $topicOpt }}">{{ $topicOpt }}</option>
                                    @endforeach
                                    <template x-if="editBook.topic && !@js($topicOptions).includes(editBook.topic)">
                                        <option :value="editBook.topic" x-text="editBook.topic"></option>
                                    </template>
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Tahun Terbit *</label>
                                <input type="text" name="year" x-model="editBook.year" required
                                       class="w-full h-9 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Ringkasan Singkat Dokumen (Opsional)</label>
                                <input type="text" name="description" x-model="editBook.description"
                                       class="w-full h-9 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                            </div>

                            {{-- Pratinjau Sampul Berdampingan Langsung dengan Tombol Upload Sampul --}}
                            <div class="sm:col-span-2 p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700">
                                <div class="flex flex-col sm:flex-row items-start gap-4">
                                    <div class="w-16 aspect-[3/4] rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 flex items-center justify-center shrink-0 shadow-2xs">
                                        <template x-if="editCoverPreview || editBook.cover_url">
                                            <img :src="editCoverPreview || editBook.cover_url"
                                                 alt="Pratinjau Sampul"
                                                 class="w-full h-full object-cover"
                                                 onerror="this.onerror=null; this.style.display='none';">
                                        </template>
                                        <template x-if="!editCoverPreview && !editBook.cover_url">
                                            <span class="text-[9px] font-bold text-slate-400 text-center px-1 leading-tight">Cover Otomatis</span>
                                        </template>
                                    </div>

                                    <div class="flex-1 w-full space-y-2.5">
                                        <div>
                                            <p class="text-[11px] font-bold text-slate-700 dark:text-slate-200" x-text="editCoverPreview ? 'Pratinjau Sampul Baru (Belum Disimpan)' : (editBook.cover_url ? 'Sampul Saat Ini' : 'Menggunakan Cover Otomatis')"></p>
                                            <p class="text-[10.5px] text-slate-500">Pilih file gambar untuk mengganti sampul, atau kosongkan URL untuk kembali ke cover otomatis.</p>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block text-[11px] font-semibold text-slate-700 dark:text-slate-300 mb-1">Ganti Sampul (Max 500 KB, auto WebP)</label>
                                                <input type="file" name="cover_file" x-ref="editCoverInput" accept="image/jpeg,image/png,image/webp"
                                                       @change="onEditCoverChange($event)"
                                                       class="w-full text-[11px] text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-semibold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 cursor-pointer">
                                            </div>

                                            <div>
                                                <label class="block text-[11px] font-semibold text-slate-700 dark:text-slate-300 mb-1">Atau URL Sampul (Kosong = Otomatis)</label>
                                                <input type="text" name="cover_url" x-model="editBook.cover_url"
                                                       placeholder="https://..."
                                                       class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Ganti File Dokumen (PDF / Gambar, Max 5 MB)</label>
                                <input type="file" name="file" accept=".pdf,image/jpeg,image/png,image/webp"
                                       class="w-full text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 cursor-pointer">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Atau Link Dokumen / Google Drive</label>
                                <input type="text" name="download_url" x-model="editBook.download_url"
                                       placeholder="Kosongkan jika belum ada file PDF"
                                       class="w-full h-9 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                            </div>
                        </div>
                    </div>

                    <div class="shrink-0 flex items-center justify-end gap-2 px-6 py-3.5 bg-slate-50/70 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-700">
                        <button type="button" @click="editBookModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.admin>
