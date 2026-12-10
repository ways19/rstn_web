<?php

use App\Modules\Content\Controllers\Admin\AdminBannerController;
use App\Modules\Content\Controllers\Admin\AdminDiklatAttendanceController;
use App\Modules\Content\Controllers\Admin\AdminDiklatDocumentationController;
use App\Modules\Content\Controllers\Admin\AdminDiklatProgramController;
use App\Modules\Content\Controllers\Admin\AdminDiklatRegistrationController;
use App\Modules\Content\Controllers\Admin\AdminFacilityController;
use App\Modules\Content\Controllers\Admin\AdminMediaController;
use App\Modules\Content\Controllers\Admin\AdminOfferController;
use App\Modules\Content\Controllers\Admin\AdminPageController;
use App\Modules\Content\Controllers\Admin\AdminPageSectionController;
use App\Modules\Content\Controllers\Admin\AdminPostController;
use App\Modules\Content\Controllers\Admin\AdminPpidDocumentController;
use App\Modules\Content\Controllers\Admin\AdminSiPutriController;
use App\Modules\Content\Controllers\Admin\AdminUpgDocumentController;
use App\Modules\Content\Controllers\Admin\AdminZonaIntegritasController;
use App\Modules\Content\Controllers\Public\DiklatAttendanceController;
use App\Modules\Content\Controllers\Public\DiklatRegistrationController;
use App\Modules\Content\Controllers\Public\PublicInformationController;
use App\Modules\Content\Controllers\Public\PublicMediaController;
use App\Modules\Content\Controllers\Public\PublicOfferController;
use App\Modules\Content\Controllers\Public\PublicPostController;
use App\Modules\Content\Controllers\Public\PublicSiPutriController;
use App\Modules\Content\Controllers\Public\PublicUpgController;
use App\Modules\Patient\Controllers\Public\PublicPatientController;
use App\Modules\Ppid\Controllers\Admin\AdminPpidInformationController;
use App\Modules\Ppid\Controllers\Admin\AdminPpidObjectionController;
use App\Modules\Ppid\Controllers\Admin\AdminPpidRequestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Module Routes: Content (Berita, Edukasi PKRS, Hero Banners)
|--------------------------------------------------------------------------
*/

// Halaman Dinamis CMS (dibuat lewat Daftar Halaman)
Route::get('/halaman/{slug}', [PublicInformationController::class, 'showPage'])
    ->name('pages.show');

// Penawaran & Brosur Promo
Route::get('/penawaran', [PublicOfferController::class, 'index'])
    ->name('offers.index');

Route::get('/penawaran/{slug}', [PublicOfferController::class, 'show'])
    ->name('offers.show');

// Berita & Media Publik
Route::get('/berita', [PublicPostController::class, 'news'])
    ->name('news');

Route::get('/berita/{slug}', [PublicPostController::class, 'newsDetail'])
    ->name('news.detail');

Route::get('/edukasi-kesehatan/{slug}', [PublicMediaController::class, 'educationDetail'])
    ->name('education.detail');

Route::get('/media/edukasi-kesehatan', [PublicMediaController::class, 'education'])
    ->name('media.education');

Route::get('/media/edukasi-kesehatan/{slug}', [PublicMediaController::class, 'educationDetail'])
    ->name('media.education.detail');

Route::get('/media/galeri', [PublicMediaController::class, 'gallery'])
    ->name('media.gallery');

Route::get('/media/perpustakaan', [PublicMediaController::class, 'library'])
    ->name('media.library');

Route::get('/media/perpustakaan/baca/{index}', [PublicMediaController::class, 'libraryPdfProxy'])
    ->whereNumber('index')
    ->name('media.library.pdf');

Route::get(
    '/rujukan-gawat-darurat',
    [PublicInformationController::class, 'emergencyReferral']
)->name('information.emergency-referral');

Route::get(
    '/alur-pendaftaran',
    [PublicInformationController::class, 'registrationFlow']
)->name('information.registration-flow');

Route::get(
    '/tata-tertib-jam-berkunjung',
    [PublicInformationController::class, 'visitingRules']
)->name('information.visiting-rules');

Route::get(
    '/tarif-rawat-inap',
    [PublicInformationController::class, 'inpatientTariff']
)->name('information.inpatient-tariff');

Route::get(
    '/faq',
    [PublicInformationController::class, 'faq']
)->name('information.faq');

Route::get(
    '/zona-integritas',
    [PublicInformationController::class, 'zonaIntegritas']
)->name('information.zona-integritas');

Route::get(
    '/indikator-mutu',
    [PublicInformationController::class, 'qualityIndicators']
)->name('information.quality-indicators');

