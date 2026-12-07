@php
    $isEducation = $isEducation ?? (request()->query('type') === 'education');
    $backUrl = $isEducation ? route('admin.media.education') : route('admin.posts.index');
    $backLabel = $isEducation ? 'Kembali ke Edukasi Kesehatan' : 'Kembali ke Daftar Berita';
    $pageTitle = $isEducation ? 'Tulis Artikel Edukasi Baru' : 'Tulis Berita Baru';
    $pageDesc = $isEducation
        ? 'Lengkapi formulir di bawah ini untuk menerbitkan artikel edukasi kesehatan PKRS.'
        : 'Lengkapi formulir di bawah ini untuk menerbitkan berita resmi rumah sakit.';
@endphp
<x-layouts.admin :title="$pageTitle">
<div class="max-w-4xl mb-4">
    <a href="{{ $backUrl }}"
       class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl shadow-xs transition">
        &larr; {{ $backLabel }}
    </a>
</div>

<div class="max-w-4xl bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
    <div class="border-b border-slate-100 pb-4">
        <h2 class="text-base font-black text-slate-800">{{ $pageTitle }}</h2>
        <p class="text-xs text-slate-500 mt-0.5">{{ $pageDesc }}</p>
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
        @if($isEducation)
            <input type="hidden" name="redirect_to" value="education">
        @endif

        <div>
            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">{{ $isEducation ? 'Judul Artikel *' : 'Judul Berita *' }}</label>
            <input type="text" name="title" required value="{{ old('title') }}" placeholder="{{ $isEducation ? 'Contoh: Tips Menjaga Kesehatan Jantung Sejak Dini...' : 'Judul berita atau siaran pers...' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83]">
        </div>

        @if($isEducation)
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori Artikel *</label>
                    <select name="category" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] bg-white">
                        <option value="Artikel Kesehatan" @selected(old('category', 'Artikel Kesehatan') === 'Artikel Kesehatan')>Artikel Kesehatan</option>
                        <option value="Edukasi PKRS" @selected(old('category') === 'Edukasi PKRS')>Edukasi PKRS</option>
                        <option value="Kegiatan & Edukasi" @selected(old('category') === 'Kegiatan & Edukasi')>Kegiatan &amp; Edukasi</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Tanggal Publikasi</label>
                    <input type="date" name="published_at" value="{{ old('published_at', date('Y-m-d')) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] bg-white">
                </div>
            </div>
        @else
            <input type="hidden" name="category" value="Berita RS">

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Tanggal Publikasi</label>
                <input type="date" name="published_at" value="{{ old('published_at', date('Y-m-d')) }}" class="w-full sm:w-72 px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] bg-white">
            </div>
        @endif

        <div>
            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">{{ $isEducation ? 'Ringkasan Artikel *' : 'Ringkasan Berita *' }}</label>
            <textarea name="excerpt" rows="2" required placeholder="{{ $isEducation ? 'Ringkasan singkat isi artikel edukasi kesehatan...' : 'Ringkasan singkat artikel yang memikat...' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] leading-relaxed">{{ old('excerpt') }}</textarea>
        </div>

        <div>
            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Isi Artikel Lengkap *</label>
            <textarea name="content" rows="9" required placeholder="{{ $isEducation ? 'Tuliskan materi edukasi kesehatan secara jelas dan mudah dipahami...' : 'Tuliskan isi berita secara detail...' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] leading-relaxed">{{ old('content') }}</textarea>
        </div>

        <!-- Bagian Gambar Utama Berita (Unggah Berkas / Tautan URL + Pratinjau Langsung) -->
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
                <label class="block font-bold text-slate-700 uppercase tracking-wider text-xs">
                    {{ $isEducation ? 'Gambar Utama Artikel' : 'Gambar Utama Berita' }}
                </label>
                <span class="text-[11px] text-slate-400">Format: JPG, PNG, WEBP (Maks. 5 MB)</span>
            </div>

            <div class="p-4 sm:p-5 rounded-2xl border border-slate-200 bg-slate-50/70 flex flex-col md:flex-row gap-5 items-start">
                
                <!-- Box Pratinjau Gambar Berita -->
                <div class="w-full md:w-60 aspect-[16/10] bg-slate-900 rounded-2xl overflow-hidden shrink-0 border border-slate-200 relative flex items-center justify-center shadow-xs">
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

                <!-- Input Pilihan Upload Berkas / URL -->
                <div class="flex-1 w-full space-y-3">
                    <div class="inline-flex items-center p-1 bg-white rounded-xl border border-slate-200 shadow-2xs">
                        <button type="button" 
                                @click="source = 'upload'"
                                :class="source === 'upload' ? 'bg-[#007b83] text-white shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900 font-semibold'"
                                class="px-3.5 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5 cursor-pointer">
                            <span>📁 Unggah Berkas</span>
                        </button>
                        <button type="button" 
                                @click="source = 'url'"
                                :class="source === 'url' ? 'bg-[#007b83] text-white shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900 font-semibold'"
                                class="px-3.5 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5 cursor-pointer">
                            <span>🔗 Tautan URL / GDrive</span>
                        </button>
                    </div>

                    <input type="hidden" name="image_source" :value="source">

                    <!-- Mode Upload File Lokal -->
                    <div x-show="source === 'upload'" class="space-y-1.5">
                        <input type="file" name="image_file" accept="image/png,image/jpeg,image/jpg,image/webp"
                               @change="onFile($event)"
                               class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 border border-slate-200 rounded-xl bg-white p-1 cursor-pointer">
                        <p class="text-[11px] text-slate-400">Pilih berkas foto/gambar berita dari komputer atau laptop Anda.</p>
                    </div>

                    <!-- Mode Tautan URL / GDrive -->
                    <div x-show="source === 'url'" class="space-y-1.5" style="display: none;">
                        <input type="text" name="image_url" x-model="urlVal" 
                               placeholder="Tempel https://... atau link Google Drive gambar berita"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] bg-white">
                        <p class="text-[11px] text-slate-400">Mendukung link gambar online langsung (HTTPS) maupun link sharing publik Google Drive.</p>
                    </div>

                    <div class="pt-1 text-[11px] text-slate-500">
                        <span class="font-bold text-slate-700">Gambar Terkini / Status:</span>
                        <div class="mt-1 font-mono text-[10px] text-slate-600 truncate bg-slate-100 p-2 rounded-lg border border-slate-200" x-text="currentImg ? (preview ? 'Berkas baru dipilih dari folder lokal (akan disimpan saat tombol terbitkan diklik)' : currentImg) : 'Belum ada gambar yang dipilih'">
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="flex items-center space-x-2 pt-2">
            <input type="checkbox" name="is_published" value="1" checked id="published" class="rounded text-[#007b83] focus:ring-[#007b83]">
            <label for="published" class="font-bold text-slate-700 cursor-pointer">Publikasikan Langsung ke Publik</label>
        </div>

        <div class="pt-4 flex justify-between items-center border-t border-slate-100">
            <a href="{{ $backUrl }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-[#007b83] hover:bg-[#005b64] text-white font-bold rounded-xl shadow transition">{{ $isEducation ? 'Terbitkan Artikel' : 'Terbitkan Berita' }}</button>
        </div>
    </form>
</div>
</x-layouts.admin>
