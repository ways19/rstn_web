# Laporan Audit Keamanan & Kualitas Kode

**Aplikasi:** Website RSUD R.A.A. Tjokronegoro (Laravel 13)
**Direktori:** `C:\laragon\www\rstn_profile`
**Tanggal audit:** 10 Desember 2026
**Metode:** Static review (controller, request, route, model, view, config), `php artisan route:list`, `composer audit`, `npm audit`, penelusuran git tracking.
**Sifat:** Read-only. Tidak ada kode aplikasi yang diubah dalam proses audit ini.

---

## 1. Ringkasan Eksekutif

| Tingkat | Jumlah | Status |
|---|---:|---|
| 🔴 Critical | 4 | Wajib diperbaiki sebelum publik |
| 🟠 High | 6 | Wajib sebelum publik / minggu pertama |
| 🟡 Medium | 9 | Perbaiki dalam 2 minggu |
| 🔵 Low | 8 | Implementasi selesai; tindakan operasional tetap perlu diverifikasi |

**Kesimpulan:** aplikasi **belum aman** untuk diekspos ke internet apa adanya. Risiko terbesar bukan pada query database (yang sudah rapi dan parameterized), melainkan pada:

1. **Unrestricted file upload** yang dapat berujung RCE.
2. **Privilege escalation** dari `manage_users` ke `superadmin`.
3. **Kebocoran laporan whistleblower (WBS/COI)** karena nomor tiket hanya 4 karakter dan pelacakan tanpa autentikasi.
4. **Konfigurasi deploy** (`.env`, `APP_DEBUG=true`, docroot).
5. **Dependensi rentan** (33 advisory PHP, 4 advisory npm).
6. **Tidak ada rate limiting** di seluruh endpoint publik dan login.

**Cakupan yang diperiksa:** 200 route (97 admin), 185 file PHP di `app/`, 180 Blade, seluruh FormRequest, konfigurasi session/filesystem/auth, serta histori git (20 commit — tidak ditemukan `.env` atau kredensial di dalam history).

---

## 2. 🔴 Critical

### C1 — Unrestricted Upload → Remote Code Execution (RCE)

**Lokasi:**
- `app/Modules/Navigation/Controllers/AdminHospitalProfileController.php`
  - `update()` baris **107–203**
  - Upload gedung: **118–124**
  - Upload direktur: **135–141**
  - Upload bagan direktur: **152–158**
  - Upload maklumat: **171–177**
  - Upload bagan organisasi: **191–197**
  - Helper pejabat: **311–317**
  - Helper pejabat diklat: **356–362**
- `public/uploads/` tidak memiliki `.htaccess` penolakan eksekusi.
- Route: `admin.about.update` (`app/Modules/Navigation/routes.php:41-44`).

**Bukti:**
```php
$file = $request->file('hospital_photo_file');
if ($file->isValid()) {
    $filename = 'building_' . time() . '.' . $file->getClientOriginalExtension();
    $file->move($uploadDir, $filename); // langsung ke public/uploads/profile
}
```
Tidak ada `$request->validate(...)`. Ekstensi berasal dari klien (`getClientOriginalExtension()`) dan tidak ada allowlist MIME.

**Dampak:** pengguna dengan izin `manage_about` — atau penyerang yang telah memakai C2 — dapat mengunggah `shell.php`, lalu mengakses `https://domain/uploads/profile/shell_<timestamp>.php` dan mengeksekusi kode di server. Ini adalah **RCE penuh**, bukan sekadar defacement.

**Perbaikan:**
1. Validasi setiap field upload:
```php
$request->validate([
    'hospital_photo_file'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
    'director_photo_file'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
    'director_bagan_photo_file'=> ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
    'maklumat_image_file'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
    'org_chart_image_file'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
    'pejabat_*_files.*'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
    'pejabat_diklat_file'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
]);
```
2. Jangan pakai ekstensi dari klien:
```php
$filename = 'building_' . time() . '.' . $file->extension(); // dari MIME
// atau lebih baik gunakan Storage + nama acak:
$path = $file->storeAs('uploads/profile', Str::random(40).'.'.$file->extension(), 'public');
```
3. Tambahkan `public/uploads/.htaccess`:
```apache
<FilesMatch "\.(php|phtml|phar|php[0-9])$">
    Require all denied
</FilesMatch>
RemoveHandler .php .phtml .phar
Options -ExecCGI
```
4. Idealnya upload dipindahkan ke `storage/app/public` dan disajikan via `storage:link`, bukan folder `public/uploads` yang dapat dieksekusi.

