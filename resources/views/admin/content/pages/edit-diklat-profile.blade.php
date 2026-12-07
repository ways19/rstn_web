<x-layouts.admin :title="'Edit Halaman ' . $page->title">
    <div class="max-w-5xl space-y-5"
         x-data="{
             showHeader: false,
             activeTab: 'intro',
             highlights: @js(array_values($diklatData['highlights'] ?? [])),
             functions: @js(array_values($diklatData['functions'] ?? [])),
             addHighlight() { this.highlights.push(''); },
             removeHighlight(i) { this.highlights.splice(i, 1); },
             addFunction() { this.functions.push({ title: '', description: '', tag: '' }); },
             removeFunction(i) { this.functions.splice(i, 1); }
         }">

        {{-- HEADER --}}
        <x-admin.page-editor-header
            :title="'Edit Halaman ' . $page->title"
            subtitle="Kelola profil singkat, cakupan layanan, fungsi utama, dan komitmen Unit Diklat."
            :public-url="route('information.training')"
        />

        <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="diklat_profile_structured" value="1">
            <input type="hidden" name="slug" value="{{ $page->slug }}">
            <input type="hidden" name="category" value="{{ $page->category ?: 'Informasi' }}">
            <input type="hidden" name="content" value="{{ $page->content ?: 'Diklat Profile Structured Content' }}">

            <x-admin.page-banner-fields :page="$page" />

            {{-- TAB NAVIGASI RINGKAS --}}
            <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-2xl bg-white border border-slate-200/90 shadow-2xs">
                <button type="button" @click="activeTab = 'intro'"
                        :class="activeTab === 'intro' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Profil &amp; Komitmen</span>
                </button>
                <button type="button" @click="activeTab = 'functions'"
                        :class="activeTab === 'functions' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Cakupan &amp; Fungsi Utama</span>
                    <span :class="activeTab === 'functions' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="functions.length"></span>
                </button>
            </div>

            {{-- TAB 1: PROFIL & KOMITMEN --}}
            <div x-show="activeTab === 'intro'" class="space-y-5 text-xs">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 space-y-4">
                    <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2.5">Profil Singkat Unit Diklat</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Bagian</label>
                            <input type="text" name="diklat[intro_title]" value="{{ $diklatData['intro_title'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Subjudul Singkat</label>
                            <input type="text" name="diklat[intro_subtitle]" value="{{ $diklatData['intro_subtitle'] ?? '' }}"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Profil Singkat</label>
                            <textarea name="diklat[intro_text]" rows="3"
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ $diklatData['intro_text'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-3">
                    <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2.5">Kartu Komitmen Kami</h2>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Komitmen</label>
                        <input type="text" name="diklat[commitment_title]" value="{{ $diklatData['commitment_title'] ?? '' }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Isi Komitmen</label>
                        <textarea name="diklat[commitment_text]" rows="2"
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ $diklatData['commitment_text'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            {{-- TAB 2: CAKUPAN & FUNGSI UTAMA --}}
            <div x-show="activeTab === 'functions'" x-cloak class="space-y-5 text-xs">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-3">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Poin Cakupan Utama</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Tampil di kotak ringkasan sisi kanan Profil Singkat.</p>
                        </div>
                        <button type="button" @click="addHighlight()"
                                class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer">
                            + Tambah Poin
                        </button>
                    </div>
                    <div class="space-y-2">
                        <template x-for="(item, idx) in highlights" :key="idx">
                            <div class="flex items-center gap-2">
                                <input type="text" :name="'diklat[highlights][' + idx + ']'" x-model="highlights[idx]"
                                       placeholder="Contoh: Pelatihan & Workshop Ber-SKP Kemenkes"
                                       class="flex-1 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:bg-white focus:ring-2 focus:ring-teal-600 outline-none">
                                <button type="button" @click="removeHighlight(idx)" class="px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition cursor-pointer">✕</button>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Fungsi Utama Unit Diklat</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Tampil dalam kartu grid 3 kolom di halaman Profil Diklat.</p>
                        </div>
                        <button type="button" @click="addFunction()"
                                class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer">
                            + Tambah Fungsi
                        </button>
                    </div>
                    <div class="space-y-3">
                        <template x-for="(fn, idx) in functions" :key="idx">
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center">
                                    <div class="sm:col-span-7">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Judul Fungsi</label>
                                        <input type="text" :name="'diklat[functions][' + idx + '][title]'" x-model="fn.title"
                                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none">
                                    </div>
                                    <div class="sm:col-span-4">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Label Ringkas</label>
                                        <input type="text" :name="'diklat[functions][' + idx + '][tag]'" x-model="fn.tag"
                                               placeholder="Contoh: Pendidikan & Pengembangan"
                                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                                    </div>
                                    <div class="sm:col-span-1 flex sm:justify-end sm:pt-4">
                                        <button type="button" @click="removeFunction(idx)" class="px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition cursor-pointer">✕</button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Penjelasan</label>
                                    <textarea rows="2" :name="'diklat[functions][' + idx + '][description]'" x-model="fn.description"
                                              class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none"></textarea>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- STICKY SAVE BAR --}}
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-lg flex items-center justify-between gap-4 sticky bottom-4 z-20">
                <span class="text-xs text-slate-500">Perubahan langsung diterapkan ke halaman <strong>Profil Diklat</strong> (`/diklat`).</span>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer shrink-0">
                    ✓ Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
