<x-layouts.admin title="Kelola Galeri Foto & Video">
    @php
        $indexedPhotos = array_values(array_map(fn($p, $i) => array_merge($p, ['origIndex' => $i]), $photos, array_keys($photos)));
        $indexedVideos = array_values(array_map(fn($v, $i) => array_merge($v, ['origIndex' => $i]), $videos, array_keys($videos)));
    @endphp

    <div class="space-y-5"
         x-data="{
            activeTab: @js(session('active_tab', 'foto')),
            showHeaderSettings: false,

            // Data & Filter Foto
            photos: @js($indexedPhotos),
            photoSearch: '',
            photoCategory: 'semua',

            // Data & Filter Video
            videos: @js($indexedVideos),
            videoSearch: '',

            // Modal Tambah Foto
            addPhotoModal: false,
            addPhotoPreview: '',
            addPhotoUrl: '',
            addPhotoError: '',
            onAddPhotoFile(e) {
                this.addPhotoError = '';
                const f = e.target.files && e.target.files[0];
                if (f && f.size > 500 * 1024) {
                    this.addPhotoError = 'Ukuran gambar melebihi 500 KB (' + Math.ceil(f.size / 1024) + ' KB). Pilih gambar maksimal 500 KB.';
                    e.target.value = '';
                    this.addPhotoPreview = '';
                    return;
                }
                this.addPhotoPreview = f ? URL.createObjectURL(f) : '';
            },
            openAddPhoto() {
                this.addPhotoPreview = '';
                this.addPhotoUrl = '';
                this.addPhotoError = '';
                if (this.$refs.addPhotoInput) this.$refs.addPhotoInput.value = '';
                this.addPhotoModal = true;
            },

            // Modal Edit Foto
            editPhotoModal: false,
            editPhotoAction: '',
            editPhotoPreview: '',
            editPhotoError: '',
            editPhoto: { title: '', category: 'Fasilitas RS', date: '', desc: '', image: '' },
            openEditPhoto(photo) {
                this.editPhotoAction = '{{ url('admin/media/gallery/photo') }}/' + photo.origIndex;
                this.editPhotoPreview = '';
                this.editPhotoError = '';
                this.editPhoto = {
                    title: photo.title || '',
                    category: photo.category || 'Fasilitas RS',
                    date: photo.date || '{{ date('Y') }}',
                    desc: photo.desc || '',
                    image: photo.image || ''
                };
                if (this.$refs.editPhotoInput) this.$refs.editPhotoInput.value = '';
                this.editPhotoModal = true;
            },
            onEditPhotoChange(e) {
                this.editPhotoError = '';
                const f = e.target.files && e.target.files[0];
                if (f && f.size > 500 * 1024) {
                    this.editPhotoError = 'Ukuran gambar melebihi 500 KB (' + Math.ceil(f.size / 1024) + ' KB). Pilih gambar maksimal 500 KB.';
                    e.target.value = '';
                    this.editPhotoPreview = '';
                    return;
                }
                this.editPhotoPreview = f ? URL.createObjectURL(f) : '';
            },

            // Modal Tambah & Edit Video
            addVideoModal: false,
            addVideo: { title: '', duration: '', youtube_url: '', desc: '' },
            editVideoModal: false,
            editVideoAction: '',
            editVideo: { title: '', duration: '', youtube_url: '', desc: '' },
            fetchingDuration: false,
            durationTimer: null,
            fetchYoutubeDuration(url, targetObj) {
                clearTimeout(this.durationTimer);
                const val = (url || '').trim();
                if (val.length < 11) return;
                this.durationTimer = setTimeout(async () => {
                    this.fetchingDuration = true;
                    try {
                        const res = await fetch('{{ route('admin.media.gallery.youtube-info') }}?url=' + encodeURIComponent(val), {
                            headers: { 'Accept': 'application/json' }
                        });
                        if (res.ok) {
                            const data = await res.json();
                            if (data.ok && data.duration) {
                                targetObj.duration = data.duration;
                            }
                        }
                    } catch (e) {
                    } finally {
                        this.fetchingDuration = false;
                    }
                }, 400);
            },
            openEditVideo(video) {
                this.editVideoAction = '{{ url('admin/media/gallery/video') }}/' + video.origIndex;
                this.editVideo = {
                    title: video.title || '',
                    duration: video.duration || '',
                    youtube_url: video.youtube_id || '',
                    desc: video.desc || ''
                };
                this.editVideoModal = true;
                if (this.editVideo.youtube_url) {
                    this.fetchYoutubeDuration(this.editVideo.youtube_url, this.editVideo);
                }
            },

            // Computed Foto
            get filteredPhotos() {
                const q = this.photoSearch.toLowerCase().trim();
                return this.photos.filter(p => {
                    const matchCat = this.photoCategory === 'semua' || (p.category || '').toLowerCase() === this.photoCategory.toLowerCase();
                    const matchQ = !q
                        || (p.title || '').toLowerCase().includes(q)
                        || (p.desc || '').toLowerCase().includes(q)
                        || (p.category || '').toLowerCase().includes(q)
                        || String(p.date || '').toLowerCase().includes(q);
                    return matchCat && matchQ;
                });
            },

            // Computed Video
            get filteredVideos() {
                const q = this.videoSearch.toLowerCase().trim();
                return this.videos.filter(v => {
                    return !q
                        || (v.title || '').toLowerCase().includes(q)
                        || (v.desc || '').toLowerCase().includes(q)
                        || (v.youtube_id || '').toLowerCase().includes(q);
                });
            }
         }"
         @keydown.escape.window="addPhotoModal = false; editPhotoModal = false; addVideoModal = false; editVideoModal = false">

        {{-- HEADER & NAVIGASI --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    Halaman Galeri Foto &amp; Video
                </h1>
                <p class="mt-0.5 text-xs text-slate-500">
                    Kelola dokumentasi foto dan video resmi RSUD R.A.A. Tjokronegoro dengan pencarian &amp; filter cepat.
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
                    href="{{ url('media/galeri') }}"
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
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl shadow-2xs transition"
                >
                    &larr; Daftar Halaman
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

        {{-- PENGATURAN HEADER BANNER (COLLAPSIBLE - TERTUTUP DEFAULT AGAR LAYAR LEGA) --}}
        <div x-show="showHeaderSettings"
             x-cloak
             style="display: none;"
             x-transition
             class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 shadow-xs">
            <h2 class="text-sm font-bold text-slate-900 dark:text-white mb-1">
                Header &amp; Deskripsi Banner Galeri
            </h2>
            <p class="text-xs text-slate-500 mb-4">
                Pengaturan teks banner judul dan pengantar di bagian atas halaman publik Galeri.
            </p>

            <form action="{{ route('admin.media.gallery.update') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Judul Banner Header</label>
                        <input type="text" name="header_title" value="{{ old('header_title', $headerTitle) }}" required
                               class="w-full h-10 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-[#007b83] outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Deskripsi Singkat Header</label>
                        <input type="text" name="header_desc" value="{{ old('header_desc', $headerDesc) }}" required
                               class="w-full h-10 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-[#007b83] outline-none">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer">
                        Simpan Perubahan Header
                    </button>
                </div>
            </form>
        </div>

        {{-- TAB SWITCHER + TOMBOL TAMBAH UTAMA --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="inline-flex p-1 bg-slate-100 dark:bg-slate-800 rounded-xl border border-slate-200/80 dark:border-slate-700 w-max">
                <button
                    type="button"
                    @click="activeTab = 'foto'"
                    :class="activeTab === 'foto' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900'"
                    class="px-4 py-2 rounded-lg text-xs font-bold transition flex items-center gap-2 cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span>Galeri Foto ({{ count($photos) }})</span>
                </button>

                <button
                    type="button"
                    @click="activeTab = 'video'"
                    :class="activeTab === 'video' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900'"
                    class="px-4 py-2 rounded-lg text-xs font-bold transition flex items-center gap-2 cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    <span>Galeri Video ({{ count($videos) }})</span>
                </button>
            </div>
        </div>

        {{-- ========================================== --}}
        {{-- TAB 1: FORM TAMBAH FOTO + TABEL FOTO       --}}
        {{-- ========================================== --}}
        <div x-show="activeTab === 'foto'" class="space-y-5">

            {{-- FORM TAMBAH FOTO LANGSUNG DI HALAMAN (BUKAN POP-UP) --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 sm:p-6 shadow-xs">
                <div class="mb-4">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Tambah Foto Dokumentasi Baru</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Unggah foto fasilitas, pelayanan medis, atau kegiatan ke dalam galeri publik.</p>
                </div>

                <form action="{{ route('admin.media.gallery.photo.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                        <div class="lg:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Judul Foto / Keterangan *</label>
                            <input type="text" name="title" required placeholder="Contoh: Gedung Instalasi Bedah Sentral Modern"
                                   class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Kategori *</label>
                            <select name="category" required
                                    class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                                <option value="Fasilitas RS">Fasilitas RS (Tab Foto)</option>
                                <option value="Pelayanan Medis">Pelayanan Medis (Tab Foto)</option>
                                <option value="Penunjang Medis">Penunjang Medis (Tab Foto)</option>
                                <option value="Kegiatan & PKRS">Kegiatan &amp; PKRS (Tab Kegiatan)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Tahun Dokumentasi</label>
                            <input type="text" name="date" value="{{ date('Y') }}"
                                   class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                        </div>

                        <div class="sm:col-span-2 lg:col-span-4">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Deskripsi Singkat (Opsional)</label>
                            <input type="text" name="desc" placeholder="Contoh: Kegiatan penyuluhan kesehatan bersama tim PKRS..."
                                   class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                        </div>

                        {{-- Upload File & URL Gambar dengan Pratinjau di Sebelah Kiri --}}
                        <div class="sm:col-span-2 lg:col-span-4 p-3.5 rounded-2xl bg-slate-50/80 dark:bg-slate-900/50 border border-slate-200/80 dark:border-slate-700">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                                {{-- Kotak Pratinjau di Sebelah Kiri --}}
                                <div class="w-full sm:w-36 aspect-[16/10] rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 flex items-center justify-center shrink-0 shadow-2xs">
                                    <template x-if="addPhotoPreview || addPhotoUrl">
                                        <img :src="addPhotoPreview || addPhotoUrl" alt="Pratinjau Foto" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!addPhotoPreview && !addPhotoUrl">
                                        <div class="text-center p-2 text-slate-400">
                                            <svg class="w-5 h-5 mx-auto mb-0.5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            <span class="text-[10px] font-semibold block">Pratinjau Foto</span>
                                        </div>
                                    </template>
                                </div>

                                <div class="flex-1 w-full grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Upload File Gambar (Max 500 KB)</label>
                                        <input type="file" x-ref="addPhotoInput" name="image_file" accept="image/jpeg,image/png,image/webp" @change="onAddPhotoFile($event)"
                                               class="w-full text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 cursor-pointer">
                                        <p class="text-[10.5px] text-slate-400 mt-1">Otomatis dikonversi ke WebP agar tetap tajam di tampilan namun hemat memori hosting.</p>
                                        <p x-show="addPhotoError" x-text="addPhotoError" class="text-[11px] font-semibold text-rose-600 mt-1"></p>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Atau URL Gambar</label>
                                        <input type="text" name="image_url" x-model="addPhotoUrl" placeholder="https://..."
                                               class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-1">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                            Simpan Foto ke Galeri
                        </button>
                    </div>
                </form>
            </div>

            {{-- TABEL KELOLA FOTO (SCALABLE) --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-xs overflow-hidden">
            {{-- Toolbar Pencarian & Filter --}}
            <div class="p-4 border-b border-slate-100 dark:border-slate-700 flex flex-col lg:flex-row lg:items-center justify-between gap-3 bg-slate-50/50 dark:bg-slate-900/40">
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 flex-1">
                    <div class="relative flex-1 max-w-md">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text"
                               x-model="photoSearch"
                               placeholder="Cari judul, deskripsi, atau tahun foto..."
                               class="w-full h-9 pl-9 pr-8 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100 focus:border-[#007b83] outline-none">
                        <button type="button" x-show="photoSearch" @click="photoSearch = ''"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs font-bold cursor-pointer">✕</button>
                    </div>

                    <select x-model="photoCategory"
                            class="h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:border-[#007b83] outline-none cursor-pointer">
                        <option value="semua">Semua Kategori</option>
                        <option value="Fasilitas RS">Fasilitas RS</option>
                        <option value="Pelayanan Medis">Pelayanan Medis</option>
                        <option value="Penunjang Medis">Penunjang Medis</option>
                        <option value="Kegiatan & PKRS">Kegiatan &amp; PKRS</option>
                    </select>
                </div>

                <div class="text-[11px] text-slate-500 shrink-0">
                    Menampilkan <span class="font-bold text-[#007b83]" x-text="filteredPhotos.length"></span> foto
                    <span class="text-slate-400">· maks. 10 baris terlihat, gulir untuk lainnya</span>
                </div>
            </div>

            {{-- Tabel Foto (Maks. 10 baris terlihat, sisanya scroll vertikal) --}}
            <div class="overflow-auto max-h-[650px]" style="scrollbar-width: thin;">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 z-10">
                        <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-700 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3 px-4 w-12 text-center">#</th>
                            <th class="py-3 px-4 w-24">Foto</th>
                            <th class="py-3 px-4">Judul &amp; Deskripsi</th>
                            <th class="py-3 px-4 w-40">Kategori</th>
                            <th class="py-3 px-4 w-20 text-center">Tahun</th>
                            <th class="py-3 px-4 w-36 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70 text-xs">
                        <template x-for="(photo, i) in filteredPhotos" :key="'p-' + photo.origIndex">
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/70 transition">
                                <td class="py-2.5 px-4 text-center font-mono text-slate-400" x-text="i + 1"></td>
                                <td class="py-2.5 px-4">
                                    <a :href="photo.image" target="_blank" title="Lihat gambar penuh" class="block w-16 h-10 rounded-lg overflow-hidden bg-slate-100 border border-slate-200 dark:border-slate-700 shrink-0 group">
                                        <img :src="photo.image" :alt="photo.title"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform"
                                             onerror="this.onerror=null; this.src='{{ asset('images/rsud-building.png') }}';">
                                    </a>
                                </td>
                                <td class="py-2.5 px-4 max-w-md">
                                    <div class="font-bold text-slate-800 dark:text-slate-100 line-clamp-1" x-text="photo.title"></div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 line-clamp-1 mt-0.5" x-text="photo.desc || '—'"></div>
                                </td>
                                <td class="py-2.5 px-4">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-teal-50 text-[#007b83] dark:bg-teal-950/60 dark:text-teal-300 border border-teal-200/70 dark:border-teal-800 whitespace-nowrap"
                                          x-text="photo.category || 'Umum'"></span>
                                </td>
                                <td class="py-2.5 px-4 text-center font-mono text-slate-600 dark:text-slate-300" x-text="photo.date || '{{ date('Y') }}'"></td>
                                <td class="py-2.5 px-4 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button type="button"
                                                @click="openEditPhoto(photo)"
                                                class="px-2.5 py-1.5 text-[11px] font-bold text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200/70 rounded-lg transition cursor-pointer">
                                            Edit
                                        </button>
                                        <form :action="'{{ url('admin/media/gallery/photo') }}/' + photo.origIndex" method="POST" onsubmit="return confirm('Hapus foto ini dari galeri?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 text-[11px] font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/70 rounded-lg transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        </template>

                        <template x-if="filteredPhotos.length === 0">
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-400 text-xs">
                                    Tidak ada foto yang sesuai dengan pencarian atau filter.
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            </div>
        </div>

        {{-- ========================================== --}}
        {{-- TAB 2: FORM TAMBAH VIDEO + TABEL VIDEO     --}}
        {{-- ========================================== --}}
        <div x-show="activeTab === 'video'" x-cloak style="display: none;" class="space-y-5">

            {{-- FORM TAMBAH VIDEO LANGSUNG DI HALAMAN (BUKAN POP-UP) --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-5 sm:p-6 shadow-xs">
                <div class="mb-4">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Tambah Video Resmi / Edukasi Baru</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Masukkan tautan YouTube video profil rumah sakit atau video penyuluhan PKRS—durasi otomatis terdeteksi.</p>
                </div>

                <form action="{{ route('admin.media.gallery.video.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3.5">
                        <div class="lg:col-span-5">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Judul Video *</label>
                            <input type="text" name="title" required placeholder="Contoh: Profil Pelayanan RSUD R.A.A. Tjokronegoro"
                                   class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                        </div>

                        <div class="lg:col-span-5">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">URL / ID YouTube *</label>
                            <input type="text" name="youtube_url" x-model="addVideo.youtube_url"
                                   @input="fetchYoutubeDuration(addVideo.youtube_url, addVideo)"
                                   required placeholder="https://www.youtube.com/watch?v=..."
                                   class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                        </div>

                        <div class="lg:col-span-2">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                Durasi <span x-show="fetchingDuration" class="text-[10px] text-[#007b83] font-normal">(deteksi...)</span>
                            </label>
                            <input type="text" name="duration" x-model="addVideo.duration" placeholder="Otomatis"
                                   class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                        </div>

                        <div class="sm:col-span-2 lg:col-span-12">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Deskripsi Singkat</label>
                            <input type="text" name="desc" placeholder="Penjelasan singkat konten video..."
                                   class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                        </div>
                    </div>

                    <div class="flex justify-end pt-1">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                            Simpan Video ke Galeri
                        </button>
                    </div>
                </form>
            </div>

            {{-- TABEL KELOLA VIDEO (SCALABLE) --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-xs overflow-hidden">
            {{-- Toolbar Pencarian Video --}}
            <div class="p-4 border-b border-slate-100 dark:border-slate-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50 dark:bg-slate-900/40">
                <div class="relative flex-1 max-w-md">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text"
                           x-model="videoSearch"
                           placeholder="Cari judul, deskripsi, atau ID YouTube..."
                           class="w-full h-9 pl-9 pr-8 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-xs text-slate-800 dark:text-slate-100 focus:border-[#007b83] outline-none">
                    <button type="button" x-show="videoSearch" @click="videoSearch = ''"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs font-bold cursor-pointer">✕</button>
                </div>

                <div class="text-[11px] text-slate-500 shrink-0">
                    Menampilkan <span class="font-bold text-[#007b83]" x-text="filteredVideos.length"></span> video
                    <span class="text-slate-400">· maks. 10 baris terlihat, gulir untuk lainnya</span>
                </div>
            </div>

            {{-- Tabel Video (Maks. 10 baris terlihat, sisanya scroll vertikal) --}}
            <div class="overflow-auto max-h-[690px]" style="scrollbar-width: thin;">
                <table class="w-full text-left border-collapse">
                    <thead class="sticky top-0 z-10">
                        <tr class="bg-slate-50 dark:bg-slate-900 border-b border-slate-200/80 dark:border-slate-700 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="py-3 px-4 w-12 text-center">#</th>
                            <th class="py-3 px-4 w-28">Thumbnail</th>
                            <th class="py-3 px-4">Judul &amp; Deskripsi Video</th>
                            <th class="py-3 px-4 w-28">Durasi</th>
                            <th class="py-3 px-4 w-44 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/70 text-xs">
                        <template x-for="(video, i) in filteredVideos" :key="'v-' + video.origIndex">
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/70 transition">
                                <td class="py-2.5 px-4 text-center font-mono text-slate-400" x-text="i + 1"></td>
                                <td class="py-2.5 px-4">
                                    <a :href="'https://www.youtube.com/watch?v=' + video.youtube_id" target="_blank" rel="noopener noreferrer"
                                       class="relative block w-20 h-11 rounded-lg overflow-hidden bg-slate-900 border border-slate-200 dark:border-slate-700 shrink-0 group">
                                        <img :src="'https://img.youtube.com/vi/' + video.youtube_id + '/mqdefault.jpg'" :alt="video.title"
                                             class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform">
                                        <span class="absolute inset-0 flex items-center justify-center">
                                            <span class="w-6 h-6 rounded-full bg-red-600/90 text-white flex items-center justify-center text-[9px] shadow">▶</span>
                                        </span>
                                    </a>
                                </td>
                                <td class="py-2.5 px-4 max-w-md">
                                    <div class="font-bold text-slate-800 dark:text-slate-100 line-clamp-1" x-text="video.title"></div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400 line-clamp-1 mt-0.5" x-text="video.desc || '—'"></div>
                                </td>
                                <td class="py-2.5 px-4">
                                    <div class="font-semibold text-slate-700 dark:text-slate-200" x-text="video.duration || '00:00'"></div>
                                </td>
                                <td class="py-2.5 px-4 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a :href="'https://www.youtube.com/watch?v=' + video.youtube_id" target="_blank" rel="noopener noreferrer"
                                           class="px-2.5 py-1.5 text-[11px] font-bold text-[#007b83] bg-teal-50 hover:bg-teal-100 border border-teal-200/70 rounded-lg transition">
                                            Tonton
                                        </a>
                                        <button type="button"
                                                @click="openEditVideo(video)"
                                                class="px-2.5 py-1.5 text-[11px] font-bold text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200/70 rounded-lg transition cursor-pointer">
                                            Edit
                                        </button>
                                        <form :action="'{{ url('admin/media/gallery/video') }}/' + video.origIndex" method="POST" onsubmit="return confirm('Hapus video ini dari galeri?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 text-[11px] font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/70 rounded-lg transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        </template>

                        <template x-if="filteredVideos.length === 0">
                            <tr>
                                <td colspan="5" class="py-12 text-center text-slate-400 text-xs">
                                    Tidak ada video yang sesuai dengan pencarian.
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            </div>
        </div>

        {{-- ========================================== --}}
        {{-- MODAL EDIT FOTO GALERI                     --}}
        {{-- ========================================== --}}
        <div x-show="editPhotoModal"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-950/60 backdrop-blur-xs overflow-y-auto"
             @click.self="editPhotoModal = false">
            <div class="w-full max-w-2xl max-h-[92vh] flex flex-col bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden my-auto">
                <div class="shrink-0 flex items-center justify-between px-5 py-3.5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/50">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Edit Foto Galeri</h3>
                    <button type="button" @click="editPhotoModal = false" class="w-7 h-7 rounded-full bg-slate-200/70 hover:bg-slate-300 text-slate-600 flex items-center justify-center text-xs font-bold cursor-pointer">✕</button>
                </div>

                <form :action="editPhotoAction" method="POST" enctype="multipart/form-data" class="flex-1 min-h-0 flex flex-col overflow-hidden">
                    @csrf
                    @method('PUT')

                    <div class="flex-1 overflow-y-auto p-5 space-y-3.5" style="scrollbar-width: thin;">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Judul Foto / Keterangan *</label>
                                <input type="text" name="title" x-model="editPhoto.title" required
                                       class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Kategori *</label>
                                <select name="category" x-model="editPhoto.category" required
                                        class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                                    <option value="Fasilitas RS">Fasilitas RS (Tab Foto)</option>
                                    <option value="Pelayanan Medis">Pelayanan Medis (Tab Foto)</option>
                                    <option value="Penunjang Medis">Penunjang Medis (Tab Foto)</option>
                                    <option value="Kegiatan & PKRS">Kegiatan &amp; PKRS (Tab Kegiatan)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Tahun Dokumentasi</label>
                                <input type="text" name="date" x-model="editPhoto.date"
                                       class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Deskripsi Singkat (Opsional)</label>
                                <input type="text" name="desc" x-model="editPhoto.desc"
                                       class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                            </div>

                            {{-- Upload & URL dengan Pratinjau di Sebelah Kiri --}}
                            <div class="sm:col-span-2 p-3 rounded-2xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200/80 dark:border-slate-700">
                                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3.5">
                                    <div class="w-full sm:w-32 aspect-[16/10] rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-slate-200 shrink-0 shadow-2xs">
                                        <img :src="editPhotoPreview || editPhoto.image" alt="Pratinjau" class="w-full h-full object-cover">
                                    </div>

                                    <div class="flex-1 w-full space-y-2.5">
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Ganti File Gambar (Opsional, Max 500 KB)</label>
                                            <input type="file" x-ref="editPhotoInput" name="image_file" accept="image/jpeg,image/png,image/webp" @change="onEditPhotoChange($event)"
                                                   class="w-full text-[11px] text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-semibold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 cursor-pointer">
                                            <p class="text-[10.5px] text-slate-400 mt-1">Otomatis dikonversi ke WebP agar tetap tajam &amp; hemat memori hosting.</p>
                                            <p x-show="editPhotoError" x-text="editPhotoError" class="text-[11px] font-semibold text-rose-600 mt-1"></p>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Atau Ubah URL Gambar</label>
                                            <input type="text" name="image_url" x-model="editPhoto.image"
                                                   class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="shrink-0 flex items-center justify-end gap-2 px-5 py-3.5 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/40">
                        <button type="button" @click="editPhotoModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ========================================== --}}
        {{-- MODAL EDIT VIDEO GALERI                    --}}
        {{-- ========================================== --}}
        <div x-show="editVideoModal"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-950/60 backdrop-blur-xs overflow-y-auto"
             @click.self="editVideoModal = false">
            <div class="w-full max-w-lg max-h-[92vh] flex flex-col bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden my-auto">
                <div class="shrink-0 flex items-center justify-between px-5 py-3.5 border-b border-slate-100 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/50">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">Edit Video Galeri</h3>
                    <button type="button" @click="editVideoModal = false" class="w-7 h-7 rounded-full bg-slate-200/70 hover:bg-slate-300 text-slate-600 flex items-center justify-center text-xs font-bold cursor-pointer">✕</button>
                </div>

                <form :action="editVideoAction" method="POST" class="flex-1 min-h-0 flex flex-col overflow-hidden">
                    @csrf
                    @method('PUT')

                    <div class="flex-1 overflow-y-auto p-5 space-y-3.5" style="scrollbar-width: thin;">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Judul Video *</label>
                            <input type="text" name="title" x-model="editVideo.title" required
                                   class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">URL / ID YouTube *</label>
                                <input type="text" name="youtube_url" x-model="editVideo.youtube_url"
                                       @input="fetchYoutubeDuration(editVideo.youtube_url, editVideo)"
                                       required
                                       class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                    Durasi <span x-show="fetchingDuration" class="text-[10px] text-[#007b83] font-normal">(sinkron...)</span>
                                </label>
                                <input type="text" name="duration" x-model="editVideo.duration" placeholder="Otomatis dari YouTube"
                                       class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Deskripsi Singkat</label>
                            <input type="text" name="desc" x-model="editVideo.desc"
                                   class="w-full h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83]">
                        </div>
                    </div>

                    <div class="shrink-0 flex items-center justify-end gap-2 px-5 py-3.5 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/40">
                        <button type="button" @click="editVideoModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layouts.admin>
