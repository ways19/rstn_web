<x-layouts.admin title="Penawaran & Brosur Pelayanan">
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-slate-900">Katalog Penawaran & Brosur</h2>
            <p class="text-xs text-slate-500">Kelola brosur penawaran promo dan paket layanan yang tampil di slider beranda dan halaman katalog.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('offers.index') }}" target="_blank" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition flex items-center gap-1.5">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                <span>Lihat di Web</span>
            </a>
            <a href="{{ route('admin.services.create', ['penawaran' => 1]) }}" class="px-4 py-2 bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-1.5">
                <span>+ Tambah Penawaran</span>
            </a>
        </div>
    </div>

    <!-- Integrasi Master Layanan Info Box -->
    <div class="p-4 rounded-2xl bg-teal-50/70 border border-teal-200 text-teal-900 text-xs flex items-center justify-between gap-3 shadow-2xs">
        <div class="flex items-center gap-2.5">
            <span class="text-lg">💡</span>
            <div>
                <p class="font-bold">Form Terpadu Satu Pintu:</p>
                <p class="text-[11px] text-teal-700 mt-0.5">Penawaran terbaru kini terintegrasi langsung dengan menu <strong>Tambah &amp; Edit Layanan</strong>. Cukup centang opsi <em>"Tampilkan di Katalog Penawaran Terbaru"</em> pada layanan yang ingin dipromosikan.</p>
            </div>
        </div>
        <a href="{{ route('admin.offers.create') }}" class="px-3 py-1.5 rounded-xl border border-teal-300 bg-white hover:bg-teal-50 text-teal-800 font-bold text-[11px] shrink-0 transition">
            Hubungkan Layanan Lain &rarr;
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
            <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4">Brosur</th>
                    <th class="px-6 py-4">Badge / Tag</th>
                    <th class="px-6 py-4">Tombol CTA</th>
                    <th class="px-6 py-4">Urutan</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($offers as $offer)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 flex items-center space-x-3">
                            <img src="{{ $offer->image_url }}" alt="{{ $offer->title }}" class="w-14 h-14 rounded-xl object-cover border border-slate-200 shrink-0">
                            <div>
                                <span class="font-bold text-slate-900 block">{{ $offer->title }}</span>
                                <span class="text-slate-400 text-[11px] block mt-0.5">{{ Str::limit($offer->excerpt ?: $offer->description, 50) }}</span>
                                @if($offer->service)
                                    <div class="mt-1">
                                        <a href="{{ route('admin.services.edit', $offer->service_id) }}" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-teal-50 text-[#007b83] hover:bg-teal-100 border border-teal-200 transition">
                                            <span>🔗 Layanan: {{ $offer->service->title }}</span>
                                            <span>&rarr;</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($offer->badge)
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-teal-50 text-teal-700 border border-teal-200">
                                    {{ $offer->badge }}
                                </span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-teal-800 font-bold">{{ $offer->cta_text ?: 'Selengkapnya' }}</td>
                        <td class="px-6 py-4 font-bold text-slate-600">{{ $offer->order }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $offer->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                {{ $offer->is_active ? 'Aktif' : 'Non-aktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('offers.show', $offer->slug) }}" target="_blank" class="inline-flex items-center justify-center px-2.5 py-1.5 rounded-lg border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-200 text-xs font-semibold shadow-2xs transition">Pratinjau</a>
                                @if($offer->service_id)
                                    <a href="{{ route('admin.services.edit', $offer->service_id) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white text-xs font-bold shadow-2xs transition">Edit (Layanan)</a>
                                @else
                                    <a href="{{ route('admin.offers.edit', $offer) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white text-xs font-bold shadow-2xs transition">Edit</a>
                                @endif
                                <form action="{{ route('admin.offers.destroy', $offer) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus penawaran brosur ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:border-rose-600 hover:text-white text-xs font-bold shadow-2xs transition cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                            Belum ada penawaran atau brosur yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $offers->links() }}
    </div>
</div>
</x-layouts.admin>