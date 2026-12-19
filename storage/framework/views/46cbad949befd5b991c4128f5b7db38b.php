<?php $__env->startSection('title', '404 — ' . __('site.page_not_found')); ?>

<?php $__env->startSection('content'); ?>
    <div class="container" style="text-align:center; padding: 4rem 0;">
        <h1 style="font-size: 5rem; color: var(--gold);">404</h1>
        <h2 style="margin-bottom: .5rem;"><?php echo e(__('site.page_not_found')); ?></h2>
        <p class="muted" style="margin-bottom: 1.5rem;"><?php echo e(__('site.page_not_found_text')); ?></p>
        <a href="<?php echo e(route('home')); ?>" class="btn btn-primary"><?php echo e(__('site.back_to_home')); ?></a>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\errors\404.blade.php ENDPATH**/ ?>