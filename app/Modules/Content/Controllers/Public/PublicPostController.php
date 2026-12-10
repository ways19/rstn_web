<?php

namespace App\Modules\Content\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Setting;
use App\Modules\Content\Services\PostService;
use Illuminate\Http\Request;

class PublicPostController extends Controller
{
    public function __construct(
        protected PostService $postService
    ) {}

    /**
     * Warta & Berita Resmi Rumah Sakit
     * Khusus menampilkan berita kegiatan, siaran pers, dan aktivitas RSUD
     */
    public function news(Request $request)
    {
        $category = $request->query('kategori');
        $search = $request->query('q');

        // Filter ketat: Hanya kategori Berita RS (Kecualikan Artikel Kesehatan & Edukasi yang berada di Media > Edukasi Kesehatan)
        $query = Post::where('is_published', true)
            ->where(function ($q) {
                $q->where('category', 'like', '%Berita%')
                  ->orWhere(function ($sub) {
                      $sub->where('category', 'not like', '%Artikel%')
                          ->where('category', 'not like', '%Edukasi%');
                  });
            });

        if ($category && $category !== 'semua') {
            $query->where('category', $category);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $newsList = $query->latest('published_at')->latest('id')->paginate(12)->withQueryString();

        $popularNews = Post::where('is_published', true)
            ->where('category', 'like', '%Berita%')
            ->orderBy('views', 'desc')
            ->take(3)
            ->get();

        $headerTitle = Setting::get('news_header_title', 'Berita & Publikasi Resmi');
        $headerDesc = Setting::get('news_header_desc', 'Informasi aktual seputar aktivitas pelayanan, pengumuman resmi, dan kegiatan RSUD R.A.A. Tjokronegoro Purworejo');

        return view('public.content.news.index', compact('newsList', 'category', 'popularNews', 'search', 'headerTitle', 'headerDesc'));
    }

    /**
     * Detail Berita & Publikasi
     */
    public function newsDetail(string $slug)
    {
        $data = $this->postService->getNewsDetailWithRelated($slug, 5);
        $item = $data['item'];
        $isEdu = stripos($item->category, 'Artikel') !== false || stripos($item->category, 'Edukasi') !== false;

        // Jika rute yang diakses adalah /berita/{slug} padahal artikel ini adalah Edukasi Kesehatan,
        // redirect secara rapi ke URL edukasi kesehatan
        if ($isEdu && request()->routeIs('news.detail')) {
            return redirect()->route('education.detail', $slug, 301);
        }

        return view('public.content.news.detail', $data);
    }
}
