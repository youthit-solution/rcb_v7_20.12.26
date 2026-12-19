<?php $__env->startSection('title', $slider->exists ? __('site.admin.edit') . ' — ' . $slider->display_title : __('site.admin.add_slider')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-sliders apl-title-ico"></i> <?php echo e($slider->exists ? __('site.admin.edit') : __('site.admin.add_slider')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.sliders.index')); ?>"><?php echo e(__('site.admin.slider')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e($slider->exists ? __('site.admin.edit') : __('site.admin.add')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.sliders.index')); ?>" class="apl-tab <?php echo e($slider->exists ? 'active' : ''); ?>">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_sliders')); ?>

        </a>
        <a href="<?php echo e(route('admin.sliders.create')); ?>" class="apl-tab <?php echo e($slider->exists ? '' : 'active'); ?>">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_slider')); ?>

        </a>
    </div>
</div>

<form method="POST" enctype="multipart/form-data" class="apf-card"
      action="<?php echo e($slider->exists ? route('admin.sliders.update', $slider) : route('admin.sliders.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($slider->exists): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <h3 class="apf-heading"><i class="fas fa-info-circle apf-heading-ico"></i> <?php echo e(__('site.admin.slider_information')); ?></h3>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.title')); ?></label>
            <input type="text" name="title" value="<?php echo e(old('title', $slider->title)); ?>" placeholder="<?php echo e(__('site.admin.title')); ?>">
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.title_bn')); ?></label>
            <input type="text" name="title_bn" value="<?php echo e(old('title_bn', $slider->title_bn)); ?>" placeholder="<?php echo e(__('site.admin.title_bn')); ?>">
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.image')); ?> <?php if(! $slider->exists): ?> <span class="apf-required">*</span><?php endif; ?></label>
            <div class="apf-upload">
                <div class="apf-upload-btn-wrap">
                    <div class="apf-upload-btn">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span><?php echo e(__('site.admin.choose_image')); ?></span>
                    </div>
                    <input type="file" name="image" id="sliderImage" accept="image/*" onchange="previewSliderImage(event)" <?php echo e($slider->exists ? '' : 'required'); ?>>
                </div>
                <div class="apf-preview-wrap">
                    <img id="sliderImagePreview" src="<?php echo e($slider->image ? asset($slider->image) : ''); ?>" alt="" class="apf-preview apf-preview-wide" <?php if(! $slider->image): ?> style="display:none" <?php endif; ?>>
                    <div class="apf-preview-empty" id="sliderImageEmpty" <?php if($slider->image): ?> style="display:none" <?php endif; ?>>
                        <i class="fas fa-image"></i>
                    </div>
                </div>
            </div>
            <div class="apf-file-name" id="sliderImageName"></div>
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
            <input type="number" name="sort_order" value="<?php echo e(old('sort_order', $slider->sort_order ?? 0)); ?>">
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.status')); ?></label>
            <?php echo $__env->make('backend.partials.status-control', [
                'statusName' => 'is_active',
                'statusId' => 'sliderStatus',
                'statusActive' => (bool) old('is_active', $slider->is_active ?? true),
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    <div class="apf-actions">
        <a href="<?php echo e(route('admin.sliders.index')); ?>" class="apf-cancel">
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
function previewSliderImage(event) {
    var file = event.target.files && event.target.files[0];
    if (!file) return;

    var preview = document.getElementById('sliderImagePreview');
    var empty = document.getElementById('sliderImageEmpty');
    var name = document.getElementById('sliderImageName');

    var reader = new FileReader();
    reader.onload = function (e) {
        preview.src = e.target.result;
        preview.style.display = '';
        if (empty) empty.style.display = 'none';
    };
    reader.readAsDataURL(file);

    if (name) name.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\sliders\form.blade.php ENDPATH**/ ?>