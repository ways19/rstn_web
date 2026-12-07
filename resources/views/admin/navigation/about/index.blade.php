<x-layouts.admin title="Kelola Profil & Tentang Rumah Sakit">

    <div class="space-y-6">
        
        <!-- Header Halaman CMS -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200 shadow-xs">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900">Kelola Halaman "Tentang Rumah Sakit"</h1>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Kelola informasi profil, visi misi, pejabat struktural, dan maklumat pada halaman /tentang-kami.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('about') }}" target="_blank" class="px-4 py-2 rounded-xl text-xs font-bold border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 transition flex items-center gap-1.5">
                    <span>Lihat di Web</span>
                    <span>↗</span>
                </a>
            </div>
        </div>

        <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6"
              x-data="{
                  mainTab: 'identitas',
                  dirName: @js(old('director_name', $profile['director_name'])),
                  dirNip: @js(old('director_nip', $profile['director_nip'] ?? '')),
                  dirRole: @js(old('director_role', $profile['director_role'])),
                  dirDivision: @js(old('director_division', $profile['director_division']))
              }">
            @csrf

            <!-- NAVIGASI TAB UTAMA (Mencegah Halaman Memanjang & Tampil Penuh Tanpa Zoom) -->
            <div class="sticky top-20 z-30 bg-white/95 backdrop-blur-md p-1.5 rounded-2xl border border-slate-200 shadow-sm">
                <nav class="grid w-full grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-1" aria-label="Tabs Bagian Profil">
                    <button type="button" 
                            @click="mainTab = 'identitas'"
                            :class="mainTab === 'identitas' ? 'bg-[#007b83] text-white shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-medium'"
                            class="w-full min-w-0 justify-center px-1.5 py-2 rounded-xl text-[10.5px] xl:text-[11px] text-center leading-tight transition flex items-center gap-1 cursor-pointer">
                        <span class="w-4 h-4 rounded-md flex items-center justify-center text-[10px] font-bold shrink-0" :class="mainTab === 'identitas' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">1</span>
                        <span class="leading-tight">Identitas &amp; Banner</span>
                    </button>

                    <button type="button" 
                            @click="mainTab = 'direktur'"
                            :class="mainTab === 'direktur' ? 'bg-[#007b83] text-white shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-medium'"
                            class="w-full min-w-0 justify-center px-1.5 py-2 rounded-xl text-[10.5px] xl:text-[11px] text-center leading-tight transition flex items-center gap-1 cursor-pointer">
                        <span class="w-4 h-4 rounded-md flex items-center justify-center text-[10px] font-bold shrink-0" :class="mainTab === 'direktur' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">2</span>
                        <span class="leading-tight">Profil Direktur</span>
                    </button>

                    <button type="button" 
                            @click="mainTab = 'sejarah'"
                            :class="mainTab === 'sejarah' ? 'bg-[#007b83] text-white shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-medium'"
                            class="w-full min-w-0 justify-center px-1.5 py-2 rounded-xl text-[10.5px] xl:text-[11px] text-center leading-tight transition flex items-center gap-1 cursor-pointer">
                        <span class="w-4 h-4 rounded-md flex items-center justify-center text-[10px] font-bold shrink-0" :class="mainTab === 'sejarah' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">3</span>
                        <span class="leading-tight">Gedung &amp; Sejarah</span>
                    </button>

                    <button type="button" 
                            @click="mainTab = 'visimisi'"
                            :class="mainTab === 'visimisi' ? 'bg-[#007b83] text-white shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-medium'"
                            class="w-full min-w-0 justify-center px-1.5 py-2 rounded-xl text-[10.5px] xl:text-[11px] text-center leading-tight transition flex items-center gap-1 cursor-pointer">
                        <span class="w-4 h-4 rounded-md flex items-center justify-center text-[10px] font-bold shrink-0" :class="mainTab === 'visimisi' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">4</span>
                        <span class="leading-tight">Visi, Misi &amp; Nilai</span>
                    </button>

                    <button type="button" 
                            @click="mainTab = 'pejabat'"
                            :class="mainTab === 'pejabat' ? 'bg-[#007b83] text-white shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-medium'"
                            class="w-full min-w-0 justify-center px-1.5 py-2 rounded-xl text-[10.5px] xl:text-[11px] text-center leading-tight transition flex items-center gap-1 cursor-pointer">
                        <span class="w-4 h-4 rounded-md flex items-center justify-center text-[10px] font-bold shrink-0" :class="mainTab === 'pejabat' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">5</span>
                        <span class="leading-tight">Pejabat &amp; Bagan</span>
                    </button>

                    <button type="button" 
                            @click="mainTab = 'maklumat'"
                            :class="mainTab === 'maklumat' ? 'bg-[#007b83] text-white shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-medium'"
                            class="w-full min-w-0 justify-center px-1.5 py-2 rounded-xl text-[10.5px] xl:text-[11px] text-center leading-tight transition flex items-center gap-1 cursor-pointer">
                        <span class="w-4 h-4 rounded-md flex items-center justify-center text-[10px] font-bold shrink-0" :class="mainTab === 'maklumat' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">6</span>
                        <span class="leading-tight">Maklumat Pelayanan</span>
                    </button>

                    <button type="button" 
                            @click="mainTab = 'kontak'"
                            :class="mainTab === 'kontak' ? 'bg-[#007b83] text-white shadow-xs font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-medium'"
                            class="w-full min-w-0 justify-center px-1.5 py-2 rounded-xl text-[10.5px] xl:text-[11px] text-center leading-tight transition flex items-center gap-1 cursor-pointer">
                        <span class="w-4 h-4 rounded-md flex items-center justify-center text-[10px] font-bold shrink-0" :class="mainTab === 'kontak' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700'">7</span>
                        <span class="leading-tight">Kontak &amp; Lokasi</span>
                    </button>
                </nav>
            </div>

            <!-- 1. IDENTITAS BANNER & QUICK FACTS -->
            <div x-show="mainTab === 'identitas'" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-5">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-black text-slate-900 flex items-center gap-2">
                        <span>1.</span>
                        <span>Identitas Utama &amp; Floating Card Banner</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Teks komitmen dan keterangan 4 kartu statistik di bagian atas halaman.</p>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Halaman Utama (Heading 1)</label>
                            <input type="text" name="page_title" value="{{ old('page_title', $profile['page_title'] ?? 'Tentang RSUD R.A.A. Tjokronegoro') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-black focus:ring-2 focus:ring-[#007b83]">
                            <p class="text-[10px] text-slate-400 mt-1">Misal: Tentang RSUD R.A.A. Tjokronegoro</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Badge Akreditasi / Status</label>
                            <input type="text" name="hero_badge" value="{{ old('hero_badge', $profile['hero_badge']) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83]">
                            <p class="text-[10px] text-slate-400 mt-1">Misal: Akreditasi Paripurna (KARS) • RSUD Kelas C Purworejo</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Subjudul Motto &amp; Janji Layanan</label>
                        <input type="text" name="hero_title" value="{{ old('hero_title', $profile['hero_title']) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-[#007b83]">
                        <p class="text-[10px] text-slate-400 mt-1">Misal: Handal, Modern, dan Berbudaya dalam Setiap Pelayanan</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Ringkas Identitas RS</label>
                        <textarea name="hero_description" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] leading-relaxed">{{ old('hero_description', $profile['hero_description']) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-2">
                            <span class="text-xs font-bold text-[#007b83] block">Kartu 1: Tempat Tidur</span>
                            <input type="text" name="stat_beds_label" value="{{ $profile['stat_beds_label'] }}" placeholder="Label utama" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs">
                            <input type="text" name="stat_beds_sub" value="{{ $profile['stat_beds_sub'] }}" placeholder="Sub keterangan" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-[11px] text-slate-500">
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-2">
                            <span class="text-xs font-bold text-[#007b83] block">Kartu 2: Dokter Spesialis</span>
                            <input type="text" name="stat_doctors_label" value="{{ $profile['stat_doctors_label'] }}" placeholder="Label utama" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs">
                            <input type="text" name="stat_doctors_sub" value="{{ $profile['stat_doctors_sub'] }}" placeholder="Sub keterangan" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-[11px] text-slate-500">
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-2">
                            <span class="text-xs font-bold text-[#007b83] block">Kartu 3: Poliklinik</span>
                            <input type="text" name="stat_polis_label" value="{{ $profile['stat_polis_label'] }}" placeholder="Label utama" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs">
                            <input type="text" name="stat_polis_sub" value="{{ $profile['stat_polis_sub'] }}" placeholder="Sub keterangan" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-[11px] text-slate-500">
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-2">
                            <span class="text-xs font-bold text-rose-600 block">Kartu 4: Gawat Darurat</span>
                            <input type="text" name="stat_emergency_label" value="{{ $profile['stat_emergency_label'] }}" placeholder="Label utama" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-xs">
                            <input type="text" name="stat_emergency_sub" value="{{ $profile['stat_emergency_sub'] }}" placeholder="Sub keterangan" class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-[11px] text-slate-500">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. SAMBUTAN & PROFIL DIREKTUR -->
            <div x-show="mainTab === 'direktur'" style="display: none;" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-5">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-black text-slate-900 flex items-center gap-2">
                        <span>2.</span>
                        <span>Profil &amp; Sambutan Direktur Rumah Sakit</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Informasi resmi pimpinan tertinggi dan pesan sambutan pimpinan.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap &amp; Gelar Direktur</label>
                        <input type="text" name="director_name" x-model="dirName" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-[#007b83]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Induk Pegawai (NIP)</label>
                        <input type="text" name="director_nip" x-model="dirNip" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-mono focus:ring-2 focus:ring-[#007b83]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jabatan Resmi</label>
                        <input type="text" name="director_role" x-model="dirRole" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Divisi / Penempatan</label>
                        <input type="text" name="director_division" x-model="dirDivision" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pangkat / Golongan</label>
                        <input type="text" name="director_pangkat" value="{{ old('director_pangkat', $profile['director_pangkat'] ?? 'Pembina Tingkat I (IV/b)') }}" placeholder="Contoh: Pembina Tingkat I (IV/b)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tempat, Tanggal Lahir (TTL)</label>
                        <input type="text" name="director_ttl" value="{{ old('director_ttl', $profile['director_ttl'] ?? 'Kebumen, 12 November 1979') }}" placeholder="Contoh: Kebumen, 12 November 1979" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                    </div>
                </div>

                <!-- KOMPONEN FOTO 1: FOTO SAMBUTAN DIREKTUR (BAGIAN ATAS) -->
                <div x-data="{
                        source: '{{ !empty($profile['director_photo']) && str_starts_with($profile['director_photo'], 'http') && !str_contains($profile['director_photo'], 'uploads/profile') ? 'url' : 'upload' }}',
                        preview: null,
                        urlVal: '{{ $profile['director_photo'] }}',
                        get currentImg() {
                            if (this.preview) return this.preview;
                            if (this.urlVal && this.urlVal.trim()) {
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
                     }" class="space-y-3 pt-2">
                    
                    <div class="flex items-center justify-between">
                        <div>
                            <label class="block font-bold text-slate-800 text-xs flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-md bg-teal-100 text-teal-800 text-[10px] font-black uppercase">Foto Sambutan</span>
                                <span>Foto Sambutan Direktur (Tampil di Bagian Atas) *</span>
                            </label>
                            <p class="text-[11px] text-slate-500 mt-0.5">Foto potret yang tampil di samping kata sambutan komitmen pelayanan pada bagian atas halaman /tentang-kami.</p>
                        </div>
                        <span class="text-[11px] text-slate-400">Maks. 5 MB</span>
                    </div>

                    <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/70 flex flex-col md:flex-row gap-6 items-start">
                        
                        <!-- Box Pratinjau Foto Direktur Sambutan -->
                        <div class="w-full md:w-56 h-64 bg-slate-900 rounded-2xl overflow-hidden shrink-0 border border-slate-200 relative flex items-center justify-center shadow-xs">
                            <template x-if="currentImg">
                                <div class="w-full h-full relative group">
                                    <img :src="currentImg" 
                                         referrerpolicy="no-referrer"
                                         x-on:error="$el.src = 'https://placehold.co/400x500?text=Foto+Tidak+Ditemukan'" 
                                         alt="Pratinjau Foto Sambutan Direktur" 
                                         class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                        <a :href="currentImg" target="_blank" class="px-3 py-1.5 rounded-xl bg-white/90 text-slate-900 text-xs font-bold shadow-md hover:bg-white transition">
                                            Lihat Foto Penuh ↗
                                        </a>
                                    </div>
                                </div>
                            </template>
                            <template x-if="!currentImg">
                                <div class="text-center p-6 text-slate-400">
                                    <svg class="w-10 h-10 mx-auto mb-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span class="text-xs font-semibold text-slate-300 block">Belum ada foto</span>
                                    <span class="text-[10px] text-slate-500 block mt-0.5">Unggah berkas atau tempel link</span>
                                </div>
                            </template>
                        </div>

                        <!-- Opsi Pilihan: Upload Berkas atau Tautan URL -->
                        <div class="flex-1 w-full space-y-3.5">
                            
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

                            <input type="hidden" name="director_photo_source" :value="source">

                            <!-- Mode Upload File -->
                            <div x-show="source === 'upload'" class="space-y-1.5">
                                <input type="file" name="director_photo_file" accept="image/png,image/jpeg,image/jpg,image/webp"
                                       @change="onFile($event)"
                                       class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 border border-slate-200 rounded-xl bg-white p-1 cursor-pointer">
                                <p class="text-[11px] text-slate-400">Pilih berkas foto sambutan pimpinan dari komputer/laptop Anda.</p>
                            </div>

                            <!-- Mode URL Online -->
                            <div x-show="source === 'url'" class="space-y-1.5" style="display: none;">
                                <input type="text" name="director_photo_url" x-model="urlVal" 
                                       placeholder="Tempel https://... atau link Google Drive foto pimpinan"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] bg-white">
                                <p class="text-[11px] text-slate-400">Tempel link gambar online (HTTPS) atau tautan sharing publik Google Drive.</p>
                            </div>

                            <div class="pt-2 text-[11px] text-slate-500">
                                <span class="font-bold text-slate-700">Foto Saat Ini Tersimpan:</span>
                                <div class="mt-1 font-mono text-[10px] text-slate-600 truncate bg-slate-100 p-2 rounded-lg border border-slate-200" x-text="currentImg || 'Belum ada foto yang tersimpan'">
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="space-y-3 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul Sambutan</label>
                        <input type="text" name="director_welcome_title" value="{{ old('director_welcome_title', $profile['director_welcome_title']) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-[#007b83]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Isi Paragraf 1</label>
                        <textarea name="director_welcome_p1" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] leading-relaxed">{{ old('director_welcome_p1', $profile['director_welcome_p1']) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Isi Paragraf 2</label>
                        <textarea name="director_welcome_p2" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] leading-relaxed">{{ old('director_welcome_p2', $profile['director_welcome_p2']) }}</textarea>
                    </div>

                </div>
            </div>

            <!-- 3. FOTO GEDUNG & SEJARAH RUMAH SAKIT -->
            <div x-show="mainTab === 'sejarah'" style="display: none;" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-5">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-black text-slate-900 flex items-center gap-2">
                        <span>3.</span>
                        <span>Foto Gedung &amp; Sejarah Rumah Sakit</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Unggah foto resmi tampak depan gedung RSUD dan informasi pendirian rumah sakit.</p>
                </div>

                <!-- KOMPONEN FOTO GEDUNG / PROFIL UTAMA RUMAH SAKIT (UPLOAD BERKAS & URL + LIVE PREVIEW) -->
                <div x-data="{
                        source: '{{ !empty($profile['hospital_photo']) && str_starts_with($profile['hospital_photo'], 'http') && !str_contains($profile['hospital_photo'], 'uploads/profile') ? 'url' : 'upload' }}',
                        preview: null,
                        urlVal: '{{ $profile['hospital_photo'] ?? asset('images/rsud-building.png') }}',
                        get currentImg() {
                            if (this.preview) return this.preview;
                            if (this.urlVal && this.urlVal.trim()) {
                                const match = this.urlVal.match(/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i);
                                if (match && match[1]) {
                                    return 'https://drive.google.com/thumbnail?id=' + match[1] + '&sz=w1600';
                                }
                                return this.urlVal;
                            }
                            return '{{ asset('images/rsud-building.png') }}';
                        },
                        onFile(e) {
                            const f = e.target.files[0];
                            this.preview = f ? URL.createObjectURL(f) : null;
                        }
                     }" class="space-y-3">
                    
                    <div class="flex items-center justify-between">
                        <label class="block font-bold text-slate-700 uppercase tracking-wider text-xs">
                            Foto Gedung / Profil Rumah Sakit *
                        </label>
                        <span class="text-[11px] text-slate-400">Format: JPG, PNG, WEBP (Maks. 5 MB)</span>
                    </div>

                    <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/70 flex flex-col md:flex-row gap-6 items-start">
                        
                        <!-- Box Pratinjau Foto Gedung (Proporsi Landscape Sesuai Tampilan Publik) -->
                        <div class="w-full md:w-80 min-h-[160px] max-h-[220px] bg-slate-900 rounded-2xl overflow-hidden shrink-0 border border-slate-200 relative flex items-center justify-center shadow-xs">
                            <template x-if="currentImg">
                                <div class="w-full h-full relative group">
                                    <img :src="currentImg" 
                                         referrerpolicy="no-referrer"
                                         x-on:error="$el.src = '{{ asset('images/rsud-building.png') }}'" 
                                         alt="Pratinjau Foto Gedung RSUD" 
                                         class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                        <a :href="currentImg" target="_blank" class="px-3 py-1.5 rounded-xl bg-white/90 text-slate-900 text-xs font-bold shadow-md hover:bg-white transition">
                                            Lihat Foto Penuh ↗
                                        </a>
                                    </div>
                                </div>
                            </template>
                            <template x-if="!currentImg">
                                <div class="text-center p-6 text-slate-400">
                                    <svg class="w-10 h-10 mx-auto mb-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    <span class="text-xs font-semibold text-slate-300 block">Belum ada foto</span>
                                    <span class="text-[10px] text-slate-500 block mt-0.5">Unggah berkas atau tempel link</span>
                                </div>
                            </template>
                        </div>

                        <!-- Opsi Pilihan: Upload Berkas atau Tautan URL -->
                        <div class="flex-1 w-full space-y-3.5">
                            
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

                            <input type="hidden" name="hospital_photo_source" :value="source">

                            <!-- Mode Upload File -->
                            <div x-show="source === 'upload'" class="space-y-1.5">
                                <input type="file" name="hospital_photo_file" accept="image/png,image/jpeg,image/jpg,image/webp"
                                       @change="onFile($event)"
                                       class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 border border-slate-200 rounded-xl bg-white p-1 cursor-pointer">
                                <p class="text-[11px] text-slate-400">Pilih berkas foto tampak depan gedung rumah sakit dari komputer/laptop Anda.</p>
                            </div>

                            <!-- Mode URL Online -->
                            <div x-show="source === 'url'" class="space-y-1.5" style="display: none;">
                                <input type="text" name="hospital_photo_url" x-model="urlVal" 
                                       placeholder="Tempel https://... atau link Google Drive foto gedung RSUD"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] bg-white">
                                <p class="text-[11px] text-slate-400">Tempel tautan gambar online (HTTPS) atau link publik Google Drive.</p>
                            </div>

                            <div class="pt-2 text-[11px] text-slate-500">
                                <span class="font-bold text-slate-700">Foto Saat Ini:</span>
                                <div class="mt-1 font-mono text-[10px] text-slate-600 truncate bg-slate-100 p-2 rounded-lg border border-slate-200" x-text="currentImg || 'Default sistem: rsud-building.png'">
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- FORM TEKS SEJARAH -->
                <div class="space-y-4 pt-2">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul Ringkasan Sejarah</label>
                        <input type="text" name="history_title" value="{{ old('history_title', $profile['history_title'] ?? '') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-[#007b83]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Uraian Teks Sejarah</label>
                        <textarea name="history_text" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] leading-relaxed">{{ old('history_text', $profile['history_text'] ?? '') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Diresmikan</label>
                            <input type="text" name="inauguration_date" value="{{ old('inauguration_date', $profile['inauguration_date'] ?? '') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Operasional Penuh</label>
                            <input type="text" name="operational_date" value="{{ old('operational_date', $profile['operational_date'] ?? '') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83]">
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. VISI, MISI, FALSAFAH, JANJI LAYANAN SIAP & TUJUAN -->
            <div x-show="mainTab === 'visimisi'" style="display: none;" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-5">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-black text-slate-900 flex items-center gap-2">
                        <span>4.</span>
                        <span>Visi, Misi, Falsafah, Janji Layanan SIAP &amp; Tujuan</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Landasan filosofis dan etos kerja seluruh pegawai RSUD.</p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Visi Rumah Sakit</label>
                        <input type="text" name="vision" value="{{ old('vision', $profile['vision']) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-black text-slate-900 focus:ring-2 focus:ring-[#007b83]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">4 Misi Rumah Sakit</label>
                        <div class="space-y-2">
                            @foreach($profile['missions'] as $index => $mission)
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-full bg-teal-50 text-[#007b83] flex items-center justify-center font-bold text-xs shrink-0">{{ $index + 1 }}</span>
                                    <input type="text" name="missions[]" value="{{ $mission }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs">
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tugas Pokok & Fungsi RSUD -->
                    <div class="pt-4 border-t border-slate-100 space-y-4"
                         x-data="{
                            fungsiList: {{ Js::from(array_values($profile['fungsi_items'])) }},
                            addFungsi() {
                                this.fungsiList.push('');
                            },
                            removeFungsi(idx) {
                                if (this.fungsiList.length > 1) {
                                    this.fungsiList.splice(idx, 1);
                                }
                            },
                            letterOf(idx) {
                                return String.fromCharCode(97 + idx);
                            }
                         }">
                        <div>
                            <h3 class="text-sm font-black text-slate-900">Tugas Pokok &amp; Fungsi RSUD</h3>
                            <p class="text-[11px] text-slate-500 mt-0.5">Menggantikan bagian Tata Nilai SIAP &amp; Falsafah pada halaman Tentang Kami.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kalimat Pengantar</label>
                            <textarea name="tugas_intro" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] leading-relaxed">{{ old('tugas_intro', $profile['tugas_intro']) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tugas Pokok</label>
                            <textarea name="tugas_pokok" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] leading-relaxed bg-teal-50/30">{{ old('tugas_pokok', $profile['tugas_pokok']) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Daftar Fungsi</label>
                                <input type="text" name="fungsi_title" value="{{ old('fungsi_title', $profile['fungsi_title']) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Pengantar Daftar Fungsi</label>
                                <input type="text" name="fungsi_intro" value="{{ old('fungsi_intro', $profile['fungsi_intro']) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83]">
                            </div>
                        </div>

                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-bold text-slate-700">Daftar Butir Fungsi (a, b, c, ...)</label>
                                <button type="button" @click="addFungsi()" class="px-3 py-1 rounded-lg bg-teal-50 hover:bg-teal-100 text-[#007b83] border border-teal-200 text-[11px] font-bold transition cursor-pointer">
                                    + Tambah Fungsi
                                </button>
                            </div>

                            <div class="space-y-2">
                                <template x-for="(item, idx) in fungsiList" :key="idx">
                                    <div class="flex items-start gap-2">
                                        <span class="w-7 h-7 mt-1 rounded-full bg-teal-50 text-[#007b83] border border-teal-200 flex items-center justify-center font-bold text-xs shrink-0" x-text="letterOf(idx)"></span>
                                        <textarea name="fungsi_items[]" x-model="fungsiList[idx]" rows="2" placeholder="Tuliskan butir fungsi rumah sakit..." class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] leading-relaxed"></textarea>
                                        <button type="button" @click="removeFungsi(idx)" :disabled="fungsiList.length <= 1" class="mt-1 px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-[11px] font-bold transition disabled:opacity-30 cursor-pointer shrink-0">
                                            Hapus
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. JAJARAN PEJABAT STRUKTURAL & MANAJEMEN -->
            <div x-show="mainTab === 'pejabat'" style="display: none;" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6" x-data="{ activeTab: 'direktur' }" id="section-pejabat">
                <div class="border-b border-slate-100 pb-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-black text-slate-900 flex items-center gap-2">
                            <span>5.</span>
                            <span>Struktur &amp; Pejabat</span>
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">Kelola pejabat dan bagan organisasi.</p>
                    </div>

                    <!-- Tabs Navigasi Sub-Bagian -->
                    <div class="flex items-center gap-1.5 p-1.5 bg-slate-100 rounded-2xl shrink-0 overflow-x-auto">
                        <button type="button" @click="activeTab = 'direktur'" 
                                :class="activeTab === 'direktur' ? 'bg-white text-amber-800 shadow-xs font-black' : 'text-slate-600 font-semibold hover:text-slate-900'" 
                                class="px-3.5 py-2 rounded-xl text-xs transition cursor-pointer shrink-0 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            <span>Direktur (1)</span>
                        </button>
                        <button type="button" @click="activeTab = 'sekretariat'" 
                                :class="activeTab === 'sekretariat' ? 'bg-white text-teal-800 shadow-xs font-black' : 'text-slate-600 font-semibold hover:text-slate-900'" 
                                class="px-3.5 py-2 rounded-xl text-xs transition cursor-pointer shrink-0 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                            <span>Sekretariat ({{ count($profile['pejabat_sekretariat']) }})</span>
                        </button>
                        <button type="button" @click="activeTab = 'pelayanan'" 
                                :class="activeTab === 'pelayanan' ? 'bg-white text-blue-800 shadow-xs font-black' : 'text-slate-600 font-semibold hover:text-slate-900'" 
                                class="px-3.5 py-2 rounded-xl text-xs transition cursor-pointer shrink-0 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                            <span>Pelayanan ({{ count($profile['pejabat_pelayanan']) }})</span>
                        </button>
                        <button type="button" @click="activeTab = 'penunjang'" 
                                :class="activeTab === 'penunjang' ? 'bg-white text-purple-800 shadow-xs font-black' : 'text-slate-600 font-semibold hover:text-slate-900'" 
                                class="px-3.5 py-2 rounded-xl text-xs transition cursor-pointer shrink-0 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                            <span>Penunjang ({{ count($profile['pejabat_penunjang']) }})</span>
                        </button>
                        <button type="button" @click="activeTab = 'bagan'" 
                                :class="activeTab === 'bagan' ? 'bg-white text-emerald-800 shadow-xs font-black' : 'text-slate-600 font-semibold hover:text-slate-900'" 
                                class="px-3.5 py-2 rounded-xl text-xs transition cursor-pointer shrink-0 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Bagan Struktur</span>
                        </button>
                    </div>
                </div>

                <!-- TAB BAGAN STRUKTUR ORGANISASI (GAMBAR UPLOAD / URL EKSTERNAL) -->
                <div x-show="activeTab === 'bagan'" style="display: none;" class="space-y-4">
                    <div x-data="{
                            source: '{{ !empty($profile['org_chart_image']) && str_starts_with($profile['org_chart_image'], 'http') && !str_contains($profile['org_chart_image'], 'uploads/profile') ? 'url' : 'upload' }}',
                            preview: null,
                            urlVal: '{{ $profile['org_chart_image'] ?? '' }}',
                            removed: false,
                            get currentImg() {
                                if (this.removed) return '';
                                if (this.preview) return this.preview;
                                if (this.urlVal && this.urlVal.trim()) {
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
                                this.removed = false;
                                this.preview = f ? URL.createObjectURL(f) : null;
                            }
                         }" class="space-y-3">

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <label class="block font-bold text-slate-700 uppercase tracking-wider text-xs">
                                    Gambar Bagan Struktur Organisasi RSUD
                                </label>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    Akan tampil pada tab <strong>Bagan Struktur Organisasi</strong> di halaman Tentang Kami.
                                </p>
                            </div>
                            <span class="text-[11px] text-slate-400">Format: JPG, PNG, WEBP (Maks. 5 MB)</span>
                        </div>

                        <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/70 flex flex-col md:flex-row gap-6 items-start">
                            <!-- Preview Gambar -->
                            <div class="w-full md:w-72 aspect-[16/10] rounded-xl overflow-hidden bg-white border border-slate-200 flex items-center justify-center shrink-0 relative shadow-2xs">
                                <template x-if="currentImg">
                                    <img :src="currentImg" alt="Preview Bagan Struktur Organisasi" class="w-full h-full object-contain p-1.5">
                                </template>
                                <template x-if="!currentImg">
                                    <div class="text-center p-4 space-y-1">
                                        <span class="text-2xl block">🗂️</span>
                                        <span class="text-[11px] font-semibold text-slate-400 block">Belum ada gambar bagan</span>
                                    </div>
                                </template>
                            </div>

                            <!-- Kontrol Upload / URL -->
                            <div class="flex-1 w-full space-y-3">
                                <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-slate-200/70">
                                    <button type="button"
                                            @click="source = 'upload'; removed = false"
                                            :class="source === 'upload' ? 'bg-white text-[#007b83] font-bold shadow-xs' : 'text-slate-600 font-medium hover:text-slate-900'"
                                            class="px-3.5 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5 cursor-pointer">
                                        <span>📁 Unggah dari Komputer</span>
                                    </button>
                                    <button type="button"
                                            @click="source = 'url'; removed = false"
                                            :class="source === 'url' ? 'bg-white text-[#007b83] font-bold shadow-xs' : 'text-slate-600 font-medium hover:text-slate-900'"
                                            class="px-3.5 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5 cursor-pointer">
                                        <span>🔗 Tautan URL / GDrive</span>
                                    </button>
                                </div>

                                <input type="hidden" name="org_chart_image_source" :value="source">
                                <input type="hidden" name="remove_org_chart_image" :value="removed ? '1' : '0'">

                                <!-- Mode Upload File -->
                                <div x-show="source === 'upload'" class="space-y-1.5">
                                    <input type="file" name="org_chart_image_file" accept="image/png,image/jpeg,image/jpg,image/webp"
                                           @change="onFile($event)"
                                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 border border-slate-200 rounded-xl bg-white p-1 cursor-pointer">
                                    <p class="text-[11px] text-slate-400">Pilih berkas gambar Bagan Struktur Organisasi dari folder komputer/laptop.</p>
                                </div>

                                <!-- Mode URL Eksternal -->
                                <div x-show="source === 'url'" class="space-y-1.5" style="display: none;">
                                    <input type="text" name="org_chart_image_url" x-model="urlVal" @input="removed = false"
                                           placeholder="Tempel https://... atau link Google Drive gambar bagan struktur"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] bg-white">
                                    <p class="text-[11px] text-slate-400">Tempel link gambar online (HTTPS) atau link sharing publik Google Drive.</p>
                                </div>

                                <div x-show="currentImg" class="pt-1">
                                    <button type="button"
                                            @click="removed = true; preview = null; urlVal = ''"
                                            class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 cursor-pointer">
                                        Hapus gambar bagan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 0. TAB DIREKTUR UTAMA (PUNCAK BAGAN) -->
                <div x-show="activeTab === 'direktur'" class="space-y-6">

                    <div class="p-5 sm:p-6 rounded-2xl border-2 border-amber-300/80 bg-amber-50/20 shadow-xs space-y-5"
                         x-data="{
                             source: '{{ !empty($profile['director_bagan_photo']) && str_starts_with($profile['director_bagan_photo'], 'http') && !str_contains($profile['director_bagan_photo'], 'uploads/profile') ? 'url' : 'upload' }}',
                             preview: null,
                             urlVal: '{{ $profile['director_bagan_photo'] ?? '' }}',
                             welcomePhoto: '{{ $profile['director_photo'] ?? '' }}',
                             get currentImg() {
                                 if (this.preview) return this.preview;
                                 if (this.urlVal && this.urlVal.trim()) {
                                     const match = this.urlVal.match(/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i);
                                     if (match && match[1]) {
                                         return 'https://drive.google.com/thumbnail?id=' + match[1] + '&sz=w1600';
                                     }
                                     return this.urlVal;
                                 }
                                 return this.welcomePhoto;
                             },
                             onFile(e) {
                                 const f = e.target.files[0];
                                 this.preview = f ? URL.createObjectURL(f) : null;
                             }
                         }">
                        
                        <div class="flex items-center justify-between border-b border-amber-200/70 pb-3">
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-lg bg-amber-500 text-white font-black text-xs flex items-center justify-center shadow-xs">👑</span>
                                <div>
                                    <h4 class="text-xs sm:text-sm font-black text-slate-800 uppercase tracking-wider">Direktur RSUD R.A.A. Tjokronegoro</h4>
                                    <p class="text-[10.5px] text-slate-500">Puncak Bagan Struktur Organisasi &amp; Pop-up Detail Profil</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <input type="hidden" name="director_is_active" value="0">
                                <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-amber-200 text-[11px] font-bold text-slate-700 cursor-pointer hover:border-[#007b83] transition">
                                    <input type="checkbox"
                                           name="director_is_active"
                                           value="1"
                                           @checked($profile['director_is_active'] ?? true)
                                           class="w-3.5 h-3.5 rounded border-slate-300 text-[#007b83] focus:ring-[#007b83]">
                                    <span>Tampil di Web</span>
                                </label>
                                <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-md bg-amber-100 text-amber-800 border border-amber-200">
                                    Puncak Bagan
                                </span>
                            </div>
                        </div>

                        <!-- Grid Data Pokok Direktur -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Lengkap &amp; Gelar</label>
                                <input type="text" x-model="dirName" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold bg-white focus:ring-2 focus:ring-[#007b83]">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">NIP Pegawai</label>
                                <input type="text" x-model="dirNip" placeholder="197911122010012009" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono bg-white focus:ring-2 focus:ring-[#007b83]">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Jabatan</label>
                                <input type="text" x-model="dirRole" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Divisi / Penempatan</label>
                                <input type="text" x-model="dirDivision" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Pangkat / Golongan</label>
                                <input type="text" name="director_pangkat" value="{{ old('director_pangkat', $profile['director_pangkat'] ?? 'Pembina Tingkat I (IV/b)') }}" placeholder="Contoh: Pembina Tingkat I (IV/b)" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Tempat, Tanggal Lahir (TTL)</label>
                                <input type="text" name="director_ttl" value="{{ old('director_ttl', $profile['director_ttl'] ?? 'Kebumen, 12 November 1979') }}" placeholder="Contoh: Kebumen, 12 November 1979" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                            </div>
                        </div>

                        <!-- KOMPONEN FOTO DIREKTUR KHUSUS BAGAN STRUKTUR ORGANISASI & DETAIL PROFIL -->
                        <div class="space-y-3 pt-2">
                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="block font-bold text-slate-800 text-xs flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 text-[10px] font-black uppercase">Foto Bagan</span>
                                        <span>Foto Bagan Struktur Organisasi &amp; Pop-up Profil</span>
                                    </label>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Kosongkan jika ingin sama dengan foto sambutan di atas. Unggah foto pas formal jika ingin foto bagan berbeda.</p>
                                </div>
                                <span class="text-[11px] text-slate-400">Maks. 5 MB</span>
                            </div>

                            <div class="p-4 sm:p-5 rounded-2xl border border-amber-200/80 bg-white flex flex-col md:flex-row gap-5 items-start">
                                <!-- Box Pratinjau Foto Direktur Bagan -->
                                <div class="w-full md:w-48 h-60 bg-slate-900 rounded-2xl overflow-hidden shrink-0 border border-slate-200 relative flex items-center justify-center shadow-xs">
                                    <template x-if="currentImg">
                                        <div class="w-full h-full relative group">
                                            <img :src="currentImg" 
                                                 referrerpolicy="no-referrer"
                                                 x-on:error="$el.src = 'https://placehold.co/400x500?text=Foto+Bagan'" 
                                                 alt="Pratinjau Foto Bagan Direktur" 
                                                 class="w-full h-full object-cover">
                                            <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                                <a :href="currentImg" target="_blank" class="px-3 py-1.5 rounded-xl bg-white/90 text-slate-900 text-xs font-bold shadow-md hover:bg-white transition">
                                                    Lihat Foto Penuh ↗
                                                </a>
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="!currentImg">
                                        <div class="text-center p-6 text-slate-400">
                                            <svg class="w-10 h-10 mx-auto mb-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            <span class="text-xs font-semibold text-slate-300 block">Sama dengan Foto Sambutan</span>
                                            <span class="text-[10px] text-slate-500 block mt-0.5">Unggah jika ingin foto berbeda</span>
                                        </div>
                                    </template>
                                </div>

                                <!-- Opsi Pilihan: Upload Berkas atau Tautan URL -->
                                <div class="flex-1 w-full space-y-3">
                                    <div class="inline-flex items-center p-1 bg-slate-50 rounded-xl border border-slate-200 shadow-2xs">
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

                                    <input type="hidden" name="director_bagan_photo_source" :value="source">

                                    <!-- Mode Upload File -->
                                    <div x-show="source === 'upload'" class="space-y-1.5">
                                        <input type="file" name="director_bagan_photo_file" accept="image/png,image/jpeg,image/jpg,image/webp"
                                               @change="onFile($event)"
                                               class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-amber-50 file:text-amber-800 hover:file:bg-amber-100 border border-slate-200 rounded-xl bg-white p-1 cursor-pointer">
                                        <p class="text-[11px] text-slate-400">Pilih berkas foto formal/bagan pimpinan dari komputer/laptop Anda.</p>
                                    </div>

                                    <!-- Mode URL Online -->
                                    <div x-show="source === 'url'" class="space-y-1.5" style="display: none;">
                                        <input type="text" name="director_bagan_photo_url" x-model="urlVal" 
                                               placeholder="Tempel https://... atau link Google Drive foto bagan"
                                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] bg-white">
                                        <p class="text-[11px] text-slate-400">Tempel link gambar online (HTTPS) atau tautan sharing publik Google Drive.</p>
                                    </div>

                                    <div class="pt-1 text-[11px] text-slate-500">
                                        <span class="font-bold text-slate-700">Foto Saat Ini Tersimpan:</span>
                                        <div class="mt-1 font-mono text-[10px] text-slate-600 truncate bg-slate-100 p-2 rounded-lg border border-slate-200" x-text="currentImg || 'Kosong (otomatis menggunakan foto sambutan di atas)'">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Riwayat Karir & Pendidikan Direktur (Accordion) -->
                        <div x-data="{ 
                            careers: {{ json_encode($profile['director_career_history'] ?? []) }},
                            educations: {{ json_encode($profile['director_education_history'] ?? []) }},
                            openSection: false,
                            addCareer() {
                                this.careers.push({ position: '', institution: '', details_str: '' });
                            },
                            removeCareer(i) {
                                this.careers.splice(i, 1);
                            },
                            addEducation() {
                                this.educations.push({ degree: '', institution: '', year: '' });
                            },
                            removeEducation(i) {
                                this.educations.splice(i, 1);
                            }
                        }" class="pt-2 border-t border-amber-200/70">
                            <button type="button" 
                                    @click="openSection = !openSection" 
                                    class="w-full flex items-center justify-between px-3 py-2 rounded-xl bg-amber-100/70 hover:bg-amber-100 text-amber-950 text-xs font-bold transition">
                                <span class="flex items-center gap-1.5">
                                    <span>💼 &amp; 🎓</span>
                                    <span>Riwayat Jabatan &amp; Pendidikan Direktur</span>
                                    <span class="text-[10px] font-semibold text-amber-800 bg-white px-2 py-0.5 rounded-full border border-amber-200" x-text="careers.length + ' Jabatan • ' + educations.length + ' Pendidikan'"></span>
                                </span>
                                <svg class="w-4 h-4 transition-transform duration-200 text-amber-800" :class="openSection ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>

                            <div x-show="openSection" x-cloak style="display: none;" class="mt-4 space-y-4">
                                <!-- 1. Riwayat Jabatan Direktur -->
                                <div class="p-4 bg-white rounded-2xl border border-slate-200 space-y-3">
                                    <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                                        <label class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                                            <span>💼</span>
                                            <span>Riwayat Jabatan Direktur</span>
                                        </label>
                                        <button type="button" @click="addCareer()" class="px-2.5 py-1 rounded-lg bg-teal-50 hover:bg-teal-100 text-[#007b83] text-[10.5px] font-bold border border-teal-200 transition cursor-pointer">
                                            + Tambah Jabatan
                                        </button>
                                    </div>

                                    <template x-if="careers.length === 0">
                                        <p class="text-[11px] text-slate-400 italic py-1">Belum ada riwayat jabatan.</p>
                                    </template>

                                    <div class="space-y-2.5">
                                        <template x-for="(career, cIdx) in careers" :key="cIdx">
                                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-[10px] font-extrabold text-slate-500 uppercase tracking-wider" x-text="'Jabatan #' + (cIdx + 1)"></span>
                                                    <button type="button" @click="removeCareer(cIdx)" class="text-rose-500 hover:text-rose-700 text-[10.5px] font-bold cursor-pointer">
                                                        &times; Hapus
                                                    </button>
                                                </div>
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                                    <div>
                                                        <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Jabatan / Posisi</label>
                                                        <input type="text" :name="'director_career_history[' + cIdx + '][position]'" x-model="career.position" placeholder="Contoh: Direktur" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs bg-white focus:ring-1 focus:ring-[#007b83]">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Instansi / Rumah Sakit</label>
                                                        <input type="text" :name="'director_career_history[' + cIdx + '][institution]'" x-model="career.institution" placeholder="Contoh: RSUD R.A.A. Tjokronegoro" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs bg-white focus:ring-1 focus:ring-[#007b83]">
                                                    </div>
                                                </div>
                                                <div class="mt-1">
                                                    <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Sub-Jabatan / Detail Spesialisasi (Opsional, pisahkan dengan koma)</label>
                                                    <input type="text" :name="'director_career_history[' + cIdx + '][details_str]'" :value="Array.isArray(career.details) ? career.details.join(', ') : (career.details || '')" placeholder="Contoh: Dokter Ahli Madya, Dokter Ahli Muda, Dokter Ahli Pertama" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs bg-white focus:ring-1 focus:ring-[#007b83]">
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <!-- 2. Riwayat Pendidikan Direktur -->
                                <div class="p-4 bg-white rounded-2xl border border-slate-200 space-y-3">
                                    <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                                        <label class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                                            <span>🎓</span>
                                            <span>Riwayat Pendidikan Direktur</span>
                                        </label>
                                        <button type="button" @click="addEducation()" class="px-2.5 py-1 rounded-lg bg-teal-50 hover:bg-teal-100 text-[#007b83] text-[10.5px] font-bold border border-teal-200 transition cursor-pointer">
                                            + Tambah Pendidikan
                                        </button>
                                    </div>

                                    <template x-if="educations.length === 0">
                                        <p class="text-[11px] text-slate-400 italic py-1">Belum ada riwayat pendidikan.</p>
                                    </template>

                                    <div class="space-y-2.5">
                                        <template x-for="(edu, eIdx) in educations" :key="eIdx">
                                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-[10px] font-extrabold text-slate-500 uppercase tracking-wider" x-text="'Pendidikan #' + (eIdx + 1)"></span>
                                                    <button type="button" @click="removeEducation(eIdx)" class="text-rose-500 hover:text-rose-700 text-[10.5px] font-bold cursor-pointer">
                                                        &times; Hapus
                                                    </button>
                                                </div>
                                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                                    <div>
                                                        <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Jenjang / Jurusan</label>
                                                        <input type="text" :name="'director_education_history[' + eIdx + '][degree]'" x-model="edu.degree" placeholder="Contoh: Magister Kedokteran Klinis" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs bg-white focus:ring-1 focus:ring-[#007b83]">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Institusi / Sekolah</label>
                                                        <input type="text" :name="'director_education_history[' + eIdx + '][institution]'" x-model="edu.institution" placeholder="Contoh: UGM Yogyakarta" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs bg-white focus:ring-1 focus:ring-[#007b83]">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-bold text-slate-600 mb-0.5">Tahun Lulus</label>
                                                        <input type="text" :name="'director_education_history[' + eIdx + '][year]'" x-model="edu.year" placeholder="Contoh: 2018" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs bg-white focus:ring-1 focus:ring-[#007b83]">
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- 1. TAB SEKRETARIAT -->
                <div x-show="activeTab === 'sekretariat'" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($profile['pejabat_sekretariat'] as $idx => $p)
                            <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-4"
                                 x-data="{
                                     preview: null,
                                     urlVal: '{{ $p['photo'] ?? '' }}',
                                     get currentImg() {
                                         if (this.preview) return this.preview;
                                         if (this.urlVal && this.urlVal.trim()) {
                                             const match = this.urlVal.match(/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i);
                                             if (match && match[1]) {
                                                 return 'https://drive.google.com/thumbnail?id=' + match[1] + '&sz=w1000';
                                             }
                                             return this.urlVal;
                                         }
                                         return null;
                                     },
                                     onFile(e) {
                                         const file = e.target.files[0];
                                         if (file) {
                                             this.preview = URL.createObjectURL(file);
                                         }
                                     }
                                 }">
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200/80 pb-3">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-6 h-6 rounded-lg bg-teal-600 text-white font-black text-xs flex items-center justify-center shrink-0">{{ $idx + 1 }}</span>
                                        <h4 class="text-xs font-black text-slate-800 uppercase tracking-wider truncate">{{ $p['role'] }}</h4>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <input type="hidden" name="pejabat_sekretariat[{{ $idx }}][is_active]" value="0">
                                        <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-[11px] font-bold text-slate-700 cursor-pointer hover:border-[#007b83] transition">
                                            <input type="checkbox"
                                                   name="pejabat_sekretariat[{{ $idx }}][is_active]"
                                                   value="1"
                                                   @checked(($p['is_active'] ?? true) !== false)
                                                   class="w-3.5 h-3.5 rounded border-slate-300 text-[#007b83] focus:ring-[#007b83]">
                                            <span>Tampil di Web</span>
                                        </label>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-teal-100 text-teal-700">Sekretariat</span>
                                    </div>
                                </div>

                                <input type="hidden" name="pejabat_sekretariat[{{ $idx }}][id]" value="{{ $p['id'] ?? 'sek-'.($idx+1) }}">

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Lengkap &amp; Gelar</label>
                                        <input type="text" name="pejabat_sekretariat[{{ $idx }}][name]" value="{{ $p['name'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">NIP Pegawai</label>
                                        <input type="text" name="pejabat_sekretariat[{{ $idx }}][nip]" value="{{ $p['nip'] }}" placeholder="197xxxxxx ... atau -" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Jabatan</label>
                                        <input type="text" name="pejabat_sekretariat[{{ $idx }}][role]" value="{{ $p['role'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Sub-Bagian / Fokus</label>
                                        <input type="text" name="pejabat_sekretariat[{{ $idx }}][sub]" value="{{ $p['sub'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Pangkat / Golongan</label>
                                        <input type="text" name="pejabat_sekretariat[{{ $idx }}][pangkat]" value="{{ $p['pangkat'] ?? '' }}" placeholder="Contoh: Penata Tk. I (III/d)" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Tempat, Tanggal Lahir (TTL)</label>
                                        <input type="text" name="pejabat_sekretariat[{{ $idx }}][ttl]" value="{{ $p['ttl'] ?? '' }}" placeholder="Contoh: Purworejo, 12 Agustus 1975" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                </div>

                                <!-- Foto Pejabat Upload / URL -->
                                <div class="bg-white p-3.5 rounded-xl border border-slate-200 space-y-2">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl border border-slate-200 overflow-hidden shrink-0 bg-slate-100 flex items-center justify-center">
                                            <template x-if="currentImg">
                                                <img :src="currentImg" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!currentImg">
                                                <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            </template>
                                        </div>
                                        <div class="flex-grow space-y-1">
                                            <label class="block text-[11px] font-bold text-slate-700">Foto Profil Pejabat</label>
                                            <input type="file" name="pejabat_sekretariat_files[{{ $idx }}]" accept="image/*" @change="onFile($event)" class="block w-full text-[10px] text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100 cursor-pointer">
                                        </div>
                                    </div>
                                    <div>
                                        <input type="text" name="pejabat_sekretariat[{{ $idx }}][photo]" x-model="urlVal" placeholder="Atau tautan URL / Google Drive foto..." class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-[11px] bg-slate-50 font-mono">
                                    </div>
                                </div>

                                <!-- Form Riwayat Karir & Pendidikan Pejabat Sekretariat (Accordion) -->
                                <div x-data="{ 
                                    careers: {{ json_encode($p['career_history'] ?? []) }},
                                    educations: {{ json_encode($p['education_history'] ?? []) }},
                                    openSection: false,
                                    addCareer() {
                                        this.careers.push({ position: '', institution: '' });
                                    },
                                    removeCareer(i) {
                                        this.careers.splice(i, 1);
                                    },
                                    addEducation() {
                                        this.educations.push({ degree: '', institution: '', year: '' });
                                    },
                                    removeEducation(i) {
                                        this.educations.splice(i, 1);
                                    }
                                }" class="pt-2 border-t border-slate-200">
                                    <button type="button" 
                                            @click="openSection = !openSection" 
                                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-slate-700 text-xs font-bold transition">
                                        <span class="flex items-center gap-1.5">
                                            <span>💼 &amp; 🎓</span>
                                            <span>Riwayat Jabatan &amp; Pendidikan</span>
                                            <span class="text-[10px] font-semibold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200" x-text="careers.length + ' Jabatan • ' + educations.length + ' Pendidikan'"></span>
                                        </span>
                                        <svg class="w-4 h-4 transition-transform duration-200 text-slate-500" :class="openSection ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>

                                    <div x-show="openSection" x-cloak style="display: none;" class="mt-3 space-y-3">
                                        <!-- 1. Riwayat Jabatan -->
                                        <div class="p-3 bg-white rounded-xl border border-slate-200 space-y-2">
                                            <div class="flex items-center justify-between border-b border-slate-100 pb-1.5">
                                                <label class="text-[11px] font-bold text-slate-800 flex items-center gap-1">
                                                    <span>💼</span>
                                                    <span>Riwayat Jabatan</span>
                                                </label>
                                                <button type="button" @click="addCareer()" class="px-2 py-0.5 rounded bg-teal-50 hover:bg-teal-100 text-[#007b83] text-[10px] font-bold border border-teal-200 transition cursor-pointer">
                                                    + Tambah Jabatan
                                                </button>
                                            </div>

                                            <template x-if="careers.length === 0">
                                                <p class="text-[10.5px] text-slate-400 italic py-0.5">Belum ada riwayat jabatan khusus (otomatis menggunakan jabatan aktif).</p>
                                            </template>

                                            <div class="space-y-2">
                                                <template x-for="(career, cIdx) in careers" :key="cIdx">
                                                    <div class="p-2 rounded-lg bg-slate-50 border border-slate-200 space-y-1">
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-[9.5px] font-extrabold text-slate-500 uppercase tracking-wider" x-text="'Jabatan #' + (cIdx + 1)"></span>
                                                            <button type="button" @click="removeCareer(cIdx)" class="text-rose-500 hover:text-rose-700 text-[10px] font-bold cursor-pointer">&times; Hapus</button>
                                                        </div>
                                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                                                            <input type="text" :name="'pejabat_sekretariat[' + {{ $idx }} + '][career_history][' + cIdx + '][position]'" x-model="career.position" placeholder="Posisi / Jabatan" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white">
                                                            <input type="text" :name="'pejabat_sekretariat[' + {{ $idx }} + '][career_history][' + cIdx + '][institution]'" x-model="career.institution" placeholder="Instansi / RS" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white">
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>

                                        <!-- 2. Riwayat Pendidikan -->
                                        <div class="p-3 bg-white rounded-xl border border-slate-200 space-y-2">
                                            <div class="flex items-center justify-between border-b border-slate-100 pb-1.5">
                                                <label class="text-[11px] font-bold text-slate-800 flex items-center gap-1">
                                                    <span>🎓</span>
                                                    <span>Riwayat Pendidikan</span>
                                                </label>
                                                <button type="button" @click="addEducation()" class="px-2 py-0.5 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 text-[10px] font-bold border border-blue-200 transition cursor-pointer">
                                                    + Tambah Pendidikan
                                                </button>
                                            </div>

                                            <template x-if="educations.length === 0">
                                                <p class="text-[10.5px] text-slate-400 italic py-0.5">Belum ada riwayat pendidikan khusus (otomatis menggunakan standar ASN/Kemenkes).</p>
                                            </template>

                                            <div class="space-y-2">
                                                <template x-for="(edu, eIdx) in educations" :key="eIdx">
                                                    <div class="p-2 rounded-lg bg-slate-50 border border-slate-200 space-y-1">
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-[9.5px] font-extrabold text-slate-500 uppercase tracking-wider" x-text="'Pendidikan #' + (eIdx + 1)"></span>
                                                            <button type="button" @click="removeEducation(eIdx)" class="text-rose-500 hover:text-rose-700 text-[10px] font-bold cursor-pointer">&times; Hapus</button>
                                                        </div>
                                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-1.5">
                                                            <input type="text" :name="'pejabat_sekretariat[' + {{ $idx }} + '][education_history][' + eIdx + '][degree]'" x-model="edu.degree" placeholder="Jenjang / Gelar" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white">
                                                            <input type="text" :name="'pejabat_sekretariat[' + {{ $idx }} + '][education_history][' + eIdx + '][institution]'" x-model="edu.institution" placeholder="Universitas / Sekolah" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white">
                                                            <input type="text" :name="'pejabat_sekretariat[' + {{ $idx }} + '][education_history][' + eIdx + '][year]'" x-model="edu.year" placeholder="Tahun Lulus" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white">
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 2. TAB PELAYANAN -->
                <div x-show="activeTab === 'pelayanan'" class="space-y-6" style="display: none;">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($profile['pejabat_pelayanan'] as $idx => $p)
                            <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-4"
                                 x-data="{
                                     preview: null,
                                     urlVal: '{{ $p['photo'] ?? '' }}',
                                     get currentImg() {
                                         if (this.preview) return this.preview;
                                         if (this.urlVal && this.urlVal.trim()) {
                                             const match = this.urlVal.match(/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i);
                                             if (match && match[1]) {
                                                 return 'https://drive.google.com/thumbnail?id=' + match[1] + '&sz=w1000';
                                             }
                                             return this.urlVal;
                                         }
                                         return null;
                                     },
                                     onFile(e) {
                                         const file = e.target.files[0];
                                         if (file) {
                                             this.preview = URL.createObjectURL(file);
                                         }
                                     }
                                 }">
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200/80 pb-3">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-6 h-6 rounded-lg bg-blue-600 text-white font-black text-xs flex items-center justify-center shrink-0">{{ $idx + 1 }}</span>
                                        <h4 class="text-xs font-black text-slate-800 uppercase tracking-wider truncate">{{ $p['role'] }}</h4>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <input type="hidden" name="pejabat_pelayanan[{{ $idx }}][is_active]" value="0">
                                        <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-[11px] font-bold text-slate-700 cursor-pointer hover:border-[#007b83] transition">
                                            <input type="checkbox"
                                                   name="pejabat_pelayanan[{{ $idx }}][is_active]"
                                                   value="1"
                                                   @checked(($p['is_active'] ?? true) !== false)
                                                   class="w-3.5 h-3.5 rounded border-slate-300 text-[#007b83] focus:ring-[#007b83]">
                                            <span>Tampil di Web</span>
                                        </label>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-blue-100 text-blue-700">Pelayanan</span>
                                    </div>
                                </div>

                                <input type="hidden" name="pejabat_pelayanan[{{ $idx }}][id]" value="{{ $p['id'] ?? 'pel-'.($idx+1) }}">

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Lengkap &amp; Gelar</label>
                                        <input type="text" name="pejabat_pelayanan[{{ $idx }}][name]" value="{{ $p['name'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">NIP Pegawai</label>
                                        <input type="text" name="pejabat_pelayanan[{{ $idx }}][nip]" value="{{ $p['nip'] }}" placeholder="197xxxxxx ... atau -" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Jabatan</label>
                                        <input type="text" name="pejabat_pelayanan[{{ $idx }}][role]" value="{{ $p['role'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Sub-Bagian / Fokus</label>
                                        <input type="text" name="pejabat_pelayanan[{{ $idx }}][sub]" value="{{ $p['sub'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Pangkat / Golongan</label>
                                        <input type="text" name="pejabat_pelayanan[{{ $idx }}][pangkat]" value="{{ $p['pangkat'] ?? '' }}" placeholder="Contoh: Penata Tk. I (III/d)" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Tempat, Tanggal Lahir (TTL)</label>
                                        <input type="text" name="pejabat_pelayanan[{{ $idx }}][ttl]" value="{{ $p['ttl'] ?? '' }}" placeholder="Contoh: Purworejo, 12 Agustus 1975" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                </div>

                                <!-- Foto Pejabat Upload / URL -->
                                <div class="bg-white p-3.5 rounded-xl border border-slate-200 space-y-2">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl border border-slate-200 overflow-hidden shrink-0 bg-slate-100 flex items-center justify-center">
                                            <template x-if="currentImg">
                                                <img :src="currentImg" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!currentImg">
                                                <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            </template>
                                        </div>
                                        <div class="flex-grow space-y-1">
                                            <label class="block text-[11px] font-bold text-slate-700">Foto Profil Pejabat</label>
                                            <input type="file" name="pejabat_pelayanan_files[{{ $idx }}]" accept="image/*" @change="onFile($event)" class="block w-full text-[10px] text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                                        </div>
                                    </div>
                                    <div>
                                        <input type="text" name="pejabat_pelayanan[{{ $idx }}][photo]" x-model="urlVal" placeholder="Atau tautan URL / Google Drive foto..." class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-[11px] bg-slate-50 font-mono">
                                    </div>
                                </div>

                                <!-- Form Riwayat Karir & Pendidikan Pejabat Pelayanan (Accordion) -->
                                <div x-data="{ 
                                    careers: {{ json_encode($p['career_history'] ?? []) }},
                                    educations: {{ json_encode($p['education_history'] ?? []) }},
                                    openSection: false,
                                    addCareer() {
                                        this.careers.push({ position: '', institution: '' });
                                    },
                                    removeCareer(i) {
                                        this.careers.splice(i, 1);
                                    },
                                    addEducation() {
                                        this.educations.push({ degree: '', institution: '', year: '' });
                                    },
                                    removeEducation(i) {
                                        this.educations.splice(i, 1);
                                    }
                                }" class="pt-2 border-t border-slate-200">
                                    <button type="button" 
                                            @click="openSection = !openSection" 
                                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-slate-700 text-xs font-bold transition">
                                        <span class="flex items-center gap-1.5">
                                            <span>💼 &amp; 🎓</span>
                                            <span>Riwayat Jabatan &amp; Pendidikan</span>
                                            <span class="text-[10px] font-semibold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200" x-text="careers.length + ' Jabatan • ' + educations.length + ' Pendidikan'"></span>
                                        </span>
                                        <svg class="w-4 h-4 transition-transform duration-200 text-slate-500" :class="openSection ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>

                                    <div x-show="openSection" x-cloak style="display: none;" class="mt-3 space-y-3">
                                        <!-- 1. Riwayat Jabatan -->
                                        <div class="p-3 bg-white rounded-xl border border-slate-200 space-y-2">
                                            <div class="flex items-center justify-between border-b border-slate-100 pb-1.5">
                                                <label class="text-[11px] font-bold text-slate-800 flex items-center gap-1">
                                                    <span>💼</span>
                                                    <span>Riwayat Jabatan</span>
                                                </label>
                                                <button type="button" @click="addCareer()" class="px-2 py-0.5 rounded bg-teal-50 hover:bg-teal-100 text-[#007b83] text-[10px] font-bold border border-teal-200 transition cursor-pointer">
                                                    + Tambah Jabatan
                                                </button>
                                            </div>

                                            <template x-if="careers.length === 0">
                                                <p class="text-[10.5px] text-slate-400 italic py-0.5">Belum ada riwayat jabatan khusus (otomatis menggunakan jabatan aktif).</p>
                                            </template>

                                            <div class="space-y-2">
                                                <template x-for="(career, cIdx) in careers" :key="cIdx">
                                                    <div class="p-2 rounded-lg bg-slate-50 border border-slate-200 space-y-1">
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-[9.5px] font-extrabold text-slate-500 uppercase tracking-wider" x-text="'Jabatan #' + (cIdx + 1)"></span>
                                                            <button type="button" @click="removeCareer(cIdx)" class="text-rose-500 hover:text-rose-700 text-[10px] font-bold cursor-pointer">&times; Hapus</button>
                                                        </div>
                                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                                                            <input type="text" :name="'pejabat_pelayanan[' + {{ $idx }} + '][career_history][' + cIdx + '][position]'" x-model="career.position" placeholder="Posisi / Jabatan" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white">
                                                            <input type="text" :name="'pejabat_pelayanan[' + {{ $idx }} + '][career_history][' + cIdx + '][institution]'" x-model="career.institution" placeholder="Instansi / RS" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white">
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>

                                        <!-- 2. Riwayat Pendidikan -->
                                        <div class="p-3 bg-white rounded-xl border border-slate-200 space-y-2">
                                            <div class="flex items-center justify-between border-b border-slate-100 pb-1.5">
                                                <label class="text-[11px] font-bold text-slate-800 flex items-center gap-1">
                                                    <span>🎓</span>
                                                    <span>Riwayat Pendidikan</span>
                                                </label>
                                                <button type="button" @click="addEducation()" class="px-2 py-0.5 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 text-[10px] font-bold border border-blue-200 transition cursor-pointer">
                                                    + Tambah Pendidikan
                                                </button>
                                            </div>

                                            <template x-if="educations.length === 0">
                                                <p class="text-[10.5px] text-slate-400 italic py-0.5">Belum ada riwayat pendidikan khusus (otomatis menggunakan standar ASN/Kemenkes).</p>
                                            </template>

                                            <div class="space-y-2">
                                                <template x-for="(edu, eIdx) in educations" :key="eIdx">
                                                    <div class="p-2 rounded-lg bg-slate-50 border border-slate-200 space-y-1">
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-[9.5px] font-extrabold text-slate-500 uppercase tracking-wider" x-text="'Pendidikan #' + (eIdx + 1)"></span>
                                                            <button type="button" @click="removeEducation(eIdx)" class="text-rose-500 hover:text-rose-700 text-[10px] font-bold cursor-pointer">&times; Hapus</button>
                                                        </div>
                                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-1.5">
                                                            <input type="text" :name="'pejabat_pelayanan[' + {{ $idx }} + '][education_history][' + eIdx + '][degree]'" x-model="edu.degree" placeholder="Jenjang / Gelar" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white">
                                                            <input type="text" :name="'pejabat_pelayanan[' + {{ $idx }} + '][education_history][' + eIdx + '][institution]'" x-model="edu.institution" placeholder="Universitas / Sekolah" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white">
                                                            <input type="text" :name="'pejabat_pelayanan[' + {{ $idx }} + '][education_history][' + eIdx + '][year]'" x-model="edu.year" placeholder="Tahun Lulus" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white">
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 3. TAB PENUNJANG -->
                <div x-show="activeTab === 'penunjang'" class="space-y-6" style="display: none;">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($profile['pejabat_penunjang'] as $idx => $p)
                            <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-4"
                                 x-data="{
                                     preview: null,
                                     urlVal: '{{ $p['photo'] ?? '' }}',
                                     get currentImg() {
                                         if (this.preview) return this.preview;
                                         if (this.urlVal && this.urlVal.trim()) {
                                             const match = this.urlVal.match(/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i);
                                             if (match && match[1]) {
                                                 return 'https://drive.google.com/thumbnail?id=' + match[1] + '&sz=w1000';
                                             }
                                             return this.urlVal;
                                         }
                                         return null;
                                     },
                                     onFile(e) {
                                         const file = e.target.files[0];
                                         if (file) {
                                             this.preview = URL.createObjectURL(file);
                                         }
                                     }
                                 }">
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200/80 pb-3">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-6 h-6 rounded-lg bg-purple-600 text-white font-black text-xs flex items-center justify-center shrink-0">{{ $idx + 1 }}</span>
                                        <h4 class="text-xs font-black text-slate-800 uppercase tracking-wider truncate">{{ $p['role'] }}</h4>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <input type="hidden" name="pejabat_penunjang[{{ $idx }}][is_active]" value="0">
                                        <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-[11px] font-bold text-slate-700 cursor-pointer hover:border-[#007b83] transition">
                                            <input type="checkbox"
                                                   name="pejabat_penunjang[{{ $idx }}][is_active]"
                                                   value="1"
                                                   @checked(($p['is_active'] ?? true) !== false)
                                                   class="w-3.5 h-3.5 rounded border-slate-300 text-[#007b83] focus:ring-[#007b83]">
                                            <span>Tampil di Web</span>
                                        </label>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-purple-100 text-purple-700">Penunjang</span>
                                    </div>
                                </div>

                                <input type="hidden" name="pejabat_penunjang[{{ $idx }}][id]" value="{{ $p['id'] ?? 'pen-'.($idx+1) }}">

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Lengkap &amp; Gelar</label>
                                        <input type="text" name="pejabat_penunjang[{{ $idx }}][name]" value="{{ $p['name'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">NIP Pegawai</label>
                                        <input type="text" name="pejabat_penunjang[{{ $idx }}][nip]" value="{{ $p['nip'] }}" placeholder="197xxxxxx ... atau -" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama Jabatan</label>
                                        <input type="text" name="pejabat_penunjang[{{ $idx }}][role]" value="{{ $p['role'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Sub-Bagian / Fokus</label>
                                        <input type="text" name="pejabat_penunjang[{{ $idx }}][sub]" value="{{ $p['sub'] }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Pangkat / Golongan</label>
                                        <input type="text" name="pejabat_penunjang[{{ $idx }}][pangkat]" value="{{ $p['pangkat'] ?? '' }}" placeholder="Contoh: Penata Tk. I (III/d)" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Tempat, Tanggal Lahir (TTL)</label>
                                        <input type="text" name="pejabat_penunjang[{{ $idx }}][ttl]" value="{{ $p['ttl'] ?? '' }}" placeholder="Contoh: Purworejo, 12 Agustus 1975" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                                    </div>
                                </div>

                                <!-- Foto Pejabat Upload / URL -->
                                <div class="bg-white p-3.5 rounded-xl border border-slate-200 space-y-2">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl border border-slate-200 overflow-hidden shrink-0 bg-slate-100 flex items-center justify-center">
                                            <template x-if="currentImg">
                                                <img :src="currentImg" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!currentImg">
                                                <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            </template>
                                        </div>
                                        <div class="flex-grow space-y-1">
                                            <label class="block text-[11px] font-bold text-slate-700">Foto Profil Pejabat</label>
                                            <input type="file" name="pejabat_penunjang_files[{{ $idx }}]" accept="image/*" @change="onFile($event)" class="block w-full text-[10px] text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 cursor-pointer">
                                        </div>
                                    </div>
                                    <div>
                                        <input type="text" name="pejabat_penunjang[{{ $idx }}][photo]" x-model="urlVal" placeholder="Atau tautan URL / Google Drive foto..." class="w-full px-3 py-1.5 rounded-lg border border-slate-200 text-[11px] bg-slate-50 font-mono">
                                    </div>
                                </div>

                                <!-- Form Riwayat Karir & Pendidikan Pejabat Penunjang (Accordion) -->
                                <div x-data="{ 
                                    careers: {{ json_encode($p['career_history'] ?? []) }},
                                    educations: {{ json_encode($p['education_history'] ?? []) }},
                                    openSection: false,
                                    addCareer() {
                                        this.careers.push({ position: '', institution: '' });
                                    },
                                    removeCareer(i) {
                                        this.careers.splice(i, 1);
                                    },
                                    addEducation() {
                                        this.educations.push({ degree: '', institution: '', year: '' });
                                    },
                                    removeEducation(i) {
                                        this.educations.splice(i, 1);
                                    }
                                }" class="pt-2 border-t border-slate-200">
                                    <button type="button" 
                                            @click="openSection = !openSection" 
                                            class="w-full flex items-center justify-between px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-slate-700 text-xs font-bold transition">
                                        <span class="flex items-center gap-1.5">
                                            <span>💼 &amp; 🎓</span>
                                            <span>Riwayat Jabatan &amp; Pendidikan</span>
                                            <span class="text-[10px] font-semibold text-slate-500 bg-white px-2 py-0.5 rounded-full border border-slate-200" x-text="careers.length + ' Jabatan • ' + educations.length + ' Pendidikan'"></span>
                                        </span>
                                        <svg class="w-4 h-4 transition-transform duration-200 text-slate-500" :class="openSection ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>

                                    <div x-show="openSection" x-cloak style="display: none;" class="mt-3 space-y-3">
                                        <!-- 1. Riwayat Jabatan -->
                                        <div class="p-3 bg-white rounded-xl border border-slate-200 space-y-2">
                                            <div class="flex items-center justify-between border-b border-slate-100 pb-1.5">
                                                <label class="text-[11px] font-bold text-slate-800 flex items-center gap-1">
                                                    <span>💼</span>
                                                    <span>Riwayat Jabatan</span>
                                                </label>
                                                <button type="button" @click="addCareer()" class="px-2 py-0.5 rounded bg-teal-50 hover:bg-teal-100 text-[#007b83] text-[10px] font-bold border border-teal-200 transition cursor-pointer">
                                                    + Tambah Jabatan
                                                </button>
                                            </div>

                                            <template x-if="careers.length === 0">
                                                <p class="text-[10.5px] text-slate-400 italic py-0.5">Belum ada riwayat jabatan khusus (otomatis menggunakan jabatan aktif).</p>
                                            </template>

                                            <div class="space-y-2">
                                                <template x-for="(career, cIdx) in careers" :key="cIdx">
                                                    <div class="p-2 rounded-lg bg-slate-50 border border-slate-200 space-y-1">
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-[9.5px] font-extrabold text-slate-500 uppercase tracking-wider" x-text="'Jabatan #' + (cIdx + 1)"></span>
                                                            <button type="button" @click="removeCareer(cIdx)" class="text-rose-500 hover:text-rose-700 text-[10px] font-bold cursor-pointer">&times; Hapus</button>
                                                        </div>
                                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5">
                                                            <input type="text" :name="'pejabat_penunjang[' + {{ $idx }} + '][career_history][' + cIdx + '][position]'" x-model="career.position" placeholder="Posisi / Jabatan" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white">
                                                            <input type="text" :name="'pejabat_penunjang[' + {{ $idx }} + '][career_history][' + cIdx + '][institution]'" x-model="career.institution" placeholder="Instansi / RS" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white">
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>

                                        <!-- 2. Riwayat Pendidikan -->
                                        <div class="p-3 bg-white rounded-xl border border-slate-200 space-y-2">
                                            <div class="flex items-center justify-between border-b border-slate-100 pb-1.5">
                                                <label class="text-[11px] font-bold text-slate-800 flex items-center gap-1">
                                                    <span>🎓</span>
                                                    <span>Riwayat Pendidikan</span>
                                                </label>
                                                <button type="button" @click="addEducation()" class="px-2 py-0.5 rounded bg-blue-50 hover:bg-blue-100 text-blue-700 text-[10px] font-bold border border-blue-200 transition cursor-pointer">
                                                    + Tambah Pendidikan
                                                </button>
                                            </div>

                                            <template x-if="educations.length === 0">
                                                <p class="text-[10.5px] text-slate-400 italic py-0.5">Belum ada riwayat pendidikan khusus (otomatis menggunakan standar ASN/Kemenkes).</p>
                                            </template>

                                            <div class="space-y-2">
                                                <template x-for="(edu, eIdx) in educations" :key="eIdx">
                                                    <div class="p-2 rounded-lg bg-slate-50 border border-slate-200 space-y-1">
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-[9.5px] font-extrabold text-slate-500 uppercase tracking-wider" x-text="'Pendidikan #' + (eIdx + 1)"></span>
                                                            <button type="button" @click="removeEducation(eIdx)" class="text-rose-500 hover:text-rose-700 text-[10px] font-bold cursor-pointer">&times; Hapus</button>
                                                        </div>
                                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-1.5">
                                                            <input type="text" :name="'pejabat_penunjang[' + {{ $idx }} + '][education_history][' + eIdx + '][degree]'" x-model="edu.degree" placeholder="Jenjang / Gelar" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white">
                                                            <input type="text" :name="'pejabat_penunjang[' + {{ $idx }} + '][education_history][' + eIdx + '][institution]'" x-model="edu.institution" placeholder="Universitas / Sekolah" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white">
                                                            <input type="text" :name="'pejabat_penunjang[' + {{ $idx }} + '][education_history][' + eIdx + '][year]'" x-model="edu.year" placeholder="Tahun Lulus" class="px-2 py-1 rounded border border-slate-200 text-xs bg-white">
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            <!-- 6. MAKLUMAT PELAYANAN -->
            <div x-show="mainTab === 'maklumat'" style="display: none;" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-5">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-black text-slate-900 flex items-center gap-2">
                        <span>6.</span>
                        <span>Maklumat Pelayanan</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Unggah gambar resmi Maklumat Pelayanan dari file atau URL.</p>
                </div>

                <div class="space-y-5">
                    <!-- KOMPONEN GAMBAR MAKLUMAT PELAYANAN (UPLOAD & URL + LIVE PREVIEW) -->
                    <div x-data="{
                            source: '{{ !empty($profile['maklumat_image']) && str_starts_with($profile['maklumat_image'], 'http') && !str_contains($profile['maklumat_image'], 'uploads/profile') ? 'url' : 'upload' }}',
                            preview: null,
                            urlVal: '{{ $profile['maklumat_image'] }}',
                            get currentImg() {
                                if (this.preview) return this.preview;
                                if (this.urlVal && this.urlVal.trim()) {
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
                         }" class="space-y-3">
                        
                        <div class="flex items-center justify-between">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider text-xs">
                                Berkas Gambar Maklumat Pelayanan *
                            </label>
                            <span class="text-[11px] text-slate-400">Format: JPG, PNG, WEBP (Maks. 5 MB)</span>
                        </div>

                        <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/70 flex flex-col md:flex-row gap-6 items-start">
                            
                            <!-- Box Pratinjau Gambar Maklumat (Sesuai Proporsi Sertifikat / Banner) -->
                            <div class="w-full md:w-80 min-h-[180px] max-h-[300px] bg-slate-900 rounded-2xl overflow-hidden shrink-0 border border-slate-200 relative flex items-center justify-center shadow-xs">
                                <template x-if="currentImg">
                                    <div class="w-full h-full relative group">
                                        <img :src="currentImg" 
                                             referrerpolicy="no-referrer"
                                             x-on:error="$el.src = 'https://placehold.co/800x600?text=Gambar+Maklumat+Tidak+Ditemukan'" 
                                             alt="Pratinjau Maklumat Pelayanan" 
                                             class="w-full h-full max-h-[300px] object-contain p-2 bg-slate-900/50">
                                        <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                            <a :href="currentImg" target="_blank" class="px-3 py-1.5 rounded-xl bg-white/90 text-slate-900 text-xs font-bold shadow-md hover:bg-white transition">
                                                Lihat Gambar Penuh ↗
                                            </a>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="!currentImg">
                                    <div class="text-center p-6 text-slate-400">
                                        <svg class="w-10 h-10 mx-auto mb-2 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-xs font-semibold text-slate-300 block">Belum ada gambar maklumat</span>
                                        <span class="text-[10px] text-slate-500 block mt-0.5">Unggah berkas atau tempel link</span>
                                    </div>
                                </template>
                            </div>

                            <!-- Opsi Pilihan: Upload Berkas atau Tautan URL -->
                            <div class="flex-1 w-full space-y-3.5">
                                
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

                                <input type="hidden" name="maklumat_image_source" :value="source">

                                <!-- Mode Upload File -->
                                <div x-show="source === 'upload'" class="space-y-1.5">
                                    <input type="file" name="maklumat_image_file" accept="image/png,image/jpeg,image/jpg,image/webp"
                                           @change="onFile($event)"
                                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 border border-slate-200 rounded-xl bg-white p-1 cursor-pointer">
                                    <p class="text-[11px] text-slate-400">Pilih berkas foto/scan sertifikat Maklumat Pelayanan dari komputer/laptop.</p>
                                </div>

                                <!-- Mode URL Online -->
                                <div x-show="source === 'url'" class="space-y-1.5" style="display: none;">
                                    <input type="text" name="maklumat_image_url" x-model="urlVal" 
                                           placeholder="Tempel https://... atau link Google Drive gambar maklumat"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83] bg-white">
                                    <p class="text-[11px] text-slate-400">Tempel link gambar online (HTTPS) atau link sharing publik Google Drive.</p>
                                </div>
                            </div>

                        </div>
                    </div>


                </div>
            </div>

            <!-- 7. KONTAK & LOKASI KAMI -->
            <div x-show="mainTab === 'kontak'" style="display: none;" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-6">
                <div class="border-b border-slate-100 pb-4">
                    <h2 class="text-base font-black text-slate-900 flex items-center gap-2">
                        <span>7.</span>
                        <span>Kontak &amp; Lokasi Kami</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Atur peta Google Maps, judul kartu layanan informasi, dan jam operasional pada bagian bawah halaman /tentang-kami. Alamat, telepon, email, dan WhatsApp otomatis diambil dari <a href="{{ route('admin.settings.index') }}" class="font-bold text-[#007b83] hover:underline">Pengaturan Umum RS</a>.
                    </p>
                </div>

                <div class="space-y-5">
                    <!-- Judul & Subjudul Section -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Bagian</label>
                            <input type="text" name="contact_title" value="{{ old('contact_title', $profile['contact_title']) }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold focus:ring-2 focus:ring-[#007b83]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Subjudul / Pengantar</label>
                            <input type="text" name="contact_subtitle" value="{{ old('contact_subtitle', $profile['contact_subtitle']) }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#007b83]">
                        </div>
                    </div>

                    <!-- Pengaturan Peta -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-4">
                        <div class="text-xs font-black text-slate-800 uppercase tracking-wider">Peta Google Maps</div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Label Header Peta</label>
                                <input type="text" name="contact_map_label" value="{{ old('contact_map_label', $profile['contact_map_label']) }}"
                                       placeholder="Contoh: Peta Lokasi RSUD R.A.A. Tjokronegoro"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Koordinat Google Maps (Latitude, Longitude)</label>
                                <input type="text" name="contact_coordinates" value="{{ old('contact_coordinates', $profile['contact_coordinates']) }}"
                                       placeholder="Contoh: -7.7403, 109.9958"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-mono bg-white focus:ring-2 focus:ring-[#007b83]">
                                <p class="text-[10.5px] text-slate-400 mt-1">Otomatis memperbarui titik peta &amp; tombol Petunjuk Arah.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Layanan Informasi -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div class="text-xs font-black text-slate-800 uppercase tracking-wider">Kartu Layanan Informasi</div>
                            <span class="text-[11px] text-slate-500">
                                Alamat, Telepon, Email &amp; WhatsApp diatur di <a href="{{ route('admin.settings.index') }}" class="font-bold text-[#007b83] hover:underline">Pengaturan Umum RS</a>.
                            </span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Telepon</label>
                                <input type="text" name="contact_phone_note" value="{{ old('contact_phone_note', $profile['contact_phone_note']) }}"
                                       placeholder="Layanan 24 Jam (UGD)"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Kartu Layanan Informasi</label>
                                <input type="text" name="contact_info_title" value="{{ old('contact_info_title', $profile['contact_info_title']) }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold bg-white focus:ring-2 focus:ring-[#007b83]">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Kartu Layanan Informasi</label>
                                <input type="text" name="contact_info_desc" value="{{ old('contact_info_desc', $profile['contact_info_desc']) }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs bg-white focus:ring-2 focus:ring-[#007b83]">
                            </div>
                        </div>
                    </div>

                    <!-- Jam Operasional -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-4">
                        <div class="text-xs font-black text-slate-800 uppercase tracking-wider">Jam Operasional</div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Instalasi Gawat Darurat (IGD)</label>
                                <input type="text" name="contact_hours_igd" value="{{ old('contact_hours_igd', $profile['contact_hours_igd']) }}"
                                       placeholder="24 Jam"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-rose-600 bg-white focus:ring-2 focus:ring-[#007b83]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Poliklinik Rawat Jalan</label>
                                <input type="text" name="contact_hours_poli" value="{{ old('contact_hours_poli', $profile['contact_hours_poli']) }}"
                                       placeholder="07:30 - 14:00"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold bg-white focus:ring-2 focus:ring-[#007b83]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Administrasi &amp; Umum</label>
                                <input type="text" name="contact_hours_admin" value="{{ old('contact_hours_admin', $profile['contact_hours_admin']) }}"
                                       placeholder="Senin - Jumat"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold bg-white focus:ring-2 focus:ring-[#007b83]">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TOMBOL SIMPAN KONTEN -->
            <div class="flex items-center justify-end gap-3 sticky bottom-4 bg-white/95 backdrop-blur-md p-4 rounded-2xl border border-slate-200 shadow-lg">
                <a href="{{ route('about') }}" target="_blank" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                    Pratinjau di Web
                </a>
                <button type="submit" class="px-7 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-black shadow-md transition cursor-pointer">
                    Simpan Perubahan Halaman Tentang RS
                </button>
            </div>

        </form>

    </div>

</x-layouts.admin>
