@php
    $extraContacts = json_decode((string) ($settings['extra_contacts'] ?? '[]'), true);
    if (!is_array($extraContacts)) {
        $extraContacts = [];
    }
    $extraContacts = array_map(function ($item) {
        if (!is_array($item)) {
            return ['label' => '', 'type' => 'whatsapp', 'value' => '', 'placement' => 'footer_contact'];
        }
        return [
            'label' => $item['label'] ?? '',
            'type' => $item['type'] ?? 'whatsapp',
            'value' => $item['value'] ?? '',
            'placement' => $item['placement'] ?? 'footer_contact',
        ];
    }, array_values($extraContacts));
@endphp

<x-layouts.admin title="Pengaturan Umum RS">
    <div class="max-w-3xl space-y-5"
         x-data="{
             tab: 'utama',
             extras: @js($extraContacts),
             addExtra() {
                 this.extras.push({ label: '', type: 'whatsapp', value: '', placement: 'footer_contact' });
             },
             removeExtra(idx) {
                 this.extras.splice(idx, 1);
             }
         }">

        <!-- Header Ringkas -->
        <div>
            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Pengaturan Identitas &amp; Kontak</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola seluruh kontak website rumah sakit dari satu tempat.</p>
        </div>

        <!-- Tabs -->
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" @click="tab = 'utama'"
                    :class="tab === 'utama' ? 'bg-[#007b83] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:border-[#007b83]'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer">
                Kontak Utama
            </button>
            <button type="button" @click="tab = 'unit'"
                    :class="tab === 'unit' ? 'bg-[#007b83] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:border-[#007b83]'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer">
                Kontak Unit
            </button>
            <button type="button" @click="tab = 'tambahan'"
                    :class="tab === 'tambahan' ? 'bg-[#007b83] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:border-[#007b83]'"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer">
                <span>Kontak Tambahan</span>
                <span x-show="extras.length > 0"
                      :class="tab === 'tambahan' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                      class="px-1.5 py-0.5 rounded-full text-[10px]" x-text="extras.length"></span>
            </button>
        </div>

        <!-- Form Utama -->
        <form action="{{ route('admin.settings.update') }}" method="POST"
              class="bg-white dark:bg-slate-900 p-6 sm:p-7 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-2xs space-y-5 text-xs">
            @csrf

            <!-- TAB 1: KONTAK UTAMA -->
            <div x-show="tab === 'utama'" class="space-y-4">
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">Nama Rumah Sakit</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'RSUD R.A.A. Tjokronegoro' }}"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-sm focus:outline-none focus:border-[#007b83]">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">Alamat Lengkap</label>
                    <textarea name="address" rows="2"
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-sm focus:outline-none focus:border-[#007b83]">{{ $settings['address'] ?? '' }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">Telepon Utama</label>
                        <input type="text" name="phone" value="{{ $settings['phone'] ?? '(0275) 2973040' }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-sm focus:outline-none focus:border-[#007b83]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">Hotline IGD 24 Jam</label>
                        <input type="text" name="emergency_phone" value="{{ $settings['emergency_phone'] ?? '(0275) 2973040' }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-sm focus:outline-none focus:border-[#007b83]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">WhatsApp Center</label>
                        <input type="text" name="whatsapp" value="{{ $settings['whatsapp'] ?? '08112521118' }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-sm focus:outline-none focus:border-[#007b83]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">Email Resmi</label>
                        <input type="email" name="email" value="{{ $settings['email'] ?? 'rsud.tjokronegoro@purworejokab.go.id' }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-sm focus:outline-none focus:border-[#007b83]">
                    </div>
                </div>
            </div>

            <!-- TAB 2: KONTAK UNIT -->
            <div x-show="tab === 'unit'" x-cloak class="space-y-4">
                <p class="text-xs text-slate-500 bg-slate-50 px-3.5 py-2.5 rounded-xl border border-slate-200/70">
                    Opsional — jika dikosongkan, otomatis mengikuti <strong>Kontak Utama</strong>.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">WA Humas &amp; Pengaduan</label>
                        <input type="text" name="humas_whatsapp" value="{{ $settings['humas_whatsapp'] ?? '0853-2937-8495' }}"
                               placeholder="0853-2937-8495"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-sm focus:outline-none focus:border-[#007b83]">
                        <p class="text-[11px] text-slate-400 mt-1">Digunakan pada tombol WA Humas, Pengaduan, Tarif, FAQ, &amp; Informasi.</p>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">WA IGD / UGD</label>
                        <input type="text" name="igd_whatsapp" value="{{ $settings['igd_whatsapp'] ?? '' }}"
                               placeholder="Kosongkan jika hanya pakai telepon IGD"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-sm focus:outline-none focus:border-[#007b83]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">WA Layanan Diklat</label>
                        <input type="text" name="diklat_whatsapp" value="{{ $settings['diklat_whatsapp'] ?? '' }}"
                               placeholder="Ikut WA Center RS"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-sm focus:outline-none focus:border-[#007b83]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">WA Layanan Kunjungan (Jam Berkunjung)</label>
                        <input type="text" name="visiting_whatsapp" value="{{ $settings['visiting_whatsapp'] ?? '' }}"
                               placeholder="Kosongkan untuk tetap tampil Telepon Utama RS"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-sm focus:outline-none focus:border-[#007b83]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">WA Arsiparis (SI PUTRI)</label>
                        <input type="text" name="siputri_whatsapp" value="{{ $settings['siputri_whatsapp'] ?? '' }}"
                               placeholder="Ikut WA Center RS"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-sm focus:outline-none focus:border-[#007b83]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">Pesan Pembuka WA Arsiparis</label>
                        <input type="text" name="siputri_whatsapp_message"
                               value="{{ $settings['siputri_whatsapp_message'] ?? 'Halo Arsiparis RSUD R.A.A. Tjokronegoro, saya ingin berkonsultasi terkait dokumen arsip di SI PUTRI.' }}"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-sm focus:outline-none focus:border-[#007b83]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">Email PPID</label>
                        <input type="email" name="ppid_email" value="{{ $settings['ppid_email'] ?? '' }}"
                               placeholder="Ikut Email Resmi RS"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-sm focus:outline-none focus:border-[#007b83]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 dark:text-slate-200 mb-1.5">Telepon PPID</label>
                        <input type="text" name="ppid_phone" value="{{ $settings['ppid_phone'] ?? '' }}"
                               placeholder="Ikut Telepon Utama RS"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white text-sm focus:outline-none focus:border-[#007b83]">
                    </div>
                </div>
            </div>

            <!-- TAB 3: KONTAK TAMBAHAN -->
            <div x-show="tab === 'tambahan'" x-cloak class="space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-xs text-slate-500">Tambahkan kontak unit/kanal baru dan pilih halaman tempat kontak ditampilkan.</p>
                    <button type="button" @click="addExtra()"
                            class="px-3.5 py-2 rounded-xl bg-teal-50 hover:bg-teal-100 text-[#007b83] font-bold text-xs border border-teal-200 transition cursor-pointer shrink-0">
                        + Tambah Kontak
                    </button>
                </div>

                <template x-if="extras.length === 0">
                    <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 px-4 py-6 text-center text-xs text-slate-400">
                        Belum ada kontak tambahan.
                    </div>
                </template>

                <div class="space-y-3" x-show="extras.length > 0">
                    <template x-for="(item, idx) in extras" :key="idx">
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center">
                                <div class="sm:col-span-4">
                                    <input type="text" :name="'extra_contacts[' + idx + '][label]'" x-model="item.label"
                                           placeholder="Nama kanal (mis. WA Farmasi)" required
                                           class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:outline-none focus:border-[#007b83]">
                                </div>
                                <div class="sm:col-span-3">
                                    <select :name="'extra_contacts[' + idx + '][type]'" x-model="item.type"
                                            class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:outline-none focus:border-[#007b83]">
                                        <option value="whatsapp">WhatsApp</option>
                                        <option value="phone">Telepon</option>
                                        <option value="email">Email</option>
                                        <option value="link">Tautan</option>
                                    </select>
                                </div>
                                <div class="sm:col-span-4">
                                    <input type="text" :name="'extra_contacts[' + idx + '][value]'" x-model="item.value"
                                           :placeholder="item.type === 'whatsapp' ? '0812xxxxxxxx' : (item.type === 'phone' ? '(0275) xxxxxxx' : (item.type === 'email' ? 'nama@domain.go.id' : 'https://...'))"
                                           required
                                           class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs focus:outline-none focus:border-[#007b83]">
                                </div>
                                <div class="sm:col-span-1 flex sm:justify-end">
                                    <button type="button" @click="removeExtra(idx)" title="Hapus"
                                            class="px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer">
                                        ✕
                                    </button>
                                </div>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 pt-1 border-t border-slate-200/60">
                                <span class="text-[11px] font-semibold text-slate-500 shrink-0">Tampilkan di:</span>
                                <select :name="'extra_contacts[' + idx + '][placement]'" x-model="item.placement"
                                        class="sm:w-64 px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-medium text-slate-700 focus:outline-none focus:border-[#007b83]">
                                    <option value="footer_contact">Footer &amp; Hubungi Kami</option>
                                    <option value="igd">IGD / Rujukan Gawat Darurat</option>
                                    <option value="pendaftaran">Alur Pendaftaran &amp; FAQ</option>
                                    <option value="aduan">Aduan / Pengaduan</option>
                                    <option value="ppid">PPID (Profil PPID)</option>
                                    <option value="diklat">Diklat</option>
                                    <option value="siputri">SI PUTRI</option>
                                </select>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Tombol Simpan -->
            <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex justify-end">
                <button type="submit"
                        class="px-6 py-2.5 bg-[#007b83] hover:bg-[#005b64] text-white font-bold rounded-xl shadow-xs transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
