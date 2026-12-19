<?php $__env->startSection('title', __('site.gallery.photo_gallery')); ?>

<?php $__env->startSection('content'); ?>
    <div class="pgal-wrap">
        <div class="pgal-head">
            <div>
                <h2 class="pgal-title">🏆 <?php echo e(__('site.gallery.sports_highlights')); ?></h2>
                <p class="pgal-sub"><?php echo e(__('site.gallery.relive_moments')); ?></p>
            </div>
            <div class="pgal-tabs">
                <a href="<?php echo e(route('pages.gallery')); ?>" class="pgal-tab active">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <?php echo e(__('site.gallery.photo_gallery')); ?>

                </a>
                <a href="<?php echo e(route('pages.gallery-videos')); ?>" class="pgal-tab">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <?php echo e(__('site.gallery.video_gallery')); ?>

                </a>
            </div>
        </div>

        <?php if($photos->count()): ?>
            <div class="pgal-grid">
                <?php $__currentLoopData = $photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="pgal-item" onclick="openLightbox(<?php echo e($loop->index); ?>)">
                        <div class="pgal-imgbox">
                            <img src="<?php echo e(asset($photo->image)); ?>" alt="<?php echo e($photo->display_title); ?>" loading="lazy">
                            <div class="pgal-overlay">
                                <span class="pgal-zoom">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                </span>
                            </div>
                        </div>
                        <div class="pgal-meta">
                            <h3><?php echo e($photo->display_title); ?></h3>
                            <p><?php echo e($photo->display_date ?? ''); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php echo $__env->make('frontend.partials.pagination', ['paginator' => $photos], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php else: ?>
            <div class="pgal-empty">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p><?php echo e(__('site.gallery.no_photos')); ?></p>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <?php
        $galleryData = $photos->map(function ($p) {
            return [
                'image' => asset($p->image),
                'title' => $p->display_title,
                'date' => $p->display_date ?? '',
            ];
        })->values()->all();
    ?>
    <div id="lightboxModal" class="pgal-lightbox" onclick="closeLightbox(event)">
        <div class="pgal-lightbox-inner" onclick="event.stopPropagation()">
            <img loading="lazy" id="lightboxImage" src="" alt="">
            <div class="pgal-lightbox-cap">
                <h3 id="lightboxTitle"></h3>
                <p id="lightboxDate"></p>
            </div>
        </div>
        <button class="pgal-lb-btn close" onclick="closeLightbox(event)">✕</button>
        <button class="pgal-lb-btn prev" onclick="stepLightbox(-1, event)">❮</button>
        <button class="pgal-lb-btn next" onclick="stepLightbox(1, event)">❯</button>
    </div>
    <script>
        var galleryData = <?php echo json_encode($galleryData, 15, 512) ?>;
        var currentIndex = 0;

        function openLightbox(i) {
            currentIndex = i;
            updateLightbox();
            document.getElementById('lightboxModal').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox(e) {
            if (e && e.target.classList && e.target.classList.contains('pgal-lb-btn') && !e.target.classList.contains('close')) return;
            document.getElementById('lightboxModal').classList.remove('open');
            document.body.style.overflow = '';
        }

        function stepLightbox(dir, e) {
            if (e) e.stopPropagation();
            currentIndex = (currentIndex + dir + galleryData.length) % galleryData.length;
            updateLightbox();
        }

        function updateLightbox() {
            var d = galleryData[currentIndex];
            document.getElementById('lightboxImage').src = d.image;
            document.getElementById('lightboxTitle').innerText = d.title;
            document.getElementById('lightboxDate').innerText = d.date;
        }

        document.addEventListener('keydown', function (e) {
            if (!document.getElementById('lightboxModal').classList.contains('open')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') stepLightbox(-1);
            if (e.key === 'ArrowRight') stepLightbox(1);
        });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\pages\gallery.blade.php ENDPATH**/ ?>