Route::get(
    '/indikator-mutu/{slug}',
    [PublicInformationController::class, 'qualityIndicatorDetail']
)->name('information.quality-indicators.detail');

// Halaman utama Diklat
Route::get(
    '/diklat',
    [PublicInformationController::class, 'training']
)->name('information.training');

// Detail program Pelatihan
Route::get(
    '/diklat/detail/{program}',
    [PublicInformationController::class, 'trainingDetail']
)->name('information.diklat.detail');

// Pratinjau Brosur Pelatihan (PDF Viewer / On-the-fly Image-to-PDF)
Route::get(
    '/diklat/brosur/{program}',
    [PublicInformationController::class, 'trainingBrochure']
)->name('information.diklat.brochure');

/*
|--------------------------------------------------------------------------
| Absensi Diklat - Publik
|--------------------------------------------------------------------------
*/

// Menampilkan formulir absensi peserta
Route::get(
    '/diklat/absensi/{program}',
    [DiklatAttendanceController::class, 'create']
)->name('information.diklat.attendance.create');

// Menyimpan absensi peserta
Route::post(
    '/diklat/absensi/{program}',
    [DiklatAttendanceController::class, 'store']
)->name('information.diklat.attendance.store');

/*
|--------------------------------------------------------------------------
| Pendaftaran Diklat - Publik
|--------------------------------------------------------------------------
*/

// Form pendaftaran
Route::get(
    '/diklat/pendaftaran/{program}',
    [DiklatRegistrationController::class, 'create']
)->name('information.diklat.registration.create');

// Simpan pendaftaran
Route::post(
    '/diklat/pendaftaran/{program}',
    [DiklatRegistrationController::class, 'store']
)->name('information.diklat.registration.store');

// Halaman Sukses Pendaftaran (Tanda Terima & Unduh Bukti PDF)
Route::get(
    '/diklat/pendaftaran/sukses/{registrationNumber}',
    [DiklatRegistrationController::class, 'success']
)->name('information.diklat.registration.success');

// Unduh Bukti Lembar Registrasi Diklat (PDF)
Route::get(
    '/diklat/pendaftaran/bukti/{registrationNumber}',
    [DiklatRegistrationController::class, 'downloadProof']
)->name('information.diklat.registration.proof');

// Lacak Pendaftaran Diklat (Pelacakan Tiket & Timeline Status)
Route::get(
    '/informasi/diklat/lacak',
    [DiklatRegistrationController::class, 'track']
)->name('information.diklat.track');

Route::post(
    '/informasi/diklat/lacak',
    [DiklatRegistrationController::class, 'track']
)->name('information.diklat.track.search');

Route::get('/diklat/lacak', fn() => redirect()->route('information.diklat.track'));

// Lihat status pendaftaran berdasarkan token
Route::get(
    '/diklat/pendaftaran/status/{token}',
    [DiklatRegistrationController::class, 'statusByToken']
)->name('information.diklat.registration.status');

// Konfirmasi penyelesaian program
Route::post(
    '/diklat/pendaftaran/status/{token}/konfirmasi-selesai',
    [DiklatRegistrationController::class, 'confirmCompletion']
)->name('information.diklat.registration.confirm-completion');

// Pengalihan permanen /informasi-publik ke /tentang-kami
Route::redirect('/informasi-publik', '/tentang-kami', 301)->name('information.public');

// Detail dokumentasi kegiatan
Route::get(
    '/informasi/dokumentasi/{documentation}',
    [PublicInformationController::class, 'documentationDetail']
)->name('information.documentation.detail');

// Halaman riwayat pendaftaran Diklat
Route::get(
    '/diklat/riwayat',
    [DiklatRegistrationController::class, 'history']
)->name('information.diklat.registration.history');

// Mengambil data pendaftaran berdasarkan token yang tersimpan di browser
Route::post(
    '/diklat/riwayat/cari',
    [DiklatRegistrationController::class, 'historyLookup']
)->name('information.diklat.registration.history.lookup');

/*
|--------------------------------------------------------------------------
| Admin CMS Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware('auth')
    ->name('admin.')
    ->group(function () {

        // Berita & Edukasi PKRS
        Route::middleware('can:manage_posts')->group(function () {
            Route::post('posts/header', [AdminPostController::class, 'updateHeader'])->name('posts.header.update');
            Route::resource('posts', AdminPostController::class);
        });

        // Hero Slider Banners Beranda
        Route::middleware('can:manage_banners')->group(function () {
            Route::resource('banners', AdminBannerController::class);
        });
    });
