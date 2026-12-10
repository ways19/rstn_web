<x-layouts.admin title="Laporan Gratifikasi (UPG)">
    <div class="space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Laporan Penerimaan Gratifikasi (UPG)</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Kelola laporan penerimaan gratifikasi pegawai yang masuk melalui formulir Unit Pengendalian Gratifikasi (UPG).
                </p>
            </div>
            <a href="{{ route('aduan.upg.category', 'lapor-penerimaan-gratifikasi') }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl border border-teal-200 bg-white text-[#007b83] hover:bg-teal-50 text-xs font-bold shadow-2xs transition self-start sm:self-auto">
                <span>↗ Buka Formulir Publik</span>
            </a>
        </div>

        {{-- RINGKASAN KPI --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Laporan</div>
                <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total'] }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
                <div class="text-[11px] font-bold uppercase tracking-wider text-rose-500">Laporan Baru</div>
                <div class="text-2xl font-extrabold text-rose-600 mt-1">{{ $stats['baru'] }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
                <div class="text-[11px] font-bold uppercase tracking-wider text-amber-500">Dalam Proses</div>
                <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['proses'] }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-2xs">
                <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Selesai</div>
                <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['selesai'] }}</div>
            </div>
        </div>

        {{-- FILTER & TABEL --}}
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h2 class="text-sm font-extrabold text-slate-900">Daftar Laporan Masuk</h2>

                <form method="GET" action="{{ route('admin.gratification-reports.index') }}" class="flex flex-wrap items-center gap-2">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari tiket, penerima, pemberi..."
                           class="h-9 w-52 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs text-slate-700 outline-none focus:border-[#007b83] focus:bg-white">
                    <select name="status" onchange="this.form.submit()"
                            class="h-9 rounded-xl border border-slate-200 bg-slate-50 px-3 text-xs text-slate-700 outline-none focus:border-[#007b83]">
                        <option value="">Semua Status</option>
                        <option value="baru" @selected($status === 'baru')>Baru</option>
                        <option value="verifikasi" @selected($status === 'verifikasi')>Diverifikasi</option>
                        <option value="ditindaklanjuti" @selected($status === 'ditindaklanjuti')>Ditindaklanjuti</option>
                        <option value="selesai" @selected($status === 'selesai')>Selesai</option>
                        <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
                    </select>
                    <button type="submit"
                            class="h-9 px-4 rounded-xl bg-[#007b83] hover:bg-[#00555e] text-white text-xs font-bold transition cursor-pointer">
                        Cari
                    </button>
                    @if($search !== '' || $status !== '')
                        <a href="{{ route('admin.gratification-reports.index') }}" class="text-xs font-bold text-slate-500 hover:text-[#007b83] px-1">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5">Tiket &amp; Tanggal</th>
                            <th class="px-6 py-3.5">Penerima</th>
                            <th class="px-6 py-3.5">Objek Gratifikasi</th>
                            <th class="px-6 py-3.5">Pemberi</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($reports as $report)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-extrabold text-slate-900">{{ $report->ticket_number }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $report->created_at?->format('d M Y, H:i') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $report->recipient_name }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $report->recipient_position }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-800">{{ $report->gratification_type }}</div>
                                    @if($report->estimated_value)
                                        <div class="text-[11px] text-slate-500">Taksiran: {{ $report->estimated_value }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-slate-800">{{ $report->giver_name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $report->giver_institution }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $report->status_badge_class }}">
                                        {{ $report->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.gratification-reports.show', $report) }}"
                                       class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-xl bg-teal-50 border border-teal-200 text-[#007b83] hover:bg-[#007b83] hover:text-white font-bold text-xs transition">
                                        Detail &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                    Belum ada laporan penerimaan gratifikasi yang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($reports->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
