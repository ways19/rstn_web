<?php

namespace App\Modules\Content\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminMediaController extends Controller
{
    /* =========================================================================
     * 1. EDUKASI KESEHATAN
     * ========================================================================= */

    public function education(Request $request)
    {
        $headerTitle = Setting::get('media_education_title', 'Edukasi Kesehatan');
        $headerDesc = Setting::get('media_education_desc', 'Artikel edukatif, panduan pola hidup sehat, dan informasi medis terpercaya bagi masyarakat.');

        // Ambil daftar artikel yang masuk kategori edukasi kesehatan
        $baseQuery = Post::where(function ($q) {
            $q->where('category', 'Artikel Kesehatan')
              ->orWhere('category', 'Kegiatan & Edukasi')
              ->orWhere('category', 'like', '%Artikel%')
              ->orWhere('category', 'like', '%Edukasi%');
        });

        $totalArticles = (clone $baseQuery)->count();
        $existingCategories = (clone $baseQuery)->distinct()->pluck('category')->filter()->values()->all();
        $categories = array_values(array_unique(array_merge(
            ['Artikel Kesehatan', 'Kegiatan & Edukasi', 'Edukasi Penyakit', 'Tips & Edukasi Gizi'],
            $existingCategories
        )));

        $query = clone $baseQuery;

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($category = trim((string) $request->query('category', ''))) {
            $query->where('category', $category);
        }

        if ($date = trim((string) $request->query('date', ''))) {
            $query->where(function ($q) use ($date) {
                $q->whereDate('published_at', $date)
                  ->orWhere(function ($sub) use ($date) {
                      $sub->whereNull('published_at')->whereDate('created_at', $date);
                  });
            });
        }

        $articles = $query->latest('published_at')->latest('created_at')->get();

        return view('admin.content.media.education', compact(
            'headerTitle',
            'headerDesc',
            'articles',
            'totalArticles',
            'categories'
        ));
    }

    public function updateEducation(Request $request)
    {
        $validated = $request->validate([
            'header_title' => ['required', 'string', 'max:255'],
            'header_desc' => ['required', 'string', 'max:500'],
        ]);

        Setting::set('media_education_title', $validated['header_title'], 'media');
        Setting::set('media_education_desc', $validated['header_desc'], 'media');

        return redirect()->back()->with('success', 'Pengaturan halaman Edukasi Kesehatan berhasil diperbarui.');
    }

    /* =========================================================================
     * 2. GALERI FOTO & VIDEO
     * ========================================================================= */

    public function gallery()
    {
        $headerTitle = Setting::get('media_gallery_title', 'Galeri Foto & Video');
        $headerDesc = Setting::get('media_gallery_desc', 'Dokumentasi visual fasilitas pelayanan, sarana prasarana, dan video edukasi kesehatan RSUD R.A.A. Tjokronegoro Purworejo');

        $photos = $this->getPhotos();
        $videos = $this->getVideos();

        return view('admin.content.media.gallery', compact(
            'headerTitle',
            'headerDesc',
            'photos',
            'videos'
        ));
    }

    public function updateGallery(Request $request)
    {
        $validated = $request->validate([
            'header_title' => ['required', 'string', 'max:255'],
            'header_desc' => ['required', 'string', 'max:500'],
        ]);

        Setting::set('media_gallery_title', $validated['header_title'], 'media');
        Setting::set('media_gallery_desc', $validated['header_desc'], 'media');

        return redirect()->back()->with('success', 'Header Galeri Foto & Video berhasil diperbarui.');
    }

