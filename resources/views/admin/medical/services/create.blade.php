<x-layouts.admin title="Tambah Layanan Baru">
<div class="w-full space-y-4">
    <!-- Header & Navigasi Kembali -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-base md:text-lg font-bold text-slate-900 dark:text-white">Tambah Layanan Baru</h1>
            <p class="text-xs text-slate-500">Tambahkan layanan, poliklinik spesialis, atau ruangan rawat inap baru ke dalam portal publik.</p>
        </div>
        <a href="{{ route('admin.services.index') }}" 
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-semibold shadow-2xs transition self-start sm:self-auto flex-shrink-0">
            <span>&larr;</span>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    @php
        $rawatJalanParent = $parentServices->first(fn($p) => $p->slug === 'rawat-jalan' || str_contains(strtolower($p->title), 'rawat jalan'));
        $rawatJalanParentId = $rawatJalanParent ? (string)$rawatJalanParent->id : '2';
    @endphp

    <!-- Card Form Utama -->
    <div class="w-full bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6" x-data="{
        parentId: '{{ old('parent_id', request('parent_id', '')) }}',
        category: '{{ old('category', request('category', 'rawat-jalan')) }}',
        rawatJalanId: '{{ $rawatJalanParentId }}',
        get isPoliRawatJalan() {
            return Boolean(this.parentId && String(this.parentId) === String(this.rawatJalanId));
        },
        get isChild() {
            return Boolean(this.parentId && String(this.parentId).trim() !== '');
        }
    }">
        <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
            @csrf

            <!-- BAGIAN 1: IDENTITAS & KATEGORI LAYANAN -->
            <div class="space-y-4">
                <div class="border-b border-slate-100 pb-2">
                    <h2 class="font-bold text-slate-900 text-sm">1. Informasi Utama Layanan</h2>
                    <p class="text-[11px] text-slate-500">Nama layanan, hierarki induk, dan pengelompokan kategori.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Layanan *</label>
                        <input type="text" name="title" required value="{{ old('title') }}" placeholder="Contoh: Poli Mata / Ruang VIP Cendrawasih" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Induk Layanan (Opsional)</label>
                        <select name="parent_id" x-model="parentId" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:outline-none">
                            <option value="">— Layanan Utama (Tampil Mandiri) —</option>
                            @foreach($parentServices as $parent)
                                <option value="{{ $parent->id }}" {{ (old('parent_id') ?? request('parent_id')) == $parent->id ? 'selected' : '' }}>
                                    Sub-layanan dari: {{ $parent->title }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-slate-400 mt-1">Pilih <strong>Poliklinik Rawat Jalan</strong> jika ini poli spesialis, atau <strong>Instalasi Rawat Inap</strong> jika ini ruangan rawat inap.</p>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori *</label>
                        <select name="category" x-model="category" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:outline-none">
                            @php $selectedCat = old('category') ?? request('category', 'rawat-jalan'); @endphp
                            <option value="rawat-jalan" {{ $selectedCat == 'rawat-jalan' ? 'selected' : '' }}>Rawat Jalan</option>
                            <option value="rawat-inap" {{ $selectedCat == 'rawat-inap' ? 'selected' : '' }}>Rawat Inap</option>
                            <option value="darurat" {{ $selectedCat == 'darurat' ? 'selected' : '' }}>Gawat Darurat (24 Jam)</option>
                            <option value="unggulan" {{ $selectedCat == 'unggulan' ? 'selected' : '' }}>Layanan Unggulan</option>
                            <option value="penunjang" {{ $selectedCat == 'penunjang' ? 'selected' : '' }}>Penunjang Medis</option>
                            <option value="penunjang-non-medis" {{ $selectedCat == 'penunjang-non-medis' ? 'selected' : '' }}>Penunjang Non Medis</option>
                        </select>
                        <div x-show="category === 'unggulan'" x-transition class="mt-2 px-3 py-1.5 rounded-xl bg-amber-50/90 border border-amber-200/80 text-amber-900 flex items-center gap-1.5 text-xs shadow-2xs">
                            <span class="text-amber-600 shrink-0 text-xs">⭐</span>
                            <span class="font-medium text-[11px] text-amber-900">
                                Otomatis masuk ke <strong>Layanan Unggulan</strong> di beranda depan.
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BAGIAN 2: KONTEN DESKRIPSI & FASILITAS -->
            <div class="space-y-4 pt-2">
                <div class="border-b border-slate-100 pb-2">
                    <h2 class="font-bold text-slate-900 text-sm">2. Deskripsi &amp; Informasi Pelayanan</h2>
                    <p class="text-[11px] text-slate-500" x-text="isChild ? 'Teks penjelasan layanan yang akan dibaca oleh pengunjung website pada halaman detail.' : 'Teks penjelasan layanan yang akan dibaca oleh pengunjung website.'">
                        Teks penjelasan layanan yang akan dibaca oleh pengunjung website.
                    </p>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Ringkasan Singkat (Subtitle Card &amp; Header) *</label>
                    <textarea name="excerpt" rows="2" required placeholder="Teks ringkas yang tampil pada kartu preview layanan dan di bawah judul halaman..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:outline-none [field-sizing:content]">{{ old('excerpt') }}</textarea>
                    <p class="text-[11px] text-slate-400 mt-1" x-text="isChild ? 'Teks ini tampil tepat di bawah judul banner pada halaman detail.' : 'Teks ini tampil pada kartu preview layanan di halaman depan website (/layanan) dan di bawah judul.'">
                        Teks ini tampil pada kartu preview layanan di halaman depan website (/layanan) dan di bawah judul.
                    </p>
                </div>

                <div>
                    @include('admin.medical.services.partials.facilities-input')
                </div>

                <!-- Deskripsi & Prosedur Berdampingan -->
                <div class="grid grid-cols-1 gap-4" :class="isPoliRawatJalan ? 'lg:grid-cols-2' : ''">
                    <div :class="isPoliRawatJalan ? '' : 'col-span-full'">
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Lengkap Layanan *</label>
                        <textarea name="description" rows="4" required placeholder="Tuliskan deskripsi lengkap mengenai layanan, keunggulan, prosedur, dan standar penanganan..." class="w-full px-3.5 py-2 bg-slate-50 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:outline-none focus:bg-white leading-relaxed [field-sizing:content] min-h-[95px]">{{ old('description') }}</textarea>
                        <p class="text-[10px] text-slate-400 mt-1">Paragraf detail yang dibaca pasien di dalam halaman web.</p>
                    </div>

                    <div x-show="isPoliRawatJalan" x-cloak>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Alur &amp; Prosedur Pelayanan</label>
                        <textarea name="procedures_text" rows="4" placeholder="Pendaftaran online SAPA RSTN&#10;Verifikasi berkas administrasi&#10;Pemeriksaan tanda vital&#10;Konsultasi dokter DPJP" class="w-full px-3.5 py-2 bg-slate-50 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:outline-none focus:bg-white leading-relaxed [field-sizing:content] min-h-[95px]">{{ old('procedures_text', implode("\n", \App\Models\Service::defaultProcedures())) }}</textarea>
                        <p class="text-[10px] text-slate-400 mt-1">Tekan <kbd class="px-1 py-0.5 rounded bg-slate-100 border border-slate-300 font-mono text-[9px]">Enter</kbd> untuk memisahkan setiap tahapan alur.</p>
                    </div>
                </div>
            </div>

            <!-- BAGIAN 3 & 4: FOTO CARD & MEDIA DETAIL (STACKED VERTICAL) -->
            <div class="space-y-6 pt-3 border-t border-slate-100">
                <!-- 3. FOTO CARD / FLYER BROSUR -->
                <div x-show="!isChild" x-cloak class="space-y-2.5 w-full" x-data="{
                    previewCardPhoto: null,
                    cardUrlVal: '{{ addslashes(old('image_card', '')) }}',
                    handleCardFile(e) {
                        const file = e.target.files[0];
                        if (!file) { this.previewCardPhoto = null; return; }
                        const reader = new FileReader();
                        reader.onload = (ev) => { this.previewCardPhoto = ev.target.result; };
                        reader.readAsDataURL(file);
                    },
                    removeCard() {
                        this.previewCardPhoto = null;
                        this.cardUrlVal = '';
                        if (this.$refs.createCardFile) this.$refs.createCardFile.value = '';
                    }
                }">
                    <div class="border-b border-slate-100 pb-2 flex items-center justify-between">
                        <div>
                            <h2 class="font-bold text-slate-900 text-sm">3. Foto Sampul Card / Flyer Brosur Penawaran</h2>
                            <p class="text-[11px] text-slate-500">Tampil pada kartu preview layanan di /layanan dan flyer katalog di /penawaran.</p>
                        </div>
                        <span class="text-[10px] font-bold text-teal-800 bg-teal-50 border border-teal-200 px-2 py-0.5 rounded-full">Kartu &amp; Brosur</span>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-white border border-slate-200 shadow-2xs">
                        <div class="flex flex-col sm:flex-row items-center gap-3.5">
                            <!-- Thumbnail Preview Box (Kiri) -->
                            <div class="relative w-36 h-24 sm:w-44 sm:h-28 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shrink-0 shadow-2xs group">
                                <template x-if="previewCardPhoto">
                                    <img :src="previewCardPhoto" alt="Preview Baru" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!previewCardPhoto && cardUrlVal">
                                    <img :src="cardUrlVal" alt="Foto Kartu" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!previewCardPhoto && !cardUrlVal">
                                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 p-2 text-center bg-slate-50">
                                        <svg class="w-6 h-6 text-slate-300 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-[10px] text-slate-400 font-medium">Belum ada foto</span>
                                    </div>
                                </template>

                                <!-- Tombol Hapus Cepat -->
                                <button
                                    type="button"
                                    x-show="previewCardPhoto || cardUrlVal"
                                    @click="removeCard()"
                                    class="absolute top-1.5 right-1.5 w-6 h-6 rounded-md bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center text-xs font-bold shadow-xs transition cursor-pointer"
                                    title="Hapus foto kartu"
                                >
                                    &times;
                                </button>
                            </div>

                            <!-- Kontrol Upload & URL (Kanan) -->
                            <div class="flex-1 w-full space-y-2">
                                <label class="block text-xs font-semibold text-slate-700">Pilih / Ganti File Foto</label>
                                <input
                                    type="file"
                                    name="image_card_file"
                                    x-ref="createCardFile"
                                    accept="image/*"
                                    @change="handleCardFile($event)"
                                    class="w-full text-xs text-slate-600 file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer border border-slate-200 rounded-lg p-1 bg-slate-50"
                                >

                                <div class="pt-0.5">
                                    <input
                                        type="text"
                                        name="image_card"
                                        x-model="cardUrlVal"
                                        placeholder="Atau tempel URL gambar (https://...)..."
                                        class="w-full px-2.5 py-1.5 bg-slate-50 rounded-lg border border-slate-200 text-xs focus:ring-1 focus:ring-teal-600 focus:outline-none placeholder-slate-400 focus:bg-white"
                                    >
                                </div>
                                <p class="text-[10.5px] text-slate-400">Rasio 16:9 / 4:3. Format: JPG, PNG, atau WebP.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. MEDIA HALAMAN DETAIL (FOTO RUANGAN & 360°) -->
                <div class="space-y-2.5 w-full">
                    <div class="border-b border-slate-100 pb-2 flex items-center justify-between">
                        <div>
                            <h2 class="font-bold text-slate-900 text-sm" x-text="isChild ? '3. Media Halaman Detail (Foto Ruangan & 360°)' : '4. Media Halaman Detail (Foto Ruangan & 360°)'">
                                4. Media Halaman Detail
                            </h2>
                            <p class="text-[11px] text-slate-500">Tampil di halaman /layanan/{slug}.</p>
                        </div>
                        <span class="text-[10px] font-semibold text-slate-600 bg-slate-100 px-2 py-0.5 rounded-full">Ruangan &amp; 360°</span>
                    </div>

                    @include('admin.medical.services.partials.photo-upload')
                </div>
            </div>

            <!-- BAGIAN 5: STATUS & TOMBOL SIMPAN -->
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center space-x-2">
                    <input type="checkbox" name="is_active" value="1" checked id="active" class="rounded text-teal-600">
                    <label for="active" class="font-bold text-slate-700">Tampilkan Layanan di Web Publik</label>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition">Batal</a>
                    <button type="submit" class="px-6 py-2.5 bg-[#007b83] hover:bg-[#005b64] text-white font-bold rounded-xl shadow transition">Simpan Layanan</button>
                </div>
            </div>
        </form>
    </div>
</div>
</x-layouts.admin>
