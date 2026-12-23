@php
    $isHome = $page->isHome();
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
@endphp
<x-layouts.app :title="$title" :description="$description" :canonical="$page->url()" :noindex="$page->isNoindex()" :og-image="$ogImage" :breadcrumbs="$isHome ? [] : page_breadcrumbs($page)" :organization="$isHome">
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
    @else
    <article class="section">
        <div class="container">
            @if (! $contentHasH1)
                <h1 class="page-title">{{ $page->title }}</h1>
            @endif

            @if ($hasContent)
                <div class="prose">{!! content_blocks($content) !!}</div>
            @else
                {{-- Lege pagina in WordPress: niet leeg laten, wel duidelijk zijn. --}}
                <p class="empty blok content-blok">Op deze pagina komt binnenkort meer informatie. Wil je nu al iets weten? Bel <a href="tel:{{ config('site.company.phone_link') }}">{{ config('site.company.phone') }}</a> of <a href="{{ site_url('project-bespreken') }}">bespreek je project</a>.</p>
            @endif
        </div>
    </article>
    @endif

    @if ($page->has_form)
        <section class="section section--tight">
            <div class="container">
                @include('partials.contact-form', ['source' => $page->url(), 'withSubject' => $page->path === 'project-bespreken'])
            </div>
        </section>
    @elseif (! $isHome && $page->path !== 'contact')
        @include('partials.cta')
    @endif
</x-layouts.app>