    protected function storeGalleryPhotoAsWebp(\Illuminate\Http\UploadedFile $photo, string $title): string
    {
        $baseName = Str::slug($title) ?: 'galeri-foto';
        $dir = 'uploads/gallery';
        $fullDir = Storage::disk('public')->path($dir);
        if (!file_exists($fullDir)) {
            mkdir($fullDir, 0755, true);
        }

        if (function_exists('imagewebp')) {
            $mime = strtolower((string) $photo->getMimeType());
            $srcPath = $photo->getRealPath();
            $img = match ($mime) {
                'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($srcPath),
                'image/png' => @imagecreatefrompng($srcPath),
                'image/webp' => @imagecreatefromwebp($srcPath),
                default => null,
            };

            if ($img) {
                if (!imageistruecolor($img)) {
                    imagepalettetotruecolor($img);
                }

                $origW = imagesx($img);
                $origH = imagesy($img);
                $maxW = 1280;

                if ($origW > $maxW) {
                    $newW = $maxW;
                    $newH = (int) round(($origH / $origW) * $newW);
                    $canvas = imagecreatetruecolor($newW, $newH);
                    imagealphablending($canvas, false);
                    imagesavealpha($canvas, true);
                    imagecopyresampled($canvas, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
                    imagedestroy($img);
                    $img = $canvas;
                } else {
                    imagealphablending($img, true);
                    imagesavealpha($img, true);
                }

                $filename = $baseName . '.webp';
                $counter = 2;
                while (Storage::disk('public')->exists($dir . '/' . $filename)) {
                    $filename = $baseName . '-' . $counter . '.webp';
                    $counter++;
                }

                $destFullPath = $fullDir . DIRECTORY_SEPARATOR . $filename;
                if (@imagewebp($img, $destFullPath, 82)) {
                    imagedestroy($img);
                    return Storage::url($dir . '/' . $filename);
                }
                imagedestroy($img);
            }
        }

        $ext = strtolower($photo->getClientOriginalExtension() ?: 'jpg');
        $filename = $baseName . '.' . $ext;
        $counter = 2;
        while (Storage::disk('public')->exists($dir . '/' . $filename)) {
            $filename = $baseName . '-' . $counter . '.' . $ext;
            $counter++;
        }
        $path = $photo->storeAs($dir, $filename, 'public');
        return Storage::url($path);
    }

    public function storePhoto(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'date' => ['nullable', 'string', 'max:50'],
            'desc' => ['nullable', 'string', 'max:300'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:500'],
            'image_url' => ['nullable', 'string', 'max:500'],
        ], [
            'image_file.image' => 'File yang diunggah harus berupa gambar yang valid.',
            'image_file.mimes' => 'Format gambar harus berupa JPG, JPEG, PNG, atau WebP.',
            'image_file.max' => 'Ukuran file gambar maksimal 500 KB.',
        ]);

        $imageUrl = $validated['image_url'] ?? '';

        if ($request->hasFile('image_file')) {
            $imageUrl = $this->storeGalleryPhotoAsWebp($request->file('image_file'), $validated['title']);
        }

        if (empty($imageUrl)) {
            return redirect()->back()->withErrors(['image_file' => 'Wajib mengunggah foto atau memasukkan URL gambar.']);
        }

        $photos = $this->getPhotos();
        array_unshift($photos, [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'desc' => $validated['desc'] ?? '',
            'image' => $imageUrl,
            'date' => $validated['date'] ?: date('Y'),
        ]);

        Setting::set('media_gallery_photos', json_encode($photos), 'media');

        return redirect()->back()->with('success', 'Foto baru berhasil ditambahkan ke Galeri (otomatis dikonversi ke WebP).');
    }

