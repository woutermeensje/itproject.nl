<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => null,
    'description' => null,
    'canonical' => null,
    'noindex' => false,
    'ogImage' => null,
    'ogType' => 'website',
    'breadcrumbs' => [],
    'organization' => false,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'title' => null,
    'description' => null,
    'canonical' => null,
    'noindex' => false,
    'ogImage' => null,
    'ogType' => 'website',
    'breadcrumbs' => [],
    'organization' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $pageTitle = $title ?: config('site.name');
    $canonicalUrl = $canonical ?? rtrim(url()->current(), '/').'/';
    $ogImageUrl = $ogImage ? (str_starts_with($ogImage, 'http') ? $ogImage : url($ogImage)) : null;
    $company = config('site.company');
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?></title>
    <?php if($description): ?>
        <meta name="description" content="<?php echo e($description); ?>">
    <?php endif; ?>
    <?php if($noindex): ?>
        <meta name="robots" content="noindex, follow">
    <?php else: ?>
        <link rel="canonical" href="<?php echo e($canonicalUrl); ?>">
    <?php endif; ?>
    <meta property="og:locale" content="nl_NL">
    <meta property="og:site_name" content="<?php echo e(config('site.name')); ?>">
    <meta property="og:type" content="<?php echo e($ogType); ?>">
    <meta property="og:title" content="<?php echo e($pageTitle); ?>">
    <?php if($description): ?>
        <meta property="og:description" content="<?php echo e($description); ?>">
    <?php endif; ?>
    <meta property="og:url" content="<?php echo e($canonicalUrl); ?>">
    <?php if($ogImageUrl): ?>
        <meta property="og:image" content="<?php echo e($ogImageUrl); ?>">
    <?php endif; ?>
    <meta name="twitter:card" content="<?php echo e($ogImageUrl ? 'summary_large_image' : 'summary'); ?>">
    <meta name="twitter:title" content="<?php echo e($pageTitle); ?>">
    <?php if($description): ?>
        <meta name="twitter:description" content="<?php echo e($description); ?>">
    <?php endif; ?>
    <?php if($ogImageUrl): ?>
        <meta name="twitter:image" content="<?php echo e($ogImageUrl); ?>">
    <?php endif; ?>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preload" href="/fonts/Balgin-Bold.woff2" as="font" type="font/woff2" crossorigin>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php if(count($breadcrumbs)): ?>
        <script type="application/ld+json"><?php echo json_encode([
            '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect([['label' => 'Home', 'url' => site_url()], ...$breadcrumbs])
                ->values()
                ->map(fn ($crumb, $i) => array_filter([
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $crumb['label'],
                    'item' => $crumb['url'] ?? null,
                ]))->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
    <?php endif; ?>
    <?php if($organization): ?>
        <?php (preg_match('~^(.+?),\s*(\d{4}\s?[A-Z]{2})\s+(.+)$~', $company['address'], $address)); ?>
        <script type="application/ld+json"><?php echo json_encode(array_filter([
            '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $company['name'],
            'url' => site_url(),
            'email' => $company['email'],
            'telephone' => $company['phone_link'],
            'address' => $address ? [
                '@type' => 'PostalAddress',
                'streetAddress' => $address[1],
                'postalCode' => $address[2],
                'addressLocality' => $address[3],
                'addressCountry' => 'NL',
            ] : null,
        ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
    <?php endif; ?>
    <?php echo e($head ?? ''); ?>

</head>
<body>
    <a href="#inhoud" class="skip-link">Ga naar de inhoud</a>
    <?php echo $__env->make('partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main id="inhoud">
        <?php if(count($breadcrumbs)): ?>
            <?php echo $__env->make('partials.breadcrumbs', ['items' => $breadcrumbs], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?>
        <?php echo e($slot); ?>

    </main>
    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
</body>
</html>
<?php /**PATH /Users/woutermeens/Dev/Laravel Projecten/Cablemanagement.nl/resources/views/components/layouts/app.blade.php ENDPATH**/ ?>