<?php

namespace App\Modules\Patient\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AdminInquiry;
use App\Modules\Identity\Services\CaptchaService;
use App\Modules\Medical\Services\DoctorService;
use App\Modules\Navigation\Services\SettingService;
use App\Modules\Patient\Requests\StorePublicComplaintRequest;
use App\Modules\Patient\Requests\StorePublicRegistrationRequest;
use App\Modules\Patient\Services\ComplaintService;
use App\Modules\Patient\Services\RegistrationService;
use Illuminate\Http\Request;

class PublicPatientController extends Controller
{
    public function __construct(
        protected RegistrationService $registrationService,
        protected DoctorService $doctorService,
        protected ComplaintService $complaintService,
        protected SettingService $settingService
    ) {}

    /**
     * Form Pendaftaran Pasien Online (dialihkan langsung ke Portal Pasien SAPA RSTN)
     */
    public function registration()
    {
        return redirect()->away('https://sapa.rstjokronegoro.id/jadwal-dokter');
    }

    /**
     * Proses Simpan Pendaftaran Online Pasien
     */
    public function storeRegistration(StorePublicRegistrationRequest $request)
    {
        $reg = $this->registrationService->registerPatient($request->validated());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $reg,
            ]);
        }

        return redirect()->route('registration')->with('registration_success', $reg);
    }

    /**
     * Halaman Kontak & Tanya Admin (Hubungi Kami)
     */
    public function contact()
    {
        $settings = $this->settingService->getAllSettings();

        return view('public.patient.contact.index', compact('settings'));
    }

    /**
     * Generate Gambar Kode Keamanan (PNG) untuk Form Tanya Admin melalui CaptchaService terpadu (L3).
     */
    public function captchaImage(CaptchaService $captchaService)
    {
        $png = $captchaService->generatePngBinary('tanya_admin_captcha');

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Proses Simpan Pesan Tanya Admin (Hubungi Kami)
     */
    public function storeInquiry(Request $request, CaptchaService $captchaService)
    {
        $validated = $request->validate([
            'nickname' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'message' => ['required', 'string', 'min:5', 'max:5000'],
            'captcha' => ['required', 'string'],
        ], [
            'nickname.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min' => 'Pesan minimal 5 karakter.',
            'captcha.required' => 'Kode keamanan wajib diisi.',
        ]);

        if (! $captchaService->validate($validated['captcha'], 'tanya_admin_captcha', false)) {
            return back()
                ->withErrors(['captcha' => 'Kode keamanan tidak sesuai. Silakan masukkan kode baru yang tampil.'])
                ->withInput($request->except('captcha'));
        }

        AdminInquiry::create([
            'nickname' => trim($validated['nickname']),
            'email' => trim($validated['email']),
            'message' => trim($validated['message']),
            'status' => 'baru',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('inquiry_success', 'Terima kasih! Pesan Anda telah berhasil dikirim. Tim Admin RSUD R.A.A. Tjokronegoro akan segera merespons melalui email Anda.');
    }

    /**
     * Proses Simpan Aduan / Saran Masyarakat
     */
    public function storeComplaint(StorePublicComplaintRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('complaint-attachments', 'local');
        }
        unset($data['attachment']);

        $complaint = $this->complaintService->createComplaint($data);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengaduan berhasil dikirim.',
                'ticket_number' => $complaint->ticket_number,
            ]);
        }

        return back()
            ->with('complaint_success', true)
            ->with('ticket_number', $complaint->ticket_number);
    }
}
