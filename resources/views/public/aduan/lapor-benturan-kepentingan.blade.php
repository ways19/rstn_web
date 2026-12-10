<x-layouts.app title="Lapor Benturan Kepentingan — RSUD R.A.A. Tjokronegoro" meta-description="Kanal Resmi Deklarasi Pegawai & Pelaporan Konflik Kepentingan (Conflict of Interest) RSUD R.A.A. Tjokronegoro Purworejo. Bersama wujudkan tata kelola bersih, transparan, dan bebas dari korupsi, kolusi, dan nepotisme.">

    {{-- Banner Header --}}
    <x-page-header
        title="Lapor Konflik & Benturan Kepentingan"
        description="Kanal Resmi Deklarasi Pegawai & Pelaporan Benturan Kepentingan (Conflict of Interest) RSUD R.A.A. Tjokronegoro Purworejo"
    />

    {{-- Breadcrumb Dinamis --}}
    <div class="bg-slate-50 border-b border-slate-200/60">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-2.5 sm:py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ route('aduan.pengaduan.online.pasien') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Aduan</a>
                <span class="text-slate-300">&rsaquo;</span>
                <span class="font-semibold text-[#007b83]">Lapor Benturan Kepentingan</span>
            </nav>
        </div>
    </div>

    {{-- Main Content Section --}}
    <section class="pt-4 sm:pt-6 pb-12 sm:pb-16 bg-slate-50/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            {{-- 2-Kolom Utama: Kiri (Informasi, Regulasi & Alur SPI), Kanan (Formulir Deklarasi & Lapor) --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                {{-- KOLOM KIRI: Informasi Edukatif, Regulasi, Contoh & Alur Penanganan SPI --}}
                <div class="lg:col-span-6 space-y-6">

                    {{-- Card Utama Pengantar & Edukasi --}}
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xs space-y-6">
                        
                        {{-- Header Info --}}
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 border border-amber-200 flex items-center justify-center shrink-0 shadow-2xs mt-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h1 class="text-base sm:text-lg lg:text-xl font-extrabold text-slate-900 leading-snug">
                                    Penanganan Benturan Kepentingan
                                </h1>
                                <p class="text-xs sm:text-sm font-semibold text-[#007b83] mt-0.5">
                                    RSUD R.A.A. Tjokronegoro Purworejo
                                </p>
                            </div>
                        </div>

                        {{-- Paragraf Definisi & Urgensi --}}
                        <div class="text-xs sm:text-sm text-slate-600 leading-relaxed space-y-2.5">
                            <p>
                                <strong>Benturan Kepentingan (Conflict of Interest)</strong> adalah situasi di mana seorang pegawai atau pejabat RSUD R.A.A. Tjokronegoro memiliki kepentingan pribadi yang berpotensi memengaruhi netralitas, objektivitas, dan profesionalitasnya dalam menjalankan tugas, wewenang, maupun pengambilan keputusan pelayanan publik.
                            </p>
                            <p>
                                Berdasarkan <strong>Permenpan RB No. 37 Tahun 2012</strong> dan Pedoman Pengendalian Benturan Kepentingan Rumah Sakit, setiap situasi benturan kepentingan wajib <strong>dideklarasikan</strong> secara transparan dan ditangani secara profesional guna mencegah terjadinya tindak pidana korupsi, kolusi, dan nepotisme (KKN).
                            </p>
                        </div>

                        {{-- 2 Pilar Sasaran Kanal: Pegawai & Masyarakat --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <div class="p-3.5 rounded-2xl bg-amber-50/60 border border-amber-200/80 space-y-1.5">
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-lg bg-amber-500 text-white flex items-center justify-center text-xs font-bold shrink-0">👔</span>
                                    <h3 class="text-xs font-bold text-amber-950">Bagi Pegawai (Deklarasi)</h3>
                                </div>
                                <p class="text-[11.5px] text-amber-900 leading-relaxed">
                                    Wajib mendeklarasikan potensi benturan kepentingan dalam tugas pelayanan, pengadaan, dan hubungan afiliasi pribadi.
                                </p>
                            </div>

                            <div class="p-3.5 rounded-2xl bg-teal-50/60 border border-teal-200/80 space-y-1.5">
                                <div class="flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-lg bg-[#007b83] text-white flex items-center justify-center text-xs font-bold shrink-0">👥</span>
                                    <h3 class="text-xs font-bold text-teal-950">Bagi Publik (Pengaduan)</h3>
                                </div>
                                <p class="text-[11.5px] text-teal-900 leading-relaxed">
                                    Wadah masyarakat, pasien, mitra, dan vendor melaporkan indikasi keberpihakan pegawai secara aman &amp; rahasia.
                                </p>
                            </div>
                        </div>

                        {{-- Contoh Nyata Situasi Benturan Kepentingan --}}
                        <div class="pt-2 border-t border-slate-100 space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="w-1.5 h-4 rounded-full bg-amber-500"></span>
                                    <h2 class="text-xs sm:text-sm font-bold text-slate-900 uppercase tracking-wider">
                                        Contoh Situasi Benturan Kepentingan:
                                    </h2>
                                </div>
                                <span class="text-[11px] text-slate-400">Permenpan RB</span>
                            </div>

                            <div class="grid grid-cols-1 gap-2.5">
                                {{-- Item 1 --}}
                                <div class="flex items-start gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-100 hover:border-amber-200 transition">
                                    <span class="text-base shrink-0 mt-0.5">📦</span>
                                    <div class="text-xs text-slate-600 leading-relaxed">
                                        <strong class="text-slate-800">Pengadaan Barang &amp; Jasa:</strong> Ikut serta dalam pengambilan keputusan pengadaan/tender di mana vendor atau penyedianya merupakan keluarga, kerabat, atau memiliki afiliasi bisnis pribadi.
                                    </div>
                                </div>

                                {{-- Item 2 --}}
                                <div class="flex items-start gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-100 hover:border-amber-200 transition">
                                    <span class="text-base shrink-0 mt-0.5">🎁</span>
                                    <div class="text-xs text-slate-600 leading-relaxed">
                                        <strong class="text-slate-800">Gratifikasi &amp; Hadiah:</strong> Menerima imbalan, hadiah, komisi, fasilitas, atau sponsorship dari pasien, keluarga pasien, rekanan vendor, atau distributor farmasi yang berpotensi memengaruhi independensi pelayanan.
                                    </div>
                                </div>

                                {{-- Item 3 --}}
                                <div class="flex items-start gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-100 hover:border-amber-200 transition">
                                    <span class="text-base shrink-0 mt-0.5">💼</span>
                                    <div class="text-xs text-slate-600 leading-relaxed">
                                        <strong class="text-slate-800">Rangkap Tugas &amp; Pekerjaan Sampingan:</strong> Memiliki pekerjaan kedua atau praktik luar yang menyita jam dinas resmi, memanfaatkan pasien RSUD, atau bertentangan dengan kepentingan rumah sakit.
                                    </div>
                                </div>

                                {{-- Item 4 --}}
                                <div class="flex items-start gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-100 hover:border-amber-200 transition">
                                    <span class="text-base shrink-0 mt-0.5">🏢</span>
                                    <div class="text-xs text-slate-600 leading-relaxed">
                                        <strong class="text-slate-800">Pemanfaatan Aset &amp; Informasi Rahasia:</strong> Menggunakan sarana prasarana rumah sakit atau membocorkan dokumen rekam medis/informasi rahasia internal demi keuntungan komersial pribadi/golongan.
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Alur Penanganan oleh SPI (Satuan Pengawas Internal) --}}
                        <div class="pt-2 border-t border-slate-100 space-y-3.5">
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-4 rounded-full bg-[#007b83]"></span>
                                <h2 class="text-xs sm:text-sm font-bold text-slate-900 uppercase tracking-wider">
                                    Alur Penanganan Laporan oleh SPI:
                                </h2>
                            </div>

                            <div class="space-y-3">
                                {{-- Step 1 --}}
                                <div class="flex items-start gap-3 p-3 rounded-2xl bg-slate-50/80 border border-slate-100 hover:border-teal-200 transition">
                                    <span class="w-6 h-6 rounded-lg bg-teal-100 text-[#007b83] font-bold text-xs flex items-center justify-center shrink-0">1</span>
                                    <div class="text-xs leading-relaxed space-y-0.5">
                                        <p class="font-bold text-slate-800">Penerimaan &amp; Registrasi Nomor Tiket</p>
                                        <p class="text-slate-500">Laporan atau deklarasi yang masuk akan langsung diberikan Nomor Tiket Registrasi resmi dan diverifikasi keasliannya.</p>
                                    </div>
                                </div>

                                {{-- Step 2 --}}
                                <div class="flex items-start gap-3 p-3 rounded-2xl bg-slate-50/80 border border-slate-100 hover:border-teal-200 transition">
                                    <span class="w-6 h-6 rounded-lg bg-teal-100 text-[#007b83] font-bold text-xs flex items-center justify-center shrink-0">2</span>
                                    <div class="text-xs leading-relaxed space-y-0.5">
                                        <p class="font-bold text-slate-800">Telaah Bukti &amp; Analisis Awal SPI</p>
                                        <p class="text-slate-500">Satuan Pengawas Internal (SPI) melakukan identifikasi dampak, korelasi wewenang, dan kecukupan bukti dukung yang dilampirkan.</p>
                                    </div>
                                </div>

                                {{-- Step 3 --}}
                                <div class="flex items-start gap-3 p-3 rounded-2xl bg-slate-50/80 border border-slate-100 hover:border-teal-200 transition">
                                    <span class="w-6 h-6 rounded-lg bg-teal-100 text-[#007b83] font-bold text-xs flex items-center justify-center shrink-0">3</span>
                                    <div class="text-xs leading-relaxed space-y-0.5">
                                        <p class="font-bold text-slate-800">Klarifikasi &amp; Investigasi Objektif</p>
                                        <p class="text-slate-500">Pemeriksaan dilakukan dengan mengedepankan asas independensi, praduga tak bersalah, serta kerahasiaan identitas pelapor.</p>
                                    </div>
                                </div>

                                {{-- Step 4 --}}
                                <div class="flex items-start gap-3 p-3 rounded-2xl bg-slate-50/80 border border-slate-100 hover:border-teal-200 transition">
                                    <span class="w-6 h-6 rounded-lg bg-teal-100 text-[#007b83] font-bold text-xs flex items-center justify-center shrink-0">4</span>
                                    <div class="text-xs leading-relaxed space-y-0.5">
                                        <p class="font-bold text-slate-800">Rekomendasi &amp; Penetapan Solusi Direksi</p>
                                        <p class="text-slate-500">SPI menyusun rekomendasi mitigasi atau penetapan putusan kepada Direktur RSUD R.A.A. Tjokronegoro untuk ditindaklanjuti.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Komitmen Zona Integritas & WBK Callout --}}
                        <div class="bg-gradient-to-br from-amber-50 to-orange-50/50 rounded-2xl p-4 sm:p-5 border border-amber-200 space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="text-lg">🛡️</span>
                                <h3 class="text-xs sm:text-sm font-bold text-amber-950">
                                    Komitmen Zona Integritas (WBK &amp; WBBM)
                                </h3>
                            </div>
                            <p class="text-xs text-amber-900 leading-relaxed">
                                Pelaporan atau deklarasi benturan kepentingan merupakan wujud komitmen kita bersama dalam membangun Zona Integritas dan mempertahankan predikat <strong>Wilayah Bebas dari Korupsi (WBK)</strong> di RSUD R.A.A. Tjokronegoro.
                            </p>
                        </div>

                        {{-- Kontak Alternatif SPI & Pengawasan --}}
                        <div class="pt-2 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-lg bg-teal-100 text-[#007b83] flex items-center justify-center shrink-0 font-bold">📞</span>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800">Telepon Resmi RSUD</p>
                                    <a href="tel:{{ $siteContact['phone_href'] }}" class="text-[#007b83] font-semibold hover:underline">{{ $siteContact['phone'] }}</a>
                                </div>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 font-bold">✉</span>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800">Email SPI &amp; Humas</p>
                                    <a href="mailto:{{ $siteContact['email'] }}" class="text-slate-600 hover:text-[#007b83] truncate block">{{ $siteContact['email'] }}</a>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                {{-- KOLOM KANAN: Formulir Lapor & Deklarasi Interaktif Modern --}}
                <div class="lg:col-span-6" id="form-benturan-kepentingan">
                    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-md p-6 sm:p-8 space-y-6 relative overflow-hidden">
                        
                        {{-- Top Accent Gradient Bar --}}
                        <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-amber-500 via-[#007b83] to-emerald-500"></div>

                        {{-- Header Form --}}
                        <div class="space-y-1.5 pb-2 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <span class="text-2xl">📝</span>
                                <div>
                                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 leading-snug">
                                        Formulir Deklarasi Konflik Kepentingan
                                    </h2>
                                    <p class="text-xs font-semibold text-[#007b83] mt-0.5">
                                        RSUD R.A.A. Tjokronegoro Purworejo
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Box Petunjuk Resmi --}}
                        <div class="p-3.5 rounded-2xl bg-teal-50/70 border border-teal-200/80 text-teal-950 text-xs flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-[#007b83] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="leading-relaxed">
                                <strong>Petunjuk:</strong> Isi formulir ini jika Anda (Pegawai) merasa memiliki potensi konflik kepentingan dalam tugas Anda, atau jika Anda (Masyarakat) menemukan indikasinya pada lingkungan Rumah Sakit.
                            </p>
                        </div>

                        {{-- 3 Jaminan Resmi (Trust Badges) --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 py-2.5 px-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 text-slate-700 text-[11px] font-medium">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>100% Rahasia &amp; Aman</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Ditangani Satuan SPI</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Bebas dari Intimidasi</span>
                            </div>
                        </div>

                        {{-- Notifikasi Sukses --}}
                        @if (session('coi_success'))
                            <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950 space-y-3">
                                <div class="flex items-start gap-3">
                                    <div class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <div class="space-y-1.5">
                                        <h3 class="font-bold text-sm">Formulir Konflik Kepentingan Berhasil Dikirim!</h3>
                                        <p class="text-xs text-emerald-900 leading-relaxed">
                                            Terima kasih atas komitmen integritas Anda. Laporan/deklarasi Anda telah tercatat secara resmi di sistem Satuan Pengawas Internal (SPI) RSUD R.A.A. Tjokronegoro.
                                        </p>
                                        @if(session('ticket_number'))
                                            <div class="mt-2 p-3 rounded-xl bg-white border border-emerald-300 flex items-center justify-between gap-3">
                                                <div>
                                                    <span class="text-[10.5px] uppercase tracking-wider text-slate-500 font-bold block">Nomor Registrasi Laporan:</span>
                                                    <span class="text-sm sm:text-base font-extrabold text-[#007b83] font-mono tracking-wide">{{ session('ticket_number') }}</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-[11px] font-bold">
                                                        Status: Baru Masuk
                                                    </span>
                                                    <a href="{{ route('aduan.lacak', ['ticket' => session('ticket_number')]) }}"
                                                       class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-[#007b83] hover:bg-[#00656c] text-white text-xs font-bold transition shadow-xs">
                                                        <span>🔍 Lacak Tiket</span>
                                                    </a>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Error Validation Alert --}}
                        @if (isset($errors) && $errors->any())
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

                        {{-- Form Lapor Sesuai Format User --}}
                        <form
                            method="POST"
                            action="{{ route('aduan.lapor.benturan.kepentingan.store') }}"
                            enctype="multipart/form-data"
                            class="space-y-6"
                        >
                            @csrf

                            <!-- ============================================== -->
                            <!-- BAGIAN 1: IDENTITAS PELAPOR / DEKLARATOR        -->
                            <!-- ============================================== -->
                            <div class="space-y-4 pt-1">
                                <div class="flex items-center gap-2 border-b border-slate-100 pb-2">
                                    <span class="w-6 h-6 rounded-lg bg-[#007b83] text-white flex items-center justify-center text-xs font-bold shrink-0">1</span>
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900 uppercase tracking-wider">
                                        Identitas Pelapor / Deklarator
                                    </h3>
                                </div>

                                {{-- Nama Lengkap --}}
                                <div class="space-y-1.5">
                                    <label for="reporter_name" class="block text-xs font-bold text-slate-800">
                                        Nama Lengkap <span class="text-rose-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="reporter_name"
                                        name="reporter_name"
                                        value="{{ old('reporter_name') }}"
                                        placeholder="Nama lengkap"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition"
                                        required
                                    >
                                </div>

                                {{-- Status (Dropdown) --}}
                                <div class="space-y-1.5">
                                    <label for="reporter_type" class="block text-xs font-bold text-slate-800">
                                        Status <span class="text-rose-500">*</span>
                                    </label>
                                    <select
                                        id="reporter_type"
                                        name="reporter_type"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition"
                                        required
                                    >
                                        <option value="" disabled {{ old('reporter_type') ? '' : 'selected' }}>-- Pilih Status --</option>
                                        <option value="Pegawai RSUD (Deklarasi Pribadi)" {{ old('reporter_type') === 'Pegawai RSUD (Deklarasi Pribadi)' ? 'selected' : '' }}>Pegawai RSUD (Deklarasi Pribadi)</option>
                                        <option value="Masyarakat Umum" {{ old('reporter_type') === 'Masyarakat Umum' ? 'selected' : '' }}>Masyarakat Umum</option>
                                        <option value="Pasien / Keluarga Pasien" {{ old('reporter_type') === 'Pasien / Keluarga Pasien' ? 'selected' : '' }}>Pasien / Keluarga Pasien</option>
                                        <option value="Rekanan / Mitra / Vendor" {{ old('reporter_type') === 'Rekanan / Mitra / Vendor' ? 'selected' : '' }}>Rekanan / Mitra / Vendor</option>
                                        <option value="Lainnya" {{ old('reporter_type') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                </div>

                                {{-- NIP/NIK/Nomor Identitas --}}
                                <div class="space-y-1.5">
                                    <label for="reporter_nip_nik" class="block text-xs font-bold text-slate-800">
                                        NIP/NIK/Nomor Identitas <span class="text-rose-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="reporter_nip_nik"
                                        name="reporter_nip_nik"
                                        value="{{ old('reporter_nip_nik') }}"
                                        placeholder="NIP/NIK"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition"
                                        required
                                    >
                                </div>

                                {{-- No. WhatsApp / Email --}}
                                <div class="space-y-1.5">
                                    <label for="reporter_phone" class="block text-xs font-bold text-slate-800">
                                        No. WhatsApp / Email <span class="text-rose-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="reporter_phone"
                                        name="reporter_phone"
                                        value="{{ old('reporter_phone') }}"
                                        placeholder="Email atau nomor WA aktif"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition"
                                        required
                                    >
                                    <p class="text-[11px] text-slate-400">Untuk kontak tindak lanjut</p>
                                </div>
                            </div>

                            <!-- ============================================== -->
                            <!-- BAGIAN 2: RINCIAN SITUASI KONFLIK KEPENTINGAN   -->
                            <!-- ============================================== -->
                            <div class="space-y-4 pt-2 border-t border-slate-100">
                                <div class="flex items-center gap-2 border-b border-slate-100 pb-2">
                                    <span class="w-6 h-6 rounded-lg bg-amber-500 text-white flex items-center justify-center text-xs font-bold shrink-0">2</span>
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900 uppercase tracking-wider">
                                        Rincian Situasi Konflik Kepentingan
                                    </h3>
                                </div>

                                {{-- Pegawai RSUD yang terkait situasi ini --}}
                                <div class="space-y-1.5">
                                    <label for="reported_party_name" class="block text-xs font-bold text-slate-800">
                                        Pegawai RSUD yang terkait situasi ini <span class="text-rose-500">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="reported_party_name"
                                        name="reported_party_name"
                                        value="{{ old('reported_party_name') }}"
                                        placeholder="Nama / Jabatan (Jika deklarasi pribadi, isi nama Anda)"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition"
                                        required
                                    >
                                </div>

                                {{-- Uraian Situasi / Potensi Konflik Kepentingan --}}
                                <div class="space-y-1.5">
                                    <label for="chronology" class="block text-xs font-bold text-slate-800">
                                        Uraian Situasi / Potensi Konflik Kepentingan <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea
                                        id="chronology"
                                        name="chronology"
                                        rows="4"
                                        placeholder="Jelaskan secara mendetail situasi konflik kepentingan: siapa saja pihak yang terlibat, apa kepentingan pribadinya, dan bagaimana hal tersebut memengaruhi tugas profesional di RSUD Tjokronegoro..."
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition leading-relaxed"
                                        required
                                    >{{ old('chronology') }}</textarea>
                                </div>

                                {{-- Usulan Penanganan (Opsional - Jika Deklarasi Pribadi) --}}
                                <div class="space-y-1.5">
                                    <label for="proposed_handling" class="block text-xs font-bold text-slate-800">
                                        Usulan Penanganan <span class="text-slate-400 font-normal">(Opsional - Jika Deklarasi Pribadi)</span>
                                    </label>
                                    <textarea
                                        id="proposed_handling"
                                        name="proposed_handling"
                                        rows="3"
                                        placeholder="Usulan langkah untuk memitigasi potensi konflik..."
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] transition leading-relaxed"
                                    >{{ old('proposed_handling') }}</textarea>
                                </div>
                            </div>

                            <!-- ============================================== -->
                            <!-- BAGIAN 3: BERKAS PENDUKUNG (OPSIONAL)           -->
                            <!-- ============================================== -->
                            <div class="space-y-3 pt-2 border-t border-slate-100">
                                <div class="flex items-center gap-2 border-b border-slate-100 pb-2">
                                    <span class="w-6 h-6 rounded-lg bg-slate-500 text-white flex items-center justify-center text-xs font-bold shrink-0">3</span>
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900 uppercase tracking-wider">
                                        Berkas Pendukung (Opsional)
                                    </h3>
                                </div>

                                <div class="space-y-1.5">
                                    <label for="attachment" class="block text-xs font-bold text-slate-800">
                                        Upload Bukti Foto / Dokumen pendukung
                                    </label>
                                    <input
                                        type="file"
                                        id="attachment"
                                        name="attachment"
                                        accept=".jpg,.jpeg,.png,.pdf,.docx,.doc"
                                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs bg-slate-50 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-teal-50 file:text-[#007b83] hover:file:bg-teal-100 transition cursor-pointer"
                                    >
                                    <p class="text-[11px] text-slate-400">
                                        Format: JPG, PNG, PDF, DOCX (Maksimal 5MB)
                                    </p>
                                </div>
                            </div>

                            {{-- Persetujuan Kebenaran & Komitmen Integritas --}}
                            <div class="pt-2 border-t border-slate-100">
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
                                        Saya menyatakan dengan penuh kesadaran bahwa data dan uraian yang disampaikan adalah benar dan dapat dipertanggungjawabkan dalam rangka penegakan integritas di lingkungan RSUD R.A.A. Tjokronegoro.
                                    </span>
                                </label>
                            </div>

                            {{-- Tombol Kirim --}}
                            <button
                                type="submit"
                                class="w-full py-3.5 px-5 rounded-xl bg-[#007b83] hover:bg-[#005f65] text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer select-none group"
                            >
                                <span>Kirim Formulir Konflik Kepentingan</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>

                            {{-- Catatan Keamanan Data --}}
                            <div class="flex items-center justify-center gap-1.5 text-[11px] text-slate-400 pt-1">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <span>Kerahasiaan data dan identitas Anda dilindungi secara resmi oleh Satuan Pengawas Internal (SPI).</span>
                            </div>

                        </form>

                    </div>
                </div>

            </div>

        </div>
    </section>

</x-layouts.app>