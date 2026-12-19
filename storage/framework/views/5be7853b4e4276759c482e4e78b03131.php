<?php if($paginator->hasPages()): ?>
    <?php
        $paginator->appends(request()->query());
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $from = $paginator->firstItem() ?? 0;
        $to = $paginator->lastItem() ?? 0;
        $total = $paginator->total();
        $start = max(1, $current - 2);
        $end = min($last, $current + 2);
    ?>
    <div class="tp-pagination site-pager" role="navigation" aria-label="<?php echo e(__('site.pagination')); ?>">
        <div class="tp-pg-summary">
            <?php echo e(__('site.pagination_showing', ['from' => $from, 'to' => $to, 'total' => $total])); ?>

        </div>

        <nav class="tp-pg-controls">
            <?php if($current > 1): ?>
                <a href="<?php echo e($paginator->url(1)); ?>" class="tp-page-btn" aria-label="<?php echo e(__('site.first')); ?>">&laquo;</a>
                <a href="<?php echo e($paginator->previousPageUrl()); ?>" class="tp-page-btn" rel="prev" aria-label="<?php echo e(__('site.prev')); ?>">&lsaquo;</a>
            <?php else: ?>
                <span class="tp-page-btn is-disabled" aria-hidden="true">&laquo;</span>
                <span class="tp-page-btn is-disabled" aria-hidden="true">&lsaquo;</span>
            <?php endif; ?>

            <?php if($start > 1): ?>
                <a href="<?php echo e($paginator->url(1)); ?>" class="tp-page-btn">1</a>
                <?php if($start > 2): ?>
                    <span class="tp-page-dots">&hellip;</span>
                <?php endif; ?>
            <?php endif; ?>

            <?php for($page = $start; $page <= $end; $page++): ?>
                <?php if($page === $current): ?>
                    <span class="tp-page-btn active" aria-current="page"><?php echo e($page); ?></span>
                <?php else: ?>
                    <a href="<?php echo e($paginator->url($page)); ?>" class="tp-page-btn"><?php echo e($page); ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if($end < $last): ?>
                <?php if($end < $last - 1): ?>
                    <span class="tp-page-dots">&hellip;</span>
                <?php endif; ?>
                <a href="<?php echo e($paginator->url($last)); ?>" class="tp-page-btn"><?php echo e($last); ?></a>
            <?php endif; ?>

            <?php if($paginator->hasMorePages()): ?>
                <a href="<?php echo e($paginator->nextPageUrl()); ?>" class="tp-page-btn" rel="next" aria-label="<?php echo e(__('site.next')); ?>">&rsaquo;</a>
                <a href="<?php echo e($paginator->url($last)); ?>" class="tp-page-btn" aria-label="<?php echo e(__('site.last')); ?>">&raquo;</a>
            <?php else: ?>
                <span class="tp-page-btn is-disabled" aria-hidden="true">&rsaquo;</span>
                <span class="tp-page-btn is-disabled" aria-hidden="true">&raquo;</span>
            <?php endif; ?>
        </nav>

        <div class="tp-pg-page-info">
            <?php echo e(__('site.pagination_page_of', ['current' => $current, 'last' => $last])); ?>

        </div>

        <form class="tp-pg-jump-form" method="GET" action="<?php echo e(url()->current()); ?>">
            <?php $__currentLoopData = request()->except($paginator->getPageName()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(is_scalar($value)): ?>
                    <input type="hidden" name="<?php echo e($key); ?>" value="<?php echo e($value); ?>">
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <input
                type="number"
                name="<?php echo e($paginator->getPageName()); ?>"
                class="tp-pg-jump-input"
                min="1"
                max="<?php echo e($last); ?>"
                value="<?php echo e($current); ?>"
                required
                inputmode="numeric"
                aria-label="<?php echo e(__('site.pagination_go_to_page')); ?>"
            >
            <button type="submit" class="tp-pg-jump-btn"><?php echo e(__('site.pagination_go')); ?></button>
        </form>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\partials\pagination.blade.php ENDPATH**/ ?>