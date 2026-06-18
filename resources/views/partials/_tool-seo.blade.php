
@push('head')
    @php
        $canonicalUrl = url()->current();
        $ogImage = $tool['og_image'] ?? asset('images/toolnester-og-default.png');
        $metaTitle = $tool['meta_title'] ?? ($tool['name'] . ' - Free Online Tool | ToolNester');
        $metaDescription = $tool['meta_description'] ?? ($tool['short_description'] ?? $tool['description'] ?? 'Free online tool');
    @endphp

    <link rel="canonical" href="{{ $canonicalUrl }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:site_name" content="ToolNester">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    {{-- Structured data: SoftwareApplication, helps eligibility for rich results --}}
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => $tool['name'] ?? '',
        'description' => $metaDescription,
        'applicationCategory' => 'UtilitiesApplication',
        'operatingSystem' => 'Any',
        'url' => $canonicalUrl,
        'offers' => [
            '@type' => 'Offer',
            'price' => '0',
            'priceCurrency' => 'USD',
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => (string) ($tool['rating'] ?? '4.8'),
            'ratingCount' => (string) max(1, (int) ($tool['usage_count'] ?? 1)),
        ],
    ], JSON_UNESCAPED_SLASHES) !!}
    </script>

    {{-- Breadcrumb structured data --}}
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $tool['category'] ?? 'Tools', 'item' => url('/tools/category/' . ($tool['category_slug'] ?? ''))],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $tool['name'] ?? '', 'item' => $canonicalUrl],
        ],
    ], JSON_UNESCAPED_SLASHES) !!}
    </script>
@endpush