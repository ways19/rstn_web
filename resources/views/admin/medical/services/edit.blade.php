<x-layouts.admin title="Edit Layanan: {{ $service->title }}">
@php
    $isParent = $service->children->isNotEmpty();
    $isRanap = ($service->slug === 'rawat-inap' || $service->category === 'rawat-inap');
    $subLabel = $isRanap ? 'Ruangan' : 'Poli';
    $subLabelPlural = $isRanap ? 'ruangan rawat inap' : 'poliklinik';
    $rawatJalanParent = $parentServices->first(fn($p) => $p->slug === 'rawat-jalan' || str_contains(strtolower($p->title), 'rawat jalan'));
    $rawatJalanParentId = $rawatJalanParent ? (string)$rawatJalanParent->id : '2';
@endphp

<div class="w-full space-y-5" x-data="{
    searchPoli: ''
}">
    <!-- Header & Navigasi -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-base md:text-lg font-bold text-slate-900 dark:text-white">
                    Edit Layanan: {{ $service->title }}
                </h1>
                @if($isParent)
                    <span class="px-2.5 py-0.5 rounded-full bg-teal-600 text-white text-[11px] font-bold">
                        Layanan Induk ({{ $service->children->count() }} {{ $subLabel }})
                    </span>
                @elseif(! empty($service->parent))
                    <span class="px-2.5 py-0.5 rounded-full bg-slate-200 text-slate-700 text-[11px] font-semibold">
                        Sub-{{ $subLabel }} dari {{ $service->parent->title }}
                    </span>
                @endif
            </div>
            <p class="text-xs text-slate-500 mt-0.5">
                @if($isParent)
                    Halaman ini adalah induk yang menampilkan direktori {{ $service->children->count() }} {{ $subLabelPlural }} di web publik.
                @else
                    Kelola informasi detail, fasilitas, alur prosedur, dokter, dan foto untuk {{ $service->title }}.
                @endif
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('services.detail', $service->slug) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-teal-200 bg-teal-50 hover:bg-teal-100 text-[#007b83] text-xs font-semibold transition">
                <span>Lihat di Web</span>
                <span class="text-[10px]">&nearr;</span>
            </a>
            <a href="{{ route('admin.services.index') }}" 
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-semibold shadow-2xs transition">
                <span>&larr;</span>
                <span>Kembali ke Daftar</span>
            </a>
        </div>
    </div>

    @php
        $rawatJalanParent = $parentServices->first(fn($p) => $p->slug === 'rawat-jalan' || str_contains(strtolower($p->title), 'rawat jalan'));
        $rawatJalanParentId = $rawatJalanParent ? (string)$rawatJalanParent->id : '2';
    @endphp

    @if($isParent)
        <!-- ========================================================================= -->
        <!-- MODE A: TAMPILAN CMS KHUSUS LAYANAN INDUK (SEPERTI RAWAT JALAN & RAWAT INAP) -->
        <!-- ========================================================================= -->

        <!-- 1. KARTU PENGATURAN INDUK CEPAT -->
        <div class="w-full bg-white p-5 sm:p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <span class="text-base">⚙️</span>
                    <h2 class="font-bold text-slate-900 text-xs uppercase tracking-wider">Identitas &amp; Teks Header Layanan Induk</h2>
                </div>
                <span class="text-[11px] text-slate-400">Teks ini tampil pada banner atas halaman</span>
            </div>

            <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs" x-data="{ category: '{{ old('category', $service->category) }}' }">
                @csrf
                @method('PUT')
                <input type="hidden" name="parent_id" value="">
                <input type="hidden" name="order" value="{{ old('order', $service->order ?? 0) }}">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Layanan Induk *</label>
                        <input type="text" name="title" required value="{{ old('title', $service->title) }}" class="w-full px-4 py-2 bg-slate-50 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-teal-600 focus:outline-none focus:bg-white">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori *</label>
                        <select name="category" x-model="category" class="w-full px-4 py-2 bg-slate-50 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-teal-600 focus:outline-none focus:bg-white">
                            <option value="rawat-jalan" {{ $service->category === 'rawat-jalan' ? 'selected' : '' }}>Rawat Jalan</option>
                            <option value="rawat-inap" {{ $service->category === 'rawat-inap' ? 'selected' : '' }}>Rawat Inap</option>
                            <option value="darurat" {{ $service->category === 'darurat' ? 'selected' : '' }}>Gawat Darurat (24 Jam)</option>
                            <option value="unggulan" {{ $service->category === 'unggulan' ? 'selected' : '' }}>Layanan Unggulan</option>
                            <option value="penunjang" {{ $service->category === 'penunjang' ? 'selected' : '' }}>Penunjang Medis</option>
                            <option value="penunjang-non-medis" {{ $service->category === 'penunjang-non-medis' ? 'selected' : '' }}>Penunjang Non Medis</option>
                        </select>
                        <div x-show="category === 'unggulan'" x-transition class="mt-2 px-3 py-2 rounded-xl bg-amber-50/90 border border-amber-200/80 text-amber-900 flex items-center gap-2 text-xs shadow-2xs">
                            <span class="text-amber-600 shrink-0">⭐</span>
                            <span class="font-medium text-[11px] text-amber-900">
                                Otomatis ditampilkan di slider beranda depan.
                            </span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Ringkasan / Subtitle Header *</label>
                    <textarea name="excerpt" rows="2" class="w-full px-4 py-2 bg-slate-50 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:outline-none focus:bg-white">{{ old('excerpt', $service->excerpt) }}</textarea>
                    <p class="text-[11px] text-slate-400 mt-1">Muncul di kartu preview layanan dan tepat di bawah judul banner.</p>
                </div>

                <!-- Fasilitas Utama / Tindakan Medis (Dengan Deskripsi) -->
                <div>
                    @include('admin.medical.services.partials.facilities-input', ['service' => $service])
                </div>

                <!-- Foto Card / Sampul Standar Layanan Induk (Tanpa Fitur 360°) -->
                <div class="space-y-3 pt-3 border-t border-slate-100" x-data="{
                    previewCardPhoto: null,
                    removedCardPhoto: false,
                    currentCardPhoto: '{{ addslashes($service->image_card ?? '') }}',
                    cardUrlVal: '{{ addslashes(old('image_card', $service->image_card ?? '')) }}',
                    handleFile(e) {
                        const file = e.target.files[0];
                        if (!file) { this.previewCardPhoto = null; return; }
                        const reader = new FileReader();
                        reader.onload = (ev) => { this.previewCardPhoto = ev.target.result; };
                        reader.readAsDataURL(file);
                        this.removedCardPhoto = false;
                    },
                    triggerRemove() {
                        this.removedCardPhoto = true;
                        this.previewCardPhoto = null;
                        this.cardUrlVal = '';
                        if (this.$refs.cardFileInput) this.$refs.cardFileInput.value = '';
                        if (this.$refs.cardUrlInput) this.$refs.cardUrlInput.value = '';
                    },
                    undoRemove() {
                        this.removedCardPhoto = false;
                        this.cardUrlVal = this.currentCardPhoto;
                        if (this.$refs.cardUrlInput) this.$refs.cardUrlInput.value = this.currentCardPhoto;
                    }
                }">
                    <input type="hidden" name="remove_image_card" :value="removedCardPhoto ? '1' : '0'">

                    <div class="flex items-center justify-between">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-0.5">Foto Sampul Card Layanan</label>
                            <p class="text-[11px] text-slate-500">Tampil pada preview layanan di halaman depan website (/layanan).</p>
                        </div>
                        <span class="text-[10px] font-semibold text-teal-800 bg-teal-50 border border-teal-200 px-2 py-0.5 rounded-full">Kartu Depan</span>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="flex flex-col sm:flex-row items-center gap-3.5">
                            <!-- Thumbnail Preview Box (Kiri) -->
                            <div class="relative w-36 h-24 sm:w-44 sm:h-28 rounded-xl overflow-hidden bg-white border border-slate-200 shrink-0 shadow-2xs group">
                                <template x-if="previewCardPhoto">
                                    <img :src="previewCardPhoto" alt="Preview Baru" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!previewCardPhoto && !removedCardPhoto && (cardUrlVal || currentCardPhoto)">
                                    <img :src="cardUrlVal || currentCardPhoto" alt="Foto Kartu" class="w-full h-full object-cover">
                                </template>
                                <template x-if="removedCardPhoto || (!previewCardPhoto && !cardUrlVal && !currentCardPhoto)">
                                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 p-2 text-center bg-slate-50">
                                        <svg class="w-6 h-6 text-slate-300 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-[10px] text-slate-400 font-medium">Belum ada foto</span>
                                    </div>
                                </template>

                                <!-- Tombol Hapus Cepat di Pojok Kanan Atas Thumbnail -->
                                <button
                                    type="button"
                                    x-show="(previewCardPhoto || cardUrlVal || currentCardPhoto) && !removedCardPhoto"
                                    @click="triggerRemove()"
                                    class="absolute top-1.5 right-1.5 w-6 h-6 rounded-md bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center text-xs font-bold shadow-xs transition cursor-pointer"
                                    title="Hapus foto kartu"
                                >
                                    &times;
                                </button>
                            </div>

                            <!-- Kontrol Upload & URL (Kanan) -->
                            <div class="flex-1 w-full space-y-2">
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs font-semibold text-slate-700">Pilih / Ganti File Foto</label>
                                    <button
                                        type="button"
                                        x-show="removedCardPhoto"
                                        x-cloak
                                        @click="undoRemove()"
                                        class="text-[11px] text-[#007b83] hover:underline font-semibold cursor-pointer"
                                    >
                                        ↺ Batalkan Hapus Foto
                                    </button>
                                </div>

                                <input
                                    type="file"
                                    name="image_card_file"
                                    x-ref="cardFileInput"
                                    accept="image/*"
                                    @change="handleFile($event)"
                                    class="w-full text-xs text-slate-600 file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer border border-slate-200 rounded-lg p-1 bg-white"
                                >

                                <div class="pt-0.5">
                                    <input
                                        type="text"
                                        name="image_card"
                                        x-ref="cardUrlInput"
                                        x-model="cardUrlVal"
                                        @input="previewCardPhoto = null; removedCardPhoto = false;"
                                        placeholder="Atau tempel URL gambar (https://...)..."
                                        class="w-full px-2.5 py-1.5 bg-white rounded-lg border border-slate-200 text-xs focus:ring-1 focus:ring-teal-600 focus:outline-none placeholder-slate-400"
                                    >
                                </div>
                                <p class="text-[10.5px] text-slate-400">Rasio 16:9 / 4:3. Format: JPG, PNG, atau WebP.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" name="is_active" value="1" {{ $service->is_active ? 'checked' : '' }} id="active_parent" class="rounded text-teal-600">
                        <label for="active_parent" class="font-bold text-slate-700">Tampilkan Layanan Induk di Web</label>
                    </div>

                    <button type="submit" class="px-5 py-2 bg-[#007b83] hover:bg-[#005b64] text-white font-bold rounded-xl shadow-xs transition cursor-pointer">
                        Simpan Perubahan Induk
                    </button>
                </div>
            </form>
        </div>

        <!-- 2. KELOLA DAFTAR 15 POLIKLINIK (FOKUS UTAMA) -->
        <div class="w-full bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-5">
            <!-- Header Bagian Poliklinik / Ruangan & Search -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-base">📋</span>
                        <h2 class="font-bold text-slate-900 text-sm">
                            Kelola {{ $isRanap ? 'Ruangan Rawat Inap' : 'Poliklinik / Sub-Layanan' }} ({{ $service->children->count() }} {{ $subLabel }} Siaga)
                        </h2>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Klik <strong>"Edit {{ $subLabel }}"</strong> untuk mengubah data {{ strtolower($subLabel) }}.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <div class="relative w-48 sm:w-60">
                        <input type="text" x-model="searchPoli" placeholder="Cari nama {{ strtolower($subLabel) }}..."
                               class="w-full pl-8 pr-7 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-[#007b83]">
                        <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs">🔍</span>
                        <button type="button" x-show="searchPoli" @click="searchPoli = ''" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs">✕</button>
                    </div>

                    <a href="{{ route('admin.services.create', ['parent_id' => $service->id, 'category' => $service->category]) }}"
                       class="px-3.5 py-1.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-semibold transition shrink-0 flex items-center gap-1 shadow-xs">
                        <span>+ Tambah {{ $subLabel }}</span>
                    </a>
                </div>
            </div>

            <!-- Grid Kartu Poliklinik (Mirip Tampilan Web Publik dengan Tombol Edit Langsung) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                @foreach($service->children as $child)
                    @php
                        $docCount = $child->getMatchingDoctors()->count();
                        $childTheme = $child->getTheme();
                        $childTitleLower = strtolower(addslashes($child->title));
                    @endphp
                    <div
                        x-show="searchPoli === '' || '{{ $childTitleLower }}'.includes(searchPoli.toLowerCase())"
                        class="p-4 rounded-2xl border border-slate-200 hover:border-teal-300 bg-white hover:bg-teal-50/20 transition-all flex flex-col justify-between gap-3 shadow-2xs group"
                    >
                        <div class="flex items-start gap-3 min-w-0">
                            <!-- Ikon Poli -->
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 border shadow-2xs {{ $childTheme['bg'] }}">
                                <div class="w-5 h-5 flex items-center justify-center">
                                    {!! $childTheme['svg'] !!}
                                </div>
                            </div>

                            <div class="min-w-0 flex-1 space-y-0.5">
                                <div class="flex items-center justify-between gap-1">
                                    <h3 class="font-bold text-slate-900 text-xs truncate group-hover:text-[#007b83] transition">
                                        {{ $child->title }}
                                    </h3>
                                    <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase {{ $child->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                        {{ $child->is_active ? 'Aktif' : 'Off' }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-1.5 text-[11px] text-slate-500 font-medium">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $docCount > 0 ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                    <span>{{ $docCount > 0 ? $docCount . ' Dokter Siaga' : 'Jadwal Poli' }}</span>
                                </div>

                                <p class="text-[11px] text-slate-500 line-clamp-2 leading-snug pt-1">
                                    {{ $child->excerpt ?: ($child->description ? Str::limit($child->description, 80) : 'Layanan pemeriksaan spesialis.') }}
                                </p>
                            </div>
                        </div>

                        <!-- Baris Aksi Kartu -->
                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                            <a href="{{ route('services.detail', $child->slug) }}" target="_blank"
                               class="text-slate-400 hover:text-[#007b83] text-[11px] inline-flex items-center gap-0.5">
                                <span>Preview</span>
                                <span>&nearr;</span>
                            </a>

                            <div class="flex items-center gap-2">
                                <form action="{{ route('admin.services.destroy', $child) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus {{ addslashes($child->title) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:underline text-[11px] font-semibold cursor-pointer">
                                        Hapus
                                    </button>
                                </form>

                                <a href="{{ route('admin.services.edit', $child) }}"
                                   class="px-3 py-1.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white font-bold text-xs shadow-2xs transition flex items-center gap-1">
                                    <span>Edit {{ $subLabel }}</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    @else
        <!-- ========================================================================= -->
        <!-- MODE B: TAMPILAN CMS FORM DETAIL POLI / SUB-LAYANAN / LAYANAN TUNGGAL     -->
        <!-- ========================================================================= -->

        <div class="w-full bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6" x-data="{
            parentId: '{{ old('parent_id', $service->parent_id ?? '') }}',
            category: '{{ old('category', $service->category) }}',
            rawatJalanId: '{{ $rawatJalanParentId }}',
            get isPoliRawatJalan() {
                return Boolean(this.parentId && String(this.parentId) === String(this.rawatJalanId));
            },
            get isChild() {
                return Boolean(this.parentId && String(this.parentId).trim() !== '');
            }
        }">
            <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
                @csrf
                @method('PUT')
                <input type="hidden" name="order" value="{{ old('order', $service->order ?? 0) }}">

                <!-- 1. IDENTITAS & HIERARKI -->
                <div class="space-y-4">
                    <div class="border-b border-slate-100 pb-2">
                        <h2 class="font-bold text-slate-900 text-sm">1. Informasi &amp; Induk Layanan</h2>
                        <p class="text-[11px] text-slate-500">Nama poliklinik/layanan dan keterkaitannya dengan layanan induk.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Layanan / Poli *</label>
                            <input type="text" name="title" required value="{{ old('title', $service->title) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:outline-none">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Induk Layanan (Opsional)</label>
                            <select name="parent_id" x-model="parentId" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:outline-none">
                                <option value="">— Layanan Utama (Tampil Mandiri) —</option>
                                @foreach($parentServices as $parent)
                                    <option value="{{ $parent->id }}" {{ old('parent_id', $service->parent_id) == $parent->id ? 'selected' : '' }}>
                                        Sub-layanan dari: {{ $parent->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori *</label>
                            <select name="category" x-model="category" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:outline-none">
                                <option value="rawat-jalan" {{ $service->category === 'rawat-jalan' ? 'selected' : '' }}>Rawat Jalan</option>
                                <option value="rawat-inap" {{ $service->category === 'rawat-inap' ? 'selected' : '' }}>Rawat Inap</option>
                                <option value="darurat" {{ $service->category === 'darurat' ? 'selected' : '' }}>Gawat Darurat (24 Jam)</option>
                                <option value="unggulan" {{ $service->category === 'unggulan' ? 'selected' : '' }}>Layanan Unggulan</option>
                                <option value="penunjang" {{ $service->category === 'penunjang' ? 'selected' : '' }}>Penunjang Medis</option>
                            <option value="penunjang-non-medis" {{ $service->category === 'penunjang-non-medis' ? 'selected' : '' }}>Penunjang Non Medis</option>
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

                <!-- 2. KONTEN DETAIL: RINGKASAN, DESKRIPSI, FASILITAS & ALUR -->
                <div class="space-y-4 pt-2">
                    <div class="border-b border-slate-100 pb-2">
                        <h2 class="font-bold text-slate-900 text-sm">2. Informasi Detail Pelayanan (Yang Dibaca Pasien)</h2>
                        <p class="text-[11px] text-slate-500" x-text="isChild ? 'Seluruh teks di bawah ini akan langsung tampil di halaman detail web publik.' : 'Seluruh teks di bawah ini akan langsung tampil di kartu layanan dan halaman detail web publik.'">
                            Seluruh teks di bawah ini akan langsung tampil di kartu layanan dan halaman detail web publik.
                        </p>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Ringkasan / Subtitle Header *</label>
                        <textarea name="excerpt" rows="2" required placeholder="Teks ringkas yang tampil pada kartu preview layanan dan di bawah judul halaman..." class="w-full px-4 py-2 bg-slate-50 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:outline-none focus:bg-white [field-sizing:content]">{{ old('excerpt', $service->excerpt) }}</textarea>
                        <p class="text-[11px] text-slate-400 mt-1" x-text="isChild ? 'Tampil tepat di bawah judul banner pada halaman detail.' : 'Muncul di kartu preview layanan dan tepat di bawah judul banner.'">
                            Muncul di kartu preview layanan dan tepat di bawah judul banner.
                        </p>
                    </div>

                    <div>
                        @include('admin.medical.services.partials.facilities-input', ['service' => $service])
                    </div>

                    <!-- Deskripsi & Prosedur -->
                    <div class="grid grid-cols-1 gap-4" :class="isPoliRawatJalan ? 'lg:grid-cols-2' : ''">
                        <div :class="isPoliRawatJalan ? '' : 'col-span-full'">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Lengkap Layanan *</label>
                            <textarea name="description" rows="4" required placeholder="Tuliskan deskripsi lengkap mengenai layanan, keunggulan, prosedur, dan standar penanganan..." class="w-full px-3.5 py-2 bg-slate-50 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:outline-none focus:bg-white leading-relaxed [field-sizing:content] min-h-[95px]">{{ old('description', $service->description ?: $service->excerpt) }}</textarea>
                            <p class="text-[10px] text-slate-400 mt-1">Paragraf detail yang dibaca pasien di dalam halaman web.</p>
                        </div>

                        <div x-show="isPoliRawatJalan" x-cloak>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Alur &amp; Prosedur Pelayanan</label>
                            <textarea name="procedures_text" rows="4" placeholder="Pendaftaran online SAPA RSTN&#10;Verifikasi berkas administrasi&#10;Pemeriksaan tanda vital&#10;Konsultasi dokter DPJP" class="w-full px-3.5 py-2 bg-slate-50 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:outline-none focus:bg-white leading-relaxed [field-sizing:content] min-h-[95px]">{{ old('procedures_text', (! empty($service->procedures) && is_array($service->procedures)) ? implode("\n", $service->procedures) : implode("\n", \App\Models\Service::defaultProcedures())) }}</textarea>
                            <p class="text-[10px] text-slate-400 mt-1">Tekan <kbd class="px-1 py-0.5 rounded bg-slate-100 border border-slate-300 font-mono text-[9px]">Enter</kbd> untuk memisahkan setiap tahapan alur.</p>
                        </div>
                    </div>
                </div>

                <!-- 3 & 4. MEDIA FOTO KARTU & MEDIA DETAIL (STACKED VERTICAL) -->
                <div class="space-y-6 pt-3 border-t border-slate-100">
                    <!-- 3. FOTO CARD / FLYER BROSUR -->
                    <div x-show="!isChild" x-cloak class="space-y-2.5 w-full" x-data="{
                        previewCardPhoto: null,
                        removedCardPhoto: false,
                        currentCardPhoto: '{{ addslashes($service->image_card ?? '') }}',
                        cardUrlVal: '{{ addslashes(old('image_card', $service->image_card ?? '')) }}',
                        handleCardFile(e) {
                            const file = e.target.files[0];
                            if (!file) { this.previewCardPhoto = null; return; }
                            const reader = new FileReader();
                            reader.onload = (ev) => { this.previewCardPhoto = ev.target.result; };
                            reader.readAsDataURL(file);
                            this.removedCardPhoto = false;
                        },
                        triggerRemoveCard() {
                            this.removedCardPhoto = true;
                            this.previewCardPhoto = null;
                            this.cardUrlVal = '';
                            if (this.$refs.cardFileInput) this.$refs.cardFileInput.value = '';
                            if (this.$refs.cardUrlInput) this.$refs.cardUrlInput.value = '';
                        },
                        undoRemoveCard() {
                            this.removedCardPhoto = false;
                            this.cardUrlVal = this.currentCardPhoto;
                            if (this.$refs.cardUrlInput) this.$refs.cardUrlInput.value = this.currentCardPhoto;
                        }
                    }">
                        <input type="hidden" name="remove_image_card" :value="removedCardPhoto ? '1' : '0'">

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
                                    <template x-if="!previewCardPhoto && !removedCardPhoto && (cardUrlVal || currentCardPhoto)">
                                        <img :src="cardUrlVal || currentCardPhoto" alt="Foto Kartu" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="removedCardPhoto || (!previewCardPhoto && !cardUrlVal && !currentCardPhoto)">
                                        <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 p-2 text-center bg-slate-50">
                                            <svg class="w-6 h-6 text-slate-300 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <span class="text-[10px] text-slate-400 font-medium">Belum ada foto</span>
                                        </div>
                                    </template>

                                    <!-- Tombol Hapus Cepat di Pojok Kanan Atas Thumbnail -->
                                    <button
                                        type="button"
                                        x-show="(previewCardPhoto || cardUrlVal || currentCardPhoto) && !removedCardPhoto"
                                        @click="triggerRemoveCard()"
                                        class="absolute top-1.5 right-1.5 w-6 h-6 rounded-md bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center text-xs font-bold shadow-xs transition cursor-pointer"
                                        title="Hapus foto kartu"
                                    >
                                        &times;
                                    </button>
                                </div>

                                <!-- Kontrol Upload & URL (Kanan) -->
                                <div class="flex-1 w-full space-y-2">
                                    <div class="flex items-center justify-between">
                                        <label class="block text-xs font-semibold text-slate-700">Pilih / Ganti File Foto</label>
                                        <button
                                            type="button"
                                            x-show="removedCardPhoto"
                                            x-cloak
                                            @click="undoRemoveCard()"
                                            class="text-[11px] text-[#007b83] hover:underline font-semibold cursor-pointer"
                                        >
                                            ↺ Batalkan Hapus Foto
                                        </button>
                                    </div>

                                    <input
                                        type="file"
                                        name="image_card_file"
                                        x-ref="cardFileInput"
                                        accept="image/*"
                                        @change="handleCardFile($event)"
                                        class="w-full text-xs text-slate-600 file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer border border-slate-200 rounded-lg p-1 bg-slate-50"
                                    >

                                    <div class="pt-0.5">
                                        <input
                                            type="text"
                                            name="image_card"
                                            x-ref="cardUrlInput"
                                            x-model="cardUrlVal"
                                            @input="previewCardPhoto = null; removedCardPhoto = false;"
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
                                    {{ !empty($service->parent_id) ? '3. Media Halaman Detail (Foto Ruangan & 360°)' : '4. Media Halaman Detail' }}
                                </h2>
                                <p class="text-[11px] text-slate-500">Tampilan media foto ruangan saat pasien membuka detail layanan di /layanan/{slug}.</p>
                            </div>
                            <span class="text-[10px] font-semibold text-slate-600 bg-slate-100 px-2 py-0.5 rounded-full">Ruangan &amp; 360°</span>
                        </div>

                        @include('admin.medical.services.partials.photo-upload', ['service' => $service])
                    </div>
                </div>

                <!-- 5. TOMBOL SIMPAN -->
                <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" name="is_active" value="1" {{ $service->is_active ? 'checked' : '' }} id="active_child" class="rounded text-teal-600">
                        <label for="active_child" class="font-bold text-slate-700">Tampilkan di Web Publik</label>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition">Batal</a>
                        <button type="submit" class="px-6 py-2.5 bg-[#007b83] hover:bg-[#005b64] text-white font-bold rounded-xl shadow transition">Perbarui Layanan</button>
                    </div>
                </div>
            </form>
        </div>
    @endif
</div>
</x-layouts.admin>