**Prioritas:** Blocker deploy.

---

### C2 — Privilege Escalation: `manage_users` dapat memberikan role `superadmin`

**Lokasi:**
- `app/Modules/Identity/Requests/StoreUserRequest.php:16-22`
- `app/Modules/Identity/Requests/UpdateUserRequest.php:19-25`
- `app/Modules/Identity/Services/UserService.php:30-32, 50-52`
- `app/Providers/AppServiceProvider.php:29-33` (`Gate::before` meloloskan semua ability untuk superadmin)
- `app/Modules/Identity/routes.php:25-33`

**Bukti:**
```php
'roles'   => ['required', 'array'],
'roles.*' => ['integer', 'exists:roles,id'], // menerima role superadmin
...
$user->roles()->sync($data['roles']); // tanpa filter
```

**Dampak:** user dengan izin `manage_users` (bukan superadmin) dapat:
- membuat akun baru dengan role `superadmin`;
- mengubah role dirinya sendiri menjadi `superadmin`;
- mengambil alih akun superadmin lain dengan mengganti password-nya.

Setelah menjadi superadmin, seluruh CMS, unggahan file, dan data sensitif dapat dikuasai.

**Perbaikan:**
```php
// FormRequest
$allowedRoleIds = $this->user()->hasRole('superadmin')
    ? Role::pluck('id')
    : Role::where('name', '!=', 'superadmin')->pluck('id');

'roles.*' => ['integer', Rule::in($allowedRoleIds)],
```
Tambahan guard di controller/service:
- Non-superadmin tidak boleh mengubah user yang memiliki role `superadmin`.
- Non-superadmin tidak boleh mengubah role miliknya sendiri.
- Role `manage_users` hanya boleh diberikan oleh superadmin.
- Cegah penghapusan superadmin terakhir.

**Prioritas:** Blocker deploy.

---

### C3 — Kebocoran Laporan Whistleblowing (WBS/COI) & Aduan

**Lokasi:**
- `app/Modules/Content/Controllers/Public/PublicInformationController.php`
  - Pembuatan tiket COI: **619**
  - Pembuatan tiket WBS: **669**
  - `trackComplaint()`: **698–960**
  - URL lampiran: **792, 841, 892**
- `app/Modules/Patient/Services/ComplaintService.php:43`

**Bukti:**
```php
$ticketNumber = 'COI-'.date('Ymd').'-'.strtoupper(substr(uniqid(), -4));
$ticketNumber = 'WBS-'.date('Ymd').'-'.strtoupper(substr(uniqid(), -4));
```
`substr(uniqid(), -4)` menghasilkan **4 karakter hex** → hanya **65.536** kombinasi per tanggal. Endpoint pelacakan publik:
```php
$ticket = trim($request->query('ticket', ...)); // tanpa auth
$wbs = WhistleblowingReport::where('ticket_number', $ticket)->first();
// mengembalikan chronology, status, balasan SPI, dan URL lampiran
```

**Dampak:** siapa pun dapat melakukan enumerasi ±65 ribu request per hari untuk membaca kronologi laporan pelanggaran, identitas terlapor, dan lampiran bukti. Risiko pembalasan terhadap whistleblower dan pelanggaran UU PDP No. 27/2022 serta UU No. 31/2014.

**Perbaikan:**
1. Gunakan tiket acak kuat:
```php
$ticketNumber = 'WBS-' . now()->format('Ymd') . '-' . Str::upper(Str::random(24));
```
2. Pelacakan wajib dua faktor: `ticket` + salah satu dari email / 4 digit terakhir nomor HP.
3. Jangan tampilkan kronologi penuh atau URL lampiran di halaman publik; tampilkan status ringkas.
4. Lampiran disajikan lewat controller ber-otorisasi atau signed URL berumur pendek.
5. Tambahkan `throttle:5,1` pada endpoint pelacakan.

