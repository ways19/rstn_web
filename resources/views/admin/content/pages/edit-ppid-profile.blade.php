@php
    $isStructurePage = $page->slug === 'struktur-ppid';
    $publicUrl = $isStructurePage ? route('ppid.profile.structure') : route('ppid.profile');
@endphp

<x-layouts.admin :title="'Edit ' . $page->title">
    <div class="max-w-5xl space-y-5"
         x-data="{
             showHeader: false,
             activeTab: '{{ $isStructurePage ? 'structure' : 'general' }}',
             openDivision: 0,
             legalBases: @js(array_values($ppidData['legal_bases'] ?? [])),
             divisions: @js(array_values($ppidData['divisions'] ?? [])),
             addLegal() {
                 this.legalBases.push({ title: '', description: '' });
             },
             removeLegal(idx) {
                 this.legalBases.splice(idx, 1);
             },
             addDivision() {
                 this.divisions.push({ title: '', ketua_name: '', ketua_position: '', members: [{ name: '', position: '' }] });
                 this.openDivision = this.divisions.length - 1;
             },
             removeDivision(idx) {
                 if (confirm('Hapus bidang ini beserta daftar anggotanya?')) {
                     this.divisions.splice(idx, 1);
                     this.openDivision = Math.max(0, this.divisions.length - 1);
                 }
             },
             addMember(divIdx) {
                 if (!Array.isArray(this.divisions[divIdx].members)) {
                     this.divisions[divIdx].members = [];
                 }
                 this.divisions[divIdx].members.push({ name: '', position: '' });
             },
             removeMember(divIdx, memIdx) {
                 this.divisions[divIdx].members.splice(memIdx, 1);
             }
         }">

        {{-- HEADER --}}
        <x-admin.page-editor-header
            :title="'Edit Halaman ' . $page->title"
            subtitle="Kelola informasi dan struktur tim PPID. Perubahan otomatis tersinkronisasi antara Profil & Struktur PPID."
            :public-url="$publicUrl"
        />

        <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="ppid_structured" value="1">
            <input type="hidden" name="slug" value="{{ $page->slug }}">
            <input type="hidden" name="category" value="{{ $page->category ?: 'PPID' }}">
            <input type="hidden" name="content" value="{{ $page->content ?: 'PPID Structured Content' }}">

            <x-admin.page-banner-fields :page="$page" />

            {{-- TAB NAVIGASI RINGKAS --}}
            <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-2xl bg-white border border-slate-200/90 shadow-2xs">
                <button type="button" @click="activeTab = 'general'"
                        :class="activeTab === 'general' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Umum &amp; Identitas</span>
                </button>
                <button type="button" @click="activeTab = 'legal'"
                        :class="activeTab === 'legal' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Dasar Hukum</span>
                    <span :class="activeTab === 'legal' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="legalBases.length"></span>
                </button>
                <button type="button" @click="activeTab = 'structure'"
                        :class="activeTab === 'structure' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Struktur Tim</span>
                    <span :class="activeTab === 'structure' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="divisions.length"></span>
                </button>
                <button type="button" @click="activeTab = 'portal'"
                        :class="activeTab === 'portal' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Layanan &amp; Portal</span>
                </button>
            </div>

            {{-- TAB 1: GAMBARAN UMUM --}}
            <div x-show="activeTab === 'general'" class="space-y-5">

            {{-- 2. GAMBARAN UMUM & IDENTITAS RESMI --}}
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4 text-xs">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-sm font-extrabold text-slate-900">1. Gambaran Umum &amp; Identitas Resmi PPID</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Tampil di bagian atas halaman Profil PPID dan keterangan SK pada Struktur PPID.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Nomor SK Direktur</label>
                        <input type="text" name="ppid[sk_number]" value="{{ $ppidData['sk_number'] ?? '' }}"
                               placeholder="Contoh: SK Direktur No. 400.7/227/2026"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Instansi Induk</label>
                        <input type="text" name="ppid[parent_institution]" value="{{ $ppidData['parent_institution'] ?? '' }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Prinsip Layanan</label>
                        <input type="text" name="ppid[service_principle]" value="{{ $ppidData['service_principle'] ?? '' }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                    </div>
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Paragraf Gambaran Umum 1</label>
                        <textarea name="ppid[intro_paragraph_1]" rows="2"
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ $ppidData['intro_paragraph_1'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Paragraf Gambaran Umum 2</label>
                        <textarea name="ppid[intro_paragraph_2]" rows="3"
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ $ppidData['intro_paragraph_2'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>
            </div>

            {{-- TAB 2: DASAR HUKUM --}}
            <div x-show="activeTab === 'legal'" x-cloak class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4 text-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">2. Dasar Hukum (<span x-text="legalBases.length"></span> Regulasi)</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Daftar peraturan dan SK yang menjadi landasan layanan PPID.</p>
                    </div>
                    <button type="button" @click="addLegal()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer self-start sm:self-auto">
                        <span>+ Tambah Dasar Hukum</span>
                    </button>
                </div>

                <div class="space-y-2.5">
                    <template x-for="(item, idx) in legalBases" :key="idx">
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-200/80 items-start">
                            <div class="sm:col-span-5">
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nama Peraturan / UU</label>
                                <input type="text" :name="'ppid[legal_bases][' + idx + '][title]'" x-model="item.title"
                                       placeholder="Contoh: Undang-Undang Nomor 14 Tahun 2008"
                                       class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                            </div>
                            <div class="sm:col-span-6">
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Keterangan / Tentang</label>
                                <input type="text" :name="'ppid[legal_bases][' + idx + '][description]'" x-model="item.description"
                                       placeholder="Contoh: Tentang Keterbukaan Informasi Publik."
                                       class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                            </div>
                            <div class="sm:col-span-1 flex sm:justify-end sm:pt-5">
                                <button type="button" @click="removeLegal(idx)" title="Hapus regulasi"
                                        class="px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition cursor-pointer">
                                    ✕
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- TAB 3: STRUKTUR KEANGGOTAAN PPID PELAKSANA --}}
            <div x-show="activeTab === 'structure'" x-cloak class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-5 text-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">3. Struktur Keanggotaan PPID Pelaksana</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Otomatis tampil di halaman <strong>Profil PPID</strong> maupun bagan <strong>Struktur PPID</strong>.</p>
                    </div>
                    <button type="button" @click="addDivision()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer self-start sm:self-auto">
                        <span>+ Tambah Bidang</span>
                    </button>
                </div>

                {{-- Pimpinan Utama --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 rounded-2xl bg-teal-50/50 border border-teal-200/70 space-y-3">
                        <span class="inline-block text-[10.5px] font-extrabold uppercase tracking-wider text-[#007b83]">Atasan PPID Pelaksana</span>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nama Lengkap &amp; Gelar</label>
                            <input type="text" name="ppid[atasan_name]" value="{{ $ppidData['atasan_name'] ?? '' }}"
                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Jabatan</label>
                            <input type="text" name="ppid[atasan_position]" value="{{ $ppidData['atasan_position'] ?? '' }}"
                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-teal-50/50 border border-teal-200/70 space-y-3">
                        <span class="inline-block text-[10.5px] font-extrabold uppercase tracking-wider text-[#007b83]">PPID Pelaksana</span>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nama Lengkap &amp; Gelar</label>
                            <input type="text" name="ppid[pelaksana_name]" value="{{ $ppidData['pelaksana_name'] ?? '' }}"
                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Jabatan</label>
                            <input type="text" name="ppid[pelaksana_position]" value="{{ $ppidData['pelaksana_position'] ?? '' }}"
                                   class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                    </div>
                </div>

                {{-- Daftar Bidang & Anggota (Accordion Ringkas) --}}
                <div class="space-y-3">
                    <template x-for="(div, dIdx) in divisions" :key="dIdx">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50/70 overflow-hidden">
                            <div class="bg-slate-100/80 px-4 py-3 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5 flex-1">
                                    <span class="w-7 h-7 rounded-lg bg-[#007b83] text-white text-xs font-extrabold flex items-center justify-center shrink-0"
                                          x-text="String(dIdx + 1).padStart(2, '0')"></span>
                                    <input type="text" :name="'ppid[divisions][' + dIdx + '][title]'" x-model="div.title"
                                           @focus="openDivision = dIdx"
                                           placeholder="Nama Bidang (misal: Bidang Pelayanan Informasi)"
                                           class="w-full px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-teal-600 outline-none">
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0 self-end sm:self-auto">
                                    <button type="button" @click="openDivision = (openDivision === dIdx ? -1 : dIdx)"
                                            class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-50 text-slate-600 border border-slate-200 text-[11px] font-bold transition cursor-pointer"
                                            x-text="openDivision === dIdx ? 'Tutup ▲' : 'Kelola (' + ((div.members || []).length + 1) + ') ▼'">
                                    </button>
                                    <button type="button" @click="removeDivision(dIdx)"
                                            class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-[11px] font-bold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </div>

                            <div x-show="openDivision === dIdx" class="p-4 space-y-4">
                                {{-- Ketua Bidang --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3 rounded-xl bg-teal-50/60 border border-teal-100">
                                    <div>
                                        <label class="block text-[10px] font-bold text-[#007b83] uppercase mb-1">Nama Ketua Bidang</label>
                                        <input type="text" :name="'ppid[divisions][' + dIdx + '][ketua_name]'" x-model="div.ketua_name"
                                               placeholder="Nama lengkap ketua bidang"
                                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-[#007b83] uppercase mb-1">Jabatan Ketua Bidang</label>
                                        <input type="text" :name="'ppid[divisions][' + dIdx + '][ketua_position]'" x-model="div.ketua_position"
                                               placeholder="Jabatan di RSUD"
                                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                                    </div>
                                </div>

                                {{-- Anggota Bidang --}}
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[10.5px] font-bold uppercase tracking-wider text-slate-500">Daftar Anggota Bidang</span>
                                        <button type="button" @click="addMember(dIdx)"
                                                class="px-3 py-1 rounded-lg bg-white hover:bg-teal-50 text-[#007b83] border border-teal-200 text-[11px] font-bold transition cursor-pointer">
                                            + Tambah Anggota
                                        </button>
                                    </div>

                                    <template x-for="(mem, mIdx) in div.members" :key="mIdx">
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
                                            <div class="sm:col-span-5">
                                                <input type="text" :name="'ppid[divisions][' + dIdx + '][members][' + mIdx + '][name]'" x-model="mem.name"
                                                       placeholder="Nama lengkap anggota"
                                                       class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                                            </div>
                                            <div class="sm:col-span-6">
                                                <input type="text" :name="'ppid[divisions][' + dIdx + '][members][' + mIdx + '][position]'" x-model="mem.position"
                                                       placeholder="Jabatan anggota"
                                                       class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                                            </div>
                                            <div class="sm:col-span-1 flex sm:justify-end">
                                                <button type="button" @click="removeMember(dIdx, mIdx)" title="Hapus anggota"
                                                        class="px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition cursor-pointer">
                                                    ✕
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- TAB 4: LAYANAN & PORTAL INFORMASI --}}
            <div x-show="activeTab === 'portal'" x-cloak class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4 text-xs">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-sm font-extrabold text-slate-900">4. Layanan &amp; Portal Informasi PPID</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Tampil di bagian bawah halaman Profil PPID.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Portal Resmi e-PPID</label>
                        <input type="text" name="ppid[portal_eppid]" value="{{ $ppidData['portal_eppid'] ?? '' }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Laman Resmi RSUD</label>
                        <input type="text" name="ppid[website_rsud]" value="{{ $ppidData['website_rsud'] ?? '' }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                    </div>
                    <div class="sm:col-span-2 rounded-xl bg-slate-50 border border-slate-200/80 px-4 py-3 text-[11px] text-slate-500">
                        Email Resmi PPID, Telepon PPID, dan Alamat Layanan otomatis mengikuti data terpusat di
                        <a href="{{ route('admin.settings.index') }}" class="font-bold text-[#007b83] hover:underline">Pengaturan Umum RS</a>.
                    </div>
                </div>
            </div>

            {{-- STICKY SAVE BAR --}}
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-lg flex items-center justify-between gap-4 sticky bottom-4 z-20">
                <span class="text-xs text-slate-500">
                    Perubahan langsung diterapkan ke halaman <strong>Profil PPID</strong> &amp; <strong>Struktur PPID</strong>.
                </span>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer shrink-0">
                    ✓ Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
