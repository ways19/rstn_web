@php
    $documents = $data['documents'] ?? [];
    $firstDocumentKey = $documents[0]['key'] ?? null;
@endphp

<x-layouts.app
    title="Zona Integritas 2026 — RSUD R.A.A. Tjokronegoro"
    meta-description="Dokumen dan bukti dukung pembangunan Zona Integritas RSUD R.A.A. Tjokronegoro tahun 2026."
>
    <x-page-header
        :title="$data['intro_title'] ?? 'Zona Integritas'"
        :description="$data['intro_desc'] ?? 'Dokumen dan informasi Zona Integritas RSUD R.A.A. Tjokronegoro.'"
    />

    <div class="border-b border-slate-200/70 bg-slate-50 dark:border-slate-800 dark:bg-slate-900">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 py-3 text-xs sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ url('/') }}" class="font-medium text-slate-500 hover:text-[#007b83]">Beranda</a>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-medium text-slate-500">Informasi</span>
                <span class="text-slate-300 dark:text-slate-600">&rsaquo;</span>
                <span class="font-semibold text-[#007b83] dark:text-teal-400">Zona Integritas</span>
            </nav>
        </div>
    </div>

    <section class="bg-slate-50/70 py-7 sm:py-10 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8 sm:space-y-7">
            @if(count($documents))
                <div x-data="{ activeTab: @js($firstDocumentKey) }" class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="border-b border-slate-200 bg-slate-50/80 p-3 dark:border-slate-800 dark:bg-slate-950/50 sm:px-5 sm:pt-5">
                        <div class="flex gap-2 overflow-x-auto px-1 py-1" role="tablist" aria-label="Dokumen Zona Integritas">
                            @foreach($documents as $doc)
                                <button
                                    type="button"
                                    role="tab"
                                    id="zi-tab-{{ $doc['key'] }}"
                                    aria-controls="zi-panel-{{ $doc['key'] }}"
                                    :aria-selected="activeTab === @js($doc['key'])"
                                    @click="activeTab = @js($doc['key'])"
                                    :class="activeTab === @js($doc['key']) ? 'bg-teal-700 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-teal-50 hover:text-teal-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-teal-950/50 dark:hover:text-teal-200'"
                                    class="shrink-0 rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs font-bold transition focus:outline-none focus:ring-2 focus:ring-teal-500 dark:border-slate-700 sm:px-4 sm:text-sm"
                                >{{ $doc['tab_label'] }}</button>
                            @endforeach
                        </div>
                    </div>

                    @foreach($documents as $doc)
                        <section
                            id="zi-panel-{{ $doc['key'] }}"
                            role="tabpanel"
                            aria-labelledby="zi-tab-{{ $doc['key'] }}"
                            x-show="activeTab === @js($doc['key'])"
                            x-cloak
                            class="p-4 sm:p-7"
                        >
                            <div class="mb-5 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <h2 class="mt-1 text-xl font-extrabold leading-snug text-slate-900 dark:text-white sm:text-2xl">{{ $doc['title'] }}</h2>
                                    @if(!empty($doc['description']))
                                        <p class="mt-2 max-w-3xl text-sm leading-relaxed text-slate-600 dark:text-slate-300">{{ $doc['description'] }}</p>
                                    @endif
                                </div>
                                <div class="flex shrink-0 flex-wrap gap-2">
                                    @if(!empty($doc['open_url']))
                                        <a href="{{ $doc['open_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 px-3.5 py-2.5 text-xs font-bold text-slate-700 transition hover:border-teal-400 hover:text-teal-800 dark:border-slate-700 dark:text-slate-200 dark:hover:border-teal-700 dark:hover:text-teal-300 sm:text-sm">
                                            Buka dokumen
                                        </a>
                                    @endif
                                    @if(!empty($doc['download_url']))
                                        <a href="{{ $doc['download_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl bg-teal-700 px-3.5 py-2.5 text-xs font-bold text-white transition hover:bg-teal-800 sm:text-sm">
                                            Unduh PDF
                                        </a>
                                    @endif
                                    @if(!empty($doc['action_label']) && !empty($doc['action_url']))
                                        <a href="{{ $doc['action_url'] }}" class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-3.5 py-2.5 text-xs font-bold text-white transition hover:bg-amber-600 sm:text-sm">
                                            {{ $doc['action_label'] }}
                                        </a>
                                    @endif
                                </div>
                            </div>

                            @if(!empty($doc['preview_url']))
                                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 dark:border-slate-700 dark:bg-slate-950">
                                    <iframe
                                        src="{{ $doc['preview_url'] }}"
                                        title="{{ $doc['title'] }}"
                                        loading="lazy"
                                        referrerpolicy="strict-origin-when-cross-origin"
                                        class="h-[65vh] min-h-[440px] w-full sm:h-[75vh] sm:min-h-[560px]"
                                    ></iframe>
                                </div>
                            @else
                                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-5 py-10 text-center dark:border-slate-700 dark:bg-slate-950/50">
                                    <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Dokumen belum tersedia.</p>
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Silakan hubungi pengelola Zona Integritas untuk mendapatkan informasi lebih lanjut.</p>
                                </div>
                            @endif

                            @if(!empty($doc['image_url']))
                                <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-slate-950/50 sm:p-5">
                                    <p class="mb-3 text-sm font-bold text-slate-800 dark:text-slate-100">Poster Komitmen Integritas RSUD R.A.A. Tjokronegoro</p>
                                    <a href="{{ $doc['image_url'] }}" target="_blank" rel="noopener noreferrer" class="mx-auto block max-w-3xl">
                                        <img src="{{ $doc['image_url'] }}" alt="Poster Komitmen Integritas RSUD R.A.A. Tjokronegoro" loading="lazy" class="mx-auto max-h-[760px] w-auto max-w-full rounded-xl object-contain shadow-sm" />
                                    </a>
                                </div>
                            @endif
                        </section>
                    @endforeach
                </div>
            @else
                <div class="rounded-3xl border border-slate-200 bg-white p-8 text-center dark:border-slate-800 dark:bg-slate-900">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Dokumen Zona Integritas belum tersedia</h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Silakan kunjungi kembali halaman ini setelah dokumen dipublikasikan.</p>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