**Prioritas:** Blocker deploy.

---

### C4 — Kredensial Produksi & `APP_DEBUG=true` di Root Proyek

**Lokasi:**
- `.env:2-5, 21, 24-28`
- `scratch/*.php` (untracked) — berisi kredensial database plaintext.
- `public/fonts-manifest.dev.json` — artefak development.

**Bukti (nilai sensitif disamarkan):**
```
APP_ENV=local
APP_KEY=<aktif>
APP_DEBUG=true
APP_URL=http://localhost:8000
LOG_LEVEL=debug
DB_HOST=<host produksi>
DB_USERNAME=<user admin produksi>
DB_PASSWORD=<password produksi>
```
File `scratch/` juga memuat koneksi PDO dengan kredensial yang sama.

**Dampak:**
- Jika docroot server diarahkan ke root proyek (bukan `public/`), `.env` dapat diunduh langsung → **database takeover**.
- `APP_DEBUG=true` menampilkan stack trace, query SQL, path server, dan nilai konfigurasi saat terjadi error.
- Folder `scratch/` yang ikut ter-upload membocorkan kredensial meskipun `.env` sudah benar.

**Perbaikan (checklist deploy):**
- Docroot **hanya** `public/`.
- Blokir di web server: `.env`, `.git`, `scratch/`, `storage/`, `database/`.
- `.env` produksi: `APP_ENV=production`, `APP_DEBUG=false`, `LOG_LEVEL=warning`.
- Hapus `scratch/` dari server dan rotasi password database.
- Jika `APP_KEY` pernah terekspos, rotasi `APP_KEY` (konsekuensi: semua sesi dan data terenkripsi lama tidak valid).
- Hapus `public/fonts-manifest.dev.json` dari server.

**Prioritas:** Blocker deploy.

---

## 3. 🟠 High

### H1 — Tidak Ada Rate Limiting di Seluruh Aplikasi

**Lokasi:** tidak ditemukan middleware `throttle` pada route aplikasi (hanya default framework di `bootstrap/cache`).

**Endpoint terdampak:**
- `admin.login`, `captcha.refresh` (`app/Modules/Identity/routes.php:16-35`)
- `/pendaftaran-online`, `/kontak`, `/hubungi`, `/hubungi/captcha`
- `/ppid/permohonan/informasi`, `/ppid/permohonan/keberatan`
- `/diklat/pendaftaran/*`, `/diklat/absensi/*`
- `/lapor-*`, `/wbs`, `/upg`
- seluruh endpoint pelacakan tiket

**Dampak:**
- Brute force login; captcha dapat di-refresh otomatis sehingga hanya menambah satu request per percobaan.
- Spam massal ke WBS/PPID/Diklat (termasuk unggahan file) → kuota habis, storage penuh.
- Enumerasi tiket WBS/COI (memperparah C3).

**Perbaikan:**
```php
Route::post('/admin/login', ...)->middleware('throttle:5,1');
Route::post('/wbs', ...)->middleware('throttle:10,1');
Route::get('/informasi/lacak', ...)->middleware('throttle:10,1');
Route::get('/captcha/refresh', ...)->middleware('throttle:30,1');
```
Gunakan key per IP + per email untuk login, dan pertimbangkan `RateLimiter::for('public-forms', ...)` di `AppServiceProvider`.

**Prioritas:** Tinggi.

---

### H2 — Upload PPID: Tipe File Bebas ke Disk Publik + KTP di Folder Publik

**Lokasi:** `app/Modules/Ppid/Controllers/PublicPpidController.php`
- Validasi `identity_file`: **211–216** (sudah `mimes` — baik).
- Validasi `voice_recording`: **240** — **hanya** `['nullable','file','max:10240']`, tanpa MIME.
- Penyimpanan: **267–268** (identitas), **273–274** (rekaman informasi), **421–422** (rekaman keberatan) — semuanya disk `public`.

**Dampak:**
- Attacker mengunggah `x.html` atau `x.svg` berisi JavaScript → dieksekusi same-origin jika `public/storage` di-symlink → **stored XSS** dan pencurian sesi.
- File malware dapat di-host di domain resmi rumah sakit.
- Scan KTP (data pribadi) tersimpan di disk publik; siapa pun yang mengetahui URL dapat mengunduhnya.

