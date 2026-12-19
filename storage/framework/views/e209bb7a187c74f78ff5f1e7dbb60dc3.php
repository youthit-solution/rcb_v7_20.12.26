<?php $__env->startSection('title', $photo->exists ? __('site.admin.edit') . ' — ' . $photo->display_title : __('site.admin.add_gallery')); ?>

<?php $__env->startSection('content'); ?>
<?php ($currentType = old('type', $photo->type ?? 'photo')); ?>

<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-images apl-title-ico"></i> <?php echo e($photo->exists ? __('site.admin.edit') : __('site.admin.add_gallery')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.gallery.index')); ?>"><?php echo e(__('site.admin.gallery')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e($photo->exists ? __('site.admin.edit') : __('site.admin.add')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.gallery.index')); ?>" class="apl-tab <?php echo e($photo->exists ? 'active' : ''); ?>">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_gallery')); ?>

        </a>
        <a href="<?php echo e(route('admin.gallery.create')); ?>" class="apl-tab <?php echo e($photo->exists ? '' : 'active'); ?>">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_gallery')); ?>

        </a>
    </div>
</div>

<form method="POST" enctype="multipart/form-data" class="apf-card"
      action="<?php echo e($photo->exists ? route('admin.gallery.update', $photo) : route('admin.gallery.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($photo->exists): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <h3 class="apf-heading"><i class="fas fa-info-circle apf-heading-ico"></i> <?php echo e(__('site.admin.gallery_information')); ?></h3>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.type')); ?></label>
            <select name="type" id="galleryType" onchange="toggleGalleryType()">
                <option value="photo" <?php if($currentType === 'photo'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.photo')); ?></option>
                <option value="video" <?php if($currentType === 'video'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.video')); ?></option>
            </select>
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.date')); ?></label>
            <input type="date" name="date" value="<?php echo e(old('date', $photo->date?->format('Y-m-d'))); ?>">
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.title')); ?></label>
            <input type="text" name="title" value="<?php echo e(old('title', $photo->title)); ?>" placeholder="<?php echo e(__('site.admin.title')); ?>">
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.title_bn')); ?></label>
            <input type="text" name="title_bn" value="<?php echo e(old('title_bn', $photo->title_bn)); ?>" placeholder="<?php echo e(__('site.admin.title_bn')); ?>">
        </div>
    </div>

    <div class="apf-row gallery-video-fields">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.video_url')); ?></label>
            <input type="text" name="video_code" value="<?php echo e(old('video_code', $photo->video_code)); ?>" placeholder="https://www.youtube.com/watch?v=...">
            <?php $__errorArgs = ['video_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="apf-hint apf-hint-error"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.thumbnail')); ?></label>
            <div class="apf-upload">
                <div class="apf-upload-btn-wrap">
                    <div class="apf-upload-btn">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span><?php echo e(__('site.admin.choose_image')); ?></span>
                    </div>
                    <input type="file" name="thumbnail" accept="image/*">
                </div>
                <div class="apf-preview-wrap">
                    <?php if($photo->thumbnail_url): ?>
                        <img src="<?php echo e($photo->thumbnail_url); ?>" alt="" class="apf-preview apf-preview-wide">
                    <?php else: ?>
                        <div class="apf-preview-empty"><i class="fas fa-image"></i></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="apf-row gallery-photo-fields">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.image')); ?> <?php if(! $photo->exists): ?> <span class="apf-required">*</span><?php endif; ?></label>
            <div class="apf-upload">
                <div class="apf-upload-btn-wrap">
                    <div class="apf-upload-btn">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span><?php echo e(__('site.admin.choose_image')); ?></span>
                    </div>
                    <input type="file" name="image" id="galleryImage" accept="image/*" onchange="previewGalleryImage(event)" <?php echo e($photo->exists ? '' : 'required'); ?>>
                </div>
                <div class="apf-preview-wrap">
                    <img id="galleryImagePreview" src="<?php echo e($photo->image ? asset($photo->image) : ''); ?>" alt="" class="apf-preview apf-preview-wide" <?php if(! $photo->image): ?> style="display:none" <?php endif; ?>>
                    <div class="apf-preview-empty" id="galleryImageEmpty" <?php if($photo->image): ?> style="display:none" <?php endif; ?>>
                        <i class="fas fa-image"></i>
                    </div>
                </div>
            </div>
            <div class="apf-file-name" id="galleryImageName"></div>
            <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="apf-hint apf-hint-error"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.sort_order')); ?></label>
            <input type="number" name="sort_order" value="<?php echo e(old('sort_order', $photo->sort_order ?? 0)); ?>">
        </div>
    </div>

    <div class="apf-actions">
        <a href="<?php echo e(route('admin.gallery.index')); ?>" class="apf-cancel">
            <i class="fas fa-arrow-left"></i> <?php echo e(__('site.admin.cancel')); ?>

        </a>
        <button type="reset" class="apf-reset">
            <i class="fas fa-undo-alt"></i> <?php echo e(__('site.admin.reset')); ?>

        </button>
        <button type="submit" class="apf-submit">
            <i class="fas fa-save"></i> <?php echo e(__('site.admin.save')); ?>

        </button>
    </div>
</form>

<script>
function toggleGalleryType() {
    var type = document.getElementById('galleryType').value;
    document.querySelectorAll('.gallery-video-fields').forEach(function (el) { el.style.display = type === 'video' ? '' : 'none'; });
    document.querySelectorAll('.gallery-photo-fields').forEach(function (el) { el.style.display = type === 'photo' ? '' : 'none'; });
}

function previewGalleryImage(event) {
    var file = event.target.files && event.target.files[0];
    if (!file) return;

    var preview = document.getElementById('galleryImagePreview');
    var empty = document.getElementById('galleryImageEmpty');
    var name = document.getElementById('galleryImageName');

    var reader = new FileReader();
    reader.onload = function (e) {
        preview.src = e.target.result;
        preview.style.display = '';
        if (empty) empty.style.display = 'none';
    };
    reader.readAsDataURL(file);

    if (name) name.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
}

document.addEventListener('DOMContentLoaded', toggleGalleryType);
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\gallery\form.blade.php ENDPATH**/ ?>