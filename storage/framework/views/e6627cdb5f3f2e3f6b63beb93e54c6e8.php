<?php $__env->startSection('title', $role->exists ? __('site.admin.edit') . ' — ' . $role->name : __('site.admin.add_role')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-user-tag apl-title-ico"></i> <?php echo e($role->exists ? __('site.admin.edit') : __('site.admin.add_role')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.roles.index')); ?>"><?php echo e(__('site.admin.roles')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e($role->exists ? __('site.admin.edit') : __('site.admin.add_role')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.roles.index')); ?>" class="apl-tab">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_roles')); ?>

        </a>
        <a href="<?php echo e(route('admin.roles.create')); ?>" class="apl-tab <?php echo e(!$role->exists ? 'active' : ''); ?>">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_role')); ?>

        </a>
    </div>
</div>

<form method="POST"
      action="<?php echo e($role->exists ? route('admin.roles.update', $role) : route('admin.roles.store')); ?>"
      class="apf-card">
    <?php echo csrf_field(); ?>
    <?php if($role->exists): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.name_en')); ?> <span class="apf-required">*</span></label>
            <input type="text" name="name" value="<?php echo e(old('name', $role->name)); ?>" required placeholder="Enter name in English">
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.name_bn')); ?></label>
            <input type="text" name="name_bn" value="<?php echo e(old('name_bn', $role->name_bn)); ?>" placeholder="বাংলায় নাম লিখুন">
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.sort_order')); ?></label>
            <input type="number" name="sort_order" value="<?php echo e(old('sort_order', $role->sort_order)); ?>">
        </div>
    </div>

    <div class="apf-heading"><?php echo e(__('site.admin.role_permissions')); ?></div>

    <div class="apf-perm-grid">
        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <label class="apf-perm-item">
                <input type="checkbox" name="permissions[]" value="<?php echo e($permission->id); ?>" <?php if(in_array($permission->id, old('permissions', $selectedPermissions))): echo 'checked'; endif; ?>>
                <span class="apf-perm-name"><?php echo e($permission->display_name); ?></span>
                <span class="apf-perm-slug"><?php echo e($permission->slug); ?></span>
            </label>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="apf-actions">
        <a href="<?php echo e(route('admin.roles.index')); ?>" class="apf-cancel">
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

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\roles\form.blade.php ENDPATH**/ ?>