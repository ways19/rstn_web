<x-layouts.app title="Pengaduan Layanan Umum — RSUD R.A.A. Tjokronegoro" meta-description="Kanal Resmi Pengaduan Pelayanan Umum & Saran RSUD R.A.A. Tjokronegoro Purworejo. Sampaikan keluhan, kritik, saran, maupun apresiasi pelayanan kesehatan dengan mudah, cepat, dan terpercaya.">

    {{-- Banner Header --}}
    <x-page-header
        title="Pengaduan Layanan Umum"
        description="Kanal Resmi Pengaduan Pelayanan Umum & Saran RSUD R.A.A. Tjokronegoro Purworejo"
    />

    {{-- Breadcrumb Dinamis --}}
    <div class="bg-slate-50 border-b border-slate-200/60">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-2.5 sm:py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ route('aduan.pengaduan.online.pasien') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Aduan</a>
                <span class="text-slate-300">&rsaquo;</span>
                <span class="font-semibold text-[#007b83]">Pengaduan Layanan Umum</span>
            </nav>
        </div>
    </div>

    {{-- Main Content Section --}}
    <section class="pt-4 sm:pt-6 pb-12 sm:pb-16 bg-slate-50/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            {{-- 2-Kolom Utama: Kiri (Informasi & Alur & WA Humas), Kanan (Formulir Aduan Modern) --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                {{-- KOLOM KIRI: Informasi Pengaduan, Alur Tindak Lanjut & Kontak Langsung --}}
                <div class="lg:col-span-6 space-y-6">

                    {{-- Card Utama Pengantar --}}
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xs space-y-6">
                        
                        {{-- Header Info --}}
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-teal-50 text-[#007b83] border border-teal-100 flex items-center justify-center shrink-0 shadow-2xs mt-0.5">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h1 class="text-base sm:text-lg lg:text-xl font-extrabold text-slate-900 leading-snug">
                                    Layanan Pengaduan Umum &amp; Aspirasi
                                </h1>
                                <p class="text-xs sm:text-sm font-semibold text-[#007b83] mt-0.5">
                                    RSUD R.A.A. Tjokronegoro Purworejo
                                </p>
                            </div>
                        </div>

                        {{-- Paragraf Komitmen Pelayanan --}}
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            RSUD R.A.A. Tjokronegoro senantiasa berkomitmen untuk memberikan pelayanan kesehatan terbaik kepada masyarakat. Guna mewujudkan pelayanan prima, kami menyediakan kanal <strong>Pengaduan Layanan Umum</strong> ini sebagai wadah bagi Anda untuk memberikan saran, kritik, masukan, maupun aduan terkait pelayanan yang kami berikan.
                        </p>

                        {{-- Alur dan Tindak Lanjut Pengaduan --}}
                        <div class="pt-2 border-t border-slate-100 space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-4 rounded-full bg-[#007b83]"></span>
                                <h2 class="text-xs sm:text-sm font-bold text-slate-900 uppercase tracking-wider">
                                    Alur dan Tindak Lanjut Pengaduan:
                                </h2>
                            </div>

                            <div class="space-y-3.5">
                                {{-- Step 1 --}}
                                <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-50/80 border border-slate-100 hover:border-teal-200 transition">
                                    <span class="w-7 h-7 rounded-xl bg-teal-100/80 text-[#007b83] font-bold text-xs flex items-center justify-center shrink-0">
                                        1
                                    </span>
                                    <div class="text-xs leading-relaxed space-y-0.5">
                                        <p class="font-bold text-slate-800">Penerimaan Aduan</p>
                                        <p class="text-slate-500">
                                            Laporan yang Anda sampaikan akan langsung tercatat dan masuk ke sistem Tim Humas &amp; Pengaduan RSUD R.A.A. Tjokronegoro.
                                        </p>
                                    </div>
                                </div>

                                {{-- Step 2 --}}
                                <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-50/80 border border-slate-100 hover:border-teal-200 transition">
                                    <span class="w-7 h-7 rounded-xl bg-teal-100/80 text-[#007b83] font-bold text-xs flex items-center justify-center shrink-0">
                                        2
                                    </span>
                                    <div class="text-xs leading-relaxed space-y-0.5">
                                        <p class="font-bold text-slate-800">Klarifikasi &amp; Verifikasi</p>
                                        <p class="text-slate-500">
                                            Tim Humas akan melakukan koordinasi internal dengan unit/instalasi terkait untuk memverifikasi fakta dan menyusun langkah penyelesaian.
                                        </p>
                                    </div>
                                </div>

                                {{-- Step 3 --}}
                                <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-50/80 border border-slate-100 hover:border-teal-200 transition">
                                    <span class="w-7 h-7 rounded-xl bg-teal-100/80 text-[#007b83] font-bold text-xs flex items-center justify-center shrink-0">
                                        3
                                    </span>
                                    <div class="text-xs leading-relaxed space-y-0.5">
                                        <p class="font-bold text-slate-800">Penyampaian Respons</p>
                                        <p class="text-slate-500">
                                            Hasil penanganan aduan akan kami sampaikan kembali kepada Anda melalui kontak WhatsApp atau Email yang dicantumkan.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Box Hijau Callout: Hubungi Via WhatsApp (Langsung dari Web RS Lama) --}}
                        <div class="bg-gradient-to-br from-emerald-50 to-teal-50/60 rounded-2xl p-4 sm:p-5 border border-emerald-200/90 space-y-3.5">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-xs">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm0 18.15c-1.49 0-2.95-.4-4.22-1.16l-.3-.18-3.13.82.84-3.05-.2-.31a8.17 8.17 0 01-1.25-4.36c0-4.52 3.68-8.2 8.2-8.2 2.19 0 4.25.85 5.8 2.4 1.55 1.55 2.4 3.61 2.4 5.8 0 4.52-3.68 8.2-8.14 8.24zm4.49-6.16c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.79.97-.14.17-.29.19-.54.07-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.39-1.72-.14-.25-.02-.38.11-.5.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.4-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.23.25-.87.85-.87 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.75.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.06-.11-.23-.17-.48-.29z"/>
                                    </svg>
                                </div>
                                <div class="space-y-0.5">
                                    <h3 class="text-xs sm:text-sm font-bold text-emerald-950">
                                        Hubungi Via WhatsApp:
                                    </h3>
                                    <p class="text-xs text-emerald-900 leading-relaxed">
                                        Anda juga dapat menyampaikan pengaduan atau aspirasi langsung melalui nomor WhatsApp Pengaduan Humas:
                                    </p>
                                </div>
                            </div>

                            <a
                                href="https://wa.me/{{ $siteContact['humas_whatsapp_href'] }}?text=Halo%20Humas%20RSUD%20R.A.A.%20Tjokronegoro,%20saya%20ingin%20menyampaikan%20pengaduan%20layanan..."
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm shadow-xs hover:shadow-md transition cursor-pointer select-none"
                            >
                                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm0 18.15c-1.49 0-2.95-.4-4.22-1.16l-.3-.18-3.13.82.84-3.05-.2-.31a8.17 8.17 0 01-1.25-4.36c0-4.52 3.68-8.2 8.2-8.2 2.19 0 4.25.85 5.8 2.4 1.55 1.55 2.4 3.61 2.4 5.8 0 4.52-3.68 8.2-8.14 8.24z"/>
                                </svg>
                                <span>Hubungi via WhatsApp ({{ $siteContact['humas_whatsapp'] }})</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>

                        <x-public.unit-contacts placement="aduan" title="Kontak Aduan Tambahan" />

                        {{-- Kalimat Penutup Resmi --}}
                        <p class="text-xs text-slate-500 italic leading-relaxed pt-1">
                            "Aspirasi Anda sangat berharga bagi kami untuk terus berbenah dan meningkatkan kualitas pelayanan kesehatan demi kesembuhan dan kenyamanan seluruh pasien."
                        </p>

                        {{-- Kontak Resmi Tambahan --}}
                        <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 font-bold">🚨</span>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800">IGD &amp; Ambulans 24 Jam</p>
                                    <a href="tel:{{ $siteContact['emergency_href'] }}" class="text-rose-600 font-semibold hover:underline">{{ $siteContact['emergency_phone'] }}</a>
                                </div>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-lg bg-teal-100 text-[#007b83] flex items-center justify-center shrink-0 font-bold">✉</span>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800">Email Resmi RSUD</p>
                                    <a href="mailto:{{ $siteContact['email'] }}" class="text-slate-600 hover:text-[#007b83] truncate block">{{ $siteContact['email'] }}</a>
                                </div>
                            </div>
                        </div>

                        {{-- Box Lacak Aduan Publik --}}
                        <div class="bg-gradient-to-br from-teal-50/80 via-white to-sky-50/50 rounded-2xl p-4 sm:p-5 border border-teal-200/90 space-y-3">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-[#007b83] text-white flex items-center justify-center shrink-0 shadow-2xs">
                                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                                <div class="space-y-0.5 min-w-0">
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">
                                        Sudah Memiliki Nomor Tiket Aduan?
                                    </h3>
                                    <p class="text-xs text-slate-500 leading-relaxed">
                                        Pantau status verifikasi dan tindak lanjut aduan Anda secara transparan dan real-time.
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('aduan.lacak') }}"
                               class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-white hover:bg-teal-50 border border-teal-300 text-[#007b83] font-bold text-xs sm:text-sm shadow-2xs hover:shadow-xs transition select-none">
                                <span>Lacak Status Tiket Pengaduan</span>
                                <span class="text-xs">&rarr;</span>
                            </a>
                        </div>

                    </div>

                </div>

                {{-- KOLOM KANAN: Kirim Aduan Layanan (Formulir Interaktif Modern) --}}
                <div class="lg:col-span-6" id="form-pengaduan">
                    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-md p-6 sm:p-8 space-y-6 relative overflow-hidden">
                        
                        {{-- Top Accent Gradient Bar --}}
                        <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-[#007b83] via-teal-400 to-emerald-500"></div>

                        {{-- Header Form --}}
                        <div class="space-y-2">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-xl bg-teal-50 text-[#007b83] border border-teal-200/60 flex items-center justify-center shadow-2xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </span>
                                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                                    Kirim Aduan Layanan
                                </h2>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                                Mengalami ketidaknyamanan dalam pelayanan, fasilitas, atau respon staf kami? Sampaikan keluhan Anda dengan mengisi formulir aduan di bawah ini.
                            </p>
                        </div>

                        {{-- 3 Jaminan Resmi (Trust Badges) --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 py-3 px-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 text-slate-700 text-[11.5px] font-medium">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Resmi Humas RSUD</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Tindak lanjut cepat</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Privasi terjaga</span>
                            </div>
                        </div>

                        {{-- Notifikasi Sukses --}}
                        @if (session('complaint_success'))
                            <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950 space-y-3.5">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-2xs">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <div class="space-y-1">
                                        <h3 class="font-bold text-sm">Pengaduan Berhasil Terkirim!</h3>
                                        <p class="text-xs text-emerald-900 leading-relaxed">
                                            Terima kasih atas aspirasi dan masukan Anda. Laporan pengaduan telah dicatat oleh sistem dan segera dikoordinasikan dengan unit terkait oleh Tim Humas RSUD R.A.A. Tjokronegoro.
                                        </p>
                                    </div>
                                </div>

                                @if(session('ticket_number'))
                                    <div class="p-3.5 bg-white/95 rounded-xl border border-emerald-200/90 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs">
                                        <div class="space-y-0.5">
                                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-800 block">Nomor Tiket Aduan Anda:</span>
                                            <span class="font-mono text-base font-extrabold text-[#007b83] tracking-tight">{{ session('ticket_number') }}</span>
                                            <p class="text-[11px] text-slate-500">Simpan nomor tiket ini untuk memantau status penanganan secara berkala.</p>
                                        </div>
                                        <a href="{{ route('aduan.lacak', ['ticket' => session('ticket_number')]) }}"
                                           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-[#007b83] hover:bg-[#00656c] text-white text-xs font-bold transition shadow-xs shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                            <span>Lacak Status Tiket Ini</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endif

                        {{-- Error Validation Alert --}}
                        @if ($errors->any())
                            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1.5">
                                <p class="font-bold flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    <span>Mohon lengkapi formulir dengan benar:</span>
                                </p>
                                <ul class="list-disc list-inside space-y-0.5 text-rose-700 pl-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Form Pengaduan Interaktif dengan Alpine.js --}}
                        <form
                            method="POST"
                            action="{{ route('aduan.pengaduan.online.pasien') }}"
                            enctype="multipart/form-data"
                            class="space-y-4"
                            x-data="{
                                category: '{{ old('category', 'Keluhan Pelayanan') }}',
                                isAnonymous: false,
                                rawName: '{{ old('name', '') }}',
                                message: '{{ old('message', '') }}',
                                get nameValue() {
                                    return this.isAnonymous ? 'Masyarakat (Anonim)' : this.rawName;
                                }
                            }"
                        >
                            @csrf

                            {{-- Kategori Masukan (Visual Category Cards) --}}
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-slate-800">
                                    Jenis Masukan / Kategori <span class="text-rose-500">*</span>
                                </label>
                                <input type="hidden" name="category" :value="category">

                                <div class="grid grid-cols-3 gap-2">
                                    {{-- Opsi 1: Keluhan --}}
                                    <button
                                        type="button"
                                        @click="category = 'Keluhan Pelayanan'"
                                        class="flex flex-col items-center justify-center p-2.5 rounded-xl border text-center transition-all cursor-pointer select-none"
                                        :class="category === 'Keluhan Pelayanan'
                                            ? 'bg-amber-50 border-amber-300 text-amber-900 shadow-2xs font-bold'
                                            : 'bg-slate-50 hover:bg-slate-100 border-slate-200 text-slate-600 font-medium'"
                                    >
                                        <span class="text-base sm:text-lg mb-0.5">⚠️</span>
                                        <span class="text-[11px] sm:text-xs">Keluhan</span>
                                    </button>

                                    {{-- Opsi 2: Kritik & Saran --}}
                                    <button
                                        type="button"
                                        @click="category = 'Kritik dan Saran'"
                                        class="flex flex-col items-center justify-center p-2.5 rounded-xl border text-center transition-all cursor-pointer select-none"
                                        :class="category === 'Kritik dan Saran'
                                            ? 'bg-teal-50 border-teal-300 text-[#007b83] shadow-2xs font-bold'
                                            : 'bg-slate-50 hover:bg-slate-100 border-slate-200 text-slate-600 font-medium'"
                                    >
                                        <span class="text-base sm:text-lg mb-0.5">💡</span>
                                        <span class="text-[11px] sm:text-xs">Kritik &amp; Saran</span>
                                    </button>

                                    {{-- Opsi 3: Apresiasi --}}
                                    <button
                                        type="button"
                                        @click="category = 'Apresiasi Pelayanan'"
                                        class="flex flex-col items-center justify-center p-2.5 rounded-xl border text-center transition-all cursor-pointer select-none"
                                        :class="category === 'Apresiasi Pelayanan'
                                            ? 'bg-emerald-50 border-emerald-300 text-emerald-900 shadow-2xs font-bold'
                                            : 'bg-slate-50 hover:bg-slate-100 border-slate-200 text-slate-600 font-medium'"
                                    >
                                        <span class="text-base sm:text-lg mb-0.5">👏</span>
                                        <span class="text-[11px] sm:text-xs">Apresiasi</span>
                                    </button>
                                </div>
                            </div>

                            {{-- Nama Lengkap & Opsi Anonim --}}
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <label for="name" class="block text-xs font-bold text-slate-800">
                                        Nama Lengkap <span class="text-rose-500">*</span>
                                    </label>
                                    <label class="inline-flex items-center gap-1.5 text-[11px] text-slate-500 cursor-pointer select-none">
                                        <input
                                            type="checkbox"
                                            x-model="isAnonymous"
                                            class="rounded border-slate-300 text-[#007b83] focus:ring-[#007b83]"
                                        >
                                        <span>Kirim sebagai Anonim</span>
                                    </label>
                                </div>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    :value="nameValue"
                                    @input="if(!isAnonymous) rawName = $event.target.value"
                                    :readonly="isAnonymous"
                                    :class="isAnonymous ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : 'bg-white text-slate-900'"
                                    placeholder="Masukkan nama lengkap Anda"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition"
                                    required
                                >
                            </div>

                            {{-- Kontak: Telepon / WhatsApp & Email dalam 2 Kolom --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div class="space-y-1.5">
                                    <label for="phone" class="block text-xs font-bold text-slate-800">
                                        Nomor WhatsApp / HP <span class="text-rose-500">*</span>
                                    </label>
                                    <input
                                        type="tel"
                                        id="phone"
                                        name="phone"
                                        value="{{ old('phone') }}"
                                        placeholder="Contoh: 081234567890"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition"
                                        required
                                    >
                                    <p class="text-[10.5px] text-slate-400">Untuk konfirmasi &amp; balasan tindak lanjut.</p>
                                </div>

                                <div class="space-y-1.5">
                                    <label for="email" class="block text-xs font-bold text-slate-800">
                                        Alamat Email <span class="text-slate-400 font-normal">(opsional)</span>
                                    </label>
                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        placeholder="nama@email.com"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition"
                                    >
                                    <p class="text-[10.5px] text-slate-400">Opsional untuk salinan digital.</p>
                                </div>
                            </div>

                            {{-- Subjek / Perihal Aduan --}}
                            <div class="space-y-1.5">
                                <label for="subject" class="block text-xs font-bold text-slate-800">
                                    Subjek / Perihal Aduan <span class="text-slate-400 font-normal">(opsional)</span>
                                </label>
                                <input
                                    type="text"
                                    id="subject"
                                    name="subject"
                                    value="{{ old('subject') }}"
                                    placeholder="Contoh: Keterlambatan Layanan Obat, Fasilitas Ruang Tunggu"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition"
                                >
                            </div>

                            {{-- Isi Pesan / Aduan --}}
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <label for="message" class="block text-xs font-bold text-slate-800">
                                        Isi Laporan / Pengaduan <span class="text-rose-500">*</span>
                                    </label>
                                    <span class="text-[10.5px] text-slate-400" x-text="message.length + ' karakter'"></span>
                                </div>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="4"
                                    x-model="message"
                                    placeholder="Tuliskan keluhan Anda secara mendetail di sini (kronologi, waktu kejadian, unit layanan terkait)..."
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition"
                                    required
                                >{{ old('message') }}</textarea>
                                <p class="text-[10.5px] text-slate-400">
                                    Hindari mencantumkan kata sandi, PIN, atau data rahasia pribadi yang tidak diperlukan.
                                </p>
                            </div>

                            {{-- 3. Berkas Pendukung (Opsional) --}}
                            <div class="space-y-1.5 pt-1">
                                <label for="attachment" class="block text-xs font-bold text-slate-800">
                                    3. Berkas Pendukung (Opsional)
                                </label>
                                <p class="text-[11px] text-slate-500">
                                    Upload Bukti Foto / Dokumen pendukung
                                </p>
                                <input
                                    type="file"
                                    id="attachment"
                                    name="attachment"
                                    accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                                    class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-slate-50 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 transition cursor-pointer"
                                >
                                <p class="text-[10.5px] text-slate-400">
                                    Format: JPG, PNG, PDF, DOCX (Maksimal 5MB)
                                </p>
                            </div>

                            {{-- Persetujuan Kebenaran Data --}}
                            <div class="pt-1">
                                <label class="flex items-start gap-2.5 cursor-pointer select-none">
                                    <input
                                        type="checkbox"
                                        name="consent"
                                        value="1"
                                        required
                                        @checked(old('consent', true))
                                        class="mt-0.5 rounded border-slate-300 text-[#007b83] focus:ring-[#007b83]"
                                    >
                                    <span class="text-[11.5px] text-slate-600 leading-snug">
                                        Saya memastikan informasi yang disampaikan benar dan bersedia dihubungi oleh petugas untuk verifikasi jika diperlukan.
                                    </span>
                                </label>
                            </div>

                            {{-- Tombol Kirim --}}
                            <button
                                type="submit"
                                class="w-full py-3 px-5 rounded-xl bg-[#007b83] hover:bg-[#005f65] text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer select-none group"
                            >
                                <span>Kirim Aduan Layanan</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>

                            {{-- Catatan Keamanan Data --}}
                            <div class="flex items-center justify-center gap-1.5 text-[11px] text-slate-400 pt-1">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <span>Kerahasiaan data dan identitas Anda dilindungi secara resmi oleh Humas RSUD.</span>
                            </div>

                        </form>

                    </div>
                </div>

            </div>

        </div>
    </section>

</x-layouts.app>
