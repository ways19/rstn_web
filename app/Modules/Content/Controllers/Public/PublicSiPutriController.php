<?php

namespace App\Modules\Content\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\SiPutriArchive;
use App\Models\SiPutriSurvey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicSiPutriController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategory = trim((string) $request->query('kategori', ''));

        if ($selectedCategory !== '' && strtolower($selectedCategory) !== 'semua') {
            return redirect()->route('siputri.category', [
                'categorySlug' => Str::slug($selectedCategory),
                'q' => $search !== '' ? $search : null,
            ]);
        }

        if ($search !== '') {
            return $this->renderArchiveList($request, null);
        }

        $baseQuery = SiPutriArchive::where('is_active', true);

        $countsByCategory = (clone $baseQuery)
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $allCategories = collect(SiPutriArchive::DEFAULT_CATEGORIES)
            ->merge($countsByCategory->keys())
            ->filter()
            ->unique()
            ->values();

        $totalAll = (clone $baseQuery)->count();

        $waArsiparisUrl = $this->resolveArsiparisWhatsappUrl();

        $surveyCount = 0;
        $surveyAvg = 0.0;
        if (Schema::hasTable('si_putri_surveys')) {
            $surveyCount = SiPutriSurvey::count();
            $surveyAvg = $surveyCount > 0 ? round((float) SiPutriSurvey::avg('rating'), 1) : 0.0;
        }

        return view('public.siputri.index', compact(
            'allCategories',
            'countsByCategory',
            'totalAll',
            'waArsiparisUrl',
            'surveyCount',
            'surveyAvg'
        ));
    }

    public function survey()
    {
        $surveyCount = 0;
        $surveyAvg = 0.0;

        if (Schema::hasTable('si_putri_surveys')) {
            $surveyCount = SiPutriSurvey::count();
            $surveyAvg = $surveyCount > 0 ? round((float) SiPutriSurvey::avg('rating'), 1) : 0.0;
        }

        return view('public.siputri.survey', compact('surveyCount', 'surveyAvg'));
    }

    public function storeSurvey(Request $request)
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'unit' => ['nullable', 'string', 'max:150'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'ease_of_access' => ['required', 'integer', 'min:1', 'max:5'],
            'completeness' => ['required', 'integer', 'min:1', 'max:5'],
            'speed' => ['required', 'integer', 'min:1', 'max:5'],
            'clarity' => ['required', 'integer', 'min:1', 'max:5'],
            'feedback' => ['nullable', 'string', 'max:1500'],
        ], [
            'rating.required' => 'Silakan pilih rating bintang keseluruhan (1–5).',
            'ease_of_access.required' => 'Silakan nilai indikator kemudahan akses & pencarian.',
            'completeness.required' => 'Silakan nilai indikator kelengkapan dokumen arsip.',
            'speed.required' => 'Silakan nilai indikator kecepatan baca & unduh.',
            'clarity.required' => 'Silakan nilai indikator tampilan & kejelasan informasi.',
        ]);

        SiPutriSurvey::create([
            'name' => trim((string) ($validated['name'] ?? '')) ?: 'Anonim',
            'unit' => trim((string) ($validated['unit'] ?? '')) ?: null,
            'rating' => (int) $validated['rating'],
            'ease_of_access' => (int) $validated['ease_of_access'],
            'completeness' => (int) $validated['completeness'],
            'speed' => (int) $validated['speed'],
            'clarity' => (int) $validated['clarity'],
            'feedback' => trim((string) ($validated['feedback'] ?? '')) ?: null,
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('siputri.survey.index')
            ->with('survey_success', 'Terima kasih! Penilaian dan survei kepuasan Anda untuk SI PUTRI telah kami terima.');
    }

    public function category(Request $request, string $categorySlug)
    {
        $baseQuery = SiPutriArchive::where('is_active', true);

        $existingCategories = (clone $baseQuery)
            ->distinct()
            ->pluck('category');

        $allCategories = collect(SiPutriArchive::DEFAULT_CATEGORIES)
            ->merge($existingCategories)
            ->filter()
            ->unique()
            ->values();

        $matchedCategory = $allCategories->first(
            fn (string $cat) => Str::slug($cat) === Str::slug($categorySlug)
        );

        abort_if(! $matchedCategory, 404);

        return $this->renderArchiveList($request, $matchedCategory);
    }

    private function renderArchiveList(Request $request, ?string $categoryName)
    {
        $search = trim((string) $request->query('q', ''));
        $selectedYear = trim((string) $request->query('tahun', ''));

        $baseQuery = SiPutriArchive::where('is_active', true);

        $countsByCategory = (clone $baseQuery)
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $allCategories = collect(SiPutriArchive::DEFAULT_CATEGORIES)
            ->merge($countsByCategory->keys())
            ->filter()
            ->unique()
            ->values();

        $query = clone $baseQuery;

        if ($categoryName !== null) {
            $query->where('category', $categoryName);
        }

        $years = (clone $query)
            ->whereNotNull('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        if ($selectedYear !== '' && is_numeric($selectedYear)) {
            $query->where('year', (int) $selectedYear);
        }

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhere('document_number', 'like', $like)
                    ->orWhere('category', 'like', $like)
                    ->orWhere('unit', 'like', $like)
                    ->orWhere('description', 'like', $like);
            });
        }

        $archives = $query
            ->orderByDesc('year')
            ->orderByDesc('published_date')
            ->latest('id')
            ->paginate(10)
            ->onEachSide(1)
            ->withQueryString();

        return view('public.siputri.category', compact(
            'categoryName',
            'archives',
            'search',
            'selectedYear',
            'years',
            'allCategories',
            'countsByCategory'
        ));
    }

    public function preview(SiPutriArchive $archive)
    {
        abort_unless($archive->is_active, 404);

        $archive->increment('views');

        if ($archive->hasLocalFile()) {
            $fullPath = Storage::disk('public')->path($archive->file_path);
            $mime = mime_content_type($fullPath) ?: 'application/pdf';

            return response()->file($fullPath, [
                'Content-Type' => $mime,
                'Content-Disposition' => 'inline; filename="'.Str::slug($archive->title).'.pdf"',
            ]);
        }

        if ($archive->embed_preview_url) {
            abort_unless(
                $this->isAllowedExternalUrl($archive->embed_preview_url),
                403,
                'Domain pratinjau dokumen tidak diizinkan.'
            );

            return redirect()->away($archive->embed_preview_url);
        }

        abort(404, 'Dokumen arsip tidak tersedia.');
    }

    public function download(SiPutriArchive $archive)
    {
        abort_unless($archive->is_active, 404);

        $archive->increment('downloads');

        if ($archive->hasLocalFile()) {
            $ext = pathinfo($archive->file_path, PATHINFO_EXTENSION) ?: 'pdf';
            $downloadName = Str::slug($archive->title).'.'.$ext;

            return Storage::disk('public')->download($archive->file_path, $downloadName);
        }

        if ($archive->direct_download_url) {
            abort_unless(
                $this->isAllowedExternalUrl($archive->direct_download_url),
                403,
                'Domain unduhan dokumen tidak diizinkan.'
            );

            return redirect()->away($archive->direct_download_url);
        }

        abort(404, 'Dokumen arsip tidak tersedia.');
    }

    private function isAllowedExternalUrl(string $url): bool
    {
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));

        if (! in_array($scheme, ['https', 'http'], true) || $host === '') {
            return false;
        }

        $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));
        $allowedHosts = array_filter([
            'drive.google.com',
            'docs.google.com',
            'rsutjokronegoro.purworejokab.go.id',
            'rstjokronegoro.id',
            $appHost,
        ]);

        return in_array($host, $allowedHosts, true)
            || str_ends_with($host, '.rstjokronegoro.id')
            || str_ends_with($host, '.purworejokab.go.id');
    }

    private function resolveArsiparisWhatsappUrl(): string
    {
        $rawNumber = trim((string) Setting::get('siputri_whatsapp', ''));
        if ($rawNumber === '') {
            $rawNumber = trim((string) Setting::get('whatsapp_number', '628112521118'));
        }

        $digits = preg_replace('/\D+/', '', $rawNumber) ?: '628112521118';
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        $defaultMessage = 'Halo Arsiparis RSUD R.A.A. Tjokronegoro, saya ingin berkonsultasi terkait dokumen arsip di SI PUTRI.';
        $message = trim((string) Setting::get('siputri_whatsapp_message', $defaultMessage)) ?: $defaultMessage;

        return 'https://wa.me/'.$digits.'?text='.rawurlencode($message);
    }
}
