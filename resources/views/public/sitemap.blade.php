{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">

    {{-- 1. Homepage --}}
    @foreach(['ar', 'en'] as $loc)
    <url>
        <loc>{{ route('public.home', ['locale' => $loc]) }}</loc>
        <xhtml:link rel="alternate" hreflang="ar" href="{{ route('public.home', ['locale' => 'ar']) }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('public.home', ['locale' => 'en']) }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('public.home', ['locale' => 'ar']) }}"/>
        <lastmod>{{ $siteUpdated }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    @endforeach

    {{-- 2. Faculty Directory --}}
    @foreach(['ar', 'en'] as $loc)
    <url>
        <loc>{{ route('public.faculty.index', ['locale' => $loc]) }}</loc>
        <xhtml:link rel="alternate" hreflang="ar" href="{{ route('public.faculty.index', ['locale' => 'ar']) }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('public.faculty.index', ['locale' => 'en']) }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('public.faculty.index', ['locale' => 'ar']) }}"/>
        <lastmod>{{ $siteUpdated }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    @endforeach

    {{-- 3. Individual Faculty Profiles (Critical for Webometrics & University Rankings) --}}
    @foreach($facultyMembers as $member)
        @foreach(['ar', 'en'] as $loc)
        <url>
            <loc>{{ route('public.faculty.show', ['locale' => $loc, 'slug' => $member->slug]) }}</loc>
            <xhtml:link rel="alternate" hreflang="ar" href="{{ route('public.faculty.show', ['locale' => 'ar', 'slug' => $member->slug]) }}"/>
            <xhtml:link rel="alternate" hreflang="en" href="{{ route('public.faculty.show', ['locale' => 'en', 'slug' => $member->slug]) }}"/>
            <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('public.faculty.show', ['locale' => 'ar', 'slug' => $member->slug]) }}"/>
            <lastmod>{{ $member->updated_at?->toAtomString() ?? $siteUpdated }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.9</priority>
        </url>
        @endforeach
    @endforeach

    {{-- 4. Academic Programs / Departments --}}
    @foreach(['ar', 'en'] as $loc)
    <url>
        <loc>{{ route('public.departments.index', ['locale' => $loc]) }}</loc>
        <xhtml:link rel="alternate" hreflang="ar" href="{{ route('public.departments.index', ['locale' => 'ar']) }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('public.departments.index', ['locale' => 'en']) }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('public.departments.index', ['locale' => 'ar']) }}"/>
        <lastmod>{{ $siteUpdated }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach

    @foreach($departments as $dept)
        @foreach(['ar', 'en'] as $loc)
        <url>
            <loc>{{ route('public.departments.show', ['locale' => $loc, 'slug' => $dept->slug]) }}</loc>
            <xhtml:link rel="alternate" hreflang="ar" href="{{ route('public.departments.show', ['locale' => 'ar', 'slug' => $dept->slug]) }}"/>
            <xhtml:link rel="alternate" hreflang="en" href="{{ route('public.departments.show', ['locale' => 'en', 'slug' => $dept->slug]) }}"/>
            <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('public.departments.show', ['locale' => 'ar', 'slug' => $dept->slug]) }}"/>
            <lastmod>{{ $dept->updated_at?->toAtomString() ?? $siteUpdated }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.8</priority>
        </url>
        @endforeach
    @endforeach

    {{-- 5. Scholarly Publications --}}
    @foreach(['ar', 'en'] as $loc)
    <url>
        <loc>{{ route('public.publications.index', ['locale' => $loc]) }}</loc>
        <xhtml:link rel="alternate" hreflang="ar" href="{{ route('public.publications.index', ['locale' => 'ar']) }}"/>
        <xhtml:link rel="alternate" hreflang="en" href="{{ route('public.publications.index', ['locale' => 'en']) }}"/>
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route('public.publications.index', ['locale' => 'ar']) }}"/>
        <lastmod>{{ $siteUpdated }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach

</urlset>
