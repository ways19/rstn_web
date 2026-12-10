@props([
    'title',
    'subtitle' => '',
    'publicUrl' => null,
    'backUrl' => null,
    'showBack' => true,
    'hasHeaderToggle' => true,
])

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-1">
    <div class="min-w-0">
        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight truncate">
            {{ $title }}
        </h1>
        @if($subtitle)
            <p class="text-xs text-slate-500 mt-0.5">
                {{ $subtitle }}
            </p>
        @endif
    </div>

    <div class="flex flex-wrap items-center gap-2 shrink-0">
        @if($hasHeaderToggle)
            <button type="button"
                    @click="showHeader = !showHeader"
                    :class="showHeader
                        ? 'bg-[#007b83] text-white border-[#007b83]'
                        : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50'"
                    class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-xl border text-xs font-bold shadow-2xs transition cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span x-text="showHeader ? 'Tutup Header' : 'Edit Header'"></span>
            </button>
        @endif

        @if($publicUrl)
            <a href="{{ $publicUrl }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-xl border border-teal-200 bg-white text-[#007b83] hover:bg-teal-50 text-xs font-bold shadow-2xs transition">
                <span>↗ Lihat di Web</span>
            </a>
        @endif

        @if($showBack)
            <a href="{{ $backUrl ?: route('admin.pages.index') }}"
               class="inline-flex items-center gap-1.5 h-9 px-3.5 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold shadow-2xs transition">
                <span>← Kembali</span>
            </a>
        @endif
    </div>
</div>
