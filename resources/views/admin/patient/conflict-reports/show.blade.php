<x-layouts.admin title="Tindak Lanjut Benturan Kepentingan">
<div class="max-w-5xl space-y-4">

    <!-- Tombol Kembali -->
    <div>
        <a href="{{ route('admin.conflict-reports.index') }}" 
           class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-[#007b83] transition group select-none">
            <span class="w-7 h-7 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-slate-500 group-hover:border-teal-300 group-hover:bg-teal-50 group-hover:text-[#007b83] shadow-2xs transition">
                <svg class="w-3.5 h-3.5 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </span>
            <span>Kembali ke Daftar Benturan Kepentingan</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start text-xs">

        <!-- KOLOM KIRI (7 Kolom): Rincian Dokumen, Pelapor, Pihak Terkait & Bukti -->
        <div class="md:col-span-7 space-y-4">
            
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-5">
                <!-- Header Card: Nomor Tiket & Waktu -->
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 flex-wrap gap-2">
                    <div class="space-y-0.5">
                        <span class="text-[10.5px] uppercase tracking-wider text-slate-400 font-bold block">Nomor Registrasi Laporan</span>
                        <div class="text-base sm:text-lg font-mono font-black text-slate-900 tracking-wide">
                            {{ $conflictReport->ticket_number }}
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[11px] font-bold 
                            {{ $conflictReport->report_type === 'deklarasi' ? 'bg-amber-50 text-amber-900 border border-amber-200' : 'bg-teal-50 text-[#007b83] border border-teal-200' }}">
                            {{ $conflictReport->report_type === 'deklarasi' ? 'Deklarasi Pegawai' : 'Laporan Publik' }}
                        </span>
                        <span class="text-[11px] text-slate-400 font-medium">
                            {{ $conflictReport->created_at->format('d M Y, H:i') }} WIB
                        </span>
                    </div>
                </div>

                <!-- Data Pelapor / Pendeklarasi -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Identitas Pelapor:</span>
                        <div class="flex items-center gap-1.5">
                            <span class="font-bold text-slate-900 text-sm">{{ $conflictReport->reporter_name }}</span>
                            @if($conflictReport->is_anonymous)
                                <span class="px-2 py-0.5 rounded text-[10px] bg-slate-200 text-slate-700 font-semibold">Anonim</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1 border-t border-slate-200/60">
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Status Hubungan:</span>
                        <span class="font-semibold text-slate-800">{{ $conflictReport->reporter_type }}</span>
                    </div>

                    @if($conflictReport->reporter_nip_nik)
                        <div class="flex items-center justify-between pt-1 border-t border-slate-200/60">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">NIP / NIK:</span>
                            <span class="font-mono text-slate-700">{{ $conflictReport->reporter_nip_nik }}</span>
                        </div>
                    @endif

                    @if($conflictReport->reporter_unit)
                        <div class="flex items-center justify-between pt-1 border-t border-slate-200/60">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Unit / Instansi:</span>
                            <span class="font-semibold text-slate-700">{{ $conflictReport->reporter_unit }}</span>
                        </div>
                    @endif

                    @if($conflictReport->reporter_phone)
                        @php
                            $cleanPhone = preg_replace('/[^0-9]/', '', $conflictReport->reporter_phone);
                            if (str_starts_with($cleanPhone, '0')) {
                                $waNumber = '62' . substr($cleanPhone, 1);
                            } else {
                                $waNumber = $cleanPhone;
                            }
                        @endphp
                        <div class="flex items-center justify-between pt-1 border-t border-slate-200/60">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">WhatsApp/HP:</span>
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-slate-700">{{ $conflictReport->reporter_phone }}</span>
                                <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Bapak/Ibu ' . $conflictReport->reporter_name . ', kami dari Satuan Pengawas Internal (SPI) RSUD R.A.A. Tjokronegoro ingin mengonfirmasi laporan benturan kepentingan dengan nomor registrasi ' . $conflictReport->ticket_number . '.') }}" 
                                   target="_blank" rel="noopener noreferrer"
                                   class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10.5px] transition inline-flex items-center gap-1 shadow-2xs">
                                    <span>Chat WA</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    @if($conflictReport->reporter_email)
                        <div class="flex items-center justify-between pt-1 border-t border-slate-200/60">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Email:</span>
                            <a href="mailto:{{ $conflictReport->reporter_email }}" class="font-semibold text-[#007b83] hover:underline">{{ $conflictReport->reporter_email }}</a>
                        </div>
                    @endif
                </div>

                <!-- Pihak Terkait / Terlapor -->
                <div class="p-4 rounded-2xl bg-amber-50/50 border border-amber-200/70 space-y-2">
                    <span class="text-[11px] font-bold text-amber-900 uppercase tracking-wider block">
                        Pihak Pegawai / Pejabat yang Terkait:
                    </span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                        <div>
                            <span class="text-[10.5px] text-slate-500 block">Nama Pihak Terkait:</span>
                            <span class="font-bold text-slate-900 text-sm">
                                {{ $conflictReport->reported_party_name ?: 'Deklarasi Pribadi' }}
                            </span>
                        </div>
                        <div>
                            <span class="text-[10.5px] text-slate-500 block">Jabatan / Bagian:</span>
                            <span class="font-semibold text-slate-800">
                                {{ $conflictReport->reported_party_position ?: '-' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Detail Benturan Kepentingan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10.5px] font-bold text-slate-500 uppercase tracking-wider block">Kategori Benturan:</span>
                        <span class="font-bold text-slate-900 mt-0.5 block">{{ $conflictReport->category }}</span>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10.5px] font-bold text-slate-500 uppercase tracking-wider block">Waktu &amp; Lokasi:</span>
                        <span class="font-medium text-slate-800 mt-0.5 block">
                            {{ $conflictReport->incident_date ? $conflictReport->incident_date->format('d/m/Y') : 'Tidak ditentukan' }}
                            {{ $conflictReport->incident_location ? ' • ' . $conflictReport->incident_location : '' }}
                        </span>
                    </div>
                </div>

                <!-- Isi Kronologi Lengkap -->
                <div class="space-y-2">
                    <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px]">
                        Uraian Situasi / Potensi Konflik Kepentingan:
                    </label>
                    <div class="p-4 rounded-2xl bg-teal-50/40 border border-teal-100 text-slate-800 leading-relaxed text-xs sm:text-sm whitespace-pre-wrap">
{{ $conflictReport->chronology }}
                    </div>
                </div>

                <!-- Usulan Penanganan (Jika Ada) -->
                @if($conflictReport->proposed_handling)
                    <div class="space-y-2">
                        <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px]">
                            Usulan Penanganan (Mitigasi Konflik):
                        </label>
                        <div class="p-4 rounded-2xl bg-amber-50/50 border border-amber-200 text-amber-950 leading-relaxed text-xs sm:text-sm whitespace-pre-wrap">
{{ $conflictReport->proposed_handling }}
                        </div>
                    </div>
                @endif

                <!-- Lampiran Bukti Dukung -->
                <div class="pt-2 border-t border-slate-100 space-y-2">
                    <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px]">
                        Dokumen Bukti Dukung:
                    </label>
                    @if($conflictReport->attachment_path)
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center shrink-0 font-bold">📄</span>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800 truncate">{{ basename($conflictReport->attachment_path) }}</p>
                                    <p class="text-[10.5px] text-slate-400">File lampiran bukti dukung pelapor</p>
                                </div>
                            </div>
                            <a href="{{ route('admin.conflict-reports.download', $conflictReport) }}" 
                               class="px-3 py-1.5 rounded-xl bg-[#007b83] hover:bg-[#005f65] text-white font-bold text-xs inline-flex items-center gap-1.5 shadow-2xs transition shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                <span>Unduh Lampiran</span>
                            </a>
                        </div>
                    @else
                        <p class="text-xs text-slate-400 italic">Tidak ada lampiran dokumen bukti yang diunggah.</p>
                    @endif
                </div>

            </div>

        </div>

        <!-- KOLOM KANAN (5 Kolom): Form Tindak Lanjut SPI & Status -->
        <div class="md:col-span-5 space-y-4 md:sticky md:top-20">
            
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-5">
                
                <div class="flex items-center gap-2 pb-3 border-b border-slate-100">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <h3 class="font-bold text-slate-900 text-sm">Tindak Lanjut SPI &amp; Direksi</h3>
                </div>

                <form action="{{ route('admin.conflict-reports.update', $conflictReport) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <!-- Status Penanganan -->
                    <div class="space-y-1.5">
                        <label for="status" class="block font-bold text-slate-700 uppercase tracking-wider text-[11px]">
                            Status Penanganan SPI:
                        </label>
                        <select name="status" id="status" 
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#007b83] transition">
                            <option value="baru" {{ $conflictReport->status === 'baru' ? 'selected' : '' }}>🔴 Baru Masuk</option>
                            <option value="verifikasi" {{ $conflictReport->status === 'verifikasi' ? 'selected' : '' }}>🟡 Sedang Diverifikasi Tim SPI</option>
                            <option value="ditindaklanjuti" {{ $conflictReport->status === 'ditindaklanjuti' ? 'selected' : '' }}>🔵 Pemeriksaan / Tindak Lanjut Direksi</option>
                            <option value="selesai" {{ $conflictReport->status === 'selesai' ? 'selected' : '' }}>🟢 Selesai &amp; Rekomendasi Ditetapkan</option>
                            <option value="ditolak" {{ $conflictReport->status === 'ditolak' ? 'selected' : '' }}>⚪ Ditolak / Tidak Terbukti / Gugur</option>
                        </select>
                    </div>

                    <!-- Petugas Pemeriksa SPI -->
                    <div class="space-y-1.5">
                        <label for="handled_by" class="block font-bold text-slate-700 uppercase tracking-wider text-[11px]">
                            Petugas / Tim Pemeriksa SPI:
                        </label>
                        <input type="text" name="handled_by" id="handled_by" 
                               value="{{ old('handled_by', $conflictReport->handled_by ?? (auth()->check() ? auth()->user()->name : '')) }}" 
                               placeholder="Nama anggota/ketua tim SPI"
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#007b83] transition">
                    </div>

                    <!-- Catatan Hasil Telaah, Rekomendasi & Tindak Lanjut -->
                    <div class="space-y-1.5">
                        <label for="spi_notes" class="block font-bold text-slate-700 uppercase tracking-wider text-[11px]">
                            Catatan Telaah &amp; Rekomendasi SPI:
                        </label>
                        <textarea name="spi_notes" id="spi_notes" rows="6" 
                                  placeholder="Tuliskan hasil klarifikasi, telaah regulasi, rekomendasi perbaikan sistem, atau keputusan direktur terkait laporan ini..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#007b83] transition">{{ old('spi_notes', $conflictReport->spi_notes) }}</textarea>
                    </div>

                    <!-- Riwayat Penanganan -->
                    @if($conflictReport->handled_at)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-[11px] text-slate-500 space-y-1">
                            <div class="flex items-center justify-between">
                                <span>Waktu Penanganan:</span>
                                <span class="font-semibold text-slate-700">{{ $conflictReport->handled_at->format('d M Y, H:i') }} WIB</span>
                            </div>
                            @if($conflictReport->handled_by)
                                <div class="flex items-center justify-between">
                                    <span>Pemeriksa Terakhir:</span>
                                    <span class="font-semibold text-slate-700">{{ $conflictReport->handled_by }}</span>
                                </div>
                            @endif
                        </div>
                    @endif

                    <button type="submit" 
                            class="w-full py-2.5 px-4 rounded-xl bg-[#007b83] hover:bg-[#005f65] text-white font-bold text-xs shadow-xs hover:shadow-md transition cursor-pointer">
                        Simpan Tindak Lanjut SPI
                    </button>
                </form>

                <!-- Tombol Hapus Arsip Laporan -->
                <div class="pt-3 border-t border-slate-100">
                    <form action="{{ route('admin.conflict-reports.destroy', $conflictReport) }}" method="POST"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data laporan benturan kepentingan ini secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full py-2 px-3 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs border border-rose-200 transition">
                            Hapus Laporan Ini
                        </button>
                    </form>
                </div>

            </div>

        </div>

    </div>

</div>
</x-layouts.admin>
