<x-layouts.app
    :title="$card['title'] . ' — Unit Pengendalian Gratifikasi RSUD R.A.A. Tjokronegoro'"
    :metaDescription="$card['description'] ?: 'Dokumen resmi Unit Pengendalian Gratifikasi (UPG) RSUD R.A.A. Tjokronegoro Purworejo.'"
>
    @php
        $themes = [
            'blue'  => ['bg' => 'rgba(37, 99, 235, 0.10)',  'text' => '#2563eb', 'solid' => '#2563eb'],
            'teal'  => ['bg' => 'rgba(0, 123, 131, 0.10)',  'text' => '#007b83', 'solid' => '#007b83'],
            'amber' => ['bg' => 'rgba(217, 119, 6, 0.10)',  'text' => '#d97706', 'solid' => '#d97706'],
            'rose'  => ['bg' => 'rgba(220, 38, 38, 0.10)',  'text' => '#dc2626', 'solid' => '#dc2626'],
        ];
        $theme = $themes[$card['color'] ?? 'teal'] ?? $themes['teal'];
    @endphp

    <section class="py-8 sm:py-10 bg-slate-50/70 dark:bg-slate-950 min-h-[65vh]"
             x-data="{
                 readerOpen: false,
                 readerLoading: true,
                 readerTitle: '',
                 readerUrl: '',
                 readerDownload: '',
                 openReader(title, url, downloadUrl) {
                     this.readerTitle = title || 'Pratinjau Dokumen';
                     this.readerUrl = url ? (url + (url.includes('#') ? '&' : '#') + 'view=FitH') : '';
                     this.readerDownload = downloadUrl || '';
                     this.readerLoading = true;
                     this.readerOpen = true;
                     document.body.classList.add('overflow-hidden');
                 },
                 closeReader() {
                     this.readerOpen = false;
                     this.readerUrl = '';
                     this.readerLoading = false;
                     document.body.classList.remove('overflow-hidden');
                 }
             }"
             @keydown.escape.window="if (readerOpen) closeReader()">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Navigasi Kembali, Header Ringkas & Tab Segmented Rapi --}}
            <div class="space-y-4">
                <a href="{{ route('aduan.upg') }}"
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-[#007b83] hover:text-[#00555e] transition">
                    <span>&larr;</span>
                    <span>Kembali ke Unit Pengendalian Gratifikasi</span>
                </a>

                {{-- Kartu Judul Ringkas dengan Aksen Teal --}}
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 px-5 sm:px-6 py-5 shadow-2xs border-l-4"
                     style="border-left-color: #007b83;">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        {{ $card['title'] }}
                    </h1>
                    @if(!empty($card['description']))
                        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                            {{ $card['description'] }}
                        </p>
                    @endif
                </div>

                {{-- Segmented Tab Bar Terbungkus Rapi --}}
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-1.5 shadow-2xs grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                    @foreach($upgData['cards'] as $navCard)
                        @php
                            $isCurrent = ($navCard['slug'] ?? '') === ($card['slug'] ?? '');
                        @endphp
                        <a href="{{ route('aduan.upg.category', $navCard['slug']) }}"
                           class="px-3 py-2.5 rounded-xl text-xs text-center font-bold transition truncate {{ $isCurrent ? 'text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-100/80 dark:hover:bg-slate-800 hover:text-[#007b83]' }}"
                           @if($isCurrent) style="background-color: #007b83;" @endif
                           title="{{ $navCard['title'] }}">
                            {{ $navCard['title'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- KONTEN UTAMA: FORMULIR ATAU DOKUMEN (GAYA PPID) --}}
            @if(($card['type'] ?? 'documents') === 'form')
                <div class="space-y-5" x-data="{ hasAttachment: '{{ old('has_attachment', '0') }}' }">
                    {{-- Notifikasi Berhasil --}}
                    @if(session('gratification_ticket'))
                        @php $upgTicket = session('gratification_ticket'); @endphp
                        <div x-data="{
                                copied: false,
                                copyTicket() {
                                    const code = @js($upgTicket);
                                    if (navigator.clipboard && navigator.clipboard.writeText) {
                                        navigator.clipboard.writeText(code).then(() => {
                                            this.copied = true;
                                            setTimeout(() => this.copied = false, 2000);
                                        });
                                    }
                                }
                             }"
                             class="bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900 text-emerald-700 dark:text-emerald-300 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                <div class="space-y-1">
                                    <h3 class="text-sm font-extrabold text-emerald-900 dark:text-emerald-100">Laporan Penerimaan Gratifikasi Berhasil Dikirim</h3>
                                    <p class="text-xs text-emerald-700 dark:text-emerald-300">
                                        Terima kasih atas komitmen integritas Anda. Simpan nomor tiket berikut untuk memantau status tindak lanjut Tim UPG.
                                    </p>
                                </div>
                            </div>
                            <div class="flex flex-col items-stretch sm:items-end gap-2 shrink-0">
                                <div class="px-4 py-2 rounded-xl bg-white dark:bg-slate-900 border border-emerald-200 dark:border-emerald-700 flex items-center justify-between sm:justify-center gap-3">
                                    <div class="text-left sm:text-center">
                                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nomor Tiket</div>
                                        <div class="text-sm font-extrabold text-emerald-700 dark:text-emerald-300 tracking-wide font-mono">{{ $upgTicket }}</div>
                                    </div>
                                    <button type="button" @click="copyTicket()"
                                            class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-300 text-[11px] font-bold transition cursor-pointer">
                                        <span x-text="copied ? 'Tersalin!' : 'Salin'">Salin</span>
                                    </button>
                                </div>
                                <a href="{{ route('aduan.lacak', ['ticket' => $upgTicket]) }}"
                                   class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-[#007b83] hover:bg-[#00555e] text-white text-xs font-bold shadow-2xs transition">
                                    <span>Lacak Status Tiket</span>
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    {{-- Notifikasi Error Validasi --}}
                    @if($errors->any())
                        <div class="bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800 rounded-2xl p-4 text-xs text-rose-700 dark:text-rose-300">
                            <p class="font-bold mb-1">Mohon periksa kembali isian formulir Anda:</p>
                            <ul class="list-disc pl-5 space-y-0.5">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Catatan Penting UPG --}}
                    <div class="bg-amber-50/80 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/60 rounded-2xl px-5 py-4 flex items-start gap-3">
                        <svg class="w-5 h-5 text-amber-600 dark:text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-xs text-amber-900 dark:text-amber-200 leading-relaxed">
                            <strong>Layanan Pelaporan Gratifikasi Pegawai RSUD R.A.A. Tjokronegoro.</strong> Wajib diisi oleh pegawai yang menerima gratifikasi terkait jabatan paling lambat <strong>30 hari kerja</strong> sejak diterima, guna mendukung komitmen Zona Integritas dan tata kelola rumah sakit yang bersih.
                        </p>
                    </div>

                    {{-- Formulir Native 4 Bagian --}}
                    <form action="{{ route('aduan.upg.gratification.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf

                        {{-- BAGIAN 1: IDENTITAS PENERIMA GRATIFIKASI --}}
                        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 sm:p-6 shadow-2xs space-y-4">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-800">
                                <span class="w-7 h-7 rounded-lg bg-[#007b83] text-white text-xs font-extrabold flex items-center justify-center">1</span>
                                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">Identitas Penerima Gratifikasi</h2>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                                    <input type="text" name="recipient_name" value="{{ old('recipient_name') }}" required placeholder="Nama penerima gratifikasi"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">NIK / NIP <span class="text-rose-500">*</span></label>
                                    <input type="text" name="recipient_nik_nip" value="{{ old('recipient_nik_nip') }}" required placeholder="Nomor Induk Kependudukan / NIP"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Tempat Lahir <span class="text-rose-500">*</span></label>
                                    <input type="text" name="recipient_birth_place" value="{{ old('recipient_birth_place') }}" required placeholder="Contoh: Purworejo"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Tanggal Lahir <span class="text-rose-500">*</span></label>
                                    <input type="date" name="recipient_birth_date" value="{{ old('recipient_birth_date') }}" required
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Jabatan / Unit Kerja <span class="text-rose-500">*</span></label>
                                    <input type="text" name="recipient_position" value="{{ old('recipient_position') }}" required placeholder="Jabatan dan unit/instalasi"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Alamat Lengkap <span class="text-rose-500">*</span></label>
                                    <input type="text" name="recipient_address" value="{{ old('recipient_address') }}" required placeholder="Alamat domisili penerima"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">
                                </div>
                            </div>
                        </div>

                        {{-- BAGIAN 2: OBJEK GRATIFIKASI --}}
                        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 sm:p-6 shadow-2xs space-y-4">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-800">
                                <span class="w-7 h-7 rounded-lg bg-[#007b83] text-white text-xs font-extrabold flex items-center justify-center">2</span>
                                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">Objek Gratifikasi</h2>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Lokasi Penerimaan</label>
                                    <input type="text" name="receipt_location" value="{{ old('receipt_location') }}" placeholder="Contoh: Ruang Poliklinik / Rumah / Lainnya"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Tanggal Penerimaan <span class="text-rose-500">*</span></label>
                                    <input type="date" name="receipt_date" value="{{ old('receipt_date') }}" required
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Objek / Jenis Gratifikasi <span class="text-rose-500">*</span></label>
                                    <input type="text" name="gratification_type" value="{{ old('gratification_type') }}" required placeholder="Contoh: Uang, Barang, Parsel, Makanan, Fasilitas"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Taksiran Nilai (Rp)</label>
                                    <input type="text" name="estimated_value" value="{{ old('estimated_value') }}" placeholder="Contoh: Rp 500.000"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Uraian Objek / Jenis Gratifikasi <span class="text-rose-500">*</span></label>
                                    <textarea name="gratification_description" rows="2" required placeholder="Jelaskan bentuk, jumlah, merek, atau ciri-ciri objek gratifikasi..."
                                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">{{ old('gratification_description') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- BAGIAN 3: IDENTITAS PEMBERI --}}
                        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 sm:p-6 shadow-2xs space-y-4">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-800">
                                <span class="w-7 h-7 rounded-lg bg-[#007b83] text-white text-xs font-extrabold flex items-center justify-center">3</span>
                                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">Identitas Pemberi</h2>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Nama Pemberi <span class="text-rose-500">*</span></label>
                                    <input type="text" name="giver_name" value="{{ old('giver_name') }}" required placeholder="Nama pihak pemberi"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Instansi / Perusahaan <span class="text-rose-500">*</span></label>
                                    <input type="text" name="giver_institution" value="{{ old('giver_institution') }}" required placeholder="Instansi / perusahaan / perorangan"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Alamat Pemberi <span class="text-rose-500">*</span></label>
                                    <input type="text" name="giver_address" value="{{ old('giver_address') }}" required placeholder="Alamat pemberi"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Hubungan Pemberi dan Penerima <span class="text-rose-500">*</span></label>
                                    <input type="text" name="relationship" value="{{ old('relationship') }}" required placeholder="Contoh: Pasien/Keluarga, Rekanan/Vendor, Mitra Kerja"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Alasan Pemberian <span class="text-rose-500">*</span></label>
                                    <textarea name="giving_reason" rows="2" required placeholder="Alasan/konteks pemberian gratifikasi..."
                                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">{{ old('giving_reason') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- BAGIAN 4: KRONOLOGI DAN TINDAK LANJUT --}}
                        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 sm:p-6 shadow-2xs space-y-4">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100 dark:border-slate-800">
                                <span class="w-7 h-7 rounded-lg bg-[#007b83] text-white text-xs font-extrabold flex items-center justify-center">4</span>
                                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">Kronologi dan Tindak Lanjut</h2>
                            </div>

                            <div class="space-y-4 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Kronologi Penerimaan Gratifikasi <span class="text-rose-500">*</span></label>
                                    <textarea name="chronology" rows="3" required placeholder="Ceritakan kronologi kejadian penerimaan gratifikasi secara jelas..."
                                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">{{ old('chronology') }}</textarea>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Tindak Lanjut yang Telah / Akan Dilakukan <span class="text-rose-500">*</span></label>
                                    <textarea name="follow_up" rows="2" required placeholder="Contoh: Diserahkan ke Tim UPG, dikembalikan kepada pemberi, atau disimpan sementara menunggu arahan UPG"
                                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">{{ old('follow_up') }}</textarea>
                                </div>

                                <div class="space-y-3 pt-1">
                                    <label class="block font-bold text-slate-700 dark:text-slate-200">Dokumen / Bukti Lampiran <span class="text-rose-500">*</span></label>
                                    <div class="flex items-center gap-4">
                                        <label class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer"
                                               :class="hasAttachment === '0' ? 'bg-teal-50 border-[#007b83] text-[#007b83] font-bold' : 'bg-slate-50 dark:bg-slate-800 text-slate-600'">
                                            <input type="radio" name="has_attachment" value="0" x-model="hasAttachment" class="text-[#007b83] focus:ring-[#007b83]">
                                            <span>Tidak Ada</span>
                                        </label>
                                        <label class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer"
                                               :class="hasAttachment === '1' ? 'bg-teal-50 border-[#007b83] text-[#007b83] font-bold' : 'bg-slate-50 dark:bg-slate-800 text-slate-600'">
                                            <input type="radio" name="has_attachment" value="1" x-model="hasAttachment" class="text-[#007b83] focus:ring-[#007b83]">
                                            <span>Ada</span>
                                        </label>
                                    </div>

                                    <div x-show="hasAttachment === '1'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                                        <div>
                                            <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Sebutkan Jenis Lampiran</label>
                                            <input type="text" name="attachment_note" value="{{ old('attachment_note') }}" placeholder="Contoh: Foto barang, bukti transfer, kwitansi"
                                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/60 dark:bg-slate-800 text-slate-800 dark:text-slate-100 outline-none focus:border-[#007b83] focus:bg-white">
                                        </div>
                                        <div>
                                            <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1">Unggah File Lampiran (PDF / Gambar, Maks. 1 MB)</label>
                                            <input type="file" name="attachment_file" accept=".pdf,.jpg,.jpeg,.png,.webp"
                                                   class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- TOMBOL KIRIM --}}
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('aduan.upg') }}"
                               class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 text-xs font-bold hover:bg-slate-50 transition">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#00555e] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                                Kirim Laporan Gratifikasi &rarr;
                            </button>
                        </div>
                    </form>
                </div>
            @elseif($documents->total() === 1 && $search === '' && ($year === null || $year === ''))
                @php
                    $singleDoc = $documents->first();
                    $singlePreviewUrl = $singleDoc->embed_preview_url;
                    $singleDownloadUrl = $singleDoc->download_link;
                @endphp
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start sm:items-center gap-3 min-w-0">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#e5f6f4] dark:bg-teal-950 text-[#007b83] dark:text-teal-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v6h6M9 13h6M9 17h6"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white leading-snug">
                                        {{ $singleDoc->title }}
                                    </h2>
                                    @if($singleDoc->year)
                                        <span class="rounded-md bg-slate-100 dark:bg-slate-800 px-2 py-0.5 text-[10.5px] font-bold text-slate-500 dark:text-slate-400">
                                            {{ $singleDoc->year }}
                                        </span>
                                    @endif
                                </div>
                                @if($singleDoc->document_number || $singleDoc->description)
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                        {{ trim(($singleDoc->document_number ? 'No. ' . $singleDoc->document_number . ' — ' : '') . ($singleDoc->description ?? '')) }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            @if($singleDownloadUrl)
                                <a href="{{ $singleDownloadUrl }}"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#007b83] hover:bg-[#00555e] text-white text-xs font-bold transition">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    <span>Unduh PDF</span>
                                </a>
                            @endif
                            @if($singlePreviewUrl)
                                <a href="{{ $singlePreviewUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1 px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:border-[#007b83] hover:text-[#007b83] text-xs font-semibold transition">
                                    <span>Tab Baru</span>
                                    <span>&nearr;</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    @if($singlePreviewUrl)
                        @php
                            $singleFitUrl = $singlePreviewUrl . (str_contains($singlePreviewUrl, '#') ? '&' : '#') . 'view=FitH';
                        @endphp
                        <div class="w-full bg-slate-100 dark:bg-slate-950">
                            <iframe
                                src="{{ $singleFitUrl }}"
                                class="w-full border-0"
                                style="height: 540px;"
                                title="{{ $singleDoc->title }}"
                            ></iframe>
                        </div>
                    @endif
                </div>
            @else
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
                    {{-- Header Daftar & Pencarian --}}
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">
                                Daftar Dokumen {{ $card['title'] }}
                                <span class="ml-1.5 px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#e5f6f4] text-[#007b83]">
                                    {{ $documents->total() }}
                                </span>
                            </h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                Klik judul dokumen untuk membaca pratinjau langsung di halaman ini.
                            </p>
                        </div>

                        <form method="GET" action="{{ route('aduan.upg.category', $card['slug']) }}" class="flex flex-wrap items-center gap-2">
                            <input type="text" name="q" value="{{ $search }}" placeholder="Cari dokumen..."
                                   class="h-9 w-48 sm:w-56 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 text-xs text-slate-700 dark:text-slate-200 outline-none focus:border-[#007b83]">
                            @if($availableYears->count() > 1)
                                <select name="tahun" onchange="this.form.submit()"
                                        class="h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 px-3 text-xs text-slate-700 dark:text-slate-200 outline-none focus:border-[#007b83]">
                                    <option value="">Semua Tahun</option>
                                    @foreach($availableYears as $y)
                                        <option value="{{ $y }}" @selected((string) $year === (string) $y)>{{ $y }}</option>
                                    @endforeach
                                </select>
                            @endif
                            <button type="submit"
                                    class="h-9 px-4 rounded-xl bg-[#007b83] hover:bg-[#00555e] text-white text-xs font-bold transition cursor-pointer">
                                Cari
                            </button>
                            @if($search !== '' || ($year !== null && $year !== ''))
                                <a href="{{ route('aduan.upg.category', $card['slug']) }}"
                                   class="text-xs font-bold text-slate-500 hover:text-[#007b83] px-1.5">
                                    Reset
                                </a>
                            @endif
                        </form>
                    </div>

                    {{-- Daftar Dokumen Bergaya PPID --}}
                    @if($documents->isNotEmpty())
                        <div class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach($documents as $doc)
                                @php
                                    $previewUrl = $doc->embed_preview_url;
                                    $downloadUrl = $doc->download_link;
                                @endphp
                                <div class="group flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-5 sm:px-6 py-3.5 hover:bg-[#f7fbfb] dark:hover:bg-slate-800/50 transition">
                                    <button type="button"
                                            @if($previewUrl)
                                                @click="openReader(@js($doc->title), @js($previewUrl), @js($downloadUrl))"
                                            @endif
                                            class="flex items-start sm:items-center gap-3 min-w-0 text-left flex-1 cursor-pointer">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#e5f6f4] dark:bg-teal-950 text-[#007b83] dark:text-teal-300 transition group-hover:bg-[#d5f0ed]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v6h6M9 13h6M9 17h6"/>
                                            </svg>
                                        </div>

                                        <div class="min-w-0 space-y-0.5">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 group-hover:text-[#007b83] leading-snug">
                                                    {{ $doc->title }}
                                                </span>
                                                @if($doc->year)
                                                    <span class="rounded-md bg-slate-100 dark:bg-slate-800 px-2 py-0.5 text-[10.5px] font-bold text-slate-500 dark:text-slate-400">
                                                        {{ $doc->year }}
                                                    </span>
                                                @endif
                                            </div>
                                            @if($doc->document_number || $doc->description)
                                                <p class="text-xs text-slate-500 dark:text-slate-400 truncate">
                                                    {{ trim(($doc->document_number ? 'No. ' . $doc->document_number . ' — ' : '') . ($doc->description ?? '')) }}
                                                </p>
                                            @endif
                                        </div>
                                    </button>

                                    <div class="flex items-center gap-2 shrink-0 pl-11 sm:pl-0">
                                        @if($previewUrl)
                                            <button type="button"
                                                    @click="openReader(@js($doc->title), @js($previewUrl), @js($downloadUrl))"
                                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-[#007b83] hover:bg-[#00555e] text-white text-xs font-bold transition cursor-pointer">
                                                <span>Baca</span>
                                                <span>&rarr;</span>
                                            </button>
                                        @endif
                                        @if($downloadUrl)
                                            <a href="{{ $downloadUrl }}"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:border-[#007b83] hover:text-[#007b83] text-xs font-semibold transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                                </svg>
                                                <span>Unduh</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($documents->hasPages())
                            <div class="px-5 sm:px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/40">
                                {{ $documents->links() }}
                            </div>
                        @endif
                    @else
                        <div class="p-10 text-center space-y-2">
                            <div class="w-11 h-11 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <p class="text-sm font-bold text-slate-800 dark:text-slate-100">
                                {{ ($search !== '' || ($year !== null && $year !== '')) ? 'Dokumen tidak ditemukan' : 'Belum ada dokumen tersedia' }}
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                {{ ($search !== '' || ($year !== null && $year !== '')) ? 'Coba ubah kata kunci pencarian Anda.' : 'Dokumen untuk kategori ini akan segera dipublikasikan oleh admin RSUD.' }}
                            </p>
                        </div>
                    @endif
                </div>
            @endif

        </div>

        {{-- MODAL PRATINJAU DOKUMEN (GAYA PPID) --}}
        <div x-show="readerOpen"
             x-cloak
             style="display: none;"
             class="fixed inset-0 z-[70] flex items-center justify-center p-2 sm:p-5 bg-slate-950/75 backdrop-blur-xs"
             @click.self="closeReader()"
             role="dialog"
             aria-modal="true"
             aria-label="Pratinjau Dokumen UPG">

            <div class="w-full max-w-7xl h-[92vh] bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200/80 dark:border-slate-700 flex flex-col overflow-hidden"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95">

                {{-- HEADER MODAL --}}
                <div class="shrink-0 flex items-center justify-between gap-3 px-4 sm:px-5 py-3 bg-slate-50 dark:bg-slate-950 border-b border-slate-200/80 dark:border-slate-800">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-8 h-8 rounded-lg bg-[#e5f6f4] dark:bg-teal-950 text-[#007b83] dark:text-teal-300 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v6h6M9 13h6M9 17h6"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white truncate" x-text="readerTitle"></h3>
                            <p class="text-[10.5px] text-slate-500 dark:text-slate-400">Pratinjau Dokumen UPG RSUD R.A.A. Tjokronegoro</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                        <template x-if="readerDownload">
                            <a :href="readerDownload"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#007b83] hover:bg-[#005f66] text-white text-xs font-bold transition">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                <span class="hidden sm:inline">Unduh</span>
                            </a>
                        </template>

                        <template x-if="readerUrl">
                            <a :href="readerUrl"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-xs font-semibold transition">
                                <span class="hidden sm:inline">Tab Baru</span>
                                <span>&nearr;</span>
                            </a>
                        </template>

                        <button type="button"
                                @click="closeReader()"
                                title="Tutup (Esc)"
                                class="w-8 h-8 rounded-xl bg-slate-200/70 hover:bg-rose-500 hover:text-white dark:bg-slate-800 dark:hover:bg-rose-600 text-slate-600 dark:text-slate-300 flex items-center justify-center text-xs font-bold transition cursor-pointer">
                            ✕
                        </button>
                    </div>
                </div>

                {{-- BODY PREVIEW --}}
                <div class="relative flex-1 min-h-0 bg-slate-100 dark:bg-slate-950">
                    <div x-show="readerLoading"
                         class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-2.5 bg-slate-100/90 dark:bg-slate-950/90">
                        <div class="w-9 h-9 rounded-xl bg-teal-50 dark:bg-teal-950 border border-teal-200 dark:border-teal-800 flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#007b83] dark:text-teal-400 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                        </div>
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Memuat pratinjau dokumen...</p>
                    </div>

                    <template x-if="readerUrl">
                        <iframe :src="readerUrl"
                                @load="readerLoading = false"
                                class="w-full h-full border-0"
                                title="Pratinjau Dokumen UPG"></iframe>
                    </template>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
