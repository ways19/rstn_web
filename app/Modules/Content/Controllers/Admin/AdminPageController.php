<?php

namespace App\Modules\Content\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Modules\Content\Requests\PageRequest;
use App\Modules\Content\Services\PageService;
use App\Modules\Content\Services\PpidDocumentService;
use App\Modules\Content\Services\PageSectionService;
use App\Models\AccreditationCertificate;
use App\Models\DiklatDocumentation;
use App\Models\Facility;
use App\Models\DiklatProgram;
use App\Models\DiklatGuideline;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class AdminPageController extends Controller
{
    public function __construct(
        protected PageService $pageService,
        protected PpidDocumentService $documentService,
        protected PageSectionService $sectionService
    ) {}

    public function index()
    {
        $pages = $this->pageService->getAll()
            ->sortBy(function ($page) {
                $category = strtolower(trim((string) $page->category));
                $categoryRank = match ($category) {
                    'profil', 'profil rs' => 10,
                    'berita' => 20,
                    'ppid' => 30,
                    'informasi' => 40,
                    'aduan' => 50,
                    'media' => 60,
                    default => 70,
                };

                $slugRank = match ($page->slug) {
                    // PPID
                    'profil-ppid' => 1,
                    'sk-tim-ppid' => 2,
                    'struktur-ppid' => 3,
                    'tugas-fungsi-ppid' => 4,
                    'maklumat-pelayanan-informasi' => 5,
                    'informasi-berkala' => 6,
                    'informasi-serta-merta' => 7,
                    'informasi-setiap-saat' => 8,
                    'informasi-dikecualikan' => 9,
                    'permintaan-informasi' => 10,
                    'pengajuan-keberatan' => 11,
                    'lacak-permohonan' => 12,
                    'statistik-permohonan-informasi' => 13,
                    // Informasi
                    'rujukan-gawat-darurat' => 1,
                    'alur-pendaftaran' => 2,
                    'tata-tertib-jam-berkunjung' => 3,
                    'faq' => 4,
                    'diklat' => 5,
                    'pendidikan-pelatihan' => 6,
                    'fasilitas' => 7,
                    'akreditasi' => 8,
                    'dokumentasi' => 9,
                    'indikator-mutu' => 10,
                    'zona-integritas' => 11,
                    // Aduan
                    'pengaduan-online-pasien' => 1,
                    'lapor-benturan-kepentingan' => 2,
                    'whistle-blowing-system' => 3,
                    'unit-pengendalian-gratifikasi' => 4,
                    // Media
                    'media/edukasi-kesehatan', 'edukasi-kesehatan' => 1,
                    'media/galeri', 'galeri-foto-video' => 2,
                    'media/perpustakaan', 'perpustakaan' => 3,
                    default => 999,
                };

                return sprintf('%02d-%s-%04d-%06d', $categoryRank, $category, $slugRank, (int) $page->id);
            })
            ->values();

        $documents = $this->documentService->getAll()
            ->sortBy([
                ['category', 'asc'],
                ['sort_order', 'asc'],
                ['title', 'asc'],
            ]);

        $sections = PageSection::with('page')
            ->orderBy('page_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $ppidSlugs = [
            'informasi-berkala',
            'informasi-serta-merta',
            'informasi-setiap-saat',
            'informasi-dikecualikan',
        ];

        $ppidInfoPages = Page::whereIn('slug', $ppidSlugs)
            ->with([
                'sections' => function ($q) {
                    $q->where('level', 1)
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->with([
                            'placements' => fn ($pq) => $pq->orderBy('sort_order')->orderBy('id')->with('document'),
                            'children' => fn ($cq) => $cq->orderBy('sort_order')->orderBy('id')->with([
                                'placements' => fn ($pq) => $pq->orderBy('sort_order')->orderBy('id')->with('document'),
                            ]),
                        ]);
                },
            ])
            ->get()
            ->sortBy(fn ($p) => array_search($p->slug, $ppidSlugs, true))
            ->values();

        return view(
            'admin.content.pages.index',
            compact('pages', 'documents', 'sections', 'ppidInfoPages')
        );
    }

    public function create()
    {
        return view('admin.content.pages.create');
    }

    public function store(PageRequest $request)
    {
        $data = $request->validated();

        $this->pageService->createPage($data);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Halaman berhasil ditambahkan.');
    }

    public function storeSection(Request $request, Page $page)
    {
        $data = $request->validate([
            'section_title' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'integer', 'exists:page_sections,id'],
        ]);

        $parentId = $data['parent_id'] ?? null;
        $nextSectionOrder = ((int) PageSection::where('page_id', $page->id)
            ->where('parent_id', $parentId)
            ->max('sort_order')) + 1;

        $this->sectionService->createSection([
            'page_id' => $page->id,
            'title' => $data['section_title'],
            'parent_id' => $parentId,
            'sort_order' => $nextSectionOrder,
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Induk informasi berhasil ditambahkan.');
    }

    public function storeInformation(Request $request, Page $page)
    {
        $data = $request->validate([
            'new_information.title' => ['required', 'string', 'max:255'],
            'new_information.section_id' => [
                'required',
                'integer',
                'exists:page_sections,id',
            ],
            'new_information.type' => [
                'required',
                'in:file,page,link',
            ],
            'new_information.file' => [
                'nullable',
                'file',
                'mimes:pdf',
                'max:10240',
            ],
            'new_information.page_id' => [
                'nullable',
                'integer',
                'exists:pages,id',
            ],
            'new_information.url' => [
                'nullable',
                'string',
                'max:500',
            ],
            'new_information.internal_url' => [
                'nullable',
                'string',
                'max:500',
            ],
            'new_information.year' => [
                'nullable',
                'integer',
                'min:2000',
                'max:2100',
            ],
        ]);

        $information = $data['new_information'];
        $resolvedType = $information['type'];
        $resolvedUrl = $information['url'] ?? null;

        // Jika memilih "Halaman Website" via dropdown internal_url (mis. /tentang-kami#visi-misi),
        // simpan sebagai tautan internal langsung agar halaman publik PPID langsung membuka tujuan tersebut.
        if ($resolvedType === 'page' && ! empty($information['internal_url'])) {
            $resolvedType = 'link';
            $resolvedUrl = $information['internal_url'];
        }

        $this->documentService->createDocument([
            'title' => $information['title'],
            'category' => 'PPID',
            'year' => ! empty($information['year']) ? (int) $information['year'] : (int) date('Y'),
            'type' => $resolvedType,
            'file_path' => $information['file'] ?? null,
            'page_id' => $information['page_id'] ?? null,
            'url' => $resolvedUrl,
            'page_section_id' => $information['section_id'],
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Informasi berhasil ditambahkan.');
    }

    

    public function edit(Page $page)
    {
        if ($page->slug === 'media/edukasi-kesehatan') {
            return redirect()->route('admin.media.education');
        }
        if ($page->slug === 'media/galeri') {
            return redirect()->route('admin.media.gallery');
        }
        if ($page->slug === 'media/perpustakaan') {
            return redirect()->route('admin.media.library');
        }
        if (in_array($page->slug, ['profil-ppid', 'struktur-ppid'], true)) {
            $ppidData = \App\Modules\Ppid\Services\PpidProfileDataService::get();
            return view('admin.content.pages.edit-ppid-profile', compact('page', 'ppidData'));
        }
        if ($page->slug === 'tugas-fungsi-ppid') {
            $dutiesData = \App\Modules\Ppid\Services\PpidDutiesDataService::get();
            return view('admin.content.pages.edit-ppid-duties', compact('page', 'dutiesData'));
        }
        if ($page->slug === 'diklat') {
            $diklatData = \App\Modules\Content\Services\DiklatProfileDataService::get();
            return view('admin.content.pages.edit-diklat-profile', compact('page', 'diklatData'));
        }
        if ($page->slug === 'rujukan-gawat-darurat') {
            $emergencyData = \App\Modules\Content\Services\EmergencyReferralDataService::get();
            return view('admin.content.pages.edit-emergency-referral', compact('page', 'emergencyData'));
        }
        if ($page->slug === 'indikator-mutu') {
            $qualityData = \App\Modules\Content\Services\QualityIndicatorDataService::get();
            return view('admin.content.pages.edit-quality-indicators', compact('page', 'qualityData'));
        }
        if ($page->slug === 'faq') {
            $faqData = \App\Modules\Content\Services\FaqDataService::get();
            return view('admin.content.pages.edit-faq', compact('page', 'faqData'));
        }
        if ($page->slug === 'alur-pendaftaran') {
            $rfData = \App\Modules\Content\Services\RegistrationFlowDataService::get();
            return view('admin.content.pages.edit-registration-flow', compact('page', 'rfData'));
        }
        if ($page->slug === 'tata-tertib-jam-berkunjung') {
            $visitingData = \App\Modules\Content\Services\VisitingRulesDataService::get();
            return view('admin.content.pages.edit-visiting-rules', compact('page', 'visitingData'));
        }
        if ($page->slug === 'unit-pengendalian-gratifikasi') {
            $upgData = \App\Modules\Content\Services\UpgDataService::getData($page);
            $upgDocuments = \App\Models\UpgDocument::orderByDesc('year')
                ->orderBy('sort_order')
                ->latest('id')
                ->get();
            return view('admin.content.pages.edit-upg', compact('page', 'upgData', 'upgDocuments'));
        }
        if (in_array($page->slug, [
            'permintaan-informasi',
            'pengajuan-keberatan',
            'lacak-permohonan',
            'statistik-permohonan-informasi',
            'pengaduan-online-pasien',
            'lapor-benturan-kepentingan',
            'whistle-blowing-system',
        ], true)) {
            return view('admin.content.pages.edit-simple-page', compact('page'));
        }

        $sections = PageSection::where('page_id', $page->id)
            ->with([
                'children.placements.document',
                'placements.document',
            ])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $documents = $this->documentService->getAll()
            ->sortBy([
                ['sort_order', 'asc'],
                ['title', 'asc'],
            ]);

        $page->load(['accreditationCertificates', 'diklatGuidelines']);

        $diklatDocumentations = collect();

        if ($page->slug === 'dokumentasi') {
            $diklatDocumentations = DiklatDocumentation::orderByDesc('event_date')
                ->orderByDesc('created_at')
                ->get();
        }

        // Data fasilitas untuk halaman CMS.
        $facilities = collect();

        // Data program Diklat untuk halaman CMS.
        $diklatPrograms = collect();

        // Form utama selalu digunakan untuk menambah program baru.
        $isEditingDiklat = false;
        $diklatForm = null;

        if ($page->slug === 'pendidikan-pelatihan') {
            $diklatPrograms = DiklatProgram::orderByRaw("
                    CASE
                        WHEN LOWER(category) NOT IN ('pelatihan', 'orientasi') THEN 0
                        ELSE 1
                    END
                ")
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        }

        if ($page->slug === 'fasilitas') {
            $facilities = Facility::orderBy('sort_order')
                ->orderBy('id')
                ->get();
        }

        // Daftar halaman aktif & pilihan tautan cepat dinamis (dari tabel menus + pages + anchor profil)
        $pages = Page::where('is_active', true)
            ->orderBy('title')
            ->get();

        $normalizeRelativeUrl = function (?string $raw): ?string {
            $raw = trim((string) $raw);
            if ($raw === '' || $raw === '#') {
                return null;
            }
            $appUrl = rtrim((string) config('app.url'), '/');
            if ($appUrl !== '' && str_starts_with($raw, $appUrl)) {
                $rel = substr($raw, strlen($appUrl));
                return $rel === '' ? '/' : $rel;
            }
            if (preg_match('#^https?://(127\.0\.0\.1|localhost)(:\d+)?(/.*)$#i', $raw, $m)) {
                return $m[3];
            }
            return $raw;
        };

        $quickLinkGroups = [
            'Bagian Profil RSUD (Tentang Kami)' => [
                ['label' => 'Tentang Kami — Kedudukan Domisili & Alamat Lengkap', 'url' => '/tentang-kami#lokasi-kontak'],
                ['label' => 'Tentang Kami — Visi dan Misi', 'url' => '/tentang-kami#visi-misi'],
                ['label' => 'Tentang Kami — Tugas Pokok & Fungsi', 'url' => '/tentang-kami#tugas-fungsi'],
                ['label' => 'Tentang Kami — Struktur Organisasi & Profil Pimpinan', 'url' => '/tentang-kami#pejabat'],
                ['label' => 'Tentang Kami — Profil Lengkap RSUD', 'url' => '/tentang-kami'],
            ],
        ];

        $seenUrls = collect($quickLinkGroups['Bagian Profil RSUD (Tentang Kami)'])->pluck('url')->all();

        $publicMenus = \App\Models\Menu::where('location', 'public')
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->with('activeChildren.activeChildren')
            ->orderBy('order')
            ->get();

        $standaloneMenuItems = [];
        foreach ($publicMenus as $menu) {
            if ($menu->activeChildren->isNotEmpty()) {
                $groupItems = [];
                $parentUrl = $normalizeRelativeUrl($menu->link);
                if ($parentUrl && ! in_array($parentUrl, $seenUrls, true)) {
                    $seenUrls[] = $parentUrl;
                    $groupItems[] = [
                        'label' => $menu->title . ' (Halaman Utama)',
                        'url' => $parentUrl,
                    ];
                }
                foreach ($menu->activeChildren as $child) {
                    $url = $normalizeRelativeUrl($child->link);
                    if ($url && ! in_array($url, $seenUrls, true)) {
                        $seenUrls[] = $url;
                        $groupItems[] = [
                            'label' => $menu->title . ' — ' . $child->title,
                            'url' => $url,
                        ];
                    }
                    foreach ($child->activeChildren as $grandChild) {
                        $gUrl = $normalizeRelativeUrl($grandChild->link);
                        if ($gUrl && ! in_array($gUrl, $seenUrls, true)) {
                            $seenUrls[] = $gUrl;
                            $groupItems[] = [
                                'label' => $menu->title . ' — ' . $child->title . ' — ' . $grandChild->title,
                                'url' => $gUrl,
                            ];
                        }
                    }
                }
                if (! empty($groupItems)) {
                    $quickLinkGroups['Menu: ' . $menu->title] = $groupItems;
                }
            } else {
                $url = $normalizeRelativeUrl($menu->link);
                if ($url && ! in_array($url, $seenUrls, true)) {
                    $seenUrls[] = $url;
                    $standaloneMenuItems[] = [
                        'label' => $menu->title,
                        'url' => $url,
                    ];
                }
            }
        }

        if (! empty($standaloneMenuItems)) {
            $quickLinkGroups['Menu Utama Website'] = $standaloneMenuItems;
        }

        $registrationFlowData = $page->slug === 'alur-pendaftaran'
            ? \App\Modules\Content\Services\RegistrationFlowDataService::get()
            : null;

        return view(
            'admin.content.pages.edit',
            compact(
                'page',
                'pages',
                'quickLinkGroups',
                'sections',
                'documents',
                'diklatDocumentations',
                'facilities',
                'diklatPrograms',
                'isEditingDiklat',
                'diklatForm',
                'registrationFlowData'
            )
        );
    }

    public function update(PageRequest $request, Page $page)
    {
        $data = $request->validated();

        if (in_array($page->slug, ['profil-ppid', 'struktur-ppid'], true) && $request->boolean('ppid_structured')) {
            \App\Modules\Ppid\Services\PpidProfileDataService::save((array) $request->input('ppid', []));
        }
        if ($page->slug === 'tugas-fungsi-ppid' && $request->boolean('ppid_duties_structured')) {
            \App\Modules\Ppid\Services\PpidDutiesDataService::save((array) $request->input('duties', []));
        }
        if ($page->slug === 'diklat' && $request->boolean('diklat_profile_structured')) {
            \App\Modules\Content\Services\DiklatProfileDataService::save((array) $request->input('diklat', []));
        }
        if ($page->slug === 'tata-tertib-jam-berkunjung' && $request->boolean('visiting_rules_structured')) {
            \App\Modules\Content\Services\VisitingRulesDataService::save((array) $request->input('visiting', []));
        }
        if ($page->slug === 'unit-pengendalian-gratifikasi' && $request->boolean('upg_structured')) {
            $data['content'] = \App\Modules\Content\Services\UpgDataService::encode((array) $request->input('upg', []));
        }
        if ($page->slug === 'rujukan-gawat-darurat' && $request->boolean('emergency_referral_structured')) {
            \App\Modules\Content\Services\EmergencyReferralDataService::save((array) $request->input('emergency', []));
        }
        if ($page->slug === 'indikator-mutu' && $request->boolean('quality_indicators_structured')) {
            \App\Modules\Content\Services\QualityIndicatorDataService::save((array) $request->input('quality', []), $request);
        }
        if ($page->slug === 'faq' && $request->boolean('faq_structured')) {
            \App\Modules\Content\Services\FaqDataService::save((array) $request->input('faq', []));
        }
        if ($page->slug === 'alur-pendaftaran' && $request->boolean('registration_flow_structured')) {
            $rfInput = (array) $request->input('rf', []);
            $rfInput['header_title'] = $data['title'] ?? ($rfInput['header_title'] ?? null);
            $rfInput['header_desc'] = $data['description'] ?? ($rfInput['header_desc'] ?? null);
            \App\Modules\Content\Services\RegistrationFlowDataService::save($rfInput);
        }
        if ($page->slug === 'alur-pendaftaran' && $request->boolean('registration_flow_structured')) {
            \App\Modules\Content\Services\RegistrationFlowDataService::save((array) $request->input('rf', []));
        }

        $this->pageService->updatePage($page, $data);

        $redirectParams = ['page' => $page];
        if ($request->input('from') === 'sections') {
            $redirectParams['from'] = 'sections';
            if ($request->filled('ppid_tab')) {
                $redirectParams['ppid_tab'] = $request->input('ppid_tab');
            }
        }

        return redirect()
            ->route('admin.pages.edit', $redirectParams)
            ->with('success', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page)
    {
        $this->pageService->deletePage($page);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Halaman berhasil dihapus.');
    }

    //AKREDITASI
    
   
    public function storeAccreditationCertificate(Request $request, Page $page)
    {
        abort_unless($page->slug === 'akreditasi', 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'source_type' => ['required', 'in:upload,link'],
            'file' => [
                'required_if:source_type,upload',
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf,doc,docx',
                'max:10240',
            ],
            'external_url' => [
                'required_if:source_type,link',
                'nullable',
                'url',
                'max:2048',
            ],
            'certificate_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $path = null;
        $externalUrl = null;

        if ($validated['source_type'] === 'upload') {
            $path = $request->file('file')
                ->store('accreditation-certificates', 'public');
        } else {
            $externalUrl = $validated['external_url'];
        }

        AccreditationCertificate::create([
            'page_id' => $page->id,
            'title' => $validated['title'],
            'file_path' => $path,
            'external_url' => $externalUrl,
            'certificate_date' => $validated['certificate_date'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Sertifikat akreditasi berhasil disimpan.');
    }

    public function updateAccreditationCertificate(
        Request $request,
        Page $page,
        AccreditationCertificate $certificate
    ) {
        abort_unless($page->slug === 'akreditasi', 404);
        abort_unless($certificate->page_id === $page->id, 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'source_type' => ['required', 'in:upload,link'],
            'file' => [
                $certificate->file_path ? 'nullable' : 'required_if:source_type,upload',
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,pdf,doc,docx',
                'max:10240',
            ],
            'external_url' => [
                'required_if:source_type,link',
                'nullable',
                'url',
                'max:2048',
            ],
            'certificate_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $path = $certificate->file_path;
        $externalUrl = $certificate->external_url;

        if ($validated['source_type'] === 'upload') {
            if ($request->hasFile('file')) {
                if ($certificate->file_path) {
                    Storage::disk('public')->delete($certificate->file_path);
                }

                $path = $request->file('file')
                    ->store('accreditation-certificates', 'public');
            }

            $externalUrl = null;
        } else {
            if ($certificate->file_path) {
                Storage::disk('public')->delete($certificate->file_path);
            }

            $path = null;
            $externalUrl = $validated['external_url'];
        }

        $certificate->update([
            'title' => $validated['title'],
            'file_path' => $path,
            'external_url' => $externalUrl,
            'certificate_date' => $validated['certificate_date'] ?? $certificate->certificate_date,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Sertifikat akreditasi berhasil diperbarui.');
    }

    public function destroyAccreditationCertificate(
        Page $page,
        AccreditationCertificate $certificate
    ) {
        abort_unless($page->slug === 'akreditasi', 404);
        abort_unless($certificate->page_id === $page->id, 404);

        if ($certificate->file_path) {
            Storage::disk('public')->delete($certificate->file_path);
        }
        $certificate->delete();

        return redirect()
            ->route('admin.pages.edit', $page)
            ->with('success', 'Sertifikat berhasil dihapus.');
    }

    public function storeDiklatGuideline(Request $request, Page $page)
    {
        abort_unless($page->slug === 'pendidikan-pelatihan', 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'source_type' => ['required', 'in:upload,link'],
            'file' => [
                'required_if:source_type,upload',
                'nullable',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar',
                'max:10240',
            ],
            'external_url' => ['required_if:source_type,link', 'nullable', 'string', 'max:1000'],
            'file_type' => ['nullable', 'string', 'max:20'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $path = null;
        $externalUrl = null;
        $fileType = strtolower($request->input('file_type') ?: 'pdf');

        if ($request->input('source_type') === 'upload' && $request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('diklat-guidelines', 'public');
            $fileType = strtolower($file->getClientOriginalExtension() ?: 'pdf');
        } else {
            $externalUrl = $validated['external_url'] ?? null;
            if ($externalUrl && !preg_match('#^https?://#i', $externalUrl) && $externalUrl !== '#') {
                $externalUrl = 'https://' . $externalUrl;
            }
        }

        $page->diklatGuidelines()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'external_url' => $externalUrl,
            'file_type' => $fileType,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.pages.edit', ['page' => $page, 'tab' => 'guidelines'])
            ->with('success', 'Berkas & pedoman berhasil ditambahkan.');
    }

    public function updateDiklatGuideline(Request $request, Page $page, DiklatGuideline $guideline)
    {
        abort_unless($page->slug === 'pendidikan-pelatihan', 404);
        abort_unless($guideline->page_id === $page->id, 404);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'source_type' => ['required', 'in:upload,link'],
            'file' => [
                $guideline->file_path ? 'nullable' : 'required_if:source_type,upload',
                'nullable',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar',
                'max:10240',
            ],
            'external_url' => ['required_if:source_type,link', 'nullable', 'string', 'max:1000'],
            'file_type' => ['nullable', 'string', 'max:20'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $path = $guideline->file_path;
        $externalUrl = $guideline->external_url;
        $fileType = $guideline->file_type;

        if ($request->input('source_type') === 'upload') {
            if ($request->hasFile('file')) {
                if ($guideline->file_path) {
                    Storage::disk('public')->delete($guideline->file_path);
                }
                $file = $request->file('file');
                $path = $file->store('diklat-guidelines', 'public');
                $fileType = strtolower($file->getClientOriginalExtension() ?: 'pdf');
            }
            $externalUrl = null;
        } else {
            if ($guideline->file_path) {
                Storage::disk('public')->delete($guideline->file_path);
            }
            $path = null;
            $externalUrl = $validated['external_url'] ?? null;
            if ($externalUrl && !preg_match('#^https?://#i', $externalUrl) && $externalUrl !== '#') {
                $externalUrl = 'https://' . $externalUrl;
            }
            if ($request->filled('file_type')) {
                $fileType = strtolower($request->input('file_type'));
            }
        }

        $guideline->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'external_url' => $externalUrl,
            'file_type' => $fileType ?: 'pdf',
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.pages.edit', ['page' => $page, 'tab' => 'guidelines'])
            ->with('success', 'Berkas & pedoman berhasil diperbarui.');
    }

    public function destroyDiklatGuideline(Page $page, DiklatGuideline $guideline)
    {
        abort_unless($page->slug === 'pendidikan-pelatihan', 404);
        abort_unless($guideline->page_id === $page->id, 404);

        if ($guideline->file_path) {
            Storage::disk('public')->delete($guideline->file_path);
        }
        $guideline->delete();

        return redirect()
            ->route('admin.pages.edit', ['page' => $page, 'tab' => 'guidelines'])
            ->with('success', 'Berkas & pedoman berhasil dihapus.');
    }

    public function storeUpgDocument(Request $request, Page $page)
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

        \App\Models\UpgDocument::create([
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

    public function updateUpgDocument(Request $request, Page $page, \App\Models\UpgDocument $document)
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

    public function destroyUpgDocument(Page $page, \App\Models\UpgDocument $document)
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
