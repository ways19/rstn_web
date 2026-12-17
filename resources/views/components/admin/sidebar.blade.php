<!-- Mobile Backdrop Overlay -->
<div x-show="mobileSidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0" @click="mobileSidebarOpen = false"
    class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs z-30 lg:hidden" style="display: none;"></div>

<!-- AdminKit Sidebar with Collapsible State & 3-Level Dropdown -->
<aside
    class="fixed inset-y-0 left-0 z-40 w-72 bg-[#222e3c] text-[#adb5bd] flex flex-col justify-between transition-all duration-300 ease-in-out"
    :class="[
        mobileSidebarOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full',
        sidebarCollapsed ? 'lg:-translate-x-full' : 'lg:translate-x-0'
    ]">

    <div id="admin-sidebar-scroll" x-init="const saved = sessionStorage.getItem('rstn_admin_sidebar_scroll');
    const restoreScroll = () => {
        if (saved !== null) {
            $el.scrollTop = parseInt(saved, 10) || 0;
        } else {
            const active = $el.querySelector('[data-sidebar-active], .adminkit-sidebar-active');
            if (active) {
                active.scrollIntoView({ block: 'center' });
            }
        }
    };
    $nextTick(() => {
        restoreScroll();
        requestAnimationFrame(restoreScroll);
    });"
        @scroll.passive="sessionStorage.setItem('rstn_admin_sidebar_scroll', $el.scrollTop)"
        class="flex-grow overflow-y-auto">
        <!-- Sidebar Brand Header (Clean: Title & Kabupaten Purworejo) -->
        <div class="h-20 flex items-center px-4 border-b border-slate-800/80">
            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center space-x-3 text-white hover:text-white transition group w-full">
                <img src="{{ asset('logo.png') }}" alt="Logo Purworejo"
                    class="w-10 h-10 object-contain drop-shadow-md flex-shrink-0 transition-transform group-hover:scale-105">
                <div class="flex flex-col min-w-0 flex-1">
                    <div class="font-bold text-[14px] text-white tracking-tight leading-tight whitespace-nowrap"
                        title="RSUD R.A.A. Tjokronegoro">
                        RSUD R.A.A. Tjokronegoro
                    </div>
                    <div class="text-[11.5px] text-slate-400 font-medium tracking-wide mt-1 whitespace-nowrap">
                        Kabupaten Purworejo
                    </div>
                </div>
            </a>
            <!-- Close Button on Mobile -->
            <button type="button" @click="mobileSidebarOpen = false"
                class="lg:hidden text-slate-400 hover:text-white p-1.5 rounded-lg focus:outline-none ml-2 cursor-pointer"
                aria-label="Close Sidebar">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="pb-6">
            <!-- Group 1: Pages -->
            <div class="px-6 pt-5 pb-2 text-xs font-bold text-[#889097] uppercase tracking-wider">
                Halaman Utama
            </div>

            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center space-x-3.5 px-6 py-3.5 text-sm md:text-[15px] transition {{ request()->routeIs('admin.dashboard') ? 'adminkit-sidebar-active' : 'hover:text-[#e9ecef] hover:bg-slate-800/30' }}">
                <svg class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-[#3b7ddd]' : 'text-[#889097]' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                    </path>
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- Group 2: Pelayanan & Pasien -->
            @canany(['manage_services', 'manage_beds', 'manage_doctors', 'manage_inpatient_tariff', 'manage_complaints',
                'manage_inquiries', 'manage_conflict_of_interest', 'manage_wbs', 'manage_gratification'])
                <div class="px-6 pt-5 pb-2 text-xs font-bold text-[#889097] uppercase tracking-wider">
                    Pelayanan & Aduan
                </div>
            @endcanany

            <!-- MENU GROUP: Pelayanan RS (Clean 2-Level: Layanan, Dokter, Kamar, Tarif Rawat Inap) -->
            @canany(['manage_services', 'manage_beds', 'manage_doctors', 'manage_inpatient_tariff'])
                <div>
                    <!-- LEVEL 1 BUTTON -->
                    <button type="button" @click="toggle('pelayanan')"
                        class="w-full flex items-center justify-between px-6 py-3.5 text-sm md:text-[15px] transition text-left hover:text-[#e9ecef] hover:bg-slate-800/30 cursor-pointer"
                        :class="openMenus['pelayanan'] ? 'text-[#e9ecef] font-semibold' : ''">
                        <div class="flex items-center space-x-3.5">
                            <svg class="w-5 h-5 text-[#889097]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                                </path>
                            </svg>
                            <span>Pelayanan RS</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200"
                            :class="openMenus['pelayanan'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </button>

                    <!-- LEVEL 2 CONTAINER -->
                    <div x-show="openMenus['pelayanan']" x-transition
                        class="bg-[#1b2531]/70 border-l-2 border-[#3b7ddd]/40 ml-5 pl-2 space-y-1 py-1"
                        style="display: none;">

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

                        @can('manage_inpatient_tariff')
                            <a href="{{ route('admin.inpatient-tariff.index') }}"
                                class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.inpatient-tariff.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                <span>Tarif Rawat Inap</span>
                            </a>
                        @endcan

                    </div>
                </div>
            @endcanany

            <!-- MENU GROUP: Aduan Masyarakat (Dropdown Induk dengan 5 Sub-Menu) -->
            @canany(['manage_complaints', 'manage_inquiries', 'manage_conflict_of_interest', 'manage_wbs',
                'manage_gratification'])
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
                    $totalNewAduan =
                        (auth()->user()?->can('manage_complaints') ? $newComplaintsCount : 0) +
                        (auth()->user()?->can('manage_inquiries') ? $newInquiriesCount : 0) +
                        (auth()->user()?->can('manage_conflict_of_interest') ? $newCoiCount : 0) +
                        (auth()->user()?->can('manage_wbs') ? $newWbsCount : 0) +
                        (auth()->user()?->can('manage_gratification') ? $newGratificationCount : 0);
                    $wbsPage = \App\Models\Page::where('slug', 'whistle-blowing-system')->first();
                @endphp
                <div>
                    <!-- LEVEL 1 BUTTON: ADUAN -->
                    <button type="button" @click="toggle('aduan')"
                        class="w-full flex items-center justify-between px-6 py-3.5 text-sm md:text-[15px] transition text-left hover:text-[#e9ecef] hover:bg-slate-800/30 cursor-pointer"
                        :class="openMenus['aduan'] ? 'text-[#e9ecef] font-semibold' : ''">
                        <div class="flex items-center space-x-3.5">
                            <svg class="w-5 h-5 text-[#889097]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                                </path>
                            </svg>
                            <span>Aduan</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            @if ($totalNewAduan > 0)
                                <span
                                    class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white animate-pulse">
                                    {{ $totalNewAduan }}
                                </span>
                            @endif
                            <svg class="w-4 h-4 transition-transform duration-200"
                                :class="openMenus['aduan'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </div>
                    </button>

                    <!-- LEVEL 2 CONTAINER: 4 SUB-MENU SESUAI WEB PUBLIK -->
                    <div x-show="openMenus['aduan']" x-transition
                        class="bg-[#1b2531]/70 border-l-2 border-[#3b7ddd]/40 ml-5 pl-2 space-y-1 py-1"
                        style="display: none;">

                        {{-- 1. Pengaduan Layanan Umum --}}
                        @can('manage_complaints')
                            <a href="{{ route('admin.complaints.index') }}"
                                class="flex items-center justify-between px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.complaints.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                                <div class="flex items-center space-x-2.5">
                                    <span class="w-2 h-2 rounded-full bg-teal-400"></span>
                                    <span>Pengaduan Layanan Umum</span>
                                </div>
                                @if ($newComplaintsCount > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white">
                                        {{ $newComplaintsCount }}
                                    </span>
                                @endif
                            </a>
                        @endcan

                        {{-- 2. Lapor Benturan Kepentingan --}}
                        @can('manage_conflict_of_interest')
                            <a href="{{ route('admin.conflict-reports.index') }}"
                                class="flex items-center justify-between px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.conflict-reports.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                                <div class="flex items-center space-x-2.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                    <span>Lapor Benturan Kepentingan</span>
                                </div>
                                @if ($newCoiCount > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-white">
                                        {{ $newCoiCount }}
                                    </span>
                                @endif
                            </a>
                        @endcan

                        {{-- 3. Whistle Blowing System (WBS) --}}
                        @can('manage_wbs')
                            <a href="{{ route('admin.wbs-reports.index') }}"
                                class="flex items-center justify-between px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.wbs-reports.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                                <div class="flex items-center space-x-2.5">
                                    <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                                    <span>Whistle Blowing System (WBS)</span>
                                </div>
                                @if ($newWbsCount > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white">
                                        {{ $newWbsCount }}
                                    </span>
                                @endif
                            </a>
                        @endcan

                        {{-- 4. Laporan Gratifikasi (UPG) --}}
                        @can('manage_gratification')
                            <a href="{{ route('admin.gratification-reports.index') }}"
                                class="flex items-center justify-between px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.gratification-reports.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                                <div class="flex items-center space-x-2.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                    <span>Laporan Gratifikasi (UPG)</span>
                                </div>
                                @if ($newGratificationCount > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500 text-white">
                                        {{ $newGratificationCount }}
                                    </span>
                                @endif
                            </a>
                        @endcan

                        {{-- 5. Hubungi Kami --}}
                        @can('manage_inquiries')
                            <a href="{{ route('admin.inquiries.index') }}"
                                class="flex items-center justify-between px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.inquiries.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                                <div class="flex items-center space-x-2.5">
                                    <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                                    <span>Hubungi Kami</span>
                                </div>
                                @if ($newInquiriesCount > 0)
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
            @canany(['manage_posts', 'manage_banners', 'manage_about', 'manage_pages', 'manage_ppid_public_info',
                'manage_ppid_requests', 'manage_ppid_objections', 'manage_diklat_education', 'manage_diklat_training',
                'manage_diklat_attendance', 'manage_siputri'])
                <div class="px-6 pt-5 pb-2 text-xs font-bold text-[#889097] uppercase tracking-wider">
                    Informasi & Konten
                </div>
            @endcanany

            {{-- MENU UTAMA: Konten Beranda --}}
            @can('manage_banners')
                <a href="{{ route('admin.home-content.index') }}"
                    @if (request()->routeIs('admin.home-content.*', 'admin.banners.*', 'admin.offers.*')) data-sidebar-active="true" @endif
                    class="flex items-center space-x-3.5 px-6 py-3.5 text-sm md:text-[15px] transition {{ request()->routeIs('admin.home-content.*', 'admin.banners.*', 'admin.offers.*') ? 'adminkit-sidebar-active' : 'hover:text-[#e9ecef] hover:bg-slate-800/30' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.home-content.*', 'admin.banners.*', 'admin.offers.*') ? 'text-[#3b7ddd]' : 'text-[#889097]' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    <span>Konten Beranda</span>
                </a>
            @endcan

            {{-- MENU UTAMA: Berita Rumah Sakit --}}
            @can('manage_posts')
                <a href="{{ route('admin.posts.index') }}"
                    @if (request()->routeIs('admin.posts.*')) data-sidebar-active="true" @endif
                    class="flex items-center space-x-3.5 px-6 py-3.5 text-sm md:text-[15px] transition {{ request()->routeIs('admin.posts.*') ? 'adminkit-sidebar-active' : 'hover:text-[#e9ecef] hover:bg-slate-800/30' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.posts.*') ? 'text-[#3b7ddd]' : 'text-[#889097]' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z">
                        </path>
                    </svg>
                    <span>Berita Rumah Sakit</span>
                </a>
            @endcan

            {{-- MENU UTAMA: Profil RS (Tentang Kami) --}}
            @can('manage_about')
                <a href="{{ route('admin.about.index') }}"
                    @if (request()->routeIs('admin.about.*')) data-sidebar-active="true" @endif
                    class="flex items-center space-x-3.5 px-6 py-3.5 text-sm md:text-[15px] transition {{ request()->routeIs('admin.about.*') ? 'adminkit-sidebar-active' : 'hover:text-[#e9ecef] hover:bg-slate-800/30' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.about.*') ? 'text-[#3b7ddd]' : 'text-[#889097]' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                    <span>Profil RS (Tentang Kami)</span>
                </a>
            @endcan

            {{-- MENU UTAMA: Daftar Halaman --}}
            @can('manage_pages')
                <a href="{{ route('admin.pages.index', ['tab' => 'pages']) }}"
                    @if (
                        (request()->routeIs('admin.pages.*') && !in_array(request('tab'), ['sections', 'documents'])) ||
                            request()->routeIs('admin.media.*')) data-sidebar-active="true" @endif
                    class="flex items-center space-x-3.5 px-6 py-3.5 text-sm md:text-[15px] transition {{ (request()->routeIs('admin.pages.*') && !in_array(request('tab'), ['sections', 'documents'])) || request()->routeIs('admin.media.*') ? 'adminkit-sidebar-active' : 'hover:text-[#e9ecef] hover:bg-slate-800/30' }}">
                    <svg class="w-5 h-5 {{ (request()->routeIs('admin.pages.*') && !in_array(request('tab'), ['sections', 'documents'])) || request()->routeIs('admin.media.*') ? 'text-[#3b7ddd]' : 'text-[#889097]' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z">
                        </path>
                    </svg>
                    <span>Daftar Halaman</span>
                </a>
            @endcan

            {{-- DROPDOWN: Layanan PPID (Clean 2-Level) --}}
            @canany(['manage_ppid_public_info', 'manage_ppid_requests', 'manage_ppid_objections'])
                <div>
                    <button type="button" @click="toggle('menu_ppid')"
                        class="w-full flex items-center justify-between px-6 py-3.5 text-sm md:text-[15px] transition text-left hover:text-[#e9ecef] hover:bg-slate-800/30 cursor-pointer"
                        :class="openMenus['menu_ppid'] ? 'text-[#e9ecef] font-semibold' : ''">
                        <div class="flex items-center space-x-3.5">
                            <svg class="w-5 h-5 text-[#889097]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            <span>Layanan PPID</span>
                        </div>

                        <svg class="w-4 h-4 transition-transform duration-200"
                            :class="openMenus['menu_ppid'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>

                    <div x-show="openMenus['menu_ppid']" x-transition
                        class="bg-[#1b2531]/70 border-l-2 border-[#3b7ddd]/40 ml-5 pl-2 space-y-1 py-1"
                        style="display: none;">
                        @can('manage_ppid_public_info')
                            <a href="{{ route('admin.pages.index', ['tab' => 'sections']) }}"
                                @if (
                                    (request()->routeIs('admin.pages.index') && in_array(request('tab'), ['sections', 'documents'])) ||
                                        request()->routeIs('admin.page-sections.*', 'admin.ppid-documents.*')) data-sidebar-active="true" @endif
                                class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm transition rounded-lg {{ (request()->routeIs('admin.pages.index') && in_array(request('tab'), ['sections', 'documents'])) || request()->routeIs('admin.page-sections.*', 'admin.ppid-documents.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                                <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
                                <span>Kelola Informasi Publik</span>
                            </a>
                        @endcan

                        @can('manage_ppid_requests')
                            <a href="{{ route('admin.ppid.information.index') }}"
                                @if (request()->routeIs('admin.ppid.information.*', 'admin.ppid.requests.*')) data-sidebar-active="true" @endif
                                class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.ppid.information.*', 'admin.ppid.requests.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                <span>Permohonan Informasi</span>
                            </a>
                        @endcan

                        <!-- LEVEL 2 ITEM C: Halaman Terpusat (Pages Master) -->
                        <a href="{{ route('admin.pages.index') }}"
                            class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm hover:text-white transition {{ request()->routeIs('admin.pages*') ? 'text-white font-bold bg-slate-800/40 rounded-lg' : 'text-[#adb5bd]' }}">
                            <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
                            <span>Halaman & Dokumen (Pages)</span>
                        </a>

                        @if (Route::has('admin.referensi.index'))
                            <!-- LEVEL 2 ITEM D: Tab & Referensi Dinamis (Menu & Link) -->
                            <a href="{{ route('admin.referensi.index') }}"
                                class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm hover:text-white transition {{ request()->routeIs('admin.referensi*') ? 'text-white font-bold bg-slate-800/40 rounded-lg' : 'text-[#adb5bd]' }}">
                                <span class="w-2 h-2 rounded-full bg-teal-400"></span>
                                <span>Tab & Referensi Menu</span>
                            </a>
                        @endif

                    </div>
                </div>
            @endcanany

            {{-- DROPDOWN: Pendidikan & Pelatihan / Diklat (Clean 2-Level) --}}
            @canany(['manage_diklat_education', 'manage_diklat_training', 'manage_diklat_attendance'])
                <div>
                    <button type="button" @click="toggle('menu_diklat')"
                        class="w-full flex items-center justify-between px-6 py-3.5 text-sm md:text-[15px] transition text-left hover:text-[#e9ecef] hover:bg-slate-800/30 cursor-pointer"
                        :class="openMenus['menu_diklat'] ? 'text-[#e9ecef] font-semibold' : ''">
                        <div class="flex items-center space-x-3.5">
                            <svg class="w-5 h-5 text-[#889097]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222">
                                </path>
                            </svg>
                            <span>Pendidikan & Pelatihan</span>
                        </div>

                        <svg class="w-4 h-4 transition-transform duration-200"
                            :class="openMenus['menu_diklat'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>

                    <div x-show="openMenus['menu_diklat']" x-transition
                        class="bg-[#1b2531]/70 border-l-2 border-[#3b7ddd]/40 ml-5 pl-2 space-y-1 py-1"
                        style="display: none;">
                        @can('manage_diklat_education')
                            <a href="{{ route('admin.diklat.registrations.education.index') }}"
                                @if (request()->routeIs('admin.diklat.registrations.education.*')) data-sidebar-active="true" @endif
                                class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.diklat.registrations.education.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                                <span class="w-2 h-2 rounded-full bg-teal-400"></span>
                                <span>Pendaftaran Pendidikan</span>
                            </a>
                        @endcan

                        @can('manage_diklat_training')
                            <a href="{{ route('admin.diklat.registrations.training.index') }}"
                                @if (request()->routeIs('admin.diklat.registrations.training.*')) data-sidebar-active="true" @endif
                                class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.diklat.registrations.training.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                                <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                                <span>Pendaftaran Pelatihan</span>
                            </a>
                        @endcan

                        @can('manage_diklat_attendance')
                            <a href="{{ route('admin.diklat.attendances.index') }}"
                                @if (request()->routeIs('admin.diklat.attendances.*')) data-sidebar-active="true" @endif
                                class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.diklat.attendances.*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                <span>Rekap Absensi Pelatihan</span>
                            </a>
                        @endcan
                    </div>
                </div>
            @endcanany

            {{-- MENU UTAMA: SI PUTRI (Arsip Digital) --}}
            @can('manage_siputri')
                <a href="{{ route('admin.siputri.index') }}"
                    @if (request()->routeIs('admin.siputri.*')) data-sidebar-active="true" @endif
                    class="flex items-center space-x-3.5 px-6 py-3.5 text-sm md:text-[15px] transition {{ request()->routeIs('admin.siputri.*') ? 'adminkit-sidebar-active' : 'hover:text-[#e9ecef] hover:bg-slate-800/30' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.siputri.*') ? 'text-[#3b7ddd]' : 'text-[#889097]' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                    </svg>
                    <span>SI PUTRI (Arsip)</span>
                </a>
            @endcan

            <!-- Group 4: Master & Pengaturan -->
            @canany(['manage_settings', 'manage_menus', 'manage_users', 'manage_roles'])
                <div class="px-6 pt-5 pb-2 text-xs font-bold text-[#889097] uppercase tracking-wider">
                    Master & Pengaturan
                </div>
            @endcanany

            {{-- DIRECT LINK: Identitas & Kontak Website --}}
            @can('manage_settings')
                <a href="{{ route('admin.settings.index') }}"
                    @if (request()->routeIs('admin.settings.*')) data-sidebar-active="true" @endif
                    class="flex items-center space-x-3.5 px-6 py-3.5 text-sm md:text-[15px] transition {{ request()->routeIs('admin.settings.*') ? 'adminkit-sidebar-active' : 'hover:text-[#e9ecef] hover:bg-slate-800/30' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.settings.*') ? 'text-[#3b7ddd]' : 'text-[#889097]' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span>Identitas &amp; Kontak Website</span>
                </a>
            @endcan

            {{-- DIRECT LINK: Navigasi Website Publik --}}
            @can('manage_menus')
                <a href="{{ route('admin.menus.index') }}"
                    @if (request()->routeIs('admin.menus*')) data-sidebar-active="true" @endif
                    class="flex items-center space-x-3.5 px-6 py-3.5 text-sm md:text-[15px] transition {{ request()->routeIs('admin.menus*') ? 'adminkit-sidebar-active' : 'hover:text-[#e9ecef] hover:bg-slate-800/30' }}">
                    <svg class="w-5 h-5 {{ request()->routeIs('admin.menus*') ? 'text-[#3b7ddd]' : 'text-[#889097]' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <span>Navigasi Website</span>
                </a>
            @endcan

            {{-- DROPDOWN: Petugas & Hak Akses (Clean 2-Level) --}}
            @canany(['manage_users', 'manage_roles'])
                <div>
                    <button type="button" @click="toggle('rbac')"
                        class="w-full flex items-center justify-between px-6 py-3.5 text-sm md:text-[15px] transition text-left hover:text-[#e9ecef] hover:bg-slate-800/30 cursor-pointer"
                        :class="openMenus['rbac'] ? 'text-[#e9ecef] font-semibold' : ''">
                        <div class="flex items-center space-x-3.5">
                            <svg class="w-5 h-5 text-[#889097]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                </path>
                            </svg>
                            <span>Petugas &amp; Hak Akses</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200"
                            :class="openMenus['rbac'] ? 'rotate-90 text-[#3b7ddd]' : 'text-slate-500'" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>

                    <div x-show="openMenus['rbac']" x-transition
                        class="bg-[#1b2531]/70 border-l-2 border-[#3b7ddd]/40 ml-5 pl-2 space-y-1 py-1"
                        style="display: none;">
                        @can('manage_users')
                            <a href="{{ route('admin.users.index') }}"
                                @if (request()->routeIs('admin.users*')) data-sidebar-active="true" @endif
                                class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.users*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                                <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                <span>Manajemen Petugas &amp; Admin</span>
                            </a>
                        @endcan
                        @can('manage_roles')
                            <a href="{{ route('admin.roles.index') }}"
                                @if (request()->routeIs('admin.roles*')) data-sidebar-active="true" @endif
                                class="flex items-center space-x-2.5 px-3.5 py-2.5 text-sm transition rounded-lg {{ request()->routeIs('admin.roles*') ? 'text-white font-bold bg-[#3b7ddd]/20' : 'text-[#adb5bd] hover:text-white hover:bg-slate-800/40' }}">
                                <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                                <span>Peran &amp; Hak Akses (RBAC)</span>
                            </a>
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
                RBAC: <span
                    class="text-amber-400 font-semibold">{{ auth()->user()?->roles?->first()?->label ?? 'Super Administrator' }}</span>
            </div>
        </div>

    </div>
</aside>
