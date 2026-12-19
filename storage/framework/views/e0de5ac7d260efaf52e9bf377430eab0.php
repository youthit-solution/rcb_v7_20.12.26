<?php $__env->startSection('title', __('site.search_page.title')); ?>
<?php $__env->startSection('meta_robots', 'noindex, follow'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="page-head">
            <h1><?php echo e(__('site.search_page.title')); ?></h1>
            <?php if($query !== ''): ?>
                <p><?php echo e(__('site.results_for', ['q' => $query])); ?></p>
            <?php else: ?>
                <p><?php echo e(__('site.search_page.subtitle')); ?></p>
            <?php endif; ?>
        </div>

        <?php if($query === ''): ?>
            <div class="card"><p class="muted"><?php echo e(__('site.search_page.empty')); ?></p></div>
        <?php endif; ?>

        <?php if($players->isNotEmpty()): ?>
            <section class="section">
                <div class="section-head"><h2><?php echo e(__('site.players')); ?></h2></div>
                <div class="player-grid">
                    <?php $__currentLoopData = $players; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="card player-card">
                            <div class="player-avatar"><?php echo e($player->initials); ?></div>
                            <h3><a href="<?php echo e(route('players.profile', $player)); ?>"><?php echo e($player->display_name); ?></a></h3>
                            <a href="<?php echo e(route('players.profile', $player)); ?>" class="btn btn-outline" style="margin-top:.5rem;"><?php echo e(__('site.view_profile')); ?></a>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if($teams->isNotEmpty()): ?>
            <section class="section">
                <div class="section-head"><h2><?php echo e(__('site.teams_page.title')); ?></h2></div>
                <div class="tcard-grid">
                    <?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('teams.profile', $team->slug)); ?>" class="tcard">
                            <div class="tcard-logo-row">
                                <div class="tcard-logo-ring">
                                    <?php if($team->logo_url): ?>
                                        <img loading="lazy" src="<?php echo e($team->logo_url); ?>" alt="<?php echo e($team->name); ?>" class="tcard-logo">
                                    <?php else: ?>
                                        <div class="tcard-logo-fallback"><?php echo e(mb_strtoupper(mb_substr($team->name, 0, 2))); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="tcard-body">
                                <h3 class="tcard-name"><?php echo e($team->display_name); ?></h3>
                                <?php if($team->short_name): ?>
                                    <p class="tcard-short"><?php echo e($team->short_name); ?></p>
                                <?php endif; ?>
                                <?php if($team->location): ?>
                                    <p class="muted"><?php echo e($team->location); ?></p>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if($matches->isNotEmpty()): ?>
            <section class="section">
                <div class="section-head"><h2><?php echo e(__('site.matches')); ?></h2></div>
                <div class="match-grid">
                    <?php $__currentLoopData = $matches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="match-card" data-href="<?php echo e(route('scoreboard.show', $match->scoreboard_route_key)); ?>">
                            <span class="badge badge-matchno"><?php echo e(__('site.match')); ?> <?php echo e($match->match_number); ?></span>
                            <span class="badge badge-<?php echo e($match->status); ?>"><?php echo e(__('site.match_status.' . $match->status)); ?></span>
                            <div class="match-date-pill"><?php echo e($match->match_date->translatedFormat('d M Y')); ?></div>
                            <div class="match-teams">
                                <div class="match-team">
                                    <img loading="lazy" class="team-logo" src="<?php echo e($match->rcb_logo_url); ?>" alt="<?php echo e(__('site.rcb_team_name')); ?>">
                                    <div class="match-score">-</div>
                                </div>
                                <span class="vs-badge"><?php echo e(__('site.vs')); ?></span>
                                <div class="match-team right">
                                    <div class="match-score">-</div>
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
                            <div class="match-footer">📍 <?php echo e($match->venue); ?></div>
                            </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if($news->isNotEmpty()): ?>
            <section class="section">
                <div class="section-head"><h2><?php echo e(__('site.nav.news')); ?></h2></div>
                <div class="news-grid">
                    <?php $__currentLoopData = $news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="card news-card">
                            <p class="news-date">📅 <?php echo e($post->published_at?->format('d M Y')); ?></p>
                            <h3><?php echo e($post->display_title); ?></h3>
                            <a href="<?php echo e(route('news.show', $post)); ?>" class="read-more"><?php echo e(__('site.read_more')); ?> &rarr;</a>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if($gallery->isNotEmpty()): ?>
            <section class="section">
                <div class="section-head"><h2><?php echo e(__('site.nav.gallery')); ?></h2></div>
                <div class="news-grid">
                    <?php $__currentLoopData = $gallery; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="card news-card">
                            <p class="news-date"><?php echo e($photo->type === 'video' ? '🎬' : '🖼️'); ?> <?php echo e($photo->display_date ?? ''); ?></p>
                            <h3>
                                <a href="<?php echo e($photo->type === 'video' ? route('pages.gallery-videos') : route('pages.gallery')); ?>"><?php echo e($photo->display_title); ?></a>
                            </h3>
                            <span class="muted"><?php echo e($photo->type === 'video' ? __('site.gallery.video_gallery') : __('site.gallery.photo_gallery')); ?></span>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if($sponsors->isNotEmpty()): ?>
            <section class="section">
                <div class="section-head"><h2><?php echo e(__('site.live_search.sponsors')); ?></h2></div>
                <div class="sponsor-grid">
                    <?php $__currentLoopData = $sponsors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sponsor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a class="card sponsor-card" href="<?php echo e(route('sponsors.index')); ?>">
                            <?php if($sponsor->logo): ?>
                                <img class="sponsor-logo" src="<?php echo e(asset($sponsor->logo)); ?>" alt="<?php echo e($sponsor->display_name); ?>" loading="lazy">
                            <?php endif; ?>
                            <span><?php echo e($sponsor->display_name); ?></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if(!empty($pages)): ?>
            <section class="section">
                <div class="section-head"><h2><?php echo e(__('site.live_search.pages')); ?></h2></div>
                <div class="news-grid">
                    <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="card news-card">
                            <h3><a href="<?php echo e($page['url']); ?>"><?php echo e($page['title']); ?></a></h3>
                            <a href="<?php echo e($page['url']); ?>" class="read-more"><?php echo e(__('site.read_more')); ?> &rarr;</a>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if($query !== '' && $players->isEmpty() && $teams->isEmpty() && $matches->isEmpty() && $news->isEmpty() && $gallery->isEmpty() && $sponsors->isEmpty() && empty($pages)): ?>
            <div class="card">
                <p class="muted"><?php echo e(__('site.no_results_for', ['q' => $query])); ?></p>
                <p class="muted"><?php echo e(__('site.search_page.no_results')); ?></p>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\search\results.blade.php ENDPATH**/ ?>