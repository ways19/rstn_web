<x-layouts.admin title="Kelola Whistleblowing System (WBS) - SPI">
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-base sm:text-lg font-bold text-slate-900">Whistleblowing System (WBS)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Monitoring dugaan pelanggaran hukum, pungli, korupsi, dan penyalahgunaan wewenang RSUD R.A.A. Tjokronegoro.</p>
        </div>
        <a href="{{ route('aduan.whistle.blowing.system') }}" target="_blank" 
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 shadow-2xs transition self-start sm:self-auto">
            <span>Buka Form WBS Publik</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        </a>
    </div>

    <!-- 4 Kartu Metrik Ringkasan Status -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <a href="{{ route('admin.wbs-reports.index') }}" 
           class="p-4 rounded-2xl bg-white border {{ !$status ? 'border-[#007b83] ring-2 ring-teal-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Laporan</span>
            <div class="text-xl sm:text-2xl font-black text-slate-900 mt-1">{{ $counts['total'] }}</div>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Semua aduan WBS masuk</span>
        </a>

        <a href="{{ route('admin.wbs-reports.index', ['status' => 'baru']) }}" 
           class="p-4 rounded-2xl bg-white border {{ $status === 'baru' ? 'border-rose-500 ring-2 ring-rose-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider">Baru Masuk</span>
                @if($counts['baru'] > 0)
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-pulse"></span>
                @endif
            </div>
            <div class="text-xl sm:text-2xl font-black text-rose-600 mt-1">{{ $counts['baru'] }}</div>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Perlu telaah awal SPI</span>
        </a>

        <a href="{{ route('admin.wbs-reports.index', ['status' => 'verifikasi']) }}" 
           class="p-4 rounded-2xl bg-white border {{ $status === 'verifikasi' || $status === 'ditindaklanjuti' ? 'border-amber-500 ring-2 ring-amber-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
            <span class="text-[11px] font-bold text-amber-700 uppercase tracking-wider block">Dalam Pemeriksaan</span>
            <div class="text-xl sm:text-2xl font-black text-amber-600 mt-1">{{ $counts['verifikasi'] + $counts['ditindaklanjuti'] }}</div>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Verifikasi / Investigasi SPI</span>
        </a>

        <a href="{{ route('admin.wbs-reports.index', ['status' => 'selesai']) }}" 
           class="p-4 rounded-2xl bg-white border {{ $status === 'selesai' ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
            <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider block">Selesai Ditangani</span>
            <div class="text-xl sm:text-2xl font-black text-emerald-600 mt-1">{{ $counts['selesai'] }}</div>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Tindakan rekomendasi final</span>
        </a>
    </div>

    <!-- Toolbar: Filter Status & Form Pencarian -->
    <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-2.5">
        <!-- Tab Status -->
        <div class="flex flex-wrap items-center gap-1.5 text-xs">
            <a href="{{ route('admin.wbs-reports.index', array_filter(['q' => $search, 'category' => $category])) }}" 
               class="px-2.5 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ !$status ? 'bg-[#007b83] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Semua ({{ $counts['total'] }})
            </a>
            <a href="{{ route('admin.wbs-reports.index', array_filter(['status' => 'baru', 'q' => $search, 'category' => $category])) }}" 
               class="px-2.5 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $status === 'baru' ? 'bg-rose-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Baru ({{ $counts['baru'] }})
            </a>
            <a href="{{ route('admin.wbs-reports.index', array_filter(['status' => 'verifikasi', 'q' => $search, 'category' => $category])) }}" 
               class="px-2.5 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $status === 'verifikasi' ? 'bg-amber-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Verifikasi SPI ({{ $counts['verifikasi'] }})
            </a>
            <a href="{{ route('admin.wbs-reports.index', array_filter(['status' => 'ditindaklanjuti', 'q' => $search, 'category' => $category])) }}" 
               class="px-2.5 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $status === 'ditindaklanjuti' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Investigasi ({{ $counts['ditindaklanjuti'] }})
            </a>
            <a href="{{ route('admin.wbs-reports.index', array_filter(['status' => 'selesai', 'q' => $search, 'category' => $category])) }}" 
               class="px-2.5 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $status === 'selesai' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Selesai ({{ $counts['selesai'] }})
            </a>
            <a href="{{ route('admin.wbs-reports.index', array_filter(['status' => 'ditolak', 'q' => $search, 'category' => $category])) }}" 
               class="px-2.5 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $status === 'ditolak' ? 'bg-slate-700 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Ditolak ({{ $counts['ditolak'] }})
            </a>
        </div>

        <!-- Form Pencarian -->
        <form method="GET" action="{{ route('admin.wbs-reports.index') }}" class="w-full md:flex-1 md:min-w-[180px] md:max-w-[260px]">
            @if($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            @if($category)
                <input type="hidden" name="category" value="{{ $category }}">
            @endif
            <div class="relative">
                <input type="text" 
                       name="q" 
                       value="{{ $search }}" 
                       placeholder="Cari tiket, terlapor, lokasi, kategori..." 
                       class="w-full pl-9 pr-8 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:bg-white transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                @if($search)
                    <a href="{{ route('admin.wbs-reports.index', array_filter(['status' => $status, 'category' => $category])) }}" class="absolute right-2.5 top-2.5 text-xs text-slate-400 hover:text-slate-600">✕</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Laporan WBS -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto overflow-y-auto max-h-[680px]">
            <table class="w-full text-left border-collapse text-xs">
                <thead class="sticky top-0 z-10 bg-slate-50 shadow-[inset_0_-1px_0_0_rgba(226,232,240,0.9)]">
                    <tr class="bg-slate-50 text-[11px] font-extrabold text-slate-600 uppercase tracking-wider">
                        <th class="py-3.5 px-4">No. Tiket</th>
                        <th class="py-3.5 px-4">Pelapor</th>
                        <th class="py-3.5 px-4">Kategori &amp; Terlapor</th>
                        <th class="py-3.5 px-4">Tanggal &amp; Lokasi</th>
                        <th class="py-3.5 px-4 text-center">Bukti</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reports as $r)
                        <tr class="hover:bg-slate-50/60 transition">
                            {{-- Nomor Tiket --}}
                            <td class="py-3.5 px-4">
                                <span class="font-mono font-bold text-xs text-[#007b83] block">
                                    {{ $r->ticket_number }}
                                </span>
                                <span class="text-[10.5px] text-slate-400">
                                    {{ $r->created_at->format('d/m/Y H:i') }}
                                </span>
                            </td>

                            {{-- Pelapor --}}
                            <td class="py-3.5 px-4">
                                @if($r->is_anonymous)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10.5px] font-bold bg-teal-50 text-teal-700 border border-teal-200">
                                        🔒 Anonim
                                    </span>
                                @else
                                    <span class="font-bold text-slate-800 block truncate max-w-[150px]">
                                        {{ $r->reporter_name }}
                                    </span>
                                @endif
                                <span class="text-[11px] text-slate-500 block truncate max-w-[150px] mt-0.5">
                                    {{ $r->reporter_contact }}
                                </span>
                            </td>

                            {{-- Kategori & Terlapor --}}
                            <td class="py-3.5 px-4 max-w-[200px]">
                                <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-700 mb-1">
                                    {{ $r->category }}
                                </span>
                                <div class="text-xs font-semibold text-slate-800 truncate" title="{{ $r->reported_party }}">
                                    Terlapor: <span class="text-rose-700">{{ $r->reported_party }}</span>
                                </div>
                            </td>

                            {{-- Tanggal & Lokasi --}}
                            <td class="py-3.5 px-4 max-w-[180px]">
                                <span class="text-slate-700 block font-medium">
                                    {{ $r->incident_date ? $r->incident_date->format('d M Y') : '-' }}
                                </span>
                                <span class="text-[11px] text-slate-500 block truncate mt-0.5" title="{{ $r->incident_location }}">
                                    📍 {{ $r->incident_location }}
                                </span>
                            </td>

                            {{-- Bukti Dukung --}}
                            <td class="py-3.5 px-4 text-center">
                                @if($r->attachment_path)
                                    <a href="{{ route('admin.wbs-reports.download', $r) }}" 
                                       title="Download Bukti Dukung"
                                       class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-teal-50 text-[#007b83] border border-teal-200 hover:bg-teal-100 transition shadow-2xs">
                                        📎
                                    </a>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10.5px] font-bold border {{ $r->status_badge_class }}">
                                    {{ $r->status_label }}
                                </span>
                            </td>

                            {{-- Aksi --}}
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.wbs-reports.show', $r) }}" 
                                   class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white font-bold text-[11px] whitespace-nowrap shadow-2xs transition">
                                    <span>Detail / Telaah</span>
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-4 text-center text-slate-400">
                                <svg class="w-12 h-12 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="text-xs font-semibold text-slate-600">Belum ada laporan WBS dalam kategori/filter ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($reports->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $reports->links() }}
            </div>
        @endif
    </div>

</div>
</x-layouts.admin>
