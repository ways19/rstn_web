<x-layouts.admin title="Tindak Lanjut Laporan WBS (SPI)">
<div class="max-w-5xl space-y-4">

    <!-- Tombol Kembali -->
    <div>
        <a href="{{ route('admin.wbs-reports.index') }}" 
           class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-[#007b83] transition group select-none">
            <span class="w-7 h-7 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-slate-500 group-hover:border-teal-300 group-hover:bg-teal-50 group-hover:text-[#007b83] shadow-2xs transition">
                <svg class="w-3.5 h-3.5 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </span>
            <span>Kembali ke Daftar Laporan WBS</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start text-xs">

        <!-- KOLOM KIRI (7 Kolom): Rincian Dokumen, Pelapor, Terlapor, Kronologi & Bukti -->
        <div class="md:col-span-7 space-y-4">
            
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-5">
                <!-- Header Card: Nomor Tiket & Waktu -->
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 flex-wrap gap-2">
                    <div class="space-y-0.5">
                        <span class="text-[10.5px] uppercase tracking-wider text-slate-400 font-bold block">Nomor Registrasi Laporan WBS</span>
                        <div class="text-base sm:text-lg font-mono font-black text-[#007b83] tracking-wide">
                            {{ $wbsReport->ticket_number }}
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[11px] font-bold border {{ $wbsReport->status_badge_class }}">
                            {{ $wbsReport->status_label }}
                        </span>
                        <span class="text-[11px] text-slate-400 font-medium">
                            {{ $wbsReport->created_at->format('d M Y, H:i') }} WIB
                        </span>
                    </div>
                </div>

                <!-- 1. Identitas Pelapor -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Identitas Pelapor:</span>
                        <div class="flex items-center gap-1.5">
                            @if($wbsReport->is_anonymous)
                                <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-teal-100 text-teal-800 border border-teal-200">
                                    🔒 Pengirim Anonim
                                </span>
                            @else
                                <span class="font-bold text-slate-900 text-sm">{{ $wbsReport->reporter_name }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1 border-t border-slate-200/60 text-[11.5px]">
                        <div>
                            <span class="text-slate-400 block">Kontak (WhatsApp / Email):</span>
                            <span class="font-semibold text-slate-800">{{ $wbsReport->reporter_contact }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block">Status Pelapor:</span>
                            <span class="font-semibold text-slate-800">
                                {{ $wbsReport->is_anonymous ? 'Identitas Dirahasiakan' : 'Terverifikasi dengan Nama' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- 2. Rincian Pelanggaran & Pihak Terlapor -->
                <div class="space-y-3">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Rincian Dugaan Pelanggaran:</span>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                            <span class="text-[10.5px] text-slate-400 uppercase font-semibold block">Kategori Pelanggaran:</span>
                            <span class="font-bold text-slate-900 block text-xs">{{ $wbsReport->category }}</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                            <span class="text-[10.5px] text-slate-400 uppercase font-semibold block">Pihak / Oknum Terlapor:</span>
                            <span class="font-bold text-rose-700 block text-xs">{{ $wbsReport->reported_party }}</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                            <span class="text-[10.5px] text-slate-400 uppercase font-semibold block">Perkiraan Tanggal Kejadian:</span>
                            <span class="font-bold text-slate-900 block text-xs">
                                {{ $wbsReport->incident_date ? $wbsReport->incident_date->format('d F Y') : '-' }}
                            </span>
                        </div>
                        <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 space-y-1">
                            <span class="text-[10.5px] text-slate-400 uppercase font-semibold block">Lokasi Kejadian:</span>
                            <span class="font-bold text-slate-900 block text-xs">{{ $wbsReport->incident_location }}</span>
                        </div>
                    </div>
                </div>

                <!-- 3. Uraian Kronologi Kejadian (4W + 1H) -->
                <div class="space-y-2">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Uraian Kronologi (4W + 1H):</span>
                    <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200 text-xs text-slate-800 leading-relaxed whitespace-pre-line font-normal">
                        {{ $wbsReport->chronology }}
                    </div>
                </div>

                <!-- 4. Berkas Bukti Pendukung -->
                <div class="space-y-2 pt-2 border-t border-slate-100">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Bukti Pendukung:</span>
                    @if($wbsReport->attachment_path)
                        <div class="p-4 rounded-2xl bg-teal-50/60 border border-teal-200 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-teal-600 text-white flex items-center justify-center shrink-0">
                                    📎
                                </div>
                                <div class="min-w-0">
                                    <span class="font-bold text-teal-950 block truncate text-xs">{{ $wbsReport->attachment_name }}</span>
                                    <span class="text-[11px] text-teal-700">Berkas Bukti / Dokumen Terlampir</span>
                                </div>
                            </div>
                            <a href="{{ route('admin.wbs-reports.download', $wbsReport) }}" 
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white font-bold text-xs transition shadow-2xs shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                <span>Unduh Berkas</span>
                            </a>
                        </div>
                    @else
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-slate-400 text-center">
                            Tidak ada berkas bukti pendukung yang dilampirkan oleh pelapor.
                        </div>
                    @endif
                </div>

            </div>

        </div>

        <!-- KOLOM KANAN (5 Kolom): Formulir Tindak Lanjut & Investigasi SPI -->
        <div class="md:col-span-5 space-y-4 md:sticky md:top-20">
            
            <!-- Card Form Tindak Lanjut SPI -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-5">
                <div class="pb-3 border-b border-slate-100">
                    <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#007b83]"></span>
                        <span>Penanganan &amp; Investigasi SPI</span>
                    </h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Perbarui progres penelaahan laporan sesuai SOP pengawasan internal.</p>
                </div>

                <form action="{{ route('admin.wbs-reports.update', $wbsReport) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- Pilih Status -->
                    <div>
                        <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Status Penanganan <span class="text-rose-500">*</span>
                        </label>
                        <select name="status" id="status" required
                                class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-900 font-semibold focus:outline-none focus:ring-2 focus:ring-[#007b83] transition cursor-pointer">
                            <option value="baru" {{ old('status', $wbsReport->status) === 'baru' ? 'selected' : '' }}>
                                🔴 Baru Masuk (Menunggu Telaah)
                            </option>
                            <option value="verifikasi" {{ old('status', $wbsReport->status) === 'verifikasi' ? 'selected' : '' }}>
                                🟡 Verifikasi SPI (Pemeriksaan Dokumen & Bukti)
                            </option>
                            <option value="ditindaklanjuti" {{ old('status', $wbsReport->status) === 'ditindaklanjuti' ? 'selected' : '' }}>
                                🔵 Dalam Investigasi / Klarifikasi Oknum
                            </option>
                            <option value="selesai" {{ old('status', $wbsReport->status) === 'selesai' ? 'selected' : '' }}>
                                🟢 Selesai Ditindaklanjuti (Rekomendasi / Sanksi Ditetapkan)
                            </option>
                            <option value="ditolak" {{ old('status', $wbsReport->status) === 'ditolak' ? 'selected' : '' }}>
                                ⚫ Ditolak / Tidak Cukup Bukti
                            </option>
                        </select>
                    </div>

                    <!-- Petugas SPI yang Menangani -->
                    <div>
                        <label for="handled_by" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Petugas Penelaah SPI
                        </label>
                        <input type="text" 
                               name="handled_by" 
                               id="handled_by" 
                               value="{{ old('handled_by', $wbsReport->handled_by ?: auth()->user()->name) }}" 
                               placeholder="Nama petugas / pemeriksa SPI"
                               class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#007b83] transition">
                    </div>

                    <!-- Catatan Telaah & Rekomendasi SPI -->
                    <div>
                        <label for="spi_notes" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Catatan Telaah &amp; Hasil Investigasi SPI
                        </label>
                        <textarea name="spi_notes" 
                                  id="spi_notes" 
                                  rows="6" 
                                  placeholder="Catat ringkasan hasil klarifikasi, bukti yang ditemukan, rekomendasi tindakan disiplin, atau alasan penolakan aduan..."
                                  class="w-full px-3.5 py-2.5 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#007b83] transition leading-relaxed">{{ old('spi_notes', $wbsReport->spi_notes) }}</textarea>
                    </div>

                    <!-- Riwayat Waktu Penanganan -->
                    @if($wbsReport->handled_at)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-[11px] text-slate-500">
                            Terakhir ditindaklanjuti pada: <strong>{{ $wbsReport->handled_at->format('d M Y, H:i') }} WIB</strong>
                        </div>
                    @endif

                    <!-- Tombol Simpan -->
                    <div class="pt-2">
                        <button type="submit" 
                                class="w-full py-2.5 px-4 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white font-bold text-xs shadow-xs transition flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Simpan Tindak Lanjut SPI</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Card Hapus Laporan -->
            <div class="bg-white p-5 rounded-3xl border border-slate-200 shadow-xs space-y-3">
                <div class="text-[11.5px] text-slate-600">
                    <strong class="text-slate-800 block mb-0.5">Hapus Laporan WBS:</strong>
                    Tindakan ini akan menghapus data laporan beserta file bukti secara permanen dari server.
                </div>
                <form action="{{ route('admin.wbs-reports.destroy', $wbsReport) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan WBS {{ $wbsReport->ticket_number }} secara permanen? Data dan berkas bukti tidak dapat dikembalikan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-full py-2 px-3 rounded-xl border border-rose-200 hover:bg-rose-50 text-rose-700 font-bold text-xs transition cursor-pointer">
                        Hapus Laporan Ini
                    </button>
                </form>
            </div>

        </div>

    </div>

</div>
</x-layouts.admin>
