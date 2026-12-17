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

Route::get('/lapor-benturan-kepentingan', [PublicInformationController::class, 'conflictOfInterest'])
    ->name('aduan.lapor.benturan.kepentingan');

Route::post('/lapor-benturan-kepentingan', [PublicInformationController::class, 'storeConflictOfInterest'])
    ->middleware('throttle:public-uploads')
    ->name('aduan.lapor.benturan.kepentingan.store');

Route::get('/whistle-blowing-system', [PublicInformationController::class, 'whistleblowing'])
    ->name('aduan.whistle.blowing.system');

Route::post('/whistle-blowing-system', [PublicInformationController::class, 'storeWhistleblowing'])
    ->middleware('throttle:public-uploads')
    ->name('aduan.whistle.blowing.system.store');

Route::get('/aduan/lacak', [PublicInformationController::class, 'trackComplaint'])
    ->middleware('throttle:public-lookups')
    ->name('aduan.lacak');

Route::post('/aduan/lacak', [PublicInformationController::class, 'trackComplaint'])
    ->middleware('throttle:public-lookups')
    ->name('aduan.lacak.search');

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
    ->middleware('throttle:public-lookups')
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
)->middleware('throttle:public-forms')
    ->name('information.diklat.attendance.store');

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
)->middleware('throttle:public-uploads')
    ->name('information.diklat.registration.store');

// Halaman Sukses Pendaftaran (Tanda Terima & Unduh Bukti PDF)
Route::get(
    '/diklat/pendaftaran/sukses/{token}',
    [DiklatRegistrationController::class, 'success']
)->middleware('throttle:public-lookups')
    ->name('information.diklat.registration.success');

// Unduh Bukti Lembar Registrasi Diklat (PDF)
Route::get(
    '/diklat/pendaftaran/bukti/{token}',
    [DiklatRegistrationController::class, 'downloadProof']
)->middleware('throttle:public-lookups')
    ->name('information.diklat.registration.proof');

// Lacak Pendaftaran Diklat (Pelacakan Tiket & Timeline Status)
Route::get(
    '/informasi/diklat/lacak',
    [DiklatRegistrationController::class, 'track']
)->middleware('throttle:public-lookups')
    ->name('information.diklat.track');

Route::post(
    '/informasi/diklat/lacak',
    [DiklatRegistrationController::class, 'track']
)->middleware('throttle:public-lookups')
    ->name('information.diklat.track.search');

Route::get('/diklat/lacak', fn() => redirect()->route('information.diklat.track'));

// Lihat status pendaftaran berdasarkan token
Route::get(
    '/diklat/pendaftaran/status/{token}',
    [DiklatRegistrationController::class, 'statusByToken']
)->middleware('throttle:public-lookups')
    ->name('information.diklat.registration.status');

