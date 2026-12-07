<x-layouts.admin title="Kelola Hubungi Kami">
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-base sm:text-lg font-bold text-slate-900">Hubungi Kami</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola pesan dan pertanyaan yang masuk dari formulir publik Hubungi Kami.</p>
        </div>
        <a href="{{ route('tanya-admin') }}" target="_blank"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 shadow-2xs transition self-start sm:self-auto">
            <span>Lihat Form Hubungi Kami</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        </a>
    </div>

    <!-- 4 Kartu Metrik Ringkasan Status -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <a href="{{ route('admin.inquiries.index') }}"
           class="p-4 rounded-2xl bg-white border {{ !$normalizedStatus ? 'border-[#007b83] ring-2 ring-teal-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Pesan</span>
            <div class="text-xl sm:text-2xl font-black text-slate-900 mt-1">{{ $counts['total'] }}</div>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Semua pesan masuk</span>
        </a>

        <a href="{{ route('admin.inquiries.index', ['status' => 'baru']) }}"
           class="p-4 rounded-2xl bg-white border {{ $normalizedStatus === 'baru' ? 'border-rose-500 ring-2 ring-rose-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider">Pesan Baru</span>
                @if($counts['baru'] > 0)
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-pulse"></span>
                @endif
            </div>
            <div class="text-xl sm:text-2xl font-black text-rose-600 mt-1">{{ $counts['baru'] }}</div>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Belum dibaca admin</span>
        </a>

        <a href="{{ route('admin.inquiries.index', ['status' => 'dibaca']) }}"
           class="p-4 rounded-2xl bg-white border {{ $normalizedStatus === 'dibaca' ? 'border-amber-500 ring-2 ring-amber-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
            <span class="text-[11px] font-bold text-amber-700 uppercase tracking-wider block">Sudah Dibaca</span>
            <div class="text-xl sm:text-2xl font-black text-amber-600 mt-1">{{ $counts['dibaca'] }}</div>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Menunggu tindak lanjut</span>
        </a>

        <a href="{{ route('admin.inquiries.index', ['status' => 'dibalas']) }}"
           class="p-4 rounded-2xl bg-white border {{ $normalizedStatus === 'dibalas' ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-slate-200' }} shadow-xs hover:shadow-md transition">
            <span class="text-[11px] font-bold text-emerald-700 uppercase tracking-wider block">Sudah Dibalas</span>
            <div class="text-xl sm:text-2xl font-black text-emerald-600 mt-1">{{ $counts['dibalas'] }}</div>
            <span class="text-[10px] text-slate-400 mt-0.5 block">Telah direspon &amp; dicatat</span>
        </a>
    </div>

    <!-- Toolbar: Filter Status & Pencarian -->
    <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
        <div class="flex items-center gap-1.5 overflow-x-auto text-xs pb-1 md:pb-0">
            <a href="{{ route('admin.inquiries.index', ['q' => $search]) }}"
               class="px-3 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ !$normalizedStatus ? 'bg-[#007b83] text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Semua ({{ $counts['total'] }})
            </a>
            <a href="{{ route('admin.inquiries.index', ['status' => 'baru', 'q' => $search]) }}"
               class="px-3 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $normalizedStatus === 'baru' ? 'bg-rose-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Baru ({{ $counts['baru'] }})
            </a>
            <a href="{{ route('admin.inquiries.index', ['status' => 'dibaca', 'q' => $search]) }}"
               class="px-3 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $normalizedStatus === 'dibaca' ? 'bg-amber-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Dibaca ({{ $counts['dibaca'] }})
            </a>
            <a href="{{ route('admin.inquiries.index', ['status' => 'dibalas', 'q' => $search]) }}"
               class="px-3 py-1.5 rounded-xl transition whitespace-nowrap shrink-0 font-bold {{ $normalizedStatus === 'dibalas' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                Dibalas ({{ $counts['dibalas'] }})
            </a>
        </div>

        <form method="GET" action="{{ route('admin.inquiries.index') }}" class="w-full md:w-72 shrink-0">
            @if($normalizedStatus)
                <input type="hidden" name="status" value="{{ $normalizedStatus }}">
            @endif
            <div class="relative">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, email, pesan..."
                       class="w-full pl-9 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:bg-white transition">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                @if($search)
                    <a href="{{ route('admin.inquiries.index', ['status' => $normalizedStatus]) }}" class="absolute right-2.5 top-2 text-xs text-slate-400 hover:text-slate-600">✕</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Pesan Masuk -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs w-full">
        <div class="overflow-x-auto overflow-y-auto max-h-[680px]">
            <table class="w-full divide-y divide-slate-100 text-left text-xs">
                <thead class="sticky top-0 z-10 bg-slate-50 shadow-[inset_0_-1px_0_0_rgba(226,232,240,0.9)] text-slate-500 font-bold uppercase tracking-wider text-[11px]">
                    <tr>
                        <th class="px-4 py-3.5 w-36">Waktu</th>
                        <th class="px-4 py-3.5 w-56">Pengirim (Nama &amp; Email)</th>
                        <th class="px-4 py-3.5">Isi Pesan</th>
                        <th class="px-4 py-3.5 w-28 text-center">Status</th>
                        <th class="px-4 py-3.5 w-32 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($inquiries as $item)
                        <tr class="hover:bg-slate-50/80 transition {{ $item->status === 'baru' ? 'bg-rose-50/25' : '' }}">
                            <td class="px-4 py-3.5 text-slate-500 text-[11px] whitespace-nowrap">
                                <span class="font-bold text-slate-800 block">{{ $item->created_at->format('d M Y') }}</span>
                                <span class="text-slate-400">{{ $item->created_at->format('H:i') }} WIB</span>
                            </td>

                            <td class="px-4 py-3.5">
                                <div class="font-bold text-slate-900 truncate max-w-[200px]" title="{{ $item->nickname }}">
                                    {{ $item->nickname }}
                                </div>
                                <a href="mailto:{{ $item->email }}" class="text-[11px] text-[#007b83] hover:underline truncate block max-w-[200px]" title="{{ $item->email }}">
                                    {{ $item->email }}
                                </a>
                            </td>

                            <td class="px-4 py-3.5 text-slate-600 max-w-md">
                                <p class="line-clamp-2 leading-relaxed">{{ $item->message }}</p>
                                @if($item->admin_reply)
                                    <span class="inline-flex items-center gap-1 mt-1 text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                        ✓ Ada catatan balasan
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                @if($item->status === 'baru')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-rose-100 text-rose-700">
                                        Baru
                                    </span>
                                @elseif($item->status === 'dibaca')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-amber-100 text-amber-800">
                                        Dibaca
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10.5px] font-bold bg-emerald-100 text-emerald-700">
                                        Dibalas
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.inquiries.show', $item) }}"
                                       class="px-3 py-1.5 rounded-xl bg-[#007b83] hover:bg-[#00656c] text-white font-bold text-[11px] transition">
                                        Detail
                                    </a>
                                    <form action="{{ route('admin.inquiries.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Hapus pesan dari {{ addslashes($item->nickname) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] border border-rose-200 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                <p class="text-sm font-bold text-slate-600">Belum ada pesan Hubungi Kami</p>
                                <p class="text-xs mt-1">Pesan dari formulir Hubungi Kami akan muncul di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($inquiries->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/50">
                {{ $inquiries->links() }}
            </div>
        @endif
    </div>

</div>
</x-layouts.admin>
