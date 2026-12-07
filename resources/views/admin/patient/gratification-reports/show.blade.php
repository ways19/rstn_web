<x-layouts.admin :title="'Detail Laporan ' . $report->ticket_number">
    <div class="max-w-5xl space-y-5">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">{{ $report->ticket_number }}</h1>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $report->status_badge_class }}">
                        {{ $report->status_label }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Dikirim pada {{ $report->created_at?->format('d F Y, H:i') }} WIB
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.gratification-reports.index') }}"
                   class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold transition">
                    &larr; Kembali ke Daftar
                </a>
                <form action="{{ route('admin.gratification-reports.destroy', $report) }}" method="POST"
                      onsubmit="return confirm('Hapus laporan gratifikasi ini secara permanen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer">
                        Hapus
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            {{-- KOLOM KIRI: 4 BAGIAN DETAIL LAPORAN --}}
            <div class="lg:col-span-2 space-y-5 text-xs">

                {{-- 1. IDENTITAS PENERIMA --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-2xs space-y-3">
                    <h2 class="text-sm font-extrabold text-slate-900 pb-2 border-b border-slate-100">1. Identitas Penerima Gratifikasi</h2>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <dt class="text-[11px] font-bold text-slate-400 uppercase">Nama Lengkap</dt>
                            <dd class="font-semibold text-slate-900 mt-0.5">{{ $report->recipient_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-bold text-slate-400 uppercase">NIK / NIP</dt>
                            <dd class="font-semibold text-slate-900 mt-0.5">{{ $report->recipient_nik_nip }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-bold text-slate-400 uppercase">Tempat, Tanggal Lahir</dt>
                            <dd class="font-semibold text-slate-900 mt-0.5">{{ $report->recipient_birth_place }}, {{ $report->recipient_birth_date?->format('d M Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-bold text-slate-400 uppercase">Jabatan</dt>
                            <dd class="font-semibold text-slate-900 mt-0.5">{{ $report->recipient_position }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[11px] font-bold text-slate-400 uppercase">Alamat</dt>
                            <dd class="text-slate-700 mt-0.5">{{ $report->recipient_address }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- 2. OBJEK GRATIFIKASI --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-2xs space-y-3">
                    <h2 class="text-sm font-extrabold text-slate-900 pb-2 border-b border-slate-100">2. Objek Gratifikasi</h2>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <dt class="text-[11px] font-bold text-slate-400 uppercase">Objek / Jenis Gratifikasi</dt>
                            <dd class="font-semibold text-slate-900 mt-0.5">{{ $report->gratification_type }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-bold text-slate-400 uppercase">Tanggal Penerimaan</dt>
                            <dd class="font-semibold text-slate-900 mt-0.5">{{ $report->receipt_date?->format('d M Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-bold text-slate-400 uppercase">Lokasi Penerimaan</dt>
                            <dd class="text-slate-700 mt-0.5">{{ $report->receipt_location ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-bold text-slate-400 uppercase">Taksiran Nilai</dt>
                            <dd class="font-semibold text-slate-900 mt-0.5">{{ $report->estimated_value ?: '-' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[11px] font-bold text-slate-400 uppercase">Uraian Objek</dt>
                            <dd class="text-slate-700 mt-0.5 whitespace-pre-line">{{ $report->gratification_description }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- 3. IDENTITAS PEMBERI --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-2xs space-y-3">
                    <h2 class="text-sm font-extrabold text-slate-900 pb-2 border-b border-slate-100">3. Identitas Pemberi</h2>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <dt class="text-[11px] font-bold text-slate-400 uppercase">Nama Pemberi</dt>
                            <dd class="font-semibold text-slate-900 mt-0.5">{{ $report->giver_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-bold text-slate-400 uppercase">Instansi</dt>
                            <dd class="font-semibold text-slate-900 mt-0.5">{{ $report->giver_institution }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-bold text-slate-400 uppercase">Hubungan Pemberi &amp; Penerima</dt>
                            <dd class="text-slate-700 mt-0.5">{{ $report->relationship }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] font-bold text-slate-400 uppercase">Alamat Pemberi</dt>
                            <dd class="text-slate-700 mt-0.5">{{ $report->giver_address }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[11px] font-bold text-slate-400 uppercase">Alasan Pemberian</dt>
                            <dd class="text-slate-700 mt-0.5 whitespace-pre-line">{{ $report->giving_reason }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- 4. KRONOLOGI & TINDAK LANJUT --}}
                <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-2xs space-y-3">
                    <h2 class="text-sm font-extrabold text-slate-900 pb-2 border-b border-slate-100">4. Kronologi, Tindak Lanjut &amp; Lampiran</h2>
                    <div class="space-y-3">
                        <div>
                            <div class="text-[11px] font-bold text-slate-400 uppercase">Kronologi Penerimaan</div>
                            <p class="text-slate-700 mt-1 whitespace-pre-line leading-relaxed">{{ $report->chronology }}</p>
                        </div>
                        <div>
                            <div class="text-[11px] font-bold text-slate-400 uppercase">Tindak Lanjut Pelapor</div>
                            <p class="text-slate-700 mt-1 whitespace-pre-line leading-relaxed">{{ $report->follow_up }}</p>
                        </div>
                        <div class="pt-2 border-t border-slate-100">
                            <div class="text-[11px] font-bold text-slate-400 uppercase">Dokumen Lampiran</div>
                            <p class="text-slate-700 mt-0.5">
                                {{ $report->has_attachment ? ('Ada' . ($report->attachment_note ? ' — ' . $report->attachment_note : '')) : 'Tidak Ada' }}
                            </p>
                            @if($report->attachment_path)
                                <a href="{{ route('admin.gratification-reports.download', $report) }}"
                                   class="mt-2 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-teal-50 border border-teal-200 text-[#007b83] hover:bg-[#007b83] hover:text-white font-bold text-xs transition">
                                    Unduh File Lampiran &darr;
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: FORM STATUS & CATATAN ADMIN UPG --}}
            <div class="space-y-5">
                <form action="{{ route('admin.gratification-reports.update', $report) }}" method="POST"
                      class="bg-white rounded-3xl border border-slate-200 p-6 shadow-2xs space-y-4 text-xs">
                    @csrf
                    @method('PUT')
                    <h2 class="text-sm font-extrabold text-slate-900 pb-2 border-b border-slate-100">Tindak Lanjut Tim UPG</h2>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Status Laporan</label>
                        <select name="status"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-xs outline-none focus:ring-2 focus:ring-teal-600">
                            <option value="baru" @selected($report->status === 'baru')>Baru</option>
                            <option value="verifikasi" @selected($report->status === 'verifikasi')>Diverifikasi</option>
                            <option value="ditindaklanjuti" @selected($report->status === 'ditindaklanjuti')>Ditindaklanjuti</option>
                            <option value="selesai" @selected($report->status === 'selesai')>Selesai</option>
                            <option value="ditolak" @selected($report->status === 'ditolak')>Ditolak</option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Catatan / Disposisi Tim UPG</label>
                        <textarea name="admin_notes" rows="5" placeholder="Tulis catatan verifikasi atau hasil tindak lanjut Tim UPG..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs outline-none focus:ring-2 focus:ring-teal-600">{{ old('admin_notes', $report->admin_notes) }}</textarea>
                    </div>

                    <button type="submit"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#00555e] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                        Simpan Status &amp; Catatan
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>
