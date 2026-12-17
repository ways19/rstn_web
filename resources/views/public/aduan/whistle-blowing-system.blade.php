<x-layouts.app title="Lapor WBS (Whistleblowing System) — RSUD R.A.A. Tjokronegoro" meta-description="Kanal Resmi Pengaduan Pelanggaran Hukum, Pungli, Korupsi & Penyalahgunaan Wewenang RSUD R.A.A. Tjokronegoro Purworejo. Kerahasiaan data dan identitas pelapor dijamin aman.">

    {{-- Banner Header --}}
    <x-page-header
        title="Lapor WBS (Whistleblowing System)"
        description="Kanal Resmi Pengaduan Dugaan Pelanggaran Hukum, Pungli, Korupsi & Penyalahgunaan Wewenang RSUD R.A.A. Tjokronegoro Purworejo"
    />

    {{-- Breadcrumb Dinamis --}}
    <div class="bg-slate-50 border-b border-slate-200/60">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-2.5 sm:py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ route('aduan.pengaduan.online.pasien') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Aduan</a>
                <span class="text-slate-300">&rsaquo;</span>
                <span class="font-semibold text-[#007b83]">Whistleblowing System (WBS)</span>
            </nav>
        </div>
    </div>

    {{-- Main Content Section --}}
    <section class="pt-4 sm:pt-6 pb-12 sm:pb-16 bg-slate-50/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Alert Notifikasi Sukses dengan Nomor Tiket --}}
            @if(session('wbs_success'))
                <div class="p-5 sm:p-6 rounded-3xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 shadow-sm space-y-3" x-data="{ copied: false }">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-base font-extrabold text-emerald-950">Laporan WBS Berhasil Dikirimkan!</h3>
                            <p class="text-xs sm:text-sm text-emerald-800 mt-1 leading-relaxed">
                                Terima kasih atas partisipasi dan kepedulian Anda dalam menjaga integritas RSUD R.A.A. Tjokronegoro. Laporan Anda telah tercatat dengan aman dan akan ditelaah secara profesional oleh Satuan Pengawas Internal (SPI).
                            </p>
                            <div class="mt-3.5 flex flex-wrap items-center gap-3">
                                <span class="text-xs font-semibold text-emerald-800">Nomor Registrasi Laporan Anda:</span>
                                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-white border border-emerald-300 shadow-2xs font-mono font-bold text-sm text-[#007b83]">
                                    <span>{{ session('ticket_number') }}</span>
                                    <button type="button" 
                                            @click="navigator.clipboard.writeText('{{ session('ticket_number') }}'); copied = true; setTimeout(() => copied = false, 2500)"
                                            class="text-xs text-slate-500 hover:text-[#007b83] font-sans font-semibold cursor-pointer">
                                        <span x-show="!copied">Salin</span>
                                        <span x-show="copied" class="text-emerald-600 font-bold">Tersalin ✓</span>
                                    </button>
                                </div>
                                <a href="{{ route('aduan.lacak') }}"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#007b83] hover:bg-[#00656c] text-white text-xs font-bold transition shadow-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    <span>Lacak Status Tiket Ini</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- 2 Kolom Utama: Kiri (Informasi, Regulasi & Alur SPI), Kanan (Formulir Laporan Modern) --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                {{-- KOLOM KIRI: Informasi Edukatif, Regulasi, 4W+1H & Alur Penanganan SPI --}}
                <div class="lg:col-span-5 space-y-6">

                    {{-- Card Edukasi: Mengenal Whistleblowing System --}}
                    <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-xs space-y-5">
                        
                        {{-- Header Card --}}
                        <div class="flex items-start gap-3.5">
                            <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center shrink-0 shadow-2xs">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h1 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug">
                                    Mengenal Whistleblowing System (WBS)
                                </h1>
                                <p class="text-xs font-semibold text-[#007b83] mt-0.5">
                                    RSUD R.A.A. Tjokronegoro Purworejo
                                </p>
                            </div>
                        </div>

                        {{-- Definisi WBS --}}
                        <div class="text-xs sm:text-sm text-slate-600 leading-relaxed space-y-3">
                            <p>
                                <strong>Whistleblowing System (WBS)</strong> RSUD R.A.A. Tjokronegoro adalah sarana pelaporan resmi untuk menyampaikan dugaan pelanggaran hukum, tindak pidana korupsi, pungutan liar, penyalahgunaan wewenang, maupun pelanggaran kode etik di lingkungan rumah sakit.
                            </p>
                        </div>

                        {{-- Prinsip Pelaporan WBS --}}
                        <div class="pt-3 border-t border-slate-100 space-y-3.5">
                            <h2 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                                <span class="w-1.5 h-3.5 rounded-full bg-rose-500"></span>
                                <span>Prinsip Pelaporan WBS:</span>
                            </h2>

                            <div class="space-y-3 text-xs text-slate-600">
                                <div class="flex items-start gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-100">
                                    <span class="text-base shrink-0">🛡️</span>
                                    <div class="leading-relaxed">
                                        <strong class="text-slate-800">Kerahasiaan Terjamin:</strong> Identitas pelapor dan isi laporan dijaga kerahasiaannya secara ketat sesuai ketentuan perlindungan pelapor.
                                    </div>
                                </div>

                                <div class="flex items-start gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-100">
                                    <span class="text-base shrink-0">📋</span>
                                    <div class="leading-relaxed">
                                        <strong class="text-slate-800">Kriteria 4W + 1H:</strong> Laporan diharapkan memuat uraian jelas mencakup <em>What</em> (Apa), <em>Who</em> (Siapa), <em>Where</em> (Di mana), <em>When</em> (Kapan), dan <em>How</em> (Bagaimana).
                                    </div>
                                </div>

                                <div class="flex items-start gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-100">
                                    <span class="text-base shrink-0">📎</span>
                                    <div class="leading-relaxed">
                                        <strong class="text-slate-800">Bukti Pendukung:</strong> Melampirkan bukti relevan (dokumen, foto, atau rekaman) untuk mempermudah dan mempercepat proses verifikasi.
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Alur Penanganan oleh SPI --}}
                        <div class="pt-3 border-t border-slate-100 space-y-3.5">
                            <h2 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                                <span class="w-1.5 h-3.5 rounded-full bg-[#007b83]"></span>
                                <span>Alur Penanganan Laporan oleh SPI:</span>
                            </h2>

                            <div class="space-y-2.5 text-xs">
                                <div class="flex items-start gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                    <span class="w-5 h-5 rounded-md bg-teal-100 text-[#007b83] font-bold text-[11px] flex items-center justify-center shrink-0">1</span>
                                    <div class="text-[11.5px] leading-relaxed">
                                        <strong class="text-slate-800">Penerimaan &amp; Registrasi:</strong> Aduan diverifikasi dan pelapor memperoleh Nomor Registrasi resmi.
                                    </div>
                                </div>

                                <div class="flex items-start gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                    <span class="w-5 h-5 rounded-md bg-teal-100 text-[#007b83] font-bold text-[11px] flex items-center justify-center shrink-0">2</span>
                                    <div class="text-[11.5px] leading-relaxed">
                                        <strong class="text-slate-800">Telaah Awal SPI:</strong> Satuan Pengawas Internal meneliti kelayakan bukti dan relevansi substansi.
                                    </div>
                                </div>

                                <div class="flex items-start gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                    <span class="w-5 h-5 rounded-md bg-teal-100 text-[#007b83] font-bold text-[11px] flex items-center justify-center shrink-0">3</span>
                                    <div class="text-[11.5px] leading-relaxed">
                                        <strong class="text-slate-800">Investigasi &amp; Klarifikasi:</strong> Pemeriksaan mendalam secara independen, objektif, dan rahasia.
                                    </div>
                                </div>

                                <div class="flex items-start gap-2.5 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                    <span class="w-5 h-5 rounded-md bg-teal-100 text-[#007b83] font-bold text-[11px] flex items-center justify-center shrink-0">4</span>
                                    <div class="text-[11.5px] leading-relaxed">
                                        <strong class="text-slate-800">Rekomendasi &amp; Tindakan:</strong> Penyampaian hasil audit dan rekomendasi sanksi kepada Direktur.
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Catatan Penanganan SPI --}}
                        <div class="p-3.5 rounded-2xl bg-teal-50/80 border border-teal-200/80 text-xs text-teal-900 leading-relaxed flex items-start gap-2.5">
                            <span class="text-base shrink-0">⚖️</span>
                            <p>
                                Setiap aduan yang masuk akan ditangani secara <strong>profesional, independen, dan objektif</strong> oleh Satuan Pengawas Internal (SPI) RSUD R.A.A. Tjokronegoro.
                            </p>
                        </div>
                    </div>

                    {{-- Card Jaminan Perlindungan Pelapor --}}
                    <div class="bg-gradient-to-br from-rose-950 via-slate-900 to-teal-950 rounded-3xl p-6 text-white shadow-sm space-y-3.5">
                        <div class="flex items-center gap-2 text-rose-400 font-bold text-xs uppercase tracking-wider">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>Komitmen Kerahasiaan &amp; Perlindungan</span>
                        </div>
                        <h3 class="text-sm font-bold text-white">Jangan Ragu Melaporkan Pelanggaran</h3>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            Sistem WBS kami dilengkapi enkripsi dan opsi pelaporan tanpa nama (Anonim). Pelapor beritikad baik dilindungi dari segala bentuk ancaman, diskriminasi, maupun tekanan pihak mana pun.
                        </p>
                        <div class="pt-2 flex items-center gap-2 text-[11px] text-teal-300 font-semibold">
                            <span>🔒 Identitas Aman &amp; Dijamin UU No. 31/2014</span>
                        </div>
                    </div>

                    {{-- Widget Lacak Aduan Cepat --}}
                    <div class="p-5 rounded-3xl bg-white border border-slate-200/90 shadow-xs space-y-3">
                        <div class="flex items-center gap-2 text-xs font-bold text-slate-900 uppercase tracking-wider">
                            <span>🔍</span>
                            <span>Sudah Punya Nomor Tiket WBS?</span>
                        </div>
                        <p class="text-xs text-slate-500">
                            Pantau perkembangan investigasi laporan WBS Anda secara transparan kapan saja.
                        </p>
                        <form action="{{ route('aduan.lacak.search') }}" method="POST" class="flex flex-col gap-2">
                            @csrf
                            <input type="text" 
                                   name="ticket" 
                                   placeholder="Contoh: WBS-20261210-..."
                                   required
                                   class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83]">
                            <input type="text" name="contact" placeholder="Nomor WhatsApp / email pelapor" required
                                   class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83]">
                            <button type="submit" class="w-full px-4 py-2 rounded-xl bg-[#007b83] hover:bg-[#00656c] text-white text-xs font-bold transition shadow-xs">
                                Lacak
                            </button>
                        </form>
                    </div>

                </div>

                {{-- KOLOM KANAN: FORMULIR PELAPORAN WBS (PERSIS FORMAT REFERENSI USER) --}}
                <div class="lg:col-span-7" id="form-wbs">
                    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-md relative overflow-hidden" 
                         x-data="{
                             isAnonymous: {{ old('is_anonymous') ? 'true' : 'false' }},
                             fileName: '',
                             fileSize: '',
                             updateFile(event) {
                                 const f = event.target.files[0];
                                 if (f) {
                                     this.fileName = f.name;
                                     this.fileSize = (f.size / (1024 * 1024)).toFixed(2) + ' MB';
                                 } else {
                                     this.fileName = '';
                                     this.fileSize = '';
                                 }
                             }
                         }">
                        
                        {{-- Top Accent Gradient Bar --}}
                        <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-rose-500 via-amber-500 to-[#007b83]"></div>

                        {{-- Header Form --}}
                        <div class="p-6 sm:p-7 border-b border-slate-100 bg-white">
                            <div class="flex items-center justify-between">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2 text-rose-600 text-xs font-extrabold uppercase tracking-wider">
                                        <span>🛡️</span>
                                        <span>Form Pelaporan WBS</span>
                                    </div>
                                    <h2 class="text-base sm:text-xl font-black text-slate-900">
                                        RSUD R.A.A. Tjokronegoro Purworejo
                                    </h2>
                                </div>
                                <span class="px-3 py-1 rounded-full text-[10.5px] font-extrabold bg-rose-50 text-rose-700 border border-rose-200 shrink-0">
                                    KANAL RESMI
                                </span>
                            </div>
                        </div>

                        {{-- Banner Peringatan Penting (Sesuai Catatan User) --}}
                        <div class="p-4 sm:p-5 bg-amber-50/90 border-b border-amber-200/80 flex items-start gap-3">
                            <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-xs text-amber-950 leading-relaxed font-medium">
                                <strong>Penting:</strong> Harap memberikan kronologi sejelas mungkin <strong>(4W + 1H)</strong>. Kerahasiaan data dan identitas Anda dijamin oleh sistem RSUD R.A.A. Tjokronegoro.
                            </p>
                        </div>

                        {{-- 3 Jaminan Resmi (Trust Badges) --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 py-2.5 px-6 sm:px-7 bg-slate-50/80 border-b border-slate-200/70 text-slate-700 text-[11px] font-medium">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>100% Rahasia (Opsi Anonim)</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Ditinjau Pengawas SPI</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Perlindungan Pelapor</span>
                            </div>
                        </div>

                        {{-- Alert Error Validasi --}}
                        @if ($errors->any())
                            <div class="m-5 sm:m-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-800 space-y-1">
                                <div class="font-bold flex items-center gap-1.5 text-rose-900">
                                    <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Mohon periksa kesalahan input berikut:</span>
                                </div>
                                <ul class="list-disc list-inside space-y-0.5 text-rose-700 pl-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Form Body --}}
                        <form action="{{ route('aduan.whistle.blowing.system.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-7">
                            @csrf

                            {{-- ========================================================================= --}}
                            {{-- 1. IDENTITAS PELAPOR                                                      --}}
                            {{-- ========================================================================= --}}
                            <div class="space-y-4">
                                <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                                    <span class="w-6 h-6 rounded-lg bg-[#007b83] text-white text-xs font-black flex items-center justify-center">1</span>
                                    <h3 class="text-xs sm:text-sm font-extrabold text-slate-900 uppercase tracking-wider">Identitas Pelapor</h3>
                                </div>

                                {{-- Pilihan Anonim --}}
                                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 transition" :class="isAnonymous ? 'border-teal-400 bg-teal-50/40' : ''">
                                    <label class="flex items-center gap-3 cursor-pointer select-none">
                                        <input type="checkbox" 
                                               name="is_anonymous" 
                                               value="1" 
                                               x-model="isAnonymous"
                                               class="w-4 h-4 text-[#007b83] rounded-md border-slate-300 focus:ring-[#007b83] transition">
                                        <div class="text-xs">
                                            <span class="font-bold text-slate-900">Kirim sebagai Anonim (Rahasiakan Nama Saya)</span>
                                            <p class="text-slate-500 text-[11px] mt-0.5">Nama Anda tidak akan ditampilkan kepada pihak manapun demi perlindungan kerahasiaan.</p>
                                        </div>
                                    </label>
                                </div>

                                {{-- Input Nama Lengkap (Otomatis dinonaktifkan jika Anonim) --}}
                                <div x-show="!isAnonymous" x-transition>
                                    <label for="reporter_name" class="block text-xs font-bold text-slate-700 mb-1.5">
                                        Nama Lengkap <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" 
                                           id="reporter_name" 
                                           name="reporter_name" 
                                           value="{{ old('reporter_name') }}"
                                           placeholder="Nama lengkap Anda"
                                           :disabled="isAnonymous"
                                           class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-white border border-slate-200 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] transition">
                                </div>

                                {{-- Notifikasi jika memilih Anonim --}}
                                <div x-show="isAnonymous" x-transition class="p-3 rounded-xl bg-teal-50 border border-teal-200 text-[11.5px] text-teal-800 flex items-center gap-2">
                                    <span>🔒</span>
                                    <span>Nama Anda akan otomatis dicatat sebagai <strong>Anonim (Dirahasiakan)</strong> pada sistem.</span>
                                </div>

                                {{-- No. WhatsApp / Email --}}
                                <div>
                                    <label for="reporter_contact" class="block text-xs font-bold text-slate-700 mb-1">
                                        No. WhatsApp / Email <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" 
                                           id="reporter_contact" 
                                           name="reporter_contact" 
                                           value="{{ old('reporter_contact') }}"
                                           placeholder="Untuk konfirmasi tindak lanjut"
                                           required
                                           class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-white border border-slate-200 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] transition">
                                    <p class="text-[11px] text-slate-500 mt-1">Untuk konfirmasi tindak lanjut secara rahasia oleh petugas verifikasi SPI.</p>
                                </div>
                            </div>

                            {{-- ========================================================================= --}}
                            {{-- 2. RINCIAN PELANGGARAN                                                    --}}
                            {{-- ========================================================================= --}}
                            <div class="space-y-4 pt-2">
                                <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                                    <span class="w-6 h-6 rounded-lg bg-[#007b83] text-white text-xs font-black flex items-center justify-center">2</span>
                                    <h3 class="text-xs sm:text-sm font-extrabold text-slate-900 uppercase tracking-wider">Rincian Pelanggaran</h3>
                                </div>

                                {{-- Kategori Pelanggaran --}}
                                <div>
                                    <label for="category" class="block text-xs font-bold text-slate-700 mb-1.5">
                                        Kategori Pelanggaran <span class="text-rose-500">*</span>
                                    </label>
                                    <select id="category" 
                                            name="category" 
                                            required
                                            class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-white border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#007b83] transition cursor-pointer">
                                        <option value="">-- Pilih Kategori --</option>
                                        <option value="Pungutan Liar (Pungli)" {{ old('category') == 'Pungutan Liar (Pungli)' ? 'selected' : '' }}>Pungutan Liar (Pungli)</option>
                                        <option value="Tindak Pidana Korupsi / Gratifikasi" {{ old('category') == 'Tindak Pidana Korupsi / Gratifikasi' ? 'selected' : '' }}>Tindak Pidana Korupsi / Gratifikasi</option>
                                        <option value="Penyalahgunaan Wewenang / Jabatan" {{ old('category') == 'Penyalahgunaan Wewenang / Jabatan' ? 'selected' : '' }}>Penyalahgunaan Wewenang / Jabatan</option>
                                        <option value="Kecurangan Pengadaan Barang & Jasa" {{ old('category') == 'Kecurangan Pengadaan Barang & Jasa' ? 'selected' : '' }}>Kecurangan Pengadaan Barang &amp; Jasa</option>
                                        <option value="Pelanggaran Kode Etik & Disiplin Pegawai" {{ old('category') == 'Pelanggaran Kode Etik & Disiplin Pegawai' ? 'selected' : '' }}>Pelanggaran Kode Etik &amp; Disiplin Pegawai</option>
                                        <option value="Pelayanan Medis Tidak Sesuai Prosedur" {{ old('category') == 'Pelayanan Medis Tidak Sesuai Prosedur' ? 'selected' : '' }}>Pelayanan Medis Tidak Sesuai Prosedur</option>
                                        <option value="Perbuatan Melanggar Hukum Lainnya" {{ old('category') == 'Perbuatan Melanggar Hukum Lainnya' ? 'selected' : '' }}>Perbuatan Melanggar Hukum Lainnya</option>
                                    </select>
                                </div>

                                {{-- Grid: Tanggal Kejadian & Terlapor --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    {{-- Perkiraan Tanggal Kejadian --}}
                                    <div>
                                        <label for="incident_date" class="block text-xs font-bold text-slate-700 mb-1.5">
                                            Perkiraan Tanggal Kejadian <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="date" 
                                               id="incident_date" 
                                               name="incident_date" 
                                               value="{{ old('incident_date') }}"
                                               max="{{ date('Y-m-d') }}"
                                               required
                                               class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-white border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#007b83] transition">
                                    </div>

                                    {{-- Nama / Jabatan Terlapor --}}
                                    <div>
                                        <label for="reported_party" class="block text-xs font-bold text-slate-700 mb-1.5">
                                            Nama / Jabatan Terlapor <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="text" 
                                               id="reported_party" 
                                               name="reported_party" 
                                               value="{{ old('reported_party') }}"
                                               placeholder="Nama atau jabatan oknum"
                                               required
                                               class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-white border border-slate-200 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] transition">
                                    </div>
                                </div>

                                {{-- Lokasi Kejadian --}}
                                <div>
                                    <label for="incident_location" class="block text-xs font-bold text-slate-700 mb-1.5">
                                        Lokasi Kejadian <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" 
                                           id="incident_location" 
                                           name="incident_location" 
                                           value="{{ old('incident_location') }}"
                                           placeholder="Gedung / Ruangan / Unit Kerja"
                                           required
                                           class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-white border border-slate-200 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] transition">
                                </div>

                                {{-- Uraian Kronologi Kejadian (4W + 1H) --}}
                                <div>
                                    <label for="chronology" class="block text-xs font-bold text-slate-700 mb-1.5">
                                        Uraian Kronologi Kejadian <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea id="chronology" 
                                              name="chronology" 
                                              rows="5" 
                                              required
                                              placeholder="Jelaskan kronologi kejadian secara mendetail (Siapa yang terlibat, bagaimana modus kejadiannya, dsb)..."
                                              class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-white border border-slate-200 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] transition leading-relaxed">{{ old('chronology') }}</textarea>
                                    <p class="text-[11px] text-slate-400 mt-1">Uraikan secara jelas dan runtut berdasarkan fakta yang Anda ketahui atau saksikan.</p>
                                </div>
                            </div>

                            {{-- ========================================================================= --}}
                            {{-- 3. BUKTI PENDUKUNG                                                        --}}
                            {{-- ========================================================================= --}}
                            <div class="space-y-4 pt-2">
                                <div class="flex items-center gap-2 pb-2 border-b border-slate-100">
                                    <span class="w-6 h-6 rounded-lg bg-[#007b83] text-white text-xs font-black flex items-center justify-center">3</span>
                                    <h3 class="text-xs sm:text-sm font-extrabold text-slate-900 uppercase tracking-wider">Bukti Pendukung</h3>
                                </div>

                                {{-- File Bukti --}}
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                        Upload File Bukti (Foto / Dokumen)
                                    </label>
                                    <div class="p-4 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/70 hover:bg-slate-50 hover:border-[#007b83]/60 transition text-center relative">
                                        <input type="file" 
                                               id="attachment" 
                                               name="attachment" 
                                               @change="updateFile($event)"
                                               accept=".jpg,.jpeg,.png,.pdf,.docx,.doc"
                                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                        <div class="space-y-1.5 pointer-events-none">
                                            <svg class="w-8 h-8 mx-auto text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                            </svg>
                                            <div class="text-xs font-bold text-slate-700">
                                                <span class="text-[#007b83]">Pilih file</span> atau seret ke area ini
                                            </div>
                                            <p class="text-[11px] text-slate-400">
                                                Format yang diterima: JPG, PNG, PDF, DOCX (Maksimal 5MB)
                                            </p>
                                        </div>
                                    </div>

                                    {{-- File Preview Indicator --}}
                                    <template x-if="fileName">
                                        <div class="mt-2.5 p-3 rounded-xl bg-teal-50 border border-teal-200 flex items-center justify-between text-xs text-teal-900">
                                            <div class="flex items-center gap-2 truncate">
                                                <span>📎</span>
                                                <span class="font-bold truncate" x-text="fileName"></span>
                                                <span class="text-teal-600 text-[11px]" x-text="'(' + fileSize + ')'"></span>
                                            </div>
                                            <span class="text-[11px] font-bold text-teal-700 shrink-0">Siap diunggah</span>
                                        </div>
                                    </template>
                                </div>

                                {{-- Checkbox Persetujuan --}}
                                <div class="pt-2">
                                    <label class="flex items-start gap-2.5 cursor-pointer select-none">
                                        <input type="checkbox" 
                                               name="consent" 
                                               value="1" 
                                               required
                                               class="w-4 h-4 mt-0.5 text-[#007b83] rounded-md border-slate-300 focus:ring-[#007b83] transition">
                                        <span class="text-[11.5px] text-slate-600 leading-relaxed">
                                            Saya menyatakan dengan sadar bahwa keterangan yang saya berikan adalah benar sesuai fakta yang saya ketahui dan bukan merupakan fitnah.
                                        </span>
                                    </label>
                                </div>
                            </div>

                            {{-- Tombol Batal & Kirim Laporan --}}
                            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                                <button type="reset" 
                                        @click="fileName = ''; isAnonymous = false"
                                        class="px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-600 text-xs font-bold transition cursor-pointer">
                                    Batal
                                </button>
                                <button type="submit" 
                                        class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold transition shadow-xs flex items-center gap-2 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                    <span>Kirim Laporan</span>
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>

        </div>
    </section>

</x-layouts.app>
