<?php

namespace App\Modules\Patient\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GratificationReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminGratificationReportController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $query = GratificationReport::query();

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($q) use ($like) {
                $q->where('ticket_number', 'like', $like)
                    ->orWhere('recipient_name', 'like', $like)
                    ->orWhere('recipient_nik_nip', 'like', $like)
                    ->orWhere('giver_name', 'like', $like)
                    ->orWhere('gratification_type', 'like', $like);
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $reports = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => GratificationReport::count(),
            'baru' => GratificationReport::where('status', 'baru')->count(),
            'proses' => GratificationReport::whereIn('status', ['verifikasi', 'ditindaklanjuti'])->count(),
            'selesai' => GratificationReport::where('status', 'selesai')->count(),
        ];

        return view('admin.patient.gratification-reports.index', compact('reports', 'stats', 'search', 'status'));
    }

    public function show(GratificationReport $gratificationReport)
    {
        return view('admin.patient.gratification-reports.show', [
            'report' => $gratificationReport,
        ]);
    }

    public function update(Request $request, GratificationReport $gratificationReport)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,verifikasi,ditindaklanjuti,selesai,ditolak'],
            'admin_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $gratificationReport->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? null,
            'handled_at' => $validated['status'] !== 'baru' ? now() : $gratificationReport->handled_at,
        ]);

        return redirect()
            ->route('admin.gratification-reports.show', $gratificationReport)
            ->with('success', 'Status laporan gratifikasi berhasil diperbarui.');
    }

    public function destroy(GratificationReport $gratificationReport)
    {
        if ($gratificationReport->attachment_path) {
            Storage::disk('local')->delete($gratificationReport->attachment_path);
            Storage::disk('public')->delete($gratificationReport->attachment_path);
        }

        $gratificationReport->delete();

        return redirect()
            ->route('admin.gratification-reports.index')
            ->with('success', 'Laporan gratifikasi berhasil dihapus.');
    }

    public function previewAttachment(GratificationReport $gratificationReport)
    {
        $path = $gratificationReport->attachment_path;
        $disk = $this->resolveAttachmentDisk($path);
        abort_if($disk === null, 404);

        $fullPath = Storage::disk($disk)->path($path);

        return response()->file($fullPath, [
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function downloadAttachment(GratificationReport $gratificationReport)
    {
        $path = $gratificationReport->attachment_path;
        $disk = $this->resolveAttachmentDisk($path);
        abort_if($disk === null, 404);

        return Storage::disk($disk)->download($path);
    }

    private function resolveAttachmentDisk(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Storage::disk('local')->exists($path)) {
            return 'local';
        }

        if (Storage::disk('public')->exists($path)) {
            return 'public';
        }

        return null;
    }
}
