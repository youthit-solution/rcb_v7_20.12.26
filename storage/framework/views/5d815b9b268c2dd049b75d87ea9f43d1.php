<?php $__env->startSection('title', $permission->exists ? __('site.admin.edit') . ' — ' . $permission->name : __('site.admin.add_permission')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-key apl-title-ico"></i> <?php echo e($permission->exists ? __('site.admin.edit') : __('site.admin.add_permission')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.permissions.index')); ?>"><?php echo e(__('site.admin.permissions')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e($permission->exists ? __('site.admin.edit') : __('site.admin.add_permission')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.permissions.index')); ?>" class="apl-tab">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_permissions')); ?>

        </a>
        <a href="<?php echo e(route('admin.permissions.create')); ?>" class="apl-tab <?php echo e(!$permission->exists ? 'active' : ''); ?>">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_permission')); ?>

        </a>
    </div>
</div>

<form method="POST"
      action="<?php echo e($permission->exists ? route('admin.permissions.update', $permission) : route('admin.permissions.store')); ?>"
      class="apf-card">
    <?php echo csrf_field(); ?>
    <?php if($permission->exists): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.name_en')); ?> <span class="apf-required">*</span></label>
            <input type="text" name="name" value="<?php echo e(old('name', $permission->name)); ?>" required placeholder="Enter name in English">
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.name_bn')); ?></label>
            <input type="text" name="name_bn" value="<?php echo e(old('name_bn', $permission->name_bn)); ?>" placeholder="বাংলায় নাম লিখুন">
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.slug')); ?></label>
            <input type="text" name="slug" value="<?php echo e(old('slug', $permission->slug)); ?>" placeholder="leave blank to auto-generate">
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.sort_order')); ?></label>
            <input type="number" name="sort_order" value="<?php echo e(old('sort_order', $permission->sort_order)); ?>">
        </div>
    </div>

    <div class="apf-actions">
        <a href="<?php echo e(route('admin.permissions.index')); ?>" class="apf-cancel">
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\permissions\form.blade.php ENDPATH**/ ?>