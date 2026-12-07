<?php

namespace App\Modules\Navigation\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Models\SiPutriArchive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PublicSearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        $activeTab = (string) $request->query('kategori', 'semua');

        $doctors = collect();
        $services = collect();
        $news = collect();
        $educations = collect();
        $pages = collect();
        $archives = collect();

        if ($query !== '') {
            $like = '%' . $query . '%';

            $doctors = Doctor::where('is_active', true)
                ->where(function ($q) use ($like) {
                    $q->where('name', 'like', $like)
                        ->orWhere('speciality', 'like', $like)
                        ->orWhere('sub_speciality', 'like', $like)
                        ->orWhere('poli', 'like', $like)
                        ->orWhere('clinical_profile', 'like', $like)
                        ->orWhere('schedule', 'like', $like);
                })
                ->orderBy('order')
                ->orderBy('name')
                ->take(24)
                ->get();

            $services = Service::where('is_active', true)
                ->where(function ($q) use ($like) {
                    $q->where('title', 'like', $like)
                        ->orWhere('category', 'like', $like)
                        ->orWhere('tag', 'like', $like)
                        ->orWhere('excerpt', 'like', $like)
                        ->orWhere('description', 'like', $like);
                })
                ->orderBy('order')
                ->orderBy('title')
                ->take(24)
                ->get();

            $news = Post::where('is_published', true)
                ->where(function ($q) {
                    $q->where('category', 'like', '%Berita%')
                        ->orWhere(function ($sub) {
                            $sub->where('category', 'not like', '%Artikel%')
                                ->where('category', 'not like', '%Edukasi%');
                        });
                })
                ->where(function ($q) use ($like) {
                    $q->where('title', 'like', $like)
                        ->orWhere('excerpt', 'like', $like)
                        ->orWhere('content', 'like', $like)
                        ->orWhere('category', 'like', $like);
                })
                ->latest('published_at')
                ->latest('id')
                ->take(24)
                ->get();

            $educations = Post::where('is_published', true)
                ->where(function ($q) {
                    $q->where('category', 'like', '%Artikel%')
                        ->orWhere('category', 'like', '%Edukasi%');
                })
                ->where(function ($q) use ($like) {
                    $q->where('title', 'like', $like)
                        ->orWhere('excerpt', 'like', $like)
                        ->orWhere('content', 'like', $like)
                        ->orWhere('category', 'like', $like);
                })
                ->latest('published_at')
                ->latest('id')
                ->take(24)
                ->get();

            $pages = Page::where('is_active', true)
                ->where(function ($q) use ($like) {
                    $q->where('title', 'like', $like)
                        ->orWhere('slug', 'like', $like)
                        ->orWhere('category', 'like', $like)
                        ->orWhere('description', 'like', $like)
                        ->orWhere('content', 'like', $like);
                })
                ->orderBy('title')
                ->take(24)
                ->get()
                ->map(function (Page $page) {
                    $page->public_url = $this->resolvePageUrl($page->slug);
                    $page->snippet = trim(strip_tags((string) ($page->description ?: $page->content)));
                    return $page;
                });

            if (Schema::hasTable('si_putri_archives')) {
                $archives = SiPutriArchive::where('is_active', true)
                    ->where(function ($q) use ($like) {
                        $q->where('title', 'like', $like)
                            ->orWhere('document_number', 'like', $like)
                            ->orWhere('category', 'like', $like)
                            ->orWhere('unit', 'like', $like)
                            ->orWhere('description', 'like', $like);
                    })
                    ->orderByDesc('year')
                    ->latest('id')
                    ->take(24)
                    ->get();
            }
        }

        $totalResults = $doctors->count()
            + $services->count()
            + $news->count()
            + $educations->count()
            + $pages->count()
            + $archives->count();

        return view('public.search.index', compact(
            'query',
            'activeTab',
            'doctors',
            'services',
            'news',
            'educations',
            'pages',
            'archives',
            'totalResults'
        ));
    }

    private function resolvePageUrl(string $slug): string
    {
        return match ($slug) {
            'profil-ppid' => route('ppid.profile'),
            'sk-tim-ppid' => route('ppid.profile.team'),
            'struktur-ppid' => route('ppid.profile.structure'),
            'tugas-fungsi-ppid' => route('ppid.profile.duties'),
            'maklumat-pelayanan-informasi' => route('ppid.profile.statement'),
            'informasi-berkala' => route('ppid.information.periodic'),
            'informasi-serta-merta' => route('ppid.information.immediate'),
            'informasi-setiap-saat' => route('ppid.information.anytime'),
            'informasi-dikecualikan' => route('ppid.information.excluded'),
            'permintaan-informasi' => route('ppid.request.information'),
            'pengajuan-keberatan' => route('ppid.request.objection'),
            'lacak-permohonan' => route('ppid.request.track'),
            'statistik-permohonan-informasi' => route('ppid.request.statistics'),
            'rujukan-gawat-darurat' => route('information.emergency-referral'),
            'alur-pendaftaran' => route('information.registration-flow'),
            'tata-tertib-jam-berkunjung' => route('information.visiting-rules'),
            'faq' => route('information.faq'),
            'diklat' => route('information.training'),
            'pendidikan-pelatihan' => route('information.education'),
            'fasilitas' => route('information.facilities'),
            'akreditasi' => route('information.accreditation'),
            'dokumentasi' => route('information.documentation'),
            'pengaduan-online-pasien' => route('aduan.pengaduan.online.pasien'),
            'lapor-benturan-kepentingan' => route('aduan.lapor.benturan.kepentingan'),
            'whistle-blowing-system' => route('aduan.whistle.blowing.system'),
            'unit-pengendalian-gratifikasi' => route('aduan.upg'),
            default => url($slug),
        };
    }
}
