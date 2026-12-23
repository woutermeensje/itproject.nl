<?php
    $isHome = $page->isHome();
    // SEO uit config/seo.php gaat voor; daarna wat Yoast had (zie SEO.md).
    $seo = config('seo.pages')[$page->path] ?? [];
    $title = $seo['title'] ?? $page->title.' - '.config('site.name');
    // Staat de pagina in config/seo.php zonder beschrijving, dan bewust geen beschrijving (Google kiest dan zelf).
    $description = $seo ? ($seo['description'] ?? null) : with_contact_email($page->seo_description);
    // Een logo is geen goede deelafbeelding (Yoast pakte vaak het eerste logo op de pagina).
    // Lokale WebP als die er is (grootste versie), anders de standaardafbeelding.
    $ogImage = $page->image && ! preg_match('~logo~i', $page->image) ? collect(local_image($page->image))->first() : null;
    $ogImage ??= config('seo.default_image');
    $content = page_html($page->content, keepFirstH1: ! $isHome);
    $contentHasH1 = str_contains($content, '<h1');
    $hasContent = trim(strip_tags($content)) !== '' || str_contains($content, '<img');
?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => $title,'description' => $description,'canonical' => $page->url(),'noindex' => $page->isNoindex(),'ogImage' => $ogImage,'breadcrumbs' => $isHome ? [] : page_breadcrumbs($page),'organization' => $isHome]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($title),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($description),'canonical' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->url()),'noindex' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($page->isNoindex()),'og-image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ogImage),'breadcrumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isHome ? [] : page_breadcrumbs($page)),'organization' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($isHome)]); ?>
    <?php if($isHome): ?>
        <?php echo $__env->make('partials.hero', [
            'title' => $page->title,
            'lead' => 'Jouw IT werkzaamheden uitbesteden? Bekijk de mogelijkheden via het team van ITproject.nl.',
            'image' => '/images/homepage-itproject.webp',
            'imageAlt' => 'Team van ITproject.nl aan het werk op een kantoor',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <article class="section">
        <div class="container">
            <?php if(! $isHome && ! $contentHasH1): ?>
                <h1 class="page-title"><?php echo e($page->title); ?></h1>
            <?php endif; ?>

            <?php if($hasContent): ?>
                <div class="prose"><?php echo content_blocks($content); ?></div>
            <?php else: ?>
                
                <p class="empty blok content-blok">Op deze pagina komt binnenkort meer informatie. Wil je nu al iets weten? Bel <a href="tel:<?php echo e(config('site.company.phone_link')); ?>"><?php echo e(config('site.company.phone')); ?></a> of <a href="<?php echo e(site_url('project-bespreken')); ?>">bespreek je project</a>.</p>
            <?php endif; ?>
        </div>
    </article>

    <?php if($page->has_form): ?>
        <section class="section section--tight">
            <div class="container">
                <?php echo $__env->make('partials.contact-form', ['source' => $page->url(), 'withSubject' => $page->path === 'project-bespreken'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        </section>
    <?php elseif(! $isHome && $page->path !== 'contact'): ?>
        <?php echo $__env->make('partials.cta', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH /Users/woutermeens/Dev/Laravel Projecten/ITproject.nl/resources/views/page.blade.php ENDPATH**/ ?>