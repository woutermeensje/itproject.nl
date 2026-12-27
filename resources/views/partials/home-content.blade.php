{{-- Alles onder de hero op de homepage, binnen 1200px. De teksten komen uit de database (zie home_sections() in app/helpers.php). --}}
@php
    $texts = collect($sections)->where('type', 'text')->values();
    $feature = $texts->first();
@endphp
<div class="home container">
    @foreach ($sections as $section)
        @if ($section['type'] === 'intro')
            <section class="home-clients">
                <h2 class="home-title">{!! $section['title'] !!}</h2>
                {!! $section['logos'] !!}
            </section>
            {!! $section['cards'] !!}
        @elseif ($section['type'] === 'cta')
            <section class="blok home-cta">
                <div>
                    <h2 class="home-title">{!! $section['title'] !!}</h2>
                    {!! $section['body'] !!}
                </div>
                <div class="actions">
                    {!! $section['button'] !!}
                    @if ($moreUrl = config('seo.card_links')[mb_strtolower($section['more'])] ?? null)
                        <a href="{{ $moreUrl }}" class="btn btn-ghost">{{ $section['more'] }}</a>
                    @endif
                </div>
            </section>
        @elseif ($section['type'] === 'contact')
            <section class="blok home-split">
                <div class="home-split__text">
                    <h2 class="home-title">{!! $section['title'] !!}</h2>
                    @include('partials.contact-details')
                </div>
                {!! $section['image'] !!}
            </section>
        @endif
    @endforeach

    @if ($feature)
        <section class="blok home-split home-split--reverse">
            <div class="home-split__text">
                <h2 class="home-title">{!! $feature['title'] !!}</h2>
                {!! $feature['body'] !!}
            </div>
            <img src="{{ config('seo.home_feature_image') }}"
                srcset="{{ config('seo.home_feature_image') }} 1024w, /images/itproject-team-overleg-opdrachtgever-640.webp 640w"
                sizes="(max-width: 860px) 100vw, 600px" width="1024" height="683" loading="lazy" decoding="async"
                alt="{{ config('seo.image_alts')['ChatGPT-Image-Feb-5-2026-04_21_55-PM'] }}">
        </section>
    @endif

    @if ($texts->count() > 1)
        <div class="home-texts">
            @foreach ($texts->skip(1) as $section)
                <section class="blok home-text">
                    <h2 class="home-title">{!! $section['title'] !!}</h2>
                    {!! $section['body'] !!}
                </section>
            @endforeach
        </div>
    @endif
</div>
