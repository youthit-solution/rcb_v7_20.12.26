<?php $__env->startSection('title', $location->exists ? __('site.admin.edit') . ' — ' . $location->name : __('site.admin.location')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-map-marker-alt apl-title-ico"></i> <?php echo e($location->exists ? __('site.admin.edit') : __('site.admin.location')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.locations.index')); ?>"><?php echo e(__('site.admin.location')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e($location->exists ? __('site.admin.edit') : __('site.admin.add')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.locations.index')); ?>" class="apl-tab">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.districts')); ?>

        </a>
        <a href="<?php echo e(route('admin.locations.index', ['tab' => 'thana'])); ?>" class="apl-tab">
            <i class="fas fa-map-pin"></i> <?php echo e(__('site.admin.thanas')); ?>

        </a>
        <a href="<?php echo e(route('admin.locations.create')); ?>" class="apl-tab <?php echo e(!$location->exists && $location->type === 'district' ? 'active' : ''); ?>">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_district')); ?>

        </a>
        <a href="<?php echo e(route('admin.locations.create', ['type' => 'thana'])); ?>" class="apl-tab <?php echo e(!$location->exists && $location->type === 'thana' ? 'active' : ''); ?>">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_thana')); ?>

        </a>
    </div>
</div>

<form method="POST"
      action="<?php echo e($location->exists ? route('admin.locations.update', $location) : route('admin.locations.store')); ?>"
      class="apf-card">
    <?php echo csrf_field(); ?>
    <?php if($location->exists): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(($location->type === 'thana' ? __('site.admin.thana_name_en') : __('site.admin.district_name_en'))); ?> <span class="apf-required">*</span></label>
            <input type="text" name="name" value="<?php echo e(old('name', $location->name)); ?>" required placeholder="Enter name in English">
        </div>
        <div class="apf-group">
            <label><?php echo e(($location->type === 'thana' ? __('site.admin.thana_name_bn') : __('site.admin.district_name_bn'))); ?></label>
            <input type="text" name="name_bn" value="<?php echo e(old('name_bn', $location->name_bn)); ?>" placeholder="বাংলায় নাম লিখুন">
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.type')); ?> <span class="apf-required">*</span></label>
            <select name="type" id="locType" required onchange="toggleParent()">
                <option value="district" <?php if(old('type', $location->type) === 'district'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.district')); ?></option>
                <option value="thana" <?php if(old('type', $location->type) === 'thana'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.thana')); ?></option>
            </select>
        </div>
        <div class="apf-group" id="parentGroup">
            <label><?php echo e(__('site.admin.district')); ?></label>
            <select name="parent_id">
                <option value="">-- <?php echo e(__('site.admin.select_district')); ?> --</option>
                <?php $__currentLoopData = $parents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $parent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($parent->id); ?>" <?php if(old('parent_id', $location->parent_id) == $parent->id): echo 'selected'; endif; ?>><?php echo e($parent->name); ?><?php if($parent->name_bn): ?> / <?php echo e($parent->name_bn); ?><?php endif; ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="apf-group">
            <label><?php echo e(__('site.admin.sort_order')); ?></label>
            <input type="number" name="sort_order" value="<?php echo e(old('sort_order', $location->sort_order)); ?>">
        </div>
    </div>

    <div class="apf-row">
        <div class="apf-group">
            <label><?php echo e(__('site.admin.status')); ?></label>
            <?php echo $__env->make('backend.partials.status-control', [
                'statusName' => 'status',
                'statusId' => 'locationStatus',
                'statusActive' => (bool) old('status', $location->status ?? true),
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    <div class="apf-actions">
        <a href="<?php echo e(route('admin.locations.index')); ?>" class="apf-cancel">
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
function toggleParent() {
    var type = document.getElementById('locType')?.value;
    var group = document.getElementById('parentGroup');
    if (group) group.style.display = type === 'thana' ? '' : 'none';
}
toggleParent();

</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\locations\form.blade.php ENDPATH**/ ?>