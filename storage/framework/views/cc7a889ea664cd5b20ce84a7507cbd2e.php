<?php $__env->startSection('title', $post->display_title); ?>

<?php
    $metaDescription = $post->display_excerpt ?: \Illuminate\Support\Str::limit(trim((string) $post->display_content), 155);
?>
<?php $__env->startSection('meta_description', $metaDescription); ?>
<?php $__env->startSection('og_type', 'article'); ?>
<?php if($post->image): ?>
    <?php $__env->startSection('og_image', asset($post->image)); ?>
<?php endif; ?>

<?php $__env->startPush('head'); ?>
    <script type="application/ld+json">
        <?php echo json_encode([
            '<?php $__contextArgs = [];
if (context()->has($__contextArgs[0])) :
if (isset($value)) { $__contextPrevious[] = $value; }
$value = context()->get($__contextArgs[0]); ?>' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => \Illuminate\Support\Str::limit($post->display_title, 110),
            'description' => \Illuminate\Support\Str::limit(strip_tags((string) ($post->display_excerpt ?: $post->display_content)), 200),
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => route('news.show', $post)],
            'url' => route('news.show', $post),
            'image' => $post->image ? [asset($post->image)] : [asset('images/logo.png')],
            'datePublished' => $post->published_at?->toAtomString(),
            'dateModified' => $post->updated_at?->toAtomString(),
            'inLanguage' => app()->getLocale(),
            'author' => ['@type' => 'Organization', 'name' => __('site.rcb_team_name')],
            'publisher' => [
                '@type' => 'Organization',
                'name' => __('site.rcb_team_name'),
                'logo' => ['@type' => 'ImageObject', 'url' => asset('images/logo.png')],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>

    </script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $keyInfo = collect($post->details ?? [])
        ->filter(fn ($row) => trim((string) ($row['label'] ?? '')) !== '' && trim((string) ($row['value'] ?? '')) !== '')
        ->values();
?>
<section class="nd-section">
    <div class="container">
        <nav class="nd-crumb" aria-label="<?php echo e(__('site.breadcrumb')); ?>">
            <a href="<?php echo e(route('home')); ?>"><?php echo e(__('site.nav.home')); ?></a>
            <span>/</span>
            <a href="<?php echo e(route('news.index')); ?>"><?php echo e(__('site.nav.news')); ?></a>
            <span>/</span>
            <span class="nd-crumb-current"><?php echo e(\Illuminate\Support\Str::limit($post->display_title, 60)); ?></span>
        </nav>

        <div class="nd-layout">
            <article class="nd-article">
                <header class="nd-head">
                    <div class="nd-eyebrow">
                        <span class="nd-chip"><i class="nd-dot"></i> <?php echo e(__('site.nav.news')); ?></span>
                        <span class="nd-headdate"><?php echo e($post->published_at?->translatedFormat('d M Y')); ?></span>
                    </div>

                    <h1 class="nd-title"><?php echo e($post->display_title); ?></h1>
                </header>

                <?php if($post->image): ?>
                    <figure class="nd-hero">
                        <img src="<?php echo e(asset($post->image)); ?>" alt="<?php echo e($post->display_title); ?>">
                    </figure>
                <?php endif; ?>

                <div class="nd-divider" aria-hidden="true"></div>

                <?php if($post->display_excerpt): ?>
                    <p class="nd-intro"><?php echo e($post->display_excerpt); ?></p>
                <?php endif; ?>

                <?php if($keyInfo->isNotEmpty()): ?>
                    <?php if($post->display_excerpt): ?>
                        <div class="nd-divider" aria-hidden="true"></div>
                    <?php endif; ?>
                    <dl class="nd-details">
                        <?php $__currentLoopData = $keyInfo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="nd-detail-row">
                                <dt><?php echo e($row['label']); ?></dt>
                                <span class="nd-detail-colon">:</span>
                                <dd><?php echo e($row['value']); ?></dd>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </dl>
                <?php endif; ?>

                <?php if(trim((string) $post->display_content) !== ''): ?>
                    <div class="nd-content">
                        <?php echo nl2br(e((string) $post->display_content)); ?>

                    </div>
                <?php endif; ?>

                <div class="nd-footer">
                    <a href="<?php echo e(route('news.index')); ?>" class="nd-back">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        <?php echo e(__('site.news.back')); ?>

                    </a>
                </div>
            </article>

            <aside class="nd-aside">
                <?php if($related->isNotEmpty()): ?>
                    <div class="nd-side-card">
                        <h2 class="nd-side-title">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/></svg>
                            <?php echo e(__('site.news.related')); ?>

                        </h2>
                        <div class="nd-side-list">
                            <?php $__currentLoopData = $related; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(route('news.show', $item)); ?>" class="nd-side-item">
                                    <div class="nd-side-thumb">
                                        <?php if($item->image): ?>
                                            <img src="<?php echo e(asset($item->image)); ?>" alt="<?php echo e($item->display_title); ?>" loading="lazy">
                                        <?php else: ?>
                                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <?php endif; ?>
                                    </div>
                                    <div class="nd-side-text">
                                        <h3><?php echo e(\Illuminate\Support\Str::limit($item->display_title, 70)); ?></h3>
                                        <span><?php echo e($item->published_at?->translatedFormat('d M Y')); ?></span>
                                    </div>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <a href="<?php echo e(route('news.index')); ?>" class="nd-side-more">
                            <?php echo e(__('site.view_all')); ?>

                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\news\detail.blade.php ENDPATH**/ ?>