<x-layouts.admin title="Kelola Tab & Referensi Dinamis">
<div class="space-y-6" x-data="{ 
    createTabModal: false, 
    createJenisModal: false,
    tabNama: '',
    tabSlug: '',
    tabSlugEdited: false,
    jenisNama: '',
    jenisSlug: '',
    jenisSlugEdited: false,
    slugify(text) {
        return text.toString().toLowerCase().trim()
            .replace(/\s+/g, '-')
            .replace(/[^\w\-]+/g, '')
            .replace(/\-\-+/g, '-')
            .replace(/^-+/, '')
            .replace(/-+$/, '');
    }
}">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white tracking-tight">Pengelolaan Tab & Referensi Menu</h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">
                Atur struktur kelompok tab navigasi dan hubungkan langsung ke <strong>Halaman (Pages)</strong> atau tautan custom.
            </p>
        </div>
        <div class="flex items-center space-x-2">
            <button type="button" @click="createJenisModal = true" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 shadow-xs transition">
                + Kelompok Baru
            </button>
            <button type="button" @click="createTabModal = true" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-[#0e9384] hover:bg-[#0b7a6d] shadow-sm transition">
                + Tambah Tab Menu
            </button>
            <a href="{{ route('admin.pages.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold text-teal-700 dark:text-teal-300 bg-teal-50 dark:bg-teal-950/50 border border-teal-200 dark:border-teal-800 hover:bg-teal-100 transition flex items-center space-x-1.5" title="Buka Manajemen Halaman Terpusat">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                <span>Kelola Isi Halaman (Pages)</span>
            </a>
            @if($currentJenis && $currentJenis->slug === 'tentang-rs')
                <a href="{{ route('about', ['tab' => $currentTab?->slug]) }}" target="_blank" class="p-2 rounded-xl text-slate-600 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 shadow-xs transition" title="Lihat di Web Publik">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                </a>
            @endif
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
    <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 rounded-2xl flex items-center gap-3 text-emerald-800 dark:text-emerald-300 text-xs">
        <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span class="font-medium">{{ session('success') }}</span>
    </div>
    @endif

    <!-- Kelompok Referensi Pills (Pilihan Kategori/Group) -->
    <div class="flex items-center space-x-2 overflow-x-auto pb-2 scrollbar-none">
        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider shrink-0 mr-1">Kelompok:</span>
        @foreach($allJenis as $j)
            <a href="{{ route('admin.referensi.index', ['jenis' => $j->slug]) }}" 
               class="px-4 py-2 rounded-2xl text-xs font-bold transition whitespace-nowrap {{ $currentJenis && $currentJenis->id === $j->id ? 'bg-slate-900 text-white dark:bg-teal-500 dark:text-slate-950 shadow-sm' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:bg-slate-50' }}">
                <span>{{ $j->nama }}</span>
                <span class="ml-1 px-1.5 py-0.5 rounded-full text-[10px] {{ $currentJenis && $currentJenis->id === $j->id ? 'bg-white/20 text-white dark:text-slate-950' : 'bg-slate-100 dark:bg-slate-700 text-slate-500' }}">
                    {{ $j->referensi()->count() }}
                </span>
            </a>
        @endforeach
    </div>

    @if(!$currentJenis)
    <div class="bg-white dark:bg-slate-900 rounded-3xl p-12 text-center text-slate-400 border border-slate-200 dark:border-slate-800">
        Belum ada kelompok menu referensi. Klik <strong>"+ Kelompok Baru"</strong> untuk membuat kelompok (misal: Tentang RS, Layanan Unggulan).
    </div>
    @else
    <!-- Layout 2 Kolom: Kiri Daftar Tab, Kanan Detail Pengaturan Tautan -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Left: List of Tabs in this Group -->
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                    <div>
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kelompok Aktif</span>
                        <h2 class="text-sm font-black text-slate-800 dark:text-white">{{ $currentJenis->nama }}</h2>
                    </div>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500">
                        {{ $tabs->count() }} Sub-Tab
                    </span>
                </div>

                <div class="space-y-1.5 mt-3">
                    @forelse($tabs as $tab)
                        <div class="group flex items-center justify-between p-3 rounded-2xl transition {{ $currentTab && $currentTab->id === $tab->id ? 'bg-teal-50 dark:bg-teal-950/60 border border-teal-200 dark:border-teal-800 shadow-xs' : 'hover:bg-slate-50 dark:hover:bg-slate-800/60 border border-transparent' }}">
                            <a href="{{ route('admin.referensi.index', ['jenis' => $currentJenis->slug, 'tab_id' => $tab->id]) }}" class="flex-1 min-w-0 pr-2">
                                <div class="flex items-center space-x-2">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $tab->is_active ? 'bg-teal-500' : 'bg-slate-300' }}"></span>
                                    <span class="text-xs font-bold truncate {{ $currentTab && $currentTab->id === $tab->id ? 'text-[#0e9384] dark:text-teal-400' : 'text-slate-700 dark:text-slate-200' }}">
                                        {{ $tab->nama }}
                                    </span>
                                </div>
                                <div class="flex items-center space-x-1.5 mt-1 text-[10px] text-slate-400">
                                    @if($tab->page)
                                        <span class="text-teal-600 font-medium">📄 Page: {{ Str::limit($tab->page->title, 20) }}</span>
                                    @elseif($tab->link_url)
                                        <span class="text-blue-500 font-medium">🔗 Link: {{ Str::limit($tab->link_url, 20) }}</span>
                                    @else
                                        <span class="text-amber-500">⚠️ Belum ada tautan</span>
                                    @endif
                                </div>
                            </a>

                            <div class="flex items-center space-x-1 shrink-0">
                                <span class="text-[10px] font-mono px-1.5 py-0.5 bg-slate-100 dark:bg-slate-800 text-slate-500 rounded">
                                    #{{ $tab->order }}
                                </span>
                                <form action="{{ route('admin.referensi.destroy', $tab) }}" method="POST" onsubmit="return confirm('Hapus tab ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1 rounded-lg text-slate-300 hover:text-red-500 opacity-0 group-hover:opacity-100 transition" title="Hapus tab">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-xs text-slate-400">
                            Belum ada sub-tab di kelompok ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right: Detail Tautan & Konfigurasi Tab Terpilih -->
        <div class="lg:col-span-8">
            @if($currentTab)
                <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 shadow-sm">
                    <form action="{{ route('admin.referensi.update', $currentTab) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
                            <div>
                                <span class="text-xs font-bold text-[#0e9384] uppercase tracking-wider">Konfigurasi Tab Menu</span>
                                <h2 class="text-lg font-black text-slate-900 dark:text-white mt-0.5">{{ $currentTab->nama }}</h2>
                            </div>
                            <span class="text-xs text-slate-400 font-medium">Terakhir diperbarui: {{ $currentTab->updated_at->format('d M Y, H:i') }}</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" x-data="{ 
                            editNama: @js(old('nama', $currentTab->nama)), 
                            editSlug: @js(old('slug', $currentTab->slug)) 
                        }">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2">Nama Tab Menu *</label>
                                <input type="text" name="nama" x-model="editNama" required 
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-[#0e9384] focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-2">Urutan Tampil *</label>
                                <input type="number" name="order" value="{{ old('order', $currentTab->order) }}" required 
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-[#0e9384] focus:outline-none">
                            </div>

                            <div class="sm:col-span-3">
                                <div class="flex items-center justify-between mb-2">
                                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Slug URL (Pengenal Unik) *</label>
                                    <button type="button" @click="editSlug = slugify(editNama)" class="text-[11px] font-semibold text-[#0e9384] hover:underline flex items-center gap-1 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        Sinkronkan dari Nama
                                    </button>
                                </div>
                                <input type="text" name="slug" x-model="editSlug" required 
                                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 text-xs sm:text-sm font-mono focus:ring-2 focus:ring-[#0e9384] focus:outline-none">
                            </div>
                        </div>

                        <!-- Hubungkan ke Halaman (Pages) -->
                        <div class="bg-teal-50/50 dark:bg-teal-950/20 border border-teal-100 dark:border-teal-900/40 p-5 rounded-2xl space-y-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <div class="w-7 h-7 rounded-lg bg-teal-100 dark:bg-teal-900/60 text-[#0e9384] flex items-center justify-center font-bold">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xs font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wider">Tautkan Konten Halaman (Pages)</h3>
                                        <p class="text-[11px] text-slate-500">Pilih dokumen halaman yang isinya akan ditampilkan saat tab ini diklik.</p>
                                    </div>
                                </div>

                                @if($currentTab->page)
                                    <a href="{{ route('admin.pages.edit', $currentTab->page) }}" target="_blank" class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-teal-700 dark:text-teal-300 bg-white dark:bg-slate-800 border border-teal-200 dark:border-teal-800 hover:bg-teal-50 transition shadow-xs">
                                        <span>✏️ Edit Konten Halaman</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    </a>
                                @endif
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Pilih Halaman Terhubung</label>
                                <select name="page_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-[#0e9384] focus:outline-none">
                                    <option value="">-- Tidak Terhubung ke Halaman (Gunakan Link Eksternal / Kosong) --</option>
                                    @foreach($pages->groupBy('category') as $categoryName => $catPages)
                                        <optgroup label="Kategori: {{ $categoryName ?: 'Umum' }}">
                                            @foreach($catPages as $p)
                                                <option value="{{ $p->id }}" {{ old('page_id', $currentTab->page_id) == $p->id ? 'selected' : '' }}>
                                                    {{ $p->title }} (/{{ $p->slug }})
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1">Atau Tautan URL Kustom (Opsional)</label>
                                <input type="text" name="link_url" value="{{ old('link_url', $currentTab->link_url) }}" placeholder="https://... atau /rute-khusus"
                                       class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 text-xs font-mono focus:ring-2 focus:ring-[#0e9384] focus:outline-none">
                                <p class="text-[10px] text-slate-400 mt-1">Gunakan field ini hanya jika tab diarahkan ke halaman eksternal atau link spesifik.</p>
                            </div>
                        </div>

                        <!-- Preview Konten Halaman Terpilih -->
                        @if($currentTab->page)
                            <div class="border border-slate-200 dark:border-slate-800 rounded-2xl p-4 bg-slate-50 dark:bg-slate-800/50">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Preview Isi Halaman Terhubung:</span>
                                    <span class="text-[10px] px-2 py-0.5 rounded-full {{ $currentTab->page->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                        Status: {{ $currentTab->page->is_active ? 'Aktif' : 'Draft' }}
                                    </span>
                                </div>
                                <div class="prose max-w-none text-xs text-slate-600 dark:text-slate-300 line-clamp-4 overflow-hidden max-h-32">
                                    {!! strip_tags($currentTab->page->content, '<p><b><strong><ul><li>') !!}
                                </div>
                            </div>
                        @endif

                        <div class="flex items-center justify-between pt-4 border-t border-slate-100 dark:border-slate-800">
                            <label class="flex items-center space-x-2 text-xs font-semibold text-slate-700 dark:text-slate-300 cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" {{ $currentTab->is_active ? 'checked' : '' }} class="rounded text-[#0e9384] focus:ring-[#0e9384]">
                                <span>Aktifkan Tab Ini di Tampilan Publik</span>
                            </label>

                            <button type="submit" class="px-6 py-2.5 rounded-xl font-bold text-xs sm:text-sm text-white bg-[#0e9384] hover:bg-[#0b7a6d] shadow-md transition cursor-pointer flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Simpan Tautan Tab</span>
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 p-12 text-center text-slate-400">
                    Pilih tab di sebelah kiri atau klik <strong>"+ Tambah Tab Menu"</strong> untuk menautkan halaman.
                </div>
            @endif
        </div>
    </div>
    @endif

    <!-- MODAL 1: Tambah Tab Baru -->
    <div x-show="createTabModal" 
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4" 
         style="display: none;" 
         @keydown.escape.window="createTabModal = false">
        <div class="bg-white dark:bg-slate-900 w-full max-w-lg rounded-3xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 shadow-2xl relative" @click.away="createTabModal = false">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
                <div>
                    <h3 class="text-base font-black text-slate-900 dark:text-white">Tambah Tab Menu Baru</h3>
                    <p class="text-xs text-slate-500">Kelompok: <strong>{{ $currentJenis?->nama }}</strong></p>
                </div>
                <button type="button" @click="createTabModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form action="{{ route('admin.referensi.store') }}" method="POST" class="space-y-4 mt-4">
                @csrf
                <input type="hidden" name="jenis_referensi_id" value="{{ $currentJenis?->id }}">

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Nama Tab Menu *</label>
                    <input type="text" name="nama" x-model="tabNama" @input="if(!tabSlugEdited) tabSlug = slugify(tabNama)" required placeholder="Contoh: Akreditasi & Sertifikasi" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-[#0e9384]">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Slug URL (Otomatis)</label>
                            <span class="text-[10px] text-teal-600 font-semibold">⚡ Auto-slug</span>
                        </div>
                        <input type="text" name="slug" x-model="tabSlug" @input="tabSlugEdited = true" placeholder="akreditasi-sertifikasi" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-mono focus:ring-2 focus:ring-[#0e9384]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Urutan</label>
                        <input type="number" name="order" value="{{ ($tabs->max('order') ?? 0) + 1 }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-semibold focus:ring-2 focus:ring-[#0e9384]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Tautkan ke Halaman (Pages)</label>
                    <select name="page_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-[#0e9384]">
                        <option value="">-- Pilih Halaman Terhubung --</option>
                        @foreach($pages->groupBy('category') as $categoryName => $catPages)
                            <optgroup label="Kategori: {{ $categoryName ?: 'Umum' }}">
                                @foreach($catPages as $p)
                                    <option value="{{ $p->id }}">{{ $p->title }} (/{{ $p->slug }})</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Atau Tautan URL Kustom (Opsional)</label>
                    <input type="text" name="link_url" placeholder="https://... atau /link-khusus" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-mono focus:ring-2 focus:ring-[#0e9384]">
                </div>

                <div class="flex items-center space-x-2 pt-1">
                    <input type="checkbox" name="is_active" value="1" checked id="tab_active" class="rounded text-[#0e9384]">
                    <label for="tab_active" class="text-xs font-semibold text-slate-700 dark:text-slate-300">Langsung aktifkan tab ini</label>
                </div>

                <div class="pt-4 flex justify-end space-x-3 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="createTabModal = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-[#0e9384] hover:bg-[#0b7a6d] shadow-sm transition">Tambah Tab</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: Tambah Kelompok Baru -->
    <div x-show="createJenisModal" 
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4" 
         style="display: none;" 
         @keydown.escape.window="createJenisModal = false">
        <div class="bg-white dark:bg-slate-900 w-full max-w-md rounded-3xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 shadow-2xl relative" @click.away="createJenisModal = false">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
                <h3 class="text-base font-black text-slate-900 dark:text-white">Tambah Kelompok Menu Baru</h3>
                <button type="button" @click="createJenisModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <form action="{{ route('admin.referensi.jenis.store') }}" method="POST" class="space-y-4 mt-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Nama Kelompok *</label>
                    <input type="text" name="nama" x-model="jenisNama" @input="if(!jenisSlugEdited) jenisSlug = slugify(jenisNama)" required placeholder="Contoh: Layanan Unggulan" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-[#0e9384]">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Slug Kelompok (Otomatis)</label>
                        <span class="text-[10px] text-teal-600 font-semibold">⚡ Auto-slug</span>
                    </div>
                    <input type="text" name="slug" x-model="jenisSlug" @input="jenisSlugEdited = true" placeholder="layanan-unggulan" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-mono focus:ring-2 focus:ring-[#0e9384]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                    <textarea name="deskripsi" rows="2" placeholder="Keterangan kelompok menu ini..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs focus:ring-2 focus:ring-[#0e9384]"></textarea>
                </div>

                <div class="pt-4 flex justify-end space-x-3 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="createJenisModal = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold text-white bg-[#0e9384] hover:bg-[#0b7a6d] shadow-sm transition">Buat Kelompok</button>
                </div>
            </form>
        </div>
    </div>
</div>
</x-layouts.admin>
