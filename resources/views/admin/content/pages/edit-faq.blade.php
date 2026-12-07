<x-layouts.admin :title="'Edit Halaman ' . $page->title">
    <div class="max-w-5xl space-y-5"
         x-data="{
             activeTab: 'items',
             filterCategory: 'Semua',
             searchQuery: '',
             uidCounter: 1,
             categories: @js(array_values($faqData['categories'] ?? [])),
             items: @js(array_values($faqData['items'] ?? [])).map((item, idx) => ({
                 _uid: idx + 1,
                 category: item.category || '',
                 q: item.q || '',
                 a: item.a || ''
             })),
             init() {
                 this.uidCounter = this.items.length + 1;
             },
             get availableCategories() {
                 return this.categories.map(c => (c || '').trim()).filter(c => c !== '');
             },
             addCategory() {
                 this.categories.push('');
             },
             removeCategory(i) {
                 this.categories.splice(i, 1);
             },
             moveCategory(i, dir) {
                 const target = i + dir;
                 if (target < 0 || target >= this.categories.length) return;
                 const copy = [...this.categories];
                 const [moved] = copy.splice(i, 1);
                 copy.splice(target, 0, moved);
                 this.categories = copy;
             },
             addItem() {
                 const defaultCat = this.filterCategory !== 'Semua'
                     ? this.filterCategory
                     : (this.availableCategories[0] || 'Umum');
                 this.items.push({
                     _uid: this.uidCounter++,
                     category: defaultCat,
                     q: '',
                     a: ''
                 });
             },
             removeItem(i) {
                 this.items.splice(i, 1);
             },
             moveItem(i, dir) {
                 const target = i + dir;
                 if (target < 0 || target >= this.items.length) return;
                 const copy = [...this.items];
                 const [moved] = copy.splice(i, 1);
                 copy.splice(target, 0, moved);
                 this.items = copy;
             },
             matchesFilter(item) {
                 const matchCat = this.filterCategory === 'Semua' || item.category === this.filterCategory;
                 const q = this.searchQuery.toLowerCase().trim();
                 const matchQ = !q
                     || (item.q || '').toLowerCase().includes(q)
                     || (item.a || '').toLowerCase().includes(q)
                     || (item.category || '').toLowerCase().includes(q);
                 return matchCat && matchQ;
             },
             get visibleItemCount() {
                 return this.items.filter(item => this.matchesFilter(item)).length;
             }
         }">

        {{-- HEADER --}}
        <x-admin.page-editor-header
            :title="'Edit Halaman ' . $page->title"
            subtitle="Kelola daftar pertanyaan & jawaban (FAQ), kategori filter, banner halaman, dan kotak bantuan CTA."
            :public-url="route('information.faq')"
            :has-header-toggle="false"
        />

        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-700 space-y-1">
                <p class="font-bold">Gagal menyimpan perubahan:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="faq_structured" value="1">
            <input type="hidden" name="slug" value="{{ $page->slug }}">
            <input type="hidden" name="category" value="{{ $page->category ?: 'Informasi' }}">
            <input type="hidden" name="content" value="{{ $page->content ?: 'FAQ Structured Content' }}">

            {{-- TAB NAVIGASI RINGKAS --}}
            <div class="inline-flex flex-wrap items-center gap-1 p-1 rounded-2xl bg-white border border-slate-200/90 shadow-2xs">
                <button type="button" @click="activeTab = 'items'"
                        :class="activeTab === 'items' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Daftar Pertanyaan (FAQ)</span>
                    <span :class="activeTab === 'items' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="items.length"></span>
                </button>
                <button type="button" @click="activeTab = 'header'"
                        :class="activeTab === 'header' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Header &amp; Kategori</span>
                    <span :class="activeTab === 'header' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                          class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="availableCategories.length"></span>
                </button>
                <button type="button" @click="activeTab = 'cta'"
                        :class="activeTab === 'cta' ? 'bg-[#007b83] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50'"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <span>Kotak CTA Bantuan</span>
                </button>
            </div>

            {{-- TAB 1: DAFTAR PERTANYAAN (FAQ) --}}
            <div x-show="activeTab === 'items'" class="space-y-4 text-xs">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-5 sm:p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Daftar Pertanyaan &amp; Jawaban</h2>
                            <p class="text-[11px] text-slate-400 mt-0.5">
                                Tambah, ubah, urutkan, atau hapus pertanyaan yang tampil pada halaman publik FAQ.
                            </p>
                        </div>
                        <button type="button" @click="addItem()"
                                class="px-4 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer shrink-0">
                            + Tambah Pertanyaan
                        </button>
                    </div>

                    {{-- Filter & Pencarian Internal CMS --}}
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <input type="text"
                               x-model="searchQuery"
                               placeholder="Cari pertanyaan atau jawaban di daftar ini..."
                               class="flex-1 px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:bg-white focus:ring-2 focus:ring-teal-600 outline-none">
                        <select x-model="filterCategory"
                                class="sm:w-52 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-teal-600 outline-none">
                            <option value="Semua">Semua Kategori</option>
                            <template x-for="cat in availableCategories" :key="cat">
                                <option :value="cat" x-text="cat"></option>
                            </template>
                        </select>
                    </div>

                    {{-- Daftar Kartu Item FAQ --}}
                    <div class="space-y-3">
                        <template x-for="(item, idx) in items" :key="item._uid">
                            <div x-show="matchesFilter(item)"
                                 class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-teal-100/80 text-[#007b83] text-[10.5px] font-extrabold"
                                              x-text="'FAQ #' + (idx + 1)"></span>
                                        <span x-show="item.category"
                                              class="text-[11px] font-semibold text-slate-500"
                                              x-text="item.category"></span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" @click="moveItem(idx, -1)" :disabled="idx === 0"
                                                title="Geser ke atas"
                                                class="px-2 py-1 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 disabled:opacity-40 font-bold text-[11px] transition cursor-pointer">
                                            ↑
                                        </button>
                                        <button type="button" @click="moveItem(idx, 1)" :disabled="idx === items.length - 1"
                                                title="Geser ke bawah"
                                                class="px-2 py-1 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 disabled:opacity-40 font-bold text-[11px] transition cursor-pointer">
                                            ↓
                                        </button>
                                        <button type="button" @click="removeItem(idx)"
                                                class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                                    <div class="md:col-span-4">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Kategori</label>
                                        <select :name="'faq[items][' + idx + '][category]'" x-model="item.category"
                                                class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-teal-600 outline-none">
                                            <template x-for="cat in availableCategories" :key="cat">
                                                <option :value="cat" x-text="cat"></option>
                                            </template>
                                            <template x-if="item.category && !availableCategories.includes(item.category)">
                                                <option :value="item.category" x-text="item.category"></option>
                                            </template>
                                        </select>
                                    </div>
                                    <div class="md:col-span-8">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Pertanyaan *</label>
                                        <input type="text" :name="'faq[items][' + idx + '][q]'" x-model="item.q"
                                               placeholder="Contoh: Bagaimana cara mendaftar di poliklinik spesialis?"
                                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-teal-600 outline-none">
                                    </div>
                                    <div class="md:col-span-12">
                                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Jawaban *</label>
                                        <textarea :name="'faq[items][' + idx + '][a]'" x-model="item.a" rows="3"
                                                  placeholder="Tuliskan jawaban lengkap dan jelas untuk pertanyaan di atas..."
                                                  class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-slate-700 focus:ring-2 focus:ring-teal-600 outline-none"></textarea>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <div x-show="items.length === 0" x-cloak
                             class="p-8 rounded-2xl border border-dashed border-slate-300 text-center space-y-2">
                            <p class="font-bold text-slate-700">Belum ada pertanyaan FAQ</p>
                            <p class="text-[11px] text-slate-400">Klik tombol "+ Tambah Pertanyaan" di atas untuk menambahkan item pertama.</p>
                        </div>

                        <div x-show="items.length > 0 && visibleItemCount === 0" x-cloak
                             class="p-6 rounded-2xl border border-dashed border-slate-300 text-center space-y-2">
                            <p class="font-bold text-slate-700">Tidak ada pertanyaan yang cocok dengan filter</p>
                            <button type="button" @click="searchQuery = ''; filterCategory = 'Semua';"
                                    class="px-3.5 py-1.5 rounded-xl bg-teal-50 text-[#007b83] font-bold text-xs cursor-pointer">
                                Reset Filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 2: HEADER & KATEGORI --}}
            <div x-show="activeTab === 'header'" x-cloak class="space-y-5 text-xs">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="border-b border-slate-100 pb-2.5">
                        <h2 class="text-sm font-extrabold text-slate-900">Header Banner &amp; Status Publikasi</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Mengatur judul banner atas, deskripsi singkat, dan visibilitas halaman FAQ.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Halaman *</label>
                            <input type="text" name="title" value="{{ old('title', $page->title ?: 'FAQ (Tanya Jawab)') }}" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div class="flex items-end">
                            <label class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer w-full">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $page->is_active))
                                       class="rounded border-slate-300 text-[#007b83] focus:ring-teal-600">
                                <span class="text-xs font-bold text-slate-700">Aktifkan halaman ini di website publik</span>
                            </label>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Banner</label>
                            <textarea name="description" rows="2"
                                      placeholder="Jawaban atas pertanyaan yang paling sering diajukan mengenai layanan, pendaftaran, BPJS, dan fasilitas RSUD R.A.A. Tjokronegoro."
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ old('description', $page->description) }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Placeholder Kotak Pencarian</label>
                            <input type="text" name="faq[search_placeholder]" value="{{ $faqData['search_placeholder'] ?? '' }}"
                                   placeholder="Cari pertanyaan... (misal: BPJS, IGD, jadwal dokter, parkir)"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Kategori Filter FAQ</h2>
                            <p class="text-[11px] text-slate-400 mt-0.5">Tombol "Semua" ditambahkan otomatis di awal daftar kategori pada halaman publik.</p>
                        </div>
                        <button type="button" @click="addCategory()"
                                class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer">
                            + Tambah Kategori
                        </button>
                    </div>

                    <div class="space-y-2">
                        <template x-for="(cat, idx) in categories" :key="idx">
                            <div class="flex items-center gap-2">
                                <input type="text" :name="'faq[categories][' + idx + ']'" x-model="categories[idx]"
                                       placeholder="Nama kategori (misal: Poliklinik, BPJS & Asuransi)"
                                       class="flex-1 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-teal-600 outline-none">
                                <button type="button" @click="moveCategory(idx, -1)" :disabled="idx === 0"
                                        title="Geser ke atas"
                                        class="px-2.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 disabled:opacity-40 font-bold text-xs transition cursor-pointer">↑</button>
                                <button type="button" @click="moveCategory(idx, 1)" :disabled="idx === categories.length - 1"
                                        title="Geser ke bawah"
                                        class="px-2.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 disabled:opacity-40 font-bold text-xs transition cursor-pointer">↓</button>
                                <button type="button" @click="removeCategory(idx)"
                                        class="px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition cursor-pointer">✕</button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- TAB 3: KOTAK CTA BANTUAN --}}
            <div x-show="activeTab === 'cta'" x-cloak class="space-y-5 text-xs">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4">
                    <div class="border-b border-slate-100 pb-2.5">
                        <h2 class="text-sm font-extrabold text-slate-900">Kotak Bantuan Lanjutan (Bagian Bawah FAQ)</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Nomor tujuan tombol WhatsApp otomatis mengikuti Pengaturan Kontak RSUD.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Kotak CTA</label>
                            <input type="text" name="faq[cta_title]" value="{{ $faqData['cta_title'] ?? '' }}"
                                   placeholder="Masih Punya Pertanyaan Lain?"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
                            <textarea name="faq[cta_description]" rows="2"
                                      placeholder="Tim layanan informasi kami siap membantu menjawab pertanyaan Anda."
                                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ $faqData['cta_description'] ?? '' }}</textarea>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Label Tombol Utama</label>
                            <input type="text" name="faq[cta_contact_label]" value="{{ $faqData['cta_contact_label'] ?? '' }}"
                                   placeholder="Hubungi Kami"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Tautan Tombol Utama</label>
                            <input type="text" name="faq[cta_contact_url]" value="{{ $faqData['cta_contact_url'] ?? '/hubungi' }}"
                                   placeholder="/hubungi"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Label Tombol WhatsApp</label>
                            <input type="text" name="faq[cta_whatsapp_label]" value="{{ $faqData['cta_whatsapp_label'] ?? '' }}"
                                   placeholder="💬 WhatsApp CS"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
                        </div>
                    </div>
                </div>
            </div>

            {{-- STICKY SAVE BAR --}}
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-lg flex items-center justify-between gap-4 sticky bottom-4 z-20">
                <span class="text-xs text-slate-500">Perubahan langsung diterapkan ke halaman publik FAQ.</span>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer shrink-0">
                    ✓ Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
