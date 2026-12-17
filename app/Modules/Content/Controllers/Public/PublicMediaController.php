<?php

namespace App\Modules\Content\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Setting;
use App\Modules\Content\Controllers\Admin\AdminMediaController;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PublicMediaController extends Controller
{
    private const MAX_LIBRARY_PDF_REDIRECTS = 3;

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
        $postService = app(\App\Modules\Content\Services\PostService::class);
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
            if (!$cat) {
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
                'thumbnail' => 'https://img.youtube.com/vi/' . $youtubeId . '/hqdefault.jpg',
                'fallback_thumb' => 'https://i.ytimg.com/vi/' . $youtubeId . '/hqdefault.jpg',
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

        if (!in_array($initialCategory, $categories, true)) {
            $initialCategory = 'Semua';
        }
        if (!in_array($initialTopic, $topics, true)) {
            $initialTopic = 'Semua';
        }
        if (!in_array($initialYear, $years, true)) {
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
        if (!isset($rawBooks[$index])) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

        $book = $rawBooks[$index];
        $url = trim((string) ($book['download_url'] ?? ''));
        if ($url === '' || $url === '#') {
            abort(404, 'Tautan dokumen tidak tersedia.');
        }

        $safeName = preg_replace('/[^a-zA-Z0-9\s._-]+/', '', (string) ($book['title'] ?? 'dokumen')) ?: 'dokumen';
        $safeName = trim(preg_replace('/\s+/', ' ', $safeName)) . '.pdf';
        $disposition = $request->boolean('download') ? 'attachment' : 'inline';

        $parts = parse_url($url);
        if (!is_array($parts)) {
            abort(404, 'Tautan dokumen tidak valid.');
        }

        if (isset($parts['scheme']) || isset($parts['host'])) {
            abort_unless($this->isAllowedPdfUrl($url), 404, 'Host dokumen tidak diizinkan.');

            if (
                strtolower($parts['host']) === 'drive.google.com' &&
                preg_match('#\A/file/d/([a-zA-Z0-9_-]+)#', $parts['path'] ?? '', $match)
            ) {
                $url = 'https://drive.google.com/uc?export=download&id=' . $match[1];
            }

            return $this->proxyRemotePdf($url, $safeName, $disposition);
        }

        return $this->serveLocalPdf($url, $safeName, $disposition);
    }

    private function proxyRemotePdf(string $url, string $safeName, string $disposition)
    {
        $allowedHosts = config('services.library_pdf_proxy.allowed_hosts', []);
        $maxBytes = (int) config('services.library_pdf_proxy.max_bytes', 25 * 1024 * 1024);
        $referer = $this->pdfReferer($url);
        $cacheDir = storage_path('app/library-pdf-cache');
        $cacheFile = $cacheDir . DIRECTORY_SEPARATOR . md5($url) . '.pdf';

        if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < 86400) {
            $cacheSize = filesize($cacheFile);
            if ($cacheSize !== false && $cacheSize > 0 && $cacheSize <= $maxBytes) {
                $cachedBody = file_get_contents($cacheFile);
                if (is_string($cachedBody) && $this->isPdfContent($cachedBody)) {
                    return response($cachedBody, 200, [
                        'Content-Type' => 'application/pdf',
                        'Content-Disposition' => $disposition . '; filename="' . $safeName . '"',
                        'Content-Length' => strlen($cachedBody),
                        'Cache-Control' => 'public, max-age=3600',
                        'X-Content-Type-Options' => 'nosniff',
                    ]);
                }
            }
        }

        for ($redirect = 0; $redirect <= self::MAX_LIBRARY_PDF_REDIRECTS; $redirect++) {
            abort_unless($this->isAllowedPdfUrl($url), 404, 'Host dokumen tidak diizinkan.');

            try {
                $response = Http::connectTimeout(5)
                    ->timeout(60)
                    ->withOptions([
                        'allow_redirects' => false,
                        'stream' => true,
                    ])
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36',
                        'Referer' => $referer,
                        'Accept' => 'application/pdf',
                    ])
                    ->get($url);
            } catch (ConnectionException $exception) {
                report($exception);
                abort(502, 'Dokumen PDF tidak dapat dijangkau saat ini.');
            }

            if (!in_array($response->status(), [301, 302, 303, 307, 308], true)) {
                break;
            }

            abort_if(
                $redirect === self::MAX_LIBRARY_PDF_REDIRECTS,
                502,
                'Terlalu banyak pengalihan saat mengambil dokumen PDF.'
            );

            $location = $response->header('Location');
            abort_unless(is_string($location) && $location !== '', 502, 'Pengalihan dokumen PDF tidak valid.');

            $response->toPsrResponse()->getBody()->close();

            try {
                $url = (string) UriResolver::resolve(new Uri($url), new Uri($location));
            } catch (\InvalidArgumentException $exception) {
                abort(502, 'Pengalihan dokumen PDF tidak valid.');
            }

            abort_unless($this->isAllowedPdfUrl($url, $allowedHosts), 502, 'Pengalihan menuju host dokumen yang tidak diizinkan.');
        }

        abort_unless($response->successful(), 502, 'Gagal mengambil dokumen PDF dari server sumber.');

        $contentType = strtolower(trim(explode(';', (string) $response->header('Content-Type'))[0]));
        abort_unless($contentType === 'application/pdf', 415, 'Server sumber tidak mengirim dokumen PDF.');

        $contentLength = $response->header('Content-Length');
        abort_if(
            is_numeric($contentLength) && (int) $contentLength > $maxBytes,
            413,
            'Ukuran dokumen PDF melebihi batas.'
        );

        $stream = $response->toPsrResponse()->getBody();
        $body = '';
        $tooLarge = false;

        try {
            if ($stream->getSize() !== null && $stream->getSize() > $maxBytes) {
                $tooLarge = true;
            } else {
                while (!$stream->eof()) {
                    $remaining = $maxBytes + 1 - strlen($body);
                    $chunk = $stream->read(min(1024 * 1024, $remaining));
                    if ($chunk === '') {
                        break;
                    }

                    $body .= $chunk;
                    if (strlen($body) > $maxBytes) {
                        $tooLarge = true;
                        break;
                    }
                }
            }
        } catch (\RuntimeException $exception) {
            report($exception);
            abort(502, 'Dokumen PDF tidak dapat dibaca.');
        } finally {
            $stream->close();
        }

        abort_if($tooLarge, 413, 'Ukuran dokumen PDF melebihi batas.');
        abort_unless($this->isPdfContent($body), 415, 'Server sumber mengirim konten yang bukan PDF.');

        if (!is_dir($cacheDir) && !mkdir($cacheDir, 0755, true) && !is_dir($cacheDir)) {
            Log::warning('Tidak dapat membuat direktori cache PDF perpustakaan.');
        } else {
            if (file_put_contents($cacheFile, $body, LOCK_EX) === false) {
                Log::warning('Tidak dapat menyimpan cache PDF perpustakaan.');
            }
        }

        return response($body, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $disposition . '; filename="' . $safeName . '"',
            'Content-Length' => strlen($body),
            'Cache-Control' => 'public, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function serveLocalPdf(string $url, string $safeName, string $disposition)
    {
        if (
            str_starts_with($url, '//') ||
            str_contains($url, '\\') ||
            str_contains($url, "\0") ||
            in_array('..', explode('/', trim($url, '/')), true)
        ) {
            abort(404, 'Tautan dokumen lokal tidak valid.');
        }

        $relativePath = ltrim($url, '/');
        if (str_starts_with($relativePath, 'storage/')) {
            $relativePath = substr($relativePath, strlen('storage/'));
            $path = Storage::disk('public')->path($relativePath);
            $root = realpath(Storage::disk('public')->path(''));
        } else {
            $path = public_path($relativePath);
            $root = realpath(public_path());
        }

        $resolvedPath = realpath($path);
        abort_unless($resolvedPath && $root, 404, 'File lokal tidak ditemukan.');

        $rootPrefix = rtrim($root, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        abort_unless(str_starts_with($resolvedPath, $rootPrefix), 404, 'Tautan dokumen lokal tidak valid.');
        abort_unless(is_file($resolvedPath), 404, 'File lokal tidak ditemukan.');

        $size = filesize($resolvedPath);
        abort_unless(
            $size !== false && $size > 0 && $size <= (int) config('services.library_pdf_proxy.max_bytes'),
            413,
            'Ukuran dokumen PDF melebihi batas.'
        );

        $header = file_get_contents($resolvedPath, false, null, 0, 1024);
        abort_unless(
            mime_content_type($resolvedPath) === 'application/pdf' &&
            is_string($header) &&
            $this->isPdfContent($header),
            415,
            'File lokal bukan dokumen PDF.'
        );

        return response()->file($resolvedPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $disposition . '; filename="' . $safeName . '"',
            'Cache-Control' => 'public, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function isAllowedPdfUrl(string $url, ?array $allowedHosts = null): bool
    {
        $parts = parse_url($url);
        if (
            !is_array($parts) ||
            strtolower($parts['scheme'] ?? '') !== 'https' ||
            empty($parts['host']) ||
            isset($parts['user']) ||
            isset($parts['pass']) ||
            (isset($parts['port']) && (int) $parts['port'] !== 443)
        ) {
            return false;
        }

        $host = strtolower(rtrim($parts['host'], '.'));
        foreach ($allowedHosts ?? config('services.library_pdf_proxy.allowed_hosts', []) as $allowedHost) {
            $allowedHost = strtolower(trim((string) $allowedHost));
            if ($allowedHost === '') {
                continue;
            }

            if ($allowedHost[0] === '.') {
                $suffix = substr($allowedHost, 1);
                if ($host !== $suffix && str_ends_with($host, $allowedHost)) {
                    return true;
                }
            } elseif ($host === $allowedHost) {
                return true;
            }
        }

        return false;
    }

    private function pdfReferer(string $url): string
    {
        $parts = parse_url($url);
        $origin = 'https://' . ($parts['host'] ?? '');
        if (preg_match('#/flipbook/pdf/(\d+)#i', $parts['path'] ?? '', $match)) {
            return $origin . '/flipbook/baca/' . $match[1];
        }

        return $origin . '/';
    }

    private function isPdfContent(string $body): bool
    {
        return str_starts_with(ltrim(substr($body, 0, 1024)), '%PDF-');
    }
}
