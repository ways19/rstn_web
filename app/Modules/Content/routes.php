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

Route::get('/diklat/lacak', fn () => redirect()->route('information.diklat.track'));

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

        // Hero Slider Banner Beranda & Penawaran Brosur
        Route::middleware('can:manage_banners')->group(function () {
            Route::resource('banners', AdminBannerController::class);
            Route::resource('offers', AdminOfferController::class);
        });

        // Tarif Rawat Inap (Menu Pelayanan RS)
        Route::middleware('can:manage_inpatient_tariff')->group(function () {
            Route::get('inpatient-tariff', [AdminPageController::class, 'editInpatientTariff'])
                ->name('inpatient-tariff.index');
            Route::put('inpatient-tariff', [AdminPageController::class, 'updateInpatientTariff'])
                ->name('inpatient-tariff.update');
        });

        // Daftar Halaman & Tab Informasi Publik PPID (authorization dicek per tab di controller)
        Route::get('pages', [AdminPageController::class, 'index'])->name('pages.index');

        // Halaman & Media
        Route::middleware('can:manage_pages')->group(function () {
            Route::resource('pages', AdminPageController::class)->except(['index']);

            // Sub Halaman Media (Edukasi Kesehatan, Galeri, Perpustakaan)
            Route::prefix('media')->name('media.')->group(function () {
                // Edukasi Kesehatan
                Route::get('education', [AdminMediaController::class, 'education'])->name('education');
                Route::post('education', [AdminMediaController::class, 'updateEducation'])->name('education.update');

                // Galeri Foto & Video
                Route::get('gallery', [AdminMediaController::class, 'gallery'])->name('gallery');
                Route::post('gallery', [AdminMediaController::class, 'updateGallery'])->name('gallery.update');
                Route::post('gallery/photo', [AdminMediaController::class, 'storePhoto'])->name('gallery.photo.store');
                Route::put('gallery/photo/{index}', [AdminMediaController::class, 'updatePhoto'])->name('gallery.photo.update');
                Route::delete('gallery/photo/{index}', [AdminMediaController::class, 'deletePhoto'])->name('gallery.photo.destroy');
                Route::get('gallery/youtube-info', [AdminMediaController::class, 'youtubeInfo'])->name('gallery.youtube-info');
                Route::post('gallery/video', [AdminMediaController::class, 'storeVideo'])->name('gallery.video.store');
                Route::put('gallery/video/{index}', [AdminMediaController::class, 'updateVideo'])->name('gallery.video.update');
                Route::delete('gallery/video/{index}', [AdminMediaController::class, 'deleteVideo'])->name('gallery.video.destroy');

                // Perpustakaan
                Route::get('library', [AdminMediaController::class, 'library'])->name('library');
                Route::post('library', [AdminMediaController::class, 'updateLibrary'])->name('library.update');
                Route::post('library/book', [AdminMediaController::class, 'storeBook'])->name('library.book.store');
                Route::put('library/book/{index}', [AdminMediaController::class, 'updateBook'])->name('library.book.update');
                Route::delete('library/book/{index}', [AdminMediaController::class, 'deleteBook'])->name('library.book.destroy');
            });

            // Sertifikat akreditasi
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

            // Dokumen Unit Pengendalian Gratifikasi (UPG)
            Route::post(
                'pages/{page}/upg-documents',
                [AdminUpgDocumentController::class, 'store']
            )->name('pages.upg-documents.store');

            Route::put(
                'pages/{page}/upg-documents/{document}',
                [AdminUpgDocumentController::class, 'update']
            )->name('pages.upg-documents.update');

            Route::delete(
                'pages/{page}/upg-documents/{document}',
                [AdminUpgDocumentController::class, 'destroy']
            )->name('pages.upg-documents.destroy');

            // Berkas & Pedoman Diklat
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

            // Dokumentasi Diklat
            Route::post(
                'pages/{page}/diklat-documentations',
                [AdminDiklatDocumentationController::class, 'store']
            )->name('pages.diklat-documentations.store');

            Route::put(
                'pages/{page}/diklat-documentations/{documentation}',
                [AdminDiklatDocumentationController::class, 'update']
            )->name('pages.diklat-documentations.update');

            Route::delete(
                'pages/{page}/diklat-documentations/{documentation}',
                [AdminDiklatDocumentationController::class, 'destroy']
            )->name('pages.diklat-documentations.destroy');

            Route::get(
                'pages/{page}/diklat-documentations/{documentation}/edit',
                [AdminDiklatDocumentationController::class, 'edit']
            )->name('pages.diklat-documentations.edit');

            // CRUD Fasilitas Diklat
            Route::post(
                'pages/{page}/facilities',
                [AdminFacilityController::class, 'store']
            )->name('pages.facilities.store');

            Route::put(
                'pages/{page}/facilities/{facility}',
                [AdminFacilityController::class, 'update']
            )->name('pages.facilities.update');

            Route::delete(
                'pages/{page}/facilities/{facility}',
                [AdminFacilityController::class, 'destroy']
            )->name('pages.facilities.destroy');

            Route::get(
                'pages/{page}/facilities/{facility}/edit',
                [AdminFacilityController::class, 'edit']
            )->name('pages.facilities.edit');

            // CRUD Program Diklat (dikelola dari halaman Diklat)
            Route::post(
                'pages/{page}/diklat-programs',
                [AdminDiklatProgramController::class, 'store']
            )->name('pages.diklat-programs.store');

            Route::get(
                'pages/{page}/diklat-programs/{program}/edit',
                [AdminDiklatProgramController::class, 'edit']
            )->name('pages.diklat-programs.edit');

            Route::put(
                'pages/{page}/diklat-programs/{program}',
                [AdminDiklatProgramController::class, 'update']
            )->name('pages.diklat-programs.update');

            Route::delete(
                'pages/{page}/diklat-programs/{program}',
                [AdminDiklatProgramController::class, 'destroy']
            )->name('pages.diklat-programs.destroy');
        });

        /*
        |--------------------------------------------------------------------------
        | Admin Pendidikan & Pelatihan (Diklat): Pendaftaran & Absensi
        |--------------------------------------------------------------------------
        */
        // Pendaftaran Pendidikan
        Route::middleware('can:manage_diklat_education')->group(function () {
            Route::get(
                'diklat/pendaftaran-pendidikan',
                [AdminDiklatRegistrationController::class, 'index']
            )->name('diklat.registrations.education.index');

            Route::get(
                'diklat/pendaftaran-pendidikan/{registration}',
                [AdminDiklatRegistrationController::class, 'show']
            )->name('diklat.registrations.education.show');

            Route::match(
                ['post', 'put', 'patch'],
                'diklat/pendaftaran-pendidikan/{registration}',
                [AdminDiklatRegistrationController::class, 'update']
            )->name('diklat.registrations.education.update');

            Route::get(
                'diklat/pendaftaran-pendidikan/{registration}/surat-permohonan',
                [AdminDiklatRegistrationController::class, 'previewApplicationLetter']
            )->name('diklat.registrations.education.application-letter');
        });

        // Pendaftaran Pelatihan
        Route::middleware('can:manage_diklat_training')->group(function () {
            Route::get(
                'diklat/pendaftaran-pelatihan',
                [AdminDiklatRegistrationController::class, 'trainingIndex']
            )->name('diklat.registrations.training.index');

            Route::get(
                'diklat/pendaftaran-pelatihan/{registration}',
                [AdminDiklatRegistrationController::class, 'trainingShow']
            )->name('diklat.registrations.training.show');

            Route::put(
                'diklat/pendaftaran-pelatihan/{registration}',
                [AdminDiklatRegistrationController::class, 'trainingUpdate']
            )->name('diklat.registrations.training.update');

            Route::get(
                'diklat/pendaftaran-pelatihan/{registration}/bukti-pembayaran',
                [AdminDiklatRegistrationController::class, 'previewPaymentProof']
            )->name('diklat.registrations.training.payment-proof');
        });

        // Preview Dokumen Pendaftaran Diklat (bisa diakses oleh pendidikan maupun pelatihan)
        Route::get(
            'diklat/pendaftaran/{registration}/dokumen/{type}/{index?}',
            [AdminDiklatRegistrationController::class, 'previewDocument']
        )->name('diklat.registrations.document');

        // Rekap Absensi Pelatihan
        Route::middleware('can:manage_diklat_attendance')->group(function () {
            Route::get(
                'diklat/absensi',
                [AdminDiklatAttendanceController::class, 'index']
            )->name('diklat.attendances.index');

            Route::get(
                'diklat/absensi/{program}',
                [AdminDiklatAttendanceController::class, 'show']
            )->name('diklat.attendances.show');
        });

        /*
        |--------------------------------------------------------------------------
        | Admin Layanan PPID (Informasi Publik, Dokumen, Permohonan & Keberatan)
        |--------------------------------------------------------------------------
        */
        // Kelola Informasi Publik & Dokumen PPID
        Route::middleware('can:manage_ppid_public_info')->group(function () {
            Route::post(
                'pages/{page}/sections',
                [AdminPageController::class, 'storeSection']
            )->name('pages.sections.store');

            Route::post(
                'pages/{page}/information',
                [AdminPageController::class, 'storeInformation']
            )->name('pages.information.store');

            Route::post(
                'page-sections/reorder',
                [AdminPageSectionController::class, 'reorder']
            )->name('page-sections.reorder');

            Route::post(
                'page-sections/{pageSection}/documents/reorder',
                [AdminPageSectionController::class, 'reorderDocuments']
            )->name('page-sections.documents.reorder');

            Route::resource(
                'page-sections',
                AdminPageSectionController::class
            )->except(['index', 'show']);

            Route::resource(
                'ppid-documents',
                AdminPpidDocumentController::class
            );
        });

        // Permohonan Informasi PPID
        Route::middleware('can:manage_ppid_requests')->group(function () {
            Route::get(
                'ppid/permohonan',
                [
                    AdminPpidRequestController::class,
                    'index',
                ]
            )->name('ppid.requests.index');

            Route::get(
                'ppid/admin-permohonan',
                [
                    AdminPpidInformationController::class,
                    'index',
                ]
            )->name('ppid.information.index');

            Route::get(
                'ppid/permohonan/{ppidInformationRequest}',
                [
                    AdminPpidRequestController::class,
                    'show',
                ]
            )->name('ppid.requests.show');

            Route::get(
                'ppid/permohonan/{ppidInformationRequest}/dokumen-identitas',
                [
                    AdminPpidRequestController::class,
                    'previewIdentityDocument',
                ]
            )->name('ppid.requests.identity-document');

            Route::patch(
                'ppid/permohonan/{ppidInformationRequest}',
                [
                    AdminPpidRequestController::class,
                    'update',
                ]
            )->name('ppid.requests.update');
        });

        // Pengajuan Keberatan PPID
        Route::middleware('can:manage_ppid_objections')->group(function () {
            Route::get(
                'ppid/keberatan',
                [
                    AdminPpidObjectionController::class,
                    'index',
                ]
            )->name('ppid.objections.index');

            Route::get(
                'ppid/keberatan/{ppidObjection}',
                [
                    AdminPpidObjectionController::class,
                    'show',
                ]
            )->name('ppid.objections.show');

            Route::patch(
                'ppid/keberatan/{ppidObjection}',
                [
                    AdminPpidObjectionController::class,
                    'update',
                ]
            )->name('ppid.objections.update');
        });
    });

