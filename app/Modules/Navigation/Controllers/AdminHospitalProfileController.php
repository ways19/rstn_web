<?php

namespace App\Modules\Navigation\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminHospitalProfileController extends Controller
{
    /**
     * Tampilkan formulir CMS Profil & Tentang Rumah Sakit
     */
    public function index()
    {
        // 1. Identitas & Hero Quick Facts
        $profile = [
            'page_title' => Setting::get('about_page_title', 'Tentang RSUD R.A.A. Tjokronegoro'),
            'hero_badge' => Setting::get('about_hero_badge', 'Akreditasi Paripurna (KARS) • RSUD Kelas C Purworejo'),
            'hero_title' => Setting::get('about_hero_title', 'Handal, Modern, dan Berbudaya dalam Setiap Pelayanan'),
            'hero_description' => Setting::get('about_hero_description', 'RSUD R.A.A. Tjokronegoro merupakan fasilitas pelayanan kesehatan milik Pemerintah Kabupaten Purworejo kelas C yang menyelenggarakan pelayanan kesehatan perorangan secara paripurna (rawat jalan, rawat inap, gawat darurat, penunjang medis dan nonmedis) yang profesional, bermutu, dan terjangkau.'),
            'stat_beds_label' => Setting::get('about_stat_beds_label', 'Tempat Tidur Siaga'),
            'stat_beds_sub' => Setting::get('about_stat_beds_sub', 'Rawat Inap & Khusus'),
            'stat_doctors_label' => Setting::get('about_stat_doctors_label', 'Dokter Spesialis'),
            'stat_doctors_sub' => Setting::get('about_stat_doctors_sub', 'Tim Medis Ahli & Ramah'),
            'stat_polis_label' => Setting::get('about_stat_polis_label', 'Klinik Rawat Jalan'),
            'stat_polis_sub' => Setting::get('about_stat_polis_sub', 'Pelayanan Spesialistik'),
            'stat_emergency_label' => Setting::get('about_stat_emergency_label', 'IGD & Ambulans'),
            'stat_emergency_sub' => Setting::get('about_stat_emergency_sub', 'Siap Tanggap Darurat'),

            // 2. Sambutan Direktur
            'director_name' => Setting::get('about_director_name', 'dr. Nunik Sulistyaningsih, M.Sc.'),
            'director_nip' => Setting::get('about_director_nip', '197911122010012009'),
            'director_pangkat' => Setting::get('about_director_pangkat', 'Pembina Tingkat I (IV/b)'),
            'director_ttl' => Setting::get('about_director_ttl', 'Kebumen, 12 November 1979'),
            'director_role' => Setting::get('about_director_role', 'Direktur RSUD R.A.A. Tjokronegoro'),
            'director_division' => Setting::get('about_director_division', 'Pimpinan Rumah Sakit'),
            'director_photo' => Setting::get('about_director_photo', 'https://images.unsplash.com/photo-1594824813601-e2a2202611a5?auto=format&fit=crop&w=600&q=80'),
            'director_bagan_photo' => Setting::get('about_director_bagan_photo', ''),
            'director_is_active' => Setting::get('about_director_is_active', '1') !== '0',
            'director_welcome_title' => Setting::get('about_director_welcome_title', 'Komitmen Menghadirkan Pelayanan Kesehatan yang Profesional, Berkualitas, dan Berbasis Teknologi'),
            'director_welcome_p1' => Setting::get('about_director_welcome_p1', 'Puji dan syukur kita panjatkan ke hadirat Tuhan Yang Maha Esa. Sejak mulai diresmikan pada 31 Agustus 2020 dan beroperasi penuh melayani masyarakat pada 1 September 2020, RSUD R.A.A. Tjokronegoro berdedikasi mewujudkan visi menjadi rumah sakit umum daerah yang Handal, Modern, dan Berbudaya.'),
            'director_welcome_p2' => Setting::get('about_director_welcome_p2', 'Sesuai dengan janji layanan kami yaitu SIAP (Sigap, Inovatif, Akuntabel, Profesional), seluruh jajaran tenaga medis dan penunjang berfokus pada keselamatan pasien, penerapan teknologi rekam medis terpadu, serta keramahan yang meneladani nilai luhur R.A.A. Tjokronegoro I.'),
            'director_bio' => Setting::get('about_director_bio', 'Memimpin pelaksanaan tugas rumah sakit dalam menyelenggarakan pelayanan kesehatan perorangan secara paripurna, peningkatan mutu layanan, keselamatan pasien, dan tata kelola rumah sakit yang akuntabel.'),
            'director_career_history' => ($rawDirectorCareers = Setting::get('about_director_career_history')) !== null
                ? (json_decode($rawDirectorCareers, true) ?? [])
                : self::getDefaultDirectorCareers(),
            'director_education_history' => ($rawDirectorEducations = Setting::get('about_director_education_history')) !== null
                ? (json_decode($rawDirectorEducations, true) ?? [])
                : self::getDefaultDirectorEducations(),

            // 3. Sejarah & Legalitas
            'hospital_photo' => Setting::get('about_hospital_photo', asset('images/rsud-building.png')),
            'history_title' => Setting::get('about_history_title', 'Meningkatkan Akses dan Pemerataan Pelayanan Kesehatan di Kabupaten Purworejo'),
            'history_text' => Setting::get('about_history_text', "RSUD R.A.A. Tjokronegoro berlokasi di Jalan Soekarno Hatta, Kelurahan Borokulon, Kecamatan Banyuurip, Kabupaten Purworejo, Jawa Tengah (Kode Pos 54171).\n\nRumah sakit kelas C milik Pemerintah Kabupaten Purworejo ini mulai diresmikan pada tanggal 31 Agustus 2020 dan mulai memberikan pelayanan kesehatan secara penuh bagi masyarakat pada tanggal 1 September 2020.\n\nNama Raden Adipati Arya (R.A.A.) Tjokronegoro I diabadikan untuk meneladani jasa besar Bupati pertama Purworejo yang bijaksana dan mempelopori pembangunan tata kota daerah."),
            'inauguration_date' => Setting::get('about_inauguration_date', '31 Agustus 2020'),
            'operational_date' => Setting::get('about_operational_date', '1 September 2020'),

            // 4. Visi, Misi, Tugas Pokok & Fungsi
            'vision' => Setting::get('about_vision', 'Terwujudnya Rumah Sakit Umum Daerah yang Handal, Modern dan Berbudaya.'),
            'missions' => json_decode(Setting::get('about_missions', '[]'), true) ?: [
                'Memberikan pelayanan yang profesional dan berkualitas.',
                'Mengembangkan pelayanan berbasis teknologi.',
                'Menyediakan pelayanan yang terjangkau.',
                'Menciptakan lingkungan yang aman dan nyaman.',
            ],
            'tugas_intro' => Setting::get('about_tugas_intro', 'Dalam rangka melaksanakan peran dan kewajibannya, RSUD R.A.A. Tjokronegoro Kabupaten Purworejo memiliki tugas pokok dan fungsi sebagai berikut:'),
            'tugas_pokok' => Setting::get('about_tugas_pokok', 'RSUD R.A.A. Tjokronegoro Kabupaten Purworejo bertugas menyelenggarakan pelayanan kesehatan perorangan secara paripurna yang menyediakan pelayanan rawat inap, rawat jalan, dan gawat darurat.'),
            'fungsi_title' => Setting::get('about_fungsi_title', 'FUNGSI RSUD R.A.A. TJOKRONEGORO'),
            'fungsi_intro' => Setting::get('about_fungsi_intro', 'Dalam melaksanakan tugas pokok tersebut, RSUD R.A.A. Tjokronegoro menyelenggarakan fungsi-fungsi berikut:'),
            'fungsi_items' => json_decode(Setting::get('about_fungsi_items', '[]'), true) ?: self::getDefaultFunctions(),

            // 5. Maklumat Pelayanan & Bagan Struktur Organisasi
            'maklumat_type' => Setting::get('about_maklumat_type', 'image'), // 'image' atau 'text'
            'maklumat_image' => Setting::get('about_maklumat_image', ''),
            'maklumat_text' => Setting::get('about_maklumat_text', 'Dengan ini kami pimpinan dan segenap pegawai RSUD R.A.A. Tjokronegoro Kabupaten Purworejo menyatakan sanggup menyelenggarakan pelayanan kesehatan sesuai standar pelayanan yang telah ditetapkan, dan apabila tidak menepati janji ini, kami siap menerima sanksi sesuai ketentuan peraturan perundang-undangan yang berlaku.'),
            'org_chart_image' => Setting::get('about_org_chart_image', ''),

            // 6. Kontak & Lokasi Kami
            'contact_title' => Setting::get('about_contact_title', 'Kontak & Lokasi Kami'),
            'contact_subtitle' => Setting::get('about_contact_subtitle', 'Hubungi kami atau temukan lokasi RSUD R.A.A. Tjokronegoro Purworejo pada peta berikut.'),
            'contact_map_label' => Setting::get('about_contact_map_label', 'Peta Lokasi RSUD R.A.A. Tjokronegoro'),
            'contact_coordinates' => Setting::get('about_contact_coordinates', '-7.7403, 109.9958'),
            'contact_address' => Setting::get('about_contact_address', 'Jl. Soekarno Hatta No. 12, Borokulon, Banyuurip, Kabupaten Purworejo, Jawa Tengah - 54171'),
            'contact_phone' => Setting::get('about_contact_phone', '(0275) 2973 040'),
            'contact_phone_note' => Setting::get('about_contact_phone_note', 'Layanan 24 Jam (UGD)'),
            'contact_email' => Setting::get('about_contact_email', 'rsutjokronegoro@purworejokab.go.id'),
            'contact_whatsapp' => Setting::get('about_contact_whatsapp', '628112521118'),
            'contact_info_title' => Setting::get('about_contact_info_title', 'Layanan Informasi'),
            'contact_info_desc' => Setting::get('about_contact_info_desc', 'Punya pertanyaan mengenai jadwal dokter, fasilitas, atau pendaftaran? Tim Customer Service kami siap melayani Anda setiap hari kerja.'),
            'contact_hours_igd' => Setting::get('about_contact_hours_igd', '24 Jam'),
            'contact_hours_poli' => Setting::get('about_contact_hours_poli', '07:30 - 14:00'),
            'contact_hours_admin' => Setting::get('about_contact_hours_admin', 'Senin - Jumat'),

            // Jajaran Pejabat Struktural & Manajemen (3 Pilar)
            'pejabat_sekretariat' => json_decode(Setting::get('about_pejabat_sekretariat', '[]'), true) ?: self::getDefaultSekretariat(),
            'pejabat_pelayanan' => json_decode(Setting::get('about_pejabat_pelayanan', '[]'), true) ?: self::getDefaultPelayanan(),
            'pejabat_penunjang' => json_decode(Setting::get('about_pejabat_penunjang', '[]'), true) ?: self::getDefaultPenunjang(),
        ];

        return view('admin.navigation.about.index', compact('profile'));
    }

