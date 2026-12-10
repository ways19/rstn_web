<?php

namespace App\Modules\Content\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\GratificationReport;
use App\Models\Page;
use App\Models\UpgDocument;
use App\Modules\Content\Services\UpgDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicUpgController extends Controller
{
    public function index(): View
    {
        $page = Page::where('slug', 'unit-pengendalian-gratifikasi')->first();
        $upgData = UpgDataService::getData($page);
        $docCounts = UpgDocument::where('is_active', true)
            ->selectRaw('category_slug, COUNT(*) as total')
            ->groupBy('category_slug')
            ->pluck('total', 'category_slug');

        return view('public.aduan.upg', compact('page', 'upgData', 'docCounts'));
    }

    public function category(Request $request, string $slug): View
    {
        $page = Page::where('slug', 'unit-pengendalian-gratifikasi')->first();
        $upgData = UpgDataService::getData($page);
        $card = UpgDataService::findCard($upgData, $slug);

        abort_unless($card, 404);

        $search = trim((string) $request->query('q', ''));
        $year = $request->query('tahun');

        $documentsQuery = UpgDocument::where('category_slug', $slug)
            ->where('is_active', true);

        if ($search !== '') {
            $like = '%'.$search.'%';
            $documentsQuery->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhere('document_number', 'like', $like)
                    ->orWhere('description', 'like', $like);
            });
        }

        if ($year !== null && $year !== '') {
            $documentsQuery->where('year', (int) $year);
        }

        $documents = $documentsQuery
            ->orderByDesc('year')
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $availableYears = UpgDocument::where('category_slug', $slug)
            ->where('is_active', true)
            ->whereNotNull('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $driveFolderId = UpgDataService::extractDriveFolderId($card['url'] ?? null);
        $googleFormEmbedUrl = UpgDataService::extractGoogleFormEmbedUrl($card['url'] ?? null);

        return view('public.aduan.upg-category', compact(
            'page',
            'upgData',
            'card',
            'documents',
            'availableYears',
            'search',
            'year',
            'driveFolderId',
            'googleFormEmbedUrl'
        ));
    }

    public function previewDocument(UpgDocument $document): BinaryFileResponse
    {
        abort_unless($document->is_active && $document->file_path, 404);
        $disk = Storage::disk('public');
        abort_unless($disk->exists($document->file_path), 404);

        $fullPath = $disk->path($document->file_path);
        $safeName = Str::slug($document->title).'.pdf';

        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$safeName.'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function downloadDocument(UpgDocument $document): StreamedResponse
    {
        abort_unless($document->is_active && $document->file_path, 404);
        $disk = Storage::disk('public');
        abort_unless($disk->exists($document->file_path), 404);

        $safeName = Str::slug($document->title).'.pdf';

        return $disk->download($document->file_path, $safeName);
    }

    public function storeGratificationReport(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_nik_nip' => ['required', 'string', 'max:100'],
            'recipient_birth_place' => ['required', 'string', 'max:120'],
            'recipient_birth_date' => ['required', 'date'],
            'recipient_address' => ['required', 'string', 'max:1000'],
            'recipient_position' => ['required', 'string', 'max:255'],

            'receipt_location' => ['nullable', 'string', 'max:255'],
            'receipt_date' => ['required', 'date'],
            'gratification_type' => ['required', 'string', 'max:255'],
            'gratification_description' => ['required', 'string', 'max:2000'],
            'estimated_value' => ['nullable', 'string', 'max:120'],

            'giver_name' => ['required', 'string', 'max:255'],
            'giver_address' => ['required', 'string', 'max:1000'],
            'giver_institution' => ['required', 'string', 'max:255'],
            'relationship' => ['required', 'string', 'max:255'],
            'giving_reason' => ['required', 'string', 'max:2000'],

            'chronology' => ['required', 'string', 'max:5000'],
            'follow_up' => ['required', 'string', 'max:3000'],
            'has_attachment' => ['required', 'in:0,1'],
            'attachment_note' => ['nullable', 'string', 'max:255'],
            'attachment_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'required' => 'Kolom ini wajib diisi.',
            'date' => 'Format tanggal tidak valid.',
            'attachment_file.mimes' => 'Lampiran harus berupa PDF atau gambar (JPG, PNG, WEBP).',
            'attachment_file.max' => 'Ukuran file lampiran maksimal 5 MB.',
        ]);

        $attachmentPath = null;
        if ($request->boolean('has_attachment') && $request->hasFile('attachment_file')) {
            $attachmentPath = $request->file('attachment_file')->store('gratification-reports', 'public');
        }

        $report = GratificationReport::create([
            'ticket_number' => GratificationReport::generateTicketNumber(),
            'recipient_name' => $validated['recipient_name'],
            'recipient_nik_nip' => $validated['recipient_nik_nip'],
            'recipient_birth_place' => $validated['recipient_birth_place'],
            'recipient_birth_date' => $validated['recipient_birth_date'],
            'recipient_address' => $validated['recipient_address'],
            'recipient_position' => $validated['recipient_position'],
            'receipt_location' => $validated['receipt_location'] ?? null,
            'receipt_date' => $validated['receipt_date'],
            'gratification_type' => $validated['gratification_type'],
            'gratification_description' => $validated['gratification_description'],
            'estimated_value' => $validated['estimated_value'] ?? null,
            'giver_name' => $validated['giver_name'],
            'giver_address' => $validated['giver_address'],
            'giver_institution' => $validated['giver_institution'],
            'relationship' => $validated['relationship'],
            'giving_reason' => $validated['giving_reason'],
            'chronology' => $validated['chronology'],
            'follow_up' => $validated['follow_up'],
            'has_attachment' => $request->boolean('has_attachment'),
            'attachment_note' => $request->boolean('has_attachment') ? ($validated['attachment_note'] ?? null) : null,
            'attachment_path' => $attachmentPath,
            'status' => 'baru',
        ]);

        return redirect()
            ->route('aduan.upg.category', 'lapor-penerimaan-gratifikasi')
            ->with('gratification_ticket', $report->ticket_number);
    }
}
