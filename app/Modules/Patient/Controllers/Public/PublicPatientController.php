<?php

namespace App\Modules\Patient\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AdminInquiry;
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
     * Generate Gambar Kode Keamanan (SVG) untuk Form Tanya Admin
     */
    public function captchaImage()
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 5; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }

        session(['tanya_admin_captcha' => $code]);

        $width = 160;
        $height = 48;
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $width . '" height="' . $height . '" viewBox="0 0 ' . $width . ' ' . $height . '">';
        $svg .= '<rect width="100%" height="100%" rx="10" fill="#f1f5f9"/>';

        // Garis pengacak halus
        $lineColors = ['#94a3b8', '#0d9488', '#64748b', '#cbd5e1'];
        for ($i = 0; $i < 5; $i++) {
            $x1 = random_int(0, $width);
            $y1 = random_int(0, $height);
            $x2 = random_int(0, $width);
            $y2 = random_int(0, $height);
            $color = $lineColors[array_rand($lineColors)];
            $svg .= '<line x1="' . $x1 . '" y1="' . $y1 . '" x2="' . $x2 . '" y2="' . $y2 . '" stroke="' . $color . '" stroke-width="1.2" opacity="0.45"/>';
        }

        // Titik pengacak halus
        for ($i = 0; $i < 18; $i++) {
            $cx = random_int(5, $width - 5);
            $cy = random_int(5, $height - 5);
            $svg .= '<circle cx="' . $cx . '" cy="' . $cy . '" r="1.2" fill="#007b83" opacity="0.25"/>';
        }

        // Karakter kode dengan sedikit rotasi acak
        $textColors = ['#0f172a', '#005b64', '#007b83', '#1e293b'];
        for ($i = 0; $i < strlen($code); $i++) {
            $x = 20 + ($i * 27) + random_int(-2, 2);
            $y = 33 + random_int(-3, 3);
            $rot = random_int(-14, 14);
            $color = $textColors[array_rand($textColors)];
            $svg .= '<text x="' . $x . '" y="' . $y . '" font-family="monospace, sans-serif" font-size="24" font-weight="800" fill="' . $color . '" transform="rotate(' . $rot . ' ' . $x . ' ' . $y . ')">' . $code[$i] . '</text>';
        }

        $svg .= '</svg>';

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }

    /**
     * Proses Simpan Pesan Tanya Admin (Hubungi Kami)
     */
    public function storeInquiry(Request $request)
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

        $expected = strtoupper((string) session('tanya_admin_captcha', ''));
        $provided = strtoupper(trim($validated['captcha']));

        if ($expected === '' || !hash_equals($expected, $provided)) {
            session()->forget('tanya_admin_captcha');

            return back()
                ->withErrors(['captcha' => 'Kode keamanan tidak sesuai. Silakan masukkan kode baru yang tampil.'])
                ->withInput($request->except('captcha'));
        }

        session()->forget('tanya_admin_captcha');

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
