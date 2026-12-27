@php($company = config('site.company'))
<ul class="home-contact">
    <li><i class="ph ph-phone" aria-hidden="true"></i><div><strong>Telefonisch</strong><a href="tel:{{ $company['phone_link'] }}">{{ $company['phone'] }}</a></div></li>
    <li><i class="ph ph-envelope-simple" aria-hidden="true"></i><div><strong>E-mail</strong><a href="mailto:{{ $company['email'] }}">{{ $company['email'] }}</a></div></li>
    <li><i class="ph ph-map-pin" aria-hidden="true"></i><div><strong>Kantoor</strong>{{ $company['address'] }}</div></li>
    <li><i class="ph ph-clock" aria-hidden="true"></i><div><strong>Openingstijden</strong>{{ $company['hours'] }}</div></li>
</ul>