// Aduan
Route::get(
    '/aduan/pengaduan-online-pasien',
    [PublicInformationController::class, 'onlineComplaint']
)->name('aduan.pengaduan.online.pasien');

Route::post(
    '/aduan/pengaduan-online-pasien',
    [PublicPatientController::class, 'storeComplaint']
)->name('aduan.pengaduan.online.pasien');

Route::get(
    '/aduan/lapor-benturan-kepentingan',
    [PublicInformationController::class, 'conflictOfInterest']
)->name('aduan.lapor.benturan.kepentingan');

Route::post(
    '/aduan/lapor-benturan-kepentingan',
    [PublicInformationController::class, 'storeConflictOfInterest']
)->name('aduan.lapor.benturan.kepentingan.store');

Route::get(
    '/aduan/whistle-blowing-system-wbs',
    [PublicInformationController::class, 'whistleblowing']
)->name('aduan.whistle.blowing.system');

Route::post(
    '/aduan/whistle-blowing-system-wbs',
    [PublicInformationController::class, 'storeWhistleblowing']
)->name('aduan.whistle.blowing.system.store');

Route::get(
    '/aduan/unit-pengendalian-gratifikasi',
    [PublicUpgController::class, 'index']
)->name('aduan.upg');

Route::get(
    '/aduan/unit-pengendalian-gratifikasi/dokumen/{document}/preview',
    [PublicUpgController::class, 'previewDocument']
)->name('aduan.upg.document.preview');

