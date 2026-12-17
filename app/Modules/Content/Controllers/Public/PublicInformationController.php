<?php

namespace App\Modules\Content\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ConflictOfInterest;
use App\Models\DiklatDocumentation;
use App\Models\DiklatGuideline;
use App\Models\DiklatProgram;
use App\Models\Facility;
use App\Models\GratificationReport;
use App\Models\Page;
use App\Models\WhistleblowingReport;
use App\Modules\Content\Requests\StoreConflictOfInterestRequest;
use App\Modules\Content\Requests\StoreWhistleblowingRequest;
use App\Modules\Content\Services\EmergencyReferralDataService;
use App\Modules\Content\Services\FaqDataService;
use App\Modules\Content\Services\InpatientTariffDataService;
use App\Modules\Content\Services\QualityIndicatorDataService;
use App\Modules\Content\Services\RegistrationFlowDataService;
use App\Modules\Content\Services\ZonaIntegritasDataService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicInformationController extends Controller
{
    /**
     * Rujukan Gawat Darurat
     */
    public function emergencyReferral()
    {
        $page = Page::with(['sections' => function ($query) {
            $query->where('is_active', true);
        }])
            ->where('slug', 'rujukan-gawat-darurat')
            ->where('is_active', true)
            ->firstOrFail();

        $emergencyData = EmergencyReferralDataService::get();

        return view('public.information.emergency-referral', compact('page', 'emergencyData'));
    }

    /**
     * Alur Pendaftaran
     */
    public function registrationFlow()
    {
        $page = Page::where('slug', 'alur-pendaftaran')
            ->where('is_active', true)
            ->firstOrFail();

        $rfData = RegistrationFlowDataService::get();

        return view('public.information.registration-flow', compact('page', 'rfData'));
    }

    /**
     * Tata Tertib Jam Berkunjung
     */
    public function visitingRules()
    {
        $page = Page::where(
            'slug',
            'tata-tertib-jam-berkunjung'
        )->where('is_active', true)->firstOrFail();

        return view('public.information.visiting-rules', compact('page'));
    }

    /**
     * Halaman Dinamis CMS (/halaman/{slug})
     */
    public function showPage(string $slug)
    {
        $page = Page::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('public.information.page-show', compact('page'));
    }

    /**
     * Tarif Kamar & Fasilitas Rawat Inap
     */
    public function inpatientTariff()
    {
        $page = Page::where('slug', 'tarif-rawat-inap')
            ->where('is_active', true)
            ->first();

        $tariffData = InpatientTariffDataService::get();
        $categories = InpatientTariffDataService::categories();

        return view('public.information.inpatient-tariff', compact('page', 'tariffData', 'categories'));
    }

    /**
     * FAQ
     */
    public function faq()
    {
        $page = Page::where('slug', 'faq')
            ->where('is_active', true)
            ->firstOrFail();

        $faqData = FaqDataService::get();

        return view('public.information.faq', compact('page', 'faqData'));
    }

    /**
     * Zona Integritas dan dokumen bukti dukung.
     */
    public function zonaIntegritas()
    {
        $data = ZonaIntegritasDataService::get();

        return view('public.information.zona-integritas', compact('data'));
    }

    /**
     * Indikator Nasional Mutu (INM)
     */
    public function qualityIndicators()
    {
        $page = Page::where('slug', 'indikator-mutu')
            ->where('is_active', true)
            ->first();

        $qualityData = QualityIndicatorDataService::get();

        return view('public.information.quality-indicators', compact('page', 'qualityData'));
    }

    /**
     * Detail Capaian Indikator Mutu (dengan Grafik & Analisis Lengkap)
     */
    public function qualityIndicatorDetail(string $slug)
    {
        $page = Page::where('slug', 'indikator-mutu')
            ->where('is_active', true)
            ->first();

        $qualityData = QualityIndicatorDataService::get();
        $items = array_values($qualityData['items'] ?? []);

        $currentIndex = null;
        foreach ($items as $idx => $it) {
            if (($it['slug'] ?? '') === $slug) {
                $currentIndex = $idx;
                break;
            }
        }

        abort_if($currentIndex === null, 404);

        $item = $items[$currentIndex];
        $prevItem = $currentIndex > 0 ? $items[$currentIndex - 1] : null;
        $nextItem = $currentIndex < count($items) - 1 ? $items[$currentIndex + 1] : null;
        $otherItems = array_values(array_filter($items, fn ($it) => ($it['slug'] ?? '') !== $slug));

        return view('public.information.quality-indicator-detail', compact(
            'page',
            'item',
            'prevItem',
            'nextItem',
            'otherItems'
        ));
    }

    /**
     * Pendidikan & Pelatihan (Diklat)
     */
    public function training()
    {
        $page = Page::where('slug', 'diklat')
            ->where('is_active', true)
            ->firstOrFail();

        return view('public.information.diklat', compact('page'));
    }

    /**
     * Detail Program Diklat (Pendidikan, Pelatihan, maupun Orientasi).
     */
    public function trainingDetail(DiklatProgram $program)
    {
        // Pastikan program masih aktif.
        abort_unless($program->is_active, 404);

        return view(
            'public.information.diklat-program-detail',
            compact('program')
        );
    }

    /**
     * Menampilkan brosur program pelatihan dalam format PDF viewer.
     * Berkas PDF asli ditampilkan langsung, sedangkan berkas gambar (JPG/PNG/WEBP)
     * dikonversi secara dinamis (on-the-fly) menjadi halaman PDF menggunakan FPDF.
     */
    public function trainingBrochure(DiklatProgram $program)
    {
        abort_unless($program->is_active, 404);

        $path = $program->flyer_image ?: ($program->image ?? null);
        $filePath = null;
        $mimeType = null;

        if ($path && Storage::disk('public')->exists($path)) {
            $filePath = Storage::disk('public')->path($path);
            $mimeType = Storage::disk('public')->mimeType($path);
        } else {
            // Gunakan gambar kartu / ilustrasi bawaan pelatihan sebagai fallback jika brosur belum diunggah khusus
            $fallbacks = [
                public_path('images/hospital-room-360.jpg'),
                public_path('images/rsud-header.png'),
            ];
            foreach ($fallbacks as $fallback) {
                if (file_exists($fallback)) {
                    $filePath = $fallback;
                    $mimeType = mime_content_type($fallback) ?: 'image/jpeg';
                    break;
                }
            }
        }

        abort_unless($filePath && file_exists($filePath), 404, 'Brosur pelatihan tidak ditemukan.');

        $slugName = Str::slug($program->name ?: 'pelatihan');
        $downloadFilename = 'Brosur-'.$slugName.'.pdf';

        // Jika berkas asli sudah PDF, tampilkan langsung
        if ($mimeType === 'application/pdf') {
            return response()->file($filePath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.$downloadFilename.'"',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        // Konversi gambar (JPG, PNG, WEBP) menjadi PDF on-the-fly
        $tempConvertedPath = null;
        if ($mimeType === 'image/webp' && function_exists('imagecreatefromwebp')) {
            $img = @imagecreatefromwebp($filePath);
            if ($img) {
                $tempConvertedPath = tempnam(sys_get_temp_dir(), 'brosur_webp_').'.png';
                imagepng($img, $tempConvertedPath);
                imagedestroy($img);
                $filePath = $tempConvertedPath;
            }
        }

        try {
            $imageSize = @getimagesize($filePath);
            abort_if(! $imageSize, 422, 'Dokumen gambar brosur tidak dapat diproses.');

            [$imageWidth, $imageHeight] = $imageSize;

            $isLandscape = $imageWidth > $imageHeight;
            $pageWidth = $isLandscape ? 297 : 210;
            $pageHeight = $isLandscape ? 210 : 297;

            $margin = 10;
            $maxWidth = $pageWidth - (2 * $margin);
            $maxHeight = $pageHeight - (2 * $margin);

            $ratio = min($maxWidth / $imageWidth, $maxHeight / $imageHeight);
            $renderWidth = $imageWidth * $ratio;
            $renderHeight = $imageHeight * $ratio;

            $x = ($pageWidth - $renderWidth) / 2;
            $y = ($pageHeight - $renderHeight) / 2;

            $pdf = new \FPDF($isLandscape ? 'L' : 'P', 'mm', 'A4');
            $pdf->SetTitle('Brosur '.($program->name ?: 'Pelatihan'), true);
            $pdf->AddPage();
            $pdf->Image($filePath, $x, $y, $renderWidth, $renderHeight);

            $pdfContent = $pdf->Output('S');

            return response($pdfContent, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="'.$downloadFilename.'"',
                'Content-Length' => strlen($pdfContent),
                'X-Content-Type-Options' => 'nosniff',
            ]);
        } finally {
            if ($tempConvertedPath && file_exists($tempConvertedPath)) {
                @unlink($tempConvertedPath);
            }
        }
    }

    public function education()
    {
        $page = Page::where('slug', 'pendidikan-pelatihan')
            ->where('is_active', true)
            ->firstOrFail();

        $diklatPrograms = DiklatProgram::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('start_at')
                    ->orWhereDate('start_at', '>', today());
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        // Kategori pendidikan: kategori selain pelatihan dan orientasi.
        $educationPrograms = $diklatPrograms
            ->filter(function ($program) {
                $category = strtolower(trim($program->category ?? ''));

                return ! in_array($category, ['pelatihan', 'orientasi']);
            })
            ->values();

        // Kategori pelatihan dan orientasi.
        $trainingPrograms = $diklatPrograms
            ->filter(function ($program) {
                $category = strtolower(trim($program->category ?? ''));

                return in_array($category, ['pelatihan', 'orientasi']);
            })
            ->values();

        $educationCards = view(
            'public.information.partials.diklat-program-cards',
            [
                'diklatPrograms' => $educationPrograms,
                'programType' => 'pendidikan',
            ]
        )->render();

        $trainingCards = view(
            'public.information.partials.diklat-program-cards',
            [
                'diklatPrograms' => $trainingPrograms,
                'programType' => 'pelatihan',
            ]
        )->render();

        $content = $page->content ?? '';

        $content = str_replace(
            '<!-- DYNAMIC_DIKLAT_PENDIDIKAN -->',
            $educationCards,
            $content
        );

        $content = str_replace(
            '<!-- DYNAMIC_DIKLAT_PELATIHAN -->',
            $trainingCards,
            $content
        );

        $guidelines = DiklatGuideline::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $guidelinesHtml = view(
            'public.information.partials.diklat-guideline-items',
            compact('guidelines')
        )->render();

        if (str_contains($content, '<!-- DYNAMIC_DIKLAT_GUIDELINES -->')) {
            $content = str_replace(
                '<!-- DYNAMIC_DIKLAT_GUIDELINES -->',
                $guidelinesHtml,
                $content
            );
        } else {
            $startTag = '<div class="diklat-file-list">';
            $startPos = strpos($content, $startTag);
            if ($startPos !== false) {
                $endTag = '<small class="diklat-doc-note">';
                $endPos = strpos($content, $endTag, $startPos);
                if ($endPos !== false) {
                    $content = substr_replace($content, $guidelinesHtml."\n\n            ", $startPos, $endPos - $startPos);
                }
            }
        }

        $page->content = $content;

        return view('public.information.pendidikan', compact('page'));
    }

    public function downloadGuideline(DiklatGuideline $guideline)
    {
        if ($guideline->external_url) {
            return redirect()->away($guideline->external_url);
        }

        abort_unless(
            $guideline->file_path && Storage::disk('public')->exists($guideline->file_path),
            404,
            'Berkas dokumen tidak ditemukan.'
        );

        $extension = pathinfo($guideline->file_path, PATHINFO_EXTENSION) ?: ($guideline->file_type ?: 'pdf');

        $cleanTitle = trim(preg_replace('/[\\\\\/:\*\?"<>\|]/', ' ', $guideline->title));
        $filename = $cleanTitle.'.'.$extension;

        return Storage::disk('public')->download($guideline->file_path, $filename);
    }

    public function facilities()
    {
        $page = Page::where('slug', 'fasilitas')
            ->where('is_active', true)
            ->firstOrFail();

        $facilities = Facility::with('photos')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('public.information.fasilitas', compact(
            'page',
            'facilities'
        ));
    }

    public function accreditation()
    {
        $page = Page::with([
            'accreditationCertificates' => function ($query) {
                $query->where('is_active', true);
            },
        ])
            ->where('slug', 'akreditasi')
            ->where('is_active', true)
            ->firstOrFail();

        return view('public.information.akreditasi', compact('page'));
    }

    public function documentation()
    {
        $page = Page::where('slug', 'dokumentasi')
            ->where('is_active', true)
            ->firstOrFail();

        $documentations = DiklatDocumentation::with('photos')
            ->where('is_active', true)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $cards = $documentations->map(function ($item) {
            $photos = $item->photos
                ->pluck('image_path')
                ->filter()
                ->values();

            // Dokumentasi lama mungkin hanya memiliki foto utama.
            if (
                $item->image_path &&
                ! $photos->contains($item->image_path)
            ) {
                $photos->prepend($item->image_path);
            }

            $imageUrl = $item->image_path
                ? asset('storage/'.$item->image_path)
                : asset('images/no-image.png');

            $title = e($item->title);

            $date = $item->event_date
                ? e($item->event_date->translatedFormat('d F Y'))
                : '';

            $categoryLabels = [
                'orientasi' => 'Orientasi PPDS, Dokter Muda, dan Nakes',
                'pelatihan' => 'Pelatihan',
                'kunjungan' => 'Studi Banding & Kunjungan Institusi',
            ];

            $category = $item->category;

            $categoryLabel = e(
                $categoryLabels[$category] ?? 'Lainnya'
            );

            return '
                <a
                    href="'.route(
                'information.documentation.detail',
                $item->id
            ).'"
                    class="diklat-dokumentasi__card"
                    data-category="'.e($category).'"
                    aria-label="Lihat dokumentasi '.$title.'"
                >
                    <div class="diklat-dokumentasi__image">
                        <img
                            src="'.e($imageUrl).'"
                            alt="'.$title.'"
                            loading="lazy"
                        >
                    </div>

                    <div class="diklat-dokumentasi__caption">
                        <span class="diklat-dokumentasi__category">
                            '.$categoryLabel.'
                        </span>

                        <h3>'.$title.'</h3>

                        '.($date !== '' ? '
                            <p class="diklat-dokumentasi__meta">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    width="15" height="15"
                                    viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                                    <path d="M16 3v4M8 3v4M3 11h18"/>
                                </svg>
                                <span>'.$date.'</span>
                            </p>
                        ' : '').'

                        <span class="diklat-dokumentasi__card-arrow"
                            aria-hidden="true">→</span>
                    </div>
                </a>
            ';
        })->implode('');

        // Satu grid berisi seluruh dokumentasi untuk difilter dan dipaginasi.
        $page->content = preg_replace(
            '/<!--\s*DOKUMENTASI_CARDS\s*-->/',
            addcslashes($cards, '\\$'),
            $page->content
        );

        return view('public.information.dokumentasi', compact('page'));
    }

    /**
     * Detail Dokumentasi Kegiatan
     */
    public function documentationDetail(DiklatDocumentation $documentation)
    {
        abort_unless($documentation->is_active, 404);

        $documentation->load('photos');

        // Ambil foto tambahan sesuai urutan.
        $photos = $documentation->photos
            ->pluck('image_path')
            ->filter()
            ->values();

        // Tambahkan foto utama jika belum masuk daftar.
        if (
            $documentation->image_path &&
            ! $photos->contains($documentation->image_path)
        ) {
            $photos->prepend($documentation->image_path);
        }

        // Ubah path menjadi URL publik.
        $photoUrls = $photos
            ->map(fn ($path) => asset('storage/'.$path))
            ->values();

        return view('public.information.dokumentasi-detail', [
            'documentation' => $documentation,
            'photoUrls' => $photoUrls,
        ]);
    }

    /**
     * Halaman Aduan
     */
    public function onlineComplaint()
    {
        $page = Page::where('slug', 'pengaduan-online-pasien')
            ->where('is_active', true)
            ->firstOrFail();

        return view('public.aduan.pengaduan-online-pasien', compact('page'));
    }

    public function conflictOfInterest()
    {
        $page = Page::where('slug', 'lapor-benturan-kepentingan')
            ->where('is_active', true)
            ->first();

        return view('public.aduan.lapor-benturan-kepentingan', compact('page'));
    }

    public function storeConflictOfInterest(StoreConflictOfInterestRequest $request)
    {
        $validated = $request->validated();

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('conflict-of-interest-attachments', 'local');
        }

        $ticketNumber = 'COI-'.now()->format('Ymd').'-'.Str::upper(Str::random(24));

        $isAnonymous = $request->boolean('is_anonymous');
        $reporterName = $isAnonymous ? 'Anonim (Dirahasiakan)' : $validated['reporter_name'];

        ConflictOfInterest::create([
            'ticket_number' => $ticketNumber,
            'report_type' => $validated['report_type'],
            'is_anonymous' => $isAnonymous,
            'reporter_name' => $reporterName,
            'reporter_type' => $validated['reporter_type'],
            'reporter_nip_nik' => $validated['reporter_nip_nik'] ?? null,
            'reporter_unit' => $validated['reporter_unit'] ?? null,
            'reporter_phone' => $validated['reporter_phone'],
            'reporter_email' => $validated['reporter_email'] ?? null,
            'reported_party_name' => $validated['reported_party_name'] ?? null,
            'reported_party_position' => $validated['reported_party_position'] ?? null,
            'category' => $validated['category'],
            'incident_date' => $validated['incident_date'] ?? null,
            'incident_location' => $validated['incident_location'] ?? null,
            'chronology' => $validated['chronology'],
            'attachment_path' => $attachmentPath,
            'status' => 'baru',
        ]);

        return redirect()
            ->route('aduan.lapor.benturan.kepentingan')
            ->with('coi_success', true)
            ->with('ticket_number', $ticketNumber)
            ->with('report_type', $validated['report_type']);
    }

    public function whistleblowing()
    {
        $page = Page::where('slug', 'whistle-blowing-system')
            ->where('is_active', true)
            ->first();

        return view('public.aduan.whistle-blowing-system', compact('page'));
    }

    public function storeWhistleblowing(StoreWhistleblowingRequest $request)
    {
        $validated = $request->validated();

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('wbs-attachments', 'local');
        }

        $ticketNumber = 'WBS-'.now()->format('Ymd').'-'.Str::upper(Str::random(24));

        $isAnonymous = $request->boolean('is_anonymous');
        $reporterName = $isAnonymous ? 'Anonim (Dirahasiakan)' : ($validated['reporter_name'] ?? 'Anonim');

        WhistleblowingReport::create([
            'ticket_number' => $ticketNumber,
            'is_anonymous' => $isAnonymous,
            'reporter_name' => $reporterName,
            'reporter_contact' => $validated['reporter_contact'],
            'category' => $validated['category'],
            'incident_date' => $validated['incident_date'],
            'reported_party' => $validated['reported_party'],
            'incident_location' => $validated['incident_location'],
            'chronology' => $validated['chronology'],
            'attachment_path' => $attachmentPath,
            'status' => 'baru',
        ]);

        return redirect()
            ->route('aduan.whistle.blowing.system')
            ->with('wbs_success', true)
            ->with('ticket_number', $ticketNumber);
    }

    /**
     * Halaman Publik Lacak Tiket Aduan, WBS & Benturan Kepentingan
     * Dilengkapi Transparansi Laporan Publik Terkini
     */
    public function trackComplaint(Request $request)
    {
        $ticket = trim((string) $request->input('ticket', ''));
        $verification = trim((string) $request->input('verification', ''));
        $searchResult = null;
        $hasSearched = $request->isMethod('post') && $ticket !== '';
        $verificationMissing = $hasSearched && $verification === '';

        if ($hasSearched && ! $verificationMissing) {
            $upperTicket = strtoupper($ticket);

            // 1. Cari di Pengaduan Layanan Umum
            $complaint = Complaint::where('ticket_number', $ticket)
                ->orWhere('ticket_number', $upperTicket)
                ->first();

            if ($complaint && $this->matchesReporterContact($verification, [$complaint->email, $complaint->phone])) {
                $status = $complaint->status;
                $step = match ($status) {
                    'selesai' => 3,
                    'diproses' => 2,
                    default => 1,
                };

                $searchResult = [
                    'type' => 'Umum',
                    'type_label' => 'Aduan Layanan Umum',
                    'ticket_number' => $complaint->ticket_number,
                    'created_at' => $complaint->created_at,
                    'updated_at' => $complaint->updated_at,
                    'category' => $complaint->category,
                    'subject' => $complaint->subject ?: $complaint->category,
                    'content' => $complaint->message,
                    'status' => $status,
                    'step' => $step,
                    'status_label' => match ($status) {
                        'selesai' => 'Selesai Ditindaklanjuti',
                        'diproses' => 'Sedang Diproses Tim',
                        default => 'Laporan Masuk (Pending)'
                    },
                    'status_badge' => match ($status) {
                        'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'diproses' => 'bg-sky-50 text-sky-700 border-sky-200',
                        default => 'bg-amber-50 text-amber-700 border-amber-200'
                    },
                    'reply' => $complaint->reply,
                    'reply_title' => 'Tanggapan Resmi Tim Humas & Pengaduan RSUD R.A.A. Tjokronegoro',
                    'reply_by' => 'Tim Humas RSUD',
                    'attachment_url' => null,
                    'attachment_filename' => null,
                    'is_image' => false,
                    'is_pdf' => false,
                ];
            }

            // 2. Cari di Whistle Blowing System (WBS)
            if (! $searchResult) {
                $wbs = WhistleblowingReport::where('ticket_number', $ticket)
                    ->orWhere('ticket_number', $upperTicket)
                    ->first();

                if ($wbs && $this->matchesReporterContact($verification, [$wbs->reporter_contact])) {
                    $status = $wbs->status;
                    $step = match ($status) {
                        'selesai', 'ditolak' => 3,
                        'ditindaklanjuti', 'verifikasi' => 2,
                        default => 1,
                    };

                    $searchResult = [
                        'type' => 'WBS',
                        'type_label' => 'Whistle Blowing System (WBS)',
                        'ticket_number' => $wbs->ticket_number,
                        'created_at' => $wbs->created_at,
                        'updated_at' => $wbs->updated_at,
                        'category' => $wbs->category,
                        'subject' => 'Laporan WBS: '.$wbs->category,
                        'content' => 'Detail kronologi dan bukti lampiran dirahasiakan demi keamanan pelapor (UU PDP & Perlindungan Whistleblower).',
                        'status' => $status,
                        'step' => $step,
                        'status_label' => match ($status) {
                            'selesai' => 'Selesai Ditindaklanjuti',
                            'ditindaklanjuti' => 'Sedang Ditindaklanjuti Tim',
                            'verifikasi' => 'Sedang Diverifikasi SPI',
                            'ditolak' => 'Laporan Ditolak / Tidak Memenuhi Syarat',
                            default => 'Laporan Masuk (Pending)'
                        },
                        'status_badge' => match ($status) {
                            'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'ditindaklanjuti', 'verifikasi' => 'bg-sky-50 text-sky-700 border-sky-200',
                            'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
                            default => 'bg-amber-50 text-amber-700 border-amber-200'
                        },
                        'reply' => $wbs->spi_notes,
                        'reply_title' => 'Hasil Penelaahan & Rekomendasi Satuan Pemeriksa Internal (SPI)',
                        'reply_by' => 'SPI RSUD R.A.A. Tjokronegoro',
                        'attachment_url' => null,
                        'attachment_filename' => null,
                        'is_image' => false,
                        'is_pdf' => false,
                    ];
                }
            }

            // 3. Cari di Benturan Kepentingan (COI)
            if (! $searchResult) {
                $coi = ConflictOfInterest::where('ticket_number', $ticket)
                    ->orWhere('ticket_number', $upperTicket)
                    ->first();

                if ($coi && $this->matchesReporterContact($verification, [$coi->reporter_email, $coi->reporter_phone])) {
                    $status = $coi->status;
                    $step = match ($status) {
                        'selesai', 'ditolak' => 3,
                        'ditindaklanjuti', 'verifikasi' => 2,
                        default => 1,
                    };

                    $searchResult = [
                        'type' => 'Konflik Kepentingan',
                        'type_label' => 'Benturan Kepentingan ('.ucfirst($coi->report_type).')',
                        'ticket_number' => $coi->ticket_number,
                        'created_at' => $coi->created_at,
                        'updated_at' => $coi->updated_at,
                        'category' => $coi->category,
                        'subject' => ucfirst($coi->report_type).': '.$coi->category,
                        'content' => 'Detail kronologi dan bukti lampiran dirahasiakan demi keamanan pelapor.',
                        'status' => $status,
                        'step' => $step,
                        'status_label' => match ($status) {
                            'selesai' => 'Selesai Ditangani',
                            'ditindaklanjuti' => 'Sedang Ditindaklanjuti',
                            'verifikasi' => 'Sedang Diverifikasi SPI',
                            'ditolak' => 'Ditolak / Tidak Relevan',
                            default => 'Laporan Masuk (Pending)'
                        },
                        'status_badge' => match ($status) {
                            'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'ditindaklanjuti', 'verifikasi' => 'bg-sky-50 text-sky-700 border-sky-200',
                            'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
                            default => 'bg-amber-50 text-amber-700 border-amber-200'
                        },
                        'reply' => $coi->spi_notes,
                        'reply_title' => 'Catatan & Penanganan Satuan Pemeriksa Internal (SPI)',
                        'reply_by' => 'SPI RSUD R.A.A. Tjokronegoro',
                        'attachment_url' => null,
                        'attachment_filename' => null,
                        'is_image' => false,
                        'is_pdf' => false,
                    ];
                }
            }

            // 4. Cari di Laporan Penerimaan Gratifikasi (UPG)
            if (! $searchResult) {
                $upg = GratificationReport::where('ticket_number', $ticket)
                    ->orWhere('ticket_number', $upperTicket)
                    ->first();

                if ($upg && $this->matchesReporterContact($verification, [$upg->recipient_nik_nip])) {
                    $status = $upg->status;
                    $step = match ($status) {
                        'selesai', 'ditolak' => 3,
                        'ditindaklanjuti', 'verifikasi' => 2,
                        default => 1,
                    };

                    $searchResult = [
                        'type' => 'UPG',
                        'type_label' => 'Laporan Penerimaan Gratifikasi (UPG)',
                        'ticket_number' => $upg->ticket_number,
                        'created_at' => $upg->created_at,
                        'updated_at' => $upg->handled_at ?: $upg->updated_at,
                        'category' => $upg->gratification_type,
                        'subject' => 'Laporan Gratifikasi: '.$upg->gratification_type,
                        'content' => 'Detail kronologi dan bukti lampiran dirahasiakan dan diproses secara tertutup oleh Tim UPG.',
                        'status' => $status,
                        'step' => $step,
                        'status_label' => match ($status) {
                            'selesai' => 'Selesai Ditindaklanjuti',
                            'ditindaklanjuti' => 'Sedang Ditindaklanjuti Tim UPG',
                            'verifikasi' => 'Sedang Diverifikasi Tim UPG',
                            'ditolak' => 'Laporan Ditolak / Tidak Memenuhi Syarat',
                            default => 'Laporan Masuk (Menunggu Verifikasi)'
                        },
                        'status_badge' => match ($status) {
                            'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'ditindaklanjuti', 'verifikasi' => 'bg-sky-50 text-sky-700 border-sky-200',
                            'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
                            default => 'bg-amber-50 text-amber-700 border-amber-200'
                        },
                        'reply' => $upg->admin_notes,
                        'reply_title' => 'Catatan & Tindak Lanjut Tim Unit Pengendalian Gratifikasi (UPG)',
                        'reply_by' => 'Tim UPG RSUD R.A.A. Tjokronegoro',
                        'attachment_url' => null,
                        'attachment_filename' => null,
                        'is_image' => false,
                        'is_pdf' => false,
                    ];
                }
            }
        }

        // Ambil Data Aduan Publik Terbaru & Sedang Ditangani (Transparansi Pelayanan)
        $publicList = collect();

        // 1. Complaint
        $complaints = Complaint::latest()->take(30)->get();
        foreach ($complaints as $c) {
            $tkt = $c->ticket_number ?: ('TKT-'.$c->created_at->format('Ymd').'-'.str_pad($c->id, 4, '0', STR_PAD_LEFT));
            $maskedTicket = preg_replace('/([A-Za-z0-9]{4,6})$/', '******', $tkt);
            $excerpt = $c->subject ? ($c->subject.' - '.Str::limit($c->message, 60)) : Str::limit($c->message, 80);

            $publicList->push([
                'id' => 'comp_'.$c->id,
                'full_ticket' => $tkt,
                'ticket_number' => $maskedTicket,
                'type' => 'Umum',
                'type_color' => 'teal',
                'content' => $excerpt,
                'status' => match ($c->status) {
                    'selesai' => 'Selesai',
                    'diproses' => 'Diproses',
                    default => 'Pending'
                },
                'status_raw' => $c->status,
                'created_at' => $c->created_at,
            ]);
        }

        // 2. WBS (jangan ekspos nomor tiket utuh ataupun kronologi ke daftar publik)
        $wbsReports = WhistleblowingReport::latest()->take(30)->get();
        foreach ($wbsReports as $w) {
            $maskedTicket = preg_replace('/([A-Za-z0-9]{4,})$/', '******', (string) $w->ticket_number);
            $publicList->push([
                'id' => 'wbs_'.$w->id,
                'ticket_number' => $maskedTicket,
                'type' => 'WBS',
                'type_color' => 'rose',
                'content' => 'Laporan WBS — '.$w->category.' (Detail dirahasiakan)',
                'status' => match ($w->status) {
                    'selesai' => 'Selesai',
                    'ditindaklanjuti', 'verifikasi' => 'Diproses',
                    'ditolak' => 'Ditolak',
                    default => 'Pending'
                },
                'status_raw' => $w->status,
                'created_at' => $w->created_at,
            ]);
        }

        // 3. COI (jangan ekspos nomor tiket utuh ataupun kronologi ke daftar publik)
        $coiReports = ConflictOfInterest::latest()->take(30)->get();
        foreach ($coiReports as $co) {
            $maskedTicket = preg_replace('/([A-Za-z0-9]{4,})$/', '******', (string) $co->ticket_number);
            $publicList->push([
                'id' => 'coi_'.$co->id,
                'ticket_number' => $maskedTicket,
                'type' => 'Konflik',
                'type_color' => 'amber',
                'content' => 'Benturan Kepentingan — '.$co->category.' (Detail dirahasiakan)',
                'status' => match ($co->status) {
                    'selesai' => 'Selesai',
                    'ditindaklanjuti', 'verifikasi' => 'Diproses',
                    'ditolak' => 'Ditolak',
                    default => 'Pending'
                },
                'status_raw' => $co->status,
                'created_at' => $co->created_at,
            ]);
        }

        // Urutkan berdasarkan waktu masuk terbaru
        $sorted = $publicList->sortByDesc('created_at')->values();

        // Paginate secara manual
        $perPage = 10;
        $page = Paginator::resolveCurrentPage('page') ?: 1;
        $sliced = $sorted->slice(($page - 1) * $perPage, $perPage)->values();
        $paginatedReports = new LengthAwarePaginator(
            $sliced,
            $sorted->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('public.aduan.lacak', [
            'ticket' => $ticket,
            'verification' => $verification,
            'verificationMissing' => $verificationMissing,
            'searchResult' => $searchResult,
            'hasSearched' => $hasSearched,
            'reports' => $paginatedReports,
        ]);
    }

    /**
     * Verifikasi faktor kedua pelacakan tiket: cocokkan email atau 4 digit terakhir nomor HP/kontak pelapor.
     *
     * @param  array<int, string|null>  $contacts
     */
    private function matchesReporterContact(string $input, array $contacts): bool
    {
        $normalizedInput = strtolower(trim($input));
        $inputDigits = preg_replace('/\D+/', '', $normalizedInput) ?? '';

        if ($normalizedInput === '') {
            return false;
        }

        foreach ($contacts as $contact) {
            $clean = strtolower(trim((string) $contact));
            if ($clean === '') {
                continue;
            }

            if ($clean === $normalizedInput) {
                return true;
            }

            $contactDigits = preg_replace('/\D+/', '', $clean) ?? '';
            if (strlen($inputDigits) === 4 && strlen($contactDigits) >= 4 && str_ends_with($contactDigits, $inputDigits)) {
                return true;
            }
        }

        return false;
    }
}
