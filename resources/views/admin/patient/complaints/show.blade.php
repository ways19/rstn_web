<x-layouts.admin title="Tindak Lanjut Aduan Pasien">
<div class="max-w-4xl space-y-4">

    <!-- Tombol Kembali -->
    <div>
        <a href="{{ route('admin.complaints.index') }}" 
           class="inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-[#007b83] transition group select-none">
            <span class="w-7 h-7 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-slate-500 group-hover:border-teal-300 group-hover:bg-teal-50 group-hover:text-[#007b83] shadow-2xs transition">
                <svg class="w-3.5 h-3.5 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </span>
            <span>Kembali ke Daftar Aduan</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start text-xs">

        <!-- KOLOM KIRI (7 Kolom): Rincian Aduan & Identitas Pengirim -->
        <div class="md:col-span-7 space-y-4">
            
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-5">
                <!-- Header Card -->
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 flex-wrap gap-2">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-[11px] font-mono font-bold bg-teal-50 text-teal-800 border border-teal-200" title="Nomor Tiket">
                            🏷️ {{ $complaint->ticket_number ?? ('TKT-'.$complaint->created_at->format('Ymd').'-'.str_pad($complaint->id, 4, '0', STR_PAD_LEFT)) }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[11px] font-bold 
                            {{ str_contains(strtolower($complaint->category), 'keluhan') ? 'bg-amber-50 text-amber-900 border border-amber-200' : (str_contains(strtolower($complaint->category), 'apresiasi') ? 'bg-emerald-50 text-emerald-900 border border-emerald-200' : 'bg-teal-50 text-[#007b83] border border-teal-200') }}">
                            {{ $complaint->category }}
                        </span>
                        @if(str_contains(strtolower($complaint->name), 'anonim'))
                            <span class="px-2 py-0.5 rounded-lg text-[10px] bg-slate-100 text-slate-600 border border-slate-200 font-semibold">Anonim</span>
                        @endif
                        @if($complaint->ticket_number)
                            <a href="{{ route('aduan.lacak', ['ticket' => $complaint->ticket_number]) }}" target="_blank"
                               class="inline-flex items-center gap-1 text-[11px] font-bold text-teal-700 hover:text-teal-900 hover:underline ml-1">
                                <span>Lihat Lacak Publik ↗</span>
                            </a>
                        @endif
                    </div>
                    <span class="text-[11px] text-slate-400 font-medium">
                        {{ $complaint->created_at->format('d M Y, H:i') }} WIB
                    </span>
                </div>

                <!-- Data Pengirim -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Pengirim:</span>
                        <span class="font-bold text-slate-900 text-sm">{{ $complaint->name }}</span>
                    </div>

                    @if($complaint->phone)
                        @php
                            $cleanPhone = preg_replace('/[^0-9]/', '', $complaint->phone);
                            if (str_starts_with($cleanPhone, '0')) {
                                $waNumber = '62' . substr($cleanPhone, 1);
                            } else {
                                $waNumber = $cleanPhone;
                            }
                        @endphp
                        <div class="flex items-center justify-between pt-1 border-t border-slate-200/60">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">WhatsApp/HP:</span>
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-slate-700">{{ $complaint->phone }}</span>
                                <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Bapak/Ibu ' . $complaint->name . ', kami dari Tim Humas RSUD R.A.A. Tjokronegoro ingin mengonfirmasi dan menindaklanjuti pesan pengaduan yang Anda sampaikan.') }}" 
                                   target="_blank" rel="noopener noreferrer"
                                   class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[10.5px] transition inline-flex items-center gap-1 shadow-2xs">
                                    <span>Chat WA</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    @if($complaint->email)
                        <div class="flex items-center justify-between pt-1 border-t border-slate-200/60">
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Email:</span>
                            <a href="mailto:{{ $complaint->email }}" class="font-semibold text-[#007b83] hover:underline">{{ $complaint->email }}</a>
                        </div>
                    @endif
                </div>

                <!-- Subjek Aduan (Jika Ada) -->
                @if($complaint->subject)
                    <div class="p-3.5 rounded-2xl bg-amber-50/50 border border-amber-200/70 space-y-1">
                        <span class="text-[10.5px] font-bold text-amber-900 uppercase tracking-wider block">
                            Subjek / Perihal Aduan:
                        </span>
                        <div class="font-bold text-slate-900 text-sm">
                            {{ $complaint->subject }}
                        </div>
                    </div>
                @endif

                <!-- Isi Pesan Aduan Lengkap -->
                <div class="space-y-2">
                    <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px]">
                        Isi Pesan Aduan / Masukan:
                    </label>
                    <div class="p-4 rounded-2xl bg-teal-50/40 border border-teal-100 text-slate-800 leading-relaxed text-xs sm:text-sm whitespace-pre-wrap">
{{ $complaint->message }}
                    </div>
                </div>

                <!-- Berkas Pendukung (Jika Ada) -->
                @if($complaint->attachment_path)
                    <div class="space-y-2 pt-2 border-t border-slate-100">
                        <label class="block font-bold text-slate-700 uppercase tracking-wider text-[11px] flex items-center justify-between">
                            <span>📎 Berkas Bukti / Dokumen Pendukung:</span>
                            <span class="text-[10px] text-slate-400 font-normal uppercase">
                                {{ strtoupper(pathinfo($complaint->attachment_path, PATHINFO_EXTENSION)) }}
                            </span>
                        </label>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                            <div class="flex items-center justify-between gap-3 flex-wrap">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-xl {{ $complaint->isAttachmentImage() ? 'bg-indigo-50 text-indigo-600 border border-indigo-200' : ($complaint->isAttachmentPdf() ? 'bg-rose-50 text-rose-600 border border-rose-200' : 'bg-blue-50 text-blue-600 border border-blue-200') }} flex items-center justify-center shrink-0">
                                        @if($complaint->isAttachmentImage())
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        @elseif($complaint->isAttachmentPdf())
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-800 text-xs truncate">{{ basename($complaint->attachment_path) }}</p>
                                        <p class="text-[10.5px] text-slate-400">Berkas pendukung dari pelapor</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.complaints.preview', $complaint) }}" target="_blank" rel="noopener noreferrer" 
                                       class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs inline-flex items-center gap-1.5 shadow-2xs transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        <span>Buka di Tab Baru</span>
                                    </a>
                                    <a href="{{ route('admin.complaints.download', $complaint) }}" 
                                       class="px-3 py-1.5 rounded-xl bg-[#007b83] hover:bg-[#005f65] text-white font-bold text-xs inline-flex items-center gap-1.5 shadow-2xs transition shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        <span>Unduh File</span>
                                    </a>
                                </div>
                            </div>

                            @if($complaint->isAttachmentImage())
                                <div class="pt-2 border-t border-slate-200/60">
                                    <p class="text-[10.5px] font-semibold text-slate-500 mb-1.5">Pratinjau Foto Bukti:</p>
                                    <a href="{{ route('admin.complaints.preview', $complaint) }}" target="_blank" class="inline-block rounded-xl overflow-hidden border border-slate-200 bg-white max-h-72 shadow-2xs hover:shadow-md transition">
                                        <img src="{{ route('admin.complaints.preview', $complaint) }}" alt="Bukti Aduan" class="max-h-72 w-auto object-contain">
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 text-slate-400 text-[11px] flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Pengadu tidak menyertakan berkas lampiran pendukung.</span>
                    </div>
                @endif

            </div>

        </div>

        <!-- KOLOM KANAN (5 Kolom): Form Tindak Lanjut & Catatan Respon -->
        <div class="md:col-span-5 space-y-4 md:sticky md:top-20">
            
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-xs space-y-5">
                <div class="pb-3 border-b border-slate-100">
                    <h2 class="text-sm font-bold text-slate-900">Tindak Lanjut &amp; Status</h2>
                    <p class="text-[11px] text-slate-500 mt-0.5">Perbarui status penyelesaian atau catat hasil konfirmasi tim humas.</p>
                </div>

                <form action="{{ route('admin.complaints.reply', $complaint) }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5 text-[11px]">
                            Status Penanganan <span class="text-rose-500">*</span>
                        </label>
                        <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 bg-white">
                            <option value="baru" {{ $complaint->status === 'baru' ? 'selected' : '' }}>🔴 Baru Masuk</option>
                            <option value="diproses" {{ $complaint->status === 'diproses' ? 'selected' : '' }}>⏳ Sedang Diproses (Koordinasi Unit)</option>
                            <option value="selesai" {{ $complaint->status === 'selesai' ? 'selected' : '' }}>🟢 Selesai / Dituntaskan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5 text-[11px]">
                            Catatan Tindak Lanjut / Jawaban Resmi
                        </label>
                        <textarea name="reply" rows="5" 
                                  placeholder="Tuliskan hasil koordinasi dengan ruangan/staf terkait, solusi yang diberikan kepada pasien, atau catatan internal..." 
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 bg-white leading-relaxed">{{ old('reply', $complaint->reply) }}</textarea>
                        <p class="text-[10.5px] text-slate-400 mt-1">Catatan ini tersimpan rapi sebagai rekam jejak tindak lanjut aduan.</p>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-2.5 px-4 bg-[#007b83] hover:bg-[#005b64] text-white font-bold rounded-xl shadow-xs transition cursor-pointer">
                            Simpan Perubahan &amp; Tanggapan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Kartu Hapus -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex items-center justify-between">
                <div>
                    <span class="font-bold text-slate-800 text-xs block">Hapus Tiket Aduan?</span>
                    <span class="text-[10.5px] text-slate-400">Gunakan hanya untuk pesan spam / data tidak valid.</span>
                </div>
                <form action="{{ route('admin.complaints.destroy', $complaint) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus laporan aduan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 font-bold text-xs transition cursor-pointer">
                        Hapus
                    </button>
                </form>
            </div>

        </div>

    </div>

</div>
</x-layouts.admin>
