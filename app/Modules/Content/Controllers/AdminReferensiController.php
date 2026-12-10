<?php

namespace App\Modules\Content\Controllers;

use App\Http\Controllers\Controller;
use App\Models\JenisReferensi;
use App\Models\Page;
use App\Models\Referensi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminReferensiController extends Controller
{
    /**
     * Tampilan Manajemen Tab & Kelompok Referensi Dinamis
     */
    public function index(Request $request)
    {
        $allJenis = JenisReferensi::orderBy('order')->get();

        $selectedJenisSlug = $request->query('jenis', $allJenis->first()?->slug ?? 'tentang-rs');
        $currentJenis = $allJenis->firstWhere('slug', $selectedJenisSlug) ?? $allJenis->first();

        $tabs = $currentJenis ? $currentJenis->referensi()->with('page')->orderBy('order')->get() : collect();

        $selectedTabId = $request->query('tab_id', $tabs->first()?->id);
        $currentTab = $tabs->firstWhere('id', $selectedTabId) ?? $tabs->first();

        $pages = Page::orderBy('category')->orderBy('title')->get();

        return view('admin.content.referensi.index', compact(
            'allJenis',
            'currentJenis',
            'tabs',
            'currentTab',
            'pages'
        ));
    }

    /**
     * Tambah Tab Baru dalam Kelompok Referensi
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_referensi_id' => ['required', 'exists:jenis_referensi,id'],
            'nama' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'page_id' => ['nullable', 'exists:pages,id'],
            'link_url' => ['nullable', 'string', 'max:500'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['nullable'],
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['nama']);
        
        // Ensure slug is unique in this jenis
        $counter = 1;
        $originalSlug = $slug;
        while (Referensi::where('jenis_referensi_id', $validated['jenis_referensi_id'])->where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        $referensi = Referensi::create([
            'jenis_referensi_id' => $validated['jenis_referensi_id'],
            'page_id' => $validated['page_id'] ?: null,
            'nama' => $validated['nama'],
            'slug' => $slug,
            'link_url' => $validated['link_url'] ?? null,
            'order' => $validated['order'] ?? (Referensi::where('jenis_referensi_id', $validated['jenis_referensi_id'])->max('order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        $jenis = JenisReferensi::find($validated['jenis_referensi_id']);

        return redirect()
            ->route('admin.referensi.index', ['jenis' => $jenis?->slug, 'tab_id' => $referensi->id])
            ->with('success', "Tab '{$referensi->nama}' berhasil ditambahkan.");
    }

    /**
     * Update Tab Referensi (Menghubungkan ke Halaman / Link)
     */
    public function update(Request $request, Referensi $referensi)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255'],
            'page_id' => ['nullable', 'exists:pages,id'],
            'link_url' => ['nullable', 'string', 'max:500'],
            'order' => ['required', 'integer'],
            'is_active' => ['nullable'],
        ]);

        $slug = Str::slug($validated['slug']);
        
        // Check uniqueness excluding self
        $exists = Referensi::where('jenis_referensi_id', $referensi->jenis_referensi_id)
            ->where('slug', $slug)
            ->where('id', '!=', $referensi->id)
            ->exists();

        if ($exists) {
            return back()->withErrors(['slug' => 'Slug sudah digunakan pada tab lain dalam kelompok ini.'])->withInput();
        }

        $referensi->update([
            'nama' => $validated['nama'],
            'slug' => $slug,
            'page_id' => $validated['page_id'] ?: null,
            'link_url' => $validated['link_url'] ?? null,
            'order' => $validated['order'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.referensi.index', ['jenis' => $referensi->jenisReferensi?->slug, 'tab_id' => $referensi->id])
            ->with('success', "Pengaturan tab '{$referensi->nama}' berhasil disimpan.");
    }

    /**
     * Hapus Tab Referensi
     */
    public function destroy(Referensi $referensi)
    {
        $jenisSlug = $referensi->jenisReferensi?->slug;
        $nama = $referensi->nama;
        $referensi->delete();

        return redirect()
            ->route('admin.referensi.index', ['jenis' => $jenisSlug])
            ->with('success', "Tab '{$nama}' berhasil dihapus.");
    }

    /**
     * Buat Jenis Referensi Baru (Kelompok Menu Baru)
     */
    public function storeJenis(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:jenis_referensi,slug'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['nama']);

        $jenis = JenisReferensi::create([
            'nama' => $validated['nama'],
            'slug' => $slug,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'order' => JenisReferensi::max('order') + 1,
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.referensi.index', ['jenis' => $jenis->slug])
            ->with('success', "Kelompok menu '{$jenis->nama}' berhasil dibuat.");
    }
}
