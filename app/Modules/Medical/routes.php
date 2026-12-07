<?php

use App\Modules\Medical\Controllers\AdminBedController;
use App\Modules\Medical\Controllers\AdminDoctorController;
use App\Modules\Medical\Controllers\AdminServiceController;
use App\Modules\Medical\Controllers\Public\PublicMedicalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Module Routes: Medical (Layanan, Dokter, Kamar Inap)
|--------------------------------------------------------------------------
*/

// Public Routes
Route::get('/jelajah', [PublicMedicalController::class, 'virtualTour'])->name('virtual-tour.index');
Route::get('/jelajah/ruangan/{slug}', [PublicMedicalController::class, 'virtualTourRoom'])->name('virtual-tour.room');
Route::get('/layanan', [PublicMedicalController::class, 'services'])->name('services');
Route::get('/layanan/{slug}', [PublicMedicalController::class, 'serviceDetail'])->name('services.detail');
Route::get('/dokter', [PublicMedicalController::class, 'doctors'])->name('doctors');
Route::get('/api/jadwal-dokter-simrs', [PublicMedicalController::class, 'apiSimrsSchedules'])->name('api.doctors.simrs');
Route::get('/api/ketersediaan-kamar', [PublicMedicalController::class, 'apiBedAvailability'])->name('api.beds.availability');
Route::get('/dokter/{identifier}', [PublicMedicalController::class, 'doctorDetail'])->name('doctors.detail');
// Ketersediaan Kamar / Tempat Tidur RS (Live SIMRS)
Route::get('ketersediaan-kamar', [PublicMedicalController::class, 'information'])->name('information');
Route::get('ketersediaan-kamar-inap', function () {
    return redirect()->route('information', [], 301);
});
Route::get('ketersediaan-tempat-tidur', function () {
    return redirect()->route('information', [], 301);
});
Route::get('informasi/ketersediaan-tempat-tidur', function () {
    return redirect()->route('information', [], 301);
});
Route::get('informasi/kamar', function () {
    return redirect()->route('information', [], 301);
});
Route::get('informasi', function () {
    return redirect()->route('information', [], 301);
});
Route::get('informasi/informasi-publik', function () {
    return redirect()->route('information', [], 301);
});

// Admin CMS Routes
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    // Ketersediaan Bed Kamar Inap
    Route::middleware('can:manage_beds')->group(function () {
        Route::get('beds', [AdminBedController::class, 'index'])->name('beds.index');
        Route::post('beds', [AdminBedController::class, 'update'])->name('beds.update');
    });

    // Master Layanan RS & Poliklinik
    Route::middleware('can:manage_services')->group(function () {
        Route::resource('services', AdminServiceController::class);
    });

    // Master Dokter & Jadwal Praktik
    Route::middleware('can:manage_doctors')->group(function () {
        Route::patch('doctors/{doctor}/toggle-status', [AdminDoctorController::class, 'toggleStatus'])->name('doctors.toggle-status');
        Route::post('doctors/sync-simrs', [AdminDoctorController::class, 'syncFromSimrs'])->name('doctors.sync-simrs');
        Route::post('specialities', [\App\Modules\Medical\Controllers\AdminSpecialityController::class, 'store'])->name('specialities.store');
        Route::resource('doctors', AdminDoctorController::class);
    });
});
