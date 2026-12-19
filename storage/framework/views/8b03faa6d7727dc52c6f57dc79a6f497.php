<?php $__env->startSection('title', __('site.players')); ?>

<?php $__env->startSection('content'); ?>
    <div class="container players-page">
        <div class="players-head">
            <h1 class="players-title"><?php echo e(__('site.players')); ?></h1>
            <div class="player-filters">
                <a href="<?php echo e(route('players.index')); ?>" class="filter-btn <?php echo e($role ? '' : 'active'); ?>"><?php echo e(__('site.all')); ?></a>
                <a href="<?php echo e(route('players.index', ['role' => 'Batsman'])); ?>" class="filter-btn <?php echo e($role === 'Batsman' ? 'active' : ''); ?>">&#127951; <?php echo e(__('site.roles.batsman')); ?></a>
                <a href="<?php echo e(route('players.index', ['role' => 'Bowler'])); ?>" class="filter-btn <?php echo e($role === 'Bowler' ? 'active' : ''); ?>">&#127919; <?php echo e(__('site.roles.bowler')); ?></a>
                <a href="<?php echo e(route('players.index', ['role' => 'All-rounder'])); ?>" class="filter-btn <?php echo e($role === 'All-rounder' ? 'active' : ''); ?>">&#9889; <?php echo e(__('site.roles.all_rounder')); ?></a>
                <a href="<?php echo e(route('players.index', ['role' => 'Wicketkeeper'])); ?>" class="filter-btn <?php echo e($role === 'Wicketkeeper' ? 'active' : ''); ?>">&#129524; <?php echo e(__('site.roles.wicketkeeper')); ?></a>
                <?php if($role): ?>
                    <a href="<?php echo e(route('players.index')); ?>" class="filter-btn clear-btn">&#10005; <?php echo e(__('site.clear')); ?></a>
                <?php endif; ?>
            </div>
        </div>

        <div class="pcard-grid">
            <?php $__empty_1 = true; $__currentLoopData = $players; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="pcard">
                    <div class="pcard-img-wrap">
                        <?php if($player->player_tag): ?>
                            <span class="pcard-tag"><?php echo e($player->player_tag); ?></span>
                        <?php endif; ?>

                        
                        <img src="<?php echo e(asset('images/logo2.png')); ?>" alt="" class="pcard-bg-logo" aria-hidden="true">

                        <?php if($player->photo_url): ?>
                            <img src="<?php echo e($player->photo_url); ?>" alt="<?php echo e($player->name); ?>" class="pcard-player-img" loading="lazy">
                        <?php else: ?>
                            <div class="pcard-initials"><?php echo e($player->initials); ?></div>
                        <?php endif; ?>

                        <div class="pcard-overlay">
                            <h4><?php echo e(__('site.player_stats')); ?></h4>
                            <div class="pcard-stats">
                                <div class="pcard-stat"><span class="pcard-statnum"><?php echo e($player->matches_played); ?></span><span class="pcard-statlabel"><?php echo e(__('site.matches')); ?></span></div>
                                <div class="pcard-stat"><span class="pcard-statnum"><?php echo e($player->runs); ?></span><span class="pcard-statlabel"><?php echo e(__('site.runs')); ?></span></div>
                                <div class="pcard-stat"><span class="pcard-statnum"><?php echo e($player->wickets); ?></span><span class="pcard-statlabel"><?php echo e(__('site.wickets')); ?></span></div>
                            </div>
                            <a href="<?php echo e(route('players.profile', $player)); ?>" class="pcard-viewbtn"><?php echo e(__('site.view_profile')); ?> &rarr;</a>
                        </div>
                    </div>
                    <div class="pcard-bottom">
                        <div class="pcard-roleicon">
                            <?php if($player->role_icon_path): ?>
                                <img src="<?php echo e($player->role_icon_path); ?>" alt="" class="pcard-icon-img">
                            <?php else: ?>
                                <?php echo e($player->role === 'Bowler' ? '&#127919;' : ($player->role === 'Wicketkeeper' ? '&#129524;' : ($player->role === 'All-rounder' ? '&#9889;' : '&#127951;'))); ?>

                            <?php endif; ?>
                        </div>
                        <div class="pcard-name"><?php echo e($player->display_name); ?></div>
                        <span class="pcard-rolepill"><?php echo e($player->display_role); ?></span>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="card"><p class="muted"><?php echo e(__('site.no_players')); ?></p></div>
            <?php endif; ?>
        </div>

        <?php echo $__env->make('frontend.partials.pagination', ['paginator' => $players], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\players\index.blade.php ENDPATH**/ ?>