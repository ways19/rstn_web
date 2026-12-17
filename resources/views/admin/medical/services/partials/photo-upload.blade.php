@php
    $galleryPhotos = isset($service) ? $service->getGalleryPhotos() : [];
    $panoramaItems = isset($service) ? $service->getPanoramaItems() : [];
    $defaultTab = (empty($galleryPhotos) && !empty($panoramaItems)) ? 'pano' : 'gallery';
@endphp

<div
    x-data="{
        activeTab: '{{ $defaultTab }}',
        normalPhotos: {{ Js::from(array_map(fn($src) => ['src' => $src, 'isNew' => false], $galleryPhotos)) }},
        deletedNormalPhotos: [],
        urlInputVal: '',

        panoItems: {{ Js::from(array_map(fn($item, $i) => [
            'uid' => 'saved-' . $i . '-' . md5($item['src']),
            'src' => $item['src'],
            'label' => $item['label'] ?? '',
            'isNew' => false,
            'fileIndex' => null,
        ], $panoramaItems, array_keys($panoramaItems))) }},
        deletedPanoSrcs: [],
        panoUrlInputVal: '',
        panoLabelInputVal: '',
        panoFilesBuffer: [],

        get hasPano() {
            return this.panoItems.length > 0;
        },

        addNormalFiles(event) {
            const files = event.target.files;
            if (!files || files.length === 0) return;
            Array.from(files).forEach(file => {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.normalPhotos.push({
                        src: e.target.result,
                        isNew: true
                    });
                };
                reader.readAsDataURL(file);
            });
        },

        addNormalUrl() {
            const url = this.urlInputVal.trim();
            if (!url) return;
            if (!this.normalPhotos.some(p => p.src === url)) {
                this.normalPhotos.push({
                    src: url,
                    isNew: false
                });
            }
            this.urlInputVal = '';
        },

        removePhoto(index) {
            const target = this.normalPhotos[index];
            if (target && !target.isNew) {
                this.deletedNormalPhotos.push(target.src);
            }
            this.normalPhotos.splice(index, 1);
        },

        makePrimary(index) {
            if (index <= 0 || index >= this.normalPhotos.length) return;
            const item = this.normalPhotos.splice(index, 1)[0];
            this.normalPhotos.unshift(item);
        },

        syncPanoFileInput() {
            if (!this.$refs.panoFileInput || typeof DataTransfer === 'undefined') return;
            const dt = new DataTransfer();
            this.panoFilesBuffer.forEach(file => dt.items.add(file));
            this.$refs.panoFileInput.files = dt.files;
        },

        addPanoFiles(event) {
            const files = event.target.files;
            if (!files || files.length === 0) return;

            const MIN_WIDTH = 4000;
            const MIN_HEIGHT = 2000;

            Array.from(files).forEach(file => {
                const fileIndex = this.panoFilesBuffer.length;
                this.panoFilesBuffer.push(file);
                const defaultLabel = file.name.replace(/\.[^/.]+$/, '').replace(/[-_]+/g, ' ');
                const uid = 'new-' + Date.now() + '-' + Math.random().toString(36).slice(2, 7);

                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = new Image();
                    img.onload = () => {
                        const w = img.naturalWidth;
                        const h = img.naturalHeight;
                        const isTooSmall = w < MIN_WIDTH || h < MIN_HEIGHT;
                        this.panoItems.push({
                            uid,
                            src: e.target.result,
                            label: defaultLabel,
                            isNew: true,
                            fileIndex,
                            resWidth: w,
                            resHeight: h,
                            resWarning: isTooSmall,
                        });
                    };
                    img.onerror = () => {
                        this.panoItems.push({
                            uid,
                            src: e.target.result,
                            label: defaultLabel,
                            isNew: true,
                            fileIndex,
                            resWidth: null,
                            resHeight: null,
                            resWarning: false,
                        });
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            });

            this.syncPanoFileInput();
        },

        normalizePanoUrl(input) {
            const value = input.trim();

            const iframeMatch = value.match(/<iframe\b[^>]*\bsrc\s*=\s*([^\s>]+)/i);
            if (iframeMatch) {
                return iframeMatch[1].replace(/^[\x22\x27]|[\x22\x27]$/g, '');
            }

            return value;
        },

        addPanoUrl() {
            const url = this.normalizePanoUrl(this.panoUrlInputVal);
            if (!url) return;
            if (!this.panoItems.some(p => p.src === url)) {
                this.panoItems.push({
                    uid: 'url-' + Date.now() + '-' + Math.random().toString(36).slice(2, 7),
                    src: url,
                    label: this.panoLabelInputVal.trim(),
                    isNew: false,
                    fileIndex: null,
                });
            }
            this.panoUrlInputVal = '';
            this.panoLabelInputVal = '';
        },

        removePanoItem(index) {
            const target = this.panoItems[index];
            if (!target) return;

            if (target.isNew && target.fileIndex !== null) {
                const removedIdx = target.fileIndex;
                this.panoFilesBuffer.splice(removedIdx, 1);
                this.panoItems.forEach(item => {
                    if (item.isNew && item.fileIndex !== null && item.fileIndex > removedIdx) {
                        item.fileIndex -= 1;
                    }
                });
                this.syncPanoFileInput();
            } else if (!target.isNew) {
                this.deletedPanoSrcs.push(target.src);
            }

            this.panoItems.splice(index, 1);
        },

        makePrimaryPano(index) {
            if (index <= 0 || index >= this.panoItems.length) return;
            const item = this.panoItems.splice(index, 1)[0];
            this.panoItems.unshift(item);
        }
    }"
    class="p-4 rounded-2xl bg-white border border-slate-200 shadow-2xs space-y-4"