Route::get(
    '/aduan/unit-pengendalian-gratifikasi/dokumen/{document}/download',
    [PublicUpgController::class, 'downloadDocument']
)->name('aduan.upg.document.download');

Route::post(
    '/aduan/unit-pengendalian-gratifikasi/lapor-penerimaan-gratifikasi',
    [PublicUpgController::class, 'storeGratificationReport']
)->name('aduan.upg.gratification.store');

Route::get(
    '/aduan/unit-pengendalian-gratifikasi/{slug}',
    [PublicUpgController::class, 'category']
)->name('aduan.upg.category');

Route::get('/aduan/saluran-kontak-pengaduan', function () {
    return redirect()->route('aduan.pengaduan.online.pasien');
})->name('aduan.saluran.kontak.pengaduan');

// Lacak Tiket Aduan Publik
Route::get(
    '/aduan/lacak',
    [PublicInformationController::class, 'trackComplaint']
)->name('aduan.lacak');

Route::get('/lacak-aduan', function () {
    return redirect()->route('aduan.lacak', request()->query());
});

// SI PUTRI (Portal Arsip Digital Publik)
Route::get('/si-putri', [PublicSiPutriController::class, 'index'])
    ->name('siputri.index');
Route::get('/si-putri/survei', [PublicSiPutriController::class, 'survey'])
    ->name('siputri.survey.index');
