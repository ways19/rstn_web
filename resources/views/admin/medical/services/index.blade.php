<x-layouts.admin title="Manajemen Layanan RS">
@php
    $parentServices = $services->whereNull('parent_id');
    $orphanServices = $services->whereNotNull('parent_id')->filter(function($s) use ($services) {
        return !$services->contains('id', $s->parent_id);
    });
    $penawaranCount = $services->where('show_in_slider_penawaran', true)->count();
@endphp

<div class="space-y-4" x-data="{
    activeTab: '{{ request('category', 'semua') }}',
    search: '',
    globalOpen: false
}">
    <!-- Header Simpel: Judul & Tombol Tambah Layanan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-base md:text-lg font-bold text-slate-900 dark:text-white">Layanan & Poliklinik RS</h1>
            <p class="text-xs text-slate-500">Kelola seluruh layanan rawat jalan, rawat inap, IGD, dan penunjang medis yang tampil di web publik.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="px-4 py-2 bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-semibold rounded-xl shadow-xs transition inline-flex items-center gap-1.5 self-start sm:self-auto flex-shrink-0">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Layanan</span>
        </a>
    </div>

    <!-- Filter Tab & Live Search (Wrap Rapi: Semua pill kategori tampil utuh tanpa terpotong) -->
    <div class="flex flex-col xl:flex-row items-stretch xl:items-center justify-between gap-3 pt-1">
        <!-- Kategori Tab (Flex Wrap sehingga Penunjang Medis tidak terpotong) -->
        <div class="flex items-center gap-1.5 flex-wrap text-xs">
            <button type="button" @click="activeTab = 'semua'"
                    :class="activeTab === 'semua' ? 'bg-[#007b83] text-white font-bold shadow-2xs' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 border border-slate-200 dark:border-slate-800'"
                    class="px-2.5 sm:px-3 py-1.5 rounded-lg transition whitespace-nowrap cursor-pointer select-none">
                Semua ({{ $services->count() }})
            </button>
            <button type="button" @click="activeTab = 'penawaran'"
                    :class="activeTab === 'penawaran' ? 'bg-amber-600 text-white font-bold shadow-2xs' : 'bg-white dark:bg-slate-900 text-amber-800 dark:text-amber-400 hover:bg-amber-50/70 border border-amber-300 dark:border-amber-800'"
                    class="px-2.5 sm:px-3 py-1.5 rounded-lg transition whitespace-nowrap cursor-pointer select-none flex items-center gap-1.5">
                <span>🎁 Penawaran Terbaru</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $penawaranCount > 0 ? 'bg-amber-100 text-amber-950 font-bold' : 'bg-slate-100 text-slate-500' }}">
                    {{ $penawaranCount }}
                </span>
            </button>
            <button type="button" @click="activeTab = 'unggulan'"
                    :class="activeTab === 'unggulan' ? 'bg-[#007b83] text-white font-bold shadow-2xs' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 border border-slate-200 dark:border-slate-800'"
                    class="px-2.5 sm:px-3 py-1.5 rounded-lg transition whitespace-nowrap cursor-pointer select-none">
                Layanan Unggulan
            </button>
            <button type="button" @click="activeTab = 'darurat'"
                    :class="activeTab === 'darurat' ? 'bg-[#007b83] text-white font-bold shadow-2xs' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 border border-slate-200 dark:border-slate-800'"
                    class="px-2.5 sm:px-3 py-1.5 rounded-lg transition whitespace-nowrap cursor-pointer select-none">
                Gawat Darurat
            </button>
            <button type="button" @click="activeTab = 'rawat-jalan'"
                    :class="activeTab === 'rawat-jalan' ? 'bg-[#007b83] text-white font-bold shadow-2xs' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 border border-slate-200 dark:border-slate-800'"
                    class="px-2.5 sm:px-3 py-1.5 rounded-lg transition whitespace-nowrap cursor-pointer select-none">
                Rawat Jalan
            </button>
            <button type="button" @click="activeTab = 'rawat-inap'"
                    :class="activeTab === 'rawat-inap' ? 'bg-[#007b83] text-white font-bold shadow-2xs' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 border border-slate-200 dark:border-slate-800'"
                    class="px-2.5 sm:px-3 py-1.5 rounded-lg transition whitespace-nowrap cursor-pointer select-none">
                Rawat Inap
            </button>
            <button type="button" @click="activeTab = 'penunjang'"
                    :class="activeTab === 'penunjang' ? 'bg-[#007b83] text-white font-bold shadow-2xs' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 border border-slate-200 dark:border-slate-800'"
                    class="px-2.5 sm:px-3 py-1.5 rounded-lg transition whitespace-nowrap cursor-pointer select-none">
                Penunjang Medis
            </button>
            <button type="button" @click="activeTab = 'penunjang-non-medis'"
                    :class="activeTab === 'penunjang-non-medis' ? 'bg-[#007b83] text-white font-bold shadow-2xs' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 border border-slate-200 dark:border-slate-800'"
                    class="px-2.5 sm:px-3 py-1.5 rounded-lg transition whitespace-nowrap cursor-pointer select-none">
                Penunjang Non Medis
            </button>
        </div>

        <!-- Search Box -->
        <div class="relative w-full sm:w-64 xl:w-60 shrink-0 self-end sm:self-auto">
            <svg class="w-3.5 h-3.5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text"
                   x-model="search"
                   placeholder="Cari layanan / poli..."
                   class="w-full pl-8 pr-7 py-1.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-lg text-xs text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-[#007b83]">
            <button type="button" x-show="search" @click="search = ''" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-xs text-slate-400 hover:text-slate-600">
                ✕
            </button>
        </div>
    </div>

    <!-- Banner Ringkas Khusus Tab Penawaran Terbaru -->
    <div x-show="activeTab === 'penawaran'" x-transition class="p-3 sm:p-3.5 rounded-xl bg-amber-50/80 border border-amber-200/90 text-amber-950 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-2xs">
        <div class="flex items-center gap-2.5">
            <span class="text-base">🎁</span>
            <p class="text-[11.5px] text-amber-900 leading-relaxed">
                @if($penawaranCount > 0)
                    Menampilkan <strong>{{ $penawaranCount }} penawaran/brosur</strong> yang aktif di Beranda &amp; <strong>/penawaran</strong>. Klik <strong>Edit</strong> pada layanan untuk memperbarui brosur atau mengubah masa promo.
                @else
                    Belum ada penawaran aktif. Klik <strong>Edit</strong> pada layanan lalu centang <em>"Tampilkan di Katalog Penawaran Terbaru"</em>, atau klik tombol di samping untuk membuat baru.
                @endif
            </p>
        </div>
        <a href="{{ route('admin.services.create', ['penawaran' => 1]) }}" class="px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-semibold text-xs shrink-0 transition inline-flex items-center gap-1.5 self-start sm:self-auto shadow-2xs">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>+ Tambah Penawaran</span>
        </a>
    </div>

    <!-- Tabel Layanan (Bersih, Rapi & Rata) -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden shadow-sm">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200 dark:border-slate-800">
                <tr>
                    <th class="py-3.5 px-4">Layanan</th>
                    <th class="py-3.5 px-4">Kategori</th>
                    <th class="py-3.5 px-4 text-center">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>

            @forelse($parentServices as $svc)
                @php
                    $childrenCount = $svc->children->count();
                    $childTitles = strtolower($svc->children->pluck('title')->implode(' ') . ' ' . $svc->children->pluck('tag')->implode(' '));
                    $isRawatInap = ($svc->slug === 'rawat-inap' || $svc->category === 'rawat-inap');
                    $subLabel = $isRawatInap ? 'Ruangan' : 'Poli';
                    $hasPenawaranChild = $svc->children->where('show_in_slider_penawaran', true)->count() > 0;
                    $isSelfPenawaran = (bool)$svc->show_in_slider_penawaran;
                    $isPenawaran = $isSelfPenawaran || $hasPenawaranChild;
                @endphp
                <tbody x-data="{
                            open: false,
                            cat: '{{ $svc->category }}',
                            title: '{{ strtolower(addslashes($svc->title)) }}',
                            tag: '{{ strtolower(addslashes($svc->tag ?? '')) }}',
                            slug: '{{ strtolower(addslashes($svc->slug)) }}',
                            childTexts: '{{ addslashes($childTitles) }}',
                            isPenawaran: {{ $isPenawaran ? 'true' : 'false' }},
                            hasPenawaranChild: {{ $hasPenawaranChild ? 'true' : 'false' }}
                        }"
                        x-init="$watch('activeTab', val => { if (val === 'penawaran' && hasPenawaranChild) open = true; })"
                        x-show="(activeTab === 'semua' || (activeTab === 'penawaran' ? isPenawaran : activeTab === cat)) && (search === '' || title.includes(search.toLowerCase()) || slug.includes(search.toLowerCase()) || tag.includes(search.toLowerCase()) || childTexts.includes(search.toLowerCase()))"
                        class="divide-y divide-slate-100 dark:divide-slate-800 border-b border-slate-100 dark:border-slate-800 transition">
                    
                    <!-- BARIS UTAMA -->
                    <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition">
                        <!-- Layanan: Foto + Nama + Tombol Sub jika ada -->
                        <td class="py-3 px-4">
                            <div class="flex items-center space-x-3">
                                @php
                                    $thumb = $svc->image_card ?: ($svc->image ?: ($svc->image_360 ?: null));
                                @endphp
                                @if($thumb)
                                    <img src="{{ $thumb }}" alt="{{ $svc->title }}" class="w-9 h-9 rounded-lg object-cover flex-shrink-0 border border-slate-200 dark:border-slate-700">
                                @else
                                    <div class="w-9 h-9 rounded-lg bg-teal-50 dark:bg-teal-950/60 border border-teal-200 dark:border-teal-800 text-[#007b83] flex items-center justify-center font-bold text-xs shrink-0">
                                        {{ mb_substr($svc->title, 0, 1) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-bold text-slate-900 dark:text-white text-xs">{{ $svc->title }}</span>
                                        @if($svc->show_in_slider_penawaran)
                                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200" title="Tampil di Slider Penawaran Terbaru">
                                                🎁 Penawaran
                                            </span>
                                        @endif
                                        @if($childrenCount > 0)
                                            @php
                                                $isRanap = ($svc->slug === 'rawat-inap' || $svc->category === 'rawat-inap');
                                                $childLabel = $isRanap ? 'Ruangan' : ($svc->category === 'rawat-jalan' ? 'Poli' : 'Sub-Layanan');
                                            @endphp
                                            <button type="button" @click="open = !open"
                                                    class="px-2 py-0.5 rounded text-[10.5px] font-semibold bg-teal-50 hover:bg-teal-100 text-[#007b83] border border-teal-200 transition cursor-pointer flex items-center gap-1">
                                                <span>{{ $childrenCount }} {{ $childLabel }}</span>
                                                <span class="text-[8px]" x-text="open ? '▲' : '▼'"></span>
                                            </button>
                                        @endif
                                    </div>
                                    <span class="text-[11px] text-slate-400 font-mono">/layanan/{{ $svc->slug }}</span>
                                </div>
                            </div>
                        </td>

                        <!-- Kategori -->
                        <td class="py-3 px-4 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                                {{ $svc->category }}
                            </span>
                        </td>

                        <!-- Status -->
                        <td class="py-3 px-4 text-center whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $svc->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                {{ $svc->is_active ? 'Aktif' : 'Non-aktif' }}
                            </span>
                        </td>

                        <!-- Aksi (Rata & Bersih) -->
                        <td class="py-3 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('admin.services.edit', $svc) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white dark:bg-teal-900/30 dark:text-teal-300 dark:border-teal-800 dark:hover:bg-[#007b83] dark:hover:text-white text-xs font-bold shadow-2xs transition">Edit</a>
                                <form action="{{ route('admin.services.destroy', $svc) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus layanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:border-rose-600 hover:text-white dark:bg-rose-900/30 dark:text-rose-300 dark:border-rose-800 dark:hover:bg-rose-600 dark:hover:text-white text-xs font-bold shadow-2xs transition cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- ACCORDION DAFTAR SUB-POLI / SUB-RUANGAN / SUB-LAYANAN -->
                    @if($childrenCount > 0)
                        <tr x-show="open || (search !== '' && childTexts.includes(search.toLowerCase()))" 
                            x-transition
                            class="bg-slate-50/70 dark:bg-slate-950/40">
                            <td colspan="4" class="py-3 px-6">
                                <div class="pl-8 border-l-2 border-l-[#007b83] space-y-2">
                                    <div class="flex items-center justify-between text-xs pb-1 border-b border-slate-200 dark:border-slate-800">
                                        <span class="font-bold text-slate-700 dark:text-slate-300">
                                            Daftar {{ $isRanap ? 'Ruangan Rawat Inap' : 'Sub-Layanan' }} di bawah {{ $svc->title }} ({{ $childrenCount }} {{ $childLabel }})
                                        </span>
                                        <a href="{{ route('admin.services.create', ['parent_id' => $svc->id, 'category' => $svc->category]) }}"
                                           class="px-2.5 py-1 text-[11px] bg-[#007b83] hover:bg-[#005b64] text-white font-bold rounded-lg transition">
                                            + Tambah {{ $isRanap ? 'Ruangan' : 'Poli' }} Baru
                                        </a>
                                    </div>

                                    <!-- Grid Sub-Layanan -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2 pt-1">
                                        @foreach($svc->children as $child)
                                            @php
                                                $childTitleLower = strtolower(addslashes($child->title));
                                                $childTagLower = strtolower(addslashes($child->tag ?? ''));
                                                $childSlugLower = strtolower(addslashes($child->slug));
                                                $childIsPenawaran = (bool)$child->show_in_slider_penawaran;
                                            @endphp
                                            <div x-show="(activeTab !== 'penawaran' || {{ $childIsPenawaran ? 'true' : 'false' }}) && (search === '' || '{{ $childTitleLower }}'.includes(search.toLowerCase()) || '{{ $childTagLower }}'.includes(search.toLowerCase()) || '{{ $childSlugLower }}'.includes(search.toLowerCase()))"
                                                 class="flex items-center justify-between p-2.5 bg-white dark:bg-slate-900 rounded-xl border {{ $childIsPenawaran ? 'border-amber-300 dark:border-amber-700 bg-amber-50/20' : 'border-slate-200 dark:border-slate-800' }} text-xs">
                                                <div class="min-w-0 pr-2">
                                                    <div class="font-bold text-slate-900 dark:text-white truncate flex items-center gap-1.5">
                                                        <span class="truncate">{{ $child->title }}</span>
                                                        @if($childIsPenawaran)
                                                            <span class="text-[9.5px] font-bold text-amber-800 bg-amber-100 border border-amber-200 px-1 py-0.2 rounded shrink-0">🎁 Penawaran</span>
                                                        @endif
                                                    </div>
                                                    <div class="text-[10px] text-slate-400 font-mono truncate">/layanan/{{ $child->slug }}</div>
                                                </div>
                                                <div class="flex items-center gap-1.5 flex-shrink-0 text-[11px]">
                                                    <a href="{{ route('admin.services.edit', $child) }}" class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white font-bold shadow-2xs transition">Edit</a>
                                                    <form action="{{ route('admin.services.destroy', $child) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus {{ addslashes($child->title) }}?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:border-rose-600 hover:text-white font-bold shadow-2xs transition cursor-pointer">Hapus</button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            @empty
                <tbody>
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-400">
                            Tidak ada layanan yang ditemukan.
                        </td>
                    </tr>
                </tbody>
            @endforelse

            <!-- Orphan fallback jika ada -->
            @if($orphanServices->isNotEmpty())
                <tbody class="border-t-2 border-amber-300 bg-amber-50/20">
                    @foreach($orphanServices as $orphan)
                        <tr>
                            <td class="py-3 px-4 font-bold text-slate-800">{{ $orphan->title }}</td>
                            <td class="py-3 px-4 uppercase text-[10px]">{{ $orphan->category }}</td>
                            <td class="py-3 px-4">{{ $orphan->tag }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $orphan->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                    {{ $orphan->is_active ? 'Aktif' : 'Non-aktif' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.services.edit', $orphan) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white text-xs font-bold shadow-2xs transition">Edit</a>
                                    <form action="{{ route('admin.services.destroy', $orphan) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:border-rose-600 hover:text-white text-xs font-bold shadow-2xs transition cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            @endif
        </table>
    </div>
</div>
</x-layouts.admin>
