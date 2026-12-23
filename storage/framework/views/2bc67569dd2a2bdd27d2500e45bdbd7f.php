
<?php ($seo = config('seo.pages.vacatures')); ?>
<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => $seo['title'],'description' => $seo['description'] ?? null,'canonical' => site_url('vacatures'),'noindex' => $seo['noindex'] ?? false,'ogImage' => config('seo.default_image'),'breadcrumbs' => [['label' => 'Vacatures', 'url' => site_url('vacatures')]]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($seo['title']),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($seo['description'] ?? null),'canonical' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(site_url('vacatures')),'noindex' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($seo['noindex'] ?? false),'og-image' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(config('seo.default_image')),'breadcrumbs' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([['label' => 'Vacatures', 'url' => site_url('vacatures')]])]); ?>
    <article class="section">
        <div class="container">
            <h1 class="page-title">Vacatures</h1>
            <p class="empty blok content-blok">Op deze pagina komen binnenkort onze vacatures. Wil je nu al iets weten? Bel <a href="tel:<?php echo e(config('site.company.phone_link')); ?>"><?php echo e(config('site.company.phone')); ?></a> of mail <a href="mailto:<?php echo e(config('site.company.email')); ?>"><?php echo e(config('site.company.email')); ?></a>.</p>
        </div>
    </article>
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
<?php /**PATH /Users/woutermeens/Dev/Laravel Projecten/Cablemanagement.nl/resources/views/vacatures.blade.php ENDPATH**/ ?>