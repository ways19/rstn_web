<<<<<<< HEAD
<x-layouts.admin title="Pengaturan Umum Website & RS">
<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Pengaturan Website & Identitas RS</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola identitas resmi rumah sakit, kontak darurat, jam layanan, alamat peta, dan media sosial resmi.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 shadow-sm transition">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Lihat Website Publik
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center gap-3 text-emerald-800 text-xs">
        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span class="font-medium">{{ session('success') }}</span>
    </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6 text-xs">
        @csrf

        <!-- 1. Identitas Rumah Sakit -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-teal-50 text-[#007b83] flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-800">1. Identitas Resmi Rumah Sakit</h2>
                    <p class="text-[11px] text-slate-500">Informasi nama instansi, slogan visi, kelas RS, dan nama pimpinan.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Resmi Rumah Sakit</label>
                    <input type="text" name="site_name" value="{{ $settings['site_name'] ?? 'RSUD R.A.A. Tjokronegoro Purworejo' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 font-medium">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Slogan / Tagline Instansi</label>
                    <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Status Akreditasi</label>
                    <input type="text" name="accreditation" value="{{ $settings['accreditation'] ?? 'Terakreditasi Paripurna (KARS)' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Kelas Rumah Sakit</label>
                    <input type="text" name="hospital_class" value="{{ $settings['hospital_class'] ?? 'Rumah Sakit Umum Daerah Kelas C' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600">
                </div>

                <div class="md:col-span-2">
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap Direktur RS</label>
                    <input type="text" name="director_name" value="{{ $settings['director_name'] ?? 'dr. Nunik Sulistyaningsih, M.Sc' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 font-medium">
                </div>
            </div>
        </div>

        <!-- 2. Kontak & Jam Operasional -->
        <div id="kontak" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-800">2. Kontak Resmi & Jam Operasional</h2>
                    <p class="text-[11px] text-slate-500">Nomor telepon call center, hotline IGD 24 jam, WhatsApp aduan, dan jam poli.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Nomor Telepon Utama / Operator</label>
                    <input type="text" name="phone" value="{{ $settings['phone'] ?? '(0275) 2973040' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Hotline IGD 24 Jam (Darurat)</label>
                    <input type="text" name="emergency_phone" value="{{ $settings['emergency_phone'] ?? '(0275) 2973040' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-red-600 text-red-600 font-semibold">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">WhatsApp Center / Aduan Pasien</label>
                    <input type="text" name="whatsapp" value="{{ $settings['whatsapp'] ?? '08112521118' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-emerald-600 text-emerald-700 font-semibold">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Email Resmi RS</label>
                    <input type="email" name="email" value="{{ $settings['email'] ?? 'rsud.tjokronegoro@purworejokab.go.id' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Jam Pelayanan Poliklinik</label>
                    <input type="text" name="hours_clinic" value="{{ $settings['hours_clinic'] ?? 'Senin - Kamis: 07.30 - 13.00, Jumat - Sabtu: 07.30 - 11.30 WIB' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Layanan IGD & Ambulans</label>
                    <input type="text" name="hours_emergency" value="{{ $settings['hours_emergency'] ?? 'Setiap Hari 24 Jam Non-Stop' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600">
                </div>
            </div>
        </div>

        <!-- 3. Alamat & Google Maps -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-800">3. Alamat Fisik & Peta Lokasi</h2>
                    <p class="text-[11px] text-slate-500">Alamat lengkap instansi dan embed iframe Google Maps.</p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Alamat Lengkap Rumah Sakit</label>
                    <textarea name="address" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600">{{ $settings['address'] ?? '' }}</textarea>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">URL Embed Google Maps</label>
                    <textarea name="maps_embed" rows="3" placeholder="https://www.google.com/maps/embed?..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 font-mono">{{ $settings['maps_embed'] ?? '' }}</textarea>
                    <p class="text-[10px] text-slate-400 mt-1">Salin hanya URL yang ada di dalam atribut <code>src="..."</code> dari kode embed Google Maps.</p>
                </div>
            </div>
        </div>

        <!-- 4. Media Sosial Resmi -->
        <div id="sosmed" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-lg bg-pink-50 text-pink-600 flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-800">4. Akun Media Sosial Resmi</h2>
                    <p class="text-[11px] text-slate-500">Tautan profil media sosial rumah sakit yang tampil pada header dan footer website.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Facebook URL</label>
                    <input type="url" name="facebook_url" value="{{ $settings['facebook_url'] ?? 'https://www.facebook.com/rsud.tjokronegoro/' }}" placeholder="https://facebook.com/..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-600">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Instagram URL</label>
                    <input type="url" name="instagram_url" value="{{ $settings['instagram_url'] ?? 'https://www.instagram.com/rsud.tjokronegoro/' }}" placeholder="https://instagram.com/..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-pink-600">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">YouTube Channel URL</label>
                    <input type="url" name="youtube_url" value="{{ $settings['youtube_url'] ?? 'https://www.youtube.com/@rsud.tjokronegoro' }}" placeholder="https://youtube.com/..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-red-600">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">TikTok URL (Opsional)</label>
                    <input type="url" name="tiktok_url" value="{{ $settings['tiktok_url'] ?? '' }}" placeholder="https://tiktok.com/@..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-slate-600">
                </div>
            </div>
        </div>

        <!-- Tombol Simpan -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <button type="submit" class="inline-flex items-center gap-2 px-7 py-3 bg-[#007b83] hover:bg-[#005b64] text-white font-bold rounded-xl shadow-md transition text-xs cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Simpan Seluruh Pengaturan
=======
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
    <div class="w-full space-y-5"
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
>>>>>>> ddf58804377bb5de7a5973c331dc6ca1479658ec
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
