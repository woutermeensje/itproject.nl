@php
    $isHome = $page->isHome();
    $body = new \App\Support\PageContent($page);
    $service = $isHome ? null : $body->hero;
    $breadcrumbs = $isHome ? [] : page_breadcrumbs($page);
    $description = $page->metaDescription();
    $preview = $body->preview();
    $content = $body->html;
    $pageType = match ($page->path) {
        'contact', 'planning' => 'ContactPage',
        'ons-team' => 'AboutPage',
        'diensten', 'projecten', 'merken' => 'CollectionPage',
        default => 'WebPage',
    };
    $serviceName = $description && $page->parentPath() === 'diensten' ? $page->title : null;
    $contentHasH1 = str_contains($content, '<h1');
    $hasContent = trim(strip_tags($content)) !== '' || str_contains($content, '<img');
    // Deze twee pagina's hebben dezelfde inhoud: zelfde tekst, zelfde formulier met onderwerpkeuze.
    $isRequestPage = in_array($page->path, ['project-bespreken', 'informatie-aanvragen'], true);
    // Contact en planning tonen altijd het formulier naast de tekst.
    $isSplit = $pageType === 'ContactPage' || ($isRequestPage && $page->has_form && $contentHasH1);
    if ($isSplit && ! $contentHasH1) {
        // De paginatitel komt in het linkerblok; een eerste kop met dezelfde tekst vervalt, anders staat die er dubbel.
        $content = '<h1>'.e($page->title).'</h1>'.preg_replace('~^\s*<h2>\s*'.preg_quote(e($page->title), '~').'\s*</h2>~iu', '', $content);
    }
@endphp
<x-layouts.app :title="$page->metaTitle()" :description="$description" :canonical="$page->url()"
    :noindex="$page->isNoindex()" :og-image="$preview['image']" :og-image-alt="$preview['alt']"
    :breadcrumbs="$breadcrumbs" :show-breadcrumbs="! $service" :organization="$isHome"
    :page-type="$pageType" :service-name="$serviceName">
    @if ($isHome)
        @include('partials.hero', [
            'title' => $page->title,
            'lead' => 'Je IT project uitbesteden? Het team van ITproject.nl verzorgt hardware uitrol, migraties, ICT verhuizingen en floorwalkers.',
            'image' => $body->hero['image'],
            'imageAlt' => $body->hero['alt'],
        ])
        @include('partials.home-content', ['sections' => $body->sections])
    @elseif ($service)
        @include('partials.service-page', ['sections' => $body->sections])
    @elseif ($isSplit)
        {{-- Tekst en formulier als twee blokken naast elkaar --}}
        <article class="section">
            <div class="container split">
                <section class="blok content-blok">
                    <div class="prose">{!! $content !!}</div>
                    @if ($page->path === 'planning')
                        @include('partials.contact-details')
                    @endif
                </section>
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
                <div class="prose">
                    {!! content_blocks($content) !!}
                    @if ($page->path === 'diensten')
                        <nav class="blok content-blok" aria-label="Meer diensten">
                            <ul>
                                <li><a href="{{ site_url('hardware-inventarisatie') }}">Hardware inventarisatie</a></li>
                                <li><a href="{{ site_url('werkplek-inrichting') }}">Werkplek inrichting</a></li>
                                <li><a href="{{ site_url('bureaukabels-laten-wegwerken') }}">Bureaukabels laten wegwerken</a></li>
                            </ul>
                        </nav>
                    @endif
                </div>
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
