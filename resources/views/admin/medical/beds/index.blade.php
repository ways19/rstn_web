<x-layouts.admin title="Monitoring Ketersediaan Tempat Tidur (SIMRS)">
<div class="space-y-6">
    <!-- Banner Informasi Otomatisasi SIMRS -->
    <div class="p-3.5 sm:p-4 rounded-2xl bg-teal-50/70 border border-teal-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs">
        <div class="flex items-center gap-3">
            <span class="relative flex h-2.5 w-2.5 shrink-0 ml-1">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
            </span>
            <div>
                <h3 class="text-xs sm:text-sm font-bold text-slate-900">
                    Koneksi Live SIMRS GOS2 Aktif
                </h3>
                <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">
                    Data ketersediaan tempat tidur otomatis sinkron dengan rumah sakit. Tidak perlu input manual di CMS.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0 self-start sm:self-center">
            <a
                href="{{ route('admin.beds.index', ['refresh' => 1]) }}"
                class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 hover:text-[#007b83] border border-slate-200 text-xs font-bold transition flex items-center gap-1.5 shadow-2xs cursor-pointer"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <span>Sinkronkan</span>
            </a>
            <a
                href="{{ route('information') }}#bed"
                target="_blank"
                class="px-3 py-1.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold transition flex items-center gap-1 shadow-2xs"
            >
                <span>Web Publik</span>
                <span>&rarr;</span>
            </a>
        </div>
    </div>

    <!-- Ringkasan Statistik Live -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-2xs">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Kapasitas</span>
            <div class="flex items-baseline gap-1">
                <span class="text-2xl font-black text-slate-900">{{ $summary['total_kapasitas'] ?? 0 }}</span>
                <span class="text-xs text-slate-400 font-semibold">Bed</span>
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Dari {{ count($beds) }} unit ruangan</span>
        </div>

        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-2xs">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 block mb-1">Bed Tersedia (Kosong)</span>
            <div class="flex items-baseline gap-1">
                <span class="text-2xl font-black text-emerald-600">{{ $summary['total_kosong'] ?? 0 }}</span>
                <span class="text-xs text-emerald-700 font-semibold">Bed Siap Huni</span>
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Tampil hijau di web</span>
        </div>

        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-2xs">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-500 block mb-1">Bed Terisi</span>
            <div class="flex items-baseline gap-1">
                <span class="text-2xl font-black text-slate-800">{{ $summary['total_isi'] ?? 0 }}</span>
                <span class="text-xs text-slate-400 font-semibold">Bed Pasien</span>
            </div>
            <span class="text-[11px] text-slate-400 mt-1 block">Dipesan: {{ $summary['total_dipesan'] ?? 0 }} bed</span>
        </div>

        <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-2xs">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Tingkat Okupansi (BOR)</span>
            <div class="flex items-baseline gap-1">
                <span class="text-2xl font-black text-[#007b83]">{{ $summary['tingkat_okupansi'] ?? 0 }}%</span>
                <span class="text-xs text-slate-400 font-semibold">Okupansi Bed</span>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-1.5 mt-2 overflow-hidden">
                <div class="bg-[#007b83] h-1.5 rounded-full" style="width: {{ $summary['tingkat_okupansi'] ?? 0 }}%;"></div>
            </div>
        </div>
    </div>

    <!-- Tabel Data Live Ketersediaan Ruangan -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-2xs">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Data Ketersediaan Kamar Terkini (SIMRS)</h3>
                <span class="text-xs text-slate-400">Pembaruan Terakhir: {{ $lastUpdated }}</span>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-teal-50 text-teal-800 border border-teal-200">
                Total {{ count($beds) }} Ruangan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                <thead class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5">No</th>
                        <th class="px-5 py-3.5">Nama Ruangan</th>
                        <th class="px-5 py-3.5">Kelas Perawatan</th>
                        <th class="px-5 py-3.5 text-center">Tersedia (Kosong)</th>
                        <th class="px-5 py-3.5 text-center">Terisi</th>
                        <th class="px-5 py-3.5 text-center">Dipesan</th>
                        <th class="px-5 py-3.5 text-center">Total Kapasitas</th>
                        <th class="px-5 py-3.5 text-right">Status Keterisian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($beds as $idx => $b)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5 text-slate-400 font-mono">{{ $idx + 1 }}</td>
                            <td class="px-5 py-3.5 font-bold text-slate-900">{{ $b['ruangan'] ?? '-' }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2 py-0.5 rounded text-[10.5px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $b['kelas'] ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="inline-flex items-center justify-center min-w-[28px] px-2 py-0.5 rounded-full text-xs font-black {{ ($b['kosong'] ?? 0) > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    {{ $b['kosong'] ?? 0 }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center font-bold text-slate-700">{{ $b['isi'] ?? 0 }}</td>
                            <td class="px-5 py-3.5 text-center text-slate-500">{{ $b['dipesan'] ?? 0 }}</td>
                            <td class="px-5 py-3.5 text-center font-bold text-slate-900">{{ $b['total'] ?? 0 }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <div class="w-16 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-[#007b83] h-1.5 rounded-full" style="width: {{ $b['occupancy_percent'] ?? 0 }}%;"></div>
                                    </div>
                                    <span class="text-[11px] font-bold text-slate-600">{{ $b['occupancy_percent'] ?? 0 }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-slate-400">
                                Belum ada data dari SIMRS. Silakan tekan tombol Sinkronkan Ulang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</x-layouts.admin>
