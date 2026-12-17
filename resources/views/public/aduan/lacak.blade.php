<x-layouts.app title="Lacak Tiket Pengaduan — RSUD R.A.A. Tjokronegoro" meta-description="Pantau status penanganan aduan, laporan WBS, dan deklarasi konflik kepentingan Anda secara real-time di RSUD R.A.A. Tjokronegoro Purworejo.">

    {{-- Banner Header --}}
    <x-page-header
        title="Lacak Tiket Pengaduan"
        description="Pantau status penanganan aduan umum, laporan WBS, dan deklarasi benturan kepentingan Anda secara real-time"
    />

    {{-- Breadcrumb Dinamis --}}
    <div class="bg-slate-50 border-b border-slate-200/60">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-2.5 sm:py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ route('contact') }}" class="font-medium text-slate-500 hover:text-[#007b83] transition">Aduan</a>
                <span class="text-slate-300">&rsaquo;</span>
                <span class="font-semibold text-[#007b83]">Lacak Tiket Pengaduan</span>
            </nav>
        </div>
    </div>

    {{-- Main Content Section --}}
    <section class="pt-6 sm:pt-8 pb-14 sm:pb-20 bg-slate-50/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">

            {{-- 2. FORM PENCARIAN TIKET --}}
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs space-y-4">
                <form method="POST" action="{{ route('aduan.lacak.search') }}" class="space-y-3">
                    @csrf
                    <label for="ticket-input" class="block text-xs sm:text-sm font-bold text-slate-800">
                        Masukkan Nomor Tiket Anda:
                    </label>

                    <div class="flex flex-col sm:flex-row items-stretch gap-3">
                        <div class="relative flex-1">
                            <label for="contact-input" class="sr-only">Nomor WhatsApp atau email pelapor untuk laporan WBS/benturan kepentingan</label>
                            <input 
                                type="text" 
                                id="ticket-input"
                                name="ticket" 
                                value="{{ old('ticket', $ticket) }}"
                                placeholder="CONTOH: TKT-20260806-3AF2B9"
                                required
                                class="w-full px-4 py-3 sm:py-3.5 bg-slate-50/60 border border-slate-300/80 rounded-xl text-sm font-mono uppercase font-bold text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] focus:bg-white transition shadow-2xs"
                            >
                            @if($hasSearched)
                                <a href="{{ route('aduan.lacak') }}" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs font-bold p-1" title="Reset">
                                    ✕
                                </a>
                            @endif
                        </div>

                        <div class="relative flex-1">
                            <input
                                type="text"
                                id="contact-input"
                                name="contact"
                                value="{{ old('contact') }}"
                                placeholder="WhatsApp / email pelapor (WBS/COI)"
                                autocomplete="off"
                                class="w-full px-4 py-3 sm:py-3.5 bg-slate-50/60 border border-slate-300/80 rounded-xl text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:border-[#007b83] focus:bg-white transition shadow-2xs"
                            >
                        </div>

                        <button 
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 px-6 sm:px-8 py-3 sm:py-3.5 rounded-xl bg-[#007b83] hover:bg-[#00656c] text-white font-bold text-xs sm:text-sm shadow-xs hover:shadow transition duration-150 cursor-pointer shrink-0 select-none"
                        >
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <span>Lacak Tiket</span>
                        </button>
                    </div>

                    <p class="text-[11.5px] sm:text-xs text-slate-500 font-medium">
                        Untuk WBS atau benturan kepentingan, isi nomor WhatsApp/email yang sama dengan formulir laporan. Hasil hanya menampilkan status demi menjaga kerahasiaan laporan.
                    </p>
                </form>
            </div>

            {{-- 3. HASIL PENCARIAN TIKET (JIKA DICARI) --}}
            @if($hasSearched)
                @if($searchResult)
                    {{-- DETAIL HASIL TIKET DITEMUKAN --}}
                    <div class="bg-white rounded-2xl border border-teal-200/90 shadow-sm overflow-hidden animate-fade-in space-y-0">
                        {{-- Header Hasil Tiket --}}
                        <div class="bg-gradient-to-r from-teal-50/90 via-emerald-50/50 to-slate-50 p-5 sm:p-6 border-b border-teal-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-teal-600 text-white shadow-2xs">
                                        Tiket Terdaftar
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider border {{ $searchResult['status_badge'] }}">
                                        {{ $searchResult['status_label'] }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $searchResult['type_label'] }}
                                    </span>
                                </div>
                                <h2 class="text-xl sm:text-2xl font-mono font-extrabold text-slate-900 tracking-tight pt-0.5">
                                    {{ $searchResult['ticket_number'] }}
                                </h2>
                            </div>

                            <div class="text-xs text-slate-500 sm:text-right shrink-0">
                                <span class="block font-medium">Waktu Registrasi Laporan:</span>
                                <span class="font-bold text-slate-800 text-xs sm:text-sm">
                                    {{ $searchResult['created_at']->format('d M Y, H:i') }} WIB
                                </span>
                            </div>
                        </div>

                        <div class="p-5 sm:p-8 space-y-8">
                            {{-- Visual 3-Step Progress Stepper --}}
                            <div>
                                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">
                                    Tahapan Progres Penanganan:
                                </h3>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-4 relative">
                                    {{-- Step 1 --}}
                                    <div class="p-4 rounded-xl border {{ $searchResult['step'] >= 1 ? 'bg-teal-50/50 border-teal-200 text-teal-900' : 'bg-slate-50 border-slate-200 text-slate-400' }} space-y-1.5 transition">
                                        <div class="flex items-center justify-between">
                                            <span class="w-6 h-6 rounded-full {{ $searchResult['step'] >= 1 ? 'bg-[#007b83] text-white' : 'bg-slate-200 text-slate-600' }} flex items-center justify-center text-xs font-bold">
                                                ✓
                                            </span>
                                            <span class="text-[10px] font-bold uppercase tracking-wider {{ $searchResult['step'] >= 1 ? 'text-teal-700' : 'text-slate-400' }}">Tahap 1</span>
                                        </div>
                                        <p class="font-bold text-xs sm:text-sm text-slate-800">Laporan Diterima</p>
                                        <p class="text-[11px] text-slate-500 leading-snug">
                                            Laporan berhasil masuk ke sistem pengaduan RSUD R.A.A. Tjokronegoro.
                                        </p>
                                    </div>

                                    {{-- Step 2 --}}
                                    <div class="p-4 rounded-xl border {{ $searchResult['step'] >= 2 ? 'bg-teal-50/50 border-teal-200 text-teal-900' : 'bg-slate-50 border-slate-200 text-slate-500' }} space-y-1.5 transition">
                                        <div class="flex items-center justify-between">
                                            <span class="w-6 h-6 rounded-full {{ $searchResult['step'] >= 2 ? 'bg-[#007b83] text-white' : 'bg-slate-200 text-slate-600' }} flex items-center justify-center text-xs font-bold">
                                                {{ $searchResult['step'] >= 2 ? '✓' : '2' }}
                                            </span>
                                            <span class="text-[10px] font-bold uppercase tracking-wider {{ $searchResult['step'] >= 2 ? 'text-teal-700' : 'text-slate-400' }}">Tahap 2</span>
                                        </div>
                                        <p class="font-bold text-xs sm:text-sm text-slate-800">Verifikasi &amp; Penanganan</p>
                                        <p class="text-[11px] text-slate-500 leading-snug">
                                            Laporan sedang diverifikasi dan ditindaklanjuti oleh tim teknis / Humas / SPI.
                                        </p>
                                    </div>

                                    {{-- Step 3 --}}
                                    <div class="p-4 rounded-xl border {{ $searchResult['step'] >= 3 ? 'bg-emerald-50/60 border-emerald-300 text-emerald-950' : 'bg-slate-50 border-slate-200 text-slate-400' }} space-y-1.5 transition">
                                        <div class="flex items-center justify-between">
                                            <span class="w-6 h-6 rounded-full {{ $searchResult['step'] >= 3 ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }} flex items-center justify-center text-xs font-bold">
                                                {{ $searchResult['step'] >= 3 ? '✓' : '3' }}
                                            </span>
                                            <span class="text-[10px] font-bold uppercase tracking-wider {{ $searchResult['step'] >= 3 ? 'text-emerald-700' : 'text-slate-400' }}">Tahap 3</span>
                                        </div>
                                        <p class="font-bold text-xs sm:text-sm text-slate-800">Tindak Lanjut &amp; Selesai</p>
                                        <p class="text-[11px] text-slate-500 leading-snug">
                                            Aduan telah selesai ditindaklanjuti dan tanggapan resmi telah diterbitkan.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Informasi Rincian Aduan & Tanggapan Resmi --}}
                            @if(!empty($searchResult['private']))
                                <div class="rounded-2xl border border-teal-200 bg-teal-50/70 p-5 text-sm text-teal-950">
                                    Status laporan Anda: <strong>{{ $searchResult['status_label'] }}</strong>.
                                    Rincian laporan, catatan tindak lanjut, dan lampiran tidak ditampilkan melalui halaman publik.
                                </div>
                            @else
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                                {{-- Kiri: Detail Isi Aduan --}}
                                <div class="lg:col-span-6 bg-slate-50/80 rounded-2xl p-5 border border-slate-200/80 space-y-3.5">
                                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Rincian Laporan:</span>
                                        <span class="text-xs font-bold text-teal-700 bg-teal-50 px-2 py-0.5 rounded border border-teal-200">
                                            {{ $searchResult['category'] }}
                                        </span>
                                    </div>

                                    <div class="space-y-1">
                                        <span class="text-[11px] text-slate-400 font-semibold block">Perihal / Subjek:</span>
                                        <p class="text-xs sm:text-sm font-bold text-slate-900">
                                            {{ $searchResult['subject'] }}
                                        </p>
                                    </div>

                                    <div class="space-y-1 pt-2">
                                        <span class="text-[11px] text-slate-400 font-semibold block">Ringkasan Isi Aduan:</span>
                                        <div class="p-3 bg-white rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-700 leading-relaxed max-h-48 overflow-y-auto whitespace-pre-line font-normal">
                                            {{ $searchResult['content'] }}
                                        </div>
                                    </div>

                                    @if(!empty($searchResult['attachment_url']))
                                        <div class="pt-2">
                                            <span class="text-[11px] text-slate-400 font-semibold block mb-1.5">Berkas Pendukung Terlampir:</span>
                                            <a href="{{ $searchResult['attachment_url'] }}" target="_blank" rel="noopener noreferrer" 
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-white border border-slate-200 text-slate-700 hover:text-[#007b83] hover:border-teal-300 transition">
                                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                                <span>{{ $searchResult['attachment_filename'] ?? 'Lihat Berkas Pendukung' }}</span>
                                            </a>
                                        </div>
                                    @endif
                                </div>

                                {{-- Kanan: Tanggapan Resmi Rumah Sakit --}}
                                <div class="lg:col-span-6 space-y-4">
                                    @if(!empty($searchResult['reply']))
                                        <div class="bg-gradient-to-br from-emerald-50/80 via-white to-teal-50/50 rounded-2xl p-5 border border-emerald-200 shadow-2xs space-y-3">
                                            <div class="flex items-center gap-2.5 pb-2 border-b border-emerald-100">
                                                <div class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs font-bold shrink-0">
                                                    ✓
                                                </div>
                                                <div class="min-w-0">
                                                    <h4 class="text-xs sm:text-sm font-extrabold text-emerald-950 truncate">
                                                        {{ $searchResult['reply_title'] }}
                                                    </h4>
                                                    <p class="text-[10.5px] text-emerald-700">
                                                        Diterbitkan oleh {{ $searchResult['reply_by'] }} &bull; {{ $searchResult['updated_at']->format('d M Y, H:i') }} WIB
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="text-xs sm:text-sm text-slate-800 leading-relaxed whitespace-pre-line bg-white/80 p-3.5 rounded-xl border border-emerald-100/80">
                                                {{ $searchResult['reply'] }}
                                            </div>

                                            <div class="flex items-center gap-2 text-[11px] text-emerald-800 font-medium">
                                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                <span>Aspirasi dan pengaduan Anda sangat berharga bagi peningkatan mutu layanan kami.</span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="bg-amber-50/70 rounded-2xl p-5 border border-amber-200 text-amber-950 space-y-2.5">
                                            <div class="flex items-center gap-2">
                                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                                                <h4 class="text-xs sm:text-sm font-extrabold text-amber-900">
                                                    Sedang Dalam Proses Penanganan
                                                </h4>
                                            </div>
                                            <p class="text-xs text-amber-800 leading-relaxed">
                                                Laporan Anda saat ini sedang dalam proses verifikasi dan koordinasi dengan unit terkait. Tanggapan dan solusi resmi dari tim RSUD R.A.A. Tjokronegoro akan segera diperbarui pada halaman pelacakan ini.
                                            </p>
                                            <p class="text-[11px] text-amber-700 font-medium pt-1">
                                                Silakan simpan nomor tiket Anda dan kunjungi halaman ini kembali untuk melihat pembaruan status.
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                @else
                    {{-- JIKA TIKET TIDAK DITEMUKAN --}}
                    <div class="p-5 sm:p-6 rounded-2xl bg-rose-50 border border-rose-200 text-rose-950 space-y-2 animate-fade-in">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-rose-600 text-white flex items-center justify-center shrink-0 font-bold text-sm">
                                !
                            </div>
                            <div class="space-y-1">
                                <h3 class="font-extrabold text-xs sm:text-sm text-rose-900">
                                    Tiket tidak ditemukan atau verifikasi kontak gagal
                                </h3>
                                <p class="text-xs text-rose-800 leading-relaxed">
                                    Periksa kembali nomor tiket dan kontak yang Anda masukkan. Jika baru mengirim laporan, silakan tunggu beberapa menit atau hubungi kontak pengaduan resmi.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            @endif

            {{-- 4. DAFTAR ADUAN PUBLIK TERBARU & SEDANG DITANGANI (Persis Seperti Screenshot Referensi) --}}
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs space-y-4">
                {{-- Judul Seksi --}}
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="text-base sm:text-lg">📋</span>
                        <h2 class="text-sm sm:text-base font-bold text-slate-900">
                            Aduan Publik Terbaru &amp; Sedang Ditangani
                        </h2>
                    </div>
                    <p class="text-xs text-slate-500 font-normal">
                        Menampilkan ringkasan aduan layanan umum demi transparansi pelayanan. Laporan WBS dan benturan kepentingan tidak ditampilkan di daftar publik.
                    </p>
                </div>

                {{-- Tabel Data Responsif --}}
                <div class="overflow-x-auto rounded-xl border border-slate-200/80">
                    <table class="w-full text-left text-xs text-slate-700 divide-y divide-slate-200">
                        <thead class="bg-slate-50/80 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                            <tr>
                                <th scope="col" class="px-4 py-3.5 text-center w-12 sm:w-14">NO</th>
                                <th scope="col" class="px-4 py-3.5 whitespace-nowrap">NO. TIKET</th>
                                <th scope="col" class="px-4 py-3.5 whitespace-nowrap">TANGGAL</th>
                                <th scope="col" class="px-4 py-3.5 whitespace-nowrap">TIPE</th>
                                <th scope="col" class="px-4 py-3.5 min-w-[280px]">ISI ADUAN</th>
                                <th scope="col" class="px-4 py-3.5 text-center whitespace-nowrap w-28">STATUS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($reports as $index => $item)
                                <tr class="hover:bg-slate-50/70 transition">
                                    {{-- Kolom 1: Nomor Urut --}}
                                    <td class="px-4 py-3.5 text-center font-semibold text-slate-400">
                                        {{ $reports->firstItem() ? ($reports->firstItem() + $index) : ($index + 1) }}
                                    </td>

                                    {{-- Kolom 2: Nomor Tiket (Masked Demi Privasi) --}}
                                    <td class="px-4 py-3.5 whitespace-nowrap font-mono font-bold text-slate-800 tracking-tight">
                                        <span>{{ $item['ticket_number'] }}</span>
                                    </td>

                                    {{-- Kolom 3: Tanggal & Waktu --}}
                                    <td class="px-4 py-3.5 whitespace-nowrap text-slate-600">
                                        <div class="font-medium text-slate-800">{{ $item['created_at']->format('d-m-Y') }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $item['created_at']->format('H:i') }}</div>
                                    </td>

                                    {{-- Kolom 4: Tipe Aduan --}}
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        @if($item['type'] === 'WBS')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold text-rose-600">
                                                WBS
                                            </span>
                                        @elseif($item['type'] === 'Konflik')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold text-amber-600">
                                                Konflik
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold text-[#007b83]">
                                                Umum
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Kolom 5: Isi Aduan Ringkas --}}
                                    <td class="px-4 py-3.5 text-slate-700 leading-relaxed">
                                        <p class="line-clamp-2">
                                            {{ $item['content'] }}
                                        </p>
                                    </td>

                                    {{-- Kolom 6: Status Badge --}}
                                    <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                        @if(strtolower($item['status']) === 'selesai')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Selesai
                                            </span>
                                        @elseif(in_array(strtolower($item['status']), ['diproses', 'verifikasi', 'ditindaklanjuti']))
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                                Diproses
                                            </span>
                                        @elseif(strtolower($item['status']) === 'ditolak')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                                Pending
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-400">
                                        Belum ada data aduan publik yang tercatat dalam sistem.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Sesuai Tampilan Screenshot --}}
                <div class="pt-3 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                    <div>
                        Menampilkan 
                        <span class="font-bold text-slate-800">{{ $reports->firstItem() ?? 0 }}</span>
                        - 
                        <span class="font-bold text-slate-800">{{ $reports->lastItem() ?? 0 }}</span>
                        dari 
                        <span class="font-bold text-slate-800">{{ $reports->total() }}</span> aduan
                    </div>

                    {{-- Navigasi Halaman --}}
                    @if ($reports->hasPages())
                        <div class="flex items-center gap-1.5 select-none">
                            {{-- Tombol Sebelumnya --}}
                            @if ($reports->onFirstPage())
                                <span class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed">
                                    Sebelumnya
                                </span>
                            @else
                                <a href="{{ $reports->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 hover:text-[#007b83] transition">
                                    Sebelumnya
                                </a>
                            @endif

                            {{-- Nomor Halaman --}}
                            @foreach ($reports->getUrlRange(1, $reports->lastPage()) as $page => $url)
                                @if ($page == $reports->currentPage())
                                    <span class="w-8 h-8 rounded-lg bg-[#007b83] text-white font-bold flex items-center justify-center shadow-2xs">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}" class="w-8 h-8 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 flex items-center justify-center transition">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            {{-- Tombol Berikutnya --}}
                            @if ($reports->hasMorePages())
                                <a href="{{ $reports->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 hover:text-[#007b83] transition">
                                    Berikutnya
                                </a>
                            @else
                                <span class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed">
                                    Berikutnya
                                </span>
                            @endif
                        </div>
                    @else
                        <div class="flex items-center gap-1.5 select-none text-[11px] text-slate-400">
                            <span class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-300">Sebelumnya</span>
                            <span class="w-7 h-7 rounded-lg bg-[#007b83] text-white font-bold flex items-center justify-center">1</span>
                            <span class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-300">Berikutnya</span>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </section>

</x-layouts.app>