>
    <!-- Hidden inputs to submit mode & flags -->
    <input type="hidden" name="photo_mode" value="both">
    <input type="hidden" name="remove_image" :value="normalPhotos.length === 0 ? '1' : '0'">
    <input type="hidden" name="remove_image_360" :value="panoItems.length === 0 ? '1' : '0'">

    <!-- Hidden inputs for gallery synchronization -->
    <template x-for="p in normalPhotos.filter(x => !x.isNew)" :key="p.src">
        <input type="hidden" name="existing_gallery[]" :value="p.src">
    </template>
    <template x-for="deleted in deletedNormalPhotos" :key="deleted">
        <input type="hidden" name="deleted_gallery[]" :value="deleted">
    </template>

    <!-- Hidden inputs for multi-360 synchronization -->
    <template x-for="p360 in panoItems.filter(x => !x.isNew)" :key="'ex-' + p360.uid">
        <input type="hidden" name="existing_gallery_360[]" :value="p360.src">
    </template>
    <template x-for="p360 in panoItems.filter(x => !x.isNew)" :key="'exl-' + p360.uid">
        <input type="hidden" name="existing_gallery_360_labels[]" :value="p360.label">
    </template>
    <template x-for="p360 in panoItems.filter(x => x.isNew)" :key="'nwl-' + p360.uid">
        <input type="hidden" name="gallery_360_new_labels[]" :value="p360.label">
    </template>
    <template x-for="del360 in deletedPanoSrcs" :key="'del360-' + del360">
        <input type="hidden" name="deleted_gallery_360[]" :value="del360">
    </template>

    <!-- TAB NAVIGASI BERSIMPEL & RAPI -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 border-b border-slate-100 pb-3">
        <div class="inline-flex rounded-xl bg-slate-100 p-1 gap-1 text-xs font-semibold">
            <!-- Tab 1: Galeri Foto Biasa -->
            <button
                type="button"
                @click="activeTab = 'gallery'"
                :class="activeTab === 'gallery'
                    ? 'bg-white text-[#007b83] shadow-xs font-bold'
                    : 'text-slate-600 hover:text-slate-900'"
                class="px-3.5 py-1.5 rounded-lg flex items-center gap-2 transition cursor-pointer"
            >
                <span>📷</span>
                <span>Galeri Foto Ruangan</span>
                <span
                    class="px-1.5 py-0.2 rounded-full text-[10px] font-bold"
                    :class="activeTab === 'gallery' ? 'bg-teal-50 text-teal-800 border border-teal-200' : 'bg-slate-200/80 text-slate-600'"
                    x-text="normalPhotos.length"
                ></span>
            </button>

            <!-- Tab 2: Foto 360° Virtual Tour -->
            <button
                type="button"
                @click="activeTab = 'pano'"
                :class="activeTab === 'pano'
                    ? 'bg-white text-[#007b83] shadow-xs font-bold'
                    : 'text-slate-600 hover:text-slate-900'"
                class="px-3.5 py-1.5 rounded-lg flex items-center gap-2 transition cursor-pointer"
            >
                <span>🌐</span>
                <span>Foto 360° Virtual Tour</span>
                <span
                    class="px-1.5 py-0.2 rounded-full text-[10px] font-bold"
                    :class="hasPano ? 'bg-teal-50 text-teal-800 border border-teal-200' : 'bg-slate-200/80 text-slate-500'"
                    x-text="panoItems.length"
                ></span>
            </button>
        </div>

        <span class="text-[11px] text-slate-400">
            <template x-if="activeTab === 'gallery'">
                <span>Opsional. Bisa foto biasa saja, atau dikombinasikan dengan 360°.</span>
            </template>
            <template x-if="activeTab === 'pano'">
                <span>Opsional. Bisa foto 360° saja, atau dikombinasikan dengan foto biasa.</span>
            </template>
        </span>
    </div>

    <!-- TAB 1: KONTEN GALERI FOTO BIASA -->
    <div x-show="activeTab === 'gallery'" x-cloak class="space-y-3.5">
        <!-- Grid Galeri Foto & Tombol Upload Dashed -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2.5">
            <!-- Looping Kartu Foto -->
            <template x-for="(photo, index) in normalPhotos" :key="index">
                <div class="relative aspect-video rounded-xl overflow-hidden border border-slate-200 bg-slate-100 group shadow-2xs">
                    <img
                        :src="photo.src"
                        alt="Foto Ruangan"
                        class="w-full h-full object-cover transition-transform duration-200 group-hover:scale-105"
                    >

                    <!-- Badge Foto Utama (#1) atau Nomor Urut -->
                    <div class="absolute top-1.5 left-1.5 pointer-events-none">
                        <template x-if="index === 0">
                            <span class="px-1.5 py-0.5 rounded text-[9.5px] font-bold bg-[#007b83] text-white shadow-xs flex items-center gap-1">
                                <span>★</span> Utama
                            </span>
                        </template>
                        <template x-if="index > 0">
                            <span class="px-1.5 py-0.5 rounded text-[9.5px] font-semibold bg-black/60 backdrop-blur-xs text-white" x-text="'#' + (index + 1)"></span>
                        </template>
                    </div>

                    <!-- Tombol Hapus Pojok Kanan Atas -->
                    <button
                        type="button"
                        @click.stop="removePhoto(index)"
                        class="absolute top-1.5 right-1.5 w-6 h-6 rounded-md bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center text-xs font-bold shadow-xs transition cursor-pointer opacity-90 sm:opacity-0 sm:group-hover:opacity-100"
                        title="Hapus foto ini"
                    >
                        &times;
                    </button>

                    <!-- Tombol Jadikan Utama (Hover) -->
                    <template x-if="index > 0">
                        <button
                            type="button"
                            @click.stop="makePrimary(index)"
                            class="absolute bottom-1.5 inset-x-1.5 py-1 rounded-md bg-black/75 hover:bg-[#007b83] text-white text-[10px] font-semibold transition text-center opacity-0 group-hover:opacity-100 cursor-pointer shadow-xs backdrop-blur-xs"
                        >
                            Jadikan Utama
                        </button>
                    </template>
                </div>
            </template>

            <!-- Tile Dashed Tambah Foto Baru -->
            <label class="relative aspect-video rounded-xl border-2 border-dashed border-slate-300 hover:border-[#007b83] bg-slate-50/70 hover:bg-teal-50/40 flex flex-col items-center justify-center text-center p-2 transition cursor-pointer group">
                <input
                    type="file"
                    name="gallery_files[]"
                    accept=".jpg,.jpeg,.png,.webp"
                    multiple
                    @change="addNormalFiles($event)"
                    class="sr-only"
                >
                <div class="w-7 h-7 rounded-full bg-teal-50 group-hover:bg-[#007b83] text-[#007b83] group-hover:text-white flex items-center justify-center transition shadow-2xs mb-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                </div>
                <span class="text-[11px] font-bold text-slate-700 group-hover:text-[#007b83] transition">
                    + Tambah Foto
                </span>
                <span class="text-[9.5px] text-slate-400">Bisa pilih banyak</span>
            </label>
        </div>

        <!-- Input URL Tambahan (Simple & Rapi) -->
        <div class="pt-2 border-t border-slate-100 flex items-center gap-2">
            <input
                type="text"
                x-model="urlInputVal"
                @keydown.enter.prevent="addNormalUrl()"
                placeholder="Atau tempel URL gambar (https://...)..."
                class="flex-1 px-3 py-1.5 bg-slate-50 rounded-lg border border-slate-200 text-xs focus:ring-1 focus:ring-teal-600 focus:outline-none focus:bg-white"
            >
            <button
                type="button"
                @click="addNormalUrl()"
                class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-teal-50 text-slate-700 hover:text-teal-800 border border-slate-200 hover:border-teal-200 text-xs font-semibold transition shrink-0 cursor-pointer"
            >
                + URL
            </button>
        </div>
    </div>

    <!-- TAB 2: KONTEN FOTO 360° VIRTUAL TOUR (MULTI-SCENE) -->
    <div x-show="activeTab === 'pano'" x-cloak class="space-y-3.5">
        {{-- Satu input file multi-upload 360° yang terakumulasi via DataTransfer --}}
        <input
            type="file"
            name="gallery_360_files[]"
            x-ref="panoFileInput"
            accept="image/*"
            multiple
            @change="addPanoFiles($event)"
            class="sr-only"
        >

        <!-- Daftar Foto 360° yang Sudah Ada / Baru Dipilih -->
        <div x-show="panoItems.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <template x-for="(item, idx) in panoItems" :key="item.uid">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 space-y-2.5 flex flex-col justify-between">
                    <div class="flex items-start gap-3">
                        <div class="relative w-20 h-14 rounded-lg overflow-hidden bg-slate-900 border border-slate-200 shrink-0">
                            <template x-if="item.src && !item.src.includes('<iframe') && !item.src.includes('google.com/maps/embed') && !item.src.includes('kuula.co') && !item.src.includes('matterport.com')">
                                <img :src="item.src" alt="Preview 360" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!item.src || item.src.includes('<iframe') || item.src.includes('google.com/maps/embed') || item.src.includes('kuula.co') || item.src.includes('matterport.com')">
                                <div class="w-full h-full flex items-center justify-center text-teal-300 text-xs font-bold">360°</div>
                            </template>
                            <span class="absolute top-1 left-1 px-1.5 py-0.5 rounded bg-black/65 text-white text-[9px] font-bold"
                                  x-text="'#' + (idx + 1)"></span>
                            {{-- Badge resolusi: tampil hanya untuk file baru yang sudah diukur --}}
                            <template x-if="item.isNew && item.resWidth">
                                <span
                                    class="absolute bottom-1 inset-x-1 py-0.5 rounded text-center text-[8px] font-bold leading-tight"
                                    :class="item.resWarning
                                        ? 'bg-amber-500/90 text-white'
                                        : 'bg-teal-600/90 text-white'"
                                    x-text="item.resWidth + '×' + item.resHeight"
                                ></span>
                            </template>
                        </div>

                        <div class="min-w-0 flex-1 space-y-1">
                            <div class="flex items-center justify-between gap-1">
                                <span class="text-[10px] font-bold uppercase tracking-wider"
                                      :class="item.isNew ? 'text-amber-600' : 'text-[#007b83]'"
                                      x-text="item.isNew ? 'Baru (Siap Disimpan)' : (idx === 0 ? 'Utama • Tersimpan' : 'Tersimpan')"></span>
                                <div class="flex items-center gap-1">
                                    <button
                                        type="button"
                                        x-show="idx > 0 && !item.isNew"
                                        @click="makePrimaryPano(idx)"
                                        class="px-1.5 py-0.5 rounded bg-white hover:bg-teal-50 text-slate-600 hover:text-[#007b83] border border-slate-200 text-[10px] font-semibold cursor-pointer transition"
                                        title="Jadikan sudut utama (#1)"
                                    >
                                        Utama
                                    </button>
                                    <button
                                        type="button"
                                        @click="removePanoItem(idx)"
                                        class="px-1.5 py-0.5 rounded bg-rose-50 hover:bg-rose-100 text-rose-700 text-[10px] font-bold cursor-pointer transition"
                                        title="Hapus foto 360° ini"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            {{-- Peringatan resolusi terlalu kecil --}}
                            <template x-if="item.resWarning">
                                <p class="flex items-start gap-1.5 rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-[10.5px] leading-snug text-amber-800">
                                    <svg class="mt-px w-3.5 h-3.5 shrink-0 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                                    <span>Resolusi <strong x-text="item.resWidth + '×' + item.resHeight + 'px'"></strong> terlalu kecil. Minimum <strong>4000×2000px</strong> agar tampil tajam di web. Foto mungkin terlihat blur/pecah.</span>
                                </p>
                            </template>

                            <input
                                type="text"
                                x-model="item.label"
                                placeholder="Label sudut (misal: Area Tempat Tidur, Kamar Mandi)..."
                                class="w-full px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-[11px] font-semibold text-slate-800 placeholder-slate-400 focus:ring-1 focus:ring-teal-600 focus:outline-none"
                            >
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Tombol Tambah Foto 360° (Bisa Pilih Banyak) -->
        <button
            type="button"
            @click="$refs.panoFileInput.click()"
            class="w-full border-2 border-dashed border-slate-300 hover:border-[#007b83] bg-slate-50/70 hover:bg-teal-50/40 rounded-xl p-4 sm:p-5 flex flex-col items-center justify-center text-center cursor-pointer transition group"
        >
            <div class="w-8 h-8 rounded-full bg-teal-50 group-hover:bg-[#007b83] text-[#007b83] group-hover:text-white flex items-center justify-center transition shadow-2xs mb-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
            </div>
            <span class="text-xs font-bold text-slate-800 group-hover:text-[#007b83] transition">
                + Tambah Foto 360° dari Komputer (Bisa Pilih Banyak)
            </span>
            <span class="text-[10.5px] text-slate-400 mt-0.5">Rasio 2:1 (Equirectangular) · <strong class="text-slate-600">Min. 4000×2000px</strong> agar tampil tajam · JPG / PNG / WebP · Maks. 15 MB</span>
        </button>

        <!-- Input Tambah URL / Embed 360° Opsional -->
        <div class="pt-2 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
            <input
                type="text"
                x-model="panoUrlInputVal"
                @keydown.enter.prevent="addPanoUrl()"
                placeholder="URL embed 360° (kuula.co, matterport.com, dsb.) atau kode embed lengkap..."
                class="sm:col-span-6 px-3 py-2 bg-slate-50 rounded-lg border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:outline-none focus:bg-white"
            >
            <input
                type="text"
                x-model="panoLabelInputVal"
                @keydown.enter.prevent="addPanoUrl()"
                placeholder="Label sudut (opsional)..."
                class="sm:col-span-3 px-3 py-2 bg-slate-50 rounded-lg border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:outline-none focus:bg-white"
            >
            <button
                type="button"
                @click="addPanoUrl()"
                class="sm:col-span-3 inline-flex items-center justify-center gap-2 px-3 py-2.5 rounded-lg bg-[#007b83] hover:bg-[#00666d] active:bg-[#005b64] text-white border border-teal-700 text-xs font-extrabold shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/></svg>
                <span>Tambah ke daftar</span>
            </button>
        </div>
        <p class="rounded-xl border border-teal-200 bg-teal-50 px-3 py-2 text-[11px] leading-relaxed text-teal-900">
            <span class="font-extrabold">Langkah 1:</span> Klik <strong>Tambah ke daftar</strong> agar URL masuk ke preview di atas.
            <span class="mx-1 text-teal-500">›</span>
            <span class="font-extrabold">Langkah 2:</span> Klik <strong>Perbarui Layanan</strong> di bawah agar tersimpan dan tampil di web publik.
        </p>
    </div>
</div>
