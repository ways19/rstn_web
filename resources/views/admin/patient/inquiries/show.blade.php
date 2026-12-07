<x-layouts.admin title="Detail Pesan Hubungi Kami">
<div class="space-y-6 max-w-4xl">

    <!-- Header & Tombol Kembali -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <a href="{{ route('admin.inquiries.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-[#007b83] transition mb-1">
                <span>&larr;</span>
                <span>Kembali ke Daftar Hubungi Kami</span>
            </a>
            <h1 class="text-base sm:text-lg font-bold text-slate-900">Detail Pesan dari {{ $inquiry->nickname }}</h1>
        </div>

        <div class="flex items-center gap-2">
            <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus pesan ini secara permanen?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs border border-rose-200 transition cursor-pointer">
                    Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- Kartu Detail Pesan Pengirim -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-0.5">
                <div class="text-sm font-black text-slate-900">{{ $inquiry->nickname }}</div>
                <div class="text-xs text-slate-500 flex flex-wrap items-center gap-x-3 gap-y-1">
                    <a href="mailto:{{ $inquiry->email }}" class="text-[#007b83] font-semibold hover:underline">{{ $inquiry->email }}</a>
                    <span>&bull;</span>
                    <span>Dikirim {{ $inquiry->created_at->format('d M Y, H:i') }} WIB</span>
                    @if($inquiry->ip_address)
                        <span>&bull;</span>
                        <span class="font-mono text-[11px] text-slate-400">IP: {{ $inquiry->ip_address }}</span>
                    @endif
                </div>
            </div>

            <div>
                @if($inquiry->status === 'baru')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">Baru</span>
                @elseif($inquiry->status === 'dibaca')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Dibaca</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Dibalas</span>
                @endif
            </div>
        </div>

        <div class="p-6 space-y-2">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Isi Pesan</span>
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 text-sm text-slate-800 leading-relaxed whitespace-pre-line">{{ $inquiry->message }}</div>
        </div>
    </div>

    <!-- Form Tindak Lanjut & Catatan Balasan Admin -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-5">
        <div class="border-b border-slate-100 pb-3">
            <h2 class="text-sm sm:text-base font-bold text-slate-900">Status &amp; Catatan Balasan Admin</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui status penanganan atau simpan arsip balasan yang telah dikirim ke email pengirim.</p>
        </div>

        <form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')

            <div class="space-y-1.5">
                <label for="status" class="block text-xs font-bold text-slate-700">Status Pesan</label>
                <select id="status" name="status"
                        class="w-full sm:w-64 px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#007b83]">
                    <option value="baru" @selected(old('status', $inquiry->status) === 'baru')>Baru (Belum Dibaca)</option>
                    <option value="dibaca" @selected(old('status', $inquiry->status) === 'dibaca')>Dibaca (Dalam Tindak Lanjut)</option>
                    <option value="dibalas" @selected(old('status', $inquiry->status) === 'dibalas')>Dibalas (Selesai)</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label for="admin_reply" class="block text-xs font-bold text-slate-700">Catatan / Isi Balasan Admin</label>
                <textarea id="admin_reply" name="admin_reply" rows="5"
                          placeholder="Tulis catatan tindak lanjut atau salinan balasan yang dikirimkan ke pengirim..."
                          class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:bg-white transition">{{ old('admin_reply', $inquiry->admin_reply) }}</textarea>
            </div>

            @if($inquiry->replied_at)
                <p class="text-[11px] text-slate-400">
                    Terakhir dibalas pada <strong class="text-slate-600">{{ $inquiry->replied_at->format('d M Y, H:i') }} WIB</strong>
                    @if($inquiry->replier)
                        oleh <strong class="text-slate-600">{{ $inquiry->replier->name }}</strong>
                    @endif
                </p>
            @endif

            <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-t border-slate-100">
                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <input type="checkbox" name="send_email" value="1" checked
                           class="w-4 h-4 rounded text-[#007b83] focus:ring-[#007b83]">
                    <span class="text-xs font-semibold text-slate-700">
                        Kirim balasan otomatis ke email <strong class="text-[#007b83]">{{ $inquiry->email }}</strong>
                    </span>
                </label>

                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#00656c] text-white text-xs sm:text-sm font-bold shadow-xs transition cursor-pointer shrink-0">
                    Simpan &amp; Kirim Balasan
                </button>
            </div>
        </form>
    </div>

</div>
</x-layouts.admin>
