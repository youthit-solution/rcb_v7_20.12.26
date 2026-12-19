

<?php $__env->startSection('title', __('site.live_score.admin_title')); ?>

<?php $__env->startSection('content'); ?>
<main class="live-score-page live-score-index">
    <header class="li-head">
        <div>
            <h1><span class="li-live-dot"></span><?php echo e(__('site.live_score.admin_title')); ?></h1>
            <p><?php echo e(__('site.live_score.index_sub')); ?></p>
        </div>
        <div class="li-summary" aria-label="<?php echo e(__('site.live_score.match_summary')); ?>">
            <div class="li-summary-item"><strong><?php echo e($liveCount); ?></strong><span><?php echo e(__('site.live_score.status_live')); ?></span></div>
            <div class="li-summary-item"><strong><?php echo e($upcomingCount); ?></strong><span><?php echo e(__('site.live_score.status_upcoming')); ?></span></div>
        </div>
    </header>

    <div class="li-match-list">
        <?php $__empty_1 = true; $__currentLoopData = $matches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $isLive = $match->status === 'live';
                $statusClass = $isLive ? 'live' : 'upcoming';
                $statusLabel = $isLive
                    ? __('site.live_score.status_live')
                    : __('site.live_score.status_upcoming');
            ?>
            <article class="li-card <?php echo e($isLive ? 'is-live' : ''); ?>">
                <div class="li-match-main">
                    <span class="li-matchno">
                        <small><?php echo e(__('site.live_score.match')); ?></small>
                        <strong><?php echo e($match->match_number ?: $match->id); ?></strong>
                    </span>
                    <div class="li-teams">
                        <div class="li-team">
                            <img src="<?php echo e($match->rcb_logo_url); ?>" alt="<?php echo e($rcbTeam?->display_name ?? 'Real Challenger Boys'); ?>">
                            <span><?php echo e($rcbTeam?->display_name ?? 'Real Challenger Boys'); ?></span>
                        </div>
                        <span class="li-vs">VS</span>
                        <div class="li-team li-team-opponent">
                            <?php if($match->opponent_logo_url): ?>
                                <img src="<?php echo e($match->opponent_logo_url); ?>" alt="<?php echo e($match->display_opponent_name); ?>">
                            <?php else: ?>
                                <span class="li-logo-fallback" aria-hidden="true"><i class="fas fa-shield-alt"></i></span>
                            <?php endif; ?>
                            <span><?php echo e($match->display_opponent_name); ?></span>
                        </div>
                    </div>
                </div>

                <div class="li-meta">
                    <span class="li-pill <?php echo e($statusClass); ?>"><?php echo e($statusLabel); ?></span>
                    <span><i class="far fa-calendar" aria-hidden="true"></i> <?php echo e($match->match_date->format('d M Y')); ?></span>
                    <?php if($match->venue): ?>
                        <span><i class="fas fa-map-marker-alt" aria-hidden="true"></i> <?php echo e($match->venue); ?></span>
                    <?php endif; ?>
                </div>

                <div class="li-actions">
                    <a class="li-btn <?php echo e($isLive ? 'live' : ''); ?>" href="<?php echo e(route('admin.live_scoring.console', $match)); ?>">
                        <i class="fas fa-broadcast-tower" aria-hidden="true"></i>
                        <?php echo e($isLive ? __('site.live_score.continue_scoring') : __('site.live_score.open_console')); ?>

                    </a>
                    <?php if($match->liveScoreSession): ?>
                        <a class="li-btn li-btn-secondary" href="<?php echo e(route('live-score.show', $match->scoreboard_route_key)); ?>" target="_blank" rel="noopener">
                            <i class="fas fa-external-link-alt" aria-hidden="true"></i>
                            <?php echo e(__('site.live_score.public_view')); ?>

                        </a>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="li-empty">
                <i class="fas fa-broadcast-tower" aria-hidden="true"></i>
                <p><?php echo e(__('site.live_score.no_matches')); ?></p>
            </div>
        <?php endif; ?>
    </div>

    <?php if($matches->hasPages()): ?>
        <div class="li-pagination">
            <p>
                <?php echo e(__('site.admin.showing')); ?> <?php echo e($matches->firstItem() ?: 0); ?>

                <?php echo e(__('site.admin.to')); ?> <?php echo e($matches->lastItem() ?: 0); ?>

                <?php echo e(__('site.admin.of')); ?> <?php echo e($matches->total()); ?>

                <?php echo e(__('site.admin.entries')); ?>

            </p>
            <?php echo $__env->make('backend.partials.pagination', ['paginator' => $matches], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    <?php endif; ?>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\live-scores\index.blade.php ENDPATH**/ ?>