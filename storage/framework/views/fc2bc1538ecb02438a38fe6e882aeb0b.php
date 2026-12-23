<?php ($company = config('site.company')); ?>
<section class="section section--tight">
    <div class="container">
        <div class="blok cta">
            <div>
                <h2>Project bespreken?</h2>
                <p>Bel <a href="tel:<?php echo e($company['phone_link']); ?>"><?php echo e($company['phone']); ?></a> of mail <a href="mailto:<?php echo e($company['email']); ?>"><?php echo e($company['email']); ?></a>. Werkdagen tussen 08.00 en 18.00 uur.</p>
            </div>
            <a href="<?php echo e(site_url('project-bespreken')); ?>" class="btn btn-primary"><i class="ph ph-chat-circle-text" aria-hidden="true"></i> Project bespreken</a>
        </div>
    </div>
</section>
<?php /**PATH /Users/woutermeens/Dev/Laravel Projecten/Cablemanagement.nl/resources/views/partials/cta.blade.php ENDPATH**/ ?>