**Perbaikan:**
```php
'voice_recording' => ['nullable', 'file', 'mimetypes:audio/mpeg,audio/wav,audio/x-wav,audio/mp4,audio/ogg,audio/webm', 'max:10240'],
```
- Simpan KTP dan rekaman suara di disk `local`/privat.
- Sajikan lewat controller dengan otorisasi admin atau signed URL.
- Tambahkan `throttle` dan batas total unggahan per IP.

**Prioritas:** Tinggi.

---

### H3 — Dependensi Rentan

#### PHP (`composer audit`)
**33 advisory memengaruhi 7 paket:**

| Paket | Versi terpasang | Minimal aman | Catatan |
|---|---|---|---|
| `laravel/framework` | v13.33.0 | **13.44.1** | 2 High, 11 Medium, 2 Low |
| `nesbot/carbon` | 3.14.0 | **> 3.15.1** | 2 Medium (DoS regex/interval) |
| `symfony/http-foundation` | v7.4.19 | **7.4.23** | Trusted proxy/IPv6, host injection |
| `symfony/http-kernel` | v7.4.19 | **7.4.23** | Fragment/forwarded header |
| `symfony/mailer` | v7.4.19 | **7.4.24** | STARTTLS MITM |
| `symfony/mime` | v7.4.19 | **7.4.24** | Email header injection |
| `symfony/routing` | v7.4.18 | **7.4.24** | Host placeholder / URL generator |

Advisory Laravel yang paling relevan:
- **High** — DoS via crafted JSON request body (< 13.38.0).
- **High** — Numeric validation exhaustion via extreme exponent (< 13.44.1).
- **Medium** — File validation bypass via empty input colliding with upload (< 13.43.0).
- **Medium** — Mass-assignment guard bypass via attribute normalization (< 13.43.0).
- **Medium** — XSS via unescaped Stringable pada Blade component attribute bag (< 13.43.0).
- **Medium** — Validation `exists` bypass pada MySQL/MariaDB (< 13.43.0).
- **Medium** — Temporary signed URL expiration bypass (< 13.41.0).
- **Medium** — IP spoofing via Host Header pada TrustProxies auto-detection (< 13.43.0).
- **Low** — Markdown secured encoding bypass saat view cached (< 13.43.0).

#### JavaScript (`npm audit --omit=dev`)
| Paket | Tingkat | Masalah | Perbaikan |
|---|---|---|---|
| `pdfjs-dist` | **High** | Eksekusi JavaScript saat membuka PDF berbahaya (GHSA-hq66-cqwq-w95j) | Upgrade ≥ 6.2.108 (tersedia 6.5.438) |
| `ws` | **High** | Memory exhaustion DoS via pong tak terbatas (GHSA-37g9-w4hg-h9qr) | Upgrade |
| `postcss-selector-parser` | Moderate | Quadratic complexity (GHSA-rj75-hqrm-r3gf) | Via update `@tailwindcss/typography` |
| `@tailwindcss/typography` | Moderate | Dependensi `postcss-selector-parser` | Upgrade 0.5.4+ |

**Perbaikan:**
```bash
composer update laravel/framework nesbot/carbon symfony/* guzzlehttp/* --with-all-dependencies
composer audit
npm install pdfjs-dist@latest ws@latest
npm audit --omit=dev
```
Setelah update: jalankan test suite dan `npm run build`, lalu uji ulang halaman PDF viewer.

**Prioritas:** Tinggi (terutama `pdfjs-dist` karena dipakai untuk menampilkan PDF eksternal).

---

### H4 — Verifikasi TLS Dimatikan pada Proxy PDF

**Lokasi:** `app/Modules/Content/Controllers/Public/PublicMediaController.php:254-259`
```php
$response = Http::timeout(60)
    ->withoutVerifying()
    ->withHeaders([...])
```

**Dampak:** penyerang di jalur jaringan (MITM) dapat mengganti PDF yang diambil dengan file berbahaya. Karena frontend memakai `pdfjs-dist` (H3), ini dapat berujung eksekusi JavaScript di browser staf/pengunjung. Cache lokal (`storage/app/library-pdf-cache`) juga dapat diracuni.