// Konfirmasi penyelesaian program
Route::post(
    '/diklat/pendaftaran/status/{token}/konfirmasi-selesai',
    [DiklatRegistrationController::class, 'confirmCompletion']
)->middleware('throttle:public-lookups')
    ->name('information.diklat.registration.confirm-completion');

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
)->middleware('throttle:public-lookups')
    ->name('information.diklat.registration.history.lookup');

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
            Route::resource('offers', AdminOfferController::class)->except(['show']);
        });

        Route::get('pages', [AdminPageController::class, 'index'])
            ->middleware('can:access_page_index')
            ->name('pages.index');

        Route::middleware('can:manage_pages')->group(function () {
            Route::resource('pages', AdminPageController::class)->except(['show', 'index']);
            Route::resource('page-sections', AdminPageSectionController::class)->except(['show']);

            Route::post('pages/{page}/sections', [AdminPageController::class, 'storeSection'])
                ->name('pages.sections.store');
            Route::post('pages/{page}/information', [AdminPageController::class, 'storeInformation'])
                ->name('pages.information.store');

            Route::post('page-sections/reorder', [AdminPageSectionController::class, 'reorder'])
                ->name('page-sections.reorder');
            Route::post(
                'page-sections/{pageSection}/documents/reorder',
                [AdminPageSectionController::class, 'reorderDocuments']
            )->name('page-sections.documents.reorder');

            Route::post(
                'pages/{page}/accreditation-certificates',
                [AdminPageController::class, 'storeAccreditationCertificate']
            )->name('pages.accreditation-certificates.store');
            Route::put(
                'pages/{page}/accreditation-certificates/{certificate}',
                [AdminPageController::class, 'updateAccreditationCertificate']
            )->name('pages.accreditation-certificates.update');
            Route::delete(
                'pages/{page}/accreditation-certificates/{certificate}',
                [AdminPageController::class, 'destroyAccreditationCertificate']
            )->name('pages.accreditation-certificates.destroy');

            Route::post(
                'pages/{page}/diklat-guidelines',
                [AdminPageController::class, 'storeDiklatGuideline']
            )->name('pages.diklat-guidelines.store');
            Route::put(
                'pages/{page}/diklat-guidelines/{guideline}',
                [AdminPageController::class, 'updateDiklatGuideline']
            )->name('pages.diklat-guidelines.update');
            Route::delete(
                'pages/{page}/diklat-guidelines/{guideline}',
                [AdminPageController::class, 'destroyDiklatGuideline']
            )->name('pages.diklat-guidelines.destroy');

            Route::post(
                'pages/{page}/diklat-documentations',
                [AdminDiklatDocumentationController::class, 'store']
            )->middleware('can:manage_diklat_training')
                ->name('pages.diklat-documentations.store');
            Route::get(
                'pages/{page}/diklat-documentations/{documentation}/edit',
                [AdminDiklatDocumentationController::class, 'edit']
            )->middleware('can:manage_diklat_training')
                ->name('pages.diklat-documentations.edit');
            Route::put(
                'pages/{page}/diklat-documentations/{documentation}',
                [AdminDiklatDocumentationController::class, 'update']
            )->middleware('can:manage_diklat_training')
                ->name('pages.diklat-documentations.update');
            Route::delete(
                'pages/{page}/diklat-documentations/{documentation}',
                [AdminDiklatDocumentationController::class, 'destroy']
            )->middleware('can:manage_diklat_training')
                ->name('pages.diklat-documentations.destroy');

            Route::post(
                'pages/{page}/diklat-programs',
                [AdminDiklatProgramController::class, 'store']
            )->middleware('can:manage_diklat_programs')
                ->name('pages.diklat-programs.store');
            Route::get(
                'pages/{page}/diklat-programs/{program}/edit',
                [AdminDiklatProgramController::class, 'edit']
            )->middleware('can:manage_diklat_programs')
                ->name('pages.diklat-programs.edit');
            Route::put(
                'pages/{page}/diklat-programs/{program}',
                [AdminDiklatProgramController::class, 'update']
            )->middleware('can:manage_diklat_programs')
                ->name('pages.diklat-programs.update');
            Route::delete(
                'pages/{page}/diklat-programs/{program}',
                [AdminDiklatProgramController::class, 'destroy']
            )->middleware('can:manage_diklat_programs')
                ->name('pages.diklat-programs.destroy');

            Route::post('pages/{page}/facilities', [AdminFacilityController::class, 'store'])
                ->middleware('can:manage_services')
                ->name('pages.facilities.store');
            Route::get(
                'pages/{page}/facilities/{facility}/edit',
                [AdminFacilityController::class, 'edit']
            )->middleware('can:manage_services')
                ->name('pages.facilities.edit');
            Route::put(
                'pages/{page}/facilities/{facility}',
                [AdminFacilityController::class, 'update']
            )->middleware('can:manage_services')
                ->name('pages.facilities.update');
            Route::delete(
                'pages/{page}/facilities/{facility}',
                [AdminFacilityController::class, 'destroy']
            )->middleware('can:manage_services')
                ->name('pages.facilities.destroy');

            Route::post('pages/{page}/upg-documents', [AdminUpgDocumentController::class, 'store'])
                ->middleware('can:manage_gratification')
                ->name('pages.upg-documents.store');
            Route::put(
                'pages/{page}/upg-documents/{document}',
                [AdminUpgDocumentController::class, 'update']
            )->middleware('can:manage_gratification')
                ->name('pages.upg-documents.update');
            Route::delete(
                'pages/{page}/upg-documents/{document}',
                [AdminUpgDocumentController::class, 'destroy']
            )->middleware('can:manage_gratification')
                ->name('pages.upg-documents.destroy');

            Route::post(
                'media/education',
                [AdminMediaController::class, 'updateEducation']
            )->name('media.education.update');
            Route::get('media/education', [AdminMediaController::class, 'education'])
                ->name('media.education');

            Route::get('media/gallery', [AdminMediaController::class, 'gallery'])
                ->name('media.gallery');
            Route::post('media/gallery', [AdminMediaController::class, 'updateGallery'])
                ->name('media.gallery.update');
            Route::get(
                'media/gallery/youtube-info',
                [AdminMediaController::class, 'youtubeInfo']
            )->name('media.gallery.youtube-info');
            Route::post('media/gallery/photos', [AdminMediaController::class, 'storePhoto'])
                ->name('media.gallery.photo.store');
            Route::put(
                'media/gallery/photos/{index}',
                [AdminMediaController::class, 'updatePhoto']
            )->name('media.gallery.photo.update');
            Route::delete(
                'media/gallery/photos/{index}',
                [AdminMediaController::class, 'deletePhoto']
            )->name('media.gallery.photo.destroy');
            Route::post('media/gallery/videos', [AdminMediaController::class, 'storeVideo'])
                ->name('media.gallery.video.store');
            Route::put(
                'media/gallery/videos/{index}',
                [AdminMediaController::class, 'updateVideo']
            )->name('media.gallery.video.update');
            Route::delete(
                'media/gallery/videos/{index}',
                [AdminMediaController::class, 'deleteVideo']
            )->name('media.gallery.video.destroy');

            Route::get('media/library', [AdminMediaController::class, 'library'])
                ->name('media.library');
            Route::post('media/library', [AdminMediaController::class, 'updateLibrary'])
                ->name('media.library.update');
            Route::post('media/library/books', [AdminMediaController::class, 'storeBook'])
                ->name('media.library.book.store');
            Route::put(
                'media/library/books/{index}',
                [AdminMediaController::class, 'updateBook']
            )->name('media.library.book.update');
            Route::delete(
                'media/library/books/{index}',
                [AdminMediaController::class, 'deleteBook']
            )->name('media.library.book.destroy');

        });

        Route::middleware('can:manage_ppid_public_info')->group(function () {
            Route::resource('ppid-documents', AdminPpidDocumentController::class)
                ->except(['show']);
        });

        Route::middleware('can:manage_inpatient_tariff')->group(function () {
            Route::get(
                'inpatient-tariff',
                [AdminPageController::class, 'editInpatientTariff']
            )->name('inpatient-tariff.index');
            Route::put(
                'inpatient-tariff',
                [AdminPageController::class, 'updateInpatientTariff']
            )->name('inpatient-tariff.update');
        });

        Route::middleware('can:manage_diklat_education')->group(function () {
            Route::get(
                'diklat/registrations/education',
                [AdminDiklatRegistrationController::class, 'index']
            )->name('diklat.registrations.education.index');
            Route::get(
                'diklat/registrations/education/{registration}',
                [AdminDiklatRegistrationController::class, 'show']
            )->name('diklat.registrations.education.show');
            Route::put(
                'diklat/registrations/education/{registration}',
                [AdminDiklatRegistrationController::class, 'update']
            )->name('diklat.registrations.education.update');
            Route::get(
                'diklat/registrations/{registration}/application-letter',
                [AdminDiklatRegistrationController::class, 'previewApplicationLetter']
            )->name('diklat.registrations.application-letter');
        });

        Route::middleware('can:manage_diklat_training')->group(function () {
            Route::get(
                'diklat/registrations/training',
                [AdminDiklatRegistrationController::class, 'trainingIndex']
            )->name('diklat.registrations.training.index');
            Route::get(
                'diklat/registrations/training/{registration}',
                [AdminDiklatRegistrationController::class, 'trainingShow']
            )->name('diklat.registrations.training.show');
            Route::put(
                'diklat/registrations/training/{registration}',
                [AdminDiklatRegistrationController::class, 'trainingUpdate']
            )->name('diklat.registrations.training.update');
            Route::get(
                'diklat/registrations/{registration}/payment-proof',
                [AdminDiklatRegistrationController::class, 'previewPaymentProof']
            )->name('diklat.registrations.training.payment-proof');
        });

        Route::middleware('can:manage_diklat_programs')->group(function () {
            Route::get(
                'diklat/registrations/{registration}/documents/{type}/{index?}',
                [AdminDiklatRegistrationController::class, 'previewDocument']
            )->name('diklat.registrations.document');
        });

        Route::middleware('can:manage_diklat_attendance')->group(function () {
            Route::get(
                'diklat/attendances',
                [AdminDiklatAttendanceController::class, 'index']
            )->name('diklat.attendances.index');
            Route::get(
                'diklat/attendances/{program}',
                [AdminDiklatAttendanceController::class, 'show']
            )->name('diklat.attendances.show');
        });

        Route::middleware('can:manage_siputri')->group(function () {
            Route::get('siputri', [AdminSiPutriController::class, 'index'])
                ->name('siputri.index');
            Route::get('siputri/create', [AdminSiPutriController::class, 'create'])
                ->name('siputri.create');
            Route::post('siputri', [AdminSiPutriController::class, 'store'])
                ->name('siputri.store');
            Route::get('siputri/{archive}/edit', [AdminSiPutriController::class, 'edit'])
                ->name('siputri.edit');
            Route::put('siputri/{archive}', [AdminSiPutriController::class, 'update'])
                ->name('siputri.update');
            Route::delete('siputri/{archive}', [AdminSiPutriController::class, 'destroy'])
                ->name('siputri.destroy');
            Route::post('siputri/settings', [AdminSiPutriController::class, 'updateSettings'])
                ->name('siputri.settings.update');
            Route::delete(
                'siputri/surveys/{survey}',
                [AdminSiPutriController::class, 'destroySurvey']
            )->name('siputri.surveys.destroy');
        });

        Route::middleware('can:manage_settings')->group(function () {
            Route::get(
                'zona-integritas',
                [AdminZonaIntegritasController::class, 'edit']
            )->name('zona-integritas.edit');
            Route::put(
                'zona-integritas',
                [AdminZonaIntegritasController::class, 'update']
            )->name('zona-integritas.update');
        });
    });
