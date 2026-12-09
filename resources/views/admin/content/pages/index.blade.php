@php
    $currentTab = in_array(request('tab'), ['pages', 'sections', 'documents'])
        ? request('tab')
        : 'pages';

    $pageTitle = match ($currentTab) {
        'sections' => 'Kelola Informasi Publik (PPID)',
        'documents' => 'Manajemen Dokumen PPID',
        default => 'Manajemen Halaman (Pages)',
    };
@endphp

<x-layouts.admin :title="$pageTitle">
    <div class="space-y-6">

        {{-- HALAMAN 1: DAFTAR HALAMAN (PAGES) --}}
        @if ($currentTab === 'pages')
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p id="pageSearchResult" class="min-w-0 flex-1 text-xs text-slate-500">
                    Kelola seluruh konten halaman statis, informasi publik, diklat, PPID, dan aduan ({{ $pages->count() + 2 + (auth()->user()->can('manage_settings') ? 1 : 0) }} halaman).
                </p>

                <div class="flex shrink-0 flex-nowrap items-center gap-2">
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400">
                            🔍
                        </span>
                        <input
                            id="pageSearch"
                            type="text"
                            placeholder="Cari judul atau slug..."
                            class="h-9 w-44 xl:w-52 rounded-xl border border-slate-200 bg-white pl-8 pr-3 text-xs text-slate-700 shadow-xs outline-none transition focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/10"
                        >
                    </div>

                    <select
                        id="pageCategory"
                        class="h-9 shrink-0 rounded-xl border border-slate-200 bg-white px-3 text-xs text-slate-700 shadow-xs outline-none transition focus:border-[#007b83] focus:ring-2 focus:ring-[#007b83]/10"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach($pages->pluck('category')->push('Informasi')->push('Berita')->filter()->unique()->sort() as $category)
                            <option value="{{ strtolower(trim($category)) }}">
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>

                    <button
                        id="clearPageSearch"
                        type="button"
                        class="hidden shrink-0 whitespace-nowrap text-xs font-bold text-[#007b83] hover:underline cursor-pointer"
                    >
                        Reset
                    </button>

                    <a
                        href="{{ route('admin.pages.create') }}"
                        class="inline-flex h-9 shrink-0 items-center whitespace-nowrap rounded-xl bg-[#007b83] px-3.5 text-xs font-bold text-white shadow transition hover:bg-[#005b64]"
                    >
                        + Tambah Halaman
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Judul Halaman</th>
                                <th class="px-6 py-4">Kategori</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="pageTableBody" class="divide-y divide-slate-50">
                            {{-- BARIS UTAMA / URUTAN PERTAMA: PROFIL & TENTANG RUMAH SAKIT --}}
                            <tr class="page-row hover:bg-slate-50 transition"
                                data-title="tentang rsud r.a.a. tjokronegoro profil rumah sakit"
                                data-slug="tentang-kami"
                                data-category="profil">
                                <td class="px-6 py-4">
                                    <span class="font-bold text-slate-900 block">Tentang RSUD R.A.A. Tjokronegoro</span>
                                    <span class="text-[11px] text-slate-400">/tentang-kami</span>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-700">
                                        Profil RS
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('about') }}"
                                            target="_blank"
                                            title="Pratinjau Halaman"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 hover:bg-sky-50 hover:border-sky-300 hover:text-sky-700 text-xs font-semibold shadow-2xs transition"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                            </svg>
                                            <span>Pratinjau</span>
                                        </a>

                                        <a
                                            href="{{ route('admin.about.index') }}"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white text-xs font-bold shadow-2xs transition"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                            <span>Edit</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            {{-- BARIS MANAJEMEN BERITA RS --}}
                            <tr class="page-row hover:bg-slate-50 transition"
                                data-title="berita rumah sakit manajemen berita rs warta siaran pers"
                                data-slug="berita"
                                data-category="berita">
                                <td class="px-6 py-4">
                                    <span class="font-bold text-slate-900 block">Berita Rumah Sakit</span>
                                    <span class="text-[11px] text-slate-400">/berita</span>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-700">
                                        Berita
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('news') }}"
                                            target="_blank"
                                            title="Pratinjau Halaman"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 hover:bg-sky-50 hover:border-sky-300 hover:text-sky-700 text-xs font-semibold shadow-2xs transition"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                            </svg>
                                            <span>Pratinjau</span>
                                        </a>

                                        <a
                                            href="{{ route('admin.posts.index') }}"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white text-xs font-bold shadow-2xs transition"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                            <span>Edit</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            @php
                                $lastInformasiId = $pages->filter(fn ($p) => strtolower(trim((string) $p->category)) === 'informasi')->last()?->id;
                                $zonaRendered = false;
                            @endphp

                            @forelse($pages as $page)
                                @php
                                    $previewUrl = match($page->slug) {
                                        'profil-ppid' => route('ppid.profile'),
                                        'sk-tim-ppid' => route('ppid.profile.team'),
                                        'struktur-ppid' => route('ppid.profile.structure'),
                                        'tugas-fungsi-ppid' => route('ppid.profile.duties'),
                                        'maklumat-pelayanan-informasi' => route('ppid.profile.statement'),
                                        'informasi-berkala' => route('ppid.information.periodic'),
                                        'informasi-serta-merta' => route('ppid.information.immediate'),
                                        'informasi-setiap-saat' => route('ppid.information.anytime'),
                                        'informasi-dikecualikan' => route('ppid.information.excluded'),
                                        'permintaan-informasi' => route('ppid.request.information'),
                                        'pengajuan-keberatan' => route('ppid.request.objection'),
                                        'lacak-permohonan' => route('ppid.request.track'),
                                        'statistik-permohonan-informasi' => route('ppid.request.statistics'),
                                        'rujukan-gawat-darurat' => route('information.emergency-referral'),
                                        'alur-pendaftaran' => route('information.registration-flow'),
                                        'tata-tertib-jam-berkunjung' => route('information.visiting-rules'),
                                        'faq' => route('information.faq'),
                                        'indikator-mutu' => route('information.quality-indicators'),
                                        'diklat' => route('information.training'),
                                        'pendidikan-pelatihan' => route('information.education'),
                                        'fasilitas' => route('information.facilities'),
                                        'akreditasi' => route('information.accreditation'),
                                        'dokumentasi' => route('information.documentation'),
                                        'pengaduan-online-pasien' => route('aduan.pengaduan.online.pasien'),
                                        'lapor-benturan-kepentingan' => route('aduan.lapor.benturan.kepentingan'),
                                        'whistle-blowing-system' => route('aduan.whistle.blowing.system'),
                                        'unit-pengendalian-gratifikasi' => route('aduan.upg'),
                                        'media/edukasi-kesehatan', 'edukasi-kesehatan' => route('media.education'),
                                        'media/galeri', 'galeri-foto-video' => route('media.gallery'),
                                        'media/perpustakaan', 'perpustakaan' => route('media.library'),
                                        default => route('pages.show', $page->slug),
                                    };
                                    $isCustomPage = $previewUrl === route('pages.show', $page->slug);
                                    $previewPath = parse_url($previewUrl, PHP_URL_PATH) ?: ('/' . ltrim($page->slug, '/'));
                                    $editUrl = match($page->slug) {
                                        'media/edukasi-kesehatan' => route('admin.media.education'),
                                        'media/galeri' => route('admin.media.gallery'),
                                        'media/perpustakaan' => route('admin.media.library'),
                                        default => route('admin.pages.edit', $page),
                                    };
                                @endphp
                                <tr
                                    class="page-row hover:bg-slate-50 transition"
                                    data-title="{{ strtolower($page->title) }}"
                                    data-slug="{{ strtolower($page->slug . ' ' . $previewPath) }}"
                                    data-category="{{ strtolower(trim($page->category)) }}"
                                >
                                    <td class="px-6 py-4">
                                        <span class="font-bold text-slate-900 block">{{ $page->title }}</span>
                                        <span class="text-[11px] text-slate-400">{{ $previewPath }}</span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-700">
                                            {{ $page->category ?: 'Umum' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $page->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $page->is_active ? 'Aktif' : 'Non-aktif' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <a
                                                href="{{ $previewUrl }}"
                                                target="_blank"
                                                title="Pratinjau Halaman"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 hover:bg-sky-50 hover:border-sky-300 hover:text-sky-700 text-xs font-semibold shadow-2xs transition"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                                </svg>
                                                <span>Pratinjau</span>
                                            </a>

                                            <a
                                                href="{{ $editUrl }}"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white text-xs font-bold shadow-2xs transition"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                <span>Edit</span>
                                            </a>

                                            @if($isCustomPage)
                                                <form
                                                    action="{{ route('admin.pages.destroy', $page) }}"
                                                    method="POST"
                                                    class="inline-block"
                                                    onsubmit="return confirm('Hapus halaman {{ addslashes($page->title) }} secara permanen?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        title="Hapus Halaman"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-rose-200 bg-rose-50 text-rose-600 hover:bg-rose-600 hover:border-rose-600 hover:text-white text-xs font-bold shadow-2xs transition cursor-pointer"
                                                    >
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                        <span>Hapus</span>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>

                                @if(!$zonaRendered && $lastInformasiId && $page->id === $lastInformasiId)
                                    @php $zonaRendered = true; @endphp
                                    @can('manage_settings')
                                    <tr class="page-row hover:bg-slate-50 transition"
                                        data-title="zona integritas pembangunan wbk wbbm"
                                        data-slug="zona-integritas /zona-integritas"
                                        data-category="informasi">
                                        <td class="px-6 py-4">
                                            <span class="font-bold text-slate-900 block">Zona Integritas</span>
                                            <span class="text-[11px] text-slate-400">/zona-integritas</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-700">Informasi</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">Aktif</span>
                                        </td>
                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center justify-end gap-2">
                                                <a href="{{ route('information.zona-integritas') }}" target="_blank" title="Pratinjau Halaman" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 hover:bg-sky-50 hover:border-sky-300 hover:text-sky-700 text-xs font-semibold shadow-2xs transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                                    <span>Pratinjau</span>
                                                </a>
                                                <a href="{{ route('admin.zona-integritas.edit') }}" title="Edit Zona Integritas" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white text-xs font-bold shadow-2xs transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                    <span>Edit</span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endcan
                                @endif
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-xs text-slate-500">
                                        Belum ada halaman.
                                    </td>
                                </tr>
                            @endforelse

                            @if(!$zonaRendered)
                            @can('manage_settings')
                            <tr class="page-row hover:bg-slate-50 transition"
                                data-title="zona integritas pembangunan wbk wbbm"
                                data-slug="zona-integritas /zona-integritas"
                                data-category="informasi">
                                <td class="px-6 py-4">
                                    <span class="font-bold text-slate-900 block">Zona Integritas</span>
                                    <span class="text-[11px] text-slate-400">/zona-integritas</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-700">Informasi</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">Aktif</span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('information.zona-integritas') }}" target="_blank" title="Pratinjau Halaman" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 hover:bg-sky-50 hover:border-sky-300 hover:text-sky-700 text-xs font-semibold shadow-2xs transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                            <span>Pratinjau</span>
                                        </a>
                                        <a href="{{ route('admin.zona-integritas.edit') }}" title="Edit Zona Integritas" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white text-xs font-bold shadow-2xs transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            <span>Edit</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endcan
                            @endif

                            <tr id="pageNoResult" class="hidden">
                                <td colspan="4" class="px-6 py-10 text-center">
                                    <p class="text-xs font-bold text-slate-600">Halaman tidak ditemukan</p>
                                    <p class="mt-1 text-[11px] text-slate-400">Coba gunakan kata kunci atau kategori lain.</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const searchInput = document.getElementById('pageSearch');
                    const categorySelect = document.getElementById('pageCategory');
                    const rows = document.querySelectorAll('.page-row');
                    const resultText = document.getElementById('pageSearchResult');
                    const clearButton = document.getElementById('clearPageSearch');
                    const noResult = document.getElementById('pageNoResult');

                    function filterPages() {
                        const keyword = searchInput.value.trim().toLowerCase();
                        const selectedCategory = categorySelect.value.trim().toLowerCase();
                        let visibleCount = 0;

                        rows.forEach(function (row) {
                            const title = (row.dataset.title || '').trim().toLowerCase();
                            const slug = (row.dataset.slug || '').trim().toLowerCase();
                            const category = (row.dataset.category || '').trim().toLowerCase();

                            const matchKeyword = keyword === '' || title.includes(keyword) || slug.includes(keyword);
                            const matchCategory = selectedCategory === '' || category === selectedCategory;
                            const shouldShow = matchKeyword && matchCategory;

                            row.classList.toggle('hidden', !shouldShow);
                            if (shouldShow) {
                                visibleCount++;
                            }
                        });

                        noResult.classList.toggle('hidden', visibleCount !== 0);
                        resultText.textContent = `Menampilkan ${visibleCount} dari ${rows.length} halaman`;

                        const hasFilter = keyword !== '' || selectedCategory !== '';
                        clearButton.classList.toggle('hidden', !hasFilter);
                    }

                    searchInput.addEventListener('input', filterPages);
                    categorySelect.addEventListener('change', filterPages);
                    clearButton.addEventListener('click', function () {
                        searchInput.value = '';
                        categorySelect.value = '';
                        filterPages();
                        searchInput.focus();
                    });
                });
            </script>
        @endif

        {{-- HALAMAN 2: KELOLA INFORMASI PUBLIK 1 PINTU (FOLDER / ACCORDION PER KATEGORI PPID) --}}
        @if ($currentTab === 'sections')
            @php
                $ppidPreviewMap = [
                    'informasi-berkala' => route('ppid.information.periodic'),
                    'informasi-serta-merta' => route('ppid.information.immediate'),
                    'informasi-setiap-saat' => route('ppid.information.anytime'),
                    'informasi-dikecualikan' => route('ppid.information.excluded'),
                ];
                $ppidShortLabels = [
                    'informasi-berkala' => 'Informasi Berkala',
                    'informasi-serta-merta' => 'Serta Merta',
                    'informasi-setiap-saat' => 'Setiap Saat',
                    'informasi-dikecualikan' => 'Dikecualikan',
                ];
                $typeLabels = [
                    'page' => 'Halaman',
                    'file' => 'File PDF',
                    'link' => 'Link',
                    'video' => 'Video',
                ];
                $firstSlug = $ppidInfoPages->first()?->slug ?? 'informasi-berkala';
                $initialPpidTab = request('ppid_tab', $firstSlug);
            @endphp

            <div class="space-y-5"
                 x-data="{
                    activePpidTab: '{{ $initialPpidTab }}',
                    searchQuery: '',
                    openFolders: {},
                    toggleFolder(id) {
                        this.openFolders[id] = !this.isOpen(id);
                    },
                    isOpen(id) {
                        if (this.searchQuery.trim() !== '') return true;
                        return this.openFolders[id] !== false;
                    },
                    setAllFolders(state, ids) {
                        ids.forEach(id => { this.openFolders[id] = state; });
                    },
                    matchesSearch(text) {
                        const q = this.searchQuery.toLowerCase().trim();
                        if (!q) return true;
                        return (text || '').toLowerCase().includes(q);
                    }
                 }">

                {{-- Header & Aksi Cepat --}}
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Kelola Informasi Publik (1 Pintu)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Pilih kategori informasi publik di bawah untuk mengatur bagian (folder) dan dokumen PPID sekaligus dalam satu tempat.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <a href="{{ route('admin.page-sections.create') }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] border border-teal-200 text-xs font-bold transition">
                            <span>+ Tambah Bagian</span>
                        </a>
                        <a href="{{ route('admin.ppid-documents.create') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow-xs transition">
                            <span>+ Tambah Dokumen</span>
                        </a>
                    </div>
                </div>

                {{-- 4 Tab Kategori PPID + Tab Semua Dokumen + Search --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-3 sm:p-4 flex flex-col xl:flex-row xl:items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach($ppidInfoPages as $ppidPage)
                            @php
                                $docCount = $ppidPage->sections->sum(function ($sec) {
                                    $direct = $sec->placements->filter(fn ($pl) => $pl->document !== null)->count();
                                    $child = $sec->children->sum(fn ($c) => $c->placements->filter(fn ($pl) => $pl->document !== null)->count());
                                    return $direct + $child;
                                });
                            @endphp
                            <button type="button"
                                    @click="activePpidTab = '{{ $ppidPage->slug }}'"
                                    :class="activePpidTab === '{{ $ppidPage->slug }}'
                                        ? 'bg-[#007b83] text-white shadow-xs font-bold'
                                        : 'bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold'"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs transition cursor-pointer">
                                <span>{{ $ppidShortLabels[$ppidPage->slug] ?? $ppidPage->title }}</span>
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold"
                                      :class="activePpidTab === '{{ $ppidPage->slug }}' ? 'bg-white/20 text-white' : 'bg-white text-slate-600'">
                                    {{ $docCount }}
                                </span>
                            </button>
                        @endforeach

                        <button type="button"
                                @click="activePpidTab = 'semua-dokumen'"
                                :class="activePpidTab === 'semua-dokumen'
                                    ? 'bg-slate-800 text-white shadow-xs font-bold'
                                    : 'bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold'"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs transition cursor-pointer">
                            <span>Semua Dokumen</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold"
                                  :class="activePpidTab === 'semua-dokumen' ? 'bg-white/20 text-white' : 'bg-white text-slate-600'">
                                {{ $documents->count() }}
                            </span>
                        </button>
                    </div>

                    <div class="relative w-full xl:w-72 shrink-0">
                        <input type="text"
                               x-model="searchQuery"
                               placeholder="Cari bagian atau judul dokumen..."
                               class="w-full pl-9 pr-8 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#007b83] focus:bg-white transition">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <button type="button" x-show="searchQuery" x-cloak @click="searchQuery = ''" class="absolute right-2.5 top-2 text-xs text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
                    </div>
                </div>

                {{-- KONTEN PER TAB KATEGORI PPID (TAMPILAN FOLDER / ACCORDION) --}}
                @foreach($ppidInfoPages as $ppidPage)
                    @php
                        $sectionIds = $ppidPage->sections->pluck('id')->values()->toArray();
                    @endphp
                    <div x-show="activePpidTab === '{{ $ppidPage->slug }}'" x-cloak class="space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2 px-1 text-xs">
                            <div class="flex items-center gap-2 text-slate-500">
                                <span class="font-bold text-slate-800">{{ $ppidPage->title }}</span>
                                <span>&bull;</span>
                                <span>{{ $ppidPage->sections->count() }} Bagian</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" @click="setAllFolders(true, @js($sectionIds))" class="text-[11px] font-semibold text-slate-500 hover:text-[#007b83] cursor-pointer">Buka Semua</button>
                                <span class="text-slate-300">|</span>
                                <button type="button" @click="setAllFolders(false, @js($sectionIds))" class="text-[11px] font-semibold text-slate-500 hover:text-[#007b83] cursor-pointer">Tutup Semua</button>
                                @if(isset($ppidPreviewMap[$ppidPage->slug]))
                                    <span class="text-slate-300">|</span>
                                    <a href="{{ $ppidPreviewMap[$ppidPage->slug] }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-[#007b83] hover:underline">
                                        <span>Lihat di Website</span>
                                        <span>&nearr;</span>
                                    </a>
                                @endif
                            </div>
                        </div>

                        @forelse($ppidPage->sections as $section)
                            @php
                                $directDocs = $section->placements->map(fn ($pl) => $pl->document)->filter()->values();
                                $childDocsCount = $section->children->sum(fn ($c) => $c->placements->filter(fn ($pl) => $pl->document !== null)->count());
                                $totalSecDocs = $directDocs->count() + $childDocsCount;
                                $searchBlob = strtolower(trim(
                                    $section->title . ' ' .
                                    $directDocs->pluck('title')->implode(' ') . ' ' .
                                    $section->children->pluck('title')->implode(' ') . ' ' .
                                    $section->children->flatMap(fn ($c) => $c->placements->map(fn ($pl) => $pl->document?->title))->filter()->implode(' ')
                                ));
                            @endphp

                            <div x-show="matchesSearch(@js($searchBlob))"
                                 class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
                                {{-- Header Folder Level 1 --}}
                                <div class="px-5 py-3.5 bg-slate-50/90 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                                    <button type="button"
                                            @click="toggleFolder({{ $section->id }})"
                                            class="flex items-center gap-3 text-left min-w-0 flex-1 cursor-pointer group">
                                        <span class="w-8 h-8 rounded-xl bg-teal-50 text-[#007b83] border border-teal-200/80 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4 transition-transform duration-200" :class="isOpen({{ $section->id }}) ? 'rotate-90' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                        </span>
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="text-xs sm:text-sm font-extrabold text-slate-900 group-hover:text-[#007b83] transition">{{ $section->title }}</span>
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white border border-slate-200 text-slate-600">
                                                    {{ $totalSecDocs }} dokumen
                                                </span>
                                                @if(!$section->is_active)
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-600">Non-aktif</span>
                                                @endif
                                            </div>
                                            @if($section->description)
                                                <p class="text-[11px] text-slate-500 truncate mt-0.5">{{ $section->description }}</p>
                                            @endif
                                        </div>
                                    </button>

                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <a href="{{ route('admin.page-sections.edit', $section) }}"
                                           class="px-3 py-1.5 rounded-lg bg-white hover:bg-teal-50 text-slate-700 hover:text-[#007b83] border border-slate-200 hover:border-teal-200 text-[11px] font-bold transition">
                                            Edit Bagian
                                        </a>
                                    </div>
                                </div>

                                {{-- Isi Folder (Dokumen Langsung + Sub-bagian Level 2) --}}
                                <div x-show="isOpen({{ $section->id }})" class="p-4 sm:p-5 space-y-4">
                                    {{-- Dokumen Langsung di Bagian Ini --}}
                                    @if($directDocs->isNotEmpty())
                                        <div class="divide-y divide-slate-100 rounded-xl border border-slate-200/80 overflow-hidden">
                                            @foreach($directDocs as $doc)
                                                <div x-show="matchesSearch(@js(strtolower($doc->title . ' ' . $section->title)))"
                                                     class="px-4 py-3 bg-white hover:bg-slate-50/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 transition">
                                                    <div class="flex items-start gap-2.5 min-w-0">
                                                        <span class="mt-0.5 text-[#007b83] shrink-0">📄</span>
                                                        <div class="min-w-0">
                                                            <p class="text-xs font-bold text-slate-800 leading-snug">{{ $doc->title }}</p>
                                                            <div class="flex flex-wrap items-center gap-1.5 mt-1 text-[10px]">
                                                                <span class="px-2 py-0.5 rounded-md bg-teal-50 text-[#007b83] font-bold">{{ $typeLabels[$doc->type] ?? ucfirst($doc->type) }}</span>
                                                                @if($doc->year)
                                                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-semibold">Tahun {{ $doc->year }}</span>
                                                                @endif
                                                                <span class="px-2 py-0.5 rounded-md font-bold {{ $doc->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                                                    {{ $doc->is_active ? 'Aktif' : 'Non-aktif' }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-1.5 shrink-0 self-end sm:self-center">
                                                        <a href="{{ route('admin.ppid-documents.edit', $doc) }}"
                                                           class="px-3 py-1 rounded-lg bg-teal-50 hover:bg-[#007b83] text-[#007b83] hover:text-white border border-teal-200 text-[11px] font-bold transition">
                                                            Edit
                                                        </a>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    {{-- Sub-Bagian (Level 2) --}}
                                    @foreach($section->children as $child)
                                        @php
                                            $childDocs = $child->placements->map(fn ($pl) => $pl->document)->filter()->values();
                                            $childBlob = strtolower($child->title . ' ' . $childDocs->pluck('title')->implode(' ') . ' ' . $section->title);
                                        @endphp
                                        <div x-show="matchesSearch(@js($childBlob))"
                                             class="ml-2 sm:ml-4 pl-4 border-l-2 border-teal-200/80 space-y-2.5">
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <div class="flex items-center gap-2">
                                                    <span class="text-xs font-extrabold text-slate-800">{{ $child->title }}</span>
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600">{{ $childDocs->count() }} dok</span>
                                                </div>
                                                <div class="flex items-center gap-1.5">
                                                    <a href="{{ route('admin.page-sections.edit', $child) }}"
                                                       class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-teal-50 text-slate-600 hover:text-[#007b83] text-[10.5px] font-bold transition">
                                                        Edit Sub-bagian
                                                    </a>
                                                </div>
                                            </div>

                                            @if($childDocs->isNotEmpty())
                                                <div class="divide-y divide-slate-100 rounded-xl border border-slate-200/80 overflow-hidden">
                                                    @foreach($childDocs as $cdoc)
                                                        <div x-show="matchesSearch(@js(strtolower($cdoc->title . ' ' . $child->title . ' ' . $section->title)))"
                                                             class="px-3.5 py-2.5 bg-white hover:bg-slate-50/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2 transition">
                                                            <div class="flex items-start gap-2 min-w-0">
                                                                <span class="mt-0.5 text-[#007b83] shrink-0 text-xs">📄</span>
                                                                <div class="min-w-0">
                                                                    <p class="text-xs font-semibold text-slate-800 leading-snug">{{ $cdoc->title }}</p>
                                                                    <div class="flex flex-wrap items-center gap-1.5 mt-0.5 text-[10px]">
                                                                        <span class="px-1.5 py-0.5 rounded bg-teal-50 text-[#007b83] font-bold">{{ $typeLabels[$cdoc->type] ?? ucfirst($cdoc->type) }}</span>
                                                                        @if($cdoc->year)
                                                                            <span class="text-slate-400 font-semibold">{{ $cdoc->year }}</span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <a href="{{ route('admin.ppid-documents.edit', $cdoc) }}"
                                                               class="px-2.5 py-1 rounded-lg bg-teal-50 hover:bg-[#007b83] text-[#007b83] hover:text-white border border-teal-200 text-[11px] font-bold transition shrink-0 self-end sm:self-center">
                                                                Edit
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                <p class="text-[11px] text-slate-400 italic">Belum ada dokumen di sub-bagian ini.</p>
                                            @endif
                                        </div>
                                    @endforeach

                                    @if($directDocs->isEmpty() && $section->children->isEmpty())
                                        <div class="py-4 text-center text-xs text-slate-400">
                                            Belum ada dokumen di bagian ini.
                                            <a href="{{ route('admin.ppid-documents.create') }}" class="text-[#007b83] font-bold hover:underline ml-1">+ Tambah Dokumen</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="bg-white rounded-3xl border border-dashed border-slate-300 p-10 text-center space-y-2">
                                <p class="text-sm font-bold text-slate-700">Belum ada bagian di {{ $ppidPage->title }}</p>
                                <a href="{{ route('admin.page-sections.create') }}"
                                   class="inline-flex items-center px-4 py-2 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold transition">
                                    + Tambah Bagian Pertama
                                </a>
                            </div>
                        @endforelse
                    </div>
                @endforeach

                {{-- TAB SEMUA DOKUMEN PPID (RINGKAS & BISA DICARI) --}}
                <div x-show="activePpidTab === 'semua-dokumen'" x-cloak class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs">
                    <div class="overflow-x-auto overflow-y-auto max-h-[650px]">
                        <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                            <thead class="sticky top-0 z-10 bg-slate-50 shadow-[inset_0_-1px_0_0_rgba(226,232,240,0.9)] text-slate-500 font-bold uppercase tracking-wider text-[11px]">
                                <tr>
                                    <th class="px-5 py-3.5">Judul Dokumen</th>
                                    <th class="px-4 py-3.5">Kategori</th>
                                    <th class="px-4 py-3.5 text-center">Tahun</th>
                                    <th class="px-4 py-3.5 text-center">Tipe</th>
                                    <th class="px-4 py-3.5 text-center">Status</th>
                                    <th class="px-5 py-3.5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($documents as $document)
                                    <tr x-show="matchesSearch(@js(strtolower($document->title . ' ' . ($document->category ?? '') . ' ' . ($document->year ?? ''))))"
                                        class="hover:bg-slate-50/80 transition">
                                        <td class="px-5 py-3.5">
                                            <span class="font-bold text-slate-900 block">{{ $document->title }}</span>
                                            @if($document->description)
                                                <span class="text-[11px] text-slate-400 block truncate max-w-md">{{ Str::limit($document->description, 80) }}</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-700">{{ $document->category ?: 'PPID' }}</span>
                                        </td>
                                        <td class="px-4 py-3.5 text-center font-semibold text-teal-800 whitespace-nowrap">{{ $document->year }}</td>
                                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-teal-50 text-[#007b83]">{{ $typeLabels[$document->type] ?? ucfirst($document->type) }}</span>
                                        </td>
                                        <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $document->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                                {{ $document->is_active ? 'Aktif' : 'Non-aktif' }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                            <a href="{{ route('admin.ppid-documents.edit', $document) }}"
                                               class="inline-flex items-center px-3 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:text-white text-[11px] font-bold transition">
                                                Edit
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-10 text-center text-slate-400">Belum ada dokumen PPID.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        {{-- HALAMAN 3: DOKUMEN PPID --}}
        @if ($currentTab === 'documents')
            <div class="flex justify-between items-center">
                <p class="text-xs text-slate-500">
                    Kelola dokumen publik yang dapat ditempatkan pada berbagai menu informasi PPID.
                </p>
                <a
                    href="{{ route('admin.ppid-documents.create') }}"
                    class="px-4 py-2 bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold rounded-xl shadow transition"
                >
                    + Tambah Dokumen
                </a>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4">Judul Dokumen</th>
                                <th class="px-6 py-4">Tahun</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-50">
                            @forelse($documents as $document)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-6 py-4">
                                        <span class="font-bold text-slate-900 block">{{ $document->title }}</span>
                                        <span class="text-[11px] text-slate-400">{{ ucfirst($document->type) }}</span>
                                    </td>

                                    <td class="px-6 py-4 font-semibold text-teal-800">
                                        {{ $document->year }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $document->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                            {{ $document->is_active ? 'Aktif' : 'Non-aktif' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a
                                            href="{{ route('admin.ppid-documents.edit', $document) }}"
                                            class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-teal-200 bg-teal-50 text-[#007b83] hover:bg-[#007b83] hover:border-[#007b83] hover:text-white text-xs font-bold shadow-2xs transition"
                                        >
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-xs text-slate-500">
                                        Belum ada dokumen PPID.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </div>
</x-layouts.admin>
