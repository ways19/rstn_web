@php
    $isDirectLink = $document && $document->type === 'link' && !empty($document->url);
    $rawUrl = $isDirectLink ? trim((string) $document->url) : '';
    $isExternalLink = $isDirectLink && preg_match('#^https?://#i', $rawUrl);
    $isLocalFile = $document && $document->type === 'file' && !empty($document->file_path);

    $openInModal = false;
    $previewUrl = '';
    $originalUrl = '';
    $downloadUrl = '';
    $isUnavailable = false;
    $docHref = '#';

    if ($isLocalFile) {
        $fileUrl = \Illuminate\Support\Facades\Storage::url($document->file_path);
        $openInModal = true;
        $previewUrl = $fileUrl;
        $originalUrl = $fileUrl;
        $downloadUrl = $fileUrl;
        $docHref = $fileUrl;
    } elseif ($isExternalLink) {
        $originalUrl = $rawUrl;
        $docHref = $rawUrl;
        if (preg_match('#drive\.google\.com/file/d/([a-zA-Z0-9_-]+)#i', $rawUrl, $gm)) {
            $openInModal = true;
            $previewUrl = 'https://drive.google.com/file/d/' . $gm[1] . '/preview';
            $downloadUrl = 'https://drive.google.com/uc?export=download&id=' . $gm[1];
        } elseif (preg_match('#drive\.google\.com/open\?id=([a-zA-Z0-9_-]+)#i', $rawUrl, $gm)) {
            $openInModal = true;
            $previewUrl = 'https://drive.google.com/file/d/' . $gm[1] . '/preview';
            $downloadUrl = 'https://drive.google.com/uc?export=download&id=' . $gm[1];
        } elseif (preg_match('#drive\.google\.com/?(file/?)?$#i', $rawUrl)) {
            $openInModal = true;
            $isUnavailable = true;
        } elseif (preg_match('#\.pdf(\?.*)?$#i', $rawUrl)) {
            $openInModal = true;
            $previewUrl = $rawUrl;
            $downloadUrl = $rawUrl;
        }
    } elseif ($isDirectLink) {
        // Tautan internal halaman website (misal /tentang-kami#visi-misi, /aduan/..., /ketersediaan-kamar)
        $docHref = url($rawUrl);
    } elseif ($document) {
        $docHref = route('ppid.document.detail', $document);
    }

    $showYearBadge = $showYearBadge ?? false;
    $useYearFilter = $useYearFilter ?? false;
@endphp

<a
    href="{{ $docHref }}"
    @if ($openInModal)
        @click.prevent="window.dispatchEvent(new CustomEvent('ppid-open-preview', { detail: {
            title: @js($document->title),
            previewUrl: @js($previewUrl),
            originalUrl: @js($originalUrl),
            downloadUrl: @js($downloadUrl),
            isUnavailable: @js($isUnavailable)
        }}))"
    @elseif ($isExternalLink)
        target="_blank" rel="noopener noreferrer"
    @endif
    @if ($useYearFilter)
        x-show="matchesYear(@js((string) ($document->year ?? '')))"
    @endif
    class="group flex items-center justify-between gap-3 px-3.5 py-2 transition hover:bg-[#f7fbfb] sm:px-4 cursor-pointer"
>
    <div class="flex min-w-0 items-center gap-2.5">
        <div class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-[#e5f6f4] text-[#00a99d] transition group-hover:bg-[#d5f0ed]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13H7a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v6h6M9 13h6M9 17h6"/>
            </svg>
        </div>

        <div class="flex flex-wrap items-center gap-2 min-w-0">
            <p class="text-[13px] sm:text-sm font-medium leading-snug text-slate-800 group-hover:text-[#007b83]">
                {{ $document->title }}
            </p>
            @if ($showYearBadge && $document->year)
                <span x-show="activeYear === 'all'"
                      class="rounded-md bg-slate-100 px-2 py-0.5 text-[10.5px] font-bold text-slate-500">
                    {{ $document->year }}
                </span>
            @endif
        </div>
    </div>

    <span class="shrink-0 text-sm font-semibold text-[#007b83]">
        →
    </span>
</a>
