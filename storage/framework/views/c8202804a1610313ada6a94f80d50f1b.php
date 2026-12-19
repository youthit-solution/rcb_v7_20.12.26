<?php $__env->startSection('title', __('site.nav.home')); ?>

<?php $__env->startSection('content'); ?>
    <div class="container hero-wrap">
        <?php
            $heroSlides = $sliders->isNotEmpty()
                ? $sliders->map(fn ($slider) => [
                    'image' => $slider->image,
                    'alt' => $slider->display_title ?: __('site.rcb_team_name'),
                ])->all()
                : [
                    ['image' => 'images/banner1.webp', 'alt' => __('site.rcb_team_name')],
                    ['image' => 'images/banner2.webp', 'alt' => __('site.rcb_team_name')],
                    ['image' => 'images/banner3.webp', 'alt' => __('site.rcb_team_name')],
                ];
        ?>
        <section class="hero-slider" id="heroSlider">
            <div class="hero-track" id="heroTrack">
                <?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="hero-slide">
                        <img src="<?php echo e(asset($slide['image'])); ?>" alt="<?php echo e($slide['alt']); ?>" <?php if($i > 0): ?> loading="lazy" <?php else: ?> fetchpriority="high" decoding="async" <?php endif; ?>>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="hero-dots">
                <?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button class="hero-dot <?php echo e($i === 0 ? 'active' : ''); ?>" data-slide="<?php echo e($i); ?>" aria-label="<?php echo e(__('site.slide')); ?> <?php echo e($i + 1); ?>"></button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    </div>

    <div class="container">
        <?php if($liveMatches->isNotEmpty()): ?>
            <section class="section home-live-section">
                <div class="section-head">
                    <h2><span class="home-live-indicator"></span><?php echo e(__('site.live_score.live_match')); ?></h2>
                    <a href="<?php echo e(route('fixtures.index', ['status' => 'live'])); ?>" class="btn-viewall"><?php echo e(__('site.view_all')); ?>

                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                <div class="match-grid">
                    <?php $__currentLoopData = $liveMatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('frontend.partials.live-match-card', ['match' => $match], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>

        <section class="section">
            <div class="section-head">
                <h2><?php echo e(__('site.latest_result')); ?></h2>
                <a href="<?php echo e(route('fixtures.index', ['status' => 'completed'])); ?>" class="btn-viewall"><?php echo e(__('site.view_all')); ?>

                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="match-grid match-grid--swipe">
                <?php $__empty_1 = true; $__currentLoopData = $latestResults; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="match-card" data-href="<?php echo e(route('scoreboard.show', $result->scoreboard_route_key)); ?>">
                        <span class="badge badge-matchno"><?php echo e(__('site.match')); ?> <?php echo e($result->match_number); ?></span>
                        <span class="badge badge-completed"><?php echo e(__('site.completed')); ?></span>
                        <div class="match-date-pill"><?php echo e($result->match_date->translatedFormat('d M Y')); ?></div>
                        <div class="match-teams">
                            <div class="match-team">
                                <img loading="lazy" class="team-logo" src="<?php echo e($result->rcb_logo_url); ?>" alt="<?php echo e(__('site.rcb_team_name')); ?>">
                                <div class="match-score"><?php echo e($result->rcb_score ?? '-'); ?> <small>(<?php echo e($result->rcb_overs ?? '-'); ?>)</small></div>
                            </div>
                            <span class="vs-badge"><?php echo e(__('site.vs')); ?></span>
                            <div class="match-team right">
                                <div class="match-score"><?php echo e($result->opponent_score ?? '-'); ?> <small>(<?php echo e($result->opponent_overs ?? '-'); ?>)</small></div>
                                <?php if($result->opponent_logo_url): ?>
                                    <img loading="lazy" class="team-logo opponent" src="<?php echo e($result->opponent_logo_url); ?>" alt="<?php echo e($result->display_opponent_name); ?>">
                                <?php else: ?>
                                    <span class="team-logo opponent"><?php echo e(mb_strtoupper(mb_substr($result->opponent_name, 0, 2))); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="match-names">
                            <span><?php echo e(__('site.rcb_team_name')); ?></span>
                            <span><?php echo e($result->display_opponent_name); ?></span>
                        </div>
                        <div class="match-footer <?php echo e($result->won ? '' : 'lost'); ?>"><?php echo e($result->result_label); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="card"><p class="muted"><?php echo e(__('site.no_completed_matches')); ?></p></div>
                <?php endif; ?>
            </div>
        </section>

        <section class="section">
            <div class="section-head">
                <h2><?php echo e(__('site.upcoming_fixtures')); ?></h2>
                <a href="<?php echo e(route('fixtures.index', ['status' => 'upcoming'])); ?>" class="btn-viewall"><?php echo e(__('site.view_all')); ?>

                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="match-grid match-grid--swipe">
                <?php $__empty_1 = true; $__currentLoopData = $upcomingMatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="match-card" data-href="<?php echo e(route('scoreboard.show', $match->scoreboard_route_key)); ?>">
                        <span class="badge badge-matchno"><?php echo e(__('site.match')); ?> <?php echo e($match->match_number); ?></span>
                        <span class="badge badge-upcoming"><?php echo e(__('site.upcoming')); ?></span>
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
                            <span><?php echo e(__('site.rcb_team_name')); ?></span>
                            <span><?php echo e($match->display_opponent_name); ?></span>
                        </div>
                        <div class="match-footer">📍 <?php echo e($match->venue); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="card"><p class="muted"><?php echo e(__('site.no_upcoming_fixtures')); ?></p></div>
                <?php endif; ?>
            </div>
        </section>

        <section class="section">
            <div class="section-head">
                <h2><?php echo e(__('site.latest_news')); ?></h2>
                <a href="<?php echo e(route('news.index')); ?>" class="btn-viewall"><?php echo e(__('site.view_all')); ?>

                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="news-grid">
                <?php $__empty_1 = true; $__currentLoopData = $latestNews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
        </section>

        <section class="section">
            <div class="section-head">
                <h2><?php echo e(__('site.players')); ?></h2>
                <a href="<?php echo e(route('players.index')); ?>" class="btn-viewall"><?php echo e(__('site.view_all')); ?>

                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="player-carousel">
                <div class="player-track" id="playerTrack">
                    <?php $__empty_1 = true; $__currentLoopData = $players; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $player): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="player-slide">
                            <div class="pcard">
                                <div class="pcard-img-wrap">
                                    <?php if($player->player_tag): ?>
                                        <span class="pcard-tag"><?php echo e($player->player_tag); ?></span>
                                    <?php endif; ?>

                                    <img loading="lazy" src="<?php echo e(asset('images/logo2.png')); ?>" alt="" class="pcard-bg-logo" aria-hidden="true">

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
                                            <img loading="lazy" src="<?php echo e($player->role_icon_path); ?>" alt="" class="pcard-icon-img">
                                        <?php else: ?>
                                            <?php echo e($player->role === 'Bowler' ? '&#127919;' : ($player->role === 'Wicketkeeper' ? '&#129524;' : ($player->role === 'All-rounder' ? '&#9889;' : '&#127951;'))); ?>

                                        <?php endif; ?>
                                    </div>
                                    <div class="pcard-name"><?php echo e($player->display_name); ?></div>
                                    <span class="pcard-rolepill"><?php echo e($player->display_role); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="card"><p class="muted"><?php echo e(__('site.no_players')); ?></p></div>
                    <?php endif; ?>
                </div>
                <button class="carousel-btn carousel-prev" id="playerPrev" aria-label="<?php echo e(__('site.prev')); ?>">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button class="carousel-btn carousel-next" id="playerNext" aria-label="<?php echo e(__('site.next')); ?>">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </section>

        <section class="section">
            <div class="section-head">
                <h2><?php echo e(__('site.our_sponsors')); ?></h2>
                <a href="<?php echo e(route('sponsors.index')); ?>" class="btn-viewall"><?php echo e(__('site.view_all')); ?>

                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <?php if($sponsors->isNotEmpty()): ?>
                <div class="sponsors-scroll">
                    <div class="sponsors-track">
                        <?php $__currentLoopData = [0, 1]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loopCopy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $__currentLoopData = $sponsors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sponsor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="sponsor-item">
                                    <div class="sponsor-box">
                                        <?php if($sponsor->logo): ?>
                                            <img loading="eager" decoding="async" src="<?php echo e(asset($sponsor->logo)); ?>" alt="<?php echo e($sponsor->display_name); ?>" title="<?php echo e($sponsor->display_name); ?>" onerror="this.onerror=null;this.style.display='none';this.nextElementSibling && (this.nextElementSibling.style.display='grid');">
                                            <span class="sponsor-fallback" style="display:none;"><?php echo e($sponsor->display_name); ?></span>
                                        <?php else: ?>
                                            <?php echo e($sponsor->display_name); ?>

                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="card"><p class="muted"><?php echo e(__('site.no_sponsors')); ?></p></div>
            <?php endif; ?>
        </section>
    </div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views/frontend/home.blade.php ENDPATH**/ ?>