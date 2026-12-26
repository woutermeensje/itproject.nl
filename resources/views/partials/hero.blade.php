{{-- Introblok bovenaan de homepage: zelfde opbouw als de homepage van Studentinhuren.nl.
     Links een vlak in de primaire kleur met titel, intro en knoppen; rechts een afbeelding met schuine rand. --}}
<section class="hero">
    <div class="hero__left">
        <h1 class="hero__title">{{ $title }}</h1>
        @if ($lead)
            <p class="hero__intro">{{ $lead }}</p>
        @endif
        <div class="hero__actions">
            <a href="{{ site_url('informatie-aanvragen') }}" class="btn btn-accent">Informatie aanvragen</a>
            <a href="{{ site_url('diensten') }}" class="btn btn-violet">Diensten</a>
        </div>
    </div>

    @if ($image)
        <img class="hero__image" src="{{ $image }}" alt="{{ $imageAlt ?? '' }}" width="1400" height="933" fetchpriority="high" decoding="async">
    @endif
</section>
