<x-layouts.admin :title="'Edit Halaman ' . $page->title">
    <div class="max-w-5xl space-y-5"
         x-data="{
             showHeader: false,
             activeTab: 'duties',
             mainDuties: @js(array_values($dutiesData['main_duties'] ?? [])),
             functions: @js(array_values($dutiesData['operational_functions'] ?? [])),
             authorities: @js(array_values($dutiesData['authorities'] ?? [])),
             addDuty() { this.mainDuties.push({ title: '', description: '' }); },
             removeDuty(i) { this.mainDuties.splice(i, 1); },
             addFunction() { this.functions.push({ title: '', description: '' }); },
             removeFunction(i) { this.functions.splice(i, 1); },
             addAuthority() { this.authorities.push(''); },
             removeAuthority(i) { this.authorities.splice(i, 1); }
         }">

        {{-- HEADER --}}
        <x-admin.page-editor-header
            :title="'Edit Halaman ' . $page->title"
            subtitle="Kelola daftar tugas utama, fungsi operasional, dan kewenangan PPID Pelaksana."
            :public-url="route('ppid.profile.duties')"
        />

        <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="ppid_duties_structured" value="1">
            <input type="hidden" name="slug" value="{{ $page->slug }}">
            <input type="hidden" name="category" value="{{ $page->category ?: 'PPID' }}">
            <input type="hidden" name="content" value="{{ $page->content ?: 'PPID Duties Structured Content' }}">

            <x-admin.page-banner-fields :page="$page" />

            {{-- TAB NAVIGASI RINGKAS --}}
            <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-2xl bg-white border border-slate-200/90 shadow-2xs">
                <button type="button" @click="activeTab = 'duties'"
                        :class="activeTab === 'duties' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Tugas Utama</span>
                    <span :class="activeTab === 'duties' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="mainDuties.length"></span>
                </button>
                <button type="button" @click="activeTab = 'functions'"
                        :class="activeTab === 'functions' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Fungsi Operasional</span>
                    <span :class="activeTab === 'functions' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="functions.length"></span>
                </button>
                <button type="button" @click="activeTab = 'authorities'"
                        :class="activeTab === 'authorities' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Kewenangan &amp; Catatan</span>
                </button>
            </div>

            {{-- TAB 1: TUGAS UTAMA --}}
            <div x-show="activeTab === 'duties'" class="space-y-5 text-xs">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Tugas Utama PPID Pelaksana</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Daftar tugas pokok PPID Pelaksana RSUD.</p>
                        </div>
                        <button type="button" @click="addDuty()"
                                class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer">
                            + Tambah Tugas
                        </button>
                    </div>

                    <div class="space-y-2.5">
                        <template x-for="(item, idx) in mainDuties" :key="idx">
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-200/80 items-start">
                                <div class="sm:col-span-4">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Judul Tugas</label>
                                    <input type="text" :name="'duties[main_duties][' + idx + '][title]'" x-model="item.title"
                                           class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none">
                                </div>
                                <div class="sm:col-span-7">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Uraian Tugas</label>
                                    <textarea rows="2" :name="'duties[main_duties][' + idx + '][description]'" x-model="item.description"
                                              class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none"></textarea>
                                </div>
                                <div class="sm:col-span-1 flex sm:justify-end sm:pt-5">
                                    <button type="button" @click="removeDuty(idx)" class="px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition cursor-pointer">✕</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- TAB 2: FUNGSI OPERASIONAL --}}
            <div x-show="activeTab === 'functions'" x-cloak class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4 text-xs">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">Fungsi Operasional PPID</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Tampil dalam kartu grid 2 kolom di halaman Tugas &amp; Fungsi.</p>
                    </div>
                    <button type="button" @click="addFunction()"
                            class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer">
                        + Tambah Fungsi
                    </button>
                </div>

                <div class="space-y-2.5">
                    <template x-for="(item, idx) in functions" :key="idx">
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-200/80 items-start">
                            <div class="sm:col-span-4">
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nama Fungsi</label>
                                <input type="text" :name="'duties[operational_functions][' + idx + '][title]'" x-model="item.title"
                                       class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:ring-2 focus:ring-teal-600 outline-none">
                            </div>
                            <div class="sm:col-span-7">
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Penjelasan</label>
                                <textarea rows="2" :name="'duties[operational_functions][' + idx + '][description]'" x-model="item.description"
                                          class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none"></textarea>
                            </div>
                            <div class="sm:col-span-1 flex sm:justify-end sm:pt-5">
                                <button type="button" @click="removeFunction(idx)" class="px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition cursor-pointer">✕</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- TAB 3: KEWENANGAN & CATATAN --}}
            <div x-show="activeTab === 'authorities'" x-cloak class="space-y-5 text-xs">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Kewenangan PPID Pelaksana</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Poin-poin kewenangan resmi PPID Pelaksana.</p>
                        </div>
                        <button type="button" @click="addAuthority()"
                                class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer">
                            + Tambah Poin
                        </button>
                    </div>

                    <div class="space-y-2">
                        <template x-for="(line, idx) in authorities" :key="idx">
                            <div class="flex items-start gap-2">
                                <textarea rows="2" :name="'duties[authorities][' + idx + ']'" x-model="authorities[idx]"
                                          class="flex-1 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:bg-white focus:ring-2 focus:ring-teal-600 outline-none"></textarea>
                                <button type="button" @click="removeAuthority(idx)" class="px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition cursor-pointer">✕</button>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-3">
                    <h2 class="text-sm font-extrabold text-slate-900">Catatan Kerahasiaan Medis</h2>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Catatan</label>
                        <input type="text" name="duties[confidentiality_title]" value="{{ $dutiesData['confidentiality_title'] ?? 'Catatan Kerahasiaan Medis' }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Isi Catatan</label>
                        <textarea name="duties[confidentiality_note]" rows="3"
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ $dutiesData['confidentiality_note'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            {{-- STICKY SAVE BAR --}}
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-lg flex items-center justify-between gap-4 sticky bottom-4 z-20">
                <span class="text-xs text-slate-500">Perubahan langsung diterapkan ke halaman <strong>Tugas &amp; Fungsi PPID</strong>.</span>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer shrink-0">
                    ✓ Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
