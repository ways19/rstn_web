<?php

namespace App\Modules\Patient\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\AdminInquiryReplyMail;
use App\Models\AdminInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdminInquiryController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $normalizedStatus = in_array($status, ['baru', 'dibaca', 'dibalas'], true) ? $status : null;
        $search = trim((string) $request->query('q', ''));

        $query = AdminInquiry::with('replier')->latest();

        if ($normalizedStatus) {
            $query->where('status', $normalizedStatus);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nickname', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $inquiries = $query->paginate(100)->withQueryString();

        $counts = [
            'total' => AdminInquiry::count(),
            'baru' => AdminInquiry::where('status', 'baru')->count(),
            'dibaca' => AdminInquiry::where('status', 'dibaca')->count(),
            'dibalas' => AdminInquiry::where('status', 'dibalas')->count(),
        ];

        return view('admin.patient.inquiries.index', compact('inquiries', 'counts', 'normalizedStatus', 'search'));
    }

    public function show(AdminInquiry $inquiry)
    {
        // Tandai otomatis sebagai "dibaca" ketika pertama kali dibuka oleh admin
        if ($inquiry->status === 'baru') {
            $inquiry->update(['status' => 'dibaca']);
        }

        $inquiry->load('replier');

        return view('admin.patient.inquiries.show', compact('inquiry'));
    }

    public function update(Request $request, AdminInquiry $inquiry)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:baru,dibaca,dibalas'],
            'admin_reply' => ['nullable', 'string', 'max:5000'],
        ]);

        $reply = isset($validated['admin_reply']) ? trim($validated['admin_reply']) : null;
        $status = $validated['status'];
        $sendEmail = $request->boolean('send_email');

        // Jika admin menuliskan balasan dan status belum "dibalas", otomatis ubah ke "dibalas"
        if (!empty($reply) && ($status === 'baru' || $sendEmail)) {
            $status = 'dibalas';
        }

        $inquiry->update([
            'status' => $status,
            'admin_reply' => $reply ?: null,
            'replied_by' => !empty($reply) ? auth()->id() : $inquiry->replied_by,
            'replied_at' => !empty($reply) ? now() : $inquiry->replied_at,
        ]);

        if ($sendEmail && !empty($reply) && !empty($inquiry->email)) {
            try {
                Mail::to($inquiry->email)->send(new AdminInquiryReplyMail($inquiry));

                if (config('mail.default') === 'log') {
                    return back()->with('success', 'Balasan disimpan. Catatan: MAIL_MAILER di .env masih "log", atur SMTP di .env agar email masuk ke inbox ' . $inquiry->email . '.');
                }

                return back()->with('success', 'Balasan berhasil disimpan dan dikirim ke email ' . $inquiry->email . '.');
            } catch (\Throwable $e) {
                Log::error('Gagal mengirim email balasan Hubungi Kami: ' . $e->getMessage());

                return back()->with('error', 'Balasan tersimpan di CMS, tetapi gagal dikirim ke email (' . $e->getMessage() . '). Periksa pengaturan SMTP di .env.');
            }
        }

        return back()->with('success', 'Status dan catatan balasan Hubungi Kami berhasil diperbarui.');
    }

    public function destroy(AdminInquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')->with('success', 'Pesan Hubungi Kami berhasil dihapus.');
    }
}
