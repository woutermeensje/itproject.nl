{{-- Alles onder de hero op de homepage, binnen 1200px. De teksten komen uit de database (zie home_sections() in app/helpers.php). --}}
@php
    $company = config('site.company');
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
                    {!! preg_replace('~(<a [^>]*>)\s*~', '$1<i class="ph ph-phone" aria-hidden="true"></i> ', $section['button'], 1) !!}
                    @if ($moreUrl = config('seo.card_links')[mb_strtolower($section['more'])] ?? null)
                        <a href="{{ $moreUrl }}" class="btn btn-ghost"><i class="ph ph-folder-open" aria-hidden="true"></i> {{ $section['more'] }}</a>
                    @endif
                </div>
            </section>
        @elseif ($section['type'] === 'contact')
            <section class="blok home-split">
                <div class="home-split__text">
                    <h2 class="home-title">{!! $section['title'] !!}</h2>
                    <ul class="home-contact">
                        <li><i class="ph ph-phone" aria-hidden="true"></i><div><strong>Telefonisch</strong><a href="tel:{{ $company['phone_link'] }}">{{ $company['phone'] }}</a></div></li>
                        <li><i class="ph ph-envelope-simple" aria-hidden="true"></i><div><strong>E-mail</strong><a href="mailto:{{ $company['email'] }}">{{ $company['email'] }}</a></div></li>
                        <li><i class="ph ph-map-pin" aria-hidden="true"></i><div><strong>Kantoor</strong>{{ $company['address'] }}</div></li>
                        <li><i class="ph ph-clock" aria-hidden="true"></i><div><strong>Openingstijden</strong>{{ $company['hours'] }}</div></li>
                    </ul>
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
            <img src="/images/itproject-team-overleg-opdrachtgever-1024.webp"
                srcset="/images/itproject-team-overleg-opdrachtgever-1024.webp 1024w, /images/itproject-team-overleg-opdrachtgever-640.webp 640w"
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