**Perbaikan:**
- Hapus `withoutVerifying()`.
- Allowlist host sumber (`drive.google.com`, domain SIMRS/flipbook resmi).
- Tambahkan `connectTimeout(5)`, batas ukuran respons (mis. 25 MB), dan validasi `Content-Type: application/pdf`.
- Jangan cache respons yang gagal validasi.

**Prioritas:** Tinggi.

---

### H5 — Data Pribadi Pendaftar Diklat Terbuka Lewat Nomor Registrasi

**Lokasi:** `app/Modules/Content/Controllers/Public/DiklatRegistrationController.php`
- Pembuatan nomor: **302–307** (`DKL-YYYYMMDD-` + 6 karakter acak)
- `success()`: **428–438**
- `downloadProof()`: **443–457**
- `track()`: **463–481**

**Bukti:**
```php
$registration = DiklatRegistration::with('program')
    ->where('registration_number', $registrationNumber)
    ->orWhere('access_token', $registrationNumber)
    ->firstOrFail();
```
Halaman sukses dan unduh PDF dapat diakses hanya dengan nomor registrasi, tanpa autentikasi.

**Dampak:** enumerasi nomor (2,1 miliar kombinasi per tanggal, tetapi tanpa rate limit dan prefix tanggal diketahui) dapat mengungkap nama, institusi, nomor HP, email, dan PDF bukti pendaftaran.

**Perbaikan:**
- Halaman `success`, `downloadProof`, dan `track` wajib memakai `access_token` (64 karakter) atau signed URL.
- Nomor registrasi hanya untuk admin.
- Tambahkan throttle pada `track` dan `statusByToken`.

**Prioritas:** Tinggi.

---

### H6 — Puluhan Controller Admin Tidak Memiliki Route (Regresi CMS / Dead Code)

**Lokasi:** `app/Modules/Content/routes.php:233-248` hanya mendaftarkan `posts` dan `banners`.

**Controller tanpa route (`route:list` tidak memuat `admin.*` terkait):**
- `AdminPageController`
- `AdminMediaController`
- `AdminDiklatProgramController`
- `AdminDiklatRegistrationController`
- `AdminDiklatDocumentationController`
- `AdminDiklatAttendanceController`
- `AdminSiPutriController`
- `AdminUpgDocumentController`
- `AdminZonaIntegritasController`
- `AdminFacilityController`
- `AdminOfferController`
- `AdminPpidRequestController`
- `AdminPpidDocumentController`
- `AdminQualityIndicatorController`
- `AdminDiklatGuidelineController`
- `AdminDocumentationController`

**Dampak:**
- Fitur admin (media, perpustakaan, diklat, PPID, zona integritas, UPG, fasilitas, penawaran) tidak dapat dikelola.
- Kode upload dan mutasi data tetap ada sebagai attack surface jika route dipulihkan tanpa validasi/otorisasi yang benar.
- Import tak terpakai dan view admin yang tidak terjangkau menambah beban pemeliharaan.

**Perbaikan:** putuskan per fitur:
1. Daftarkan route dengan `auth` + gate `can:*` yang tepat, atau
2. Hapus controller/view yang memang tidak dipakai.
Jangan membiarkan controller upload tanpa route dan tanpa validasi.

**Prioritas:** Tinggi (fungsional & struktural).

---

## 4. 🟡 Medium

