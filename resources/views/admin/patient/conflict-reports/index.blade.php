<x-layouts.admin title="Kelola Benturan Kepentingan (SPI)">
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-base sm:text-lg font-bold text-slate-900">Benturan Kepentingan (SPI)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Monitoring deklarasi pegawai internal dan laporan dugaan benturan kepentingan dari masyarakat/mitra.</p>
        </div>
        <a href="{{ route('aduan.lapor.benturan.kepentingan') }}" target="_blank" 
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-xs border border-amber-200 shadow-2xs transition self-start sm:self-auto">
            <span>Lihat Form Publik</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        </a>
    </div>

    <!-- 4 Kartu Metrik Ringkasan Status -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <a href="{{ route('admin.conflict-reports.index') }}" 
           class="p-4 rounded-2xl bg-white border {{ !$status ? 'border-[#007b83] ring-2 ring-teal-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Laporan</span>
            <div class="text-xl sm:text-2xl font-black text-slate-900 mt-1">{{ $counts['total'] }}</div>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Deklarasi &amp; Aduan</span>
        </a>

        <a href="{{ route('admin.conflict-reports.index', ['status' => 'baru']) }}" 
           class="p-4 rounded-2xl bg-white border {{ $status === 'baru' ? 'border-rose-500 ring-2 ring-rose-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider">Baru Masuk</span>
                @if($counts['baru'] > 0)
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-pulse"></span>
                @endif
            </div>
            <div class="text-xl sm:text-2xl font-black text-rose-600 mt-1">{{ $counts['baru'] }}</div>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Memerlukan telaah SPI</span>
        </a>

        <a href="{{ route('admin.conflict-reports.index', ['status' => 'verifikasi']) }}" 
           class="p-4 rounded-2xl bg-white border {{ $status === 'verifikasi' || $status === 'ditindaklanjuti' ? 'border-amber-500 ring-2 ring-amber-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
            <span class="text-[11px] font-bold text-amber-700 uppercase tracking-wider block">Dalam Penanganan</span>
            <div class="text-xl sm:text-2xl font-black text-amber-600 mt-1">{{ $counts['proses'] }}</div>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Verifikasi / Investigasi</span>
        </a>

        <a href="{{ route('admin.conflict-reports.index', ['status' => 'selesai']) }}" 
           class="p-4 rounded-2xl bg-white border {{ $status === 'selesai' ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
            <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider block">Selesai / Solusi</span>
            <div class="text-xl sm:text-2xl font-black text-emerald-600 mt-1">{{ $counts['selesai'] }}</div>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Rekomendasi ditetapkan</span>
        </a>
    </div>

    <!-- Toolbar: Filter Status & Form Pencarian -->
    <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-2.5">
        <!-- Tab Status -->
        <div class="flex flex-wrap items-center gap-1.5 text-xs">
            <a href="{{ route('admin.conflict-reports.index', array_filter(['q' => $search, 'type' => $type])) }}" 
               class="px-2.5 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ !$status ? 'bg-[#007b83] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Semua ({{ $counts['total'] }})
            </a>
            <a href="{{ route('admin.conflict-reports.index', array_filter(['status' => 'baru', 'q' => $search, 'type' => $type])) }}" 
               class="px-2.5 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $status === 'baru' ? 'bg-rose-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Baru ({{ $counts['baru'] }})
            </a>
            <a href="{{ route('admin.conflict-reports.index', array_filter(['status' => 'verifikasi', 'q' => $search, 'type' => $type])) }}" 
               class="px-2.5 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $status === 'verifikasi' ? 'bg-amber-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Verifikasi SPI
            </a>
            <a href="{{ route('admin.conflict-reports.index', array_filter(['status' => 'ditindaklanjuti', 'q' => $search, 'type' => $type])) }}" 
               class="px-2.5 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $status === 'ditindaklanjuti' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Ditindaklanjuti
            </a>
            <a href="{{ route('admin.conflict-reports.index', array_filter(['status' => 'selesai', 'q' => $search, 'type' => $type])) }}" 
               class="px-2.5 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $status === 'selesai' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Selesai ({{ $counts['selesai'] }})
            </a>
            <a href="{{ route('admin.conflict-reports.index', array_filter(['status' => 'ditolak', 'q' => $search, 'type' => $type])) }}" 
               class="px-2.5 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $status === 'ditolak' ? 'bg-slate-700 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Ditolak ({{ $counts['ditolak'] }})
            </a>
        </div>

        <!-- Form Pencarian -->
        <form method="GET" action="{{ route('admin.conflict-reports.index') }}" class="w-full md:flex-1 md:min-w-[180px] md:max-w-[260px]">
            @if($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            @if($type)
                <input type="hidden" name="type" value="{{ $type }}">
            @endif
            <div class="relative">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari tiket, nama, pihak terkait..." 
                       class="w-full pl-9 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:bg-white transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                @if($search)
                    <a href="{{ route('admin.conflict-reports.index', array_filter(['status' => $status, 'type' => $type])) }}" class="absolute right-2.5 top-2 text-xs text-slate-400 hover:text-slate-600">✕</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Laporan & Deklarasi -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto overflow-y-auto max-h-[680px]">
            <table class="w-full text-left text-xs">
                <thead class="sticky top-0 z-10 bg-slate-50 shadow-[inset_0_-1px_0_0_rgba(226,232,240,0.9)] text-slate-600 font-bold uppercase tracking-wider text-[10.5px]">
                    <tr>
                        <th class="py-3.5 px-4">No. Tiket &amp; Tanggal</th>
                        <th class="py-3.5 px-4">Jenis &amp; Kategori</th>
                        <th class="py-3.5 px-4">Pelapor</th>
                        <th class="py-3.5 px-4">Pihak Terkait / Terlapor</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reports as $rep)
                        <tr class="hover:bg-slate-50/70 transition">
                            {{-- No. Tiket & Tanggal --}}
                            <td class="py-3.5 px-4">
                                <div class="font-mono font-bold text-slate-900">{{ $rep->ticket_number }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $rep->created_at->format('d M Y, H:i') }} WIB</div>
                            </td>

                            {{-- Jenis & Kategori --}}
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold 
                                        {{ $rep->report_type === 'deklarasi' ? 'bg-amber-100 text-amber-800' : 'bg-teal-100 text-[#007b83]' }}">
                                        {{ $rep->report_type === 'deklarasi' ? 'Deklarasi Pegawai' : 'Laporan Publik' }}
                                    </span>
                                    @if($rep->attachment_path)
                                        <span class="text-slate-400" title="Memiliki Lampiran Bukti">📎</span>
                                    @endif
                                </div>
                                <div class="font-medium text-slate-700 mt-1 line-clamp-1">{{ $rep->category }}</div>
                            </td>

                            {{-- Pelapor --}}
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-1.5">
                                    <span class="font-bold text-slate-900">{{ $rep->reporter_name }}</span>
                                    @if($rep->is_anonymous)
                                        <span class="px-1.5 py-0.2 rounded text-[9.5px] bg-slate-100 text-slate-600 border border-slate-200">Anonim</span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    {{ $rep->reporter_type }} {{ $rep->reporter_unit ? '• ' . $rep->reporter_unit : '' }}
                                </div>
                            </td>

                            {{-- Pihak Terkait --}}
                            <td class="py-3.5 px-4">
                                @if($rep->reported_party_name)
                                    <div class="font-semibold text-slate-800">{{ $rep->reported_party_name }}</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $rep->reported_party_position ?? '-' }}</div>
                                @else
                                    <span class="text-slate-400 italic">Deklarasi Diri Sendiri</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="py-3.5 px-4 text-center">
                                @php
                                    $statusClasses = match($rep->status) {
                                        'baru' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        'verifikasi' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'ditindaklanjuti' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                        'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'ditolak' => 'bg-slate-100 text-slate-600 border-slate-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-[11px] font-bold border {{ $statusClasses }}">
                                    {{ $rep->status_label }}
                                </span>
                            </td>

                            {{-- Aksi --}}
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.conflict-reports.show', $rep) }}" 
                                       class="inline-flex items-center justify-center text-center leading-tight px-3 py-1.5 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-[11px] border border-teal-200 transition">
                                        Periksa &amp; Tangani
                                    </a>
                                    <form action="{{ route('admin.conflict-reports.destroy', $rep) }}" method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data laporan benturan kepentingan ini? Data yang dihapus tidak dapat dipulihkan.')" 
                                          class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 transition" 
                                                title="Hapus Laporan">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                <div class="max-w-sm mx-auto space-y-2">
                                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 border border-amber-200 flex items-center justify-center mx-auto text-xl">
                                        🛡️
                                    </div>
                                    <h3 class="font-bold text-slate-800 text-sm">Belum Ada Laporan Benturan Kepentingan</h3>
                                    <p class="text-xs text-slate-400">
                                        @if($search || $status || $type)
                                            Tidak ada data yang cocok dengan kriteria filter pencarian.
                                        @else
                                            Saat ini belum ada deklarasi pegawai atau aduan benturan kepentingan yang masuk.
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reports->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $reports->links() }}
            </div>
        @endif
    </div>

</div>
</x-layouts.admin>
