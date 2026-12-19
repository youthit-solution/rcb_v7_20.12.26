<?php $__env->startSection('title', __('site.news.title')); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="page-head">
            <h1><?php echo e(__('site.news.title')); ?></h1>
            <p><?php echo e(__('site.news.subtitle')); ?></p>
        </div>

        <div class="news-grid">
            <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('news.show', $post)); ?>" class="news-card">
                    <div class="news-thumb">
                        <?php if($post->image): ?>
                            <img src="<?php echo e(asset($post->image)); ?>" alt="<?php echo e($post->display_title); ?>" loading="lazy">
                        <?php else: ?>
                            <div class="news-thumb-placeholder">📰</div>
                        <?php endif; ?>
                        <span class="news-date-pill">📅 <?php echo e($post->published_at?->translatedFormat('d M Y')); ?></span>
                    </div>
                    <div class="news-body">
                        <h3><?php echo e($post->display_title); ?></h3>
                        <p><?php echo e(\Illuminate\Support\Str::limit($post->display_excerpt, 120)); ?></p>
                        <div class="news-foot">
                            <span><?php echo e(__('site.read_more')); ?></span>
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="card"><p class="muted"><?php echo e(__('site.no_news')); ?></p></div>
            <?php endif; ?>
        </div>

        <?php echo $__env->make('frontend.partials.pagination', ['paginator' => $posts], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\news\index.blade.php ENDPATH**/ ?>