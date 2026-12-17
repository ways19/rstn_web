# Sistem Informasi Web Profil & CMS RSUD R.A.A. Tjokronegoro

Aplikasi Web Profil Resmi dan Panel Administrator (CMS) RSUD R.A.A. Tjokronegoro Kabupaten Purworejo yang dibangun menggunakan **Laravel 12**, **Tailwind CSS v4**, **Alpine.js**, dan **Arsitektur Modular**.

---

## 🚀 Fitur Utama

- **Web Profil Publik**:
  - Halaman Beranda interaktif dengan Hero Slider Banner dinamis.
  - Informasi Layanan Medis, Poliklinik, dan Fasilitas Unggulan.
  - Direktori Dokter Spesialis beserta Jadwal Praktik Poliklinik.
  - Berita, Pengumuman, dan Edukasi Kesehatan PKRS.
  - Pendaftaran Pasien & Antrean Online.
  - Layanan Kontak & Aduan Masyarakat Terintegrasi.
  - Dukungan Mode Gelap / Terang (*Dark/Light Mode Theme Toggle*).
  - Dynamic SEO (*sitemap.xml* & *robots.txt*).

- **Panel Administrator (AdminKit CMS)**:
  - Otentikasi aman dengan **GD Visual Captcha** (6 karakter kombinasi angka, huruf besar & kecil, refresh AJAX).
  - Manajemen Akun Petugas & Role-Based Access Control (RBAC).
  - Verifikasi Status Pendaftaran Pasien Online.
  - Tindak Lanjut & Balasan Aduan/Saran Pengunjung.
  - Manajemen Ketersediaan Bed Kamar Inap (Total, Terisi, Kosong).
  - Manajemen Modul Sistem & Pengaturan Menu Navigasi Dinamis.

---

## 🏗️ Struktur Arsitektur Modular

Aplikasi ini menggunakan pola **Modular Clean Architecture**:

```text
app/Modules/
├── Common/          # Shared Traits, Utilities, Base Classes
├── Content/         # Berita/Artikel PKRS, Banner Slider
├── Dashboard/       # Dashboard Utama CMS Admin
├── Identity/        # Auth, Captcha Service, RBAC (Users & Roles)
├── Medical/         # Layanan RS, Dokter, Jadwal, Bed/Kamar Inap
├── Navigation/      # Beranda, Profil RS, Menu Dinamis, Settings
└── Patient/         # Pendaftaran Online & Aduan Masyarakat
```

Setiap modul memiliki:
- `routes.php` (Auto-discovered oleh `routes/web.php`)
- `Controllers/` (Terpisah antara `Public/` dan `Admin/`)
- `Models/`, `Services/`, `Requests/`

---

## 💻 Panduan Instalasi untuk Anggota Tim

Ikuti langkah-langkah berikut setelah melakukan clone repository:

### 1. Clone Repository
```bash
git clone https://github.com/USERNAME/REPO_NAME.git
cd REPO_NAME
```

### 2. Install Dependensi PHP & JavaScript
```bash
composer install
npm install
```

### 3. Salin Konfigurasi Environment
```bash
cp .env.example .env
# Jika di Windows PowerShell:
copy .env.example .env
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Setup Database & Seeder
Secara default project menggunakan database SQLite yang praktis:
```bash
# Pastikan file database/database.sqlite tersedia (buat jika belum ada)
# Windows PowerShell:
if (!(Test-Path "database/database.sqlite")) { New-Item "database/database.sqlite" -ItemType File }

