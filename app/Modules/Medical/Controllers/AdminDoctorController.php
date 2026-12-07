<?php

namespace App\Modules\Medical\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Modules\Medical\Requests\DoctorRequest;
use App\Modules\Medical\Services\DoctorService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminDoctorController extends Controller
{
    public function __construct(
        protected DoctorService $doctorService
    ) {}

    public function index()
    {
        $doctors = $this->doctorService->getAllOrdered();
        return view('admin.medical.doctors.index', compact('doctors'));
    }

    public function create()
    {
        $specialities = \App\Models\Speciality::options();
        return view('admin.medical.doctors.create', compact('specialities'));
    }

    public function store(DoctorRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $photoSource = $request->input('photo_source', 'upload');

        if ($photoSource === 'upload' && $request->hasFile('photo_file')) {
            $data['photo'] = $this->storeAsWebp($request->file('photo_file'), 'doctors');
        } elseif ($photoSource === 'url') {
            $rawUrl = $request->input('photo_url') ?: $request->input('photo');
            $data['photo'] = Doctor::formatPhotoUrl($rawUrl);
        } else {
            // Jika upload dipilih tapi tidak ada file yang dipilih, fallback ke photo_url / photo jika ada
            $rawUrl = $request->input('photo_url') ?: $request->input('photo');
            $data['photo'] = Doctor::formatPhotoUrl($rawUrl);
        }

        $this->doctorService->createDoctor($data);

        return redirect()->route('admin.doctors.index')->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function edit(Doctor $doctor)
    {
        $specialities = \App\Models\Speciality::options();
        return view('admin.medical.doctors.edit', compact('doctor', 'specialities'));
    }

    public function update(DoctorRequest $request, Doctor $doctor)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $currentRawPhoto = $doctor->getRawOriginal('photo');
        $photoSource = $request->input('photo_source', 'upload');

        if ($photoSource === 'upload') {
            if ($request->hasFile('photo_file')) {
                // Hapus berkas foto lokal lama jika ada di storage
                if ($currentRawPhoto && !str_starts_with($currentRawPhoto, 'http') && !str_starts_with($currentRawPhoto, '/') && Storage::disk('public')->exists($currentRawPhoto)) {
                    Storage::disk('public')->delete($currentRawPhoto);
                }
                $data['photo'] = $this->storeAsWebp($request->file('photo_file'), 'doctors');
            } else {
                // Tetap gunakan foto yang lama
                $data['photo'] = $currentRawPhoto;
            }
        } elseif ($photoSource === 'url') {
            $rawUrl = $request->input('photo_url') ?: $request->input('photo');
            $newUrl = Doctor::formatPhotoUrl($rawUrl);
            if ($newUrl && $currentRawPhoto && $newUrl !== $currentRawPhoto) {
                // Jika beralih ke URL dan foto lama adalah file lokal, bersihkan file lama
                if (!str_starts_with($currentRawPhoto, 'http') && !str_starts_with($currentRawPhoto, '/') && Storage::disk('public')->exists($currentRawPhoto)) {
                    Storage::disk('public')->delete($currentRawPhoto);
                }
            }
            $data['photo'] = $newUrl ?: $currentRawPhoto;
        }

        $this->doctorService->updateDoctor($doctor, $data);

        return redirect()->route('admin.doctors.index')->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Doctor $doctor)
    {
        $currentRawPhoto = $doctor->getRawOriginal('photo');
        if ($currentRawPhoto && !str_starts_with($currentRawPhoto, 'http') && !str_starts_with($currentRawPhoto, '/') && Storage::disk('public')->exists($currentRawPhoto)) {
            Storage::disk('public')->delete($currentRawPhoto);
        }

        $this->doctorService->deleteDoctor($doctor);
        return redirect()->route('admin.doctors.index')->with('success', 'Data dokter berhasil dihapus.');
    }

    /**
     * Ubah status ketersediaan dokter dengan cepat (Tersedia / Tidak Tersedia).
     */
    public function toggleStatus(Doctor $doctor)
    {
        $newStatus = ! $doctor->is_active;
        $doctor->update(['is_active' => $newStatus]);

        $label = $newStatus ? 'Tersedia' : 'Tidak Tersedia';
        return redirect()->back()->with('success', "Status pelayanan {$doctor->name} berhasil diubah menjadi {$label}.");
    }

    /**
     * Sinkronkan daftar dokter dari SIMRS ke CMS.
     */
    public function syncFromSimrs()
    {
        try {
            $result = $this->doctorService->syncDoctorsFromSimrs(7);
            
            $msg = $result['added_count'] > 0
                ? "Sinkronisasi berhasil! {$result['added_count']} dokter baru ditambahkan & {$result['existing_count']} jadwal diperbarui dari SIMRS."
                : "Sinkronisasi berhasil! {$result['existing_count']} jadwal dokter telah diperbarui dari SIMRS.";
            
            return redirect()->route('admin.doctors.index')->with('success', $msg);
        } catch (\Throwable $e) {
            return redirect()->route('admin.doctors.index')->with('error', 'Gagal menyinkronkan data dari SIMRS: ' . $e->getMessage());
        }
    }

    /**
     * Simpan gambar foto dokter yang diunggah dan konversi otomatis ke format WebP
     * dengan resolusi proporsional dan kompresi optimal agar tajam dan hemat storage hosting.
     */
    private function storeAsWebp(UploadedFile $file, string $directory = 'doctors', int $maxWidth = 1200, int $quality = 85): string
    {
        $mime = $file->getMimeType();
        $extension = strtolower($file->getClientOriginalExtension());

        // Jika fungsi imagewebp tidak tersedia, simpan file asli
        if (! function_exists('imagewebp')) {
            return $file->store($directory, 'public');
        }

        $sourcePath = $file->getRealPath();
        $image = match (true) {
            in_array($mime, ['image/jpeg', 'image/jpg', 'image/pjpeg']) || in_array($extension, ['jpg', 'jpeg']) => @imagecreatefromjpeg($sourcePath),
            in_array($mime, ['image/png', 'image/x-png']) || $extension === 'png' => @imagecreatefrompng($sourcePath),
            $mime === 'image/webp' || $extension === 'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : null,
            default => null,
        };

        if (! $image) {
            return $file->store($directory, 'public');
        }

        $origWidth = imagesx($image);
        $origHeight = imagesy($image);

        if ($origWidth > $maxWidth && $origWidth > 0 && $origHeight > 0) {
            $newWidth = $maxWidth;
            $newHeight = (int) round(($origHeight / $origWidth) * $newWidth);
            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
            imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
            imagedestroy($image);
            $image = $resized;
        } else {
            imagepalettetotruecolor($image);
            imagealphablending($image, false);
            imagesavealpha($image, true);
        }

        $filename = Str::random(40) . '.webp';
        $relativePath = trim($directory, '/') . '/' . $filename;
        $fullPath = Storage::disk('public')->path($relativePath);

        $dir = dirname($fullPath);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $saved = imagewebp($image, $fullPath, $quality);
        imagedestroy($image);

        if (! $saved) {
            return $file->store($directory, 'public');
        }

        return $relativePath;
    }
}
