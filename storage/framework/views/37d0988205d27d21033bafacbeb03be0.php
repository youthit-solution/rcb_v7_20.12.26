<?php $__env->startSection('title', __('site.nav.fixtures')); ?>

<?php $__env->startSection('content'); ?>
    <div class="container players-page">
        <div class="players-head">
            <div>
                <h1 class="players-title"><?php echo e(__('site.matches')); ?></h1>
                <p class="muted" style="font-size: 0.9rem; margin-top: 4px;"><?php echo e(__('site.fixtures_subtitle')); ?></p>
            </div>
            
            <div class="player-filters">
                <a href="<?php echo e(route('fixtures.index')); ?>" class="filter-btn <?php echo e($status === 'all' ? 'active' : ''); ?>"><?php echo e(__('site.all')); ?></a>
                <?php if($hasLiveMatches): ?>
                    <a href="<?php echo e(route('fixtures.index', ['status' => 'live'])); ?>" class="filter-btn <?php echo e($status === 'live' ? 'active' : ''); ?>"><?php echo e(__('site.live_score.live')); ?></a>
                <?php endif; ?>
                <a href="<?php echo e(route('fixtures.index', ['status' => 'completed'])); ?>" class="filter-btn <?php echo e($status === 'completed' ? 'active' : ''); ?>"><?php echo e(ucfirst(__('site.completed'))); ?></a>
                <a href="<?php echo e(route('fixtures.index', ['status' => 'upcoming'])); ?>" class="filter-btn <?php echo e($status === 'upcoming' ? 'active' : ''); ?>"><?php echo e(ucfirst(__('site.upcoming'))); ?></a>
                <?php if($status && $status !== 'all'): ?>
                    <a href="<?php echo e(route('fixtures.index')); ?>" class="filter-btn clear-btn">&#10005; <?php echo e(__('site.clear')); ?></a>
                <?php endif; ?>
            </div>
        </div>

        <div class="match-grid">
            <?php $__empty_1 = true; $__currentLoopData = $matches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php if($match->status === 'live'): ?>
                    <?php echo $__env->make('frontend.partials.live-match-card', ['match' => $match], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php else: ?>
                <div class="match-card" data-href="<?php echo e(route('scoreboard.show', $match->scoreboard_route_key)); ?>">
                    <span class="badge badge-matchno"><?php echo e(__('site.match')); ?> <?php echo e($match->match_number); ?></span>
                    <span class="badge badge-<?php echo e($match->status); ?>"><?php echo e(__('site.match_status.' . $match->status)); ?></span>
                    <div class="match-date-pill"><?php echo e($match->match_date->translatedFormat('d M Y')); ?></div>
                    <div class="match-teams">
                        <div class="match-team">
                            <img loading="lazy" class="team-logo" src="<?php echo e($match->rcb_logo_url); ?>" alt="<?php echo e(__('site.rcb_team_name')); ?>">
                            <div class="match-score"><?php echo e($match->status === 'upcoming' ? '' : ($match->rcb_score ?: '-')); ?> <small><?php echo e($match->status === 'upcoming' ? '' : '(' . ($match->rcb_overs ?: '-') . ')'); ?></small></div>
                        </div>
                        <span class="vs-badge"><?php echo e(__('site.vs')); ?></span>
                        <div class="match-team right">
                            <div class="match-score"><?php echo e($match->status === 'upcoming' ? '' : ($match->opponent_score ?: '-')); ?> <small><?php echo e($match->status === 'upcoming' ? '' : '(' . ($match->opponent_overs ?: '-') . ')'); ?></small></div>
                            <?php if($match->opponent_logo_url): ?>
                                <img loading="lazy" class="team-logo opponent" src="<?php echo e($match->opponent_logo_url); ?>" alt="<?php echo e($match->display_opponent_name); ?>">
                            <?php else: ?>
                                <span class="team-logo opponent"><?php echo e(mb_strtoupper(mb_substr($match->opponent_name, 0, 2))); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="match-names">
                        <a href="<?php echo e(route('teams.profile', 'real-challenger-boys')); ?>"><?php echo e(__('site.rcb_team_name')); ?></a>
                        <a href="<?php echo e(route('teams.profile', \Illuminate\Support\Str::slug($match->opponent_name))); ?>"><?php echo e($match->display_opponent_name); ?></a>
                    </div>
                    <?php if($match->status === 'completed'): ?>
                        <?php if($match->display_result_text): ?>
                            <div class="match-footer <?php echo e($match->won ? '' : 'lost'); ?>"><?php echo e($match->display_result_text); ?></div>
                        <?php endif; ?>
                    <?php elseif($match->status === 'live' || ($match->liveScoreSession && $match->liveScoreSession->status !== 'setup')): ?>
                        <a class="match-footer live-match-footer" href="<?php echo e(route('live-score.show', $match->scoreboard_route_key)); ?>">
                            <i class="fas fa-broadcast-tower"></i> <?php echo e($match->status === 'live' ? __('site.live_score.watch_live') : __('site.live_score.public_view')); ?>

                        </a>
                    <?php else: ?>
                        <div class="match-footer">📍 <?php echo e($match->venue); ?></div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="card"><p class="muted"><?php echo e(__('site.no_matches')); ?></p></div>
            <?php endif; ?>
        </div>

        <?php echo $__env->make('frontend.partials.pagination', ['paginator' => $matches], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\fixtures.blade.php ENDPATH**/ ?>