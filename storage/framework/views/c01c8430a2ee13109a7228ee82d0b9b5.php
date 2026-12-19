<?php $__env->startSection('title', $icon->exists ? __('site.admin.edit') . ' — ' . $icon->name : __('site.admin.add_role_icon')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-icons apl-title-ico"></i> <?php echo e($icon->exists ? __('site.admin.edit') : __('site.admin.add_role_icon')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.role_icons.index')); ?>"><?php echo e(__('site.admin.role_icon')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e($icon->exists ? __('site.admin.edit') : __('site.admin.add')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.role_icons.index')); ?>" class="apl-tab <?php echo e($icon->exists ? 'active' : ''); ?>">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_role_icons')); ?>

        </a>
        <a href="<?php echo e(route('admin.role_icons.create')); ?>" class="apl-tab <?php echo e($icon->exists ? '' : 'active'); ?>">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_role_icon')); ?>

        </a>
    </div>
</div>

<form method="POST" class="apf-card"
      action="<?php echo e($icon->exists ? route('admin.role_icons.update', $icon) : route('admin.role_icons.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($icon->exists): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <h3 class="apf-heading"><i class="fas fa-info-circle apf-heading-ico"></i> <?php echo e(__('site.admin.role_icon_information')); ?></h3>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.name')); ?> <span class="apf-required">*</span></label>
            <input type="text" name="name" value="<?php echo e(old('name', $icon->name)); ?>" required placeholder="<?php echo e(__('site.admin.name')); ?>">
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.name_bn')); ?></label>
            <input type="text" name="name_bn" value="<?php echo e(old('name_bn', $icon->name_bn)); ?>" placeholder="<?php echo e(__('site.admin.name_bn')); ?>">
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.icon_class')); ?> <span class="apf-required">*</span></label>
            <div class="apl-icon-input">
                <span class="apl-icon-preview" id="roleIconPreview">
                    <i class="<?php echo e(old('icon', $icon->icon) ?: 'fas fa-trophy'); ?>"></i>
                </span>
                <input type="text" name="icon" id="roleIconClass" value="<?php echo e(old('icon', $icon->icon)); ?>" placeholder="fas fa-trophy" required oninput="previewRoleIcon(this.value)">
            </div>
            <div class="apf-hint"><?php echo e(__('site.admin.icon_class')); ?> — e.g. <code>fas fa-trophy</code></div>
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.sort_order')); ?></label>
            <input type="number" name="sort_order" value="<?php echo e(old('sort_order', $icon->sort_order ?? 0)); ?>">
        </div>
    </div>

    <div class="apf-actions">
        <a href="<?php echo e(route('admin.role_icons.index')); ?>" class="apf-cancel">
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
function previewRoleIcon(value) {
    var preview = document.getElementById('roleIconPreview');
    if (!preview) return;
    preview.innerHTML = '<i class="' + (value || 'fas fa-trophy') + '"></i>';
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\role_icons\form.blade.php ENDPATH**/ ?>