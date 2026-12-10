<?php

namespace App\Modules\Content\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminPageController extends Controller
{
    /**
     * Daftar Semua Halaman Terpusat (Pages)
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $category = $request->query('category');

        $query = Page::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($category) {
            $query->where('category', $category);
        }

        $pages = $query->orderBy('category')->orderBy('title')->paginate(15)->withQueryString();
        $categories = Page::select('category')->distinct()->whereNotNull('category')->pluck('category');

        return view('admin.content.pages.index', compact('pages', 'categories', 'search', 'category'));
    }

    /**
     * Form Tambah Halaman Baru
     */
    public function create()
    {
        $categories = Page::select('category')->distinct()->whereNotNull('category')->pluck('category');
        return view('admin.content.pages.create', compact('categories'));
    }

    /**
     * Simpan Halaman Baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:pages,slug'],
            'category' => ['nullable', 'string', 'max:100'],
            'content' => ['required', 'string'],
            'is_active' => ['nullable'],
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['title']);

        $counter = 1;
        $originalSlug = $slug;
        while (Page::where('slug', $slug)->exists()) {
            $slug = "{$originalSlug}-{$counter}";
            $counter++;
        }

        $page = Page::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'] ?? 'Umum',
            'content' => $validated['content'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.pages.index')->with('success', "Halaman '{$page->title}' berhasil dibuat.");
    }

    /**
     * Form Edit Halaman
     */
    public function edit(Page $page)
    {
        $categories = Page::select('category')->distinct()->whereNotNull('category')->pluck('category');
        return view('admin.content.pages.edit', compact('page', 'categories'));
    }

    /**
     * Simpan Perubahan Konten Halaman
     */
    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:pages,slug,' . $page->id],
            'category' => ['nullable', 'string', 'max:100'],
            'content' => ['required', 'string'],
            'is_active' => ['nullable'],
        ]);

        $page->update([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['slug']),
            'category' => $validated['category'] ?? 'Umum',
            'content' => $validated['content'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.pages.index')->with('success', "Konten halaman '{$page->title}' berhasil diperbarui.");
    }

    /**
     * Hapus Halaman
     */
    public function destroy(Page $page)
    {
        $title = $page->title;
        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', "Halaman '{$title}' berhasil dihapus.");
    }
}
