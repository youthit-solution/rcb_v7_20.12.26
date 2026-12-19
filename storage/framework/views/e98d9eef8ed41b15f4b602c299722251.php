<?php $__env->startSection('title', __('site.about.title')); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="page-head">
            <h1><?php echo e(__('site.about.title')); ?></h1>
            <p><?php echo e(__('site.about.subtitle')); ?></p>
        </div>

        <section class="section">
            <div class="card about-card about-hero">
                <div class="about-hero-copy">
                    <?php if(trim(strip_tags($whoHtml)) !== ''): ?>
                        <h2><?php echo e(__('site.about.who_we_are')); ?></h2>
                    <?php endif; ?>
                    <div class="about-hero-body" id="aboutBody">
                        <div class="about-rich"><?php echo $whoHtml; ?></div>
                        <?php if(filled($believeText)): ?>
                            <p><?php echo e($believeText); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php if(trim(strip_tags($whoHtml)) !== '' || filled($believeText)): ?>
                        <button type="button" class="about-more-btn" id="aboutMoreBtn"
                                data-more="<?php echo e(__('site.about.see_more')); ?>" data-less="<?php echo e(__('site.about.see_less')); ?>"
                                aria-expanded="false" aria-controls="aboutBody">
                            <span><?php echo e(__('site.about.see_more')); ?></span>
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                    <?php endif; ?>
                </div>
                <figure class="about-hero-media">
                    <img src="<?php echo e(asset($aboutImage)); ?>" alt="<?php echo e(__('site.about.about_image_alt')); ?>" fetchpriority="high" loading="eager">
                    <figcaption class="about-hero-badge"><?php echo e(__('site.about.since')); ?> <?php echo e($since); ?></figcaption>
                </figure>
            </div>
        </section>

        <section class="section">
            <div class="stats-grid">
                <div class="card stat-card">
                    <span class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    </span>
                    <span class="stat-number"><?php echo e($matchesPlayed); ?></span>
                    <span class="stat-label"><?php echo e(__('site.records.matches_played')); ?></span>
                </div>
                <div class="card stat-card">
                    <span class="stat-icon gold">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21h8M12 17v4"/><path d="M7 4h10v4a5 5 0 0 1-10 0V4z"/><path d="M7 5H4v1.5A3.5 3.5 0 0 0 7.5 10M17 5h3v1.5A3.5 3.5 0 0 1 16.5 10"/></svg>
                    </span>
                    <span class="stat-number"><?php echo e($wins); ?></span>
                    <span class="stat-label"><?php echo e(__('site.about.victories')); ?></span>
                </div>
                <div class="card stat-card">
                    <span class="stat-icon green">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </span>
                    <span class="stat-number"><?php echo e($playerCount); ?></span>
                    <span class="stat-label"><?php echo e(__('site.about.squad_players')); ?></span>
                </div>
                <div class="card stat-card">
                    <span class="stat-icon violet">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22V3"/><path d="M4 3h13l-2.5 4L17 11H4"/></svg>
                    </span>
                    <span class="stat-number"><?php echo e($since); ?></span>
                    <span class="stat-label"><?php echo e(__('site.about.since')); ?></span>
                </div>
            </div>
        </section>

        <?php if(filled($missionText) || filled($visionText)): ?>
        <section class="section">
            <div class="about-columns">
                <?php if(filled($missionText)): ?>
                    <div class="card">
                        <h2><?php echo e(__('site.about.mission')); ?></h2>
                        <p><?php echo e($missionText); ?></p>
                    </div>
                <?php endif; ?>
                <?php if(filled($visionText)): ?>
                    <div class="card">
                        <h2><?php echo e(__('site.about.vision')); ?></h2>
                        <p><?php echo e($visionText); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <?php endif; ?>

        <?php if(filled($homeText)): ?>
            <section class="section">
                <div class="card about-card">
                    <h2><?php echo e(__('site.about.home_ground')); ?></h2>
                    <p><?php echo e($homeText); ?></p>
                    <p><?php echo e(__('site.about.join_before')); ?> <a href="<?php echo e(route('be-a-player.create')); ?>" class="text-link"><?php echo e(__('site.be_a_player')); ?></a> <?php echo e(__('site.about.join_after')); ?></p>
                </div>
            </section>
        <?php endif; ?>

        <?php if($customSections->isNotEmpty()): ?>
            <section class="section">
                <div class="about-columns">
                    <?php $__currentLoopData = $customSections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="card about-card">
                            <h2><?php echo e($section['title']); ?></h2>
                            <p><?php echo nl2br(e($section['body'])); ?></p>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\pages\about.blade.php ENDPATH**/ ?>