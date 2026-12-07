<?php

namespace App\Modules\Content\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Service;
use App\Modules\Medical\Services\ServiceService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminOfferController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.services.index', ['category' => 'penawaran'])->with('info', 'Pengelolaan Penawaran & Brosur Pelayanan telah disatukan di menu Layanan (Tab "Penawaran Terbaru"). Anda dapat mengaktifkan atau mengedit penawaran langsung pada layanan yang bersangkutan.');
    }

    public function create()
    {
        $availableServices = Service::where('is_active', true)
            ->whereNull('parent_id')
            ->orWhereNotNull('parent_id')
            ->orderBy('title')
            ->get(['id', 'title', 'category', 'tag', 'show_in_slider_penawaran']);

        return view('admin.content.offers.create', compact('availableServices'));
    }

    public function store(Request $request)
    {
        if ($request->filled('service_id')) {
            $service = Service::findOrFail($request->service_id);
            $service->update(['show_in_slider_penawaran' => true]);
            app(ServiceService::class)->syncOfferFromService($service);
            return redirect()->route('admin.offers.index')->with('success', "Layanan '{$service->title}' berhasil dihubungkan ke katalog penawaran.");
        }

        $request->validate([
            'title'       => 'required|string|max:255',
            'badge'       => 'nullable|string|max:100',
            'image_file'  => 'nullable|image|max:5120',
            'image_url'   => 'nullable|string|max:500',
            'excerpt'     => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'cta_text'    => 'nullable|string|max:100',
            'cta_url'     => 'nullable|string|max:500',
            'order'       => 'nullable|integer',
            'is_active'   => 'nullable|boolean',
        ]);

        $data = [
            'title'       => $request->input('title'),
            'badge'       => $request->input('badge'),
            'excerpt'     => $request->input('excerpt'),
            'description' => $request->input('description'),
            'cta_text'    => $request->input('cta_text') ?: 'Selengkapnya',
            'cta_url'     => $request->input('cta_url'),
            'order'       => (int) $request->input('order', 0),
            'is_active'   => $request->boolean('is_active', true),
        ];

        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeAsWebp($request->file('image_file'), 'offers');
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->input('image_url');
        } else {
            return back()->withErrors(['image_file' => 'Gambar brosur wajib diunggah atau isi URL gambar.'])->withInput();
        }

        Offer::create($data);

        return redirect()->route('admin.offers.index')->with('success', 'Penawaran brosur berhasil ditambahkan.');
    }

    public function edit(Offer $offer)
    {
        return view('admin.content.offers.edit', compact('offer'));
    }

    public function update(Request $request, Offer $offer)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'badge'       => 'nullable|string|max:100',
            'image_file'  => 'nullable|image|max:5120',
            'image_url'   => 'nullable|string|max:500',
            'excerpt'     => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'cta_text'    => 'nullable|string|max:100',
            'cta_url'     => 'nullable|string|max:500',
            'order'       => 'nullable|integer',
            'is_active'   => 'nullable|boolean',
        ]);

        $data = [
            'title'       => $request->input('title'),
            'badge'       => $request->input('badge'),
            'excerpt'     => $request->input('excerpt'),
            'description' => $request->input('description'),
            'cta_text'    => $request->input('cta_text') ?: 'Selengkapnya',
            'cta_url'     => $request->input('cta_url'),
            'order'       => (int) $request->input('order', 0),
            'is_active'   => $request->boolean('is_active'),
        ];

        $currentRawImage = $offer->getRawOriginal('image');

        if ($request->hasFile('image_file')) {
            if ($currentRawImage && !str_starts_with($currentRawImage, 'http') && !str_starts_with($currentRawImage, '/') && Storage::disk('public')->exists($currentRawImage)) {
                Storage::disk('public')->delete($currentRawImage);
            }
            $data['image'] = $this->storeAsWebp($request->file('image_file'), 'offers');
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->input('image_url');
        }

        $offer->update($data);

        return redirect()->route('admin.offers.index')->with('success', 'Penawaran brosur berhasil diperbarui.');
    }

    public function destroy(Offer $offer)
    {
        if ($offer->service_id && $offer->service) {
            $offer->service->update(['show_in_slider_penawaran' => false]);
        }

        $currentRawImage = $offer->getRawOriginal('image');
        if ($currentRawImage && !str_starts_with($currentRawImage, 'http') && !str_starts_with($currentRawImage, '/') && Storage::disk('public')->exists($currentRawImage)) {
            Storage::disk('public')->delete($currentRawImage);
        }

        $offer->delete();

        return redirect()->route('admin.offers.index')->with('success', 'Penawaran brosur berhasil dihapus.');
    }

    /**
     * Konversi dan simpan gambar sebagai file WebP terkompresi.
     */
    private function storeAsWebp(UploadedFile $file, string $directory = 'offers', int $maxWidth = 1600, int $quality = 85): string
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

        if ($image === false || $image === null) {
            $filename = Str::random(40) . '.' . $extension;
            return $file->storeAs($directory, $filename, 'public');
        }

        $origWidth = imagesx($image);
        $origHeight = imagesy($image);

        if ($origWidth > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = (int) round($origHeight * ($maxWidth / $origWidth));
            $resized = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
            imagedestroy($image);
            $image = $resized;
        }

        $filename = Str::random(40) . '.webp';
        $relativeDir = trim($directory, '/');
        $storageDir = storage_path('app/public/' . $relativeDir);

        if (!is_dir($storageDir)) {
            mkdir($storageDir, 0755, true);
        }

        $fullPath = $storageDir . '/' . $filename;
        $success = function_exists('imagewebp') && imagewebp($image, $fullPath, $quality);
        imagedestroy($image);

        if ($success) {
            return $relativeDir . '/' . $filename;
        }

        return $file->storeAs($directory, $filename, 'public');
    }
}