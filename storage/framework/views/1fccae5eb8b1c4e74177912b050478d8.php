<?php $__env->startSection('title', __('site.gallery.video_gallery')); ?>

<?php $__env->startSection('content'); ?>
    <div class="pgal-wrap">
        <div class="pgal-head">
            <div>
                <h2 class="pgal-title">🏆 <?php echo e(__('site.gallery.sports_highlights')); ?></h2>
                <p class="pgal-sub"><?php echo e(__('site.gallery.relive_moments')); ?></p>
            </div>
            <div class="pgal-tabs">
                <a href="<?php echo e(route('pages.gallery')); ?>" class="pgal-tab">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <?php echo e(__('site.gallery.photo_gallery')); ?>

                </a>
                <a href="<?php echo e(route('pages.gallery-videos')); ?>" class="pgal-tab active">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <?php echo e(__('site.gallery.video_gallery')); ?>

                </a>
            </div>
        </div>

        <?php if($videos->count()): ?>
            <div class="vgal-grid">
                <?php $__currentLoopData = $videos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="vgal-item" data-code="<?php echo e($video->video_code); ?>" data-title="<?php echo e($video->display_title); ?>" onclick="openVideoModal(this)">
                        <div class="vgal-imgbox">
                            <img src="<?php echo e($video->thumbnail_url); ?>" alt="<?php echo e($video->display_title); ?>" loading="lazy">
                            <div class="vgal-shade">
                                <span class="vgal-play">
                                    <svg fill="currentColor" viewBox="0 0 24 24"><path d="M18 3a5 5 0 0 1 5 5v8a5 5 0 0 1-5 5h-12a5 5 0 0 1-5-5v-8a5 5 0 0 1 5-5zm-9 6v6a1 1 0 0 0 1.514.857l5-3a1 1 0 0 0 0-1.714l-5-3a1 1 0 0 0-1.514.857z"/></svg>
                                </span>
                            </div>
                        </div>
                        <div class="vgal-meta">
                            <h3><?php echo e($video->display_title); ?></h3>
                            <p><?php echo e($video->display_date ?? ''); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php echo $__env->make('frontend.partials.pagination', ['paginator' => $videos], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php else: ?>
            <div class="pgal-empty">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                <p><?php echo e(__('site.gallery.no_videos')); ?></p>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <div id="videoModal" class="vgal-modal" onclick="closeVideoModal(event)">
        <div class="vgal-modal-inner" onclick="event.stopPropagation()">
            <iframe id="videoIframe" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            <div id="videoTitle" class="vgal-modal-title"></div>
        </div>
        <button class="pgal-lb-btn close" onclick="closeVideoModal(event)">✕</button>
    </div>
    <script>
        function openVideoModal(el) {
            document.getElementById('videoIframe').src = 'https://www.youtube.com/embed/' + el.getAttribute('data-code') + '?autoplay=1';
            document.getElementById('videoTitle').innerText = el.getAttribute('data-title');
            document.getElementById('videoModal').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeVideoModal(e) {
            if (e && e.target.classList && e.target.classList.contains('pgal-lb-btn') && !e.target.classList.contains('close')) return;
            document.getElementById('videoIframe').src = '';
            document.getElementById('videoModal').classList.remove('open');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeVideoModal();
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\pages\gallery-videos.blade.php ENDPATH**/ ?>