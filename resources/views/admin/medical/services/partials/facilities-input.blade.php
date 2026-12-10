@php
    $initialFacilities = [];
    if (old('facilities_json')) {
        $decoded = json_decode(old('facilities_json'), true);
        if (is_array($decoded)) {
            $initialFacilities = $decoded;
        }
    } elseif (isset($service)) {
        $initialFacilities = $service->getStructuredFacilities();
    } elseif (old('facilities_text')) {
        foreach (explode("\n", old('facilities_text')) as $line) {
            $line = trim($line);
            if ($line === '') continue;
            if (str_contains($line, ':')) {
                [$t, $d] = explode(':', $line, 2);
                $initialFacilities[] = ['title' => trim($t), 'description' => trim($d)];
            } else {
                $initialFacilities[] = ['title' => $line, 'description' => ''];
            }
        }
    }

    if (empty($initialFacilities)) {
        $initialFacilities = [
            ['title' => '', 'description' => '']
        ];
    }

    $isChildService = (isset($service) && !empty($service->parent_id)) || (request()->has('parent_id') && request('parent_id') != '');
@endphp

<div
    x-data="{
        items: {{ Js::from($initialFacilities) }},
        hasParent() {
            return (typeof isChild !== 'undefined') ? Boolean(isChild) : {{ $isChildService ? 'true' : 'false' }};
        },
        autoResize(el) {
            if (!el) return;
            el.style.height = 'auto';
            el.style.height = Math.max(el.scrollHeight, 36) + 'px';
        },
        resizeAll() {
            this.$nextTick(() => {
                this.$el.querySelectorAll('textarea').forEach(t => this.autoResize(t));
            });
        },
        addItem() {
            this.items.push({ title: '', description: '' });
            this.resizeAll();
        },
        removeItem(index) {
            if (this.items.length <= 1) {
                this.items = [{ title: '', description: '' }];
                this.resizeAll();
                return;
            }
            this.items.splice(index, 1);
            this.resizeAll();
        },
        moveUp(index) {
            if (index > 0) {
                const temp = this.items[index];
                this.items.splice(index, 1);
                this.items.splice(index - 1, 0, temp);
                this.resizeAll();
            }
        },
        moveDown(index) {
            if (index < this.items.length - 1) {
                const temp = this.items[index];
                this.items.splice(index, 1);
                this.items.splice(index + 1, 0, temp);
                this.resizeAll();
            }
        }
    }"
    x-init="resizeAll()"
    @resize.window.debounce.100ms="resizeAll()"
    class="space-y-2"
