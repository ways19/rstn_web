<?php

namespace App\Modules\Content\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Modules\Content\Requests\BannerRequest;
use App\Modules\Content\Services\BannerService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminBannerController extends Controller
{
    public function __construct(
        protected BannerService $bannerService
    ) {}

    public function index()
    {
        return redirect()->route('admin.home-content.index', ['tab' => 'banners']);
    }

    public function create()
    {
        return view('admin.content.banners.create');
    }

    public function store(BannerRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        $imageSource = $request->input('image_source', 'upload');

        if ($imageSource === 'upload' && $request->hasFile('image_file')) {
            $data['image'] = $this->storeAsWebp($request->file('image_file'), 'banners');
        } elseif ($imageSource === 'url') {
            $rawUrl = $request->input('image_url') ?: $request->input('image');
            $data['image'] = Banner::formatImageUrl($rawUrl);
        } else {
            if ($request->hasFile('image_file')) {
                $data['image'] = $this->storeAsWebp($request->file('image_file'), 'banners');
            } else {
                $rawUrl = $request->input('image_url') ?: $request->input('image');
                $data['image'] = Banner::formatImageUrl($rawUrl);
            }
        }

        $this->bannerService->createBanner($data);

        return redirect()->route('admin.home-content.index', ['tab' => 'banners'])->with('success', 'Hero banner berhasil ditambahkan.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.content.banners.edit', compact('banner'));
    }

    public function update(BannerRequest $request, Banner $banner)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $currentRawImage = $banner->getRawOriginal('image');
        $imageSource = $request->input('image_source', 'upload');

        if ($imageSource === 'upload') {
            if ($request->hasFile('image_file')) {
                // Hapus berkas lama jika ada di storage publik lokal
                if ($currentRawImage && !str_starts_with($currentRawImage, 'http') && !str_starts_with($currentRawImage, '/') && Storage::disk('public')->exists($currentRawImage)) {
                    Storage::disk('public')->delete($currentRawImage);
                }
                $data['image'] = $this->storeAsWebp($request->file('image_file'), 'banners');
            } else {
                $data['image'] = $currentRawImage;
            }
        } elseif ($imageSource === 'url') {
            $rawUrl = $request->input('image_url') ?: $request->input('image');
            $newUrl = Banner::formatImageUrl($rawUrl);
            if ($newUrl && $currentRawImage && $newUrl !== $currentRawImage) {
                if (!str_starts_with($currentRawImage, 'http') && !str_starts_with($currentRawImage, '/') && Storage::disk('public')->exists($currentRawImage)) {
                    Storage::disk('public')->delete($currentRawImage);
                }
            }
            $data['image'] = $newUrl ?: $currentRawImage;
        } else {
            if ($request->hasFile('image_file')) {
                if ($currentRawImage && !str_starts_with($currentRawImage, 'http') && !str_starts_with($currentRawImage, '/') && Storage::disk('public')->exists($currentRawImage)) {
                    Storage::disk('public')->delete($currentRawImage);
                }
                $data['image'] = $this->storeAsWebp($request->file('image_file'), 'banners');
            } else {
                $data['image'] = $request->input('image_url') ?: $currentRawImage;
            }
        }

        $this->bannerService->updateBanner($banner, $data);

        return redirect()->route('admin.home-content.index', ['tab' => 'banners'])->with('success', 'Hero banner berhasil diperbarui.');
    }

    public function destroy(Banner $banner)
    {
        $currentRawImage = $banner->getRawOriginal('image');
        if ($currentRawImage && !str_starts_with($currentRawImage, 'http') && !str_starts_with($currentRawImage, '/') && Storage::disk('public')->exists($currentRawImage)) {
            Storage::disk('public')->delete($currentRawImage);
        }

        $this->bannerService->deleteBanner($banner);
        return redirect()->route('admin.home-content.index', ['tab' => 'banners'])->with('success', 'Hero banner berhasil dihapus.');
    }

    /**
     * Konversi dan simpan gambar sebagai file WebP terkompresi.
     */
    private function storeAsWebp(UploadedFile $file, string $directory = 'banners', int $maxWidth = 1920, int $quality = 85): string
    {
        $mime = $file->getMimeType();
        $extension = strtolower($file->getClientOriginalExtension());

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
