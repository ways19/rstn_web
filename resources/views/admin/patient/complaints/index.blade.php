<x-layouts.admin title="Pengaduan & Saran Pasien">
    <div class="space-y-6">

        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-base sm:text-lg font-bold text-slate-900">Aduan &amp; Saran Layanan Pasien</h1>
                <p class="text-xs text-slate-500 mt-0.5">Pantau keluhan, kritik, saran, serta apresiasi pelayanan dari
                    formulir aduan publik.</p>
            </div>
            <a href="{{ route('pages.show', ['slug' => 'pengaduan-online-pasien']) }}" target="_blank"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 shadow-2xs transition self-start sm:self-auto">
                <span>Lihat Form Aduan Publik</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>

        <!-- 4 Kartu Metrik Ringkasan Status -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <a href="{{ route('admin.complaints.index') }}"
                class="p-4 rounded-2xl bg-white border {{ !$normalizedStatus ? 'border-[#007b83] ring-2 ring-teal-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Aduan</span>
                <div class="text-xl sm:text-2xl font-black text-slate-900 mt-1">{{ $counts['total'] }}</div>
                <span class="text-[10px] text-slate-400 mt-0.5 block">Semua tiket yang masuk</span>
            </a>

            <a href="{{ route('admin.complaints.index', ['status' => 'baru']) }}"
                class="p-4 rounded-2xl bg-white border {{ $normalizedStatus === 'baru' ? 'border-rose-500 ring-2 ring-rose-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider">Aduan Baru</span>
                    @if ($counts['baru'] > 0)
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-pulse"></span>
                    @endif
                </div>
                <div class="text-xl sm:text-2xl font-black text-rose-600 mt-1">{{ $counts['baru'] }}</div>
                <span class="text-[10px] text-slate-400 mt-0.5 block">Memerlukan respon tim</span>
            </a>

            <a href="{{ route('admin.complaints.index', ['status' => 'diproses']) }}"
                class="p-4 rounded-2xl bg-white border {{ $normalizedStatus === 'diproses' ? 'border-amber-500 ring-2 ring-amber-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
                <span class="text-[11px] font-bold text-amber-700 uppercase tracking-wider block">Sedang Diproses</span>
                <div class="text-xl sm:text-2xl font-black text-amber-600 mt-1">{{ $counts['diproses'] }}</div>
                <span class="text-[10px] text-slate-400 mt-0.5 block">Dalam koordinasi internal</span>
            </a>

            <a href="{{ route('admin.complaints.index', ['status' => 'selesai']) }}"
                class="p-4 rounded-2xl bg-white border {{ $normalizedStatus === 'selesai' ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
                <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider block">Selesai /
                    Tuntas</span>
                <div class="text-xl sm:text-2xl font-black text-emerald-600 mt-1">{{ $counts['selesai'] }}</div>
                <span class="text-[10px] text-slate-400 mt-0.5 block">Telah direspon &amp; diarsipkan</span>
            </a>
        </div>

        <!-- Toolbar: Filter Status & Form Pencarian -->
        <div
            class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200 shadow-xs flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3">
            <!-- Tab Status -->
            <div class="flex flex-wrap items-center gap-1.5 text-xs">
                <a href="{{ route('admin.complaints.index', ['q' => $search]) }}"
                    class="px-3 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ !$normalizedStatus ? 'bg-[#007b83] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Semua ({{ $counts['total'] }})
                </a>
                <a href="{{ route('admin.complaints.index', ['status' => 'baru', 'q' => $search]) }}"
                    class="px-3 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $normalizedStatus === 'baru' ? 'bg-rose-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Baru Masuk ({{ $counts['baru'] }})
                </a>
                <a href="{{ route('admin.complaints.index', ['status' => 'diproses', 'q' => $search]) }}"
                    class="px-3 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $normalizedStatus === 'diproses' ? 'bg-amber-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Sedang Diproses ({{ $counts['diproses'] }})
                </a>
                <a href="{{ route('admin.complaints.index', ['status' => 'selesai', 'q' => $search]) }}"
                    class="px-3 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $normalizedStatus === 'selesai' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Selesai ({{ $counts['selesai'] }})
                </a>
            </div>

            <!-- Form Pencarian -->
            <form method="GET" action="{{ route('admin.complaints.index') }}" class="w-full lg:w-72 shrink-0">
                @if ($normalizedStatus)
                    <input type="hidden" name="status" value="{{ $normalizedStatus }}">
                @endif
                <div class="relative">
                    <input type="text" name="q" value="{{ $search }}"
                        placeholder="Cari tiket, nama, WA, pesan..."
                        class="w-full pl-9 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:bg-white transition">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    @if ($search)
                        <a href="{{ route('admin.complaints.index', ['status' => $normalizedStatus]) }}"
                            class="absolute right-2.5 top-2 text-xs text-slate-400 hover:text-slate-600">✕</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Tabel Data Aduan -->
        <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs w-full">
            <div class="w-full overflow-x-auto overflow-y-auto max-h-[680px]">
                <table class="w-full min-w-[860px] table-fixed divide-y divide-slate-100 text-center text-xs">
                    <thead
                        class="sticky top-0 z-10 bg-slate-50 shadow-[inset_0_-1px_0_0_rgba(226,232,240,0.9)] text-slate-500 font-bold uppercase tracking-wider text-[11px]">
                        <tr>
                            <th class="w-[16%] pl-6 pr-3 py-4 text-center">Waktu</th>
                            <th class="w-[20%] px-3 py-4 text-center">Pengirim &amp; Kontak</th>
                            <th class="w-[16%] px-3 py-4 text-center">Kategori</th>
                            <th class="w-[24%] px-3 py-4 text-center">Isi Pesan Aduan</th>
                            <th class="w-[11%] px-3 py-4 text-center">Status</th>
                            <th class="w-[13%] pl-3 pr-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($complaints as $comp)
                            <tr class="hover:bg-slate-50/80 transition">
                                <!-- Tanggal -->
                                <td class="pl-6 pr-3 py-4 align-middle text-center text-slate-500 text-[11px]">
                                    <span
                                        class="font-bold text-slate-800 block truncate">{{ $comp->created_at->format('d M Y') }}</span>
                                    <span class="truncate block text-slate-400">{{ $comp->created_at->format('H:i') }}
                                        WIB</span>
                                    <div class="inline-flex items-center justify-center gap-1 font-mono text-[10px] font-bold text-teal-700 bg-teal-50 px-2 py-0.5 rounded-md border border-teal-200 mt-1.5 whitespace-nowrap max-w-full"
                                        title="Nomor Tiket">
                                        <span class="truncate">🏷️
                                            {{ $comp->ticket_number ?? 'TKT-' . $comp->created_at->format('Ymd') . '-' . str_pad($comp->id, 4, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                </td>

                                <!-- Pengirim & Kontak -->
                                <td class="px-3 py-4 align-middle text-center">
                                    <div class="font-bold text-slate-900 flex items-center justify-center gap-1 truncate"
                                        title="{{ $comp->name }}">
                                        <span class="truncate">{{ $comp->name }}</span>
                                        @if (str_contains(strtolower($comp->name), 'anonim'))
                                            <span
                                                class="px-1 py-0.2 rounded text-[9px] bg-slate-100 text-slate-600 border border-slate-200 shrink-0">Anonim</span>
                                        @endif
                                    </div>
                                    <div class="mt-0.5 flex flex-col items-center gap-0.5 text-[11px] text-slate-500">
                                        @if ($comp->phone)
                                            @php
                                                $cleanPhone = preg_replace('/[^0-9]/', '', $comp->phone);
                                                $waNumber = str_starts_with($cleanPhone, '0')
                                                    ? '62' . substr($cleanPhone, 1)
                                                    : $cleanPhone;
                                            @endphp
                                            <a href="https://wa.me/{{ $waNumber }}" target="_blank"
                                                class="text-emerald-700 hover:underline inline-flex items-center justify-center gap-1 max-w-full truncate"
                                                title="{{ $comp->phone }}">
                                                <span class="truncate">💬 {{ $comp->phone }}</span>
                                            </a>
                                        @endif
                                        @if ($comp->email)
                                            <span class="text-slate-400 truncate block max-w-full text-[10.5px]"
                                                title="{{ $comp->email }}">{{ $comp->email }}</span>
                                        @endif
                                    </div>
                                </td>

                                <!-- Kategori -->
                                <td class="px-3 py-4 align-middle text-center">
                                    <span
                                        class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg text-[10.5px] font-bold max-w-full truncate
                                    {{ str_contains(strtolower($comp->category), 'keluhan') ? 'bg-amber-50 text-amber-900 border border-amber-200' : (str_contains(strtolower($comp->category), 'apresiasi') ? 'bg-emerald-50 text-emerald-900 border border-emerald-200' : 'bg-teal-50 text-[#007b83] border border-teal-200') }}"
                                        title="{{ $comp->category }}">
                                        <span class="truncate">{{ $comp->category }}</span>
                                    </span>
                                </td>

                                <!-- Isi Pesan Aduan (Break-All & Line Clamp 2) -->
                                <td class="px-3 py-4 align-middle text-center overflow-hidden break-words break-all">
                                    @if ($comp->subject)
                                        <div
                                            class="font-bold text-slate-900 text-xs line-clamp-1 mb-0.5 flex items-center justify-center gap-1.5 truncate">
                                            <span class="truncate">{{ $comp->subject }}</span>
                                            @if ($comp->attachment_path)
                                                <span class="text-slate-400 shrink-0"
                                                    title="Memiliki Lampiran Berkas">📎</span>
                                            @endif
                                        </div>
                                    @endif
                                    <p class="text-slate-700 text-xs leading-relaxed line-clamp-2 break-all break-words text-center"
                                        title="{{ $comp->message }}">
                                        "{{ $comp->message }}"
                                    </p>
                                    @if ($comp->reply)
                                        <div
                                            class="mt-0.5 text-[10px] text-teal-800 font-medium flex items-center justify-center gap-1 truncate">
                                            <span>✓ Sudah ada tanggapan</span>
                                        </div>
                                    @endif
                                    @if ($comp->attachment_path)
                                        <div class="mt-1 flex justify-center">
                                            <a href="{{ route('admin.complaints.show', $comp) }}"
                                                class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[9.5px] font-bold bg-blue-50 text-blue-700 border border-blue-200 hover:bg-blue-100 transition"
                                                title="Lihat lampiran berkas">
                                                <span>📎 Berkas Lampiran</span>
                                            </a>
                                        </div>
                                    @endif
                                </td>

                                <!-- Status -->
                                <td class="px-3 py-4 align-middle text-center">
                                    @if ($comp->status === 'baru')
                                        <span
                                            class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200 whitespace-nowrap">
                                            ● Baru
                                        </span>
                                    @elseif($comp->status === 'diproses')
                                        <span
                                            class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200 whitespace-nowrap">
                                            ⏳ Proses
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center justify-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 whitespace-nowrap">
                                            ✓ Selesai
                                        </span>
                                    @endif
                                </td>

                                <!-- Aksi -->
                                <td class="pl-3 pr-6 py-4 align-middle text-center whitespace-nowrap">
                                    <div class="inline-flex items-center justify-center gap-1.5">
                                        <a href="{{ route('admin.complaints.show', $comp) }}"
                                            class="px-3 py-1.5 rounded-lg bg-[#007b83] hover:bg-[#005b64] text-white font-bold text-[11px] shadow-2xs transition shrink-0"
                                            title="Buka Detail &amp; Tindak Lanjut">
                                            Respon
                                        </a>
                                        <form action="{{ route('admin.complaints.destroy', $comp) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus aduan dari {{ addslashes($comp->name) }} ini?')"
                                            class="inline shrink-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-1.5 rounded-md text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition"
                                                title="Hapus Aduan">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                    <svg class="w-10 h-10 mx-auto mb-2 text-slate-300" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                    </svg>
                                    <p class="font-bold text-slate-700 text-xs">Belum Ada Data Aduan</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Semua aduan atau saran yang dikirim
                                        dari form publik akan otomatis muncul di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($complaints->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $complaints->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layouts.admin>