# Jalankan migrasi dan seeder awal
php artisan migrate --seed
```

### 6. Publikasi File Upload
Jalankan symlink storage agar gambar profil yang diunggah melalui CMS dapat diakses:
```bash
php artisan storage:link
```
Pastikan document root web server mengarah ke direktori `public/`. `.htaccess` pada `public/uploads/` hanya berlaku untuk Apache; pada Nginx, blokir eksekusi PHP di direktori tersebut secara eksplisit.

### 7. Keamanan Deployment Production

- Atur document root web server agar hanya mengarah ke direktori `public/` aplikasi. Jangan pernah menggunakan root proyek sebagai document root.
- Buat variabel environment production di server atau secret manager. Jangan unggah `.env` milik developer maupun file `.env.*` lainnya. `.env.production.example` berisi placeholder dan bukan konfigurasi siap pakai.
- Atur `APP_ENV=production`, `APP_DEBUG=false`, dan `LOG_LEVEL=warning`. Gunakan akun database unik dengan hak akses minimum yang dibutuhkan aplikasi.
- Deploy menggunakan artefak Git/CI yang sudah ditinjau atau daftar file yang diizinkan; jangan mengunggah seluruh direktori kerja. Kecualikan `.env*`, `.git/`, `scratch/`, `database/`, dan `public/fonts-manifest.dev.json`. `.gitignore` tidak melindungi unggahan FTP/SFTP manual.
- Workflow GitHub Actions di `.github/workflows/ci.yml` menjalankan tes regresi keamanan terpilih dan build frontend pada push serta pull request. Tinjau hasil CI sebelum membuat artefak deployment.
- Hapus `scratch/` beserta skrip ad-hoc dari server production. Salinan lokal boleh dipertahankan jika masih diperlukan, tetapi jangan diunggah.
- Simpan direktori `storage/` milik Laravel di luar web root. Symlink `public/storage` memang dapat diakses publik untuk file unggahan; pastikan isinya hanya file yang memang boleh diakses publik.
- Berkas identitas dan rekaman PPID baru disimpan pada disk privat. Setelah mencadangkan database dan berkas, tinjau rencana migrasi berkas lama dengan `php artisan ppid:secure-files`, lalu jalankan `php artisan ppid:secure-files --apply` untuk memindahkan berkas yang dirujuk database dan menghapus salinan publiknya.
- Lampiran laporan gratifikasi UPG disimpan privat dan hanya dapat diunduh petugas berizin. Setelah backup database dan berkas, jalankan `php artisan upg:secure-files` untuk dry-run lalu `php artisan upg:secure-files --apply` untuk memindahkan lampiran lama dari disk publik.
- Perubahan admin, unggahan, serta percobaan login dicatat pada tabel `admin_audit_logs` tanpa menyimpan isi request. Batasi akses database dan backup karena catatan mencakup identitas petugas, route, alamat IP, dan hasil tindakan.
- Isi `TRUSTED_PROXIES` hanya dengan IP/CIDR reverse proxy atau load balancer yang benar-benar berada di depan aplikasi, pisahkan dengan koma, dan jangan gunakan `*`. Kosongkan bila tidak ada proxy tepercaya. Jalankan ulang `php artisan config:cache` setelah mengubah nilai.
- Untuk sesi production, gunakan `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`, `SESSION_SAME_SITE=strict`, dan masa berlaku singkat melalui `SESSION_LIFETIME` (template menetapkan 30 menit). Pastikan pengguna tidak bergantung pada alur lintas situs sebelum menerapkan `strict`.
- Login administrator mewajibkan TOTP; akun lama akan diminta mendaftarkan aplikasi autentikator pada login berikutnya. Kode pemulihan hanya ditampilkan sekali. Setelah backup database, jalankan `php artisan migrate --force` saat deployment; pastikan `APP_KEY` production telah disetel karena secret TOTP dienkripsi, dan konfigurasikan SMTP untuk reset kata sandi. Formulir lupa kata sandi memberi respons generik untuk mencegah enumerasi alamat email.
- `X-Frame-Options: DENY` dan `frame-ancestors 'none'` aktif. Kebijakan CSP lengkap masih dalam mode `Content-Security-Policy-Report-Only` karena halaman saat ini memiliki banyak skrip/handler inline dan sumber pihak ketiga. Tinjau pelanggaran pada browser, migrasikan skrip ke file/nonce, lalu aktifkan CSP secara bertahap; jangan menambahkan `unsafe-inline` sebagai solusi permanen.
- Kontak pelaporan kerentanan tersedia pada `/.well-known/security.txt`. Pastikan mailbox yang tercantum dipantau oleh tim yang menangani keamanan dan perbarui `Expires` sebelum tanggal kedaluwarsa.
- Batasi `LIBRARY_PDF_ALLOWED_HOSTS` ke host HTTPS resmi yang dipakai dokumen perpustakaan. Daftar ini hanya menerima host, tanpa skema atau path; setelah mengubahnya, jalankan ulang `php artisan config:cache`.
- Tautan dokumen SI PUTRI hanya menerima HTTPS dan host dalam `SIPUTRI_PREVIEW_ALLOWED_HOSTS` (default: Google Drive/Docs). Tambahkan host hanya jika telah diverifikasi dan memang diperlukan.
- Rotasi password database production sebelum deployment jika pernah tersimpan di `.env`, skrip `scratch`, backup yang terekspos, atau artefak deployment. Mengganti template yang terlacak Git tidak menghapus nilai lama dari riwayat Git. Perbarui secret di server, pastikan aplikasi berhasil terhubung, lalu cabut password lama. Rotasi `APP_KEY` hanya jika pernah terekspos karena sesi dan data yang dienkripsi dengan key lama akan tidak berlaku.
- Pastikan server aktif hanya mengembalikan error—bukan isi file—untuk URL `/.env`, `/.git/config`, `/scratch/`, `/database/`, dan `/fonts-manifest.dev.json`. Pastikan unggahan publik tetap berfungsi.

Contoh konfigurasi Apache (sesuaikan path direktori):

```apache
DocumentRoot /var/www/rstn_profile/public
<Directory /var/www/rstn_profile>
    Require all denied
</Directory>
<Directory /var/www/rstn_profile/public>
    AllowOverride All
    Require all granted
</Directory>
<Directory /var/www/rstn_profile/public>
    <Files "fonts-manifest.dev.json">
        Require all denied
    </Files>
</Directory>
```

Contoh direktif Nginx untuk blok `server` situs (sesuaikan path direktori):

```nginx
root /var/www/rstn_profile/public;
location ~ /\.(?!well-known(?:/|$)) { deny all; }
location ~* ^/(?:scratch|database)(?:/|$) { deny all; }
location = /fonts-manifest.dev.json { deny all; }
```

Direktori `storage/` pada root proyek terlindungi karena berada di luar document root. Jangan blokir `/storage` di bawah `public/`, karena path tersebut merupakan symlink untuk file unggahan publik.

### 8. Jalankan Server Pengembangan
Buka 2 tab terminal:

**Terminal 1 (Backend Laravel):**
```bash
php artisan serve
```

**Terminal 2 (Vite Frontend):**
```bash
npm run dev
```

Aplikasi dapat diakses di: `http://localhost:8000` (atau `http://rstn_profile.test` jika menggunakan Laragon).

---

## 🔑 Akun Default Administrator

- **URL Login Admin**: `/admin/login` atau `/login`
- **Email**: `admin@rstjokronegoro.id`
- **Password**: `password`
- **Captcha**: Masukkan 6 karakter kode keamanan yang tampil pada layar.

---

## 🛠️ Stack Teknologi

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Blade Templating, Tailwind CSS v4, Alpine.js, Lucide Icons
- **Database**: SQLite (Development) / MySQL 8+ (Production)
- **Styling UI**: AdminKit & Modern Clean Medical Design
