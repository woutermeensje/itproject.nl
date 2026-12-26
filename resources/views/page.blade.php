@php
    $isHome = $page->isHome();
    $service = config('site.services')[$page->path] ?? null;
    $breadcrumbs = $isHome ? [] : page_breadcrumbs($page);
    // SEO uit config/seo.php gaat voor; daarna wat Yoast had (zie SEO.md).
    $seo = config('seo.pages')[$page->path] ?? [];
    $title = $seo['title'] ?? $page->title.' - '.config('site.name');
    // Staat de pagina in config/seo.php zonder beschrijving, dan bewust geen beschrijving (Google kiest dan zelf).
    $description = $seo ? ($seo['description'] ?? null) : with_contact_email($page->seo_description);
    // Een logo is geen goede deelafbeelding (Yoast pakte vaak het eerste logo op de pagina).
    // Lokale WebP als die er is (grootste versie), anders de standaardafbeelding.
    $ogImage = $page->image && ! preg_match('~logo~i', $page->image) ? collect(local_image($page->image))->first() : null;
    $ogImage ??= config('seo.default_image');
    $content = page_html($page->content, keepFirstH1: ! $isHome);
    $contentHasH1 = str_contains($content, '<h1');
    $hasContent = trim(strip_tags($content)) !== '' || str_contains($content, '<img');
    // Deze twee pagina's hebben dezelfde inhoud: zelfde tekst, zelfde formulier met onderwerpkeuze.
    $isRequestPage = in_array($page->path, ['project-bespreken', 'informatie-aanvragen'], true);
    // Tekst links, formulier rechts. Op /contact/ staat het formulier er altijd, ook al had de oude site dat daar niet.
    $isSplit = $page->path === 'contact' || ($isRequestPage && $page->has_form && $contentHasH1);
    if ($isSplit && ! $contentHasH1) {
        // De paginatitel komt in het linkerblok; een eerste kop met dezelfde tekst vervalt, anders staat die er dubbel.
        $content = '<h1>'.e($page->title).'</h1>'.preg_replace('~^\s*<h2>\s*'.preg_quote(e($page->title), '~').'\s*</h2>~iu', '', $content);
    }
@endphp
<x-layouts.app :title="$title" :description="$description" :canonical="$page->url()" :noindex="$page->isNoindex()" :og-image="$ogImage" :breadcrumbs="$breadcrumbs" :show-breadcrumbs="! $service" :organization="$isHome">
    @if ($isHome)
        @include('partials.hero', [
            'title' => $page->title,
            'lead' => 'Jouw IT werkzaamheden uitbesteden? Bekijk de mogelijkheden via het team van ITproject.nl.',
            'image' => '/images/homepage-itproject.webp',
            'imageAlt' => 'Team van ITproject.nl aan het werk op een kantoor',
        ])
    @endif

    @if ($isHome)
        @include('partials.home-content', ['sections' => home_sections($content)])
    @elseif ($service)
        @include('partials.service-page', ['sections' => service_sections($content, $page->title)])
    @elseif ($isSplit)
        {{-- Tekst en formulier als twee blokken naast elkaar --}}
        <article class="section">
            <div class="container split">
                <section class="blok content-blok prose">{!! $content !!}</section>
                @include('partials.contact-form', ['source' => $page->url(), 'withSubject' => $isRequestPage])
            </div>
        </article>
    @else
    <article class="section">
        <div class="container">
            @if (! $contentHasH1)
                <h1 class="page-title">{{ $page->title }}</h1>
            @endif

            @if ($hasContent)
                <div class="prose">{!! content_blocks($content) !!}</div>
            @else
                <div class="blok content-blok">@include('partials.empty-page')</div>
            @endif
        </div>
    </article>
    @endif

    @if ($page->has_form && ! $isSplit && ! $service)
        <section class="section section--tight">
            <div class="container">
                @include('partials.contact-form', ['source' => $page->url(), 'withSubject' => $isRequestPage])
            </div>
        </section>
    @elseif (! $isHome && ! $isSplit && ! $service)
        @include('partials.cta')
    @endif
</x-layouts.app>