| ID | Temuan | Lokasi | Perbaikan |
|---|---|---|---|
| M1 | Tidak ada CSP; `X-Frame-Options` hanya `SAMEORIGIN` sehingga halaman admin dapat di-iframe | `app/Http/Middleware/SecurityHeaders.php` | Perlindungan framing sudah ditegakkan (`DENY`/`frame-ancestors 'none'`). CSP lainnya masih `Report-Only` karena banyak skrip/handler inline; migrasikan dahulu sebelum enforcement penuh. |
| M2 | `TrustProxies` tidak dikonfigurasi → `isSecure()` salah di balik reverse proxy, HSTS tidak terkirim, `$request->ip()` tidak akurat | `config/trustedproxy.php` | Sudah dikonfigurasi melalui `TRUSTED_PROXIES`; production harus mengisi IP/CIDR proxy aktual, bukan `*`. |
| M3 | Stored XSS melalui konten CMS mentah `{!! ... !!}` | `app/Support/CmsHtmlSanitizer.php` dan render konten CMS | Sanitizer allowlist diterapkan saat penyimpanan dan render; perubahan mencakup data lama. |
| M4 | 16 FormRequest memakai `authorize(): true`; keamanan hanya bergantung pada route group | `app/Modules/*/Requests/*.php` | FormRequest admin terkait kini memeriksa permission fitur; request publik dan login tetap publik sesuai fungsi. |
| M5 | Password lemah; tanpa 2FA; tanpa reset password/verifikasi email | modul Identity dan `config/auth.php` | Password kuat, TOTP wajib enrol saat login admin berikutnya, kode pemulihan satu kali, dan reset aman anti-enumerasi sudah diterapkan. Verifikasi email belum diwajibkan. Perlu migrasi database dan SMTP production. |
| M6 | Route `storage.local` + `storage.local.upload` aktif (`serve => true`) — endpoint baca dan **PUT** untuk disk privat | `config/filesystems.php` | Route signed-file bawaan disk privat dinonaktifkan; akses privat dilakukan melalui controller berotorisasi. |
| M7 | Lampiran WBS/COI/UPG disimpan di disk `local` tetapi ditautkan `asset('storage/...')` tanpa signature → link rusak (403/404) di produksi | controller UPG dan PPID terkait | Lampiran baru privat dan disajikan petugas berizin; command migrasi aman tersedia untuk file lama. Jalankan hanya setelah backup production. |
| M8 | Tidak ada audit trail admin (siapa mengubah/menghapus apa) | middleware admin dan `admin_audit_logs` | Audit trail mencatat mutasi, percobaan login, dan hasil MFA tanpa menyimpan isi request. |
| M9 | Hardening session kurang | `.env.production.example` | Template production menetapkan enkripsi sesi, cookie secure, SameSite `strict`, dan masa berlaku 30 menit. |

### Status tindak lanjut Medium

Perbaikan kode M2–M9 telah diterapkan; M5 belum mewajibkan verifikasi email. M1 baru melindungi framing dan menjalankan kebijakan CSP penuh dalam mode pelaporan. Sebelum menyatakan seluruh temuan selesai, migrasikan skrip/handler inline dan aktifkan CSP enforcement, jalankan migrasi database di production, isi konfigurasi proxy, dan migrasikan berkas privat setelah backup.

---

## 5. 🔵 Low

| ID | Temuan | Lokasi | Perbaikan |
|---|---|---|---|
| L1 | `public/fonts-manifest.dev.json` terekspos | `public/` | File tidak ada di workspace; Apache/Nginx dan `.htaccess` kini menolak path tersebut untuk mencegah file tersisip saat deployment. |
| L2 | Tiket pelacakan dikirim via query GET → bocor ke access log/referrer | `PublicInformationController::trackComplaint` | Form dan pencarian memakai POST + CSRF; GET hanya menampilkan halaman dan mengabaikan parameter tiket. |
| L3 | Dua implementasi captcha berbeda (PNG GD dan SVG) | `Identity/Services/CaptchaService.php`, `Patient/Controllers/Public/PublicPatientController.php` | Pembuatan gambar dan validasi captcha kini memakai satu service bersama. |
| L4 | Path fallback `public_path(ltrim($url,'/'))` dapat traversal `../` (input admin) | `PublicMediaController::serveLocalPdf` | Sudah menolak traversal dan memverifikasi `realpath` berada di dalam root yang diizinkan; tes regresi traversal ditambahkan. |
| L5 | Open redirect melalui `embed_preview_url` (input admin) | `PublicSiPutriController::preview` | Host eksternal dibatasi pada HTTPS allowlist untuk preview dan tautan unduhan. |
| L6 | Tidak ada `/.well-known/security.txt` | `public/.well-known/security.txt` | Sudah ditambahkan dengan kontak email resmi; pastikan mailbox dipantau dan perbarui `Expires` secara berkala. |
| L7 | Test minim (5 file), tanpa CI | `tests/`, `.github/workflows/ci.yml` | Tes feature keamanan, upload, tracking, dan kontrol akses sudah ditambahkan; CI menjalankan tes regresi keamanan terpilih serta build frontend pada push dan pull request. |
| L8 | `LOG_LEVEL=debug` pada `.env` lokal | `.env:21` | Nilai debug dipertahankan hanya untuk lingkungan development; template production menggunakan `warning` dan README melarang penggunaan `.env` lokal di server. |

