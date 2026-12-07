<x-layouts.admin title="Dashboard">
    <div class="space-y-6">

        <!-- Header Ringkas -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 dark:text-white tracking-tight">Ringkasan Dashboard</h1>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                    Pantau ketersediaan kamar, tiket layanan masuk, dan pengelolaan konten RSUD R.A.A. Tjokronegoro.
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('admin.home-content.index') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold text-white bg-[#007b83] hover:bg-[#005b64] shadow-xs transition">
                    <span>Kelola Beranda</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        <!-- 4 Kartu Statistik Utama -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <!-- KPI 1: Ketersediaan Bed -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-2xs flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Bed Tersedia</span>
                        <div class="flex items-baseline gap-1.5 mt-1.5">
                            <span class="text-3xl font-extrabold text-emerald-600 leading-none">{{ $stats['available_beds'] }}</span>
                            <span class="text-xs font-medium text-slate-400">/ {{ $stats['total_beds'] }} bed</span>
                        </div>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="w-full h-1.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                        <div class="h-full rounded-full bg-emerald-500" style="width: {{ min(100, $stats['bed_occupancy_pct']) }}%;"></div>
                    </div>
                    <div class="flex items-center justify-between text-xs gap-2">
                        <span class="text-slate-500 truncate">Terisi {{ $stats['bed_occupancy_pct'] }}%</span>
                        <a href="{{ route('admin.beds.index') }}" class="font-bold text-[#007b83] hover:underline whitespace-nowrap">Kelola &rarr;</a>
                    </div>
                </div>
            </div>

            <!-- KPI 2: Dokter & Layanan -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-2xs flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Dokter &amp; Layanan</span>
                        <div class="flex items-baseline gap-2 mt-1.5">
                            <span class="text-3xl font-extrabold text-slate-900 dark:text-white leading-none">{{ $stats['total_doctors'] }}</span>
                            <span class="text-xs font-medium text-slate-400">dokter</span>
                            <span class="text-slate-300">&bull;</span>
                            <span class="text-xl font-extrabold text-[#007b83] leading-none">{{ $stats['total_services'] }}</span>
                            <span class="text-xs font-medium text-slate-400">layanan</span>
                        </div>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-teal-50 dark:bg-teal-950/60 text-[#007b83] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs gap-2">
                    <a href="{{ route('admin.doctors.index') }}" class="font-semibold text-slate-600 dark:text-slate-300 hover:text-[#007b83] whitespace-nowrap">Jadwal Dokter</a>
                    <a href="{{ route('admin.services.index') }}" class="font-bold text-[#007b83] hover:underline whitespace-nowrap">Layanan &rarr;</a>
                </div>
            </div>

            <!-- KPI 3: Perlu Ditanggapi -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-2xs flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Perlu Ditanggapi</span>
                        <div class="flex items-baseline gap-1.5 mt-1.5">
                            <span class="text-3xl font-extrabold {{ $stats['total_pending_inbox'] > 0 ? 'text-rose-600' : 'text-slate-900 dark:text-white' }} leading-none">
                                {{ $stats['total_pending_inbox'] }}
                            </span>
                            <span class="text-xs font-medium text-slate-400">tiket baru</span>
                        </div>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs gap-2">
                    <span class="text-slate-500 truncate">Aduan, PPID &amp; Diklat</span>
                    <a href="{{ route('admin.complaints.index') }}" class="font-bold text-[#007b83] hover:underline whitespace-nowrap">Buka &rarr;</a>
                </div>
            </div>

            <!-- KPI 4: Konten & Arsip SI PUTRI -->
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-2xs flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Publikasi &amp; Arsip</span>
                        <div class="flex items-baseline gap-2 mt-1.5">
                            <span class="text-3xl font-extrabold text-slate-900 dark:text-white leading-none">{{ $stats['total_posts'] }}</span>
                            <span class="text-xs font-medium text-slate-400">berita</span>
                            <span class="text-slate-300">&bull;</span>
                            <span class="text-xl font-extrabold text-amber-600 leading-none">{{ $stats['total_archives'] }}</span>
                            <span class="text-xs font-medium text-slate-400">arsip</span>
                        </div>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs gap-2">
                    <span class="text-slate-500 truncate">
                        @if($stats['total_surveys'] > 0)
                            SI PUTRI ★ {{ number_format($stats['avg_survey_rating'], 1) }} ({{ $stats['total_surveys'] }})
                        @else
                            SI PUTRI &amp; Berita RS
                        @endif
                    </span>
                    <a href="{{ route('admin.siputri.index') }}" class="font-bold text-[#007b83] hover:underline whitespace-nowrap">SI PUTRI &rarr;</a>
                </div>
            </div>

        </div>

        <!-- Grid Utama: Antrean Masuk Terpadu (8 col) + Akses Cepat (4 col) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- KIRI: ANTREAN MASUK TERBARU (TABS) -->
            <div class="lg:col-span-8 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-2xs overflow-hidden"
                 x-data="{ inboxTab: 'aduan' }">

                <!-- Header + Tabs -->
                <div class="px-5 pt-5 pb-3 border-b border-slate-100 dark:border-slate-800 space-y-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-base font-extrabold text-slate-900 dark:text-white">Antrean Masuk Terbaru</h2>
                        <span class="text-[11px] text-slate-400">5 data terakhir per kanal</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" @click="inboxTab = 'aduan'"
                                :class="inboxTab === 'aduan' ? 'bg-[#007b83] text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200'"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">
                            <span>Aduan Pasien</span>
                            @if($stats['new_complaints'] > 0)
                                <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-rose-500 text-white">{{ $stats['new_complaints'] }}</span>
                            @endif
                        </button>

                        <button type="button" @click="inboxTab = 'tanya'"
                                :class="inboxTab === 'tanya' ? 'bg-[#007b83] text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200'"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">
                            <span>Tanya Admin</span>
                            @if($stats['new_inquiries'] > 0)
                                <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-rose-500 text-white">{{ $stats['new_inquiries'] }}</span>
                            @endif
                        </button>

                        <button type="button" @click="inboxTab = 'integritas'"
                                :class="inboxTab === 'integritas' ? 'bg-[#007b83] text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200'"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">
                            <span>Benturan &amp; WBS</span>
                            @if($stats['new_integrity'] > 0)
                                <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-rose-500 text-white">{{ $stats['new_integrity'] }}</span>
                            @endif
                        </button>

                        <button type="button" @click="inboxTab = 'ppid'"
                                :class="inboxTab === 'ppid' ? 'bg-[#007b83] text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200'"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">
                            <span>PPID</span>
                            @if($stats['new_ppid'] > 0)
                                <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-rose-500 text-white">{{ $stats['new_ppid'] }}</span>
                            @endif
                        </button>

                        <button type="button" @click="inboxTab = 'diklat'"
                                :class="inboxTab === 'diklat' ? 'bg-[#007b83] text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200'"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">
                            <span>Diklat</span>
                            @if($stats['new_diklat'] > 0)
                                <span class="px-1.5 py-0.2 rounded-full text-[10px] bg-amber-500 text-white">{{ $stats['new_diklat'] }}</span>
                            @endif
                        </button>

                        <button type="button" @click="inboxTab = 'survei'"
                                :class="inboxTab === 'survei' ? 'bg-[#007b83] text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200'"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer">
                            <span>Survei SI PUTRI</span>
                        </button>
                    </div>
                </div>

                <!-- TAB 1: ADUAN PASIEN -->
                <div x-show="inboxTab === 'aduan'">
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($latestComplaints as $comp)
                            <div class="px-5 py-3.5 hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition flex items-start justify-between gap-4">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $comp->name }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $comp->status === 'baru' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                            {{ $comp->status }}
                                        </span>
                                        <span class="text-[11px] text-slate-400">{{ $comp->created_at?->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600 dark:text-slate-300 mt-1 line-clamp-1">{{ $comp->message }}</p>
                                </div>
                                <a href="{{ route('admin.complaints.show', $comp) }}" class="text-xs font-bold text-[#007b83] hover:underline whitespace-nowrap shrink-0 mt-1">
                                    Tanggapi &rarr;
                                </a>
                            </div>
                        @empty
                            <div class="px-5 py-10 text-center text-xs text-slate-400">Belum ada aduan pasien yang masuk.</div>
                        @endforelse
                    </div>
                    <div class="px-5 py-3 bg-slate-50/80 dark:bg-slate-800/40 border-t border-slate-100 dark:border-slate-800 flex justify-end">
                        <a href="{{ route('admin.complaints.index') }}" class="text-xs font-bold text-[#007b83] hover:underline">Lihat Semua Aduan &rarr;</a>
                    </div>
                </div>

                <!-- TAB 2: TANYA ADMIN -->
                <div x-show="inboxTab === 'tanya'" x-cloak>
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($latestInquiries as $inq)
                            <div class="px-5 py-3.5 hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition flex items-start justify-between gap-4">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $inq->name }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $inq->status === 'baru' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                            {{ $inq->status }}
                                        </span>
                                        <span class="text-[11px] text-slate-400">{{ $inq->created_at?->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600 dark:text-slate-300 mt-1 line-clamp-1">{{ $inq->subject ? $inq->subject . ' — ' : '' }}{{ $inq->message }}</p>
                                </div>
                                <a href="{{ route('admin.inquiries.show', $inq) }}" class="text-xs font-bold text-[#007b83] hover:underline whitespace-nowrap shrink-0 mt-1">
                                    Balas &rarr;
                                </a>
                            </div>
                        @empty
                            <div class="px-5 py-10 text-center text-xs text-slate-400">Belum ada pesan Tanya Admin yang masuk.</div>
                        @endforelse
                    </div>
                    <div class="px-5 py-3 bg-slate-50/80 dark:bg-slate-800/40 border-t border-slate-100 dark:border-slate-800 flex justify-end">
                        <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-bold text-[#007b83] hover:underline">Lihat Semua Pesan &rarr;</a>
                    </div>
                </div>

                <!-- TAB 2B: BENTURAN KEPENTINGAN & WBS -->
                <div x-show="inboxTab === 'integritas'" x-cloak>
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($latestIntegrityReports as $rep)
                            <div class="px-5 py-3.5 hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition flex items-start justify-between gap-4">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $rep['name'] }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700">{{ $rep['type'] }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $rep['status'] === 'baru' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                            {{ $rep['status'] }}
                                        </span>
                                        <span class="text-[11px] text-slate-400">{{ $rep['created_at']?->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600 dark:text-slate-300 mt-1 line-clamp-1">{{ $rep['summary'] }}</p>
                                </div>
                                <a href="{{ $rep['url'] }}" class="text-xs font-bold text-[#007b83] hover:underline whitespace-nowrap shrink-0 mt-1">
                                    Detail &rarr;
                                </a>
                            </div>
                        @empty
                            <div class="px-5 py-10 text-center text-xs text-slate-400">Belum ada laporan Benturan Kepentingan atau WBS.</div>
                        @endforelse
                    </div>
                    <div class="px-5 py-3 bg-slate-50/80 dark:bg-slate-800/40 border-t border-slate-100 dark:border-slate-800 flex justify-end gap-4">
                        <a href="{{ route('admin.conflict-reports.index') }}" class="text-xs font-bold text-[#007b83] hover:underline">Benturan Kepentingan &rarr;</a>
                        <a href="{{ route('admin.wbs-reports.index') }}" class="text-xs font-bold text-[#007b83] hover:underline">Laporan WBS &rarr;</a>
                    </div>
                </div>

                <!-- TAB 3: PERMOHONAN PPID -->
                <div x-show="inboxTab === 'ppid'" x-cloak>
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($latestPpidRequests as $req)
                            <div class="px-5 py-3.5 hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition flex items-start justify-between gap-4">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $req->name ?? $req->applicant_name ?? 'Pemohon' }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-sky-100 text-sky-700">
                                            {{ $req->status ?? 'Baru' }}
                                        </span>
                                        <span class="text-[11px] text-slate-400">{{ $req->created_at?->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600 dark:text-slate-300 mt-1 line-clamp-1">{{ $req->information_requested ?? $req->details ?? '-' }}</p>
                                </div>
                                <a href="{{ route('admin.ppid.information.index') }}" class="text-xs font-bold text-[#007b83] hover:underline whitespace-nowrap shrink-0 mt-1">
                                    Detail &rarr;
                                </a>
                            </div>
                        @empty
                            <div class="px-5 py-10 text-center text-xs text-slate-400">Belum ada permohonan informasi PPID.</div>
                        @endforelse
                    </div>
                    <div class="px-5 py-3 bg-slate-50/80 dark:bg-slate-800/40 border-t border-slate-100 dark:border-slate-800 flex justify-end">
                        <a href="{{ route('admin.ppid.information.index') }}" class="text-xs font-bold text-[#007b83] hover:underline">Lihat Semua Permohonan PPID &rarr;</a>
                    </div>
                </div>

                <!-- TAB 4: PENDAFTARAN DIKLAT -->
                <div x-show="inboxTab === 'diklat'" x-cloak>
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($latestDiklatRegistrations as $reg)
                            <div class="px-5 py-3.5 hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition flex items-start justify-between gap-4">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $reg->full_name ?? '-' }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-teal-100 text-[#007b83]">
                                            {{ $reg->status ?? 'Diajukan' }}
                                        </span>
                                        <span class="text-[11px] text-slate-400">{{ $reg->created_at?->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600 dark:text-slate-300 mt-1 line-clamp-1">
                                        {{ $reg->program?->name ?? 'Program Diklat' }} {{ $reg->institution ? '• ' . $reg->institution : '' }}
                                    </p>
                                </div>
                                <a href="{{ route('admin.diklat.registrations.training.index') }}" class="text-xs font-bold text-[#007b83] hover:underline whitespace-nowrap shrink-0 mt-1">
                                    Lihat &rarr;
                                </a>
                            </div>
                        @empty
                            <div class="px-5 py-10 text-center text-xs text-slate-400">Belum ada pendaftaran diklat terbaru.</div>
                        @endforelse
                    </div>
                    <div class="px-5 py-3 bg-slate-50/80 dark:bg-slate-800/40 border-t border-slate-100 dark:border-slate-800 flex justify-end gap-4">
                        <a href="{{ route('admin.diklat.registrations.education.index') }}" class="text-xs font-bold text-[#007b83] hover:underline">Pendidikan &rarr;</a>
                        <a href="{{ route('admin.diklat.registrations.training.index') }}" class="text-xs font-bold text-[#007b83] hover:underline">Pelatihan &rarr;</a>
                    </div>
                </div>

                <!-- TAB 5: SURVEI SI PUTRI -->
                <div x-show="inboxTab === 'survei'" x-cloak>
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($latestSiputriSurveys as $sv)
                            <div class="px-5 py-3.5 hover:bg-slate-50/70 dark:hover:bg-slate-800/40 transition flex items-start justify-between gap-4">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-bold text-slate-900 dark:text-white">{{ $sv->name ?: 'Anonim' }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">★ {{ $sv->rating }}/5</span>
                                        <span class="text-[11px] text-slate-400">{{ $sv->created_at?->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600 dark:text-slate-300 mt-1 line-clamp-1">{{ $sv->feedback ?: ($sv->unit ?: 'Tidak ada komentar tambahan.') }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="px-5 py-10 text-center text-xs text-slate-400">Belum ada penilaian Survei SI PUTRI.</div>
                        @endforelse
                    </div>
                    <div class="px-5 py-3 bg-slate-50/80 dark:bg-slate-800/40 border-t border-slate-100 dark:border-slate-800 flex justify-end">
                        <a href="{{ route('admin.siputri.index', ['tab' => 'survei']) }}" class="text-xs font-bold text-[#007b83] hover:underline">Lihat Rekap Survei &rarr;</a>
                    </div>
                </div>
            </div>

            <!-- KANAN: AKSES CEPAT (RINGKAS & BERSIH) -->
            <div class="lg:col-span-4 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 p-5 shadow-2xs space-y-3">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Akses Cepat</h2>

                <div class="space-y-2">
                    <a href="{{ route('admin.posts.index') }}"
                       class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 hover:bg-teal-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-[#007b83] transition">
                        <span class="text-xs font-bold">Berita &amp; Publikasi RS</span>
                        <span class="text-xs">&rarr;</span>
                    </a>

                    <a href="{{ route('admin.siputri.create') }}"
                       class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 hover:bg-teal-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-[#007b83] transition">
                        <span class="text-xs font-bold">+ Tambah Arsip SI PUTRI</span>
                        <span class="text-xs">&rarr;</span>
                    </a>

                    <a href="{{ route('admin.beds.index') }}"
                       class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 hover:bg-teal-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-[#007b83] transition">
                        <span class="text-xs font-bold">Update Ketersediaan Kamar</span>
                        <span class="text-xs">&rarr;</span>
                    </a>

                    <a href="{{ route('admin.doctors.index') }}"
                       class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 hover:bg-teal-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-[#007b83] transition">
                        <span class="text-xs font-bold">Kelola Jadwal Dokter</span>
                        <span class="text-xs">&rarr;</span>
                    </a>

                    <a href="{{ route('admin.settings.index') }}"
                       class="flex items-center justify-between p-3 rounded-xl bg-slate-50 dark:bg-slate-800/60 hover:bg-teal-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 hover:text-[#007b83] transition">
                        <span class="text-xs font-bold">Pengaturan Kontak RS</span>
                        <span class="text-xs">&rarr;</span>
                    </a>
                </div>

                <div class="pt-3 border-t border-slate-100 dark:border-slate-800">
                    <a href="https://sapa.rstjokronegoro.id/jadwal-dokter" target="_blank" rel="noopener noreferrer"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-teal-200 dark:border-teal-900 bg-teal-50/70 dark:bg-teal-950/40 text-[#007b83] dark:text-teal-300 hover:bg-[#007b83] hover:text-white text-xs font-bold transition">
                        <span>Buka Portal SAPA RSTN</span>
                        <span>↗</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-layouts.admin>
