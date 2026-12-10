<?php

namespace App\Modules\Patient\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Modules\Patient\Requests\ReplyComplaintRequest;
use App\Modules\Patient\Services\ComplaintService;
use Illuminate\Http\Request;

class AdminComplaintController extends Controller
{
    public function __construct(
        protected ComplaintService $complaintService
    ) {}

    public function index(Request $request)
    {
        $status = $request->query('status');
        // Normalisasi alias status bahasa Inggris dari link sidebar ke status database
        $statusMap = [
            'new' => 'baru',
            'in_progress' => 'diproses',
            'resolved' => 'selesai',
        ];
        $normalizedStatus = $statusMap[$status] ?? $status;
        if ($normalizedStatus === 'all' || !in_array($normalizedStatus, ['baru', 'diproses', 'selesai'])) {
            $normalizedStatus = null;
        }

        $search = $request->query('q');

        $complaints = $this->complaintService->getPaginatedComplaints(100, $normalizedStatus, $search);

        $counts = [
            'total' => Complaint::count(),
            'baru' => Complaint::where('status', 'baru')->count(),
            'diproses' => Complaint::where('status', 'diproses')->count(),
            'selesai' => Complaint::where('status', 'selesai')->count(),
        ];

        return view('admin.patient.complaints.index', compact('complaints', 'counts', 'normalizedStatus', 'search'));
    }

    public function show(Complaint $complaint)
    {
        return view('admin.patient.complaints.show', compact('complaint'));
    }

    public function reply(ReplyComplaintRequest $request, Complaint $complaint)
    {
        $this->complaintService->replyComplaint($complaint, $request->validated());

        return back()->with('success', 'Tanggapan dan status penanganan pengaduan berhasil diperbarui.');
    }

    public function destroy(Complaint $complaint)
    {
        if ($complaint->attachment_path) {
            foreach (['local', 'public'] as $disk) {
                if (\Illuminate\Support\Facades\Storage::disk($disk)->exists($complaint->attachment_path)) {
                    \Illuminate\Support\Facades\Storage::disk($disk)->delete($complaint->attachment_path);
                }
            }
        }

        $complaint->delete();

        return redirect()->route('admin.complaints.index')->with('success', 'Laporan pengaduan berhasil dihapus.');
    }

    public function previewAttachment(Complaint $complaint)
    {
        $disk = $this->resolveAttachmentDisk($complaint->attachment_path);
        if (!$disk) {
            abort(404, 'Berkas lampiran pengaduan tidak ditemukan.');
        }

        return \Illuminate\Support\Facades\Storage::disk($disk)->response($complaint->attachment_path);
    }

    public function downloadAttachment(Complaint $complaint)
    {
        $disk = $this->resolveAttachmentDisk($complaint->attachment_path);
        if (!$disk) {
            abort(404, 'Berkas lampiran pengaduan tidak ditemukan.');
        }

        return \Illuminate\Support\Facades\Storage::disk($disk)->download($complaint->attachment_path);
    }

    private function resolveAttachmentDisk(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        foreach (['local', 'public'] as $disk) {
            if (\Illuminate\Support\Facades\Storage::disk($disk)->exists($path)) {
                return $disk;
            }
        }

        return null;
    }
}