    public function updatePhoto(Request $request, $index)
    {
        $photos = $this->getPhotos();
        if (!isset($photos[$index])) {
            return redirect()->back()->with('error', 'Foto tidak ditemukan.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'date' => ['nullable', 'string', 'max:50'],
            'desc' => ['nullable', 'string', 'max:300'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:500'],
            'image_url' => ['nullable', 'string', 'max:500'],
        ], [
            'image_file.image' => 'File yang diunggah harus berupa gambar yang valid.',
            'image_file.mimes' => 'Format gambar harus berupa JPG, JPEG, PNG, atau WebP.',
            'image_file.max' => 'Ukuran file gambar maksimal 500 KB.',
        ]);

        $imageUrl = $photos[$index]['image'] ?? '';

        if ($request->hasFile('image_file')) {
            $imageUrl = $this->storeGalleryPhotoAsWebp($request->file('image_file'), $validated['title']);
        } elseif (!empty($validated['image_url'])) {
            $imageUrl = $validated['image_url'];
        }

        $photos[$index] = [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'desc' => $validated['desc'] ?? '',
            'image' => $imageUrl,
            'date' => $validated['date'] ?: ($photos[$index]['date'] ?? date('Y')),
        ];

        Setting::set('media_gallery_photos', json_encode(array_values($photos)), 'media');

        return redirect()->back()->with('success', 'Data foto galeri berhasil diperbarui.');
    }

    public function deletePhoto($index)
    {
        $photos = $this->getPhotos();
        if (isset($photos[$index])) {
            array_splice($photos, $index, 1);
            Setting::set('media_gallery_photos', json_encode(array_values($photos)), 'media');
            return redirect()->back()->with('success', 'Foto berhasil dihapus dari galeri.');
        }

        return redirect()->back()->with('error', 'Foto tidak ditemukan.');
    }

    public function youtubeInfo(Request $request)
    {
        $url = trim((string) $request->query('url', ''));
        $youtubeId = $this->extractYoutubeId($url);

        if (!$youtubeId) {
            return response()->json(['ok' => false, 'message' => 'URL atau ID YouTube tidak valid.'], 422);
        }

        $duration = $this->fetchYoutubeDuration($youtubeId);

        return response()->json([
            'ok' => (bool) $duration,
            'youtube_id' => $youtubeId,
            'duration' => $duration ?? '',
        ]);
    }

    protected function fetchYoutubeDuration(string $youtubeId): ?string
    {
        try {
            $response = \Illuminate\Support\Facades\Http::timeout(6)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                    'Accept-Language' => 'id-ID,id;q=0.9,en-US;q=0.8,en;q=0.7',
                ])
                ->get('https://www.youtube.com/watch?v=' . $youtubeId);

            if (!$response->successful()) {
                return null;
            }

            $html = $response->body();
            $seconds = null;

            if (preg_match('/"lengthSeconds"\s*:\s*"(\d+)"/', $html, $m)) {
                $seconds = (int) $m[1];
            } elseif (preg_match('/"approxDurationMs"\s*:\s*"(\d+)"/', $html, $m)) {
                $seconds = (int) round(((int) $m[1]) / 1000);
            } elseif (preg_match('/itemprop="duration"\s+content="PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?"/i', $html, $m)) {
                $seconds = ((int) ($m[1] ?? 0)) * 3600 + ((int) ($m[2] ?? 0)) * 60 + ((int) ($m[3] ?? 0));
            }

            if (!$seconds || $seconds <= 0) {
                return null;
            }

            $hours = intdiv($seconds, 3600);
            $mins = intdiv($seconds % 3600, 60);
            $secs = $seconds % 60;

            if ($hours > 0) {
                return sprintf('%d:%02d:%02d', $hours, $mins, $secs);
            }

            return sprintf('%02d:%02d', $mins, $secs);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function storeVideo(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'desc' => ['nullable', 'string', 'max:500'],
            'youtube_url' => ['required', 'string', 'max:255'],
            'duration' => ['nullable', 'string', 'max:50'],
        ]);

        $youtubeId = $this->extractYoutubeId($validated['youtube_url']);

        if (!$youtubeId) {
            return redirect()->back()->withErrors(['youtube_url' => 'Format URL atau ID YouTube tidak valid. Contoh: https://youtube.com/watch?v=dQw4w9WgXcQ atau dQw4w9WgXcQ']);
        }

        $duration = trim((string) ($validated['duration'] ?? ''));
        if ($duration === '') {
            $duration = $this->fetchYoutubeDuration($youtubeId) ?: '00:00';
        }

        $videos = $this->getVideos();
        array_unshift($videos, [
            'title' => $validated['title'],
            'desc' => $validated['desc'] ?? '',
            'youtube_id' => $youtubeId,
            'duration' => $duration,
        ]);

        Setting::set('media_gallery_videos', json_encode($videos), 'media');