    /**
     * Simpan pembaruan CMS Profil Rumah Sakit
     */
    public function update(Request $request)
    {
        $imageRules = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];

        $request->validate([
            'hospital_photo_file' => $imageRules,
            'director_photo_file' => $imageRules,
            'director_bagan_photo_file' => $imageRules,
            'maklumat_image_file' => $imageRules,
            'org_chart_image_file' => $imageRules,
            'pejabat_sekretariat_files' => ['nullable', 'array'],
            'pejabat_sekretariat_files.*' => $imageRules,
            'pejabat_pelayanan_files' => ['nullable', 'array'],
            'pejabat_pelayanan_files.*' => $imageRules,
            'pejabat_penunjang_files' => ['nullable', 'array'],
            'pejabat_penunjang_files.*' => $imageRules,
            'pejabat_diklat_file' => $imageRules,
        ]);

        // Pastikan direktori uploads/profile tersedia
        $uploadDir = public_path('uploads/profile');
        if (! file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Handle upload foto Gedung / Profil RS
        $hospitalPhotoUrl = $request->hospital_photo_url ?? Setting::get('about_hospital_photo');

        if ($request->hasFile('hospital_photo_file')) {
            $hospitalPhotoUrl = $this->storeProfileImage(
                $request->file('hospital_photo_file'),
                $uploadDir,
                'building'
            );
        } elseif ($request->hospital_photo_source === 'url' && ! empty($request->hospital_photo_url)) {
            $hospitalPhotoUrl = $request->hospital_photo_url;
            if (preg_match('/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i', $hospitalPhotoUrl, $matches)) {
                $hospitalPhotoUrl = 'https://drive.google.com/thumbnail?id='.$matches[1].'&sz=w1600';
            }
        }

        // Handle upload foto Direktur (Sambutan Atas)
        $directorPhotoUrl = $request->director_photo_url ?? Setting::get('about_director_photo');

        if ($request->hasFile('director_photo_file')) {
            $directorPhotoUrl = $this->storeProfileImage(
                $request->file('director_photo_file'),
                $uploadDir,
                'director'
            );
        } elseif ($request->director_photo_source === 'url' && ! empty($request->director_photo_url)) {
            $directorPhotoUrl = $request->director_photo_url;
            if (preg_match('/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i', $directorPhotoUrl, $matches)) {
                $directorPhotoUrl = 'https://drive.google.com/thumbnail?id='.$matches[1].'&sz=w1600';
            }
        }

        // Handle upload foto Direktur Khusus Bagan Struktur Organisasi & Popup Profil
        $directorBaganPhotoUrl = $request->director_bagan_photo_url ?? Setting::get('about_director_bagan_photo');

        if ($request->hasFile('director_bagan_photo_file')) {
            $directorBaganPhotoUrl = $this->storeProfileImage(
                $request->file('director_bagan_photo_file'),
                $uploadDir,
                'director_bagan'
            );
        } elseif ($request->director_bagan_photo_source === 'url' && ! empty($request->director_bagan_photo_url)) {
            $directorBaganPhotoUrl = $request->director_bagan_photo_url;
            if (preg_match('/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i', $directorBaganPhotoUrl, $matches)) {
                $directorBaganPhotoUrl = 'https://drive.google.com/thumbnail?id='.$matches[1].'&sz=w1600';
            }
        } elseif ($request->has('remove_director_bagan_photo') && $request->remove_director_bagan_photo) {
            $directorBaganPhotoUrl = '';
        }

        // Handle upload gambar Maklumat Pelayanan
        $maklumatImageUrl = $request->maklumat_image_url ?? Setting::get('about_maklumat_image');

        if ($request->hasFile('maklumat_image_file')) {
            $maklumatImageUrl = $this->storeProfileImage(
                $request->file('maklumat_image_file'),
                $uploadDir,
                'maklumat'
            );
        } elseif ($request->maklumat_image_source === 'url' && ! empty($request->maklumat_image_url)) {
            $maklumatImageUrl = $request->maklumat_image_url;
            // Handle google drive thumbnail jika ada
            if (preg_match('/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i', $maklumatImageUrl, $matches)) {
                $maklumatImageUrl = 'https://drive.google.com/thumbnail?id='.$matches[1].'&sz=w1600';
            }
        }

        // Handle upload / URL gambar Bagan Struktur Organisasi
        $orgChartImageUrl = Setting::get('about_org_chart_image', '');

        if ($request->boolean('remove_org_chart_image')) {
            $orgChartImageUrl = '';
        } elseif ($request->hasFile('org_chart_image_file')) {
            $orgChartImageUrl = $this->storeProfileImage(
                $request->file('org_chart_image_file'),
                $uploadDir,
                'org_chart'
            );
        } elseif ($request->org_chart_image_source === 'url' && ! empty($request->org_chart_image_url)) {
            $orgChartImageUrl = trim($request->org_chart_image_url);
            if (preg_match('/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i', $orgChartImageUrl, $matches)) {
                $orgChartImageUrl = 'https://drive.google.com/thumbnail?id='.$matches[1].'&sz=w1600';
            }
        }

        $careers = array_values(array_filter($request->input('director_career_history', []), fn ($c) => ! empty($c['position']) || ! empty($c['institution'])));
        foreach ($careers as &$c) {
            if (! empty($c['details_str'])) {
                $c['details'] = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $c['details_str']))));
                unset($c['details_str']);
            } elseif (isset($c['details']) && is_string($c['details'])) {
                $c['details'] = array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $c['details']))));
            }
        }
        unset($c);

        $fields = [
            'about_page_title' => $request->page_title,
            'about_hero_badge' => $request->hero_badge,
            'about_hero_title' => $request->hero_title,
            'about_hero_description' => $request->hero_description,
            'about_stat_beds_label' => $request->stat_beds_label,
            'about_stat_beds_sub' => $request->stat_beds_sub,
            'about_stat_doctors_label' => $request->stat_doctors_label,
            'about_stat_doctors_sub' => $request->stat_doctors_sub,
            'about_stat_polis_label' => $request->stat_polis_label,
            'about_stat_polis_sub' => $request->stat_polis_sub,
            'about_stat_emergency_label' => $request->stat_emergency_label,
            'about_stat_emergency_sub' => $request->stat_emergency_sub,

            'about_director_name' => $request->director_name,
            'about_director_nip' => $request->director_nip,
            'about_director_pangkat' => $request->director_pangkat,
            'about_director_ttl' => $request->director_ttl,
            'about_director_role' => $request->director_role,
            'about_director_division' => $request->director_division,
            'about_director_photo' => $directorPhotoUrl,
            'about_director_bagan_photo' => $directorBaganPhotoUrl,
            'about_director_is_active' => $request->boolean('director_is_active', true) ? '1' : '0',
            'about_director_welcome_title' => $request->director_welcome_title,
            'about_director_welcome_p1' => $request->director_welcome_p1,
            'about_director_welcome_p2' => $request->director_welcome_p2,

            'about_history_title' => $request->history_title,
            'about_history_text' => $request->history_text,
            'about_inauguration_date' => $request->inauguration_date,
            'about_operational_date' => $request->operational_date,
            'about_hospital_photo' => $hospitalPhotoUrl,

            'about_vision' => $request->vision,
            'about_missions' => json_encode(array_values(array_filter($request->missions ?? []))),
            'about_tugas_intro' => $request->tugas_intro,
            'about_tugas_pokok' => $request->tugas_pokok,
            'about_fungsi_title' => $request->fungsi_title,
            'about_fungsi_intro' => $request->fungsi_intro,
            'about_fungsi_items' => json_encode(array_values(array_filter(array_map('trim', $request->input('fungsi_items', [])))), JSON_UNESCAPED_UNICODE),

            'about_maklumat_type' => $request->maklumat_type ?? 'image',
            'about_maklumat_image' => $maklumatImageUrl,
            'about_maklumat_text' => $request->maklumat_text,
            'about_org_chart_image' => $orgChartImageUrl,
            'about_director_bio' => $request->director_bio,
            'about_director_career_history' => json_encode($careers, JSON_UNESCAPED_UNICODE),
            'about_director_education_history' => json_encode(array_values(array_filter($request->input('director_education_history', []), fn ($e) => ! empty($e['degree']) || ! empty($e['institution']))), JSON_UNESCAPED_UNICODE),

            'about_contact_title' => $request->contact_title,
            'about_contact_subtitle' => $request->contact_subtitle,
            'about_contact_map_label' => $request->contact_map_label,
            'about_contact_coordinates' => $request->contact_coordinates,
            'about_contact_address' => $request->contact_address,
            'about_contact_phone' => $request->contact_phone,
            'about_contact_phone_note' => $request->contact_phone_note,
            'about_contact_email' => $request->contact_email,
            'about_contact_whatsapp' => $request->contact_whatsapp ? preg_replace('/[^0-9]/', '', $request->contact_whatsapp) : null,
            'about_contact_info_title' => $request->contact_info_title,
            'about_contact_info_desc' => $request->contact_info_desc,
            'about_contact_hours_igd' => $request->contact_hours_igd,
            'about_contact_hours_poli' => $request->contact_hours_poli,
            'about_contact_hours_admin' => $request->contact_hours_admin,
        ];

        foreach ($fields as $key => $value) {
            if ($value !== null) {
                Setting::set($key, $value);
            }
        }

        // Simpan Data Pejabat Struktural (Sekretariat, Pelayanan, Penunjang)
        $this->processPejabatGroup($request, 'sekretariat', $uploadDir);
        $this->processPejabatGroup($request, 'pelayanan', $uploadDir);
        $this->processPejabatGroup($request, 'penunjang', $uploadDir);

        return redirect()->route('admin.about.index')->with('success', 'Konten Halaman "Tentang Rumah Sakit" berhasil diperbarui!');
    }

    /**
     * Simpan gambar profil dengan nama acak dan ekstensi hasil deteksi MIME.
     */
    protected function storeProfileImage(UploadedFile $file, string $uploadDir, string $prefix): string
    {
        $extension = $file->extension();

        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            throw ValidationException::withMessages([
                'profile_image' => 'File harus berupa gambar JPG, PNG, atau WebP.',
            ]);
        }

        $filename = $prefix.'_'.Str::uuid()->toString().'.'.$extension;
        $file->move($uploadDir, $filename);

        return asset('uploads/profile/'.$filename);
    }

    /**
     * Helper untuk memproses update data per grup pejabat
     */
    protected function processPejabatGroup(Request $request, string $groupKey, string $uploadDir): void
    {
        $items = $request->input('pejabat_'.$groupKey, []);
        if (! is_array($items)) {
            return;
        }

        $existing = json_decode(Setting::get('about_pejabat_'.$groupKey, '[]'), true) ?: [];

        foreach ($items as $idx => $item) {
            $photoUrl = $item['photo'] ?? ($existing[$idx]['photo'] ?? '');

            // Cek file upload prioritas
            if ($request->hasFile("pejabat_{$groupKey}_files.{$idx}")) {
                $f = $request->file("pejabat_{$groupKey}_files.{$idx}");
                $photoUrl = $this->storeProfileImage($f, $uploadDir, "pejabat_{$groupKey}");
            } elseif (! empty($photoUrl) && preg_match('/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i', $photoUrl, $matches)) {
                $photoUrl = 'https://drive.google.com/thumbnail?id='.$matches[1].'&sz=w1000';
            }

            $items[$idx]['photo'] = $photoUrl;
            $items[$idx]['is_active'] = filter_var($item['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN);

            // Bersihkan dan susun riwayat jabatan (career_history)
            if (isset($item['career_history']) && is_array($item['career_history'])) {
                $items[$idx]['career_history'] = array_values(array_filter($item['career_history'], fn ($c) => ! empty($c['position']) || ! empty($c['institution'])));
            } else {
                $items[$idx]['career_history'] = [];
            }

            // Bersihkan dan susun riwayat pendidikan (education_history)
            if (isset($item['education_history']) && is_array($item['education_history'])) {
                $items[$idx]['education_history'] = array_values(array_filter($item['education_history'], fn ($e) => ! empty($e['degree']) || ! empty($e['institution'])));
            } else {
                $items[$idx]['education_history'] = [];
            }
        }

        Setting::set('about_pejabat_'.$groupKey, json_encode($items));
    }

    /**
     * Helper untuk memproses update pejabat diklat
     */
    protected function processPejabatDiklat(Request $request, string $uploadDir): void
    {
        $diklat = $request->input('pejabat_diklat', []);
        if (! is_array($diklat)) {
            return;
        }

        $existing = json_decode(Setting::get('about_pejabat_diklat', '[]'), true) ?: [];
        $photoUrl = $diklat['photo'] ?? ($existing['photo'] ?? '');

        if ($request->hasFile('pejabat_diklat_file')) {
            $f = $request->file('pejabat_diklat_file');
            $photoUrl = $this->storeProfileImage($f, $uploadDir, 'pejabat_diklat');
        } elseif (! empty($photoUrl) && preg_match('/(?:drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?(?:.*&)?id=)|docs\.google\.com\/(?:file\/d\/))([a-zA-Z0-9_-]+)/i', $photoUrl, $matches)) {
            $photoUrl = 'https://drive.google.com/thumbnail?id='.$matches[1].'&sz=w1000';
        }

        $diklat['photo'] = $photoUrl;
        Setting::set('about_pejabat_diklat', json_encode($diklat));
    }

    public static function getDefaultFunctions(): array
    {
        return [
            'Penyelenggaraan pelayanan pengobatan dan pemulihan kesehatan sesuai dengan standar pelayanan RSUD R.A.A. Tjokronegoro Kabupaten Purworejo.',
            'Pemeliharaan dan peningkatan kesehatan perorangan melalui pelayanan kesehatan yang paripurna sesuai kebutuhan medis.',
            'Penyelenggaraan pendidikan dan pelatihan sumber daya manusia dalam rangka peningkatan kemampuan dalam pemberian pelayanan kesehatan.',
            'Penyelenggaraan penelitian dan pengembangan bidang kesehatan dalam rangka peningkatan pelayanan kesehatan dengan memperhatikan etika ilmu pengetahuan bidang kesehatan.',
            'Pengoordinasian pelaksanaan tugas dan fungsi organisasi.',
            'Penetapan kebijakan penyelenggaraan RSUD R.A.A. Tjokronegoro Kabupaten Purworejo sesuai dengan kewenangannya.',
            'Penyelenggaraan tugas dan fungsi RSUD R.A.A. Tjokronegoro Kabupaten Purworejo.',
            'Pembinaan, pengawasan, dan pengendalian pelaksanaan tugas dan fungsi organisasi.',
            'Pelaksanaan evaluasi, pencatatan, dan pelaporan.',
            'Pelaksanaan tugas kedinasan lain yang diberikan oleh Kepala Dinas Kesehatan dalam kedudukannya sebagai UOBK.',
            'Pelaksanaan tugas kedinasan lain yang diberikan oleh Bupati dalam kedudukannya sebagai BLUD.',
        ];
    }

    public static function getDefaultSekretariat(): array
    {
        return [
            [
                'id' => 'sek-1',
                'name' => 'Heru Agung Prastowo, S.Kep., Ns., M.M.',
                'role' => 'Kepala Bagian Sekretariat',
                'sub' => 'Sekretariat Rumah Sakit',
                'nip' => '197109251991021001',
                'pangkat' => 'Pembina (IV/a)',
                'ttl' => 'Purworejo, 25 September 1971',
                'photo' => '',
                'bio' => 'Mengoordinasikan penyusunan program kerja, pengelolaan urusan keuangan, kepegawaian, ketatausahaan, kehumasan, serta perlengkapan dan kerumahtanggaan rumah sakit.',
            ],
            [
                'id' => 'sek-2',
                'name' => 'Heru Kusworo, S.M.',
                'role' => 'Kepala Sub Bagian Perencanaan',
                'sub' => 'Perencanaan, IT & Evaluasi',
                'nip' => '197610042010011009',
                'pangkat' => 'Penata (III/c)',
                'ttl' => 'Purworejo, 4 Oktober 1976',
                'photo' => '',
                'bio' => 'Menyiapkan bahan perumusan kebijakan, pengoordinasian penyusunan rencana program anggaran, pengelolaan sistem informasi teknologi, dan evaluasi pelaporan akuntabilitas kinerja.',
                'career_history' => [
                    [
                        'position' => 'Kepala Sub Bagian Perencanaan',
                        'institution' => 'RSUD R.A.A. Tjokronegoro Kabupaten Purworejo',
                        'period' => '2020 – Sekarang',
                    ],
                    [
                        'position' => 'Penyusun Laporan Keuangan',
                        'institution' => '',
                        'period' => '',
                    ],
                    [
                        'position' => 'Verifikator Keuangan',
                        'institution' => '',
                        'period' => '',
                    ],
                    [
                        'position' => 'Pelaksana',
                        'institution' => '',
                        'period' => '',
                    ],
                ],
                'education_history' => [
                    [
                        'degree' => 'Sarjana Management',
                        'year' => '2018',
                        'institution' => 'STIE IEU Yogyakarta',
                    ],
                    [
                        'degree' => 'Diploma III Akuntansi',
                        'year' => '2003',
                        'institution' => 'Akademi Akuntansi Borobudur Jakarta',
                    ],
                    [
                        'degree' => 'SMA Negeri Purwodadi Purworejo',
                        'year' => '1994',
                        'institution' => '',
                    ],
                    [
                        'degree' => 'SMP Negeri Bagelen Purworejo',
                        'year' => '1991',
                        'institution' => '',
                    ],
                    [
                        'degree' => 'SD Negeri Kahuripan Purworejo',
                        'year' => '1988',
                        'institution' => '',
                    ],
                ],
            ],
            [
                'id' => 'sek-3',
                'name' => 'Dyah Restu Utami, S.E., M.M.',
                'role' => 'Kepala Sub Bagian Keuangan',
                'sub' => 'Pengelolaan Anggaran & Akuntansi',
                'nip' => '198702012008022001',
                'pangkat' => 'Penata (III/c)',
                'ttl' => 'Purworejo, 1 Februari 1987',
                'photo' => '',
                'bio' => 'Melaksanakan penatausahaan, perbendaharaan, verifikasi belanja, pembukuan, serta pertanggungjawaban dan penyusunan laporan keuangan rumah sakit.',
            ],
            [
                'id' => 'sek-4',
                'name' => 'R. Agus Siswanto, S.Kep., M.H.Kes.',
                'role' => 'Kepala Sub Bagian Umum dan Kepegawaian',
                'sub' => 'Umum, Tata Usaha & SDM',
                'nip' => '197208191992031004',
                'pangkat' => 'Pembina (IV/a)',
                'ttl' => 'Purworejo, 19 Agustus 1972',
                'photo' => '',
                'bio' => 'Melaksanakan urusan pengelolaan administrasi kepegawaian, pengembangan kompetensi SDM, kearsipan, tata persuratan dinas, serta pengelolaan perlengkapan dan sarana umum.',
            ],
        ];
    }

    public static function getDefaultPelayanan(): array
    {
        return [
            [
                'id' => 'pel-1',
                'name' => 'Anny Retno Priastuti, S.K.M., M.M.',
                'role' => 'Kepala Bidang Pelayanan',
                'sub' => 'Koordinasi Pelayanan Rumah Sakit',
                'nip' => '197004291990032002',
                'pangkat' => 'Pembina (IV/a)',
                'ttl' => 'Purworejo, 29 April 1970',
                'photo' => '',
                'bio' => 'Merumuskan kebijakan teknis, mengoordinasikan, mengendalikan, dan mengevaluasi operasional pelayanan medis, asuhan keperawatan, dan rujukan pasien.',
            ],
            [
                'id' => 'pel-2',
                'name' => 'dr. Gilang Grahakusuma',
                'role' => 'Kepala Seksi Pelayanan Medis',
                'sub' => 'Rawat Jalan, Rawat Inap & Gawat Darurat',
                'nip' => '199006042020121002',
                'pangkat' => 'Penata Muda Tingkat I (III/b)',
                'ttl' => 'Purworejo, 4 Juni 1990',
                'photo' => '',
                'bio' => 'Melaksanakan kesiapan sarana, fasilitas, dan operasional tindakan medis pada instalasi gawat darurat (IGD), instalasi rawat jalan, dan instalasi rawat inap.',
            ],
            [
                'id' => 'pel-3',
                'name' => 'Setyo Wibowo, S.Kep., Ns.',
                'role' => 'Kepala Seksi Keperawatan',
                'sub' => 'Asuhan Keperawatan & Mutu Pelayanan',
                'nip' => '197606292006041012',
                'pangkat' => 'Penata Tingkat I (III/d)',
                'ttl' => 'Purworejo, 29 Juni 1976',
                'photo' => '',
                'bio' => 'Menyiapkan pedoman asuhan keperawatan dan kebidanan, memantau etika profesi keperawatan, serta membina mutu keselamatan pasien dalam keperawatan.',
            ],
        ];
    }

    public static function getDefaultPenunjang(): array
    {
        return [
            [
                'id' => 'pen-1',
                'name' => 'dr. Azkiyatun, Sp.KFR',
                'role' => 'Kepala Bidang Penunjang',
                'sub' => 'Koordinasi Penunjang Medis & Non-Medis',
                'nip' => '197412222006042012',
                'pangkat' => 'Pembina (IV/a)',
                'ttl' => 'Purworejo, 22 Desember 1974',
                'photo' => '',
                'bio' => 'Mengoordinasikan perumusan rencana operasional, pemantauan, dan evaluasi pelayanan penunjang medik maupun non-medik secara berkesinambungan.',
            ],
            [
                'id' => 'pen-2',
                'name' => 'Supadi, S.Kep., Ns.',
                'role' => 'Kepala Seksi Penunjang Medis',
                'sub' => 'Patologi Klinik (Lab), Radiologi & Farmasi',
                'nip' => '197407241994031002',
                'pangkat' => 'Penata Tingkat I (III/d)',
                'ttl' => 'Purworejo, 24 Juli 1974',
                'photo' => '',
                'bio' => 'Mengawasi dan mengoordinasikan mutu pelayanan pada instalasi laboratorium, radiologi, farmasi, serta instalasi penunjang medis terkait.',
            ],
            [
                'id' => 'pen-3',
                'name' => 'Irham Abdul Majid, S.M.',
                'role' => 'Kepala Seksi Penunjang Non Medis',
                'sub' => 'Gizi, Rekam Medis, CSSD & IPSRS',
                'nip' => '197712112010011014',
                'pangkat' => 'Penata Muda Tingkat I (III/b)',
                'ttl' => 'Purworejo, 11 Desember 1977',
                'photo' => '',
                'bio' => 'Mengoordinasikan penyelenggaraan pelayanan instalasi gizi, rekam medis terpadu, sterilisasi sentral (CSSD), pemeliharaan sarana (IPSRS), dan sanitasi lingkungan.',
            ],
        ];
    }

    public static function getDefaultDiklat(): array
    {
        return [
            'name' => 'Basuki Widiyanto, S.Kep., Ns., M.P.H.',
            'role' => 'Kepala Instalasi Pendidikan, Pelatihan dan Penelitian (Diklat)',
            'sub' => 'Instalasi Diklat & Litbang',
            'nip' => '19730419 199303 1 002',
            'photo' => '',
            'bio' => 'Menyelenggarakan program orientasi pegawai, pendidikan klinis berkelanjutan, pelatihan kompetensi tenaga medis/nakes, penelitian kesehatan, serta kerja sama institusi akademik.',
        ];
    }

    public static function getDefaultDirectorCareers(): array
    {
        return [
            [
                'position' => 'Direktur',
                'institution' => 'RSUD R.A.A. Tjokronegoro Kabupaten Purworejo',
                'period' => '2020 – Sekarang',
            ],
            [
                'position' => 'Wakil Direktur Pelayanan',
                'institution' => 'RSUD dr. Tjitrowardojo Kabupaten Purworejo',
                'period' => '',
            ],
            [
                'position' => 'Kepala Bidang Penunjang',
                'institution' => 'RSUD R.A.A. Tjokronegoro Kabupaten Purworejo',
                'period' => '',
            ],
            [
                'position' => 'Kepala UPT Puskesmas Bener',
                'institution' => 'Dinas Kesehatan Kabupaten Purworejo',
                'period' => '',
            ],
            [
                'position' => 'Jabatan Fungsional Dokter',
                'institution' => 'Dinas Kesehatan Kabupaten Purworejo / RSUD',
                'period' => '',
                'details' => [
                    'Dokter Ahli Madya',
                    'Dokter Ahli Muda',
                    'Dokter Ahli Pertama',
                ],
            ],
        ];
    }

    public static function getDefaultDirectorEducations(): array
    {
        return [
            [
                'degree' => 'Magister Ilmu Kedokteran Klinis',
                'year' => '2018',
                'institution' => 'Universitas Gadjah Mada Yogyakarta',
            ],
            [
                'degree' => 'Profesi Dokter',
                'year' => '2005',
                'institution' => 'Universitas Muhammadiyah Yogyakarta',
            ],
            [
                'degree' => 'Sarjana Kedokteran',
                'year' => '2002',
                'institution' => 'Universitas Muhammadiyah Yogyakarta',
            ],
            [
                'degree' => 'SMU Negeri 1 Gombong Kebumen',
                'year' => '1998',
                'institution' => '',
            ],
            [
                'degree' => 'SMP Negeri 2 Gombong Kebumen',
                'year' => '1995',
                'institution' => '',
            ],
            [
                'degree' => 'SD Negeri Kedungpuji Kebumen',
                'year' => '1992',
                'institution' => '',
            ],
        ];
    }
}
