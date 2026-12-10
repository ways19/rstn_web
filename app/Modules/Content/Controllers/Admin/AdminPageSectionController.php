<?php

namespace App\Modules\Content\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Modules\Content\Requests\PageSectionRequest;
use App\Modules\Content\Services\PageSectionService;
use Illuminate\Http\Request;

class AdminPageSectionController extends Controller
{
    public function __construct(
        protected PageSectionService $sectionService
    ) {}

    public function create()
    {
        $pages = Page::where('is_active', true)
            ->orderBy('title')
            ->get();

        $sections = PageSection::where('level', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view(
            'admin.content.page-sections.create',
            compact('pages', 'sections')
        );
    }

    public function store(PageSectionRequest $request)
    {
        $this->sectionService->createSection(
            $request->validated()
        );

        return redirect()
            ->route('admin.pages.index', ['tab' => 'sections'])
            ->with('success', 'Section berhasil ditambahkan.');
    }

    public function reorder(Request $request)
    {
        $data = $request->validate([
            'page_id' => ['required', 'integer', 'exists:pages,id'],
            'section_ids' => ['required', 'array'],
            'section_ids.*' => ['integer', 'exists:page_sections,id'],
        ]);

        foreach ($data['section_ids'] as $index => $sectionId) {
            PageSection::where('id', $sectionId)
                ->where('page_id', $data['page_id'])
                ->where('level', 1)
                ->update([
                    'sort_order' => $index + 1,
                ]);
        }

        return response()->json([
            'success' => true,
        ]);
    }

    public function reorderDocuments(Request $request, PageSection $pageSection)
    {
        $data = $request->validate([
            'document_ids' => ['required', 'array'],
            'document_ids.*' => ['integer', 'exists:ppid_documents,id'],
        ]);

        foreach ($data['document_ids'] as $index => $documentId) {
            \App\Models\PpidDocumentPlacement::where('page_section_id', $pageSection->id)
                ->where('ppid_document_id', $documentId)
                ->update([
                    'sort_order' => $index + 1,
                ]);

            \App\Models\PpidDocument::where('id', $documentId)
                ->update([
                    'sort_order' => $index + 1,
                ]);
        }

        return response()->json([
            'success' => true,
        ]);
    }

    public function edit(PageSection $pageSection)
    {
        return redirect()->to(
            route('admin.pages.edit', [
                'page' => $pageSection->page_id,
                'section' => $pageSection->id,
            ]) . '#section-' . $pageSection->id
        );
    }

    public function update(
        PageSectionRequest $request,
        PageSection $pageSection
    ) {
        $this->sectionService->updateSection(
            $pageSection,
            $request->validated()
        );

        if ($request->boolean('redirect_back')) {
            return back()->with('success', 'Induk informasi berhasil diperbarui.');
        }

        return redirect()
            ->route('admin.pages.index', ['tab' => 'sections'])
            ->with('success', 'Section berhasil diperbarui.');
    }

    public function destroy(PageSection $pageSection)
    {
        $this->sectionService->deleteSection($pageSection);

        if (request()->boolean('redirect_back')) {
            return back()->with('success', 'Induk informasi berhasil dihapus.');
        }

        return redirect()
            ->route('admin.pages.index', ['tab' => 'sections'])
            ->with('success', 'Section berhasil dihapus.');
    }
}
