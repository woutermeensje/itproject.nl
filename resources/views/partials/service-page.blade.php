{{-- Landingspagina van een dienst (zie 'services' in config/site.php):
     introblok zoals op de homepage, daaronder links de tekst (65%) en rechts de zijbalk. --}}
@include('partials.hero', [
    'title' => $page->title,
    'lead' => $sections['intro'] ?: config('site.service_intro'),
    'image' => $service['image'],
    'imageAlt' => $service['alt'],
])

@include('partials.breadcrumbs', ['items' => $breadcrumbs])

<div class="container service">
    <article class="blok service__main prose">
        @if ($sections['body'] !== '')
            {!! $sections['body'] !!}
        @else
            @include('partials.empty-page')
        @endif

        @if ($sections['clients'] !== '')
            <section class="service__clients">{!! $sections['clients'] !!}</section>
        @endif
    </article>

    @include('partials.service-sidebar')
</div>