Validasi lokal: seluruh 38 tes keamanan terpilih lulus (283 assertions), build frontend lulus, dan `git diff --check` bersih. Suite penuh masih memiliki dua kegagalan lama saat merender halaman yang merujuk route yang tidak terdaftar (`aduan.upg.category` dan `siputri.index`); kegagalan tersebut tidak termasuk dalam tes terpilih CI dan belum diperbaiki dalam lingkup temuan Low.

---

## 6. Kualitas Kode & Struktur

### 6.1 File Terlalu Besar
Aturan 500 baris memang hanya berlaku untuk plugin `webapps/plugins/rstn`, tetapi ukuran berikut menandakan perlunya pemecahan:

| File | Baris |
|---|---:|
| `app/Modules/Content/Controllers/Public/PublicInformationController.php` | 997 |
| `app/Modules/Content/Controllers/Admin/AdminMediaController.php` | 912 |
| `app/Modules/Content/Controllers/Admin/AdminPageController.php` | 890 |
| `app/Models/Doctor.php` | 814 |
| `app/Modules/Medical/Services/DoctorService.php` | 648 |
| `app/Modules/Navigation/Controllers/AdminHospitalProfileController.php` | 648 |
| `app/Modules/Ppid/Controllers/PublicPpidController.php` | 596 |
| `app/Modules/Content/Controllers/Public/DiklatRegistrationController.php` | 576 |
| `app/Modules/Content/Controllers/Admin/AdminDiklatProgramController.php` | 573 |
| `app/Models/Service.php` | 558 |

Blade terbesar:
| File | Baris |
|---|---:|
| `resources/views/admin/navigation/about/index.blade.php` | 1812 |
| `resources/views/public/information/diklat-registration.blade.php` | 1438 |
| `resources/views/public/ppid/request-information.blade.php` | 1388 |
| `resources/views/admin/navigation/home-content/index.blade.php` | 1253 |
| `resources/views/public/ppid/request-objection.blade.php` | 1246 |
| `resources/views/public/medical/services/detail.blade.php` | 1158 |

### 6.2 Masalah Struktural
- **Logika di view:** `admin/navigation/about/index.blade.php` (1.812 baris) memuat pengolahan data yang seharusnya berada di controller/service.
- **God model:** `Doctor` dan `Service` mencampur relasi, format tampilan, dan aturan bisnis.
- **Duplikasi:** dua sistem captcha dan helper upload `storeAsWebp` yang tersebar di empat controller.
- **Konsistensi validasi:** campuran `mimes:` (mengandalkan nama/klien) dan `mimetypes:`; untuk file sensitif gunakan `mimetypes` + `extensions`.
- **Dead code:** controller tanpa route (H6), import tak terpakai, dan view admin yang tidak terjangkau.
- **Pemisahan modul** (`app/Modules/*` dengan Controller/Service/Repository/Request) sudah konsisten dan baik; pola ini dipertahankan saat memecah file besar.

### 6.3 Catatan Positif
- Semua query menggunakan Eloquent/parameter binding; `whereRaw` memakai placeholder — **tidak ditemukan SQL injection**.
- CSRF aktif (middleware web default) dan form memakai `@csrf`.
- Escaping `{{ }}` dipakai di mayoritas tempat; `{!! !!}` hanya untuk konten CMS.
- Password di-hash (cast `hashed`, bcrypt 12), `$hidden` benar, `session()->regenerate()` saat login, logout meng-invalidate sesi.
- Login admin memakai captcha dan captcha dihapus setelah dipakai (anti-replay).
- Route admin memakai `auth` + gate `can:*`; superadmin melalui `Gate::before`.
- `.gitignore` mengecualikan `.env`, `scratch`, `vendor`, `node_modules`; **tidak ada `.env` atau kredensial di history git**.
- `storage/` dan `database/` berada di luar `public/`; `.htaccess` `public/` menonaktifkan directory listing.

