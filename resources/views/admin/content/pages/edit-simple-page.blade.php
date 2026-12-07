@php
    $publicUrl = match($page->slug) {
        'permintaan-informasi' => route('ppid.request.information'),
        'pengajuan-keberatan' => route('ppid.request.objection'),
        'lacak-permohonan' => route('ppid.request.track'),
        'statistik-permohonan-informasi' => route('ppid.request.statistics'),
        'rujukan-gawat-darurat' => route('information.emergency-referral'),
        'alur-pendaftaran' => route('information.registration-flow'),
        'tata-tertib-jam-berkunjung' => route('information.visiting-rules'),
        'faq' => route('information.faq'),
        'pengaduan-online-pasien' => route('aduan.pengaduan.online.pasien'),
        'lapor-benturan-kepentingan' => route('aduan.lapor.benturan.kepentingan'),
        'whistle-blowing-system' => route('aduan.whistle.blowing.system'),
        default => url($page->slug),
    };
@endphp

<x-layouts.admin :title="'Edit Halaman ' . $page->title">
    <div class="max-w-4xl space-y-5">

        {{-- HEADER --}}
        <x-admin.page-editor-header
            :title="'Edit Halaman ' . $page->title"
            subtitle="Atur judul, deskripsi banner, dan status publikasi halaman ini pada website publik."
            :public-url="$publicUrl"
            :has-header-toggle="false"
        />

        <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <input type="hidden" name="slug" value="{{ $page->slug }}">
            <input type="hidden" name="category" value="{{ $page->category ?: 'Umum' }}">
            <input type="hidden" name="content" value="{{ $page->content }}">

            <div class="bg-white rounded-3xl border border-slate-200 shadow-xs p-6 space-y-4 text-xs">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-sm font-extrabold text-slate-900">Informasi Header &amp; Publikasi</h2>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Tata letak utama halaman ini dikelola otomatis oleh sistem agar tampilan tetap rapi dan konsisten.
                    </p>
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
                        <textarea name="description" rows="3"
                                  placeholder="Ringkasan singkat yang tampil di bawah judul banner halaman..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-teal-600 outline-none">{{ old('description', $page->description) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- STICKY SAVE BAR --}}
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-lg flex items-center justify-between gap-4 sticky bottom-4 z-20">
                <span class="text-xs text-slate-500">Perubahan langsung diterapkan ke website publik.</span>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#007b83] hover:bg-[#005b64] text-white text-xs font-bold shadow transition cursor-pointer shrink-0">
                    ✓ Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
