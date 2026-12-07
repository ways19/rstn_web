<x-layouts.app
    title="SI PUTRI (Arsip Digital) — RSUD R.A.A. Tjokronegoro Purworejo"
    meta-description="SI PUTRI — Sistem Informasi Pustaka & Arsip Digital RSUD R.A.A. Tjokronegoro Kabupaten Purworejo. Akses cepat dokumen SPO, Peraturan Direktur, SK Direktur, dan Peraturan Bupati."
>
    @push('styles')
    <style>
        .siputri-book-stage {
            perspective: 1100px;
        }
        .siputri-book {
            position: relative;
            border-radius: 5px 14px 14px 5px;
            transform-style: preserve-3d;
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.32s ease;
            box-shadow:
                -6px 10px 20px rgba(15, 23, 42, 0.22),
                inset 0 1px 0 rgba(255, 255, 255, 0.25);
        }
        .siputri-book::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: linear-gradient(
                90deg,
                rgba(0, 0, 0, 0.36) 0%,
                rgba(0, 0, 0, 0.14) 4%,
                rgba(255, 255, 255, 0.24) 7%,
                rgba(0, 0, 0, 0.20) 10%,
                rgba(255, 255, 255, 0.06) 13%,
                transparent 20%
            );
            pointer-events: none;
            z-index: 2;
        }
        .siputri-book::after {
            content: "";
            position: absolute;
            top: 5px;
            bottom: 5px;
            right: -7px;
            width: 7px;
            border-radius: 0 3px 3px 0;
            background: repeating-linear-gradient(
                90deg,
                #f8fafc 0px,
                #f8fafc 1px,
                #cbd5e1 1px,
                #cbd5e1 2px
            );
            box-shadow: 2px 4px 8px rgba(15, 23, 42, 0.16);
            pointer-events: none;
        }
        .siputri-book-card:hover .siputri-book {
            transform: translateY(-7px) rotateY(-8deg);
            box-shadow:
                -10px 18px 28px rgba(15, 23, 42, 0.28),
                inset 0 1px 0 rgba(255, 255, 255, 0.35);
        }
        .siputri-shelf-ledge {
            height: 12px;
            border-radius: 9999px;
            background: linear-gradient(180deg, #e2e8f0 0%, #cbd5e1 100%);
            box-shadow: 0 6px 14px -4px rgba(15, 23, 42, 0.16);
        }
        .dark .siputri-shelf-ledge {
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            box-shadow: 0 6px 14px -4px rgba(0, 0, 0, 0.5);
        }
    </style>
    @endpush

    <x-page-header
        title="SI PUTRI"
        description="Sistem Informasi Pustaka & Arsip Digital RSUD R.A.A. Tjokronegoro Purworejo — Cepat, Efektif, Responsif, Informatif, dan Aman."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'SI PUTRI', 'url' => null],
        ]"
    />

    @php
        $bookThemes = [
            'SPO' => [
                'subtitle' => 'Standar Prosedur Operasional',
                'cover' => 'linear-gradient(145deg, #007b83 0%, #00555e 65%, #003e45 100%)',
                'foil' => '#99f6e4',
            ],
            'Peraturan Direktur' => [
                'subtitle' => 'Regulasi Internal RSUD',
                'cover' => 'linear-gradient(145deg, #065f46 0%, #064e3b 65%, #022c22 100%)',
                'foil' => '#fcd34d',
            ],
            'SK Direktur' => [
                'subtitle' => 'Surat Keputusan Direktur',
                'cover' => 'linear-gradient(145deg, #075985 0%, #0c4a6e 65%, #082f49 100%)',
                'foil' => '#bae6fd',
            ],
            'Peraturan Bupati' => [
                'subtitle' => 'Regulasi Kab. Purworejo',
                'cover' => 'linear-gradient(145deg, #92400e 0%, #78350f 65%, #451a03 100%)',
                'foil' => '#fde68a',
            ],
        ];
    @endphp

    <section class="py-8 sm:py-10 bg-slate-50/70 dark:bg-slate-950 min-h-[60vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

            <!-- 1. KOLEKSI ARSIP DIGITAL (3D HARDCOVER BOOKS) -->
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
                    <div class="flex items-center gap-3">
                        <span class="w-1.5 h-7 rounded-full shrink-0" style="background-color: #007b83;"></span>
                        <div>
                            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white tracking-tight">Koleksi Arsip Digital</h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Pilih kategori dokumen resmi untuk membuka daftar arsip rumah sakit</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 px-1 sm:px-3">
                    @foreach($allCategories as $cat)
                        @php
                            $theme = $bookThemes[$cat] ?? [
                                'subtitle' => 'Arsip Resmi RSUD',
                                'cover' => 'linear-gradient(145deg, #007b83 0%, #00555e 65%, #003b42 100%)',
                                'foil' => '#99f6e4',
                            ];
                            $catCount = (int) ($countsByCategory[$cat] ?? 0);
                        @endphp

                        <a href="{{ route('siputri.category', \Illuminate\Support\Str::slug($cat)) }}"
                           class="siputri-book-card siputri-book-stage group block focus:outline-none">
                            <div class="siputri-book aspect-[3/4] w-full max-w-[215px] mx-auto p-4 sm:p-5 flex flex-col justify-between text-white select-none"
                                 style="background: {{ $theme['cover'] }};">
                                <div class="absolute inset-2.5 sm:inset-3 left-5 sm:left-6 rounded-md pointer-events-none"
                                     style="border: 1px solid rgba(255, 255, 255, 0.24);"></div>

                                <div class="relative z-10 pl-3 flex items-start justify-between gap-2">
                                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-white/95 p-1 shadow-sm flex items-center justify-center shrink-0">
                                        <img src="{{ asset('logo.png') }}" alt="Logo RSUD" class="w-full h-full object-contain">
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-black/25 backdrop-blur-xs border border-white/20 text-white">
                                        {{ $catCount }} Dok
                                    </span>
                                </div>

                                <div class="relative z-10 pl-3 my-auto py-3">
                                    <div class="w-8 h-0.5 rounded-full mb-2.5 opacity-80" style="background-color: {{ $theme['foil'] }};"></div>
                                    <h3 class="text-sm sm:text-base font-extrabold uppercase tracking-wide leading-snug drop-shadow-xs"
                                        style="color: {{ $theme['foil'] }};">
                                        {{ $cat }}
                                    </h3>
                                    <p class="text-[10px] sm:text-[11px] text-white/80 font-medium mt-1 leading-snug">
                                        {{ $theme['subtitle'] }}
                                    </p>
                                </div>

                                <div class="relative z-10 pl-3 pt-2 border-t border-white/15 flex items-center justify-between text-[9.5px] sm:text-[10px] text-white/75 font-semibold tracking-wider uppercase">
                                    <span class="truncate">RSUD Tjokronegoro</span>
                                    <span class="opacity-75 group-hover:opacity-100 group-hover:translate-x-0.5 transition">Buka &rarr;</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="siputri-shelf-ledge mt-5"></div>
            </div>

            <!-- 2. BAR LAYANAN PENDUKUNG KEARSIPAN -->
            <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 p-5 sm:p-6 shadow-xs">
                <div class="mb-4">
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white">Layanan Bantuan &amp; Informasi Kearsipan</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Akses layanan pendukung jika dokumen yang Anda cari belum tersedia di SI PUTRI.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                    <a href="{{ $siteContact['siputri_whatsapp_url'] ?? $waArsiparisUrl }}" target="_blank" rel="noopener noreferrer"
                       class="group flex items-center gap-3.5 p-3.5 rounded-2xl bg-slate-50/90 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/80 hover:border-[#007b83] hover:bg-white dark:hover:bg-slate-800 transition">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white shrink-0"
                             style="background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white group-hover:text-[#007b83] transition">Konsultasi Arsiparis</h3>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">Chat WhatsApp petugas kearsipan</p>
                        </div>
                        <span class="text-slate-400 group-hover:text-[#007b83] text-sm font-bold transition">&rarr;</span>
                    </a>

                    <a href="{{ route('ppid.request.information') }}"
                       class="group flex items-center gap-3.5 p-3.5 rounded-2xl bg-slate-50/90 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/80 hover:border-[#007b83] hover:bg-white dark:hover:bg-slate-800 transition">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white shrink-0"
                             style="background: linear-gradient(135deg, #0369a1 0%, #0ea5e9 100%);">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white group-hover:text-[#007b83] transition">Permohonan Dokumen</h3>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">Ajukan dokumen lewat PPID</p>
                        </div>
                        <span class="text-slate-400 group-hover:text-[#007b83] text-sm font-bold transition">&rarr;</span>
                    </a>

                    <a href="{{ route('siputri.survey.index') }}"
                       class="group flex items-center gap-3.5 p-3.5 rounded-2xl bg-slate-50/90 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/80 hover:border-[#007b83] hover:bg-white dark:hover:bg-slate-800 transition">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white shrink-0"
                             style="background: linear-gradient(135deg, #b45309 0%, #f59e0b 100%);">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1.5">
                                <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white group-hover:text-[#007b83] transition truncate">Survei &amp; Penilaian SI PUTRI</h3>
                                @if($surveyCount > 0)
                                    <span class="px-1.5 py-0.5 rounded-md bg-amber-100 text-amber-800 text-[10px] font-bold shrink-0">★ {{ number_format($surveyAvg, 1) }}</span>
                                @endif
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 truncate">Beri rating &amp; survei kepuasan</p>
                        </div>
                        <span class="text-slate-400 group-hover:text-[#007b83] text-sm font-bold transition">&rarr;</span>
                    </a>
                </div>
                <div class="mt-4">
                    <x-public.unit-contacts placement="siputri" title="Kontak Kearsipan Tambahan" />
                </div>
            </div>

        </div>
    </section>
</x-layouts.app>