---

## 7. Checklist Deploy Produksi

### Wajib (blocker)
- [ ] Docroot web server = `public/` saja.
- [ ] Blokir `.env`, `.git`, `scratch/`, `storage/`, `database/` di Nginx/Apache.
- [ ] `.env` produksi: `APP_ENV=production`, `APP_DEBUG=false`, `LOG_LEVEL=warning`.
- [ ] Rotasi password database; hapus `scratch/` dari server.
- [ ] Perbaiki C1 (validasi upload + `.htaccess` uploads).
- [ ] Perbaiki C2 (batasi role superadmin).
- [ ] Perbaiki C3 (tiket WBS/COI + pelacakan dua faktor).
- [ ] `php artisan storage:link` (simpan hasil symlink di luar git).
- [ ] HTTPS aktif dan redirect HTTP → HTTPS.
- [ ] `composer install --no-dev --optimize-autoloader`.
- [ ] `npm ci && npm run build`.

### Sangat disarankan
- [ ] `composer update` untuk menutup 33 advisory; `npm audit fix` untuk `pdfjs-dist` dan `ws`.
- [ ] Rate limiting login dan seluruh form publik (H1).
- [ ] Validasi MIME upload PPID + pindahkan KTP ke disk privat (H2).
- [ ] Hapus `withoutVerifying()` pada proxy PDF (H4).
- [ ] Wajibkan `access_token` untuk halaman Diklat (H5).
- [ ] Konfigurasi `TrustProxies` (M2).
- [ ] Tambah CSP dan `frame-ancestors 'none'` (M1).
- [ ] Sanitasi konten CMS (M3).
- [ ] Aktifkan audit trail admin (M8).
- [ ] `php artisan config:cache route:cache view:cache`.
- [ ] Hapus `public/fonts-manifest.dev.json`.
- [ ] Backup database + uji restore sebelum go-live.

### Verifikasi pasca-deploy
- [ ] `composer audit` → 0 advisory.
- [ ] `npm audit --omit=dev` → 0 high/critical.
- [ ] `curl -I https://domain/.env` → 403/404.
- [ ] `curl -I https://domain/uploads/profile/test.php` → 403/404.
- [ ] `curl -I https://domain/storage/private-test.txt` → 403/404.
- [ ] Uji login 6x gagal → respons 429.
- [ ] Uji akses `admin.*` tanpa login → redirect `/admin/login`.
- [ ] Uji upload `shell.php` pada form profil → ditolak validasi.

---

## 8. Rencana Perbaikan Berurutan

| Fase | Item | Estimasi |
|---|---|---|
| 1 — Blocker | C1, C2, C3, C4, checklist deploy wajib | 1–2 hari |
| 2 — High | H1, H2, H3, H4, H5, H6 | 3–5 hari |
| 3 — Medium | M1–M9 | 1 minggu |
| 4 — Low & kualitas | L1–L8, pemecahan file >500 baris, test/CI | 1–2 minggu |

---

## 9. Lampiran — Ringkasan `composer audit`

```
Found 33 security vulnerability advisories affecting 7 packages.
laravel/framework        v13.33.0   2 high, 11 medium, 2 low
nesbot/carbon            3.14.0     2 medium
symfony/http-foundation  v7.4.19    5 advisory
symfony/http-kernel      v7.4.19    2 advisory
symfony/mailer           v7.4.19    2 advisory
symfony/mime             v7.4.19    1 medium
symfony/routing          v7.4.18    3 advisory
```

## 10. Lampiran — Ringkasan `npm audit --omit=dev`

```
info: 0 | low: 0 | moderate: 2 | high: 2 | critical: 0 | total: 4

@tailwindcss/typography   moderate
pdfjs-dist                high
postcss-selector-parser   moderate
ws                        high
```

---

**Catatan:** laporan ini tidak memuat nilai `APP_KEY`, password database, atau kredensial lain secara sengaja. Simpan file ini di tempat aman dan jangan commit ke repositori publik.
