<?php $__env->startSection('title', __('site.sponsors_page.title')); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="page-head">
            <h1><?php echo e(__('site.sponsors_page.title')); ?></h1>
            <p><?php echo e(__('site.sponsors_page.subtitle')); ?></p>
        </div>

        <div class="sponsor-grid">
            <?php $__empty_1 = true; $__currentLoopData = $sponsors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sponsor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="card sponsor-card">
                    <?php if($sponsor->logo): ?>
                        <img class="sponsor-logo" src="<?php echo e(asset($sponsor->logo)); ?>" alt="<?php echo e($sponsor->display_name); ?>" title="<?php echo e($sponsor->display_name); ?>" loading="lazy">
                    <?php endif; ?>
                    <?php if($sponsor->website): ?>
                        <a href="<?php echo e($sponsor->website); ?>" target="_blank" rel="noopener"><?php echo e($sponsor->display_name); ?></a>
                    <?php else: ?>
                        <span><?php echo e($sponsor->display_name); ?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="card"><p class="muted"><?php echo e(__('site.no_sponsors')); ?></p></div>
            <?php endif; ?>
        </div>

        <div class="card" style="margin-top: 2.5rem; text-align:center;">
            <h2 style="margin-bottom:.5rem;"><?php echo e(__('site.sponsors_page.become')); ?></h2>
            <p class="muted">Want to support the team? Email us at <a href="mailto:info@rcb.com.bd" style="color:var(--accent);">info@rcb.com.bd</a></p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\sponsors\index.blade.php ENDPATH**/ ?>