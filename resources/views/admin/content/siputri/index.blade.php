<x-layouts.admin title="SI PUTRI (Arsip Digital)">
    <div class="space-y-6">
        <!-- Header & Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">Manajemen SI PUTRI (Arsip Digital)</h2>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('siputri.index') }}" target="_blank"
                   class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:border-[#007b83] hover:text-[#007b83] text-xs font-semibold shadow-2xs transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                    </svg>
                    <span>Lihat di Web</span>
                </a>
                @if($activeTab === 'arsip')
                    <a href="{{ route('admin.siputri.create') }}"
                       class="inline-flex items-center gap-1.5 h-9 px-4 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition">
                        <span>+ Tambah Arsip</span>
                    </a>
                @endif
            </div>
        </div>

        <!-- Tabs Navigasi -->
        <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 dark:border-slate-800 pb-3">
            <a href="{{ route('admin.siputri.index', ['tab' => 'arsip']) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition {{ $activeTab === 'arsip' ? 'bg-[#007b83] text-white shadow-xs' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:border-[#007b83]' }}">
                <span>Daftar Arsip</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $activeTab === 'arsip' ? 'bg-white/20 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-500' }}">
                    {{ $archives->total() }}
                </span>
            </a>

            <a href="{{ route('admin.siputri.index', ['tab' => 'survei']) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition {{ $activeTab === 'survei' ? 'bg-[#007b83] text-white shadow-xs' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:border-[#007b83]' }}">
                <span>Rekap Survei &amp; Penilaian</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $activeTab === 'survei' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">
                    {{ $surveyStats['total'] }}
                </span>
            </a>
        </div>

        @if(session('success'))
            <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        {{-- TAB 1: DAFTAR ARSIP --}}
        @if($activeTab === 'arsip')
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-2xs">
                <form action="{{ route('admin.siputri.index') }}" method="GET" class="flex flex-col md:flex-row gap-3">
                    <input type="hidden" name="tab" value="arsip">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari judul, nomor dokumen, unit..."
                        class="flex-1 h-9 px-3.5 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:border-[#007b83]"
                    >
                    <select name="kategori" onchange="this.form.submit()"
                            class="h-9 px-3 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" @selected($selectedCategory === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                    <select name="tahun" onchange="this.form.submit()"
                            class="h-9 px-3 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200">
                        <option value="">Semua Tahun</option>
                        @foreach($years as $yr)
                            <option value="{{ $yr }}" @selected((string) $selectedYear === (string) $yr)>{{ $yr }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="h-9 px-4 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold transition cursor-pointer">
                        Filter
                    </button>
                    @if($search !== '' || $selectedCategory !== '' || $selectedYear !== '')
                        <a href="{{ route('admin.siputri.index') }}" class="inline-flex items-center justify-center h-9 px-3 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 dark:bg-slate-800/70 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100 dark:border-slate-800">
                                <th class="px-5 py-3.5">Dokumen</th>
                                <th class="px-5 py-3.5">Kategori</th>
                                <th class="px-5 py-3.5 text-center">Tahun</th>
                                <th class="px-5 py-3.5 text-center">Berkas</th>
                                <th class="px-5 py-3.5 text-center">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                            @forelse($archives as $archive)
                                <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition">
                                    <td class="px-5 py-3.5">
                                        <div class="font-bold text-slate-900 dark:text-white text-[13px]">{{ $archive->title }}</div>
                                        <div class="text-[11px] text-slate-400 mt-0.5 flex flex-wrap gap-x-3">
                                            @if($archive->document_number)
                                                <span>No. {{ $archive->document_number }}</span>
                                            @endif
                                            @if($archive->unit)
                                                <span>Unit: {{ $archive->unit }}</span>
                                            @endif
                                            <span>Dilihat: {{ $archive->views }} • Unduh: {{ $archive->downloads }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold text-[#007b83] border" style="background-color: rgba(0, 123, 131, 0.08); border-color: rgba(0, 123, 131, 0.25);">
                                            {{ $archive->category }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-center font-semibold text-slate-700 dark:text-slate-200">
                                        {{ $archive->year ?: '-' }}
                                    </td>
                                    <td class="px-5 py-3.5 text-center">
                                        @if($archive->hasLocalFile())
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-sky-50 text-sky-700 border border-sky-200">File Upload</span>
                                        @elseif($archive->external_url)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">Link URL</span>
                                        @else
                                            <span class="text-slate-400 italic">Kosong</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-center">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $archive->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $archive->is_active ? 'Aktif' : 'Draft' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('admin.siputri.edit', $archive) }}"
                                               class="px-3 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:text-white font-bold transition">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.siputri.destroy', $archive) }}" method="POST"
                                                  onsubmit="return confirm('Hapus dokumen arsip ini secara permanen?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white font-bold transition cursor-pointer">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                        Belum ada dokumen arsip SI PUTRI. Klik <strong>+ Tambah Arsip</strong> untuk mulai menambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($archives->hasPages())
                    <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-800">
                        {{ $archives->links() }}
                    </div>
                @endif
            </div>

        {{-- TAB 2: REKAP SURVEI & PENILAIAN --}}
        @elseif($activeTab === 'survei')
            <!-- Ringkasan Skor -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3.5">
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-2xs">
                    <div class="text-[11px] font-semibold text-slate-500">Total Responden</div>
                    <div class="text-2xl font-extrabold text-slate-900 dark:text-white mt-1">{{ number_format($surveyStats['total']) }}</div>
                </div>
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-amber-200/80 dark:border-amber-900/50 p-4 shadow-2xs">
                    <div class="text-[11px] font-semibold text-amber-700 dark:text-amber-400">Rata-rata Bintang</div>
                    <div class="text-2xl font-extrabold text-amber-600 mt-1">★ {{ number_format($surveyStats['rating'], 2) }}</div>
                </div>
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-2xs">
                    <div class="text-[11px] font-semibold text-slate-500">Kemudahan Akses</div>
                    <div class="text-2xl font-extrabold text-[#007b83] mt-1">{{ number_format($surveyStats['ease_of_access'], 2) }} <span class="text-xs font-normal text-slate-400">/5</span></div>
                </div>
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-2xs">
                    <div class="text-[11px] font-semibold text-slate-500">Kelengkapan Arsip</div>
                    <div class="text-2xl font-extrabold text-[#007b83] mt-1">{{ number_format($surveyStats['completeness'], 2) }} <span class="text-xs font-normal text-slate-400">/5</span></div>
                </div>
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-2xs">
                    <div class="text-[11px] font-semibold text-slate-500">Kecepatan Baca/Unduh</div>
                    <div class="text-2xl font-extrabold text-[#007b83] mt-1">{{ number_format($surveyStats['speed'], 2) }} <span class="text-xs font-normal text-slate-400">/5</span></div>
                </div>
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-4 shadow-2xs">
                    <div class="text-[11px] font-semibold text-slate-500">Tampilan &amp; Kejelasan</div>
                    <div class="text-2xl font-extrabold text-[#007b83] mt-1">{{ number_format($surveyStats['clarity'], 2) }} <span class="text-xs font-normal text-slate-400">/5</span></div>
                </div>
            </div>

            <!-- Tabel Responden -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 dark:bg-slate-800/70 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100 dark:border-slate-800">
                                <th class="px-5 py-3.5">Responden &amp; Waktu</th>
                                <th class="px-5 py-3.5 text-center">Rating</th>
                                <th class="px-5 py-3.5">Skor Indikator</th>
                                <th class="px-5 py-3.5">Saran &amp; Masukan</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                            @forelse($surveys as $sv)
                                <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition">
                                    <td class="px-5 py-3.5">
                                        <div class="font-bold text-slate-900 dark:text-white">{{ $sv->name ?: 'Anonim' }}</div>
                                        @if($sv->unit)
                                            <div class="text-[11px] text-slate-500">{{ $sv->unit }}</div>
                                        @endif
                                        <div class="text-[10px] text-slate-400 mt-0.5">{{ $sv->created_at?->format('d/m/Y H:i') }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 font-bold">
                                            ★ {{ $sv->rating }}/5
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <div class="flex flex-wrap gap-1.5 text-[10px]">
                                            <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">Akses: <strong>{{ $sv->ease_of_access }}</strong></span>
                                            <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">Lengkap: <strong>{{ $sv->completeness }}</strong></span>
                                            <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">Cepat: <strong>{{ $sv->speed }}</strong></span>
                                            <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300">Tampilan: <strong>{{ $sv->clarity }}</strong></span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 max-w-xs">
                                        <p class="text-slate-600 dark:text-slate-300 leading-relaxed">{{ $sv->feedback ?: '-' }}</p>
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <form action="{{ route('admin.siputri.surveys.destroy', $sv) }}" method="POST"
                                              onsubmit="return confirm('Hapus data survei ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white font-bold transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                        Belum ada responden yang mengisi Survei &amp; Penilaian SI PUTRI.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($surveys, 'hasPages') && $surveys->hasPages())
                    <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-800">
                        {{ $surveys->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
</x-layouts.admin>
