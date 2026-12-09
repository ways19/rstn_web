<!-- Mobile Backdrop Overlay -->
<div x-show="mobileSidebarOpen" 
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="mobileSidebarOpen = false" 
     class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-30 lg:hidden"
     style="display: none;"></div>

<!-- AdminKit Sidebar with Collapsible State & 3-Level Dropdown -->
<aside class="fixed inset-y-0 left-0 z-40 w-72 bg-[#222e3c] text-[#adb5bd] flex flex-col justify-between transition-all duration-300 ease-in-out"
       :class="[
           mobileSidebarOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full',
           sidebarCollapsed ? 'lg:-translate-x-full' : 'lg:translate-x-0'
       ]">
    
    <div class="flex-grow overflow-y-auto">
        <!-- Sidebar Brand Header (Clean: Title & Kabupaten Purworejo) -->
        <div class="h-20 flex items-center px-4 border-b border-slate-800/80">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 text-white hover:text-white transition group w-full">
                <img src="{{ asset('logo.png') }}" alt="Logo Purworejo" class="w-10 h-10 object-contain drop-shadow-md flex-shrink-0 transition-transform group-hover:scale-105">
                <div class="flex flex-col min-w-0 flex-1">
                    <div class="font-bold text-[14px] text-white tracking-tight leading-tight whitespace-nowrap" title="RSUD R.A.A. Tjokronegoro">
                        RSUD R.A.A. Tjokronegoro
                    </div>
                    <div class="text-[11.5px] text-slate-400 font-medium tracking-wide mt-1 whitespace-nowrap">
                        Kabupaten Purworejo
                    </div>
                </div>
            </a>
            <!-- Close Button on Mobile -->
            <button type="button" @click="mobileSidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white p-1.5 rounded-lg focus:outline-none ml-2 cursor-pointer" aria-label="Close Sidebar">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="pb-6">
            <!-- Group 1: Pages -->
            <div class="px-6 pt-5 pb-2 text-xs font-bold text-[#889097] uppercase tracking-wider">
                Halaman Utama
            </div>
            
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3.5 px-6 py-3.5 text-sm md:text-[15px] transition {{ request()->routeIs('admin.dashboard') ? 'adminkit-sidebar-active' : 'hover:text-[#e9ecef] hover:bg-slate-800/30' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-[#3b7ddd]' : 'text-[#889097]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>Dashboard</span>
            </a>

            <!-- Group 2: Pelayanan & Pasien -->
            @canany(['manage_services', 'manage_beds', 'manage_doctors', 'manage_pages', 'manage_complaints'])
                <div class="px-6 pt-5 pb-2 text-xs font-bold text-[#889097] uppercase tracking-wider">
                    Pelayanan & Aduan
                </div>
            @endcanany

            <!-- MENU GROUP: Pelayanan RS (Clean 2-Level: Layanan, Dokter, Kamar, Tarif Rawat Inap) -->
            @canany(['manage_services', 'manage_beds', 'manage_doctors', 'manage_pages'])
            <div>
                <!-- LEVEL 1 BUTTON -->
                <button type="button" @click="toggle('pelayanan')" 
                        class="w-full flex items-center justify-between px-6 py-3.5 text-sm md:text-[15px] transition text-left hover:text-[#e9ecef] hover:bg-slate-800/30 cursor-pointer"
                        :class="openMenus['pelayanan'] ? 'text-[#e9ecef] font-semibold' : ''">
                    <div class="flex items-center space-x-3.5">
                        <svg class="w-5 h-5 text-[#889097]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                        <span>Pelayanan RS</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="openMenus['pelayanan'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>

                <!-- LEVEL 2 CONTAINER -->
                <div x-show="openMenus['pelayanan']" x-transition class="bg-[#1b2531]/70 border-l-2 border-[#3b7ddd]/40 ml-5 pl-2 space-y-1 py-1" style="display: none;">
                    
                    @can('manage_services')
                    <a href="{{ route('admin.services.index') }}" 
                       class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.services.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                        <span class="w-2 h-2 rounded-full bg-teal-400"></span>
                        <span>Layanan & Poliklinik</span>
                    </a>
                    @endcan

                    @can('manage_doctors')
                    <a href="{{ route('admin.doctors.index') }}" 
                       class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.doctors.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>Dokter & Jadwal Praktik</span>
                    </a>
                    @endcan

                    @can('manage_beds')
                    <a href="{{ route('admin.beds.index') }}" 
                       class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.beds.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                        <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                        <span>Kamar & Tempat Tidur</span>
                    </a>
                    @endcan

                    @canany(['manage_beds', 'manage_pages'])
                    <a href="{{ route('admin.inpatient-tariff.index') }}" 
                       class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.inpatient-tariff.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                        <span>Tarif Rawat Inap</span>
                    </a>
                    @endcanany

                </div>
            </div>
            @endcanany

            <!-- MENU GROUP: Aduan Masyarakat (Dropdown Induk dengan 4 Sub-Menu) -->
            @canany(['manage_complaints', 'manage_conflict_of_interest'])
            @php
                $newComplaintsCount = \App\Models\Complaint::where('status', 'baru')->count();
                $newCoiCount = \App\Models\ConflictOfInterest::where('status', 'baru')->count();
                $newWbsCount = \App\Models\WhistleblowingReport::where('status', 'baru')->count();
                $newInquiriesCount = \Illuminate\Support\Facades\Schema::hasTable('admin_inquiries')
                    ? \App\Models\AdminInquiry::where('status', 'baru')->count()
                    : 0;
                $newGratificationCount = \Illuminate\Support\Facades\Schema::hasTable('gratification_reports')
                    ? \App\Models\GratificationReport::where('status', 'baru')->count()
                    : 0;
                $totalNewAduan = $newComplaintsCount + $newCoiCount + $newWbsCount + $newInquiriesCount + $newGratificationCount;
                $wbsPage = \App\Models\Page::where('slug', 'whistle-blowing-system')->first();
            @endphp
            <div>
                <!-- LEVEL 1 BUTTON: ADUAN -->
                <button type="button" @click="toggle('aduan')" 
                        class="w-full flex items-center justify-between px-6 py-3.5 text-sm md:text-[15px] transition text-left hover:text-[#e9ecef] hover:bg-slate-800/30 cursor-pointer"
                        :class="openMenus['aduan'] ? 'text-[#e9ecef] font-semibold' : ''">
                    <div class="flex items-center space-x-3.5">
                        <svg class="w-5 h-5 text-[#889097]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                        <span>Aduan</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        @if($totalNewAduan > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white animate-pulse">
                                {{ $totalNewAduan }}
                            </span>
                        @endif
                        <svg class="w-4 h-4 transition-transform duration-200" :class="openMenus['aduan'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </button>

                <!-- LEVEL 2 CONTAINER: 4 SUB-MENU SESUAI WEB PUBLIK -->
                <div x-show="openMenus['aduan']" x-transition class="bg-[#1b2531]/70 border-l-2 border-[#3b7ddd]/40 ml-5 pl-2 space-y-1 py-1" style="display: none;">
                    
                    {{-- 1. Pengaduan Layanan Umum --}}
                    @can('manage_complaints')
                    <a href="{{ route('admin.complaints.index') }}" 
                       class="flex items-center justify-between px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.complaints.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                        <div class="flex items-center space-x-2.5">
                            <span class="w-2 h-2 rounded-full bg-teal-400"></span>
                            <span>Pengaduan Layanan Umum</span>
                        </div>
                        @if($newComplaintsCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white">
                                {{ $newComplaintsCount }}
                            </span>
                        @endif
                    </a>
                    @endcan

                    {{-- 2. Lapor Benturan Kepentingan --}}
                    @canany(['manage_complaints', 'manage_conflict_of_interest'])
                    <a href="{{ route('admin.conflict-reports.index') }}" 
                       class="flex items-center justify-between px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.conflict-reports.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                        <div class="flex items-center space-x-2.5">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            <span>Lapor Benturan Kepentingan</span>
                        </div>
                        @if($newCoiCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-white">
                                {{ $newCoiCount }}
                            </span>
                        @endif
                    </a>
                    @endcanany

                    {{-- 3. Whistle Blowing System (WBS) --}}
                    @canany(['manage_complaints', 'manage_conflict_of_interest'])
                    <a href="{{ route('admin.wbs-reports.index') }}" 
                       class="flex items-center justify-between px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.wbs-reports.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                        <div class="flex items-center space-x-2.5">
                            <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                            <span>Whistle Blowing System (WBS)</span>
                        </div>
                        @if($newWbsCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white">
                                {{ $newWbsCount }}
                            </span>
                        @endif
                    </a>
                    @endcanany

                    {{-- 4. Laporan Gratifikasi (UPG) --}}
                    @canany(['manage_complaints', 'manage_conflict_of_interest'])
                    <a href="{{ route('admin.gratification-reports.index') }}" 
                       class="flex items-center justify-between px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.gratification-reports.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                        <div class="flex items-center space-x-2.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span>Laporan Gratifikasi (UPG)</span>
                        </div>
                        @if($newGratificationCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500 text-white">
                                {{ $newGratificationCount }}
                            </span>
                        @endif
                    </a>
                    @endcanany

                    {{-- 5. Hubungi Kami --}}
                    @can('manage_complaints')
                    <a href="{{ route('admin.inquiries.index') }}" 
                       class="flex items-center justify-between px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.inquiries.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                        <div class="flex items-center space-x-2.5">
                            <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                            <span>Hubungi Kami</span>
                        </div>
                        @if($newInquiriesCount > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-500 text-white">
                                {{ $newInquiriesCount }}
                            </span>
                        @endif
                    </a>
                    @endcan

                </div>
            </div>
            @endcanany

            <!-- Group 3: Informasi & Publikasi -->
            @canany(['manage_posts', 'manage_banners', 'manage_pages', 'manage_settings'])
                <div class="px-6 pt-5 pb-2 text-xs font-bold text-[#889097] uppercase tracking-wider">
                    Informasi & Konten
                </div>
            @endcanany

            {{-- MENU UTAMA: Daftar Halaman (Direct Link) --}}
            @can('manage_pages')
            <a href="{{ route('admin.pages.index', ['tab' => 'pages']) }}"
               class="flex items-center space-x-3.5 px-6 py-3.5 text-sm md:text-[15px] transition {{ (request()->routeIs('admin.pages.*') && !in_array(request('tab'), ['sections', 'documents'])) ? 'adminkit-sidebar-active' : 'hover:text-[#e9ecef] hover:bg-slate-800/30' }}">
                <svg class="w-5 h-5 {{ (request()->routeIs('admin.pages.*') && !in_array(request('tab'), ['sections', 'documents'])) ? 'text-[#3b7ddd]' : 'text-[#889097]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
                </svg>
                <span>Daftar Halaman</span>
            </a>
            @endcan

            {{-- DROPDOWN 3A: Beranda (Berita RS, Konten Beranda, Profil RS / Tentang Kami) --}}
            @canany(['manage_posts', 'manage_banners', 'manage_settings'])
            <div>
                {{-- LEVEL 1 BUTTON: BERANDA --}}
                <button
                    type="button"
                    @click="toggle('ppid')"
                    class="w-full flex items-center justify-between px-6 py-3.5 text-sm md:text-[15px] transition text-left hover:text-[#e9ecef] hover:bg-slate-800/30 cursor-pointer"
                    :class="openMenus['ppid'] ? 'text-[#e9ecef] font-semibold' : ''"
                >
                    <div class="flex items-center space-x-3.5">
                        <svg class="w-5 h-5 text-[#889097]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        <span>Beranda</span>
                    </div>

                    <svg
                        class="w-4 h-4 transition-transform duration-200"
                        :class="openMenus['ppid'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>

                {{-- LEVEL 2 CONTAINER: DIRECT FLAT LINKS --}}
                <div
                    x-show="openMenus['ppid']"
                    x-transition
                    class="bg-[#1b2531]/70 border-l-2 border-[#3b7ddd]/40 ml-5 pl-2 space-y-1 py-1"
                    style="display: none;"
                >
                    @can('manage_banners')
                    <a href="{{ route('admin.home-content.index') }}" 
                       class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.home-content.*') || request()->routeIs('admin.banners.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                        <span>Konten Beranda</span>
                    </a>
                    @endcan

                    @can('manage_settings')
                    <a href="{{ route('admin.about.index') }}" 
                       class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.about.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                        <span class="w-2 h-2 rounded-full bg-teal-400"></span>
                        <span>Profil RS (Tentang Kami)</span>
                    </a>
                    @endcan

                    @can('manage_posts')
                    <a href="{{ route('admin.posts.index') }}" 
                       class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.posts.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>Berita Rumah Sakit</span>
                    </a>
                    @endcan
                </div>
            </div>
            @endcanany

            {{-- DROPDOWN 3C: Layanan PPID --}}
            @can('manage_pages')
            <div>
                {{-- LEVEL 1 BUTTON: LAYANAN PPID --}}
                <button
                    type="button"
                    @click="toggle('menu_ppid')"
                    class="w-full flex items-center justify-between px-6 py-3.5 text-sm md:text-[15px] transition text-left hover:text-[#e9ecef] hover:bg-slate-800/30 cursor-pointer"
                    :class="openMenus['menu_ppid'] ? 'text-[#e9ecef] font-semibold' : ''"
                >
                    <div class="flex items-center space-x-3.5">
                        <svg class="w-5 h-5 text-[#889097]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span>Layanan PPID</span>
                    </div>

                    <svg
                        class="w-4 h-4 transition-transform duration-200"
                        :class="openMenus['menu_ppid'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>

                {{-- LEVEL 2 CONTAINER LAYANAN PPID --}}
                <div
                    x-show="openMenus['menu_ppid']"
                    x-transition
                    class="bg-[#1b2531]/70 border-l-2 border-[#3b7ddd]/40 ml-5 pl-2 space-y-1 py-1"
                    style="display: none;"
                >
                    {{-- KELOLA INFORMASI PUBLIK --}}
                    <a
                        href="{{ route('admin.pages.index', ['tab' => 'sections']) }}"
                        class="w-full flex items-center space-x-2.5 px-3.5 py-2.5 text-sm hover:text-white transition {{ (request()->routeIs('admin.pages.index') && in_array(request('tab'), ['sections', 'documents'])) || request()->routeIs('admin.page-sections.*', 'admin.ppid-documents.*') ? 'text-white font-bold' : 'text-[#adb5bd]' }}"
                    >
                        <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
                        <span>Kelola Informasi Publik</span>
                    </a>

                    {{-- PARENT B: PERMOHONAN INFORMASI --}}
                    <div>
                        <button
                            type="button"
                            @click="toggle('ppid_permohonan_menu')"
                            class="w-full flex items-center justify-between px-3.5 py-2.5 text-sm hover:text-white transition text-left cursor-pointer"
                            :class="openMenus['ppid_permohonan_menu'] ? 'text-white font-bold' : 'text-[#adb5bd]'"
                        >
                            <span class="flex items-center space-x-2.5">
                                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                <span>Permohonan Informasi</span>
                            </span>

                            <svg
                                class="w-3.5 h-3.5 transition-transform duration-200"
                                :class="openMenus['ppid_permohonan_menu'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>

                        <div
                            x-show="openMenus['ppid_permohonan_menu']"
                            x-transition
                            class="pl-7 pr-3 py-1.5 space-y-2 text-sm"
                            style="display: none;"
                        >
                            <a
                                href="{{ route('admin.ppid.information.index') }}"
                                class="block {{ request()->routeIs('admin.ppid.information.*') ? 'text-cyan-300 font-bold' : 'text-slate-300 font-medium' }} hover:text-white transition py-0.5"
                            >
                                • Permohonan Informasi
                            </a>

                            <a
                                href="{{ route('admin.ppid.objections.index') }}"
                                class="block {{ request()->routeIs('admin.ppid.objections.*') ? 'text-cyan-300 font-bold' : 'text-slate-300 font-medium' }} hover:text-white transition py-0.5"
                            >
                                • Pengajuan Keberatan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endcan

            {{-- 3-LEVEL DROPDOWN 3D: Pendidikan & Pelatihan (Diklat) --}}
            @can('manage_pages')
            <div>
                {{-- LEVEL 1 BUTTON: PENDIDIKAN & PELATIHAN (DIKLAT) --}}
                <button
                    type="button"
                    @click="toggle('menu_diklat')"
                    class="w-full flex items-center justify-between px-6 py-3.5 text-sm md:text-[15px] transition text-left hover:text-[#e9ecef] hover:bg-slate-800/30 cursor-pointer"
                    :class="openMenus['menu_diklat'] ? 'text-[#e9ecef] font-semibold' : ''"
                >
                    <div class="flex items-center space-x-3.5">
                        <svg class="w-5 h-5 text-[#889097]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path>
                        </svg>
                        <span>Pendidikan & Pelatihan</span>
                    </div>

                    <svg
                        class="w-4 h-4 transition-transform duration-200"
                        :class="openMenus['menu_diklat'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>

                {{-- LEVEL 2 CONTAINER --}}
                <div
                    x-show="openMenus['menu_diklat']"
                    x-transition
                    class="bg-[#1b2531]/70 border-l-2 border-[#3b7ddd]/40 ml-5 pl-2 space-y-1 py-1"
                    style="display: none;"
                >
                    {{-- SUBMENU A: PENDAFTARAN DIKLAT --}}
                    <div>
                        <button
                            type="button"
                            @click="toggle('diklat_pendaftaran')"
                            class="w-full flex items-center justify-between px-3.5 py-2.5 text-sm hover:text-white transition text-left cursor-pointer"
                            :class="openMenus['diklat_pendaftaran'] ? 'text-white font-bold' : 'text-[#adb5bd]'"
                        >
                            <span class="flex items-center space-x-2.5">
                                <span class="w-2 h-2 rounded-full bg-teal-400"></span>
                                <span>Pendaftaran Diklat</span>
                            </span>

                            <svg
                                class="w-3.5 h-3.5 transition-transform duration-200"
                                :class="openMenus['diklat_pendaftaran'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>

                        <div
                            x-show="openMenus['diklat_pendaftaran']"
                            x-transition
                            class="pl-7 pr-3 py-1.5 space-y-2 text-sm"
                            style="display: none;"
                        >
                            <a
                                href="{{ route('admin.diklat.registrations.education.index') }}"
                                class="block {{ request()->routeIs('admin.diklat.registrations.education.*') ? 'text-cyan-300 font-bold' : 'text-slate-300 font-medium' }} hover:text-white transition py-0.5"
                            >
                                • Pendaftaran Pendidikan
                            </a>

                            <a
                                href="{{ route('admin.diklat.registrations.training.index') }}"
                                class="block {{ request()->routeIs('admin.diklat.registrations.training.*') ? 'text-cyan-300 font-bold' : 'text-slate-300 font-medium' }} hover:text-white transition py-0.5"
                            >
                                • Pendaftaran Pelatihan
                            </a>
                        </div>
                    </div>

                    {{-- SUBMENU B: ABSENSI PELATIHAN --}}
                    <div>
                        <button
                            type="button"
                            @click="toggle('diklat_absensi')"
                            class="w-full flex items-center justify-between px-3.5 py-2.5 text-sm hover:text-white transition text-left cursor-pointer"
                            :class="openMenus['diklat_absensi'] ? 'text-white font-bold' : 'text-[#adb5bd]'"
                        >
                            <span class="flex items-center space-x-2.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                <span>Absensi Pelatihan</span>
                            </span>

                            <svg
                                class="w-3.5 h-3.5 transition-transform duration-200"
                                :class="openMenus['diklat_absensi'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>

                        <div
                            x-show="openMenus['diklat_absensi']"
                            x-transition
                            class="pl-7 pr-3 py-1.5 space-y-2 text-sm"
                            style="display: none;"
                        >
                            <a
                                href="{{ route('admin.diklat.attendances.index') }}"
                                class="block {{ request()->routeIs('admin.diklat.attendances.*') ? 'text-cyan-300 font-bold' : 'text-slate-300 font-medium' }} hover:text-white transition py-0.5"
                            >
                                • Rekap Absensi Pelatihan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endcan

            {{-- MENU UTAMA: SI PUTRI (Arsip Digital) --}}
            @can('manage_pages')
            <a href="{{ route('admin.siputri.index') }}"
               class="flex items-center space-x-3.5 px-6 py-3.5 text-sm md:text-[15px] transition {{ request()->routeIs('admin.siputri.*') ? 'adminkit-sidebar-active' : 'hover:text-[#e9ecef] hover:bg-slate-800/30' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('admin.siputri.*') ? 'text-[#3b7ddd]' : 'text-[#889097]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                </svg>
                <span>SI PUTRI (Arsip)</span>
            </a>
            @endcan


            <!-- Group 4: Master & Pengaturan -->
            @canany(['manage_settings', 'manage_users', 'manage_banners'])
                <div class="px-6 pt-5 pb-2 text-xs font-bold text-[#889097] uppercase tracking-wider">
                    Master & Pengaturan
                </div>
            @endcanany

            <!-- 3-LEVEL DROPDOWN 4: Pengaturan & Sistem -->
            @canany(['manage_settings', 'manage_users', 'manage_banners'])
            <div>
                <!-- LEVEL 1 BUTTON -->
                <button type="button" @click="toggle('pengaturan')" 
                        class="w-full flex items-center justify-between px-6 py-3.5 text-sm md:text-[15px] transition text-left hover:text-[#e9ecef] hover:bg-slate-800/30 cursor-pointer"
                        :class="openMenus['pengaturan'] ? 'text-[#e9ecef] font-semibold' : ''">
                    <div class="flex items-center space-x-3.5">
                        <svg class="w-5 h-5 text-[#889097]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>Master & Sistem</span>
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="openMenus['pengaturan'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>

                <!-- LEVEL 2 CONTAINER -->
                <div x-show="openMenus['pengaturan']" x-transition class="bg-[#1b2531]/70 border-l-2 border-[#3b7ddd]/40 ml-5 pl-2 space-y-1 py-1" style="display: none;">
                    
                    @can('manage_settings')
                    <!-- LEVEL 2 ITEM: Modul & Navigasi -->
                    <div>
                        <button type="button" @click="toggle('modul_nav')" 
                                class="w-full flex items-center justify-between px-3.5 py-2.5 text-sm hover:text-white transition text-left cursor-pointer"
                                :class="openMenus['modul_nav'] ? 'text-white font-bold' : 'text-[#adb5bd]'">
                            <span class="flex items-center space-x-2.5">
                                <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
                                <span>Modul & Navigasi</span>
                            </span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenus['modul_nav'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>

                        <!-- LEVEL 3 ITEMS FOR MODUL & NAVIGASI -->
                        <div x-show="openMenus['modul_nav']" x-transition class="pl-7 pr-3 py-1.5 space-y-2 text-sm" style="display: none;">
                            <a href="{{ route('admin.modules.index') }}" class="block {{ request()->routeIs('admin.modules*') ? 'text-cyan-300 font-bold' : 'text-slate-300 font-medium' }} hover:text-white transition py-0.5">• Pengelolaan Modul</a>
                            <a href="{{ route('admin.menus.index') }}" class="block {{ request()->routeIs('admin.menus*') ? 'text-cyan-300 font-bold' : 'text-slate-300 font-medium' }} hover:text-white transition py-0.5">• Pengelolaan Menu (Navigasi)</a>
                        </div>
                    </div>
                    @endcan

                    @can('manage_settings')
                    <!-- LEVEL 2 ITEM B: Pengaturan Website & Profil -->
                    <div>
                        <button type="button" @click="toggle('sistem')" 
                                class="w-full flex items-center justify-between px-3.5 py-2.5 text-sm hover:text-white transition text-left cursor-pointer"
                                :class="openMenus['sistem'] ? 'text-white font-bold' : 'text-[#adb5bd]'">
                            <span class="flex items-center space-x-2.5">
                                <span class="w-2 h-2 rounded-full bg-blue-400"></span>
                                <span>Pengaturan Sistem</span>
                            </span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenus['sistem'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>

                        <!-- LEVEL 3 ITEMS FOR PENGATURAN -->
                        <div x-show="openMenus['sistem']" x-transition class="pl-7 pr-3 py-1.5 space-y-2 text-sm" style="display: none;">
                            <a href="{{ route('admin.settings.index') }}" class="block {{ request()->routeIs('admin.settings.*') ? 'text-blue-300 font-bold' : 'text-slate-300 font-medium' }} hover:text-white transition py-0.5">• Identitas &amp; Kontak Website</a>
                        </div>
                    </div>
                    @endcan

                    @can('manage_users')
                    <!-- LEVEL 2 ITEM C: Hak Akses & Peran (RBAC) -->
                    <div>
                        <button type="button" @click="toggle('rbac')" 
                                class="w-full flex items-center justify-between px-3.5 py-2.5 text-sm hover:text-white transition text-left cursor-pointer"
                                :class="openMenus['rbac'] ? 'text-white font-bold' : 'text-[#adb5bd]'">
                            <span class="flex items-center space-x-2.5">
                                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                <span>Hak Akses & Role</span>
                            </span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="openMenus['rbac'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>

                        <!-- LEVEL 3 ITEMS FOR RBAC -->
                        <div x-show="openMenus['rbac']" x-transition class="pl-7 pr-3 py-1.5 space-y-2 text-sm" style="display: none;">
                            <a href="{{ route('admin.users.index') }}" class="block {{ request()->routeIs('admin.users*') ? 'text-amber-300 font-bold' : 'text-slate-300 font-medium' }} hover:text-white transition py-0.5">• Manajemen Petugas & Admin</a>
                            <a href="{{ route('admin.roles.index') }}" class="block {{ request()->routeIs('admin.roles*') ? 'text-amber-300 font-bold' : 'text-slate-300 font-medium' }} hover:text-white transition py-0.5">• Peran & Hak Akses (RBAC)</a>
                            <a href="{{ route('admin.users.create') }}" class="block text-amber-300 font-semibold hover:text-white transition py-0.5">+ Tambah Pengguna Baru</a>
                        </div>
                    </div>
                    @endcan

                </div>
            </div>
            @endcanany

        </nav>

        <!-- Sidebar Footer Status -->
        <div class="p-4 border-t border-slate-800/80 bg-[#1e2936]/60">
            <div class="flex items-center space-x-2 text-xs text-slate-400">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="font-medium text-slate-300">Server SIMRS Online</span>
            </div>
            <div class="mt-1 text-[11px] text-slate-400">
                RBAC: <span class="text-amber-400 font-semibold">{{ auth()->user()?->roles?->first()?->label ?? 'Super Administrator' }}</span>
            </div>
        </div>

    </div>
</aside>
