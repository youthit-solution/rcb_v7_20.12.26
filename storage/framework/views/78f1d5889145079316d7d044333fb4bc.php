<?php $__env->startSection('title', __('site.admin.dashboard')); ?>

<?php $__env->startSection('content'); ?>
<div class="dash-head">
    <div>
        <h1><?php echo e(__('site.admin.dashboard')); ?></h1>
        <p><?php echo e(__('site.admin.welcome_text')); ?></p>
    </div>
    <div class="dash-date">
        <span class="admin-ico"><i class="fas fa-calendar-alt"></i></span>
        <span><?php echo e(now()->translatedFormat('l, d M Y')); ?></span>
    </div>
</div>

<div class="stat-cards">
    <a href="<?php echo e(route('admin.players.index')); ?>" class="stat-card teal">
        <div class="sc-top">
            <div>
                <p class="sc-label"><?php echo e(__('site.admin.total_players')); ?></p>
                <p class="sc-num"><?php echo e(number_format($playersCount)); ?></p>
            </div>
            <div class="icon-bg"><span class="admin-ico"><i class="fas fa-users"></i></span></div>
        </div>
        <div class="glow"></div>
    </a>
    <a href="<?php echo e(route('admin.teams.index')); ?>" class="stat-card blue">
        <div class="sc-top">
            <div>
                <p class="sc-label"><?php echo e(__('site.admin.total_teams')); ?></p>
                <p class="sc-num"><?php echo e(number_format($teamsCount)); ?></p>
            </div>
            <div class="icon-bg"><span class="admin-ico"><i class="fas fa-shield-alt"></i></span></div>
        </div>
        <div class="glow"></div>
    </a>
    <a href="<?php echo e(route('admin.matches.index')); ?>" class="stat-card purple">
        <div class="sc-top">
            <div>
                <p class="sc-label"><?php echo e(__('site.admin.total_matches')); ?></p>
                <p class="sc-num"><?php echo e(number_format($matchesCount)); ?></p>
            </div>
            <div class="icon-bg"><span class="admin-ico"><i class="fas fa-calendar-alt"></i></span></div>
        </div>
        <div class="glow"></div>
    </a>
    <a href="<?php echo e(route('admin.news.index')); ?>" class="stat-card orange">
        <div class="sc-top">
            <div>
                <p class="sc-label"><?php echo e(__('site.admin.total_news')); ?></p>
                <p class="sc-num"><?php echo e(number_format($newsCount)); ?></p>
            </div>
            <div class="icon-bg"><span class="admin-ico"><i class="fas fa-newspaper"></i></span></div>
        </div>
        <div class="glow"></div>
    </a>
</div>

<div class="dash-mid">
    <div class="dash-card dash-card-pad">
        <h3 class="dash-card-title"><span class="admin-ico"><i class="fas fa-chart-pie"></i></span><?php echo e(__('site.admin.match_statistics')); ?></h3>
        <div class="ms-grid">
            <div class="ms-box green">
                <span class="num"><?php echo e($stats['completed']); ?></span>
                <span class="lbl"><?php echo e(__('site.admin.completed')); ?></span>
            </div>
            <div class="ms-box yellow">
                <span class="num"><?php echo e($stats['upcoming']); ?></span>
                <span class="lbl"><?php echo e(__('site.admin.upcoming')); ?></span>
            </div>
            <div class="ms-box red">
                <span class="num"><?php echo e($stats['live']); ?></span>
                <span class="lbl"><?php echo e(__('site.admin.live')); ?></span>
            </div>
            <div class="ms-box gray">
                <span class="num"><?php echo e($stats['abandoned']); ?></span>
                <span class="lbl"><?php echo e(__('site.admin.abandoned')); ?></span>
            </div>
            <div class="ms-box blue">
                <span class="num"><?php echo e($stats['total']); ?></span>
                <span class="lbl"><?php echo e(__('site.admin.total')); ?></span>
            </div>
        </div>
    </div>

    <div class="dash-card dash-card-pad">
        <h3 class="dash-card-title"><span class="admin-ico"><i class="fas fa-bolt"></i></span><?php echo e(__('site.admin.quick_actions')); ?></h3>
        <div class="qa-grid">
            <a href="<?php echo e(route('admin.players.create')); ?>" class="qa-tile teal">
                <span class="admin-ico"><i class="fas fa-user-plus"></i></span>
                <span class="lbl"><?php echo e(__('site.admin.add_player')); ?></span>
            </a>
            <a href="<?php echo e(route('admin.teams.create')); ?>" class="qa-tile blue">
                <span class="admin-ico"><i class="fas fa-plus-circle"></i></span>
                <span class="lbl"><?php echo e(__('site.admin.add_team')); ?></span>
            </a>
            <a href="<?php echo e(route('admin.matches.create')); ?>" class="qa-tile green">
                <span class="admin-ico"><i class="fas fa-calendar-plus"></i></span>
                <span class="lbl"><?php echo e(__('site.admin.schedule_match')); ?></span>
            </a>
            <a href="<?php echo e(route('admin.news.create')); ?>" class="qa-tile purple">
                <span class="admin-ico"><i class="fas fa-edit"></i></span>
                <span class="lbl"><?php echo e(__('site.admin.add_news')); ?></span>
            </a>
        </div>
    </div>