>
    <!-- Hidden input to serialize JSON for backend -->
    <input type="hidden" name="facilities_json" :value="JSON.stringify(items)">

    <!-- Header bar ringkas -->
    <div class="flex items-center justify-between">
        <div>
            <label class="block font-bold text-slate-800 uppercase tracking-wider text-xs">
                Fasilitas &amp; Tindakan Medis
            </label>
            <p class="text-[11px] text-slate-500" x-text="hasParent() ? 'Seluruh poin &amp; penjelasan pelayanan tampil lengkap di halaman detail web publik.' : 'Poin #1, #2, #3 otomatis tampil pada kartu depan; seluruh poin &amp; deskripsi tampil lengkap di halaman detail.'">
                {{ $isChildService ? 'Seluruh poin & penjelasan pelayanan tampil lengkap di halaman detail web publik.' : 'Poin #1, #2, #3 otomatis tampil pada kartu depan; seluruh poin & deskripsi tampil lengkap di halaman detail.' }}
            </p>
        </div>
        <div class="flex items-center gap-1.5 shrink-0">
            <span class="text-[10px] font-bold text-teal-800 bg-teal-50 border border-teal-200 px-2 py-0.5 rounded-full" x-text="items.filter(i => i.title.trim()).length + ' Fasilitas'"></span>
        </div>
    </div>

    <!-- Tabel Ringkas Modern -->
    <div class="border border-slate-200 rounded-xl overflow-hidden bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-[10.5px] font-bold text-slate-600 border-b border-slate-200 uppercase tracking-wider">
                    <tr>
                        <th class="py-2 px-2.5 w-12 text-center">No</th>
                        <th class="py-2 px-3 w-4/12 sm:w-5/12">Nama Fasilitas / Tindakan *</th>
                        <th class="py-2 px-3">Deskripsi / Penjelasan Pelayanan</th>
                        <th class="py-2 px-2 w-20 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="(item, index) in items" :key="index">
                        <tr class="hover:bg-slate-50/70 transition">
                            <!-- Nomor & Indikator Card -->
                            <td class="py-2 px-2 text-center align-top pt-2.5">
                                <span
                                    :class="(!hasParent() && index < 3) ? 'bg-teal-50 text-teal-800 border-teal-300 font-bold' : 'bg-slate-100 text-slate-500 border-slate-200 font-medium'"
                                    class="inline-flex items-center justify-center w-6 h-6 rounded-lg text-[10.5px] border font-mono"
                                    :title="(!hasParent() && index < 3) ? 'Tampil di Kartu Preview & Halaman Detail' : 'Tampil di Halaman Detail'"
                                    x-text="index + 1"
                                ></span>
                            </td>

                            <!-- Input Nama Fasilitas -->
                            <td class="py-2 px-2 align-top">
                                <input
                                    type="text"
                                    x-model="item.title"
                                    placeholder="Contoh: Ruang Resusitasi Bedah..."
                                    class="w-full px-2.5 py-1.5 bg-slate-50/60 focus:bg-white rounded-lg border border-slate-200 text-xs font-semibold text-slate-800 placeholder-slate-400 focus:ring-1 focus:ring-teal-600 focus:outline-none transition"
                                >
                            </td>

                            <!-- Input Deskripsi Fasilitas -->
                            <td class="py-2 px-2 align-top">
                                <textarea
                                    x-model="item.description"
                                    x-init="$nextTick(() => autoResize($el))"
                                    @input="autoResize($el)"
                                    rows="1"
                                    placeholder="Penjelasan detail fasilitas/tindakan..."
                                    class="w-full px-2.5 py-1.5 bg-slate-50/60 focus:bg-white rounded-lg border border-slate-200 text-xs text-slate-700 placeholder-slate-400 focus:ring-1 focus:ring-teal-600 focus:outline-none transition leading-relaxed min-h-[36px] resize-none overflow-hidden [field-sizing:content]"
                                ></textarea>
                            </td>

                            <!-- Tombol Naik, Turun, Hapus -->
                            <td class="py-2 px-2 text-center align-top pt-2">
                                <div class="inline-flex items-center gap-0.5 bg-slate-100 p-0.5 rounded-lg border border-slate-200">
                                    <button
                                        type="button"
                                        @click="moveUp(index)"
                                        :disabled="index === 0"
                                        :class="index === 0 ? 'opacity-20 cursor-not-allowed' : 'hover:bg-white text-slate-600 hover:text-slate-900'"
                                        class="w-5 h-5 rounded flex items-center justify-center text-[10px] transition cursor-pointer"
                                        title="Pindah ke Atas"
                                    >▲</button>
                                    <button
                                        type="button"
                                        @click="moveDown(index)"
                                        :disabled="index === items.length - 1"
                                        :class="index === items.length - 1 ? 'opacity-20 cursor-not-allowed' : 'hover:bg-white text-slate-600 hover:text-slate-900'"
                                        class="w-5 h-5 rounded flex items-center justify-center text-[10px] transition cursor-pointer"
                                        title="Pindah ke Bawah"
                                    >▼</button>
                                    <button
                                        type="button"
                                        @click="removeItem(index)"
                                        class="w-5 h-5 rounded flex items-center justify-center text-[11px] text-rose-500 hover:bg-rose-50 hover:text-rose-700 transition cursor-pointer"
                                        title="Hapus baris ini"
                                    >✕</button>
                                </div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <!-- Footer Bar: Tombol Tambah Baris -->
        <div class="px-3 py-2 bg-slate-50/80 border-t border-slate-200/80 flex items-center justify-between">
            <button
                type="button"
                @click="addItem()"
                class="px-3 py-1.5 rounded-lg bg-white hover:bg-teal-50 border border-slate-200 hover:border-teal-300 text-teal-800 text-xs font-semibold transition flex items-center gap-1.5 cursor-pointer shadow-2xs"
            >
                <span class="font-bold">+</span>
                <span>Tambah Baris Fasilitas</span>
            </button>
            <span class="text-[10.5px] text-slate-400 hidden sm:inline" x-text="hasParent() ? 'Seluruh poin fasilitas/tindakan di atas tampil lengkap di halaman detail.' : 'Poin nomor 1, 2, dan 3 berlatar hijau adalah yang tampil di preview kartu.'">
                {{ $isChildService ? 'Seluruh poin fasilitas/tindakan di atas tampil lengkap di halaman detail.' : 'Poin nomor 1, 2, dan 3 berlatar hijau adalah yang tampil di preview kartu.' }}
            </span>
        </div>
    </div>
</div>
