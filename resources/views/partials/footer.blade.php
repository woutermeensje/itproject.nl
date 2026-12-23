@php($company = config('site.company'))

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <a href="{{ site_url() }}" class="footer-logo">{{ config('site.name') }}</a>
            <p class="footer-tagline">{{ config('site.slogan') }}</p>

            <h2 class="footer-heading footer-heading--spaced">Ons netwerk</h2>
            <ul class="footer-list">
                @foreach (config('site.network') as $label => $url)
                    <li><a href="{{ $url }}" target="_blank" rel="noopener">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>

        @foreach (config('site.footer') as $column)
            <nav aria-label="{{ implode(' en ', array_column($column, 'title')) }}">
                @foreach ($column as $group)
                    <h2 @class(['footer-heading', 'footer-heading--spaced' => ! $loop->first])>{{ $group['title'] }}</h2>
                    <ul class="footer-list">
                        @foreach ($group['links'] as $link)
                            <li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                @endforeach
            </nav>

            @if ($loop->first)
                <div>
                    <h2 class="footer-heading">Bedrijfsgegevens</h2>
                    <address class="footer-list">
                        <span>{{ $company['name'] }}</span>
                        <span>{{ $company['address'] }}</span>
                        @if ($company['kvk'])<span>KvK {{ $company['kvk'] }}</span>@endif
                    </address>

                    <h2 class="footer-heading footer-heading--spaced">Contact</h2>
                    <ul class="footer-list">
                        <li>
                            <i class="ph ph-envelope-simple" aria-hidden="true"></i>
                            <a href="mailto:{{ $company['email'] }}">{{ Str::before($company['email'], '@') }}@<wbr>{{ Str::after($company['email'], '@') }}</a>
                        </li>
                        <li><i class="ph ph-phone" aria-hidden="true"></i><a href="tel:{{ $company['phone_link'] }}">{{ $company['phone'] }}</a></li>
                        <li><i class="ph ph-clock" aria-hidden="true"></i>{{ $company['hours'] }}</li>
                    </ul>
                    <div class="footer-actions">
                        <a class="footer-action" href="{{ site_url('contact') }}" aria-label="Contactgegevens" title="Contactgegevens">
                            <i class="ph ph-address-book" aria-hidden="true"></i>
                        </a>
                        <a class="footer-action" href="{{ site_url('project-bespreken') }}" aria-label="Project bespreken" title="Project bespreken">
                            <i class="ph ph-chat-circle-text" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    <div class="footer-bottom">
        <p>&copy; {{ now()->year }} <a href="{{ site_url() }}">{{ $company['name'] }}</a> &middot; {{ config('site.slogan') }}</p>
    </div>
</footer>
