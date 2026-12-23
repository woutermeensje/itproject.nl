@php
    $company = config('site.company');
    $menu = config('site.menu');
    $network = config('site.network');
    $partner = array_key_first($network);
    $currentPath = request()->is('/') ? '/' : '/'.request()->path().'/';
@endphp

<header class="site-header" data-header>
    <div class="network-bar">
        <div class="network-bar__inner">
            <div class="network-bar__group">
                @if ($partner)
                    <strong>Ons netwerk:</strong>
                    <a href="{{ $network[$partner] }}" target="_blank" rel="noopener">{{ $partner }}</a>
                    <span class="network-bar__sep" aria-hidden="true"></span>
                @endif
                <a href="tel:{{ $company['phone_link'] }}"><i class="ph ph-phone" aria-hidden="true"></i> {{ $company['phone'] }}</a>
            </div>
            <div class="network-bar__group">
                <a href="{{ site_url('informatie-aanvragen') }}">Informatie aanvragen</a>
                <span class="network-bar__sep" aria-hidden="true"></span>
                <a href="mailto:{{ $company['email'] }}"><i class="ph ph-envelope-simple" aria-hidden="true"></i> {{ $company['email'] }}</a>
            </div>
        </div>
    </div>

    <div class="site-header__bar">
        @include('partials.wordmark')

        <nav class="site-menu" aria-label="Hoofdmenu">
            <ul class="site-menu__list">
                @foreach ($menu as $item)
                    <li class="site-menu__item">
                        <a @class(['site-menu__link', 'is-active' => in_array($currentPath, array_column($item['children'] ?? [], 'url'), true)])
                            href="{{ $item['url'] }}" @if ($currentPath === $item['url']) aria-current="page" @endif>
                            {{ $item['label'] }}
                            @isset($item['children'])
                                <svg class="menu-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            @endisset
                        </a>
                        @isset($item['children'])
                            <ul class="site-menu__sub">
                                @foreach ($item['children'] as $child)
                                    <li><a href="{{ $child['url'] }}" @if ($currentPath === $child['url']) aria-current="page" @endif>{{ $child['label'] }}</a></li>
                                @endforeach
                            </ul>
                        @endisset
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="site-header__actions">
            <a class="menu-button" href="{{ site_url('project-bespreken') }}">Project bespreken</a>
        </div>
        <button type="button" class="site-header__toggle" aria-controls="mobiel-menu" aria-haspopup="dialog" aria-expanded="false" aria-label="Menu openen">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<dialog id="mobiel-menu" class="mobile-menu" aria-label="Mobiel menu">
    <nav class="mobile-menu__panel" aria-label="Hoofdmenu">
        <button type="button" class="mobile-menu__close" aria-label="Menu sluiten" autofocus>
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
        @include('partials.wordmark')

        <p class="mobile-menu__label">Menu</p>
        <ul class="mobile-menu__list">
            @foreach ($menu as $item)
                <li>
                    @isset($item['children'])
                        <details>
                            <summary>
                                {{ $item['label'] }}
                                <svg class="menu-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </summary>
                            <ul>
                                <li><a href="{{ $item['url'] }}">{{ $item['overview'] }}</a></li>
                                @foreach ($item['children'] as $child)
                                    <li><a href="{{ $child['url'] }}">{{ $child['label'] }}</a></li>
                                @endforeach
                            </ul>
                        </details>
                    @else
                        <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                    @endisset
                </li>
            @endforeach
        </ul>

        <p class="mobile-menu__label">Contact</p>
        <div class="mobile-menu__contact">
            <a href="tel:{{ $company['phone_link'] }}"><i class="ph ph-phone" aria-hidden="true"></i> {{ $company['phone'] }}</a>
            <a href="mailto:{{ $company['email'] }}"><i class="ph ph-envelope-simple" aria-hidden="true"></i> {{ $company['email'] }}</a>
        </div>

        <p class="mobile-menu__label">Actie</p>
        <div class="mobile-menu__actions">
            <a class="menu-button" href="{{ site_url('project-bespreken') }}">Project bespreken</a>
            <a class="menu-button menu-button--outline" href="{{ site_url('informatie-aanvragen') }}">Informatie aanvragen</a>
        </div>
    </nav>
</dialog>
