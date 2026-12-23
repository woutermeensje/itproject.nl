<?php ($company = config('site.company')); ?>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <a href="<?php echo e(site_url()); ?>" class="footer-logo"><?php echo e(config('site.name')); ?></a>
            <p class="footer-tagline"><?php echo e(config('site.slogan')); ?></p>

            <h2 class="footer-heading footer-heading--spaced">Ons netwerk</h2>
            <ul class="footer-list">
                <?php $__currentLoopData = config('site.network'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><a href="<?php echo e($url); ?>" target="_blank" rel="noopener"><?php echo e($label); ?></a></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>

        <?php $__currentLoopData = config('site.footer'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <nav aria-label="<?php echo e(implode(' en ', array_column($column, 'title'))); ?>">
                <?php $__currentLoopData = $column; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <h2 class="<?php echo \Illuminate\Support\Arr::toCssClasses(['footer-heading', 'footer-heading--spaced' => ! $loop->first]); ?>"><?php echo e($group['title']); ?></h2>
                    <ul class="footer-list">
                        <?php $__currentLoopData = $group['links']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><a href="<?php echo e($link['url']); ?>"><?php echo e($link['label']); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>

            <?php if($loop->first): ?>
                <div>
                    <h2 class="footer-heading">Bedrijfsgegevens</h2>
                    <address class="footer-list">
                        <span><?php echo e($company['name']); ?></span>
                        <span><?php echo e($company['address']); ?></span>
                        <?php if($company['kvk']): ?><span>KvK <?php echo e($company['kvk']); ?></span><?php endif; ?>
                    </address>

                    <h2 class="footer-heading footer-heading--spaced">Contact</h2>
                    <ul class="footer-list">
                        <li>
                            <i class="ph ph-envelope-simple" aria-hidden="true"></i>
                            <a href="mailto:<?php echo e($company['email']); ?>"><?php echo e(Str::before($company['email'], '@')); ?>@<wbr><?php echo e(Str::after($company['email'], '@')); ?></a>
                        </li>
                        <li><i class="ph ph-phone" aria-hidden="true"></i><a href="tel:<?php echo e($company['phone_link']); ?>"><?php echo e($company['phone']); ?></a></li>
                        <li><i class="ph ph-clock" aria-hidden="true"></i><?php echo e($company['hours']); ?></li>
                    </ul>
                    <div class="footer-actions">
                        <a class="footer-action" href="<?php echo e(site_url('contact')); ?>" aria-label="Contactgegevens" title="Contactgegevens">
                            <i class="ph ph-address-book" aria-hidden="true"></i>
                        </a>
                        <a class="footer-action" href="<?php echo e(site_url('project-bespreken')); ?>" aria-label="Project bespreken" title="Project bespreken">
                            <i class="ph ph-chat-circle-text" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo e(now()->year); ?> <a href="<?php echo e(site_url()); ?>"><?php echo e($company['name']); ?></a> &middot; <?php echo e(config('site.slogan')); ?></p>
    </div>
</footer>
<?php /**PATH /Users/woutermeens/Dev/Laravel Projecten/Cablemanagement.nl/resources/views/partials/footer.blade.php ENDPATH**/ ?>