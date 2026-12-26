@props([
    'title' => null,
    'description' => null,
    'canonical' => null,
    'noindex' => false,
    'ogImage' => null,
    'ogType' => 'website',
    'breadcrumbs' => [],
    'showBreadcrumbs' => true, // false: de pagina zet het kruimelpad zelf neer (bijv. onder het introblok)
    'organization' => false,
])

@php
    $pageTitle = $title ?: config('site.name');
    $canonicalUrl = $canonical ?? rtrim(url()->current(), '/').'/';
    $ogImageUrl = $ogImage ? (str_starts_with($ogImage, 'http') ? $ogImage : url($ogImage)) : null;
    $company = config('site.company');
@endphp
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google-site-verification" content="I0emfnkjrfkxvLOebYLVDnWbNucbHVyu2OPifL3TZcM">
    <title>{{ $pageTitle }}</title>
    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif
    @if ($noindex)
        <meta name="robots" content="noindex, follow">
    @else
        <link rel="canonical" href="{{ $canonicalUrl }}">
    @endif
    <meta property="og:locale" content="nl_NL">
    <meta property="og:site_name" content="{{ config('site.name') }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    @if ($description)
        <meta property="og:description" content="{{ $description }}">
    @endif
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @if ($ogImageUrl)
        <meta property="og:image" content="{{ $ogImageUrl }}">
    @endif
    <meta name="twitter:card" content="{{ $ogImageUrl ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    @if ($description)
        <meta name="twitter:description" content="{{ $description }}">
    @endif
    @if ($ogImageUrl)
        <meta name="twitter:image" content="{{ $ogImageUrl }}">
    @endif
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preload" href="/fonts/Balgin-Bold.woff2" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if (count($breadcrumbs))
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect([['label' => 'Home', 'url' => site_url()], ...$breadcrumbs])
                ->values()
                ->map(fn ($crumb, $i) => array_filter([
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $crumb['label'],
                    'item' => $crumb['url'] ?? null,
                ]))->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
    @if ($organization)
        @php(preg_match('~^(.+?),\s*(\d{4}\s?[A-Z]{2})\s+(.+)$~', $company['address'], $address))
        <script type="application/ld+json">{!! json_encode(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $company['name'],
            'url' => site_url(),
            'email' => $company['email'],
            'telephone' => $company['phone_link'],
            'address' => $address ? [
                '@type' => 'PostalAddress',
                'streetAddress' => $address[1],
                'postalCode' => $address[2],
                'addressLocality' => $address[3],
                'addressCountry' => 'NL',
            ] : null,
        ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
    {{ $head ?? '' }}
</head>
<body>
    <a href="#inhoud" class="skip-link">Ga naar de inhoud</a>
    @include('partials.header')
    <main id="inhoud">
        @if ($showBreadcrumbs && count($breadcrumbs))
            @include('partials.breadcrumbs', ['items' => $breadcrumbs])
        @endif
        {{ $slot }}
    </main>
    @include('partials.footer')
</body>
</html>
