{{-- Zijbalk van de dienstpagina's: één blok met het formulier, de andere diensten, projecten en tarieven. --}}
@php
    $services = collect(config('site.menu'))->firstWhere('url', '/diensten/')['children'];
    $otherServices = collect($services)->where('url', '!=', '/'.$page->path.'/');
@endphp
<aside class="blok service__side" aria-label="Contact en meer informatie">
    @include('partials.contact-form', ['source' => $page->url()])

    <nav class="service__block" aria-labelledby="zijbalk-diensten">
        <h2 class="service__title" id="zijbalk-diensten">Onze diensten</h2>
        <ul class="service__links">
            @foreach ($otherServices as $item)
                <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
            @endforeach
            <li><a href="{{ site_url('diensten') }}">Alle diensten</a></li>
        </ul>
    </nav>

    <nav class="service__block" aria-labelledby="zijbalk-projecten">
        <h2 class="service__title" id="zijbalk-projecten">Projecten</h2>
        <ul class="service__links">
            <li><a href="{{ site_url('project-kinderopvang-2samen') }}">Kinderopvang 2Samen</a></li>
            <li><a href="{{ site_url('projecten') }}">Alle projecten</a></li>
        </ul>
    </nav>

    <section class="service__block">
        <h2 class="service__title">Tarieven</h2>
        <p>Benieuwd naar de tarieven? Neem dan even contact met ons op. Wij kunnen vaak binnen een uur duidelijkheid geven over de tarieven voor jouw project.</p>
        <a href="{{ site_url('informatie-aanvragen') }}" class="btn btn-ghost">Informatie aanvragen</a>
    </section>
</aside>