        return redirect()->back()->with('active_tab', 'video')->with('success', 'Video baru berhasil ditambahkan ke Galeri.');
    }

    public function updateVideo(Request $request, $index)
    {
        $videos = $this->getVideos();
        if (!isset($videos[$index])) {
            return redirect()->back()->with('active_tab', 'video')->with('error', 'Video tidak ditemukan.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'desc' => ['nullable', 'string', 'max:500'],
            'youtube_url' => ['required', 'string', 'max:255'],
            'duration' => ['nullable', 'string', 'max:50'],
        ]);

        $youtubeId = $this->extractYoutubeId($validated['youtube_url']);

        if (!$youtubeId) {
            return redirect()->back()->with('active_tab', 'video')->withErrors(['youtube_url' => 'Format URL atau ID YouTube tidak valid. Contoh: https://youtube.com/watch?v=dQw4w9WgXcQ atau dQw4w9WgXcQ']);
        }

        $oldYoutubeId = $videos[$index]['youtube_id'] ?? '';
        $oldDuration = $videos[$index]['duration'] ?? '';
        $duration = trim((string) ($validated['duration'] ?? ''));

        if ($duration === '' || ($youtubeId !== $oldYoutubeId && $duration === $oldDuration)) {
            $duration = $this->fetchYoutubeDuration($youtubeId) ?: ($duration ?: '00:00');
        }

        $videos[$index] = [
            'title' => $validated['title'],
            'desc' => $validated['desc'] ?? '',
            'youtube_id' => $youtubeId,
            'duration' => $duration,
        ];

        Setting::set('media_gallery_videos', json_encode(array_values($videos)), 'media');

        return redirect()->back()->with('active_tab', 'video')->with('success', 'Data video galeri berhasil diperbarui.');
    }

    public function deleteVideo($index)
    {
        $videos = $this->getVideos();
        if (isset($videos[$index])) {
            array_splice($videos, $index, 1);
            Setting::set('media_gallery_videos', json_encode(array_values($videos)), 'media');
            return redirect()->back()->with('active_tab', 'video')->with('success', 'Video berhasil dihapus dari galeri.');
        }

        return redirect()->back()->with('active_tab', 'video')->with('error', 'Video tidak ditemukan.');
    }

    /* =========================================================================
     * 3. PERPUSTAKAAN
     * ========================================================================= */

    public function library()
    {
        $headerTitle = Setting::get('media_library_title', 'Perpustakaan Digital');
        $headerDesc = Setting::get('media_library_desc', 'Akses dan unduh brosur kesehatan, panduan pasien, buletin rumah sakit, serta referensi medis RSUD R.A.A. Tjokronegoro.');

        $books = array_map(function ($b) {
            $b['category'] = self::normalizeCategory($b['category'] ?? null);
            $b['topic'] = trim((string) ($b['topic'] ?? '')) ?: self::inferTopic($b);
            return $b;
        }, $this->getBooks());

        $existingTopics = array_filter(array_unique(array_column($books, 'topic')));
        $topicOptions = array_values(array_unique(array_merge(self::getDefaultTopics(), $existingTopics)));

        return view('admin.content.media.library', compact(
            'headerTitle',
            'headerDesc',
            'books',
            'topicOptions'
        ));
    }

    public function updateLibrary(Request $request)
    {
        $validated = $request->validate([
            'header_title' => ['required', 'string', 'max:255'],
            'header_desc' => ['required', 'string', 'max:500'],
        ]);

        Setting::set('media_library_title', $validated['header_title'], 'media');
        Setting::set('media_library_desc', $validated['header_desc'], 'media');

        return redirect()->back()->with('success', 'Header Perpustakaan Digital berhasil diperbarui.');
    }

    protected function storeCoverAsWebp(\Illuminate\Http\UploadedFile $cover, string $title): string
    {
        $baseName = Str::slug($title) ?: 'cover-perpustakaan';
        $dir = 'uploads/library/covers';
        $fullDir = Storage::disk('public')->path($dir);
        if (!file_exists($fullDir)) {
            mkdir($fullDir, 0755, true);
        }

        if (function_exists('imagewebp')) {
            $mime = strtolower((string) $cover->getMimeType());
            $srcPath = $cover->getRealPath();
            $img = match ($mime) {
                'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($srcPath),
                'image/png' => @imagecreatefrompng($srcPath),
                'image/webp' => @imagecreatefromwebp($srcPath),
                default => null,
            };

            if ($img) {
                $origW = imagesx($img);
                $origH = imagesy($img);
                $maxW = 800;

                if ($origW > $maxW) {
                    $newW = $maxW;
                    $newH = (int) round(($origH / $origW) * $newW);
                    $canvas = imagecreatetruecolor($newW, $newH);
                    imagealphablending($canvas, false);
                    imagesavealpha($canvas, true);
                    imagecopyresampled($canvas, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
                    imagedestroy($img);
                    $img = $canvas;
                } else {
                    imagepalettetotruecolor($img);
                    imagealphablending($img, true);
                    imagesavealpha($img, true);
                }

                $filename = $baseName . '.webp';
                $counter = 2;
                while (Storage::disk('public')->exists($dir . '/' . $filename)) {
                    $filename = $baseName . '-' . $counter . '.webp';
                    $counter++;
                }

                $destFullPath = $fullDir . DIRECTORY_SEPARATOR . $filename;
                if (@imagewebp($img, $destFullPath, 82)) {
                    imagedestroy($img);
                    return Storage::url($dir . '/' . $filename);
                }
                imagedestroy($img);
            }
        }

        $ext = strtolower($cover->getClientOriginalExtension() ?: 'jpg');
        $filename = $baseName . '.' . $ext;
        $counter = 2;
        while (Storage::disk('public')->exists($dir . '/' . $filename)) {
            $filename = $baseName . '-' . $counter . '.' . $ext;
            $counter++;
        }
        $path = $cover->storeAs($dir, $filename, 'public');
        return Storage::url($path);
    }

    public function storeBook(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'year' => ['required', 'string', 'max:10'],
            'category' => ['required', 'string', 'max:100'],
            'topic' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:400'],
            'cover_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:500'],
            'cover_url' => ['nullable', 'string', 'max:500'],
            'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'download_url' => ['nullable', 'string', 'max:500'],
        ], [
            'cover_file.max' => 'Ukuran gambar sampul maksimal 500 KB.',
            'file.max' => 'Ukuran file dokumen maksimal 5 MB.',
            'file.mimes' => 'Format dokumen harus berupa PDF, JPG, PNG, atau WebP.',
        ]);

        $downloadUrl = trim($validated['download_url'] ?? '') ?: '#';
        $coverUrl = trim($validated['cover_url'] ?? '');

        if ($request->hasFile('cover_file')) {
            $coverUrl = $this->storeCoverAsWebp($request->file('cover_file'), $validated['title']);
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
            $baseName = Str::slug($validated['title']) ?: 'dokumen-perpustakaan';
            $filename = $baseName . '.' . $ext;
            $counter = 2;
            while (Storage::disk('public')->exists('uploads/library/' . $filename)) {
                $filename = $baseName . '-' . $counter . '.' . $ext;
                $counter++;
            }
            $path = $file->storeAs('uploads/library', $filename, 'public');
            $downloadUrl = Storage::url($path);

            // Jika dokumen berupa gambar dan sampul belum diisi, otomatis jadikan sampul WebP
            if ($coverUrl === '' && in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $coverUrl = $this->storeCoverAsWebp($file, $validated['title']);
            }
        }

        $topic = trim((string) ($validated['topic'] ?? '')) ?: 'Umum';

        $books = $this->getBooks();
        array_unshift($books, [
            'title' => $validated['title'],
            'author' => $validated['author'],
            'year' => $validated['year'],
            'category' => $validated['category'],
            'topic' => $topic,
            'description' => $validated['description'] ?? '',
            'cover' => $coverUrl,
            'download_url' => $downloadUrl,
        ]);

        Setting::set('media_library_books', json_encode($books), 'media');

        return redirect()->back()->with('success', 'Dokumen digital berhasil ditambahkan ke Perpustakaan.');
    }

    public function updateBook(Request $request, $index)
    {
        $books = $this->getBooks();
        if (!isset($books[$index])) {
            return redirect()->back()->with('error', 'Buku/Dokumen tidak ditemukan.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'year' => ['required', 'string', 'max:10'],
            'category' => ['required', 'string', 'max:100'],
            'topic' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:400'],
            'cover_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:500'],
            'cover_url' => ['nullable', 'string', 'max:500'],
            'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'download_url' => ['nullable', 'string', 'max:500'],
        ], [
            'cover_file.max' => 'Ukuran gambar sampul maksimal 500 KB.',
            'file.max' => 'Ukuran file dokumen maksimal 5 MB.',
            'file.mimes' => 'Format dokumen harus berupa PDF, JPG, PNG, atau WebP.',
        ]);

        $downloadUrl = trim($validated['download_url'] ?? '') ?: '#';
        $coverUrl = trim($validated['cover_url'] ?? '');

        if ($request->hasFile('cover_file')) {
            $coverUrl = $this->storeCoverAsWebp($request->file('cover_file'), $validated['title']);
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
            $baseName = Str::slug($validated['title']) ?: 'dokumen-perpustakaan';
            $filename = $baseName . '.' . $ext;
            $counter = 2;
            while (Storage::disk('public')->exists('uploads/library/' . $filename)) {
                $filename = $baseName . '-' . $counter . '.' . $ext;
                $counter++;
            }
            $path = $file->storeAs('uploads/library', $filename, 'public');
            $downloadUrl = Storage::url($path);

            // Jika dokumen berupa gambar dan sampul belum diisi, otomatis jadikan sampul WebP
            if ($coverUrl === '' && in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $coverUrl = $this->storeCoverAsWebp($file, $validated['title']);
            }
        }

        $topic = trim((string) ($validated['topic'] ?? '')) ?: 'Umum';

        $books[$index] = [
            'title' => $validated['title'],
            'author' => $validated['author'],
            'year' => $validated['year'],
            'category' => $validated['category'],
            'topic' => $topic,
            'description' => $validated['description'] ?? '',
            'cover' => $coverUrl,
            'download_url' => $downloadUrl,
        ];

        Setting::set('media_library_books', json_encode(array_values($books)), 'media');

        return redirect()->back()->with('success', 'Data buku/dokumen berhasil diperbarui.');
    }

    public function deleteBook($index)
    {
        $books = $this->getBooks();
        if (isset($books[$index])) {
            array_splice($books, $index, 1);
            Setting::set('media_library_books', json_encode(array_values($books)), 'media');
            return redirect()->back()->with('success', 'Buku/Dokumen berhasil dihapus dari perpustakaan.');
        }

        return redirect()->back()->with('error', 'Buku/Dokumen tidak ditemukan.');
    }

    /* =========================================================================
     * HELPER METHODS
     * ========================================================================= */

    protected function extractYoutubeId(string $input): ?string
    {
        $input = trim($input);
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $input, $match)) {
            return $match[1];
        }
        if (strlen($input) === 11 && !str_contains($input, '/')) {
            return $input;
        }
        return null;
    }

    public static function getPhotos(): array
    {
        $json = Setting::get('media_gallery_photos');
        if ($json) {
            $data = json_decode($json, true);
            if (is_array($data)) {
                return $data;
            }
        }

        return [
            [
                'title' => 'Gedung Utama & Pelayanan RSUD R.A.A. Tjokronegoro',
                'category' => 'Fasilitas RS',
                'image' => asset('images/rsud-building.png'),
                'date' => '2026',
            ],
            [
                'title' => 'Instalasi Gawat Darurat (IGD) Siaga 24 Jam',
                'category' => 'Pelayanan Medis',
                'image' => asset('images/hospital-room-360.jpg'),
                'date' => '2026',
            ],
            [
                'title' => 'Ruang Operasi Modern Instalasi Bedah Sentral',
                'category' => 'Fasilitas RS',
                'image' => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=800&q=80',
                'date' => '2026',
            ],
            [
                'title' => 'Layanan Unit Hemodialisa (Cuci Darah) Terpadu',
                'category' => 'Pelayanan',
                'image' => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=800&q=80',
                'date' => '2026',
            ],
            [
                'title' => 'Pemeriksaan Diagnostik & Radiologi Modern',
                'category' => 'Penunjang Medis',
                'image' => 'https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=800&q=80',
                'date' => '2026',
            ],
            [
                'title' => 'Penyuluhan Kesehatan Masyarakat (PKRS) Rutin',
                'category' => 'Kegiatan & PKRS',
                'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=800&q=80',
                'date' => '2026',
            ],
        ];
    }

    public static function getVideos(): array
    {
        $json = Setting::get('media_gallery_videos');
        if ($json) {
            $data = json_decode($json, true);
            if (is_array($data)) {
                return $data;
            }
        }

        return [
            [
                'title' => 'Profil RSUD R.A.A. Tjokronegoro Purworejo',
                'desc' => 'Mengenal sarana prasarana, fasilitas medis unggulan, dan komitmen mutu pelayanan RSUD R.A.A. Tjokronegoro.',
                'youtube_id' => 'dQw4w9WgXcQ',
                'duration' => '05:20',
            ],
            [
                'title' => 'Edukasi Kesehatan: Etika Batuk & Pencegahan Infeksi',
                'desc' => 'Panduan perilaku hidup bersih dan sehat dalam pencegahan penularan penyakit saluran pernapasan.',
                'youtube_id' => 'dQw4w9WgXcQ',
                'duration' => '03:45',
            ],
            [
                'title' => 'Alur Pelayanan Pasien Rawat Jalan & IGD',
                'desc' => 'Informasi tata cara pendaftaran mandiri dan pemeriksaan dokter di RSUD R.A.A. Tjokronegoro.',
                'youtube_id' => 'dQw4w9WgXcQ',
                'duration' => '04:12',
            ],
        ];
    }

    public static function getDefaultCategories(): array
    {
        return [
            'E-Book & Referensi',
            'Brosur & Leaflet',
            'Pedoman & Panduan',
            'Buletin',
        ];
    }

    public static function normalizeCategory(?string $category): string
    {
        $cat = trim((string) $category);
        if ($cat === '') {
            return 'E-Book & Referensi';
        }

        return match ($cat) {
            'Brosur', 'Brosur PKRS', 'Leaflet' => 'Brosur & Leaflet',
            'Panduan Pasien', 'Jurnal & Pedoman', 'Pedoman Klinis', 'SOP Medis' => 'Pedoman & Panduan',
            'E-Book', 'Jurnal Medis', 'Buku Medis' => 'E-Book & Referensi',
            'Buletin RS' => 'Buletin',
            default => $cat,
        };
    }

    public static function getDefaultTopics(): array
    {
        return [
            'Gizi',
            'Bedah',
            'Penyakit Dalam',
            'Kesehatan Ibu & Anak',
            'Farmasi',
            'Keperawatan',
            'Kesehatan Masyarakat',
            'Pencegahan Infeksi (PPI)',
            'Pelayanan & Alur',
            'Umum',
        ];
    }

    public static function inferTopic(array $book): string
    {
        $haystack = strtolower(trim(($book['title'] ?? '') . ' ' . ($book['author'] ?? '') . ' ' . ($book['description'] ?? '')));

        if (preg_match('/\b(gizi|diet|nutrisi|kalori|protein|karbohidrat|purin|natrium|garam)\b/i', $haystack)) {
            return 'Gizi';
        }
        if (preg_match('/\b(bedah|operasi|anestesi|luka pasca)\b/i', $haystack)) {
            return 'Bedah';
        }
        if (preg_match('/\b(ppi|cuci tangan|etika batuk|infeksi|sterilisasi)\b/i', $haystack)) {
            return 'Pencegahan Infeksi (PPI)';
        }
        if (preg_match('/\b(farmasi|obat|antibiotik|resep)\b/i', $haystack)) {
            return 'Farmasi';
        }
        if (preg_match('/\b(ibu|anak|hamil|persalinan|asi|imunisasi|stunting|neonatus)\b/i', $haystack)) {
            return 'Kesehatan Ibu & Anak';
        }
        if (preg_match('/\b(dbd|demam berdarah|3m|phbs|vaksin|wabah|masyarakat)\b/i', $haystack)) {
            return 'Kesehatan Masyarakat';
        }
        if (preg_match('/\b(alur|pendaftaran|hak|kewajiban|pasien & keluarga|tata tertib)\b/i', $haystack)) {
            return 'Pelayanan & Alur';
        }
        if (preg_match('/\b(hemodialisis|ginjal|hipertensi|diabetes|jantung|stroke|paru)\b/i', $haystack)) {
            return 'Penyakit Dalam';
        }

        return 'Umum';
    }

    public static function getBooks(): array
    {
        $json = Setting::get('media_library_books');
        if ($json) {
            $data = json_decode($json, true);
            if (is_array($data)) {
                return $data;
            }
        }

        return [
            [
                'title' => 'Brosur Pencegahan Demam Berdarah Dengue (3M Plus)',
                'author' => 'Tim PKRS RSUD R.A.A. Tjokronegoro',
                'year' => '2026',
                'category' => 'Brosur',
                'topic' => 'Kesehatan Masyarakat',
                'description' => 'Panduan praktis mengenali gejala DBD, pertolongan pertama, dan langkah pemberantasan sarang nyamuk di rumah.',
                'download_url' => '#',
            ],
            [
                'title' => 'Panduan Diet Sehat bagi Pasien Hipertensi & Diabetes Melitus',
                'author' => 'Instalasi Gizi & PKRS RSUD',
                'year' => '2026',
                'category' => 'Brosur',
                'topic' => 'Gizi',
                'description' => 'Rekomendasi pengaturan pola makan harian, pembatasan garam/gula, dan contoh menu seimbang.',
                'download_url' => '#',
            ],
            [
                'title' => 'Buku Panduan Pasien & Keluarga: Alur Layanan, Hak & Keselamatan Pasien',
                'author' => 'Tim PKRS & Bidang Pelayanan',
                'year' => '2026',
                'category' => 'Panduan Pasien',
                'topic' => 'Pelayanan & Alur',
                'description' => 'Informasi lengkap tata cara pendaftaran rawat jalan/inap, hak & kewajiban pasien, serta tata tertib penunggu.',
                'download_url' => '#',
            ],
            [
                'title' => 'Buletin Kesehatan RSUD R.A.A. Tjokronegoro — Edisi Triwulan I',
                'author' => 'Humas & Redaksi Buletin RSUD',
                'year' => '2026',
                'category' => 'Buletin',
                'topic' => 'Umum',
                'description' => 'Warta inovasi layanan unggulan, profil poliklinik baru, serta artikel edukatif dari para dokter spesialis.',
                'download_url' => '#',
            ],
            [
                'title' => 'Pedoman Pelayanan Klinis Terpadu & Pencegahan Infeksi (PPI)',
                'author' => 'Komite Medik & Komite PPI',
                'year' => '2025',
                'category' => 'Jurnal & Pedoman',
                'topic' => 'Pencegahan Infeksi (PPI)',
                'description' => 'Acuan standar operasional prosedur pelayanan klinis dan keselamatan pasien bagi tenaga kesehatan serta peserta didik.',
                'download_url' => '#',
            ],
            [
                'title' => 'Brosur 6 Langkah Cuci Tangan & Etika Batuk yang Benar',
                'author' => 'Komite PPI & Tim PKRS',
                'year' => '2025',
                'category' => 'Brosur',
                'topic' => 'Pencegahan Infeksi (PPI)',
                'description' => 'Poster dan brosur edukasi kebersihan tangan berbasis standar WHO untuk pasien dan pengunjung rumah sakit.',
                'download_url' => '#',
            ],
        ];
    }
}
