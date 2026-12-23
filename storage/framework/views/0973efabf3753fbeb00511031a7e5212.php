<nav class="breadcrumbs container" aria-label="Kruimelpad">
    <a href="<?php echo e(site_url()); ?>">Home</a>
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <i class="ph ph-caret-right" aria-hidden="true"></i>
        <?php if(! $loop->last && ! empty($item['url'])): ?>
            <a href="<?php echo e($item['url']); ?>"><?php echo e($item['label']); ?></a>
        <?php else: ?>
            <span aria-current="page"><?php echo e($item['label']); ?></span>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</nav>
<?php /**PATH /Users/woutermeens/Dev/Laravel Projecten/Cablemanagement.nl/resources/views/partials/breadcrumbs.blade.php ENDPATH**/ ?>