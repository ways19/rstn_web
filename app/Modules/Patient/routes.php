<?php

use App\Modules\Patient\Controllers\AdminComplaintController;
use App\Modules\Patient\Controllers\AdminConflictReportController;
use App\Modules\Patient\Controllers\AdminGratificationReportController;
use App\Modules\Patient\Controllers\AdminInquiryController;
use App\Modules\Patient\Controllers\AdminRegistrationController;
use App\Modules\Patient\Controllers\AdminWhistleblowingController;
use App\Modules\Patient\Controllers\Public\PublicPatientController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Module Routes: Patient (Pendaftaran Online & Aduan Masyarakat)
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/pendaftaran-online', [PublicPatientController::class, 'registration'])->name('registration');
Route::post('/pendaftaran-online', [PublicPatientController::class, 'storeRegistration'])
    ->middleware('throttle:public-uploads')
    ->name('registration.store');
Route::get('/kontak', [PublicPatientController::class, 'contact'])->name('contact');
Route::post('/kontak', [PublicPatientController::class, 'storeComplaint'])
    ->middleware('throttle:public-forms')
    ->name('complaint.store');
Route::get('/hubungi', [PublicPatientController::class, 'contact'])->name('tanya-admin');
Route::post('/hubungi', [PublicPatientController::class, 'storeInquiry'])
    ->middleware('throttle:public-forms')
    ->name('tanya-admin.store');
Route::get('/hubungi/captcha', [PublicPatientController::class, 'captchaImage'])
    ->middleware('throttle:captcha-refresh')
    ->name('tanya-admin.captcha');

// Admin CMS Routes
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    // Pendaftaran Pasien & Antrean Online
    Route::middleware('can:manage_registrations')->group(function () {
        Route::get('registrations', [AdminRegistrationController::class, 'index'])->name('registrations.index');
        Route::patch('registrations/{registration}/status', [AdminRegistrationController::class, 'updateStatus'])->name('registrations.status');
    });

    // Pengaduan Layanan Umum
    Route::middleware('can:manage_complaints')->group(function () {
        Route::get('complaints', [AdminComplaintController::class, 'index'])->name('complaints.index');
        Route::get('complaints/{complaint}', [AdminComplaintController::class, 'show'])->name('complaints.show');
        Route::post('complaints/{complaint}/reply', [AdminComplaintController::class, 'reply'])->name('complaints.reply');
        Route::delete('complaints/{complaint}', [AdminComplaintController::class, 'destroy'])->name('complaints.destroy');
        Route::get('complaints/{complaint}/preview', [AdminComplaintController::class, 'previewAttachment'])->name('complaints.preview');
        Route::get('complaints/{complaint}/download', [AdminComplaintController::class, 'downloadAttachment'])->name('complaints.download');
    });

    // Tanya Admin (Hubungi Kami)
    Route::middleware('can:manage_inquiries')->group(function () {
        Route::get('tanya-admin', [AdminInquiryController::class, 'index'])->name('inquiries.index');
        Route::get('tanya-admin/{inquiry}', [AdminInquiryController::class, 'show'])->name('inquiries.show');
        Route::match(['put', 'patch'], 'tanya-admin/{inquiry}', [AdminInquiryController::class, 'update'])->name('inquiries.update');
        Route::delete('tanya-admin/{inquiry}', [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');
    });

    // Laporan & Deklarasi Benturan Kepentingan (SPI)
    Route::middleware('can:manage_conflict_of_interest')->group(function () {
        Route::get('benturan-kepentingan', [AdminConflictReportController::class, 'index'])->name('conflict-reports.index');
        Route::get('benturan-kepentingan/{conflictReport}', [AdminConflictReportController::class, 'show'])->name('conflict-reports.show');
        Route::match(['put', 'patch'], 'benturan-kepentingan/{conflictReport}', [AdminConflictReportController::class, 'update'])->name('conflict-reports.update');
        Route::delete('benturan-kepentingan/{conflictReport}', [AdminConflictReportController::class, 'destroy'])->name('conflict-reports.destroy');
        Route::get('benturan-kepentingan/{conflictReport}/download', [AdminConflictReportController::class, 'downloadAttachment'])->name('conflict-reports.download');
    });

    // Whistleblowing System (WBS - SPI)
    Route::middleware('can:manage_wbs')->group(function () {
        Route::get('wbs-reports', [AdminWhistleblowingController::class, 'index'])->name('wbs-reports.index');
        Route::get('wbs-reports/{wbsReport}', [AdminWhistleblowingController::class, 'show'])->name('wbs-reports.show');
        Route::match(['put', 'patch'], 'wbs-reports/{wbsReport}', [AdminWhistleblowingController::class, 'update'])->name('wbs-reports.update');
        Route::delete('wbs-reports/{wbsReport}', [AdminWhistleblowingController::class, 'destroy'])->name('wbs-reports.destroy');
        Route::get('wbs-reports/{wbsReport}/download', [AdminWhistleblowingController::class, 'downloadAttachment'])->name('wbs-reports.download');
    });

    // Laporan Penerimaan Gratifikasi (UPG)
    Route::middleware('can:manage_gratification')->group(function () {
        Route::get('laporan-gratifikasi', [AdminGratificationReportController::class, 'index'])->name('gratification-reports.index');
        Route::get('laporan-gratifikasi/{gratificationReport}', [AdminGratificationReportController::class, 'show'])->name('gratification-reports.show');
        Route::match(['put', 'patch'], 'laporan-gratifikasi/{gratificationReport}', [AdminGratificationReportController::class, 'update'])->name('gratification-reports.update');
        Route::delete('laporan-gratifikasi/{gratificationReport}', [AdminGratificationReportController::class, 'destroy'])->name('gratification-reports.destroy');
        Route::get('laporan-gratifikasi/{gratificationReport}/preview', [AdminGratificationReportController::class, 'previewAttachment'])->name('gratification-reports.preview');
        Route::get('laporan-gratifikasi/{gratificationReport}/download', [AdminGratificationReportController::class, 'downloadAttachment'])->name('gratification-reports.download');
    });
});
