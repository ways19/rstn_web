<?php

namespace App\Modules\Patient\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ConflictOfInterest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminConflictReportController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $validStatuses = ['baru', 'verifikasi', 'ditindaklanjuti', 'selesai', 'ditolak'];
        if ($status === 'all' || !in_array($status, $validStatuses)) {
            $status = null;
        }

        $type = $request->query('type');
        if (!in_array($type, ['deklarasi', 'laporan'])) {
            $type = null;
        }

        $search = $request->query('q');

        $query = ConflictOfInterest::latest();

        if ($status) {
            $query->where('status', $status);
        }

        if ($type) {
            $query->where('report_type', $type);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('reporter_name', 'like', "%{$search}%")
                    ->orWhere('reporter_phone', 'like', "%{$search}%")
                    ->orWhere('reporter_email', 'like', "%{$search}%")
                    ->orWhere('reported_party_name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('chronology', 'like', "%{$search}%");
            });
        }

        $reports = $query->paginate(100)->withQueryString();

        $counts = [
            'total' => ConflictOfInterest::count(),
            'baru' => ConflictOfInterest::where('status', 'baru')->count(),
            'proses' => ConflictOfInterest::whereIn('status', ['verifikasi', 'ditindaklanjuti'])->count(),
            'selesai' => ConflictOfInterest::where('status', 'selesai')->count(),
            'ditolak' => ConflictOfInterest::where('status', 'ditolak')->count(),
            'deklarasi' => ConflictOfInterest::where('report_type', 'deklarasi')->count(),
            'laporan' => ConflictOfInterest::where('report_type', 'laporan')->count(),
        ];

        return view('admin.patient.conflict-reports.index', compact('reports', 'counts', 'status', 'type', 'search'));
    }

    public function show(ConflictOfInterest $conflictReport)
    {
        return view('admin.patient.conflict-reports.show', compact('conflictReport'));
    }

    public function update(Request $request, ConflictOfInterest $conflictReport)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,verifikasi,ditindaklanjuti,selesai,ditolak'],
            'spi_notes' => ['nullable', 'string'],
            'handled_by' => ['nullable', 'string', 'max:255'],
        ], [
            'status.required' => 'Status penanganan wajib dipilih.',
            'status.in' => 'Status penanganan tidak valid.',
        ]);

        if ($validated['status'] !== 'baru' && !$conflictReport->handled_at) {
            $validated['handled_at'] = now();
        }

        if (!empty($validated['handled_by'])) {
            $validated['handled_by'] = $validated['handled_by'];
        } elseif (auth()->check()) {
            $validated['handled_by'] = auth()->user()->name;
        }

        $conflictReport->update($validated);

        return back()->with('success', 'Status dan tindak lanjut penanganan benturan kepentingan berhasil diperbarui.');
    }

    public function destroy(ConflictOfInterest $conflictReport)
    {
        if ($conflictReport->attachment_path) {
            foreach (['local', 'public'] as $disk) {
                if (Storage::disk($disk)->exists($conflictReport->attachment_path)) {
                    Storage::disk($disk)->delete($conflictReport->attachment_path);
                }
            }
        }

        $conflictReport->delete();

        return redirect()
            ->route('admin.conflict-reports.index')
            ->with('success', 'Laporan benturan kepentingan berhasil dihapus dari sistem.');
    }

    public function downloadAttachment(ConflictOfInterest $conflictReport)
    {
        $disk = $this->resolveAttachmentDisk($conflictReport->attachment_path);
        if (!$disk) {
            abort(404, 'File lampiran tidak ditemukan.');
        }

        return Storage::disk($disk)->download($conflictReport->attachment_path);
    }

    private function resolveAttachmentDisk(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return $disk;
            }
        }

        return null;
    }
}
