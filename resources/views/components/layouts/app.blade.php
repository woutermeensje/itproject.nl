@props([
    'title' => null,
    'description' => null,
    'canonical' => null,
    'noindex' => false,
    'ogImage' => null,
    'ogImageAlt' => null,
    'pageType' => 'WebPage',
    'serviceName' => null,
    'ogType' => 'website',
    'breadcrumbs' => [],
    'showBreadcrumbs' => true, // false: de pagina zet het kruimelpad zelf neer (bijv. onder het introblok)
    'organization' => false,
])

@php
    $pageTitle = $title ?: config('site.name');
    $canonicalUrl = $canonical ?? rtrim(url()->current(), '/').'/';
    $ogImageUrl = $ogImage ? (str_starts_with($ogImage, 'http') ? $ogImage : url($ogImage)) : null;
    $ogImageAlt ??= $ogImage === config('seo.default_image') ? config('seo.default_image_alt') : null;
    $imageSize = $ogImage && str_starts_with($ogImage, '/images/') && is_file(public_path($ogImage))
        ? getimagesize(public_path($ogImage)) : null;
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
    @endif
    @if ($canonical)
        <link rel="canonical" href="{{ $canonicalUrl }}">
    @endif
    @if (! $noindex)
        <link rel="describedby" type="text/plain" href="{{ route('llms') }}">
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
        @if ($imageSize)
            <meta property="og:image:width" content="{{ $imageSize[0] }}">
            <meta property="og:image:height" content="{{ $imageSize[1] }}">
            <meta property="og:image:type" content="{{ $imageSize['mime'] }}">
        @endif
        @if ($ogImageAlt)
            <meta property="og:image:alt" content="{{ $ogImageAlt }}">
        @endif
    @endif
    <meta name="twitter:card" content="{{ $ogImageUrl ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    @if ($description)
        <meta name="twitter:description" content="{{ $description }}">
    @endif
    @if ($ogImageUrl)
        <meta name="twitter:image" content="{{ $ogImageUrl }}">
        @if ($ogImageAlt)
            <meta name="twitter:image:alt" content="{{ $ogImageAlt }}">
        @endif
    @endif
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preload" href="/fonts/Balgin-Bold.woff2" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if (! $noindex)
        @include('partials.structured-data')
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
