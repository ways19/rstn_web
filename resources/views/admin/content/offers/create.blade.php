<x-layouts.admin title="Tambah Penawaran Brosur">
<div class="w-full max-w-5xl space-y-4">
    <div>
        <a href="{{ route('admin.offers.index') }}" 
           class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-[#007b83] transition group select-none">
            <span class="w-7 h-7 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-slate-500 group-hover:border-teal-300 group-hover:bg-teal-50 group-hover:text-[#007b83] shadow-2xs transition">
                <svg class="w-3.5 h-3.5 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </span>
            <span>Kembali ke Daftar Penawaran</span>
        </a>
    </div>

    <!-- Opsi 1: Pilih dari Layanan yang Sudah Ada (Rekomendasi Satu Pintu) -->
    <div class="bg-gradient-to-r from-teal-50 to-emerald-50/50 p-6 rounded-3xl border border-teal-200 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="px-2.5 py-0.5 rounded-full bg-[#007b83] text-white text-[10px] font-bold uppercase tracking-wider">
                    Satu Pintu Layanan
                </span>
                <h3 class="text-sm font-extrabold text-slate-900 mt-1">Pilih dari Layanan Medis yang Sudah Ada</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pilih layanan rumah sakit untuk langsung diaktifkan sebagai brosur di katalog penawaran.</p>
            </div>
            <a href="{{ route('admin.services.create', ['penawaran' => 1]) }}" class="px-3.5 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold transition flex items-center gap-1.5 self-start sm:self-auto shadow-xs shrink-0">
                <span>+ Buat Layanan Baru</span>
                <span>&rarr;</span>
            </a>
        </div>

        @if(isset($availableServices) && $availableServices->isNotEmpty())
            <form action="{{ route('admin.offers.store') }}" method="POST" class="flex flex-col sm:flex-row items-center gap-3 pt-2">
                @csrf
                <div class="w-full sm:flex-1">
                    <select name="service_id" required class="w-full px-4 py-2.5 rounded-xl border border-teal-300 bg-white text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#007b83]">
                        <option value="">-- Pilih Layanan Rumah Sakit --</option>
                        @foreach($availableServices as $srv)
                            <option value="{{ $srv->id }}" {{ $srv->show_in_slider_penawaran ? 'disabled' : '' }}>
                                {{ $srv->title }} ({{ ucfirst($srv->category) }}) {{ $srv->show_in_slider_penawaran ? '— [Sudah Aktif di Penawaran]' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shrink-0 cursor-pointer shadow-xs">
                    Aktifkan Sebagai Penawaran
                </button>
            </form>
        @endif
    </div>

    <div class="bg-white px-6 sm:px-8 py-6 rounded-3xl border border-slate-200 shadow-sm space-y-6">
        <div class="pb-3 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Form Input Penawaran Mandiri (Opsional)</h2>
                <p class="text-xs text-slate-500 mt-0.5">Gunakan form di bawah hanya jika penawaran/brosur ini bersifat promosi umum (tidak terikat pada data layanan medis).</p>
            </div>
            <span class="text-[11px] font-semibold text-slate-400 bg-slate-100 px-2.5 py-1 rounded-full">Non-Layanan</span>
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

        <form action="{{ route('admin.offers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 text-xs">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-8">
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Judul Penawaran / Paket Pelayanan *
                    </label>
                    <input type="text" name="title" required value="{{ old('title') }}" 
                           placeholder="Contoh: Paket Operasi Katarak Phacoemulsifikasi Modern" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                </div>

                <div class="md:col-span-4">
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Badge / Label Tag
                    </label>
                    <input type="text" name="badge" value="{{ old('badge') }}" 
                           placeholder="Contoh: Promo Khusus, Paket Hemat, Unggulan" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                </div>
            </div>

            <!-- Upload Gambar Brosur -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-4" x-data="{ imageType: 'upload' }">
                <div class="flex items-center justify-between">
                    <label class="block font-bold text-slate-700 uppercase tracking-wider">
                        Gambar Brosur *
                    </label>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="imageType = 'upload'" :class="imageType === 'upload' ? 'bg-[#007b83] text-white font-bold' : 'bg-white text-slate-600 border border-slate-200'" class="px-3 py-1 rounded-lg text-[11px] transition">Unggah Berkas</button>
                        <button type="button" @click="imageType = 'url'" :class="imageType === 'url' ? 'bg-[#007b83] text-white font-bold' : 'bg-white text-slate-600 border border-slate-200'" class="px-3 py-1 rounded-lg text-[11px] transition">Input URL</button>
                    </div>
                </div>

                <div x-show="imageType === 'upload'">
                    <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 cursor-pointer">
                    <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, atau WebP. Maks 5MB. Disarankan rasio 1:1 (persegi) atau poster vertikal (4:5).</p>
                </div>

                <div x-show="imageType === 'url'" style="display: none;">
                    <input type="url" name="image_url" value="{{ old('image_url') }}" placeholder="https://example.com/brosur.jpg" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                    <p class="text-[11px] text-slate-400 mt-1">Masukkan tautan langsung gambar brosur dari internet.</p>
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Ringkasan Singkat (Excerpt)
                </label>
                <textarea name="excerpt" rows="2" placeholder="Ringkasan singkat penawaran yang tampil di pratinjau..." class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">{{ old('excerpt') }}</textarea>
            </div>

            <div>
                <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Deskripsi Lengkap / Ketentuan Brosur
                </label>
                <textarea name="description" rows="4" placeholder="Tuliskan rincian paket, fasilitas yang didapat, syarat dan ketentuan berlaku..." class="w-full px-4 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-4">
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Teks Tombol CTA
                    </label>
                    <input type="text" name="cta_text" value="{{ old('cta_text', 'Selengkapnya') }}" placeholder="Selengkapnya" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                </div>

                <div class="md:col-span-5">
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Link Eksternal Tambahan (Opsional)
                    </label>
                    <input type="text" name="cta_url" value="{{ old('cta_url') }}" placeholder="Kosongkan untuk otomatis membuka brosur" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                </div>

                <div class="md:col-span-3">
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Urutan Tampil
                    </label>
                    <input type="number" name="order" value="{{ old('order', 0) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white">
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#007b83]"></div>
                </label>
                <span class="font-bold text-slate-700">Tampilkan di Website & Slider Beranda</span>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.offers.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold hover:bg-slate-50 transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-[#007b83] hover:bg-[#005b64] text-white font-bold rounded-xl shadow transition">Simpan Penawaran</button>
            </div>
        </form>
    </div>
</div>
</x-layouts.admin>