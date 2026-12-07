{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <!-- Main Menus & Static Pages -->
    @foreach($staticUrls as $entry)
    <url>
        <loc>{{ $entry['loc'] }}</loc>
        <lastmod>{{ $entry['lastmod'] }}</lastmod>
        <changefreq>{{ $entry['changefreq'] }}</changefreq>
        <priority>{{ $entry['priority'] }}</priority>
    </url>
    @endforeach

    <!-- Services Dynamic URLs -->
    @foreach($services as $svc)
    @php
        $svcSlug = is_array($svc) ? ($svc['slug'] ?? null) : $svc->slug;
        $svcUpdated = is_array($svc) ? ($svc['updated_at'] ?? null) : ($svc->updated_at ?? null);
        $svcLastmod = $svcUpdated ? \Illuminate\Support\Carbon::parse($svcUpdated)->toDateString() : date('Y-m-d');
    @endphp
    @if($svcSlug)
    <url>
        <loc>{{ route('services.detail', $svcSlug) }}</loc>
        <lastmod>{{ $svcLastmod }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @endif
    @endforeach

    <!-- Doctors Dynamic URLs -->
    @foreach($doctors as $doc)
    @php
        $docKey = is_array($doc) ? ($doc['slug'] ?? $doc['id'] ?? null) : ($doc->slug ?? $doc->id);
        $docUpdated = is_array($doc) ? ($doc['updated_at'] ?? null) : ($doc->updated_at ?? null);
        $docLastmod = $docUpdated ? \Illuminate\Support\Carbon::parse($docUpdated)->toDateString() : date('Y-m-d');
    @endphp
    @if($docKey)
    <url>
        <loc>{{ route('doctors.detail', $docKey) }}</loc>
        <lastmod>{{ $docLastmod }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    @endif
    @endforeach

    <!-- News & Education Dynamic URLs -->
    @foreach($news as $item)
    @php
        $itemCategory = is_array($item) ? ($item['category'] ?? '') : $item->category;
        $itemSlug = is_array($item) ? ($item['slug'] ?? '') : $item->slug;
        $itemUpdated = is_array($item) ? ($item['updated_at'] ?? $item['published_at'] ?? null) : ($item->updated_at ?? $item->published_at ?? null);
        $itemLastmod = $itemUpdated ? \Illuminate\Support\Carbon::parse($itemUpdated)->toDateString() : date('Y-m-d');
        $isEdu = stripos((string) $itemCategory, 'Artikel') !== false || stripos((string) $itemCategory, 'Edukasi') !== false;
        $urlLoc = $isEdu ? route('education.detail', $itemSlug) : route('news.detail', $itemSlug);
    @endphp
    @if($itemSlug)
    <url>
        <loc>{{ $urlLoc }}</loc>
        <lastmod>{{ $itemLastmod }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    @endif
    @endforeach

    <!-- Offers & Promotions -->
    @foreach($offers ?? [] as $offer)
    @if(!empty($offer->slug))
    <url>
        <loc>{{ route('offers.show', $offer->slug) }}</loc>
        <lastmod>{{ $offer->updated_at ? $offer->updated_at->toDateString() : date('Y-m-d') }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    @endif
    @endforeach

    <!-- Diklat Programs -->
    @foreach($diklatPrograms ?? [] as $program)
    <url>
        <loc>{{ route('information.diklat.detail', $program) }}</loc>
        <lastmod>{{ $program->updated_at ? $program->updated_at->toDateString() : date('Y-m-d') }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>
    @endforeach
</urlset>
