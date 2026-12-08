<x-layouts.admin :title="'Detail Laporan ' . $report->ticket_number">
    <div class="max-w-5xl space-y-5">

        {{-- KEMBALI --}}
        <div>
            <a href="{{ route('admin.gratification-reports.index') }}"
               class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 hover:text-[#007b83] transition">
                <span class="w-6 h-6 rounded-full bg-white border border-slate-200 flex items-center justify-center shadow-2xs">&larr;</span>
                <span>Kembali ke Daftar Laporan Gratifikasi (UPG)</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
            {{-- KOLOM KIRI: DETAIL LAPORAN (RINGKAS & MUDAH DIBACA) --}}
            <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200/90 p-5 sm:p-6 shadow-2xs space-y-4 text-xs">

                {{-- HEADER TIKET --}}
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
                    <div>
                        <div class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">
                            Nomor Registrasi Laporan Gratifikasi
                        </div>
                        <div class="text-lg font-extrabold font-mono text-[#007b83] tracking-tight">
                            {{ $report->ticket_number }}
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $report->status_badge_class }}">
                            {{ $report->status_label }}
                        </span>
                        <span class="text-[11px] font-medium text-slate-500">
                            {{ $report->created_at?->format('d M Y, H:i') }} WIB
                        </span>
                    </div>
                </div>

                {{-- 1. IDENTITAS PENERIMA --}}
                <div class="p-4 rounded-2xl bg-slate-50/75 border border-slate-100 space-y-2.5">
                    <h2 class="text-[10.5px] font-extrabold text-slate-600 uppercase tracking-wider">
                        1. Identitas Penerima Gratifikasi
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-2.5">
                        <div>
                            <div class="text-[10.5px] text-slate-500">Nama Lengkap</div>
                            <div class="font-bold text-slate-900 mt-0.5">{{ $report->recipient_name }}</div>
                        </div>
                        <div>
                            <div class="text-[10.5px] text-slate-500">NIK / NIP</div>
                            <div class="font-bold text-slate-900 font-mono mt-0.5">{{ $report->recipient_nik_nip }}</div>
                        </div>
                        <div>
                            <div class="text-[10.5px] text-slate-500">Tempat, Tanggal Lahir</div>
                            <div class="font-bold text-slate-900 mt-0.5">{{ $report->recipient_birth_place }}, {{ $report->recipient_birth_date?->format('d M Y') }}</div>
                        </div>
                        <div>
                            <div class="text-[10.5px] text-slate-500">Jabatan</div>
                            <div class="font-bold text-slate-900 mt-0.5">{{ $report->recipient_position }}</div>
                        </div>
                        <div class="sm:col-span-2 pt-1.5 border-t border-slate-200/60">
                            <div class="text-[10.5px] text-slate-500">Alamat</div>
                            <div class="font-semibold text-slate-900 mt-0.5 leading-relaxed">{{ $report->recipient_address }}</div>
                        </div>
                    </div>
                </div>

                {{-- 2. OBJEK GRATIFIKASI --}}
                <div class="p-4 rounded-2xl bg-slate-50/75 border border-slate-100 space-y-2.5">
                    <h2 class="text-[10.5px] font-extrabold text-slate-600 uppercase tracking-wider">
                        2. Objek Gratifikasi
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-2.5">
                        <div>
                            <div class="text-[10.5px] text-slate-500">Objek / Jenis Gratifikasi</div>
                            <div class="font-bold text-slate-900 mt-0.5">{{ $report->gratification_type }}</div>
                        </div>
                        <div>
                            <div class="text-[10.5px] text-slate-500">Tanggal Penerimaan</div>
                            <div class="font-bold text-slate-900 mt-0.5">{{ $report->receipt_date?->format('d M Y') }}</div>
                        </div>
                        <div>
                            <div class="text-[10.5px] text-slate-500">Lokasi Penerimaan</div>
                            <div class="font-bold text-slate-900 mt-0.5">{{ $report->receipt_location ?: '-' }}</div>
                        </div>
                        <div>
                            <div class="text-[10.5px] text-slate-500">Taksiran Nilai</div>
                            <div class="font-bold text-[#007b83] mt-0.5">{{ $report->estimated_value ?: '-' }}</div>
                        </div>
                        <div class="sm:col-span-2 pt-1.5 border-t border-slate-200/60">
                            <div class="text-[10.5px] text-slate-500">Uraian Objek</div>
                            <div class="font-semibold text-slate-900 mt-0.5 whitespace-pre-line leading-relaxed">{{ $report->gratification_description }}</div>
                        </div>
                    </div>
                </div>

                {{-- 3. IDENTITAS PEMBERI --}}
                <div class="p-4 rounded-2xl bg-slate-50/75 border border-slate-100 space-y-2.5">
                    <h2 class="text-[10.5px] font-extrabold text-slate-600 uppercase tracking-wider">
                        3. Identitas Pemberi
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-2.5">
                        <div>
                            <div class="text-[10.5px] text-slate-500">Nama Pemberi</div>
                            <div class="font-bold text-slate-900 mt-0.5">{{ $report->giver_name }}</div>
                        </div>
                        <div>
                            <div class="text-[10.5px] text-slate-500">Instansi</div>
                            <div class="font-bold text-slate-900 mt-0.5">{{ $report->giver_institution }}</div>
                        </div>
                        <div>
                            <div class="text-[10.5px] text-slate-500">Hubungan Pemberi &amp; Penerima</div>
                            <div class="font-bold text-slate-900 mt-0.5">{{ $report->relationship }}</div>
                        </div>
                        <div>
                            <div class="text-[10.5px] text-slate-500">Alamat Pemberi</div>
                            <div class="font-bold text-slate-900 mt-0.5">{{ $report->giver_address }}</div>
                        </div>
                        <div class="sm:col-span-2 pt-1.5 border-t border-slate-200/60">
                            <div class="text-[10.5px] text-slate-500">Alasan Pemberian</div>
                            <div class="font-semibold text-slate-900 mt-0.5 whitespace-pre-line leading-relaxed">{{ $report->giving_reason }}</div>
                        </div>
                    </div>
                </div>

                {{-- 4. KRONOLOGI, TINDAK LANJUT & LAMPIRAN --}}
                <div class="p-4 rounded-2xl bg-slate-50/75 border border-slate-100 space-y-3">
                    <h2 class="text-[10.5px] font-extrabold text-slate-600 uppercase tracking-wider">
                        4. Kronologi, Tindak Lanjut &amp; Lampiran
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-2.5">
                        <div>
                            <div class="text-[10.5px] text-slate-500">Kronologi Penerimaan</div>
                            <p class="font-semibold text-slate-900 mt-0.5 whitespace-pre-line leading-relaxed">{{ $report->chronology }}</p>
                        </div>
                        <div>
                            <div class="text-[10.5px] text-slate-500">Tindak Lanjut Pelapor</div>
                            <p class="font-semibold text-slate-900 mt-0.5 whitespace-pre-line leading-relaxed">{{ $report->follow_up }}</p>
                        </div>
                    </div>

                    <div class="pt-2.5 border-t border-slate-200/60 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                        <div>
                            <div class="text-[10.5px] text-slate-500">Dokumen Lampiran</div>
                            @if($report->has_attachment)
                                <p class="font-bold text-slate-900 mt-0.5">
                                    Ada{{ $report->attachment_note ? ' — ' . $report->attachment_note : '' }}
                                </p>
                            @else
                                <p class="italic text-slate-500 mt-0.5">
                                    Tidak ada berkas lampiran.
                                </p>
                            @endif
                        </div>

                        @if($report->attachment_path)
                            @php
                                $ext = strtolower(pathinfo($report->attachment_path, PATHINFO_EXTENSION));
                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
                                $previewUrl = route('admin.gratification-reports.preview', $report);
                                $downloadUrl = route('admin.gratification-reports.download', $report);
                            @endphp
                            <div class="flex flex-wrap items-center gap-2 shrink-0" x-data="{ previewOpen: false }">
                                <button type="button"
                                        @click="previewOpen = true"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#007b83] hover:bg-[#00555e] text-white font-bold text-xs transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span>Lihat</span>
                                </button>
                                <a href="{{ $downloadUrl }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-teal-200 text-[#007b83] hover:bg-[#007b83] hover:text-white font-bold text-xs transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    <span>Unduh</span>
                                </a>

                                {{-- Modal Pratinjau Lampiran --}}
                                <div x-show="previewOpen"
                                     x-cloak
                                     style="display: none;"
                                     @keydown.escape.window="previewOpen = false"
                                     @click.self="previewOpen = false"
                                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/75 backdrop-blur-xs">
                                    <div class="w-full max-w-4xl max-h-[90vh] bg-white rounded-2xl shadow-2xl border border-slate-200 flex flex-col overflow-hidden">
                                        <div class="px-5 py-3 border-b border-slate-200 flex items-center justify-between gap-3 bg-slate-50">
                                            <div class="text-xs font-extrabold text-slate-900 truncate">
                                                Lampiran {{ $report->ticket_number }}
                                            </div>
                                            <div class="flex items-center gap-2 shrink-0">
                                                <a href="{{ $previewUrl }}" target="_blank" rel="noopener noreferrer"
                                                   class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-slate-700 hover:text-[#007b83] text-xs font-semibold transition">
                                                    Tab Baru &nearr;
                                                </a>
                                                <a href="{{ $downloadUrl }}"
                                                   class="px-3 py-1.5 rounded-lg bg-[#007b83] hover:bg-[#00555e] text-white text-xs font-bold transition">
                                                    Unduh
                                                </a>
                                                <button type="button" @click="previewOpen = false"
                                                        class="w-7 h-7 rounded-lg bg-slate-200/70 hover:bg-rose-500 hover:text-white text-slate-600 flex items-center justify-center font-bold cursor-pointer">
                                                    ✕
                                                </button>
                                            </div>
                                        </div>
                                        <div class="flex-1 bg-slate-100 overflow-auto flex items-center justify-center p-3">
                                            @if($isImage)
                                                <img src="{{ $previewUrl }}" alt="Lampiran {{ $report->ticket_number }}" class="max-h-[75vh] max-w-full rounded-xl shadow-sm object-contain">
                                            @else
                                                <iframe src="{{ $previewUrl }}#view=FitH" class="w-full h-[75vh] border-0 rounded-lg bg-white" title="Pratinjau Lampiran"></iframe>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: FORM STATUS & HAPUS --}}
            <div class="space-y-4 lg:sticky lg:top-20">
                <form action="{{ route('admin.gratification-reports.update', $report) }}" method="POST"
                      class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-2xs space-y-4 text-xs">
                    @csrf
                    @method('PUT')
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#007b83]"></span>
                            <span>Tindak Lanjut Tim UPG</span>
                        </h2>
                        <p class="text-[11px] text-slate-500 mt-1">
                            Perbarui progres verifikasi dan tindak lanjut laporan gratifikasi.
                        </p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">Status Laporan *</label>
                        <select name="status"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-slate-900 font-semibold text-xs outline-none focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/15 transition">
                            <option value="baru" @selected($report->status === 'baru')>Baru Masuk (Menunggu Verifikasi)</option>
                            <option value="verifikasi" @selected($report->status === 'verifikasi')>Sedang Diverifikasi</option>
                            <option value="ditindaklanjuti" @selected($report->status === 'ditindaklanjuti')>Ditindaklanjuti</option>
                            <option value="selesai" @selected($report->status === 'selesai')>Selesai</option>
                            <option value="ditolak" @selected($report->status === 'ditolak')>Ditolak</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1.5">Catatan / Disposisi Tim UPG</label>
                        <textarea name="admin_notes" rows="5" placeholder="Tulis catatan verifikasi atau hasil tindak lanjut Tim UPG..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-slate-900 placeholder:text-slate-400 text-xs outline-none focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/15 transition">{{ old('admin_notes', $report->admin_notes) }}</textarea>
                    </div>

                    <button type="submit"
                            class="w-full px-4 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#00555e] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                        ✓ Simpan Tindak Lanjut UPG
                    </button>
                </form>

                <div class="bg-white rounded-3xl border border-slate-200/90 p-5 shadow-2xs space-y-3 text-xs">
                    <div>
                        <div class="font-extrabold text-slate-900">Hapus Laporan UPG:</div>
                        <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                            Tindakan ini akan menghapus data laporan beserta file lampiran secara permanen dari server.
                        </p>
                    </div>
                    <form action="{{ route('admin.gratification-reports.destroy', $report) }}" method="POST"
                          onsubmit="return confirm('Hapus laporan gratifikasi ini secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full px-4 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white text-xs font-bold transition cursor-pointer">
                            Hapus Laporan Ini
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