</div>

<div class="dash-card" style="margin-bottom: 1.5rem;">
    <div class="rm-head">
        <h3>
            <span class="admin-ico"><i class="fas fa-history"></i></span>
            <?php echo e(__('site.admin.recent_matches')); ?>

            <span class="count-chip"><?php echo e($recentMatches->count()); ?> <?php echo e(__('site.admin.matches')); ?></span>
        </h3>
        <a href="<?php echo e(route('admin.matches.index')); ?>"><?php echo e(__('site.view_all')); ?> <i class="fas fa-arrow-right" style="font-size:.6rem;"></i></a>
    </div>
    <?php if($recentMatches->isEmpty()): ?>
        <div class="rm-empty">
            <div class="rm-empty-ico"><i class="fas fa-calendar-alt"></i></div>
            <p><?php echo e(__('site.no_matches')); ?></p>
            <a href="<?php echo e(route('admin.matches.create')); ?>" style="color:#1d4ed8;font-size:.85rem;text-decoration:none;font-weight:500;"><?php echo e(__('site.admin.add_match')); ?></a>
        </div>
    <?php else: ?>
        <div class="rm-list">
            <?php $__currentLoopData = $recentMatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="rm-row">
                    <div style="display:flex;flex-direction:column;gap:.5rem;">
                        <div class="rm-meta">
                            <span class="rm-id">#<?php echo e($match->match_number ?? $match->id); ?></span>
                            <span class="rm-date"><i class="far fa-calendar-alt"></i> <?php echo e($match->match_date?->translatedFormat('d M Y') ?? 'TBD'); ?></span>
                            <?php if($match->venue): ?>
                                <span class="rm-venue"><i class="fas fa-map-pin"></i> <?php echo e(Str::limit($match->venue, 20)); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="rm-teams">
                            <div class="rm-team">
                                <img src="<?php echo e($match->rcb_logo_url); ?>" alt="RCB">
                                <a href="<?php echo e(route('pages.teams')); ?>" target="_blank">Real Challenger Boys</a>
                            </div>
                            <span class="rm-vs">VS</span>
                            <div class="rm-team">
                                <?php if($match->opponent_logo_url): ?>
                                    <img src="<?php echo e($match->opponent_logo_url); ?>" alt="<?php echo e($match->display_opponent_name); ?>">
                                <?php else: ?>
                                    <span class="rm-fallback"><?php echo e(Str::upper(Str::substr($match->display_opponent_name, 0, 2))); ?></span>
                                <?php endif; ?>
                                <a href="<?php echo e($match->opponent_team_id ? route('teams.profile', $match->opponentTeam->slug) : '#'); ?>" <?php if (! ($match->opponent_team_id)): ?> onclick="return false;" <?php endif; ?> title="<?php echo e($match->display_opponent_name); ?>"><?php echo e($match->display_opponent_name); ?></a>
                            </div>
                        </div>
                    </div>
                    <div class="rm-side">
                        <div class="rm-score">
                            <div class="val"><?php echo e($match->rcb_score ?: '-'); ?> <small>-</small> <?php echo e($match->opponent_score ?: '-'); ?></div>
                            <div class="ov"><?php echo e($match->rcb_overs ? '(' . $match->rcb_overs . ' ov)' : ''); ?> <?php echo e($match->opponent_overs ? '(' . $match->opponent_overs . ' ov)' : ''); ?></div>
                        </div>
                        <div class="rm-status">
                            <span class="rm-badge <?php echo e($match->status); ?>">
                                <span class="status-dot <?php echo e($match->status); ?>"></span>
                                <?php echo e(__('site.' . $match->status)); ?>

                            </span>
                            <?php if($match->result_text): ?>
                                <span class="rm-result" title="<?php echo e($match->result_text); ?>"><?php echo e(Str::limit($match->result_text, 25)); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="rm-actions">
                            <a href="<?php echo e(route('admin.matches.edit', $match)); ?>" class="rm-act" title="<?php echo e(__('site.admin.edit')); ?>">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?php echo e(route('admin.scoreboards.edit', ['match' => $match])); ?>?team=summary" class="rm-act rm-act-score" title="<?php echo e(__('site.admin.match_result')); ?>">
                                <i class="fas fa-chart-line"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>

