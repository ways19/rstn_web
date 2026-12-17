<?php

namespace App\Modules\Ppid\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PpidObjection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPpidObjectionController extends Controller
{
    public function index()
    {
        $objections = PpidObjection::latest()->get();

        return view(
            'admin.ppid.objections.index',
            compact('objections')
        );
    }

    public function show(PpidObjection $ppidObjection)
    {
        return view(
            'admin.ppid.objections.show',
            [
                'objection' => $ppidObjection,
            ]
        );
    }

    public function voiceRecording(PpidObjection $ppidObjection)
    {
        $path = $ppidObjection->voice_recording;
        $disk = Storage::disk('local');

        abort_if(!$path || !$disk->exists($path), 404, 'Rekaman suara tidak ditemukan.');

        $mimeType = $disk->mimeType($path);
        abort_unless(
            in_array($mimeType, [
                'audio/mpeg',
                'audio/wav',
                'audio/x-wav',
                'audio/mp4',
                'audio/ogg',
                'audio/webm',
            ], true),
            415,
            'Format rekaman suara tidak didukung.'
        );

        return response()->file($disk->path($path), [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="rekaman-keberatan"',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function update(
        Request $request,
        PpidObjection $ppidObjection
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:diajukan,diverifikasi,diproses,selesai,ditolak',
            ],
            'admin_note' => [
                'nullable',
                'string',
            ],
        ]);

        $ppidObjection->update([
            'status' => $validated['status'],
            'admin_note' => $validated['admin_note'] ?? null,
        ]);

        return redirect()
            ->route(
                'admin.ppid.objections.show',
                $ppidObjection
            )
            ->with(
                'success',
                'Status pengajuan keberatan berhasil diperbarui.'
            );
    }

    /**
     * Putar rekaman suara keberatan dari disk privat (mitigasi H2).
     */
    public function streamVoiceRecording(PpidObjection $ppidObjection)
    {
        $path = $ppidObjection->voice_recording;
        $disk = null;

        if ($path && Storage::disk('local')->exists($path)) {
            $disk = 'local';
        } elseif ($path && Storage::disk('public')->exists($path)) {
            $disk = 'public';
        }

        abort_if($disk === null, 404, 'Rekaman suara tidak ditemukan.');

        return response()->file(Storage::disk($disk)->path($path), [
            'Content-Type' => Storage::disk($disk)->mimeType($path) ?: 'audio/webm',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
