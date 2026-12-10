<?php

namespace App\Modules\Content\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Setting;
use App\Modules\Content\Requests\PostRequest;
use App\Modules\Content\Services\PostService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminPostController extends Controller
{
    public function __construct(
        protected PostService $postService
    ) {}

    public function index(Request $request)
    {
        // Hanya tampilkan artikel Berita RS (Artikel Kesehatan & Edukasi dikelola pada menu Media > Edukasi Kesehatan)
        $baseQuery = Post::where(function ($q) {
            $q->where('category', 'like', '%Berita%')
              ->orWhere(function ($sub) {
                  $sub->where('category', 'not like', '%Artikel%')
                      ->where('category', 'not like', '%Edukasi%');
              });
        });

        $totalNewsCount = (clone $baseQuery)->count();

        $existingCategories = (clone $baseQuery)->whereNotNull('category')->distinct()->pluck('category')->filter()->values()->all();
        $newsCategories = array_values(array_unique(array_merge(
            ['Berita RS', 'Berita Layanan', 'Berita Kegiatan', 'Siaran Pers', 'Pengumuman'],
            $existingCategories
        )));

        $newsPeriods = (clone $baseQuery)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->pluck('published_at')
            ->map(fn ($dt) => $dt ? $dt->format('M Y') : null)
            ->filter()
            ->unique()
            ->values()
            ->all();

        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', 'all'));
        $period = trim((string) $request->query('periode', 'all'));
        $status = trim((string) $request->query('status', 'all'));

        $query = clone $baseQuery;

        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($q) use ($like) {
                $q->where('title', 'like', $like)
                    ->orWhere('slug', 'like', $like);
            });
        }

        if ($category !== '' && $category !== 'all') {
            $query->where('category', $category);
        }

        if ($status === 'published') {
            $query->where('is_published', true);
        } elseif ($status === 'draft') {
            $query->where('is_published', false);
        }

        if ($period !== '' && $period !== 'all') {
            try {
                $parsed = \Carbon\Carbon::createFromFormat('M Y', $period);
                $query->whereYear('published_at', $parsed->year)
                    ->whereMonth('published_at', $parsed->month);
            } catch (\Throwable $e) {
                // Abaikan format periode tidak valid
            }
        }

        $posts = $query->latest('published_at')->latest('id')->paginate(12)->withQueryString();

        $headerTitle = Setting::get('news_header_title', 'Berita & Publikasi Resmi');
        $headerDesc = Setting::get('news_header_desc', 'Informasi aktual seputar aktivitas pelayanan, pengumuman resmi, dan kegiatan RSUD R.A.A. Tjokronegoro Purworejo');

        return view('admin.content.posts.index', compact(
            'posts',
            'totalNewsCount',
            'newsCategories',
            'newsPeriods',
            'search',
            'category',
            'period',
            'status',
            'headerTitle',
            'headerDesc'
        ));
    }

    public function updateHeader(Request $request)
    {
        $validated = $request->validate([
            'header_title' => ['required', 'string', 'max:255'],
            'header_desc' => ['required', 'string', 'max:500'],
        ]);

        Setting::set('news_header_title', $validated['header_title'], 'news');
        Setting::set('news_header_desc', $validated['header_desc'], 'news');

        return redirect()->route('admin.posts.index')->with('success', 'Header & deskripsi halaman berita berhasil diperbarui.');
    }

    public function create(Request $request)
    {
        $isEducation = $request->query('type') === 'education';

        return view('admin.content.posts.create', compact('isEducation'));
    }

    public function store(PostRequest $request)
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published', true);
        $data['category'] = $request->input('category') ?: ($request->input('redirect_to') === 'education' ? 'Artikel Kesehatan' : 'Berita RS');

        $imageSource = $request->input('image_source', 'upload');

        if ($imageSource === 'upload' && $request->hasFile('image_file')) {
            $data['image'] = $this->storeAsWebp($request->file('image_file'), 'posts');
        } elseif ($imageSource === 'url') {
            $rawUrl = $request->input('image_url') ?: $request->input('image');
            $data['image'] = Post::formatImageUrl($rawUrl);
        } else {
            if ($request->hasFile('image_file')) {
                $data['image'] = $this->storeAsWebp($request->file('image_file'), 'posts');
            } else {
                $rawUrl = $request->input('image_url') ?: $request->input('image');
                $data['image'] = Post::formatImageUrl($rawUrl);
            }
        }

        $this->postService->createPost($data);

        if ($request->input('redirect_to') === 'education') {
            return redirect()->route('admin.media.education')->with('success', 'Artikel edukasi kesehatan berhasil diterbitkan.');
        }

        return redirect()->route('admin.posts.index')->with('success', 'Berita/Artikel berhasil diterbitkan.');
    }

    public function edit(Request $request, Post $post)
    {
        $isEducation = $request->query('type') === 'education'
            || stripos($post->category ?? '', 'Artikel') !== false
            || stripos($post->category ?? '', 'Edukasi') !== false;

        return view('admin.content.posts.edit', compact('post', 'isEducation'));
    }

    public function update(PostRequest $request, Post $post)
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');
        $data['category'] = $request->input('category') ?: ($post->category ?? 'Berita RS');

        $currentRawImage = $post->getRawOriginal('image');
        $imageSource = $request->input('image_source', 'upload');

        if ($imageSource === 'upload') {
            if ($request->hasFile('image_file')) {
                // Hapus berkas lama jika ada di storage publik lokal
                if ($currentRawImage && !str_starts_with($currentRawImage, 'http') && !str_starts_with($currentRawImage, '/') && Storage::disk('public')->exists($currentRawImage)) {
                    Storage::disk('public')->delete($currentRawImage);
                }
                $data['image'] = $this->storeAsWebp($request->file('image_file'), 'posts');
            } else {
                $data['image'] = $currentRawImage;
            }
        } elseif ($imageSource === 'url') {
            $rawUrl = $request->input('image_url') ?: $request->input('image');
            $newUrl = Post::formatImageUrl($rawUrl);

            if ($newUrl && $currentRawImage && $newUrl !== $currentRawImage) {
                if (!str_starts_with($currentRawImage, 'http') && !str_starts_with($currentRawImage, '/') && Storage::disk('public')->exists($currentRawImage)) {
                    Storage::disk('public')->delete($currentRawImage);
                }
            }

            $data['image'] = $newUrl ?: $currentRawImage;
        } else {
            if ($request->hasFile('image_file')) {
                $data['image'] = $this->storeAsWebp($request->file('image_file'), 'posts');
            } else {
                $rawUrl = $request->input('image_url') ?: $request->input('image');
                $data['image'] = Post::formatImageUrl($rawUrl) ?: $currentRawImage;
            }
        }

        $this->postService->updatePost($post, $data);

        if ($request->input('redirect_to') === 'education') {
            return redirect()->route('admin.media.education')->with('success', 'Artikel edukasi kesehatan berhasil diperbarui.');
        }

        return redirect()->route('admin.posts.index')->with('success', 'Berita/Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        $currentRawImage = $post->getRawOriginal('image');
        if ($currentRawImage && !str_starts_with($currentRawImage, 'http') && !str_starts_with($currentRawImage, '/') && Storage::disk('public')->exists($currentRawImage)) {
            Storage::disk('public')->delete($currentRawImage);
        }

        $this->postService->deletePost($post);

        if (request()->input('redirect_to') === 'education') {
            return redirect()->route('admin.media.education')->with('success', 'Artikel edukasi berhasil dihapus.');
        }

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * Konversi dan simpan gambar sebagai file WebP terkompresi.
     */
    private function storeAsWebp(UploadedFile $file, string $directory = 'posts', int $maxWidth = 1920, int $quality = 85): string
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
