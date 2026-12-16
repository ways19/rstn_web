<?php

namespace App\Modules\Content\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Setting;
use App\Modules\Content\Controllers\Admin\AdminMediaController;
use App\Modules\Content\Services\PostService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PublicMediaController extends Controller
{
    /**
     * Halaman Edukasi Kesehatan PKRS
     * Khusus menampilkan artikel kesehatan, tips medis, dan penyuluhan edukatif
     */
    public function education(Request $request)
    {
        $search = $request->query('q');

        $query = Post::where('is_published', true)
            ->where(function ($q) {
                $q->where('category', 'Artikel Kesehatan')
                    ->orWhere('category', 'Kegiatan & Edukasi')
                    ->orWhere('category', 'like', '%Artikel%')
                    ->orWhere('category', 'like', '%Edukasi%');
            });

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query->latest('published_at')->latest('id')->paginate(12)->withQueryString();

        $headerTitle = Setting::get('media_education_title', 'Edukasi Kesehatan');
        $headerDesc = Setting::get('media_education_desc', 'Artikel edukatif, panduan pola hidup sehat, dan informasi medis terpercaya bagi masyarakat.');

        return view('public.media.education', compact('articles', 'search', 'headerTitle', 'headerDesc'));
    }

    /**
     * Halaman Detail Edukasi Kesehatan
     */
    public function educationDetail(string $slug)
    {
        $postService = app(PostService::class);
        $data = $postService->getNewsDetailWithRelated($slug, 5);

        return view('public.content.news.detail', $data);
    }

    /**
     * Halaman Galeri Foto & Video
     */
    public function gallery()
    {
        $headerTitle = Setting::get('media_gallery_title', 'Galeri Foto & Video');
        $headerDesc = Setting::get('media_gallery_desc', 'Dokumentasi visual fasilitas pelayanan, sarana prasarana, dan video edukasi kesehatan RSUD R.A.A. Tjokronegoro Purworejo');

        $fallbackPhoto = asset('images/rsud-building.png');
        $rawPhotos = AdminMediaController::getPhotos();
        $photos = array_map(function ($p, $idx) use ($fallbackPhoto) {
            $img = $p['image'] ?? $fallbackPhoto;
            if (str_contains($img, 'images/facility-gedung.jpg')) {
                $img = asset('images/rsud-building.png');
            } elseif (str_contains($img, 'images/facility-igd.jpg')) {
                $img = asset('images/hospital-room-360.jpg');
            }

            return array_merge($p, [
                'id' => $p['id'] ?? ($idx + 1),
                'image' => $img ?: $fallbackPhoto,
                'fallback_image' => $fallbackPhoto,
            ]);
        }, $rawPhotos, array_keys($rawPhotos));
        $rawVideos = AdminMediaController::getVideos();
        $videos = array_map(function ($v, $idx) {
            $youtubeId = $v['youtube_id'] ?? 'dQw4w9WgXcQ';
            $title = $v['title'] ?? 'Video Dokumentasi RSUD';

            $cat = $v['category'] ?? null;
            if (! $cat) {
                if (stripos($title, 'Profil') !== false) {
                    $cat = 'Profil RS';
                } elseif (stripos($title, 'Edukasi') !== false || stripos($title, 'PKRS') !== false) {
                    $cat = 'Edukasi PKRS';
                } elseif (stripos($title, 'Alur') !== false || stripos($title, 'Pelayanan') !== false) {
                    $cat = 'Alur Pelayanan';
                } else {
                    $cat = 'Dokumentasi Acara';
                }
            }

            return [
                'id' => $idx + 1,
                'title' => $title,
                'desc' => $v['desc'] ?? 'Video informasi dan edukasi resmi RSUD R.A.A. Tjokronegoro Purworejo.',
                'youtube_id' => $youtubeId,
                'duration' => $v['duration'] ?? '03:30',
                'category' => $cat,
                'channel' => 'RSUD R.A.A. Tjokronegoro',
                'thumbnail' => 'https://img.youtube.com/vi/'.$youtubeId.'/hqdefault.jpg',
                'fallback_thumb' => 'https://i.ytimg.com/vi/'.$youtubeId.'/hqdefault.jpg',
            ];
        }, $rawVideos, array_keys($rawVideos));

        return view('public.media.gallery', compact('photos', 'videos', 'headerTitle', 'headerDesc'));
    }

    /**
     * Halaman Perpustakaan Digital (E-Library & Pusat Unduhan Publik)
     */
    public function library(Request $request)
    {
        $search = $request->query('q', '');
        $initialCategory = $request->query('kategori', 'Semua');
        $initialTopic = $request->query('bidang', 'Semua');
        $initialYear = $request->query('tahun', 'Semua');

        $headerTitle = Setting::get('media_library_title', 'Perpustakaan Digital');
        $headerDesc = Setting::get('media_library_desc', 'Akses dan unduh brosur kesehatan, panduan pasien, buletin rumah sakit, serta referensi medis RSUD R.A.A. Tjokronegoro.');

        $currentHost = strtolower((string) $request->getHost());
        $rawBooks = AdminMediaController::getBooks();
        $books = array_values(array_map(function ($b, $idx) use ($currentHost) {
            $downloadUrl = trim((string) ($b['download_url'] ?? '#'));
            $readerUrl = $downloadUrl;
            $effectiveDownloadUrl = $downloadUrl;
            if (preg_match('/^https?:\/\//i', $downloadUrl)) {
                $urlHost = strtolower((string) (parse_url($downloadUrl, PHP_URL_HOST) ?? ''));
                if ($urlHost !== '' && $urlHost !== $currentHost) {
                    $readerUrl = route('media.library.pdf', ['index' => $idx]);
                    if (preg_match('/\/flipbook\/pdf\/\d+/i', $downloadUrl)) {
                        $effectiveDownloadUrl = route('media.library.pdf', ['index' => $idx, 'download' => 1]);
                    }
                }
            }

            return [
                'id' => $idx + 1,
                'title' => $b['title'] ?? 'Dokumen Perpustakaan',
                'author' => $b['author'] ?? 'RSUD R.A.A. Tjokronegoro',
                'year' => (string) ($b['year'] ?? date('Y')),
                'category' => AdminMediaController::normalizeCategory($b['category'] ?? null),
                'topic' => trim((string) ($b['topic'] ?? '')) ?: AdminMediaController::inferTopic($b),
                'description' => $b['description'] ?? '',
                'cover' => $b['cover'] ?? '',
                'download_url' => $effectiveDownloadUrl,
                'reader_url' => $readerUrl,
            ];
        }, $rawBooks, array_keys($rawBooks)));

        $baseCategories = AdminMediaController::getDefaultCategories();
        $existingCategories = array_unique(array_column($books, 'category'));
        $categories = array_values(array_unique(array_merge(['Semua'], $baseCategories, $existingCategories)));

        $existingTopics = array_values(array_filter(array_unique(array_column($books, 'topic'))));
        sort($existingTopics, SORT_NATURAL | SORT_FLAG_CASE);
        $topics = array_merge(['Semua'], $existingTopics);

        $existingYears = array_values(array_filter(array_unique(array_column($books, 'year'))));
        rsort($existingYears, SORT_NATURAL);
        $years = array_merge(['Semua'], $existingYears);

        if (! in_array($initialCategory, $categories, true)) {
            $initialCategory = 'Semua';
        }
        if (! in_array($initialTopic, $topics, true)) {
            $initialTopic = 'Semua';
        }
        if (! in_array($initialYear, $years, true)) {
            $initialYear = 'Semua';
        }

        return view('public.media.library', compact(
            'books',
            'categories',
            'topics',
            'years',
            'search',
            'initialCategory',
            'initialTopic',
            'initialYear',
            'headerTitle',
            'headerDesc'
        ));
    }

    /**
     * Same-origin PDF proxy untuk Flipbook Reader agar PDF eksternal tidak terblokir CORS.
     * Hanya mengambil URL yang terdaftar di koleksi Perpustakaan Digital (anti-SSRF).
     */
    public function libraryPdfProxy(Request $request, int $index)
    {
        $rawBooks = array_values(AdminMediaController::getBooks());
        if (! isset($rawBooks[$index])) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

        $book = $rawBooks[$index];
        $url = trim((string) ($book['download_url'] ?? ''));
        if ($url === '' || $url === '#') {
            abort(404, 'Tautan dokumen tidak tersedia.');
        }

        $safeName = preg_replace('/[^a-zA-Z0-9\s._-]+/', '', (string) ($book['title'] ?? 'dokumen')) ?: 'dokumen';
        $safeName = trim(preg_replace('/\s+/', ' ', $safeName)).'.pdf';
        $disposition = $request->boolean('download') ? 'attachment' : 'inline';

        // Konversi tautan Google Drive share ke tautan unduh langsung
        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/i', $url, $m)) {
            $url = 'https://drive.google.com/uc?export=download&id='.$m[1];
        }

        if (! preg_match('/^https?:\/\//i', $url)) {
            $publicRoot = realpath(public_path());
            $localPath = realpath(public_path(ltrim($url, '/')));
            if (! $publicRoot || ! $localPath || ! str_starts_with($localPath, $publicRoot.DIRECTORY_SEPARATOR) || ! is_file($localPath)) {
                abort(404, 'File lokal tidak ditemukan.');
            }

            return response()->file($localPath, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => $disposition.'; filename="'.$safeName.'"',
                'Cache-Control' => 'public, max-age=3600',
            ]);
        }

        // Cek cache lokal agar pembukaan berikutnya super cepat
        $cacheDir = storage_path('app/library-pdf-cache');
        if (! is_dir($cacheDir)) {
            @mkdir($cacheDir, 0755, true);
        }
        $cacheFile = $cacheDir.DIRECTORY_SEPARATOR.md5($url).'.pdf';
        if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < 86400 && filesize($cacheFile) > 100) {
            return response()->file($cacheFile, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => $disposition.'; filename="'.$safeName.'"',
                'Cache-Control' => 'public, max-age=3600',
            ]);
        }

        // Validasi skema dan host sumber (allowlist untuk mencegah SSRF & MITM)
        $parts = parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));
        $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));

        $allowedHosts = array_filter([
            'drive.google.com',
            'docs.google.com',
            'rsutjokronegoro.purworejokab.go.id',
            'rstjokronegoro.id',
            $appHost,
        ]);

        $isAllowedHost = in_array($host, $allowedHosts, true)
            || str_ends_with($host, '.rstjokronegoro.id')
            || str_ends_with($host, '.purworejokab.go.id');

        if (! in_array($scheme, ['https', 'http'], true) || ! $isAllowedHost) {
            abort(403, 'Sumber dokumen PDF tidak diizinkan.');
        }

        // Siapkan Referer sumber (diperlukan oleh endpoint /flipbook/pdf/{id} agar tidak 403)
        $origin = $scheme.'://'.$host;
        $referer = $origin.'/';
        if (preg_match('/\/flipbook\/pdf\/(\d+)/i', $url, $fm)) {
            $referer = $origin.'/flipbook/baca/'.$fm[1];
        }

        try {
            $response = Http::connectTimeout(5)
                ->timeout(30)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
                    'Referer' => $referer,
                    'Accept' => 'application/pdf,*/*;q=0.8',
                ])
                ->get($url);

            if (! $response->successful()) {
                abort(502, 'Gagal mengambil dokumen PDF dari server sumber (HTTP '.$response->status().').');
            }

            $body = $response->body();
            $maxBytes = 25 * 1024 * 1024; // 25 MB
            if ($body === '' || strlen($body) > $maxBytes || ! str_starts_with(ltrim($body), '%PDF')) {
                abort(502, 'Respons sumber bukan dokumen PDF yang valid.');
            }

            @file_put_contents($cacheFile, $body);

            return response($body, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => $disposition.'; filename="'.$safeName.'"',
                'Cache-Control' => 'public, max-age=3600',
            ]);
        } catch (\Throwable $e) {
            abort(502, 'Dokumen PDF tidak dapat dijangkau saat ini.');
        }
    }
}
