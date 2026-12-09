@php
    $isEducation = $isEducation ?? (stripos($post->category ?? '', 'Artikel') !== false || stripos($post->category ?? '', 'Edukasi') !== false);
    $backUrl = $isEducation ? route('admin.media.education') : route('admin.posts.index');
    $backLabel = $isEducation ? 'Kembali ke Edukasi Kesehatan' : 'Kembali ke Daftar Berita';
    $pageTitle = $isEducation ? 'Edit Artikel Edukasi' : 'Edit Berita';
    $pageDesc = $isEducation
        ? 'Perbarui konten artikel edukasi kesehatan PKRS.'
        : 'Perbarui konten berita resmi rumah sakit.';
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

    <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
        @csrf
        @method('PUT')
        @if($isEducation)
            <input type="hidden" name="redirect_to" value="education">
        @endif

        <div>
            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">{{ $isEducation ? 'Judul Artikel *' : 'Judul Berita *' }}</label>
            <input type="text" name="title" required value="{{ old('title', $post->title) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83]">
        </div>

        @if($isEducation)
            @php
                $currentCategory = old('category', $post->category ?: 'Artikel Kesehatan');
                $eduCategories = ['Artikel Kesehatan', 'Edukasi PKRS', 'Kegiatan & Edukasi'];
            @endphp
            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Kategori Artikel *</label>
                <select name="category" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] bg-white">
                    @foreach($eduCategories as $cat)
                        <option value="{{ $cat }}" @selected($currentCategory === $cat)>{{ $cat }}</option>
                    @endforeach
                    @if(!in_array($currentCategory, $eduCategories, true))
                        <option value="{{ $currentCategory }}" selected>{{ $currentCategory }}</option>
                    @endif
                </select>
            </div>
        @else
            <input type="hidden" name="category" value="{{ old('category', $post->category ?? 'Berita RS') }}">
        @endif

        <div class="grid grid-cols-1 gap-4 {{ $isEducation ? 'sm:grid-cols-2' : 'sm:grid-cols-3' }}">
            @unless($isEducation)
                <div>
                    <label for="event_date" class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Tanggal Kegiatan</label>
                    <input id="event_date" type="date" name="event_date" value="{{ old('event_date', $post->event_date?->format('Y-m-d')) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] bg-white">
                    <p class="mt-1 text-[11px] text-slate-500">Isi sesuai tanggal kegiatan berlangsung.</p>
                </div>
            @endunless

            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <span class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Tanggal Publikasi</span>
                <p class="text-xs text-slate-500">{{ $post->is_published && $post->published_at ? $post->published_at->translatedFormat('d M Y') : 'Otomatis saat diterbitkan.' }}</p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <span class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Jam Publikasi</span>
                <p class="text-xs text-slate-500">{{ $post->is_published && $post->published_at ? $post->published_at->format('H:i') . ' WIB' : 'Otomatis saat diterbitkan.' }}</p>
            </div>
        </div>

        <div>
            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">{{ $isEducation ? 'Ringkasan Artikel *' : 'Ringkasan Berita *' }}</label>
            <textarea name="excerpt" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] leading-relaxed">{{ old('excerpt', $post->excerpt) }}</textarea>
        </div>

        <div>
            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Isi Artikel Lengkap *</label>
            <textarea name="content" rows="9" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] leading-relaxed">{{ old('content', $post->content) }}</textarea>
        </div>

        <!-- Bagian Gambar Utama Berita (Unggah Berkas / Tautan URL + Pratinjau Langsung) -->
        <div x-data="{
                source: '{{ old('image_source', (!empty($post->image) && (str_starts_with($post->image, 'http') || str_starts_with($post->image, '//')) && !str_contains($post->image, 'storage/posts') ? 'url' : 'upload')) }}',
                preview: null,
                urlVal: '{{ old('image_url', old('image', (str_starts_with($post->image, 'http') ? $post->image : ''))) }}',
                savedImg: '{{ $post->image }}',
                get currentImg() {
                    if (this.preview) return this.preview;
                    if (this.source === 'url' && this.urlVal && this.urlVal.trim()) {
                        const match = this.urlVal.match(/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i);
                        if (match && match[1]) {
                            return 'https://drive.google.com/thumbnail?id=' + match[1] + '&sz=w1600';
                        }
                        return this.urlVal;
                    }
                    return this.savedImg;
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
                            <span class="text-xs font-semibold text-slate-300 block">Belum Ada Gambar</span>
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
                        <p class="text-[11px] text-slate-400">Pilih berkas baru dari komputer/laptop untuk mengganti gambar (kosongkan jika tetap menggunakan gambar terkini).</p>
                    </div>

                    <!-- Mode Tautan URL / GDrive -->
                    <div x-show="source === 'url'" class="space-y-1.5" style="display: none;">
                        <input type="text" name="image_url" x-model="urlVal" 
                               placeholder="Tempel https://... atau link Google Drive gambar berita"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] bg-white">
                        <p class="text-[11px] text-slate-400">Mendukung link gambar online langsung (HTTPS) maupun link sharing publik Google Drive.</p>
                    </div>

                    <div class="pt-1 text-[11px] text-slate-500">
                        <span class="font-bold text-slate-700">Gambar Terkini Tersimpan:</span>
                        <div class="mt-1 font-mono text-[10px] text-slate-600 truncate bg-slate-100 p-2 rounded-lg border border-slate-200" x-text="preview ? 'Berkas baru dipilih dari folder lokal (akan disimpan saat tombol perbarui diklik)' : (savedImg || 'Belum ada gambar yang tersimpan')">
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="flex items-center space-x-2 pt-2">
            <input type="checkbox" name="is_published" value="1" {{ $post->is_published ? 'checked' : '' }} id="published" class="rounded text-[#007b83] focus:ring-[#007b83]">
            <label for="published" class="font-bold text-slate-700 cursor-pointer">Publikasikan Langsung ke Publik</label>
        </div>

        <div class="pt-4 flex justify-between items-center border-t border-slate-100">
            <a href="{{ $backUrl }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 font-bold rounded-xl hover:bg-slate-200 transition">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-[#007b83] hover:bg-[#005b64] text-white font-bold rounded-xl shadow transition">{{ $isEducation ? 'Perbarui Artikel' : 'Perbarui Berita' }}</button>
        </div>
    </form>
</div>
</x-layouts.admin>
