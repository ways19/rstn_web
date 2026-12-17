<x-layouts.app title="{{ $jenis->nama ?? 'Profil' }} — RSUD R.A.A. Tjokronegoro Purworejo"
    meta-description="Profil resmi, Sejarah, Visi & Misi, Jajaran Direksi, Mitra Kerja Sama, serta Maklumat Pelayanan RSUD R.A.A. Tjokronegoro Kabupaten Purworejo.">
    @php
        $defaultTab = $tabs->first()?->slug ?? 'sejarah';
    @endphp

    <!-- Header Banner -->
    <section class="bg-gradient-to-r from-slate-900 via-slate-800 to-[#0e9384] text-white py-14 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span
                    class="text-xs font-bold text-teal-300 uppercase tracking-widest bg-teal-500/20 px-3 py-1 rounded-full border border-teal-400/30">Tentang
                    Rumah Sakit</span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mt-3 leading-tight">
                    {{ $jenis->nama ?? 'Profil RSUD R.A.A. Tjokronegoro' }}</h1>
                <p class="text-slate-200 text-sm sm:text-base mt-3 leading-relaxed">
                    {{ $jenis->deskripsi ?? 'Mengenal lebih dekat sejarah dedikasi, visi, misi, jajaran kepemimpinan, kemitraan strategis, dan maklumat komitmen mutu pelayanan kami.' }}
                </p>
            </div>
        </div>

        <!-- Profile Tab Menu Section (Fully Dynamic from jenis_referensi & referensi) -->
        <section class="py-12 bg-white dark:bg-slate-900 min-h-[600px]" x-data="{
            activeTab: new URLSearchParams(window.location.search).get('tab') || (window.location.hash ? window.location.hash.substring(1) : '{{ $defaultTab }}'),
            setTab(tab) {
                this.activeTab = tab;
                if (history.pushState) {
                    history.pushState(null, null, '# ' + tab);
                }
            }
        }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Tab Navigation Bar (Dynamic from Database) -->
                <div class="border-b border-slate-200 dark:border-slate-800 overflow-x-auto scrollbar-none">
                    <nav class="flex space-x-6 sm:space-x-8 text-sm sm:text-base whitespace-nowrap -mb-px"
                        aria-label="Tabs Profil">
                        @foreach ($tabs as $tab)
                            <button type="button" @click="setTab('{{ $tab->slug }}')"
                                :class="activeTab === '{{ $tab->slug }}' ?
                                    'text-blue-600 dark:text-blue-400 border-b-2 border-blue-600 dark:border-blue-400 font-bold' :
                                    'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 border-b-2 border-transparent font-medium'"
                                class="py-3 px-1 transition duration-150 cursor-pointer">
                                {{ $tab->nama }}
                            </button>
                        @endforeach
                    </nav>
                </div>
        </section>

        <!-- Dynamic Tab Contents -->
        <div class="mt-8 sm:mt-10">
            @forelse($tabs as $tab)
                <div x-show="activeTab === '{{ $tab->slug }}'" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
                    <div class="prose max-w-none text-slate-700 dark:text-slate-200">
                        @cmsHtml($tab->page?->content ?? $tab->konten)
                    </div>

                    <!-- Kartu Telepon -->
                    <div
                        class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-800/80 border border-slate-200/90 dark:border-slate-700 shadow-2xs hover:border-teal-300 transition flex items-start gap-4">
                        <div
                            class="w-11 h-11 rounded-2xl bg-teal-50 dark:bg-teal-950/70 text-[#007b83] dark:text-teal-400 border border-teal-100 dark:border-teal-800/60 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div class="space-y-0.5">
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Telepon</h3>
                            <a href="tel:{{ $telClean }}"
                                class="text-sm sm:text-base font-black text-[#007b83] dark:text-teal-400 hover:underline block">
                                {{ $siteContact['phone'] }}
                            </a>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                {{ $profile['contact_phone_note'] ?? 'Layanan 24 Jam (UGD)' }}</p>
                        </div>
                    </div>

                    <!-- Kartu Email -->
                    <div
                        class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-800/80 border border-slate-200/90 dark:border-slate-700 shadow-2xs hover:border-teal-300 transition flex items-start gap-4">
                        <div
                            class="w-11 h-11 rounded-2xl bg-teal-50 dark:bg-teal-950/70 text-[#007b83] dark:text-teal-400 border border-teal-100 dark:border-teal-800/60 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="space-y-0.5 min-w-0">
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Email</h3>
                            <a href="mailto:{{ $siteContact['email'] }}"
                                class="text-xs sm:text-sm font-semibold text-slate-700 dark:text-slate-200 hover:text-[#007b83] dark:hover:text-teal-400 transition break-all block">
                                {{ $siteContact['email'] }}
                            </a>
                        </div>
                    </div>

                    <!-- Kartu Jam Operasional -->
                    <div
                        class="p-5 rounded-2xl bg-slate-50/80 dark:bg-slate-800/80 border border-slate-200/90 dark:border-slate-700 shadow-2xs space-y-4">
                        <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200/80 dark:border-slate-700">
                            <svg class="w-5 h-5 text-[#007b83] dark:text-teal-400 shrink-0" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="text-sm font-extrabold text-slate-900 dark:text-white">Jam Operasional</h3>
                        </div>

                        <div class="space-y-3 text-xs sm:text-sm">
                            <div
                                class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-200/60 dark:border-slate-700/60">
                                <span class="text-slate-600 dark:text-slate-300 font-medium">Instalasi Gawat
                                    Darurat</span>
                                <span
                                    class="px-2.5 py-0.5 rounded-full bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 border border-rose-200/80 dark:border-rose-800 text-xs font-extrabold">
                                    {{ $profile['contact_hours_igd'] ?? '24 Jam' }}
                                </span>
                            </div>
                            <div
                                class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-200/60 dark:border-slate-700/60">
                                <span class="text-slate-600 dark:text-slate-300 font-medium">Poliklinik Rawat
                                    Jalan</span>
                                <span
                                    class="font-bold text-slate-800 dark:text-slate-100">{{ $profile['contact_hours_poli'] ?? '07:30 - 14:00' }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-600 dark:text-slate-300 font-medium">Administrasi &amp;
                                    Umum</span>
                                <span
                                    class="font-bold text-slate-800 dark:text-slate-100">{{ $profile['contact_hours_admin'] ?? 'Senin - Jumat' }}</span>
                            </div>
                        </div>
                    </div>

                </div>
            @empty
                <div class="text-center py-16 text-slate-400">
                    <p>Belum ada tab konten yang ditambahkan pada grup ini.</p>
                </div>
            @endforelse
        </div>

        </div>
    </section>
</x-layouts.app>
