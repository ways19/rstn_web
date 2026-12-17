<?php

namespace App\Modules\Content\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\SiPutriArchive;
use App\Models\SiPutriSurvey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AdminSiPutriController extends Controller
{
    public function index(Request $request)
    {
        $activeTab = in_array($request->query('tab'), ['arsip', 'survei', 'pengaturan'], true)
            ? (string) $request->query('tab')
            : 'arsip';

        $search = trim((string) $request->query('q', ''));
        $selectedCategory = trim((string) $request->query('kategori', ''));
        $selectedYear = trim((string) $request->query('tahun', ''));

        $query = SiPutriArchive::query();

        if ($selectedCategory !== '') {
            $query->where('category', $selectedCategory);
        }

        if ($selectedYear !== '' && is_numeric($selectedYear)) {
            $query->where('year', (int) $selectedYear);
        }

        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhere('document_number', 'like', $like)
                    ->orWhere('category', 'like', $like)
                    ->orWhere('unit', 'like', $like);
            });
        }

        $archives = $query
            ->orderByDesc('year')
            ->latest('id')
            ->paginate(15, ['*'], 'page')
            ->withQueryString();

        $categories = collect(SiPutriArchive::DEFAULT_CATEGORIES)
            ->merge(SiPutriArchive::distinct()->pluck('category'))
            ->filter()
            ->unique()
            ->values();

        $years = SiPutriArchive::whereNotNull('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $surveys = collect();
        $surveyStats = [
            'total' => 0,
            'rating' => 0.0,
            'ease_of_access' => 0.0,
            'completeness' => 0.0,
            'speed' => 0.0,
            'clarity' => 0.0,
        ];

        if (Schema::hasTable('si_putri_surveys')) {
            $surveyTotal = SiPutriSurvey::count();
            $surveyStats = [
                'total' => $surveyTotal,
                'rating' => $surveyTotal > 0 ? round((float) SiPutriSurvey::avg('rating'), 2) : 0.0,
                'ease_of_access' => $surveyTotal > 0 ? round((float) SiPutriSurvey::avg('ease_of_access'), 2) : 0.0,
                'completeness' => $surveyTotal > 0 ? round((float) SiPutriSurvey::avg('completeness'), 2) : 0.0,
                'speed' => $surveyTotal > 0 ? round((float) SiPutriSurvey::avg('speed'), 2) : 0.0,
                'clarity' => $surveyTotal > 0 ? round((float) SiPutriSurvey::avg('clarity'), 2) : 0.0,
            ];

            $surveys = SiPutriSurvey::latest('id')
                ->paginate(15, ['*'], 'survey_page')
                ->withQueryString();
        }

        $siputriWhatsapp = (string) Setting::get('siputri_whatsapp', '');
        $siputriWhatsappMessage = (string) Setting::get(
            'siputri_whatsapp_message',
            'Halo Arsiparis RSUD R.A.A. Tjokronegoro, saya ingin berkonsultasi terkait dokumen arsip di SI PUTRI.'
        );

        return view('admin.content.siputri.index', compact(
            'activeTab',
            'archives',
            'search',
            'selectedCategory',
            'selectedYear',
            'categories',
            'years',
            'surveys',
            'surveyStats',
            'siputriWhatsapp',
            'siputriWhatsappMessage'
        ));
    }

    public function create()
    {
        $categories = collect(SiPutriArchive::DEFAULT_CATEGORIES)
            ->merge(SiPutriArchive::distinct()->pluck('category'))
            ->filter()
            ->unique()
            ->values();

        return view('admin.content.siputri.form', [
            'archive' => new SiPutriArchive([
                'year' => (int) date('Y'),
                'is_active' => true,
            ]),
            'categories' => $categories,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateArchive($request);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('si-putri', 'public');
        }

        SiPutriArchive::create([
            'document_number' => $validated['document_number'] ?? null,
            'title' => $validated['title'],
            'category' => trim($validated['category']),
            'unit' => $validated['unit'] ?? null,
            'year' => $validated['year'] ?? null,
            'published_date' => $validated['published_date'] ?? null,
            'description' => $validated['description'] ?? null,
            'file_path' => $filePath,
            'external_url' => $validated['external_url'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.siputri.index')
            ->with('success', 'Dokumen arsip SI PUTRI berhasil ditambahkan.');
    }

    public function edit(SiPutriArchive $archive)
    {
        $categories = collect(SiPutriArchive::DEFAULT_CATEGORIES)
            ->merge(SiPutriArchive::distinct()->pluck('category'))
            ->filter()
            ->unique()
            ->values();

        return view('admin.content.siputri.form', [
            'archive' => $archive,
            'categories' => $categories,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, SiPutriArchive $archive)
    {
        $validated = $this->validateArchive($request);

        $filePath = $archive->file_path;

        if ($request->boolean('remove_file') && $filePath) {
            Storage::disk('public')->delete($filePath);
            $filePath = null;
        }

        if ($request->hasFile('file')) {
            if ($filePath) {
                Storage::disk('public')->delete($filePath);
            }
            $filePath = $request->file('file')->store('si-putri', 'public');
        }

        $archive->update([
            'document_number' => $validated['document_number'] ?? null,
            'title' => $validated['title'],
            'category' => trim($validated['category']),
            'unit' => $validated['unit'] ?? null,
            'year' => $validated['year'] ?? null,
            'published_date' => $validated['published_date'] ?? null,
            'description' => $validated['description'] ?? null,
            'file_path' => $filePath,
            'external_url' => $validated['external_url'] ?? null,
            'is_active' => $request->boolean('is_active', false),
        ]);

        return redirect()
            ->route('admin.siputri.index')
            ->with('success', 'Dokumen arsip SI PUTRI berhasil diperbarui.');
    }

    public function destroy(SiPutriArchive $archive)
    {
        if ($archive->file_path) {
            Storage::disk('public')->delete($archive->file_path);
        }

        $archive->delete();

        return redirect()
            ->route('admin.siputri.index')
            ->with('success', 'Dokumen arsip SI PUTRI berhasil dihapus.');
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'siputri_whatsapp' => ['nullable', 'string', 'max:30'],
            'siputri_whatsapp_message' => ['nullable', 'string', 'max:500'],
        ]);

        Setting::updateOrCreate(
            ['key' => 'siputri_whatsapp'],
            ['value' => trim((string) ($validated['siputri_whatsapp'] ?? ''))]
        );

        Setting::updateOrCreate(
            ['key' => 'siputri_whatsapp_message'],
            ['value' => trim((string) ($validated['siputri_whatsapp_message'] ?? ''))]
        );

        return redirect()
            ->route('admin.siputri.index', ['tab' => 'pengaturan'])
            ->with('success', 'Pengaturan WhatsApp Konsultasi Arsiparis berhasil disimpan.');
    }

    public function destroySurvey(SiPutriSurvey $survey)
    {
        $survey->delete();

        return redirect()
            ->route('admin.siputri.index', ['tab' => 'survei'])
            ->with('success', 'Data survei SI PUTRI berhasil dihapus.');
    }

    private function validateArchive(Request $request): array
    {
        return $request->validate([
            'document_number' => ['nullable', 'string', 'max:150'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:120'],
            'unit' => ['nullable', 'string', 'max:150'],
            'year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'published_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:2000'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:5120'],
            'external_url' => [
                'nullable',
                'url',
                'max:1000',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value !== null && ! SiPutriArchive::isAllowedExternalDocumentUrl((string) $value)) {
                        $fail('Host tautan eksternal tidak termasuk dalam allowlist SI PUTRI.');
                    }
                },
            ],
        ], [
            'title.required' => 'Judul dokumen arsip wajib diisi.',
            'category.required' => 'Kategori arsip wajib dipilih atau diisi.',
            'file.mimes' => 'Format file harus PDF, DOC, DOCX, XLS, atau XLSX.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
            'external_url.url' => 'Link dokumen harus berupa URL yang valid.',
        ]);
    }
}
