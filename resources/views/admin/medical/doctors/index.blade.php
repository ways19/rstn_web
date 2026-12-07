<x-layouts.admin title="Manajemen Dokter">
<div class="space-y-6" x-data="{ 
    search: '',
    statusFilter: 'all',
    matches(doc) {
        const q = this.search.toLowerCase().trim();
        const matchesQuery = !q || doc.name.toLowerCase().includes(q) || doc.speciality.toLowerCase().includes(q) || doc.poli.toLowerCase().includes(q);
        const matchesStatus = this.statusFilter === 'all' || (this.statusFilter === 'active' && doc.active) || (this.statusFilter === 'inactive' && !doc.active);
        return matchesQuery && matchesStatus;
    }
}">
    <!-- Info Banner Sinergi SIMRS & CMS -->
    <div class="p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-teal-50 via-cyan-50 to-emerald-50 border border-teal-200/80 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold text-lg shadow-sm flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-800">Profil Dokter & SIMRS</h3>
                <p class="text-xs text-slate-600 mt-0.5">
                    Foto dan gelar yang diatur di sini akan otomatis tampil pada jadwal dokter di website.
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 flex-shrink-0 self-end md:self-center">
            <a href="{{ route('doctors') }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-2 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold rounded-xl border border-slate-200 shadow-xs transition">
                <span>Lihat Jadwal Live</span>
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
            </a>
        </div>
    </div>

    <!-- Toolbar: Search, Filters & Actions -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 select-none">
        <!-- Search & Filter Controls -->
        <div class="flex flex-wrap items-center gap-2.5 flex-grow max-w-2xl select-none">
            <div class="relative flex-grow min-w-[220px]">
                <input type="text" 
                       x-model="search" 
                       placeholder="Cari dokter, gelar, atau poliklinik..." 
                       class="w-full pl-9 pr-4 py-2.5 bg-white rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 focus:border-teal-600 transition shadow-xs select-text">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3 pointer-events-none select-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <button type="button" x-show="search" @click="search = ''" class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600 text-xs font-bold cursor-pointer select-none">✕</button>
            </div>

            <!-- Filter Status -->
            <select x-model="statusFilter" class="px-3 py-2.5 bg-white rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 text-slate-700 shadow-xs cursor-pointer select-none">
                <option value="all">Semua Status</option>
                <option value="active">Tersedia Saja</option>
                <option value="inactive">Tidak Tersedia</option>
            </select>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2.5 flex-shrink-0">
            <!-- Tombol Tarik / Sinkron dari SIMRS -->
            <form action="{{ route('admin.doctors.sync-simrs') }}" method="POST" onsubmit="return confirm('Sinkronkan daftar dokter dari jadwal SIMRS 7 hari ke depan? Spesialisasi, Poliklinik, dan jadwal praktik akan disamakan dengan sistem SIMRS.')">
                @csrf
                <button type="submit" 
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-white text-xs font-bold rounded-xl shadow-xs transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <span>Sinkron dari SIMRS</span>
                </button>
            </form>

            <a href="{{ route('admin.doctors.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold rounded-xl shadow-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Tambah Dokter</span>
            </a>
        </div>
    </div>

    <!-- Doctor Table -->
    <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
            <thead class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-4">Dokter</th>
                    <th class="px-6 py-4">Spesialisasi & Poliklinik</th>
                    <th class="px-6 py-4">Jadwal Praktik</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($doctors as $doc)
                    @php
                        $rawPhoto = $doc->getRawOriginal('photo');
                        $isCustomPhoto = $rawPhoto && !str_contains($rawPhoto, 'ui-avatars.com') && !str_contains($rawPhoto, 'images.unsplash.com');
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition"
                        x-data="{
                            docData: {
                                id: {{ $doc->id }},
                                name: '{{ addslashes($doc->name) }}',
                                speciality: '{{ addslashes($doc->speciality) }}',
                                poli: '{{ addslashes($doc->poli) }}',
                                active: {{ $doc->is_active ? 'true' : 'false' }}
                            }
                        }"
                        x-show="matches(docData)">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-4">
                                <div class="relative shrink-0">
                                    <img src="{{ $doc->photo }}" 
                                         alt="{{ $doc->name }}" 
                                         referrerpolicy="no-referrer" 
                                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($doc->name) }}&background=f0fdfa&color=007b83&size=200&bold=true&font-size=0.38'"
                                         class="w-14 h-14 rounded-2xl object-cover object-top shrink-0 aspect-square border-2 border-slate-100 shadow-xs bg-slate-50">
                                    @if($isCustomPhoto)
                                        <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full bg-emerald-500 border-2 border-white shadow-xs" title="Foto Resmi Terpasang"></span>
                                    @else
                                        <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full bg-amber-400 border-2 border-white shadow-xs" title="Foto Avatar Sementara"></span>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('admin.doctors.edit', $doc) }}" class="font-bold text-slate-900 hover:text-teal-700 transition block text-sm leading-snug">
                                        {{ $doc->name }}
                                    </a>
                                    @if($doc->sub_speciality)
                                        <span class="text-[11px] text-slate-400 block mt-0.5">{{ $doc->sub_speciality }}</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-semibold text-teal-800 block text-xs">{{ $doc->speciality }}</span>
                            <span class="inline-flex items-center gap-1 mt-1 text-[11px] text-slate-600 bg-slate-100 px-2.5 py-0.5 rounded-md font-medium">
                                {{ $doc->poli }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-600 font-medium">
                            {{ $doc->schedule }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('admin.doctors.toggle-status', $doc) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        title="Klik untuk mengubah status (Tersedia / Tidak Tersedia)"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase transition hover:opacity-80 active:scale-95 shadow-2xs {{ $doc->is_active ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-700 border border-rose-200' }}">
                                    <span class="w-2 h-2 rounded-full {{ $doc->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                    <span>{{ $doc->is_active ? 'Tersedia' : 'Tidak Tersedia' }}</span>
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('admin.doctors.edit', $doc) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                <span>Edit</span>
                            </a>
                            <form action="{{ route('admin.doctors.destroy', $doc) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus dokter {{ addslashes($doc->name) }} dari direktori?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</x-layouts.admin>