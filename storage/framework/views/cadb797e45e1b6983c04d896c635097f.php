<?php
    $company = config('site.company');
    $menu = config('site.menu');
    $network = config('site.network');
    $partner = array_key_first($network);
    $currentPath = request()->is('/') ? '/' : '/'.request()->path().'/';
?>

<header class="site-header" data-header>
    <div class="network-bar">
        <div class="network-bar__inner">
            <div class="network-bar__group">
                <?php if($partner): ?>
                    <strong>Ons netwerk:</strong>
                    <a href="<?php echo e($network[$partner]); ?>" target="_blank" rel="noopener"><?php echo e($partner); ?></a>
                    <span class="network-bar__sep" aria-hidden="true"></span>
                <?php endif; ?>
                <a href="tel:<?php echo e($company['phone_link']); ?>"><i class="ph ph-phone" aria-hidden="true"></i> <?php echo e($company['phone']); ?></a>
            </div>
            <div class="network-bar__group">
                <a href="<?php echo e(site_url('informatie-aanvragen')); ?>">Informatie aanvragen</a>
                <span class="network-bar__sep" aria-hidden="true"></span>
                <a href="mailto:<?php echo e($company['email']); ?>"><i class="ph ph-envelope-simple" aria-hidden="true"></i> <?php echo e($company['email']); ?></a>
            </div>
        </div>
    </div>

    <div class="site-header__bar">
        <?php echo $__env->make('partials.wordmark', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <nav class="site-menu" aria-label="Hoofdmenu">
            <ul class="site-menu__list">
                <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="site-menu__item">
                        <a class="<?php echo \Illuminate\Support\Arr::toCssClasses(['site-menu__link', 'is-active' => in_array($currentPath, array_column($item['children'] ?? [], 'url'), true)]); ?>"
                            href="<?php echo e($item['url']); ?>" <?php if($currentPath === $item['url']): ?> aria-current="page" <?php endif; ?>>
                            <?php echo e($item['label']); ?>

                            <?php if(isset($item['children'])): ?>
                                <svg class="menu-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            <?php endif; ?>
                        </a>
                        <?php if(isset($item['children'])): ?>
                            <ul class="site-menu__sub">
                                <?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><a href="<?php echo e($child['url']); ?>" <?php if($currentPath === $child['url']): ?> aria-current="page" <?php endif; ?>><?php echo e($child['label']); ?></a></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php endif; ?>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </nav>

        <div class="site-header__actions">
            <a class="menu-button" href="<?php echo e(site_url('project-bespreken')); ?>">Project bespreken</a>
        </div>
        <button type="button" class="site-header__toggle" aria-controls="mobiel-menu" aria-haspopup="dialog" aria-expanded="false" aria-label="Menu openen">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<dialog id="mobiel-menu" class="mobile-menu" aria-label="Mobiel menu">
    <nav class="mobile-menu__panel" aria-label="Hoofdmenu">
        <button type="button" class="mobile-menu__close" aria-label="Menu sluiten" autofocus>
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
        <?php echo $__env->make('partials.wordmark', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <p class="mobile-menu__label">Menu</p>
        <ul class="mobile-menu__list">
            <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <?php if(isset($item['children'])): ?>
                        <details>
                            <summary>
                                <?php echo e($item['label']); ?>

                                <svg class="menu-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </summary>
                            <ul>
                                <li><a href="<?php echo e($item['url']); ?>"><?php echo e($item['overview']); ?></a></li>
                                <?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><a href="<?php echo e($child['url']); ?>"><?php echo e($child['label']); ?></a></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </details>
                    <?php else: ?>
                        <a href="<?php echo e($item['url']); ?>"><?php echo e($item['label']); ?></a>
                    <?php endif; ?>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>

        <p class="mobile-menu__label">Contact</p>
        <div class="mobile-menu__contact">
            <a href="tel:<?php echo e($company['phone_link']); ?>"><i class="ph ph-phone" aria-hidden="true"></i> <?php echo e($company['phone']); ?></a>
            <a href="mailto:<?php echo e($company['email']); ?>"><i class="ph ph-envelope-simple" aria-hidden="true"></i> <?php echo e($company['email']); ?></a>
        </div>

        <p class="mobile-menu__label">Actie</p>
        <div class="mobile-menu__actions">
            <a class="menu-button" href="<?php echo e(site_url('project-bespreken')); ?>">Project bespreken</a>
            <a class="menu-button menu-button--outline" href="<?php echo e(site_url('informatie-aanvragen')); ?>">Informatie aanvragen</a>
        </div>
    </nav>
</dialog>
<?php /**PATH /Users/woutermeens/Dev/Laravel Projecten/Cablemanagement.nl/resources/views/partials/header.blade.php ENDPATH**/ ?>