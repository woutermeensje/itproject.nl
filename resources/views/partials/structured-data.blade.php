@php
    $home = site_url();
    $provider = ['@id' => $home.'#organization'];
    $website = ['@id' => $home.'#website'];
    $graph = [];

    if ($organization) {
        preg_match('~^(.+?),\s*(\d{4}\s?[A-Z]{2})\s+(.+)$~', $company['address'], $address);
        $graph[] = array_filter([
            '@type' => 'Organization',
            ...$provider,
            'name' => $company['name'],
            'url' => $home,
            'email' => $company['email'],
            'telephone' => $company['phone_link'],
            'address' => $address ? [
                '@type' => 'PostalAddress',
                'streetAddress' => $address[1],
                'postalCode' => $address[2],
                'addressLocality' => $address[3],
                'addressCountry' => 'NL',
            ] : null,
        ]);
        $graph[] = [
            '@type' => 'WebSite',
            ...$website,
            'name' => config('site.name'),
            'url' => $home,
            'publisher' => $provider,
            'inLanguage' => 'nl-NL',
        ];
    }

    $image = $ogImageUrl ? array_filter([
        '@type' => 'ImageObject',
        'contentUrl' => $ogImageUrl,
        'width' => $imageSize[0] ?? null,
        'height' => $imageSize[1] ?? null,
        'description' => $ogImageAlt,
    ]) : null;

    $graph[] = array_filter([
        '@type' => $pageType,
        '@id' => $canonicalUrl.'#webpage',
        'url' => $canonicalUrl,
        'name' => $pageTitle,
        'description' => $description,
        'inLanguage' => 'nl-NL',
        'isPartOf' => $website,
        'primaryImageOfPage' => $image,
        'breadcrumb' => $breadcrumbs ? ['@id' => $canonicalUrl.'#breadcrumb'] : null,
        'mainEntity' => $serviceName ? [
            '@type' => 'Service',
            '@id' => $canonicalUrl.'#service',
            'name' => $serviceName,
            'url' => $canonicalUrl,
            'description' => $description,
            'provider' => $provider,
            'image' => $ogImageUrl,
        ] : null,
    ]);

    if ($breadcrumbs) {
        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $canonicalUrl.'#breadcrumb',
            'itemListElement' => collect([['label' => 'Home', 'url' => $home], ...$breadcrumbs])
                ->values()
                ->map(fn (array $crumb, int $i): array => array_filter([
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $crumb['label'],
                    'item' => $crumb['url'] ?? null,
                ]))->all(),
        ];
    }

    $schema = ['@context' => 'https://schema.org', '@graph' => $graph];
@endphp
<script type="application/ld+json">{!! \Illuminate\Support\Js::encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