<div class="dash-bottom">
    <div class="dash-card">
        <div class="rm-head" style="background:linear-gradient(90deg, rgba(249,250,251,.8), #fff);">
            <h3>
                <span class="admin-ico" style="color:#f97316;"><i class="fas fa-newspaper"></i></span>
                <?php echo e(__('site.admin.recent_news')); ?>

            </h3>
            <a href="<?php echo e(route('admin.news.index')); ?>"><?php echo e(__('site.view_all')); ?> <i class="fas fa-arrow-right" style="font-size:.6rem;"></i></a>
        </div>
        <div class="rm-list">
            <?php if($recentNews->isEmpty()): ?>
                <div class="rn-empty"><i class="fas fa-newspaper" style="font-size:1.4rem;display:block;margin-bottom:.5rem;color:#d1d5db;"></i><?php echo e(__('site.admin.no_news')); ?></div>
            <?php else: ?>
                <?php $__currentLoopData = $recentNews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $news): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rn-row">
                        <div style="flex:1;min-width:0;">
                            <p class="t" title="<?php echo e($news->display_title); ?>"><?php echo e($news->display_title); ?></p>
                            <p class="d"><i class="far fa-clock"></i> <?php echo e($news->published_at?->translatedFormat('d M Y, h:i A')); ?></p>
                        </div>
                        <span class="rn-chip"><?php echo e(__('site.admin.active')); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="dash-card">
        <div class="rm-head" style="background:linear-gradient(90deg, rgba(249,250,251,.8), #fff);">
            <h3>
                <span class="admin-ico"><i class="fas fa-user-plus"></i></span>
                <?php echo e(__('site.admin.recent_players')); ?>

            </h3>
            <a href="<?php echo e(route('admin.players.index')); ?>"><?php echo e(__('site.view_all')); ?> <i class="fas fa-arrow-right" style="font-size:.6rem;"></i></a>
        </div>
        <div class="rm-list">
            <?php if($recentPlayers->isEmpty()): ?>
                <div class="rn-empty"><i class="fas fa-users" style="font-size:1.4rem;display:block;margin-bottom:.5rem;color:#d1d5db;"></i><?php echo e(__('site.admin.no_players')); ?></div>
            <?php else: ?>
                <?php $__currentLoopData = $recentPlayers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rp-row">
                        <div class="rp-left">
                            <span class="rp-init"><?php echo e(Str::upper(Str::substr($player->name, 0, 1))); ?></span>
                            <div style="min-width:0;">
                                <p class="t" title="<?php echo e($player->display_name); ?>"><?php echo e($player->display_name); ?></p>
                                <p class="d"><?php echo e($player->display_role); ?></p>
                            </div>
                        </div>
                        <span class="rp-chip"><i class="fas fa-check-circle" style="font-size:.55rem;margin-right:.2rem;"></i><?php echo e(__('site.admin.active')); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\dashboard.blade.php ENDPATH**/ ?>