Route::post('/si-putri/survei', [PublicSiPutriController::class, 'storeSurvey'])
    ->name('siputri.survey.store');
Route::get('/si-putri/kategori/{categorySlug}', [PublicSiPutriController::class, 'category'])
    ->name('siputri.category');
Route::get('/si-putri/{archive}/baca', [PublicSiPutriController::class, 'preview'])
    ->name('siputri.preview');
Route::get('/si-putri/{archive}/unduh', [PublicSiPutriController::class, 'download'])
    ->name('siputri.download');

// SI PUTRI (CMS Admin)
Route::prefix('admin')->middleware(['auth', 'can:manage_siputri'])->name('admin.')->group(function () {
    Route::get('si-putri', [AdminSiPutriController::class, 'index'])->name('siputri.index');
    Route::get('si-putri/create', [AdminSiPutriController::class, 'create'])->name('siputri.create');
    Route::post('si-putri', [AdminSiPutriController::class, 'store'])->name('siputri.store');
    Route::post('si-putri/settings', [AdminSiPutriController::class, 'updateSettings'])->name('siputri.settings.update');
    Route::delete('si-putri/surveys/{survey}', [AdminSiPutriController::class, 'destroySurvey'])->name('siputri.surveys.destroy');
    Route::get('si-putri/{archive}/edit', [AdminSiPutriController::class, 'edit'])->name('siputri.edit');
    Route::put('si-putri/{archive}', [AdminSiPutriController::class, 'update'])->name('siputri.update');
    Route::delete('si-putri/{archive}', [AdminSiPutriController::class, 'destroy'])->name('siputri.destroy');
});

Route::prefix('admin')
    ->middleware(['auth', 'can:manage_settings'])
    ->name('admin.')
    ->group(function () {
        Route::get(
            'zona-integritas',
            [AdminZonaIntegritasController::class, 'edit']
        )->name('zona-integritas.edit');

        Route::put(
            'zona-integritas',
            [AdminZonaIntegritasController::class, 'update']
        )->name('zona-integritas.update');
    });
