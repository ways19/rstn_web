<?php

namespace App\Modules\Content\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\UpgDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminUpgDocumentController extends Controller
{
    public function store(Request $request, Page $page): RedirectResponse
    {
        abort_unless($page->slug === 'unit-pengendalian-gratifikasi', 404);

        $validated = $request->validate([
            'category_slug' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'document_number' => ['nullable', 'string', 'max:120'],
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'source_type' => ['required', 'in:upload,link'],
            'file' => ['required_if:source_type,upload', 'nullable', 'file', 'mimes:pdf', 'max:20480'],
            'external_url' => ['required_if:source_type,link', 'nullable', 'url', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $path = null;
        $externalUrl = null;
        if ($validated['source_type'] === 'upload' && $request->hasFile('file')) {
            $path = $request->file('file')->store('upg-documents', 'public');
        } else {
            $externalUrl = $validated['external_url'] ?? null;
        }

        UpgDocument::create([
            'category_slug' => $validated['category_slug'],
            'title' => $validated['title'],
            'document_number' => $validated['document_number'] ?? null,
            'year' => ! empty($validated['year']) ? (int) $validated['year'] : (int) date('Y'),
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'external_url' => $externalUrl,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.pages.edit', ['page' => $page, 'tab' => 'documents'])
            ->with('success', 'Dokumen UPG berhasil ditambahkan.');
    }

    public function update(Request $request, Page $page, UpgDocument $document): RedirectResponse
    {
        abort_unless($page->slug === 'unit-pengendalian-gratifikasi', 404);

        $validated = $request->validate([
            'category_slug' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'document_number' => ['nullable', 'string', 'max:120'],
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'source_type' => ['required', 'in:upload,link'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'external_url' => ['required_if:source_type,link', 'nullable', 'url', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $path = $document->file_path;
        $externalUrl = $document->external_url;

        if ($validated['source_type'] === 'upload') {
            if ($request->hasFile('file')) {
                if ($document->file_path) {
                    Storage::disk('public')->delete($document->file_path);
                }
                $path = $request->file('file')->store('upg-documents', 'public');
            }
            $externalUrl = null;
        } else {
            if ($document->file_path) {
                Storage::disk('public')->delete($document->file_path);
            }
            $path = null;
            $externalUrl = $validated['external_url'] ?? null;
        }

        $document->update([
            'category_slug' => $validated['category_slug'],
            'title' => $validated['title'],
            'document_number' => $validated['document_number'] ?? null,
            'year' => ! empty($validated['year']) ? (int) $validated['year'] : $document->year,
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'external_url' => $externalUrl,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.pages.edit', ['page' => $page, 'tab' => 'documents'])
            ->with('success', 'Dokumen UPG berhasil diperbarui.');
    }

    public function destroy(Page $page, UpgDocument $document): RedirectResponse
    {
        abort_unless($page->slug === 'unit-pengendalian-gratifikasi', 404);

        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();

        return redirect()
            ->route('admin.pages.edit', ['page' => $page, 'tab' => 'documents'])
            ->with('success', 'Dokumen UPG berhasil dihapus.');
    }
}
