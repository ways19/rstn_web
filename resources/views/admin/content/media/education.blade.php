<x-layouts.admin title="Kelola Edukasi Kesehatan">
    <div class="space-y-6"
         x-data="{
            showHeaderForm: {{ (isset($errors) && ($errors->has('header_title') || $errors->has('header_desc'))) ? 'true' : 'false' }}
         }">

        {{-- HEADER & NAVIGASI --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    Halaman Edukasi Kesehatan
                </h1>
                <p class="mt-1 text-xs text-slate-500">
                    Kelola header tampilan, deskripsi, dan artikel edukasi kesehatan PKRS bagi masyarakat.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    @click="showHeaderForm = !showHeaderForm"
                    :class="showHeaderForm ? 'bg-teal-50 text-[#007b83] border-teal-200' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:bg-slate-50'"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold border rounded-xl shadow-2xs transition cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span x-text="showHeaderForm ? 'Tutup Pengaturan Header' : 'Atur Header Banner'"></span>
                </button>

                <a
                    href="{{ url('media/edukasi-kesehatan') }}"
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
                    &larr; Daftar Halaman
                </a>
            </div>
        </div>

        {{-- FORM 1: PENGATURAN HEADER HALAMAN (TERSEMBUNYI DEFAULT) --}}
        <div x-show="showHeaderForm"
             x-cloak
             x-transition
             style="display: none;"
             class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">
                        Header &amp; Deskripsi Halaman
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Teks judul dan deskripsi yang tampil pada banner atas halaman publik Edukasi Kesehatan.
                    </p>
                </div>
                <button type="button" @click="showHeaderForm = false" class="text-xs font-semibold text-slate-400 hover:text-slate-600 cursor-pointer">
                    Tutup ✕
                </button>
            </div>

            <form action="{{ route('admin.media.education.update') }}" method="POST" class="space-y-4">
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

                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" @click="showHeaderForm = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition cursor-pointer">
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="px-5 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer"
                    >
                        Simpan Perubahan Header
                    </button>
                </div>
            </form>
        </div>

        {{-- FORM TULIS ARTIKEL EDUKASI BARU (LANGSUNG DI ATAS DAFTAR ARTIKEL) --}}
        <div class="bg-white dark:bg-slate-800 p-6 sm:p-8 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm space-y-5">
            <div class="border-b border-slate-100 dark:border-slate-700 pb-4">
                <h2 class="text-base font-black text-slate-800 dark:text-white">Tulis Artikel Edukasi Baru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Lengkapi formulir di bawah ini untuk menerbitkan artikel edukasi kesehatan &amp; PKRS.</p>
            </div>

            @if(isset($errors) && $errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
                    <div class="font-bold flex items-center gap-1.5">
                        <span>⚠️</span>
                        <span>Terdapat kesalahan pada input Anda:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-[11px] pl-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                <input type="hidden" name="redirect_to" value="education">

                <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                    <div class="md:col-span-6">
                        <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Judul Artikel *</label>
                        <input type="text" name="title" required value="{{ old('title') }}" placeholder="Judul artikel edukasi kesehatan..."
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 text-xs focus:ring-2 focus:ring-[#007b83] outline-none">
                    </div>

                    <div class="md:col-span-3">
                        <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Kategori Edukasi</label>
                        <select name="category"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 text-xs focus:ring-2 focus:ring-[#007b83] outline-none">
                            @foreach(['Artikel Kesehatan', 'Kegiatan & Edukasi', 'Edukasi Penyakit', 'Tips & Edukasi Gizi'] as $catOpt)
                                <option value="{{ $catOpt }}" {{ old('category', 'Artikel Kesehatan') === $catOpt ? 'selected' : '' }}>{{ $catOpt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Tanggal Publikasi</label>
                        <input type="date" name="published_at" value="{{ old('published_at', date('Y-m-d')) }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 text-xs focus:ring-2 focus:ring-[#007b83] outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Ringkasan Artikel *</label>
                    <textarea name="excerpt" rows="2" required placeholder="Ringkasan singkat artikel edukasi yang mudah dipahami pasien..."
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 text-xs focus:ring-2 focus:ring-[#007b83] outline-none leading-relaxed">{{ old('excerpt') }}</textarea>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Isi Artikel Lengkap *</label>
                    <textarea name="content" rows="6" required placeholder="Tuliskan materi edukasi kesehatan secara lengkap..."
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 text-xs focus:ring-2 focus:ring-[#007b83] outline-none leading-relaxed">{{ old('content') }}</textarea>
                </div>

                {{-- Gambar Utama Artikel (Unggah Berkas / Tautan URL + Pratinjau Langsung) --}}
                <div x-data="{
                        source: '{{ old('image_source', 'upload') }}',
                        preview: null,
                        urlVal: '{{ old('image_url', old('image', '')) }}',
                        get currentImg() {
                            if (this.preview) return this.preview;
                            if (this.source === 'url' && this.urlVal && this.urlVal.trim()) {
                                const match = this.urlVal.match(/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i);
                                if (match && match[1]) {
                                    return 'https://drive.google.com/thumbnail?id=' + match[1] + '&sz=w1600';
                                }
                                return this.urlVal;
                            }
                            return '';
                        },
                        onFile(e) {
                            const f = e.target.files[0];
                            this.preview = f ? URL.createObjectURL(f) : null;
                        }
                     }" class="space-y-2 pt-1">

                    <div class="flex items-center justify-between">
                        <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider text-xs">
                            Gambar Utama Artikel
                        </label>
                        <span class="text-[11px] text-slate-400">Format: JPG, PNG, WEBP (Maks. 5 MB)</span>
                    </div>

                    <div class="p-4 sm:p-5 rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/50 flex flex-col md:flex-row gap-5 items-start">
                        <div class="w-full md:w-56 aspect-[16/10] bg-slate-900 rounded-2xl overflow-hidden shrink-0 border border-slate-200 dark:border-slate-700 relative flex items-center justify-center shadow-xs">
                            <template x-if="currentImg">
                                <div class="w-full h-full relative group">
                                    <img :src="currentImg"
                                         referrerpolicy="no-referrer"
                                         x-on:error="$el.src = 'https://placehold.co/600x400?text=Gambar+Tidak+Valid'"
                                         alt="Pratinjau Gambar Artikel"
                                         class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                        <a :href="currentImg" target="_blank" class="px-3 py-1.5 rounded-xl bg-white/90 text-slate-900 text-xs font-bold shadow-md hover:bg-white transition">
                                            Lihat Penuh ↗
                                        </a>
                                    </div>
                                </div>
                            </template>
                            <template x-if="!currentImg">
                                <div class="text-center p-4 text-slate-400">
                                    <svg class="w-8 h-8 mx-auto mb-1.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-xs font-semibold text-slate-300 block">Pratinjau Gambar</span>
                                    <span class="text-[10px] text-slate-500 block mt-0.5">Unggah berkas atau tempel link</span>
                                </div>
                            </template>
                        </div>

                        <div class="flex-1 w-full space-y-3">
                            <div class="inline-flex items-center p-1 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-2xs">
                                <button type="button"
                                        @click="source = 'upload'"
                                        :class="source === 'upload' ? 'bg-[#007b83] text-white shadow-xs font-bold' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 font-semibold'"
                                        class="px-3.5 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5 cursor-pointer">
                                    <span>📁 Unggah Berkas</span>
                                </button>
                                <button type="button"
                                        @click="source = 'url'"
                                        :class="source === 'url' ? 'bg-[#007b83] text-white shadow-xs font-bold' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 font-semibold'"
                                        class="px-3.5 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5 cursor-pointer">
                                    <span>🔗 Tautan URL / GDrive</span>
                                </button>
                            </div>

                            <input type="hidden" name="image_source" :value="source">

                            <div x-show="source === 'upload'" class="space-y-1.5">
                                <input type="file" name="image_file" accept="image/png,image/jpeg,image/jpg,image/webp"
                                       @change="onFile($event)"
                                       class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-900 p-1 cursor-pointer">
                                <p class="text-[11px] text-slate-400">Pilih berkas foto/ilustrasi artikel dari komputer atau laptop Anda.</p>
                            </div>

                            <div x-show="source === 'url'" class="space-y-1.5" style="display: none;">
                                <input type="text" name="image_url" x-model="urlVal"
                                       placeholder="Tempel https://... atau link Google Drive gambar artikel"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs focus:ring-2 focus:ring-[#007b83] bg-white dark:bg-slate-900 outline-none">
                                <p class="text-[11px] text-slate-400">Mendukung link gambar online langsung (HTTPS) maupun link sharing publik Google Drive.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-slate-100 dark:border-slate-700">
                    <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" name="is_published" value="1" checked class="w-4 h-4 rounded text-[#007b83] focus:ring-[#007b83]">
                        <span class="font-bold text-slate-700 dark:text-slate-300">Publikasikan Langsung ke Publik</span>
                    </label>

                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer">
                        Terbitkan Artikel Edukasi
                    </button>
                </div>
            </form>
        </div>

        {{-- SEKSI 2: DAFTAR ARTIKEL EDUKASI KESEHATAN --}}
        <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-sm">
            <div class="p-5 sm:p-6 border-b border-slate-100 dark:border-slate-700/60 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">
                        Daftar Artikel Edukasi
                    </h2>
                    <span class="text-xs font-semibold text-slate-400">
                        {{ $articles->count() }} dari {{ $totalArticles }} artikel
                    </span>
                </div>

                <form action="{{ route('admin.media.education') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5">
                    <div class="sm:col-span-5 relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Cari judul artikel..."
                            class="h-9 w-full pl-9 pr-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 outline-none focus:bg-white focus:border-[#007b83]"
                        >
                    </div>

                    <div class="sm:col-span-3">
                        <select name="category"
                                onchange="this.form.submit()"
                                class="h-9 w-full px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 outline-none focus:bg-white focus:border-[#007b83]">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $catOpt)
                                <option value="{{ $catOpt }}" {{ request('category') === $catOpt ? 'selected' : '' }}>{{ $catOpt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <input
                            type="date"
                            name="date"
                            value="{{ request('date') }}"
                            placeholder="Tanggal rilis"
                            class="h-9 w-full px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-slate-50 dark:bg-slate-900 text-slate-700 dark:text-slate-200 outline-none focus:bg-white focus:border-[#007b83]"
                        >
                    </div>

                    <div class="sm:col-span-2 flex items-center gap-1.5">
                        <button type="submit"
                                class="flex-1 h-9 px-3 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold transition cursor-pointer">
                            Cari
                        </button>
                        @if(request()->filled('q') || request()->filled('category') || request()->filled('date'))
                            <a href="{{ route('admin.media.education') }}"
                               class="h-9 px-2.5 inline-flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 hover:bg-slate-50 text-xs font-semibold text-slate-600 dark:text-slate-300 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="overflow-x-auto overflow-y-auto max-h-[640px]" style="scrollbar-width: thin;">
                <table class="min-w-full divide-y divide-slate-100 dark:divide-slate-700 text-left text-xs">
                    <thead class="sticky top-0 z-10 bg-slate-50 dark:bg-slate-900 text-slate-500 font-bold uppercase tracking-wider shadow-[0_1px_0_0_rgba(226,232,240,0.8)] dark:shadow-[0_1px_0_0_rgba(51,65,85,0.8)]">
                        <tr>
                            <th class="px-6 py-3.5">Artikel / Judul</th>
                            <th class="px-6 py-3.5">Kategori</th>
                            <th class="px-6 py-3.5">Tanggal Rilis</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                        @forelse($articles as $art)
                            <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-900/50 transition">
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-14 h-10 rounded-lg overflow-hidden bg-slate-100 dark:bg-slate-700 border border-slate-200 dark:border-slate-700 shrink-0 flex items-center justify-center">
                                            @if(!empty($art->image))
                                                <img
                                                    src="{{ $art->image }}"
                                                    alt="{{ $art->title }}"
                                                    class="w-full h-full object-cover"
                                                    loading="lazy"
                                                    onerror="this.onerror=null; this.src='{{ asset('images/rsud-building.png') }}';"
                                                >
                                            @else
                                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            @endif
                                        </div>
                                        <span class="font-bold text-slate-900 dark:text-white block line-clamp-2 leading-snug">
                                            {{ $art->title }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-3 whitespace-nowrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-teal-50 dark:bg-teal-900/40 text-[#007b83] dark:text-teal-300">
                                        {{ $art->category }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    {{ $art->published_at ? $art->published_at->format('d M Y') : $art->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-3 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $art->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $art->is_published ? 'Publik' : 'Draf' }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-right space-x-3 whitespace-nowrap">
                                    <a
                                        href="{{ route('education.detail', $art->slug) }}"
                                        target="_blank"
                                        title="Lihat Artikel"
                                        class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-400 hover:text-[#007b83] hover:bg-teal-50 transition"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                        </svg>
                                    </a>
                                    <a
                                        href="{{ route('admin.posts.edit', $art) }}"
                                        class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white dark:bg-teal-900/30 dark:text-teal-300 dark:border-teal-800 dark:hover:bg-[#007b83] dark:hover:text-white text-xs font-bold shadow-2xs transition"
                                    >
                                        Edit
                                    </a>
                                    <form
                                        action="{{ route('admin.posts.destroy', $art) }}"
                                        method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Hapus artikel edukasi ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="redirect_to" value="education">
                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:border-rose-600 hover:text-white dark:bg-rose-900/30 dark:text-rose-300 dark:border-rose-800 dark:hover:bg-rose-600 dark:hover:text-white text-xs font-bold shadow-2xs transition cursor-pointer"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-xs text-slate-400">
                                    Belum ada artikel edukasi kesehatan yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-layouts.admin>
