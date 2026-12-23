<?php echo '<'.'?xml version="1.0" encoding="UTF-8"?'.'>'; ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <url><loc><?php echo e($page->url()); ?></loc><lastmod><?php echo e($page->updated_at->toAtomString()); ?></lastmod></url>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</urlset>
<?php /**PATH /Users/woutermeens/Dev/Laravel Projecten/ITproject.nl/resources/views/sitemap.blade.php ENDPATH**/ ?>