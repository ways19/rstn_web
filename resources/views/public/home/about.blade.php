<x-layouts.app title="{{ $jenis->nama ?? 'Profil' }} — RSUD R.A.A. Tjokronegoro Purworejo" meta-description="Profil resmi, Sejarah, Visi & Misi, Jajaran Direksi, Mitra Kerja Sama, serta Maklumat Pelayanan RSUD R.A.A. Tjokronegoro Kabupaten Purworejo.">
@php
    $defaultTab = $tabs->first()?->slug ?? 'sejarah';
@endphp

<!-- Header Banner -->
<section class="bg-gradient-to-r from-slate-900 via-slate-800 to-[#0e9384] text-white py-14 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="text-xs font-bold text-teal-300 uppercase tracking-widest bg-teal-500/20 px-3 py-1 rounded-full border border-teal-400/30">Tentang Rumah Sakit</span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold mt-3 leading-tight">{{ $jenis->nama ?? 'Profil RSUD R.A.A. Tjokronegoro' }}</h1>
            <p class="text-slate-200 text-sm sm:text-base mt-3 leading-relaxed">
                {{ $jenis->deskripsi ?? 'Mengenal lebih dekat sejarah dedikasi, visi, misi, jajaran kepemimpinan, kemitraan strategis, dan maklumat komitmen mutu pelayanan kami.' }}
            </p>
        </div>
    </div>
</section>

<!-- Profile Tab Menu Section (Fully Dynamic from jenis_referensi & referensi) -->
<section class="py-12 bg-white dark:bg-slate-900 min-h-[600px]" 
         x-data="{ 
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
            <nav class="flex space-x-6 sm:space-x-8 text-sm sm:text-base whitespace-nowrap -mb-px" aria-label="Tabs Profil">
                @foreach($tabs as $tab)
                    <button type="button" 
                            @click="setTab('{{ $tab->slug }}')"
                            :class="activeTab === '{{ $tab->slug }}' ? 'text-blue-600 dark:text-blue-400 border-b-2 border-blue-600 dark:border-blue-400 font-bold' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 border-b-2 border-transparent font-medium'"
                            class="py-3 px-1 transition duration-150 cursor-pointer">
                        {{ $tab->nama }}
                    </button>
                @endforeach
            </nav>
        </div>

        <!-- Dynamic Tab Contents -->
        <div class="mt-8 sm:mt-10">
            @forelse($tabs as $tab)
                <div x-show="activeTab === '{{ $tab->slug }}'" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     style="display: none;">
                    <div class="prose max-w-none text-slate-700 dark:text-slate-200">
                        {!! $tab->page?->content ?? $tab->konten !!}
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
