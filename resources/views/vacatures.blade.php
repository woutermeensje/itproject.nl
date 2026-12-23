{{--
    Vacatures (vervangt /werken-bij/, /inschrijven/ en /solliciteren/).
    [TEKST WOUTER: wie je zoekt, wat het werk inhoudt, uurloon, hoe je solliciteert]
    Staat de tekst erop? Haal dan 'noindex' weg bij 'vacatures' in config/seo.php.
--}}
@php($seo = config('seo.pages.vacatures'))
<x-layouts.app :title="$seo['title']" :description="$seo['description'] ?? null" :canonical="site_url('vacatures')" :noindex="$seo['noindex'] ?? false" :og-image="config('seo.default_image')" :breadcrumbs="[['label' => 'Vacatures', 'url' => site_url('vacatures')]]">
    <article class="section">
        <div class="container">
            <h1 class="page-title">Vacatures</h1>
            <p class="empty blok content-blok">Op deze pagina komen binnenkort onze vacatures. Wil je nu al iets weten? Bel <a href="tel:{{ config('site.company.phone_link') }}">{{ config('site.company.phone') }}</a> of mail <a href="mailto:{{ config('site.company.email') }}">{{ config('site.company.email') }}</a>.</p>
        </div>
    </article>
</x-layouts.app>
