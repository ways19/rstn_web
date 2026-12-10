@props(['page', 'hint' => null])

<div x-show="showHeader"
     x-cloak
     style="display: none;"
     x-transition
     class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 space-y-4 text-xs">
    <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
        <div>
            <h2 class="text-sm font-extrabold text-slate-900">Header Banner &amp; Status Publikasi</h2>
            <p class="text-[11px] text-slate-400 mt-0.5">
                {{ $hint ?: 'Atur judul, deskripsi banner, dan status publikasi halaman pada website publik.' }}
            </p>
        </div>
        <button type="button" @click="showHeader = false"
                class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center text-xs font-bold cursor-pointer">
            ✕
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Judul Halaman *</label>
            <input type="text" name="title" value="{{ old('title', $page->title) }}" required
                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">
        </div>
        <div class="flex items-end">
            <label class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer w-full">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $page->is_active))
                       class="rounded border-slate-300 text-[#007b83] focus:ring-teal-600">
                <span class="text-xs font-bold text-slate-700">Aktifkan halaman ini di website publik</span>
            </label>
        </div>
        <div class="md:col-span-2">
            <label class="block font-bold text-slate-700 uppercase tracking-wider mb-1">Deskripsi Banner</label>
            <textarea name="description" rows="2"
                      placeholder="Ringkasan singkat yang tampil di bawah judul banner halaman..."
                      class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ old('description', $page->description) }}</textarea>
        </div>
        {{ $slot }}
    </div>
</div>
