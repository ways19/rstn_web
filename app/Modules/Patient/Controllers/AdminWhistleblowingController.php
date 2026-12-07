<?php

namespace App\Modules\Patient\Controllers;

use App\Http\Controllers\Controller;
use App\Models\WhistleblowingReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminWhistleblowingController extends Controller
{
    /**
     * Tampilkan daftar laporan WBS di CMS
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $validStatuses = ['baru', 'verifikasi', 'ditindaklanjuti', 'selesai', 'ditolak'];
        if ($status === 'all' || !in_array($status, $validStatuses)) {
            $status = null;
        }

        $category = $request->query('category');
        $search = $request->query('q');

        $query = WhistleblowingReport::latest();

        if ($status) {
            $query->where('status', $status);
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('reporter_name', 'like', "%{$search}%")
                    ->orWhere('reporter_contact', 'like', "%{$search}%")
                    ->orWhere('reported_party', 'like', "%{$search}%")
                    ->orWhere('incident_location', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('chronology', 'like', "%{$search}%");
            });
        }

        $reports = $query->paginate(100)->withQueryString();

        $counts = [
            'total' => WhistleblowingReport::count(),
            'baru' => WhistleblowingReport::where('status', 'baru')->count(),
            'verifikasi' => WhistleblowingReport::where('status', 'verifikasi')->count(),
            'ditindaklanjuti' => WhistleblowingReport::where('status', 'ditindaklanjuti')->count(),
            'selesai' => WhistleblowingReport::where('status', 'selesai')->count(),
            'ditolak' => WhistleblowingReport::where('status', 'ditolak')->count(),
        ];

        return view('admin.patient.wbs-reports.index', compact('reports', 'counts', 'status', 'category', 'search'));
    }

    /**
     * Tampilkan detail laporan WBS
     */
    public function show(WhistleblowingReport $wbsReport)
    {
        return view('admin.patient.wbs-reports.show', compact('wbsReport'));
    }

    /**
     * Perbarui status & catatan telaah SPI
     */
    public function update(Request $request, WhistleblowingReport $wbsReport)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,verifikasi,ditindaklanjuti,selesai,ditolak'],
            'spi_notes' => ['nullable', 'string'],
            'handled_by' => ['nullable', 'string', 'max:255'],
        ], [
            'status.required' => 'Status penanganan wajib dipilih.',
            'status.in' => 'Status penanganan tidak valid.',
        ]);

        if ($validated['status'] !== 'baru' && !$wbsReport->handled_at) {
            $validated['handled_at'] = now();
        }

        if (!empty($validated['handled_by'])) {
            $validated['handled_by'] = $validated['handled_by'];
        } elseif (auth()->check()) {
            $validated['handled_by'] = auth()->user()->name;
        }

        $wbsReport->update($validated);

        return back()->with('success', 'Status dan catatan investigasi SPI untuk laporan WBS berhasil diperbarui.');
    }

    /**
     * Hapus laporan WBS
     */
    public function destroy(WhistleblowingReport $wbsReport)
    {
        if ($wbsReport->attachment_path) {
            foreach (['local', 'public'] as $disk) {
                if (Storage::disk($disk)->exists($wbsReport->attachment_path)) {
                    Storage::disk($disk)->delete($wbsReport->attachment_path);
                }
            }
        }

        $wbsReport->delete();

        return redirect()->route('admin.wbs-reports.index')
            ->with('success', 'Laporan WBS berhasil dihapus dari sistem.');
    }

    /**
     * Download lampiran berkas bukti
     */
    public function downloadAttachment(WhistleblowingReport $wbsReport)
    {
        $disk = $this->resolveAttachmentDisk($wbsReport->attachment_path);
        if (!$disk) {
            return back()->with('error', 'Berkas bukti pendukung tidak ditemukan di server.');
        }

        return Storage::disk($disk)->download($wbsReport->attachment_path);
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
