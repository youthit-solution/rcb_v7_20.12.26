<?php $__env->startSection('title', $sponsor->exists ? __('site.admin.edit') . ' — ' . $sponsor->name : __('site.admin.add_sponsor')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-handshake apl-title-ico"></i> <?php echo e($sponsor->exists ? __('site.admin.edit') : __('site.admin.add_sponsor')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.sponsors.index')); ?>"><?php echo e(__('site.admin.sponsors')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e($sponsor->exists ? __('site.admin.edit') : __('site.admin.add')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.sponsors.index')); ?>" class="apl-tab <?php echo e($sponsor->exists ? 'active' : ''); ?>">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_sponsors')); ?>

        </a>
        <a href="<?php echo e(route('admin.sponsors.create')); ?>" class="apl-tab <?php echo e($sponsor->exists ? '' : 'active'); ?>">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_sponsor')); ?>

        </a>
    </div>
</div>

<form method="POST" enctype="multipart/form-data" class="apf-card"
      action="<?php echo e($sponsor->exists ? route('admin.sponsors.update', $sponsor) : route('admin.sponsors.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($sponsor->exists): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <h3 class="apf-heading"><i class="fas fa-info-circle apf-heading-ico"></i> <?php echo e(__('site.admin.sponsor_information')); ?></h3>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.name')); ?> <span class="apf-required">*</span></label>
            <input type="text" name="name" value="<?php echo e(old('name', $sponsor->name)); ?>" required placeholder="<?php echo e(__('site.admin.name')); ?>">
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.name_bn')); ?></label>
            <input type="text" name="name_bn" value="<?php echo e(old('name_bn', $sponsor->name_bn)); ?>" placeholder="<?php echo e(__('site.admin.name_bn')); ?>">
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.logo')); ?></label>
            <div class="apf-upload">
                <div class="apf-upload-btn-wrap">
                    <div class="apf-upload-btn">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span><?php echo e(__('site.admin.choose_image')); ?></span>
                    </div>
                    <input type="file" name="logo" id="sponsorLogo" accept="image/*" onchange="previewSponsorLogo(event)">
                </div>
                <div class="apf-preview-wrap">
                    <img id="sponsorLogoPreview" src="<?php echo e($sponsor->logo ? asset($sponsor->logo) : ''); ?>" alt="" class="apf-preview apf-preview-wide" <?php if(! $sponsor->logo): ?> style="display:none" <?php endif; ?>>
                    <div class="apf-preview-empty" id="sponsorLogoEmpty" <?php if($sponsor->logo): ?> style="display:none" <?php endif; ?>>
                        <i class="fas fa-image"></i>
                    </div>
                </div>
            </div>
            <div class="apf-file-name" id="sponsorLogoName"></div>
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.website')); ?></label>
            <input type="url" name="website" value="<?php echo e(old('website', $sponsor->website)); ?>" placeholder="https://">
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.sort_order')); ?></label>
            <input type="number" name="sort_order" value="<?php echo e(old('sort_order', $sponsor->sort_order ?? 0)); ?>">
        </div>
    </div>

    <div class="apf-actions">
        <a href="<?php echo e(route('admin.sponsors.index')); ?>" class="apf-cancel">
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
function previewSponsorLogo(event) {
    var file = event.target.files && event.target.files[0];
    if (!file) return;

    var preview = document.getElementById('sponsorLogoPreview');
    var empty = document.getElementById('sponsorLogoEmpty');
    var name = document.getElementById('sponsorLogoName');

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

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\sponsors\form.blade.php ENDPATH**/ ?>