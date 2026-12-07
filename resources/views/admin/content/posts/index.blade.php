<x-layouts.admin title="Manajemen Berita">
@php
    $hasHeaderError = isset($errors) && ($errors->has('header_title') || $errors->has('header_desc'));
    $hasPostError = isset($errors) && $errors->any() && !$hasHeaderError;
@endphp
<div class="space-y-5"
     x-data="{
        showHeaderForm: {{ $hasHeaderError ? 'true' : 'false' }},
        showCreateForm: {{ $hasPostError ? 'true' : 'false' }}
     }">
    {{-- HEADER HALAMAN --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                Manajemen Berita RS
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola warta, siaran pers, dan pengumuman resmi aktivitas rumah sakit.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0 self-start sm:self-auto">
            <button type="button"
                    @click="showHeaderForm = !showHeaderForm; if (showHeaderForm) showCreateForm = false;"
                    :class="showHeaderForm ? 'bg-teal-50 text-[#007b83] border-teal-200' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border-slate-200 dark:border-slate-700 hover:bg-slate-50'"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold border rounded-xl shadow-xs transition cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span>Edit Header</span>
            </button>

            <button type="button"
                    @click="showCreateForm = !showCreateForm; if (showCreateForm) showHeaderForm = false;"
                    :class="showCreateForm ? 'bg-slate-800 hover:bg-slate-900 text-white' : 'bg-[#007b83] hover:bg-[#005b64] text-white'"
                    class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-bold rounded-xl shadow-xs transition cursor-pointer">
                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="showCreateForm ? 'rotate-45' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span x-text="showCreateForm ? 'Tutup Form' : 'Tulis Berita Baru'">Tulis Berita Baru</span>
            </button>
        </div>
    </div>

    {{-- FORM COLLAPSIBLE: HEADER & DESKRIPSI HALAMAN BERITA --}}
    <div x-show="showHeaderForm"
         x-cloak
         x-transition
         style="display: none;"
         class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 p-6 shadow-sm">
        <div class="flex items-start justify-between gap-4 mb-4">
            <div>
                <h2 class="text-sm font-bold text-slate-900 dark:text-white">
                    Header &amp; Deskripsi Halaman Berita
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pengaturan teks judul banner dan pengantar pada halaman publik <span class="font-mono">/berita</span>.
                </p>
            </div>
            <button type="button" @click="showHeaderForm = false" class="text-xs font-semibold text-slate-400 hover:text-slate-600 cursor-pointer">
                Tutup ✕
            </button>
        </div>

        <form action="{{ route('admin.posts.header.update') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                        Judul Banner Header *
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
                        Deskripsi Singkat Header *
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
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer">
                    Simpan Perubahan Header
                </button>
            </div>
        </form>
    </div>

    {{-- FORM COLLAPSIBLE: TULIS BERITA BARU --}}
    <div x-show="showCreateForm"
         x-cloak
         x-transition
         style="display: none;"
         class="bg-white dark:bg-slate-800 p-6 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm space-y-5">
        <div class="flex items-start justify-between gap-4 border-b border-slate-100 dark:border-slate-700 pb-4">
            <div>
                <h2 class="text-base font-black text-slate-800 dark:text-white">Tulis Berita Baru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Lengkapi formulir di bawah ini untuk menerbitkan berita resmi rumah sakit.</p>
            </div>
            <button type="button" @click="showCreateForm = false" class="text-xs font-semibold text-slate-400 hover:text-slate-600 cursor-pointer">
                Tutup ✕
            </button>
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

            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-6">
                    <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Judul Berita *</label>
                    <input type="text" name="title" required value="{{ old('title') }}" placeholder="Judul berita atau siaran pers..."
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 text-xs focus:ring-2 focus:ring-[#007b83] outline-none">
                </div>

                <div class="md:col-span-3">
                    <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Kategori Berita</label>
                    <select name="category"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 text-xs focus:ring-2 focus:ring-[#007b83] outline-none">
                        @foreach(['Berita RS', 'Berita Layanan', 'Berita Kegiatan', 'Siaran Pers', 'Pengumuman'] as $catOpt)
                            <option value="{{ $catOpt }}" {{ old('category', 'Berita RS') === $catOpt ? 'selected' : '' }}>{{ $catOpt }}</option>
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
                <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Ringkasan Berita *</label>
                <textarea name="excerpt" rows="2" required placeholder="Ringkasan singkat artikel yang memikat..."
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 text-xs focus:ring-2 focus:ring-[#007b83] outline-none leading-relaxed">{{ old('excerpt') }}</textarea>
            </div>

            <div>
                <label class="block font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Isi Artikel Lengkap *</label>
                <textarea name="content" rows="6" required placeholder="Tuliskan isi berita secara detail..."
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 text-xs focus:ring-2 focus:ring-[#007b83] outline-none leading-relaxed">{{ old('content') }}</textarea>
            </div>

            {{-- Gambar Utama Berita (Unggah Berkas / Tautan URL + Pratinjau Langsung) --}}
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
                        Gambar Utama Berita
                    </label>
                    <span class="text-[11px] text-slate-400">Format: JPG, PNG, WEBP (Maks. 5 MB)</span>
                </div>

                <div class="p-4 sm:p-5 rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/50 flex flex-col md:flex-row gap-5 items-start">
                    {{-- Box Pratinjau Gambar Berita --}}
                    <div class="w-full md:w-56 aspect-[16/10] bg-slate-900 rounded-2xl overflow-hidden shrink-0 border border-slate-200 dark:border-slate-700 relative flex items-center justify-center shadow-xs">
                        <template x-if="currentImg">
                            <div class="w-full h-full relative group">
                                <img :src="currentImg"
                                     referrerpolicy="no-referrer"
                                     x-on:error="$el.src = 'https://placehold.co/600x400?text=Gambar+Tidak+Valid'"
                                     alt="Pratinjau Gambar Berita"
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

                    {{-- Input Pilihan Upload Berkas / URL --}}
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

                        {{-- Mode Upload File Lokal --}}
                        <div x-show="source === 'upload'" class="space-y-1.5">
                            <input type="file" name="image_file" accept="image/png,image/jpeg,image/jpg,image/webp"
                                   @change="onFile($event)"
                                   class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-900 p-1 cursor-pointer">
                            <p class="text-[11px] text-slate-400">Pilih berkas foto/gambar berita dari komputer atau laptop Anda.</p>
                        </div>

                        {{-- Mode Tautan URL / GDrive --}}
                        <div x-show="source === 'url'" class="space-y-1.5" style="display: none;">
                            <input type="text" name="image_url" x-model="urlVal"
                                   placeholder="Tempel https://... atau link Google Drive gambar berita"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs focus:ring-2 focus:ring-[#007b83] bg-white dark:bg-slate-900 outline-none">
                            <p class="text-[11px] text-slate-400">Mendukung link gambar online langsung (HTTPS) maupun link sharing publik Google Drive.</p>
                        </div>

                        <div class="pt-1 text-[11px] text-slate-500">
                            <span class="font-bold text-slate-700 dark:text-slate-300">Gambar Terkini / Status:</span>
                            <div class="mt-1 font-mono text-[10px] text-slate-600 dark:text-slate-300 truncate bg-slate-100 dark:bg-slate-800 p-2 rounded-lg border border-slate-200 dark:border-slate-700"
                                 x-text="currentImg ? (preview ? 'Berkas baru dipilih dari folder lokal (akan disimpan saat tombol terbitkan diklik)' : currentImg) : 'Belum ada gambar yang dipilih'">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-t border-slate-100 dark:border-slate-700">
                <label for="published" class="inline-flex items-center space-x-2 font-bold text-slate-700 dark:text-slate-300 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" checked id="published" class="rounded text-[#007b83] focus:ring-[#007b83]">
                    <span>Publikasikan Langsung ke Publik</span>
                </label>

                <div class="flex items-center gap-2 justify-end">
                    <button type="reset" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition cursor-pointer">Reset</button>
                    <button type="submit" class="px-6 py-2.5 bg-[#007b83] hover:bg-[#005b64] text-white font-bold rounded-xl shadow transition cursor-pointer">Terbitkan Berita</button>
                </div>
            </div>
        </form>
    </div>

    {{-- DAFTAR BERITA RS --}}
    @php
        $hasActiveFilter = $search !== '' || $category !== 'all' || $period !== 'all' || $status !== 'all';
    @endphp
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-sm">

        {{-- Header & Filter Bar --}}
        <form method="GET" action="{{ route('admin.posts.index') }}" class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white">Daftar Berita RS</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        @if($posts->total() > 0)
                            Menampilkan <span class="font-bold text-[#007b83]">{{ $posts->firstItem() }}–{{ $posts->lastItem() }}</span>
                            dari <span class="font-bold text-slate-700 dark:text-slate-200">{{ $posts->total() }}</span>
                            berita resmi rumah sakit.
                        @else
                            Menampilkan <span class="font-bold text-[#007b83]">0</span> berita resmi rumah sakit.
                        @endif
                    </p>
                </div>

                @if($hasActiveFilter)
                    <a href="{{ route('admin.posts.index') }}"
                       class="text-[11px] font-bold text-rose-500 hover:text-rose-700 hover:underline self-start sm:self-auto">
                        Reset Filter ✕
                    </a>
                @endif
            </div>

            <div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-2.5">
                {{-- Pencarian Judul --}}
                <div class="flex-1 relative flex items-center gap-2">
                    <div class="relative flex-1">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text"
                               name="q"
                               value="{{ $search }}"
                               placeholder="Cari judul atau slug berita..."
                               class="w-full h-9 pl-9 pr-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100 focus:bg-white focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/10 outline-none transition">
                    </div>
                    <button type="submit"
                            class="h-9 px-3.5 rounded-xl bg-[#007b83] hover:bg-[#00555e] text-white text-xs font-bold transition cursor-pointer shrink-0">
                        Cari
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 lg:flex items-center gap-2 shrink-0">
                    {{-- Filter Kategori --}}
                    <select name="kategori" onchange="this.form.submit()"
                            class="h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-xs text-slate-700 dark:text-slate-200 focus:bg-white focus:border-[#007b83] outline-none cursor-pointer">
                        <option value="all" @selected($category === 'all')>Semua Kategori</option>
                        @foreach($newsCategories as $cat)
                            <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>

                    {{-- Filter Periode Rilis --}}
                    <select name="periode" onchange="this.form.submit()"
                            class="h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-xs text-slate-700 dark:text-slate-200 focus:bg-white focus:border-[#007b83] outline-none cursor-pointer">
                        <option value="all" @selected($period === 'all')>Semua Periode</option>
                        @foreach($newsPeriods as $per)
                            <option value="{{ $per }}" @selected($period === $per)>{{ $per }}</option>
                        @endforeach
                    </select>

                    {{-- Filter Status --}}
                    <select name="status" onchange="this.form.submit()"
                            class="h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-xs text-slate-700 dark:text-slate-200 focus:bg-white focus:border-[#007b83] outline-none cursor-pointer">
                        <option value="all" @selected($status === 'all')>Semua Status</option>
                        <option value="published" @selected($status === 'published')>Terbit</option>
                        <option value="draft" @selected($status === 'draft')>Draf</option>
                    </select>
                </div>
            </div>
        </form>

        {{-- Tabel Berita: Selalu 100% muat tanpa scroll horizontal --}}
        <div class="w-full overflow-hidden">
            <table class="w-full table-fixed divide-y divide-slate-100 dark:divide-slate-700 text-left text-xs">
                <colgroup>
                    <col class="w-auto">
                    <col style="width: 92px;">
                    <col style="width: 98px;">
                    <col style="width: 72px;">
                    <col style="width: 82px;">
                    <col style="width: 148px;">
                </colgroup>
                <thead class="bg-slate-50 dark:bg-slate-900 text-slate-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="pl-6 pr-3 py-3">Judul Berita</th>
                        <th class="px-2 py-3 text-center">Kategori</th>
                        <th class="px-2 py-3 text-center">Tanggal</th>
                        <th class="px-2 py-3 text-center">Pembaca</th>
                        <th class="px-2 py-3 text-center">Status</th>
                        <th class="pl-2 pr-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700/60">
                    @forelse($posts as $post)
                        @php
                            $postCategory = $post->category ?: 'Berita RS';
                        @endphp
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-900/50 transition">
                            <td class="pl-6 pr-3 py-3 align-middle">
                                <div class="flex items-center gap-3 min-w-0">
                                    <img src="{{ $post->image }}" alt="{{ $post->title }}" class="w-10 h-10 rounded-lg object-cover shrink-0 border border-slate-100 shadow-2xs" onerror="this.src='https://placehold.co/100x100?text=Berita'">
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route('news.detail', $post->slug) }}" target="_blank" class="font-bold text-slate-900 dark:text-white hover:text-[#007b83] transition block line-clamp-2 leading-snug" title="{{ $post->title }}">
                                            {{ $post->title }}
                                        </a>
                                        <span class="text-[11px] text-slate-400 font-mono block truncate mt-0.5" title="/berita/{{ $post->slug }}">/berita/{{ $post->slug }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-2 py-3 align-middle text-center">
                                <span class="inline-block max-w-full truncate px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-teal-50 text-[#007b83] dark:bg-teal-900/40 dark:text-teal-300 border border-teal-100 dark:border-teal-800/60" title="{{ $postCategory }}">
                                    {{ $postCategory }}
                                </span>
                            </td>
                            <td class="px-2 py-3 align-middle text-center text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                @if($post->published_at)
                                    <div class="font-medium leading-tight">{{ $post->published_at->format('d M Y') }}</div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">{{ $post->published_at->format('H:i') }} WIB</div>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-2 py-3 align-middle text-center text-teal-800 dark:text-teal-400 font-bold whitespace-nowrap">
                                {{ $post->views }}x
                            </td>
                            <td class="px-2 py-3 align-middle text-center">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $post->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $post->is_published ? 'Terbit' : 'Draf' }}
                                </span>
                            </td>
                            <td class="pl-2 pr-6 py-3 align-middle text-right">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="inline-flex items-center justify-center px-2.5 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white dark:bg-teal-900/30 dark:text-teal-300 dark:border-teal-800 dark:hover:bg-[#007b83] dark:hover:text-white text-[11px] font-bold shadow-2xs transition">Edit</a>
                                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus berita ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center px-2.5 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:border-rose-600 hover:text-white dark:bg-rose-900/30 dark:text-rose-300 dark:border-rose-800 dark:hover:bg-rose-600 dark:hover:text-white text-[11px] font-bold shadow-2xs transition cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                {{ $hasActiveFilter ? 'Tidak ada berita yang cocok dengan pencarian atau filter yang dipilih.' : 'Belum ada rilis berita rumah sakit.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($posts->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-700">
                {{ $posts->links() }}
            </div>
        @endif
    </div>
</div>
</x-layouts.admin>
