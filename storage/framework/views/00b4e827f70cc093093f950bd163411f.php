
<section class="hero">
    <div class="hero__left">
        <h1 class="hero__title"><?php echo e($title); ?></h1>
        <?php if($lead): ?>
            <p class="hero__intro"><?php echo e($lead); ?></p>
        <?php endif; ?>
        <div class="hero__actions">
            <a href="<?php echo e(site_url('project-bespreken')); ?>" class="btn btn-accent"><i class="ph ph-chat-circle-text" aria-hidden="true"></i> Project bespreken</a>
        </div>
    </div>

    <?php if($image): ?>
        <img class="hero__image" src="<?php echo e($image); ?>" alt="<?php echo e($imageAlt ?? ''); ?>" width="1400" height="933" fetchpriority="high" decoding="async">
    <?php endif; ?>
</section>
<?php /**PATH /Users/woutermeens/Dev/Laravel Projecten/Cablemanagement.nl/resources/views/partials/hero.blade.php ENDPATH**/ ?>