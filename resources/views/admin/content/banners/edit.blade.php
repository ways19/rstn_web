<x-layouts.admin title="Edit Banner">
<div class="w-full max-w-5xl xl:max-w-6xl space-y-4">
    <!-- Navigasi Kembali ke Daftar Banner (Atas Card) -->
    <div>
        <a href="{{ route('admin.home-content.index', ['tab' => 'banners']) }}" 
           class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-[#007b83] transition group select-none">
            <span class="w-7 h-7 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-slate-500 group-hover:border-teal-300 group-hover:bg-teal-50 group-hover:text-[#007b83] shadow-2xs transition">
                <svg class="w-3.5 h-3.5 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </span>
            <span>Kembali ke Kelola Konten Beranda</span>
        </a>
    </div>

    <!-- Card Formulir Utama -->
    <div class="bg-white px-6 sm:px-8 py-6 rounded-3xl border border-slate-200 shadow-sm space-y-6">
        <div class="pb-3 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-900">Perbarui Slide Banner</h2>
            <p class="text-xs text-slate-500 mt-0.5">Edit informasi banner carousel beranda RSUD R.A.A. Tjokronegoro.</p>
        </div>

        @if ($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                <p class="font-bold mb-1">Terdapat kesalahan pengisian formulir:</p>
                <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="space-y-5 text-xs">
            @csrf
            @method('PUT')

            <!-- Baris 1: Judul Banner & Sub Judul / Badge -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-8">
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Judul Banner *
                    </label>
                    <input type="text" name="title" required value="{{ old('title', $banner->title) }}" 
                           placeholder="Contoh: Layanan Medis Modern & Profesional..." 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                </div>

                <div class="md:col-span-4">
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Sub Judul / Badge
                    </label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" 
                           placeholder="Contoh: Pusat Rujukan Modern" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                </div>
            </div>

            <!-- Baris 2: Deskripsi Singkat -->
            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Deskripsi Singkat
                </label>
                <textarea name="description" rows="2" 
                          placeholder="Uraian singkat yang tampil di bawah judul banner..." 
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white leading-relaxed">{{ old('description', $banner->description) }}</textarea>
            </div>

            <!-- Baris 3: Bagian Gambar Banner (Simpel, Bersih, Mudah Digunakan) -->
            <div x-data="{
                    source: '{{ old('image_source', (str_starts_with($banner->getRawOriginal('image') ?? '', 'http') ? 'url' : 'upload')) }}',
                    preview: null,
                    urlVal: '{{ old('image_url', old('image', str_starts_with($banner->getRawOriginal('image') ?? '', 'http') ? $banner->image : '')) }}',
                    savedImg: '{{ $banner->image ?: '' }}',
                    get currentImg() {
                        if (this.preview) return this.preview;
                        if (this.source === 'url' && this.urlVal && this.urlVal.trim()) {
                            const match = this.urlVal.match(/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i);
                            if (match && match[1]) {
                                return 'https://drive.google.com/thumbnail?id=' + match[1] + '&sz=w1600';
                            }
                            return this.urlVal;
                        }
                        return this.savedImg || '';
                    },
                    onFile(e) {
                        const f = e.target.files[0];
                        this.preview = f ? URL.createObjectURL(f) : null;
                    }
                 }" class="space-y-2">
                
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-xs">
                    Gambar Latar Banner
                </label>

                <div class="p-4 sm:p-5 rounded-2xl border border-slate-200 bg-slate-50/70 flex flex-col md:flex-row gap-5 items-start">
                    
                    <!-- Pratinjau Bersih (Landscape 16:9) -->
                    <div class="w-full md:w-64 aspect-[16/9] bg-slate-900 rounded-xl overflow-hidden shrink-0 border border-slate-200 relative flex items-center justify-center shadow-xs">
                        <template x-if="currentImg">
                            <img :src="currentImg" 
                                 referrerpolicy="no-referrer"
                                 x-on:error="$el.src = 'https://placehold.co/800x450?text=Gambar+Tidak+Valid'" 
                                 alt="Pratinjau Banner" 
                                 class="w-full h-full object-cover">
                        </template>
                        <template x-if="!currentImg">
                            <div class="text-center p-3 text-slate-400">
                                <svg class="w-8 h-8 mx-auto mb-1 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-[11px] font-semibold text-slate-300">Belum ada gambar</span>
                            </div>
                        </template>
                    </div>

                    <!-- Opsi Pemilihan Gambar -->
                    <div class="flex-1 w-full space-y-3">
                        <!-- Tab Pilihan Simpel -->
                        <div class="inline-flex items-center p-1 bg-white rounded-xl border border-slate-200 shadow-2xs">
                            <button type="button" 
                                    @click="source = 'upload'"
                                    :class="source === 'upload' ? 'bg-[#007b83] text-white shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900 font-semibold'"
                                    class="px-3.5 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5 cursor-pointer">
                                <span>📁 Unggah Gambar</span>
                            </button>
                            <button type="button" 
                                    @click="source = 'url'"
                                    :class="source === 'url' ? 'bg-[#007b83] text-white shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900 font-semibold'"
                                    class="px-3.5 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5 cursor-pointer">
                                <span>🔗 Tautan URL</span>
                            </button>
                        </div>

                        <input type="hidden" name="image_source" :value="source">

                        <!-- Mode Upload File -->
                        <div x-show="source === 'upload'" class="space-y-1.5">
                            <input type="file" name="image_file" accept="image/png,image/jpeg,image/jpg,image/webp"
                                   @change="onFile($event)"
                                   class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 border border-slate-200 rounded-xl bg-white p-1 cursor-pointer">
                            <p class="text-[11px] text-slate-400">Pilih berkas gambar JPG, PNG, atau WEBP (maks. 3 MB). Kosongkan jika tidak ingin mengubah.</p>
                            @error('image_file')
                                <p class="text-xs text-rose-600 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Mode URL -->
                        <div x-show="source === 'url'" class="space-y-1.5" style="display: none;">
                            <input type="text" name="image_url" x-model="urlVal" 
                                   placeholder="Tempel https://... atau link Google Drive"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                            <p class="text-[11px] text-slate-400">Tempel link gambar online (HTTPS) atau link sharing publik Google Drive.</p>
                            @error('image_url')
                                <p class="text-xs text-rose-600 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                </div>
            </div>

            <!-- Baris 4: Pengaturan Tombol Aksi (CTA 1 & CTA 2) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-1">
                <!-- Tombol Utama -->
                <div class="p-4 rounded-2xl border border-slate-200/90 bg-white space-y-3">
                    <div class="flex items-center gap-2 border-b border-slate-100 pb-2">
                        <span class="w-2 h-2 rounded-full bg-[#007b83]"></span>
                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Tombol Aksi Utama (CTA 1)</span>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Teks Tombol Utama</label>
                        <input type="text" name="cta_text" value="{{ old('cta_text', $banner->cta_text) }}" 
                               placeholder="Contoh: Pendaftaran Online" 
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Link Tombol Utama</label>
                        <input type="text" name="cta_link" value="{{ old('cta_link', $banner->cta_link) }}" 
                               placeholder="https://... atau /pendaftaran-online" 
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                    </div>
                </div>

                <!-- Tombol Kedua -->
                <div class="p-4 rounded-2xl border border-slate-200/90 bg-white space-y-3">
                    <div class="flex items-center gap-2 border-b border-slate-100 pb-2">
                        <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                        <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Tombol Aksi Kedua (CTA 2)</span>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Teks Tombol Kedua</label>
                        <input type="text" name="cta_text2" value="{{ old('cta_text2', $banner->cta_text2) }}" 
                               placeholder="Contoh: Jadwal Dokter" 
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Link Tombol Kedua</label>
                        <input type="text" name="cta_link2" value="{{ old('cta_link2', $banner->cta_link2) }}" 
                               placeholder="/dokter atau link tujuan" 
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                    </div>
                </div>
            </div>

            <!-- Baris 5: Urutan Tampilan & Status Aktif -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-1">
                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">Urutan Tampilan Slide</label>
                    <input type="number" name="order" value="{{ old('order', $banner->order) }}" 
                           placeholder="1, 2, 3..." 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                    <p class="text-[11px] text-slate-400 mt-1">Angka lebih kecil tampil lebih awal pada slider.</p>
                </div>
                <div class="flex items-center">
                    <label for="active" class="flex items-center gap-3 p-3.5 rounded-2xl border border-slate-200 bg-slate-50/70 hover:bg-slate-50 cursor-pointer w-full transition select-none">
                        <input type="checkbox" name="is_active" value="1" {{ $banner->is_active ? 'checked' : '' }} id="active" 
                               class="w-4 h-4 rounded text-[#007b83] focus:ring-[#007b83]">
                        <div>
                            <span class="block font-bold text-slate-800 text-xs">Slide Banner Aktif</span>
                            <span class="block text-[11px] text-slate-500">Tampilkan slide ini secara otomatis di carousel beranda publik.</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Baris 6: Tombol Aksi Bawah -->
            <div class="pt-5 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('admin.home-content.index', ['tab' => 'banners']) }}" 
                   class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl transition flex items-center gap-1.5">
                    <span>&larr; Batal</span>
                </a>
                <div class="flex items-center gap-2">
                    <button type="submit" 
                            class="px-6 py-2.5 bg-[#007b83] hover:bg-[#005b64] text-white font-bold rounded-xl shadow-md transition transform hover:-translate-y-0.5">
                        Perbarui Banner
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</x-layouts.admin>
