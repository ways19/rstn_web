<?php

namespace App\Modules\Dashboard\Services;

use App\Models\AdminInquiry;
use App\Models\ConflictOfInterest;
use App\Models\DiklatRegistration;
use App\Models\PpidInformationRequest;
use App\Models\SiPutriArchive;
use App\Models\SiPutriSurvey;
use App\Models\WhistleblowingReport;
use App\Modules\Content\Contracts\PostRepositoryInterface;
use App\Modules\Medical\Contracts\BedRepositoryInterface;
use App\Modules\Medical\Contracts\DoctorRepositoryInterface;
use App\Modules\Medical\Contracts\ServiceRepositoryInterface;
use App\Modules\Patient\Contracts\ComplaintRepositoryInterface;
use Illuminate\Support\Facades\Schema;

class DashboardService
{
    public function __construct(
        protected ComplaintRepositoryInterface $complaintRepository,
        protected ServiceRepositoryInterface $serviceRepository,
        protected DoctorRepositoryInterface $doctorRepository,
        protected PostRepositoryInterface $postRepository,
        protected BedRepositoryInterface $bedRepository
    ) {}

    public function getDashboardData(): array
    {
        $availableBeds = $this->bedRepository->getAvailableBedsCount();
        $totalBeds = $this->bedRepository->getTotalBedsCount();
        $occupiedBeds = max(0, $totalBeds - $availableBeds);
        $bedOccupancyPct = $totalBeds > 0 ? (int) round(($occupiedBeds / $totalBeds) * 100) : 0;

        $newComplaints = $this->complaintRepository->countNew();

        $newInquiries = Schema::hasTable('admin_inquiries')
            ? AdminInquiry::where('status', 'baru')->count()
            : 0;

        $newCoi = Schema::hasTable('conflict_of_interests')
            ? ConflictOfInterest::where('status', 'baru')->count()
            : 0;

        $newWbs = Schema::hasTable('whistleblowing_reports')
            ? WhistleblowingReport::where('status', 'baru')->count()
            : 0;

        $newPpid = Schema::hasTable('ppid_information_requests')
            ? PpidInformationRequest::whereIn('status', ['pending', 'baru', 'diajukan', 'menunggu'])->count()
            : 0;

        $newDiklat = Schema::hasTable('diklat_registrations')
            ? DiklatRegistration::whereIn('status', ['diajukan', 'baru', 'pending'])->count()
            : 0;

        $totalArchives = Schema::hasTable('si_putri_archives')
            ? SiPutriArchive::where('is_active', true)->count()
            : 0;

        $totalSurveys = Schema::hasTable('si_putri_surveys')
            ? SiPutriSurvey::count()
            : 0;

        $avgSurveyRating = ($totalSurveys > 0 && Schema::hasTable('si_putri_surveys'))
            ? round((float) SiPutriSurvey::avg('rating'), 1)
            : 0.0;

        $stats = [
            'total_complaints' => $this->complaintRepository->countTotal(),
            'new_complaints' => $newComplaints,
            'new_inquiries' => $newInquiries,
            'new_coi' => $newCoi,
            'new_wbs' => $newWbs,
            'new_integrity' => $newCoi + $newWbs,
            'new_ppid' => $newPpid,
            'new_diklat' => $newDiklat,
            'total_pending_inbox' => $newComplaints + $newInquiries + $newCoi + $newWbs + $newPpid + $newDiklat,
            'total_doctors' => $this->doctorRepository->countActive(),
            'total_services' => $this->serviceRepository->all()->count(),
            'total_posts' => $this->postRepository->all()->count(),
            'available_beds' => $availableBeds,
            'total_beds' => $totalBeds,
            'occupied_beds' => $occupiedBeds,
            'bed_occupancy_pct' => $bedOccupancyPct,
            'total_archives' => $totalArchives,
            'total_surveys' => $totalSurveys,
            'avg_survey_rating' => $avgSurveyRating,
        ];

        $latestComplaints = $this->complaintRepository->getLatest(5);

        $latestInquiries = Schema::hasTable('admin_inquiries')
            ? AdminInquiry::latest()->take(5)->get()
            : collect();

        $latestPpidRequests = Schema::hasTable('ppid_information_requests')
            ? PpidInformationRequest::latest()->take(5)->get()
            : collect();

        $latestDiklatRegistrations = Schema::hasTable('diklat_registrations')
            ? DiklatRegistration::with('program')->latest()->take(5)->get()
            : collect();

        $latestSiputriSurveys = Schema::hasTable('si_putri_surveys')
            ? SiPutriSurvey::latest()->take(5)->get()
            : collect();

        $coiItems = Schema::hasTable('conflict_of_interests')
            ? ConflictOfInterest::latest()->take(5)->get()->map(fn ($item) => [
                'type' => 'Benturan Kepentingan',
                'name' => $item->reporter_name ?: 'Pelapor',
                'summary' => $item->subject ?: ($item->description ?: '-'),
                'status' => $item->status ?: 'baru',
                'created_at' => $item->created_at,
                'url' => route('admin.conflict-reports.show', $item),
            ])
            : collect();

        $wbsItems = Schema::hasTable('whistleblowing_reports')
            ? WhistleblowingReport::latest()->take(5)->get()->map(fn ($item) => [
                'type' => 'WBS',
                'name' => $item->reporter_name ?: 'Anonim (WBS)',
                'summary' => $item->violation_type ?: ($item->chronology ?: '-'),
                'status' => $item->status ?: 'baru',
                'created_at' => $item->created_at,
                'url' => route('admin.wbs-reports.show', $item),
            ])
            : collect();

        $latestIntegrityReports = $coiItems
            ->concat($wbsItems)
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        return compact(
            'stats',
            'latestComplaints',
            'latestInquiries',
            'latestIntegrityReports',
            'latestPpidRequests',
            'latestDiklatRegistrations',
            'latestSiputriSurveys'
        );
    }
}
